<?php

namespace App\CPT;

class CustomPostType
{
    private $post_type;
    private $singular_name;
    private $plural_name;

    /**
     * Constructor for the Custom Post Type class.
     */
    public function __construct($post_type, $singular_name, $plural_name)
    {
        $this->post_type = $post_type;
        $this->singular_name = $singular_name;
        $this->plural_name = $plural_name;

        // Hook the registration method into WordPress's 'init' action.
        add_action('init', [$this, 'register_post_type']);
    }

    /**
     * Generates the labels array.
     * @return array
     */
    private function get_labels()
    {
        // Standard labels to match the default WordPress Post experience
        return [
            'name' => _x($this->plural_name, 'Post Type General Name', 'text-domain'),
            'singular_name' => _x($this->singular_name, 'Post Type Singular Name', 'text-domain'),
            'menu_name' => __($this->plural_name, 'text-domain'),
            'all_items' => __('All ' . $this->plural_name, 'text-domain'),
            'add_new_item' => __('Add New ' . $this->singular_name, 'text-domain'),
            'edit_item' => __('Edit ' . $this->singular_name, 'text-domain'),
            'view_item' => __('View ' . $this->singular_name, 'text-domain'),
            'search_items' => __('Search ' . $this->plural_name, 'text-domain'),
            'not_found' => __('No ' . strtolower($this->plural_name) . ' found', 'text-domain'),
            'not_found_in_trash' => __('No ' . strtolower($this->plural_name) . ' found in Trash', 'text-domain'),
        ];
    }

    /**
     * Registers the custom post type with WordPress.
     */
    public function register_post_type()
    {
        $args = [
            'label' => __($this->plural_name, 'text-domain'),
            'labels' => $this->get_labels(),

            // 1. Gutenberg Editor: MUST be true to enable the Block Editor
            'show_in_rest' => true,

            // 2. Supports: All standard Post features
            'supports' => [
                'title',            // Post title
                'editor',           // The content editor (Gutenberg)
                'author',           // Post author
                'thumbnail',        // Featured image
                'excerpt',          // Manual excerpt
                'trackbacks',       // Trackbacks and pingbacks
                'custom-fields',    // Custom fields meta box
                'comments',         // Comments module
                'revisions',        // Post revisions
                'post-formats'      // Post formats feature
            ],

            // 3. Taxonomies: To be identical to 'post', link to Categories and Tags
            'taxonomies' => ['category', 'post_tag'],

            // 4. Capabilities: Use post capabilities for identical permissions
            'capability_type' => 'post',
            'map_meta_cap' => true,      // This too

            'capabilities' => array(
                'create_posts' => 'edit_posts', // Allow users with edit_posts capability
            ),
            'hierarchical' => false, // Posts are non-hierarchical
            'public' => true,
            'has_archive' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'menu_icon' => 'dashicons-admin-post', // Default post icon
        ];

        register_post_type($this->post_type, $args);
    }
}