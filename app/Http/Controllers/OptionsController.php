<?php
namespace App\Http\Controllers;

// use wp_error;
use WP_Error;

class OptionsController
{
    public function __construct()
    {
    }
    public function getSlug($request)
    {
        $academy_longname = $request->get_param('academy_longname');


        if (empty($academy_longname)) {
            return new WP_Error('no_data', 'No data provided for creation.', ['status' => 400]);
        }
        $slug = slugify($academy_longname);
        return rest_ensure_response([
            "code" => 200,
            "message" => 'Success',
            "data" => $slug
        ]);
    }
    public function index($request)
    {
        global $wpdb;

        $post_placeholder_media_id = get_option("post_placeholder_media_id", 21);
        $logo_placeholder_media_id = get_option("logo_placeholder_media_id", 21);
        $category_placeholder_media_id = get_option("category_placeholder_media_id", 21);
        $tag_placeholder_media_id = get_option("tag_placeholder_media_id", 21);

        return rest_ensure_response([
            "code" => 200,
            "message" => 'Success',
            "data" => [
                "post_placeholder_media_id" => $post_placeholder_media_id,
                "logo_placeholder_media_id" => $logo_placeholder_media_id,
                "category_placeholder_media_id" => $category_placeholder_media_id,
                "tag_placeholder_media_id" => $tag_placeholder_media_id
            ]
        ]);
    }
    public function update($request)
    {
        $post_placeholder_media_id = $request->get_param('post_placeholder_media_id');
        $category_placeholder_media_id = $request->get_param('category_placeholder_media_id');
        $tag_placeholder_media_id = $request->get_param('tag_placeholder_media_id');
        $updated_options = [];
        if (isset($post_placeholder_media_id) && is_numeric($post_placeholder_media_id)) {
            update_option('post_placeholder_media_id', (int) $post_placeholder_media_id);
            $updated_options['post_placeholder_media_id'] = (int) $post_placeholder_media_id;
        }
        if (isset($category_placeholder_media_id) && is_numeric($category_placeholder_media_id)) {
            update_option('category_placeholder_media_id', (int) $category_placeholder_media_id);
            $updated_options['category_placeholder_media_id'] = (int) $category_placeholder_media_id;
        }
        if (isset($tag_placeholder_media_id) && is_numeric($tag_placeholder_media_id)) {
            update_option('tag_placeholder_media_id', (int) $tag_placeholder_media_id);
            $updated_options['tag_placeholder_media_id'] = (int) $tag_placeholder_media_id;
        }
        if (empty($updated_options)) {
            return new WP_Error('no_params', 'No valid parameters provided for update.', ['status' => 400]);
        }
        return rest_ensure_response([
            "code" => 200,
            "message" => 'Options updated successfully.',
            "data" => $updated_options
        ]);
    }
}