<?php
/**
 * Completely hide the default 'Posts' (Blog) post type from the admin UI.
 */
function my_remove_default_posts()
{
    // 1. Remove the "Posts" menu item from the admin sidebar
    remove_menu_page('edit.php');

    // 2. Remove the "Quick Draft" widget from the Dashboard
    remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
}
add_action('admin_menu', 'my_remove_default_posts');


/**
 * Remove the "+ New > Post" link from the top admin bar.
 */
function my_remove_default_posts_admin_bar($wp_admin_bar)
{
    $wp_admin_bar->remove_node('new-post');
}
add_action('admin_bar_menu', 'my_remove_default_posts_admin_bar', 999);