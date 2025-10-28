/*
Copyright © 2025 NAME HERE <EMAIL ADDRESS>
*/
package cmd

import (
	"fmt"
	"os"

	"github.com/number44/lesio-theme/cmd/tui"
	"github.com/spf13/cobra"
)

// generateCmd represents the generate command
var generateCmd = &cobra.Command{
	Use:   "generate",
	Short: "A brief description of your command",
	Long: `A longer description that spans multiple lines and likely contains examples
and usage of using your command. For example:

Cobra is a CLI library for Go that empowers applications.
This application is a tool to generate the needed files
to quickly create a Cobra application.`,
	Run: func(cmd *cobra.Command, args []string) {
		if len(args) == 0 {
			mainMenuChoices := []string{"block", "component"}
			choice, err := tui.Select(mainMenuChoices)
			if err != nil {
				fmt.Printf("Alas, there's been an error: %v", err)
				os.Exit(1)
			}

			// Execute the chosen command based on the returned string
			if choice != "" && choice != "exit" {
				fmt.Printf("\nExecuting command: %s\n", choice)
				switch choice {
				case "block":
					blockCmd.Run(cmd, []string{})
				case "component":
					componentCmd.Run(cmd, []string{})
				}

			}
		} else {
			fmt.Println("Please provide a valid command.")
		}
	},
}

func init() {
	rootCmd.AddCommand(generateCmd)
}
