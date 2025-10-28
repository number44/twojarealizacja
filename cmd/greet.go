/*
Copyright © 2025 NAME HERE <EMAIL ADDRESS>
*/
package cmd

import (
	"fmt"

	"github.com/spf13/cobra"
)

// greetCmd represents the greet command
var greetCmd = &cobra.Command{
	Use:   "greet",
	Short: "Greets the user",
	Long:  `This command prints a personalized greeting to the console.`,
	Run: func(cmd *cobra.Command, args []string) {
		fmt.Println("Hello, Cobra user!")
	},
}

func init() {
	rootCmd.AddCommand(greetCmd)

}
