// cmd/hello.go
package cmd

import (
	"fmt"

	"github.com/spf13/cobra"
)

var name string

// helloCmd represents the hello command
var helloCmd = &cobra.Command{
	Use:   "hello",
	Short: "Greets a person by name",
	Long:  `A command that greets a person with an optional name flag.`,
	Run: func(cmd *cobra.Command, args []string) {
		if name != "" {
			fmt.Printf("Hello, %s! How are you?\n", name)
		} else {
			fmt.Println("Hello, stranger! Use --name to greet someone.")
		}
	},
}

func init() {
	greetCmd.AddCommand(helloCmd)
	// Add a string flag called 'name' to the command
	helloCmd.Flags().StringVarP(&name, "name", "n", "", "Name of the person to greet")
}
