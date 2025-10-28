<?php

if (!function_exists('ds_register_blocks')) {
    function ds_register_blocks()
    {
        $template_directory = get_template_directory();
        // register_block_type_from_metadata($template_directory . '/build/ds-preview');
        register_block_type_from_metadata($template_directory . '/build/form');
        register_block_type_from_metadata($template_directory . '/build/layout');
        register_block_type_from_metadata($template_directory . '/build/hero');

        // register_block_type_from_metadata($template_directory . '/build/ds-comments');
    }
}
add_action('init', 'ds_register_blocks');
