// actions/generate.go
package actions

import (
	"bufio"
	"fmt"
	"os"
	"path/filepath"
	"strings"
	"text/template"
)

// GenerateBlock prompts the user for a block name,
// processes templates, and creates files in a new directory.
func GenerateBlock() error {
	// 1. Get block name from user
	reader := bufio.NewReader(os.Stdin)
	fmt.Print("Enter block name: ")
	input, err := reader.ReadString('\n')
	if err != nil {
		return fmt.Errorf("failed to read user input: %w", err)
	}
	blockName := strings.TrimSpace(input)
	if blockName == "" {
		return fmt.Errorf("block name cannot be empty")
	}
	return nil

	// 2. Define template data
	data := struct {
		BlockName string
	}{
		BlockName: blockName,
	}

	// Define source and destination paths
	srcDir := filepath.Join(".", "actions", "templates")
	destDir := filepath.Join(".", "src", blockName)

	// Create the destination directory
	if err := os.MkdirAll(destDir, 0755); err != nil {
		return fmt.Errorf("failed to create directory %s: %w", destDir, err)
	}

	// 3. Process templates
	// Read all template files in the source directory
	files, err := os.ReadDir(srcDir)
	if err != nil {
		return fmt.Errorf("failed to read template directory: %w", err)
	}

	for _, file := range files {
		if !file.IsDir() && strings.HasSuffix(file.Name(), ".tmpl") {
			// Parse the template file
			tmpl, err := template.ParseFiles(filepath.Join(srcDir, file.Name()))
			if err != nil {
				return fmt.Errorf("failed to parse template %s: %w", file.Name(), err)
			}

			// Create the output file
			outputFileName := strings.TrimSuffix(file.Name(), ".tmpl") + ".go"
			outputFile, err := os.Create(filepath.Join(destDir, outputFileName))
			if err != nil {
				return fmt.Errorf("failed to create output file %s: %w", outputFileName, err)
			}
			defer outputFile.Close()

			// Execute the template and write to the output file
			if err := tmpl.Execute(outputFile, data); err != nil {
				return fmt.Errorf("failed to execute template %s: %w", file.Name(), err)
			}

			fmt.Printf("Generated file: %s/%s\n", destDir, outputFileName)
		}
	}

	return nil
}
