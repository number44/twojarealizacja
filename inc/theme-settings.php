<?php


// Adds theme support for post formats.
if (!function_exists('twojarealizacja_post_format_setup')):
    function twojarealizacja_post_format_setup()
    {
        add_theme_support('post-formats', array('aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video'));
    }
endif;
add_action('after_setup_theme', 'twojarealizacja_post_format_setup');

// Enqueues editor-style.css in the editors.
if (!function_exists('twojarealizacja_editor_style')):

    function twojarealizacja_editor_style()
    {
        add_editor_style('assets/css/editor-style.css');
    }
endif;
add_action('after_setup_theme', 'twojarealizacja_editor_style');

// Enqueues style.css on the front.
if (!function_exists('twojarealizacja_enqueue_styles')):
    function twojarealizacja_enqueue_styles()
    {
        wp_enqueue_style(
            'twojarealizacja-style',
            get_parent_theme_file_uri('style.css'),
            array(),
            wp_get_theme()->get('Version')
        );
    }
endif;
add_action('wp_enqueue_scripts', 'twojarealizacja_enqueue_styles');

// Registers custom block styles.
if (!function_exists('twojarealizacja_block_styles')):

    function twojarealizacja_block_styles()
    {
        register_block_style(
            'core/list',
            array(
                'name' => 'checkmark-list',
                'label' => __('Checkmark', 'twojarealizacja'),
                'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
            )
        );
    }
endif;
add_action('init', 'twojarealizacja_block_styles');

// Registers pattern categories.
if (!function_exists('twojarealizacja_pattern_categories')):

    function twojarealizacja_pattern_categories()
    {

        register_block_pattern_category(
            'twojarealizacja_page',
            array(
                'label' => __('Pages', 'twojarealizacja'),
                'description' => __('A collection of full page layouts.', 'twojarealizacja'),
            )
        );

        register_block_pattern_category(
            'twojarealizacja_post-format',
            array(
                'label' => __('Post formats', 'twojarealizacja'),
                'description' => __('A collection of post format patterns.', 'twojarealizacja'),
            )
        );
    }
endif;
add_action('init', 'twojarealizacja_pattern_categories');

// Registers block binding sources.
if (!function_exists('twojarealizacja_register_block_bindings')):

    function twojarealizacja_register_block_bindings()
    {
        register_block_bindings_source(
            'twojarealizacja/format',
            array(
                'label' => _x('Post format name', 'Label for the block binding placeholder in the editor', 'twojarealizacja'),
                'get_value_callback' => 'twojarealizacja_format_binding',
            )
        );
    }
endif;
add_action('init', 'twojarealizacja_register_block_bindings');

// Registers block binding callback function for the post format name.
if (!function_exists('twojarealizacja_format_binding')):

    function twojarealizacja_format_binding()
    {
        $post_format_slug = get_post_format();

        if ($post_format_slug && 'standard' !== $post_format_slug) {
            return get_post_format_string($post_format_slug);
        }
    }
endif;
