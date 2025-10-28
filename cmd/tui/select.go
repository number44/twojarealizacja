// cmd/tui.go
package tui

import (
	"fmt"

	tea "github.com/charmbracelet/bubbletea"
)

// model holds the state of the TUI
type model struct {
	cursor  int
	choices []string
	choice  string
}

// Select is a function that runs the TUI and returns the user's choice.
func Select(choices []string) (string, error) {
	p := tea.NewProgram(model{choices: choices})
	m, err := p.Run()
	if err != nil {
		return "", err
	}

	// This is the key part: cast the model and return the choice
	if m, ok := m.(model); ok {
		return m.choice, nil
	}

	return "", fmt.Errorf("unexpected model type returned from TUI")
}

// Init runs any initial commands.
func (m model) Init() tea.Cmd {
	return nil
}

// Update handles user input and state changes.
func (m model) Update(msg tea.Msg) (tea.Model, tea.Cmd) {
	switch msg := msg.(type) {
	case tea.KeyMsg:
		switch msg.String() {
		case "ctrl+c", "q":
			return m, tea.Quit
		case "up", "k":
			if m.cursor > 0 {
				m.cursor--
			}
		case "down", "j":
			if m.cursor < len(m.choices)-1 {
				m.cursor++
			}
		case "enter":
			m.choice = m.choices[m.cursor]
			return m, tea.Quit
		}
	}
	return m, nil
}

// View renders the TUI to the screen.
func (m model) View() string {
	s := "Please choose a command:\n\n"
	for i, choice := range m.choices {
		cursor := " "
		if m.cursor == i {
			cursor = "[✓]"
		} else {
			cursor = "[ ]"
		}
		s += fmt.Sprintf("%s %s\n", cursor, choice)
	}
	s += "\n(press q to quit)\n"
	return s
}
