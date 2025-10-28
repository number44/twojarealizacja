// cmd/tui/input.go
package tui

import (
	"fmt"
	"strings"

	"github.com/charmbracelet/bubbles/textinput"
	tea "github.com/charmbracelet/bubbletea"
)

// inputModel holds the state of our text input TUI.
type inputModel struct {
	textInput textinput.Model
	prompt    string
	value     string
}

// NewInputModel initializes a new model for text input.
func NewInputModel(prompt string) inputModel {
	ti := textinput.New()
	ti.Placeholder = "Your response..."
	ti.Focus() // Set initial focus
	ti.CharLimit = 150
	ti.Width = 50

	return inputModel{
		textInput: ti,
		prompt:    prompt,
		value:     "",
	}
}

// Input is a function that runs the TUI for text input and returns the user's response.
func Input(prompt string) (string, error) {
	p := tea.NewProgram(NewInputModel(prompt))
	m, err := p.Run()
	if err != nil {
		return "", err
	}

	if m, ok := m.(inputModel); ok {
		return m.value, nil
	}

	return "", fmt.Errorf("unexpected model type returned from TUI")
}

// Init runs any initial commands.
func (m inputModel) Init() tea.Cmd {
	return textinput.Blink
}

// Update handles user input and state changes.
func (m inputModel) Update(msg tea.Msg) (tea.Model, tea.Cmd) {
	var cmd tea.Cmd

	switch msg := msg.(type) {
	case tea.KeyMsg:
		switch msg.String() {
		case "ctrl+c", "q":
			return m, tea.Quit
		case "enter":
			// Set the value and quit the TUI
			m.value = m.textInput.Value()
			return m, tea.Quit
		}
	}

	// The textinput bubble handles most of the input logic for us
	m.textInput, cmd = m.textInput.Update(msg)
	return m, cmd
}

// View renders the TUI to the screen.
func (m inputModel) View() string {
	var b strings.Builder
	b.WriteString(fmt.Sprintf("%s\n\n%s\n\n", m.prompt, m.textInput.View()))
	b.WriteString("(press enter to submit, q or ctrl+c to quit)")
	return b.String()
}
