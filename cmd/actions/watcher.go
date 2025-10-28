package actions

import (
	"fmt"
	"log"
	"net/http"
	"os"
	"path/filepath"
	"sync"

	"github.com/fsnotify/fsnotify"
	"github.com/gorilla/websocket"
)

var (
	upgrader   = websocket.Upgrader{}
	clients    = make(map[*websocket.Conn]bool)
	clientsMux sync.Mutex
)

func FileWatcher() {
	fmt.Println("Starting file watcher...")
	// Start WebSocket server
	http.HandleFunc("/", handleWebSocket)

	go func() {
		log.Println("WebSocket server running on ws://localhost:8080/ws")
		if err := http.ListenAndServe(":8080", nil); err != nil {
			log.Fatal("WebSocket server error:", err)
		}
	}()

	// Create watcher
	watcher, err := fsnotify.NewWatcher()
	if err != nil {
		log.Fatal(err)
	}
	defer watcher.Close()

	// Directories to watch (recursively)
	dirs := []string{
		"./build",
		"./dist",
	}

	// Add all subdirectories recursively
	for _, dir := range dirs {
		if err := addRecursive(watcher, dir); err != nil {
			log.Fatalf("Failed to add %s: %v", dir, err)
		}
	}

	// Watch for changes
	for {
		select {
		case event, ok := <-watcher.Events:
			if !ok {
				return
			}

			// If a new directory is created, watch it too
			if event.Op&fsnotify.Create == fsnotify.Create {
				info, err := os.Stat(event.Name)
				if err == nil && info.IsDir() {
					addRecursive(watcher, event.Name)
				}
			}

			log.Printf("File %s changed (%s)", event.Name, event.Op)
			broadcast("changed")

		case err, ok := <-watcher.Errors:
			if !ok {
				return
			}
			log.Println("Watcher error:", err)
		}
	}
}

// Recursively add directories to watcher
func addRecursive(w *fsnotify.Watcher, root string) error {
	return filepath.WalkDir(root, func(path string, d os.DirEntry, err error) error {
		if err != nil {
			return err
		}
		if d.IsDir() {
			if err := w.Add(path); err != nil {
				log.Println("Watch add error:", err)
			} else {
				log.Println("Watching:", path)
			}
		}
		return nil
	})
}

func handleWebSocket(w http.ResponseWriter, r *http.Request) {
	upgrader.CheckOrigin = func(r *http.Request) bool { return true } // Allow all origins
	conn, err := upgrader.Upgrade(w, r, nil)
	if err != nil {
		log.Println("WebSocket upgrade error:", err)
		return
	}

	clientsMux.Lock()
	clients[conn] = true
	clientsMux.Unlock()
	log.Println("New WebSocket client connected")

	defer func() {
		clientsMux.Lock()
		delete(clients, conn)
		clientsMux.Unlock()
		conn.Close()
		log.Println("WebSocket client disconnected")
	}()

	for {
		if _, _, err := conn.ReadMessage(); err != nil {
			break
		}
	}
}

func broadcast(message string) {
	clientsMux.Lock()
	defer clientsMux.Unlock()

	for client := range clients {
		if err := client.WriteMessage(websocket.TextMessage, []byte(message)); err != nil {
			log.Println("Write error:", err)
			client.Close()
			delete(clients, client)
		}
	}
}
