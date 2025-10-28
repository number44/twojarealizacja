<?php
namespace App\Components;

class Comments {
    
    public static function render_comments() {
        // This is where you would display the comments list.
        if ( post_password_required() ) {
            return;
        }

        // Check if comments are open or if there's at least one comment.
        if ( have_comments() || comments_open() ) {
            echo '<div class="comments-section">';
            echo '<h2>' . get_comments_number() . ' Comments</h2>';
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 42,
            ) );
            echo '</div>';
        }
    }

    public static function my_remove_cookies_field( $fields ) {
        if ( isset( $fields['cookies'] ) ) {
            unset( $fields['cookies'] );
        }
        return $fields;
    }

    public static function render_comments_form(){
        // Add the filters to customize the form fields.
        add_filter( 'comment_form_default_fields', [ self::class, 'custom_comment_fields' ] );
        add_filter( 'comment_form_default_fields', [ self::class, 'my_remove_cookies_field' ] );
        
        // Display the modified comment form with custom field order
        $args = array(
            'title_reply'          => '',
            'comment_notes_before' => '',
            'label_submit'         => 'Opublikuj komentarz',
            'fields'               => self::get_form_fields(), // Custom fields (nickname first)
            'comment_field'        => self::get_comment_field(), // Comment textarea after fields
        );

        comment_form($args);

        // Remove the filters after use to prevent them from affecting other parts of your site.
        remove_filter( 'comment_form_default_fields', [ self::class, 'custom_comment_fields' ] );
        remove_filter( 'comment_form_default_fields', [ self::class, 'my_remove_cookies_field' ] );
    }

    /**
     * Get form fields in the desired order (nickname first)
     * @return array The ordered form fields
     */
    public static function get_form_fields() {
        $commenter = wp_get_current_commenter();
        $req       = get_option( 'require_name_email' );
        $aria_req  = ( $req ? " aria-required='true'" : '' );

        return array(
            'author' => '<p class="comment-form-author grid gap-1">' .
                           '<label class="text-sm fw-500 grey" for="author">' . __( 'Wpisz swój nickname', 'textdomain' ) . ( $req ? '<span class="required">*</span>' : '' ) . '</label> ' .
                           '<input id="author" name="author" type="text" placeholder="' . esc_attr__( 'Wpisz swój nickname ...', 'textdomain' ) . '" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30"' . $aria_req . ' />' .
                       '</p>',
        );
    }

    /**
     * Get the comment textarea field
     * @return string The comment field HTML
     */
    public static function get_comment_field() {
        return '<p class="comment-form-comment grid gap-1">' .
                   '<label class="text-sm fw-500 grey" for="comment">' . _x( 'Podziel się swoją opinią...', 'noun', 'textdomain' ) . '</label>' .
                   '<textarea id="comment" name="comment" cols="45" rows="8" aria-required="true" placeholder="' . esc_attr__( 'Wpisz swój komentarz...', 'textdomain' ) . '"></textarea>' .
               '</p>';
    }

    /**
     * Filters the default comment form fields
     * @param array $fields The default comment fields.
     * @return array The modified fields.
     */
    public static function custom_comment_fields( $fields ) {
        // Remove all default fields - we'll handle them in get_form_fields()
        return array();
    }
}