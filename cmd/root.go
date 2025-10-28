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

// rootCmd represents the base command when called without any subcommands
var rootCmd = &cobra.Command{
	Use:   "lesio-theme",
	Short: "A brief description of your application",
	Long:  `A longer description `,
	Run: func(cmd *cobra.Command, args []string) {
		// Only show the TUI if no subcommands are provided
		// main.go
		if len(args) == 0 {
			mainMenuChoices := []string{"greet", "refresh", "generate", "exit"}

			// Call the updated tui.Select function
			choice, err := tui.Select(mainMenuChoices)
			if err != nil {
				fmt.Printf("Alas, there's been an error: %v", err)
				os.Exit(1)
			}

			// Execute the chosen command based on the returned string
			if choice != "" && choice != "exit" {
				fmt.Printf("\nExecuting command: %s\n", choice)
				switch choice {
				case "greet":
					greetCmd.Run(cmd, []string{})
				case "refresh":
					refreshCmd.Run(cmd, []string{})
				case "generate":
					generateCmd.Run(cmd, []string{})
				}
			}
		} else {
			// Your existing fallback logic
			fmt.Println("Please provide a valid command.")
		}
	},

	// Uncomment the following line if your bare application
	// has an action associated with it:
	// Run: func(cmd *cobra.Command, args []string) { },
}

// Execute adds all child commands to the root command and sets flags appropriately.
// This is called by main.main(). It only needs to happen once to the rootCmd.
func Execute() {
	err := rootCmd.Execute()
	if err != nil {
		os.Exit(1)
	}
}

func init() {
	// Here you will define your flags and configuration settings.
	// Cobra supports persistent flags, which, if defined here,
	// will be global for your application.

	// rootCmd.PersistentFlags().StringVar(&cfgFile, "config", "", "config file (default is $HOME/.lesio-theme.yaml)")

	// Cobra also supports local flags, which will only run
	// when this action is called directly.
	rootCmd.Flags().BoolP("toggle", "t", false, "Help message for toggle")
}
