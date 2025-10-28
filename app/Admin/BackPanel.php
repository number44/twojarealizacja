<?php
namespace App\Admin;

class BackPanel
{
    public function __construct()
    {
        add_action('admin_menu', array($this, 'register_admin_pages'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
    }
    public function register_admin_pages()
    {
        // Main Menu - First submenu (All Academies) acts as main page
        add_menu_page(
            'Academy',
            'Academy',
            'manage_options',
            'all-academies',
            array($this, 'render_all_academies_page'),
            'dashicons-welcome-learn-more',
            2
        );
        // Submenu - All Academies (matches parent slug to replicate WP behavior)
        add_submenu_page(
            'all-academies',
            'All Academies',
            'All Academies',
            'manage_options',
            'all-academies',
            array($this, 'render_all_academies_page')
        );
        // Submenu - Add Academy
        add_submenu_page(
            'all-academies',
            'Add Academy',
            'Add Academy',
            'manage_options',
            'add-academy',
            array($this, 'render_add_academy_page')
        );
        // Submenu - Faker
        add_submenu_page(
            'all-academies',
            'Faker',
            'Faker',
            'manage_options',
            'faker',
            array($this, 'render_faker_page')
        );
    }
    public function render_all_academies_page()
    {
        echo '<div id="all-academies-app"></div>';
    }
    public function render_add_academy_page()
    {
        echo '<div id="add-academy-app"></div>';
    }
    public function render_faker_page()
    {
        echo '<div id="faker-app"></div>';
    }
    public function enqueue_scripts($hook)
    {
        if ($hook === 'toplevel_page_all-academies' || $hook === 'all-academies_page_all-academies') {
            // Assets for All Academies
            wp_enqueue_script(
                'all-academies-script',
                plugin_dir_url(__FILE__) . 'build/allAcademies/index.js',
                array('wp-element', 'wp-components', 'wp-api-fetch'),
                '1.0.0',
                true
            );
            wp_localize_script('all-academies-script', 'wpApiSettings', array(
                'root' => esc_url_raw(rest_url()),
                'nonce' => wp_create_nonce('wp_rest'),
                'user' => wp_get_current_user(),
                'home_url' => get_home_url(),
            ));
            wp_enqueue_style(
                'all-academies-style',
                plugin_dir_url(__FILE__) . 'build/allAcademies/index.css',
                array(),
                '1.0.0'
            );
        } elseif ($hook === 'all-academies_page_add-academy' || $hook === 'academy_page_add-academy') {
            // Assets for Add Academy
            wp_enqueue_script(
                'add-academy-script',
                plugin_dir_url(__FILE__) . 'build/addAcademy/index.js',
                array('wp-element', 'wp-components', 'wp-api-fetch'),
                '1.0.0',
                true
            );
            wp_localize_script('add-academy-script', 'wpApiSettings', array(
                'root' => esc_url_raw(rest_url()),
                'nonce' => wp_create_nonce('wp_rest'),
                'user' => wp_get_current_user(),
                'home_url' => get_home_url(),
            ));
            wp_enqueue_style(
                'add-academy-style',
                plugin_dir_url(__FILE__) . 'build/addAcademy/index.css',
                array(),
                '1.0.0'
            );
        } else if ($hook === 'academy_page_faker') {
            wp_enqueue_script(
                'faker-script',
                plugin_dir_url(__FILE__) . 'build/faker/index.js',
                array('wp-element', 'wp-components', 'wp-api-fetch'),
                '1.0.0',
                true
            );
            wp_localize_script('faker-script', 'wpApiSettings', array(
                'root' => esc_url_raw(rest_url()),
                'nonce' => wp_create_nonce('wp_rest'),
                'user' => wp_get_current_user(),
                'home_url' => get_home_url(),
            ));
            wp_enqueue_style(
                'faker-style',
                plugin_dir_url(__FILE__) . 'build/faker/index.css',
                array(),
                '1.0.0'
            );
        } else {
        }
    }
}