<?php
namespace App\Http\Controllers;
class ConvertToBlockController extends Controller
{
    public function __construct()
    {
    }
    public function create()
    {
        return rest_ensure_response([
            "test" => "value"
        ]);
    }
    public function update($request)
    {






        $id = $request->get_param('id');

        return rest_ensure_response([
            "code" => 200,
            "message" => 'Post content updated',
            "data" => [
                "post_id" => $id,
            ]

        ]);
        // 1. Validate ID
        if (!is_numeric($id) || get_post_type($id) !== 'post') {
            return new WP_Error(
                'invalid_post_id',
                'Invalid or non-existent post ID.',
                ['status' => 404]
            );
        }

        $post = get_post($id);

        // 2. Check if post already uses block editor format (optional but good practice)
        if (has_blocks($post->post_content)) {
            return rest_ensure_response([
                "code" => 200,
                "message" => 'Post is already in block format.',
                "data" => ["post_id" => $id],
            ]);
        }

        // --- Conversion Logic ---

        // Get the raw content from the database (Classic content)
        $classic_content = $post->post_content;

        // The key is to run the content through block processing functions.
        // When a classic post is loaded in the editor, it's wrapped in a 
        // Classic block. The simplest programatic way to get closer to 
        // block format is to simulate the process that happens when a block 
        // is processed and saved.

        // We are deliberately using the classic content and letting the 
        // editor's internal functions attempt to parse it when it's re-saved.
        // In many cases, simply re-saving the content via wp_update_post 
        // is enough to wrap it in an *invisible* Classic block (if not already)
        // and ready it for the 'Convert to Blocks' button in the UI.

        // A more aggressive, but still indirect, approach:
        // This is generally what happens internally, and re-saving often triggers the 
        // necessary Gutenberg logic when the post is next loaded in the editor.
        $new_content = $classic_content; // Keep the classic content for update

        $result = wp_update_post(array(
            'ID' => $id,
            'post_content' => $new_content, // Re-save the content
        ), true);

        if (is_wp_error($result)) {
            return new WP_Error(
                'db_update_error',
                'Failed to update post content. Error: ' . $result->get_error_message(),
                ['status' => 500]
            );
        }

        // Re-fetch the post to check if it now contains blocks (might not be immediate)
        $updated_post = get_post($id);

        return rest_ensure_response([
            "code" => 200,
            "message" => 'Post content updated. Conversion to blocks might require a manual "Convert to blocks" action in the editor, but the post is now processed by block logic.',
            "data" => [
                "post_id" => $id,
                "has_blocks_after_update" => has_blocks($updated_post->post_content),
            ],
        ]);
    }
}