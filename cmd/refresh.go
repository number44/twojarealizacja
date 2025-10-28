/*
Copyright © 2025 Lesio HERE <admin@lesio.eu>
*/
package cmd

import (
	"fmt"

	"github.com/number44/lesio-theme/cmd/actions"
	"github.com/spf13/cobra"
)

var refreshCmd = &cobra.Command{
	Use:   "refresh",
	Short: "Watches for file changes and refreshes the application",
	Long:  `This command starts a file watcher that monitors changes in the application directories. When a change is detected, it refreshes the application to reflect the updates. Lesio-dev Chrome extension is required. `,
	Run: func(cmd *cobra.Command, args []string) {
		fmt.Println("refresh called")
		actions.FileWatcher()
	},
}

func init() {
	rootCmd.AddCommand(refreshCmd)
}
