<?php
namespace App\Services;

use WP_Error;
use WP_Query;

class WpPostService
{
    protected $post_id;
    public function __construct($post_id)
    {
        $this->post_id = $post_id;
    }
    public function getPost()
    {
        $post = get_post($this->post_id);
        if ($post instanceof WP_Error || !$post) {
            return null;
        }
        return $post;
    }
    public function getRelatedPosts($posts_per_page = 3)
    {
        // Get the categories of the current post.
        $categories = get_the_category($this->post_id);

        // Check if the post has categories.
        if (!$categories) {
            return array();
        }

        // Get the IDs of the categories.
        $category_ids = array();
        foreach ($categories as $category) {
            $category_ids[] = $category->term_id;
        }
        // Define the arguments for the related posts query.
        $args = array(
            'post_type' => 'post',
            'posts_per_page' => $posts_per_page,
            'post__not_in' => array($this->post_id),
            'category__in' => $category_ids,
            'orderby' => 'rand',
            'ignore_sticky_posts' => 1
        );
        // Create a new WP_Query instance.
        $related_posts_query = new WP_Query($args);
        // Return the posts array.
        return $related_posts_query->posts;
    }
    public function getTitle()
    {
        $post = $this->getPost();
        return $post ? get_the_title($post) : '';
    }
    public function getContent()
    {
        $post = $this->getPost();
        return $post ? apply_filters('the_content', $post->post_content) : '';
    }
    public function getCategories()
    {
        $post = $this->getPost();
        return $post ? get_the_category($post->ID) : [];
    }
}