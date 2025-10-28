<?php
if (!function_exists('prettyPrint')) {
	function prettyPrint($data)
	{
		echo "<div style='background-color:rgb(27, 27, 27); padding: 1.5rem; border-radius: 2px; border: 1px solid #ccc; color : #eee; overflow-x: auto'>";
		echo '<pre>' . htmlspecialchars(print_r($data, true)) . '</pre>';
		echo "</div>";
	}
}
if (!function_exists('getArrayString')) {
	function getArrayString($string_with_items)
	{
		preg_match_all('/\[\[(.*?)\]\]/', $string_with_items, $matches);
		$array = $matches[1];
		return $array;
	}
}
if (!function_exists('capitalize')) {
	function capitalize($string)
	{
		$first_char = mb_substr($string, 0, 1, 'UTF-8');
		$rest = mb_substr($string, 1, null, 'UTF-8');
		return mb_strtoupper($first_char, 'UTF-8') . $rest;
	}
}


if (!function_exists('getCoursesCountName')) {
	function getCoursesCountName($count)
	{
		switch ($count) {
			case $count == 1:
				return "kierunek";
			case $count > 1 && $count < 5:
				return "kierunki";

			default:
				return "kierunków";
		}
	}
}

if (!function_exists('slugify')) {
	function slugify($text)
	{
		// Zastępuje te znaki polskie 
		$polish_chars = [
			'ą' => 'a',
			'ć' => 'c',
			'ę' => 'e',
			'ł' => 'l',
			'ń' => 'n',
			'ó' => 'o',
			'ś' => 's',
			'ź' => 'z',
			'ż' => 'z',
			'Ą' => 'A',
			'Ć' => 'C',
			'Ę' => 'E',
			'Ł' => 'L',
			'Ń' => 'N',
			'Ó' => 'O',
			'Ś' => 'S',
			'Ź' => 'Z',
			'Ż' => 'Z'
		];

		// Wymiana znaków
		$text = strtr($text, $polish_chars);
		// Zamiana na małe litery
		$text = strtolower($text);
		// Usuwa wszystkie znaki, które nie są liczbami, literami, odstępami ani myślnikami
		$text = preg_replace('/[^a-z0-9\s-]/', '', $text);
		// Zamienia wszystkie odstępy i powtarzające się myślniki na pojedynczy myślnik
		$text = preg_replace('/[\s]+/', '-', $text);
		$text = preg_replace('/-+/', '-', $text);
		// Przytnij myślniki na początku i na końcu
		$text = trim($text, '-');
		return $text;
	}
}

if (!function_exists('my_lazy_load_image')) {

	function my_lazy_load_image(int $media_id, string $size_prefix, string $css_class = 'lazy-load-image', array $extra_attr = []): string
	{
		// Construct the full image size names
		$small_size_name = $size_prefix . '-sm';
		$large_size_name = $size_prefix . '-lg';

		// Get the URL for the small placeholder image
		$small_image_url = wp_get_attachment_image_url($media_id, $small_size_name);
		// Get the full image tag for the large version, letting WP generate srcset/sizes
		// We'll then extract its attributes
		$large_image_html = wp_get_attachment_image($media_id, $large_size_name, false, [
			'class' => 'temp-class-for-extraction', // Use a temporary class to extract attributes
			'loading' => 'eager', // Ensure wp_get_attachment_image doesn't add native lazy load for us
		]);
		// Error handling if small image or large image HTML extraction fails
		if (!$small_image_url || empty($large_image_html)) {
			// You might want to log an error here or return a placeholder
			error_log("Missing image data for ID: {$media_id}, prefix: {$size_prefix}");
			return '';
		}
		// Use DOMDocument to parse the generated <img> tag and extract attributes
		$dom = new DOMDocument();
		@$dom->loadHTML($large_image_html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
		$img_element = $dom->getElementsByTagName('img')->item(0);

		if (!$img_element) {

			error_log("Could not parse img tag for ID: {$media_id}, prefix: {$size_prefix}");

			return '';

		}
		// Extract attributes from the large image's generated HTML
		$large_src_url = $img_element->getAttribute('src');
		$srcset_attr = $img_element->getAttribute('srcset');
		$sizes_attr = $img_element->getAttribute('sizes');
		$width_attr = $img_element->getAttribute('width');
		$height_attr = $img_element->getAttribute('height');
		$image_alt = get_post_meta($media_id, '_wp_attachment_image_alt', true);

		// Start building the final <img> tag for lazy loading

		$output = '<img ';

		// The initial 'src' should be the small placeholder

		$output .= 'src="' . esc_url($small_image_url) . '" ';
		// Add your data attributes for lazy loading
		$output .= 'data-src-small="' . esc_url($small_image_url) . '" ';
		$output .= 'data-src-large="' . esc_url($large_src_url) . '" '; // Use the actual src of the large image
		// Add srcset and sizes attributes as data attributes to be swapped later

		if (!empty($srcset_attr)) {
			$output .= 'data-srcset="' . esc_attr($srcset_attr) . '" ';
		}
		if (!empty($sizes_attr)) {
			$output .= 'data-sizes="' . esc_attr($sizes_attr) . '" ';
		}
		// Crucially, add intrinsic width and height for CLS prevention
		if (!empty($width_attr)) {
			$output .= 'width="' . esc_attr($width_attr) . '" ';
		}
		if (!empty($height_attr)) {
			$output .= 'height="' . esc_attr($height_attr) . '" ';
		}
		// Add alt text for accessibility
		$output .= 'alt="' . esc_attr($image_alt) . '" ';
		// Add the default and any custom CSS classes
		$combined_classes = $css_class;
		if (strpos($combined_classes, 'lazy-load-image') === false) { // Ensure 'lazy-load-image' is always present
			$combined_classes .= ' lazy-load-image';
		}
		$output .= 'class="' . esc_attr(trim($combined_classes)) . '" ';
		// Add any extra attributes
		foreach ($extra_attr as $attr_name => $attr_value) {
			$output .= esc_attr($attr_name) . '="' . esc_attr($attr_value) . '" ';
		}
		// Close the img tag
		$output .= '/>';
		return $output;
	}
}


if (!function_exists('get_post_image')) {
	function get_post_image(int $media_id, string $size_prefix, string $css_class = 'lazy-load-image', array $extra_attr = []): string
	{
		// Check if the provided media ID is 0 or invalid
		if ($media_id === 0) {
			// Retrieve the placeholder image ID from the WordPress options
			$placeholder_id = get_option('post_placeholder_media_id');

			// If a placeholder ID exists, use it, otherwise return an empty string
			if ($placeholder_id) {
				$media_id = $placeholder_id;
			} else {
				return '';
			}
		}
		// Call the original lazy load image function with the determined media ID
		return my_lazy_load_image($media_id, $size_prefix, $css_class, $extra_attr);
	}
}
if (!function_exists('get_queried_posts')) {
	function get_queried_posts($post_query_attributes)
	{
		$query_args = [
			'post_type' => 'post',
			'posts_per_page' => $post_query_attributes['numberOfItems'] ?? 3,
			'orderby' => $post_query_attributes['orderBy'] ?? 'date',
			'order' => $post_query_attributes['order'] ?? 'DESC',
			'category__in' => $post_query_attributes['selectedCategories'] ?? [],
		];
		if ($query_args['orderby'] === 'rand') {
			unset($query_args['order']);
		}

		// Handle no categories selected
		if (empty($post_query_attributes['selectedCategories'])) {
			unset($query_args['category__in']);
		}
		// Get the posts
		$posts = get_posts($query_args);
		return $posts;
	}
}




if (!function_exists('my_comment_form')) {

	/**
	 * Outputs a complete commenting form for use within a template.
	 *
	 * Most strings and form fields may be controlled through the `$args` array passed
	 * into the function, while you may also choose to use the {@see 'comment_form_default_fields'}
	 * filter to modify the array of default fields if you'd just like to add a new
	 * one or remove a single field. All fields are also individually passed through
	 * a filter of the {@see 'comment_form_field_$name'} where `$name` is the key used
	 * in the array of fields.
	 *
	 * @since 3.0.0
	 * @since 4.1.0 Introduced the 'class_submit' argument.
	 * @since 4.2.0 Introduced the 'submit_button' and 'submit_fields' arguments.
	 * @since 4.4.0 Introduced the 'class_form', 'title_reply_before', 'title_reply_after',
	 *              'cancel_reply_before', and 'cancel_reply_after' arguments.
	 * @since 4.5.0 The 'author', 'email', and 'url' form fields are limited to 245, 100,
	 *              and 200 characters, respectively.
	 * @since 4.6.0 Introduced the 'action' argument.
	 * @since 4.9.6 Introduced the 'cookies' default comment field.
	 * @since 5.5.0 Introduced the 'class_container' argument.
	 * @since 6.8.2 Introduced the 'novalidate' argument.
	 *
	 * @param array       $args {
	 *     Optional. Default arguments and form fields to override.
	 *
	 *     @type array $fields {
	 *         Default comment fields, filterable by default via the {@see 'comment_form_default_fields'} hook.
	 *
	 *         @type string $author  Comment author field HTML.
	 *         @type string $email   Comment author email field HTML.
	 *         @type string $url     Comment author URL field HTML.
	 *         @type string $cookies Comment cookie opt-in field HTML.
	 *     }
	 *     @type string $comment_field        The comment textarea field HTML.
	 *     @type string $must_log_in          HTML element for a 'must be logged in to comment' message.
	 *     @type string $logged_in_as         The HTML for the 'logged in as [user]' message, the Edit profile link,
	 *                                        and the Log out link.
	 *     @type string $comment_notes_before HTML element for a message displayed before the comment fields
	 *                                        if the user is not logged in.
	 *                                        Default 'Your email address will not be published.'.
	 *     @type string $comment_notes_after  HTML element for a message displayed after the textarea field.
	 *     @type string $action               The comment form element action attribute. Default '/wp-comments-post.php'.
	 *     @type bool   $novalidate           Whether the novalidate attribute is added to the comment form. Default false.
	 *     @type string $id_form              The comment form element id attribute. Default 'commentform'.
	 *     @type string $id_submit            The comment submit element id attribute. Default 'submit'.
	 *     @type string $class_container      The comment form container class attribute. Default 'comment-respond'.
	 *     @type string $class_form           The comment form element class attribute. Default 'comment-form'.
	 *     @type string $class_submit         The comment submit element class attribute. Default 'submit'.
	 *     @type string $name_submit          The comment submit element name attribute. Default 'submit'.
	 *     @type string $title_reply          The translatable 'reply' button label. Default 'Leave a Reply'.
	 *     @type string $title_reply_to       The translatable 'reply-to' button label. Default 'Leave a Reply to %s',
	 *                                        where %s is the author of the comment being replied to.
	 *     @type string $title_reply_before   HTML displayed before the comment form title.
	 *                                        Default: '<h3 id="reply-title" class="comment-reply-title">'.
	 *     @type string $title_reply_after    HTML displayed after the comment form title.
	 *                                        Default: '</h3>'.
	 *     @type string $cancel_reply_before  HTML displayed before the cancel reply link.
	 *     @type string $cancel_reply_after   HTML displayed after the cancel reply link.
	 *     @type string $cancel_reply_link    The translatable 'cancel reply' button label. Default 'Cancel reply'.
	 *     @type string $label_submit         The translatable 'submit' button label. Default 'Post a comment'.
	 *     @type string $submit_button        HTML format for the Submit button.
	 *                                        Default: '<input name="%1$s" type="submit" id="%2$s" class="%3$s" value="%4$s" />'.
	 *     @type string $submit_field         HTML format for the markup surrounding the Submit button and comment hidden
	 *                                        fields. Default: '<p class="form-submit">%1$s %2$s</p>', where %1$s is the
	 *                                        submit button markup and %2$s is the comment hidden fields.
	 *     @type string $format               The comment form format. Default 'xhtml'. Accepts 'xhtml', 'html5'.
	 * }
	 * @param int|WP_Post $post Optional. Post ID or WP_Post object to generate the form for. Default current post.*/
	function my_comment_form($args = array(), $post = null)
	{
		$post = get_post($post);

		// Exit the function if the post is invalid or comments are closed.
		if (!$post || !comments_open($post)) {
			/**
			 * Fires after the comment form if comments are closed.
			 *
			 * For backward compatibility, this action also fires if comment_form()
			 * is called with an invalid post object or ID.
			 *
			 * @since 3.0.0
			 */
			do_action('comment_form_comments_closed');

			return;
		}

		$post_id = $post->ID;
		$commenter = wp_get_current_commenter();
		$user = wp_get_current_user();
		$user_identity = $user->exists() ? $user->display_name : '';

		$args = wp_parse_args($args);
		if (!isset($args['format'])) {
			$args['format'] = current_theme_supports('html5', 'comment-form') ? 'html5' : 'xhtml';
		}

		$req = get_option('require_name_email');
		$html5 = 'html5' === $args['format'];

		// Define attributes in HTML5 or XHTML syntax.
		$required_attribute = ($html5 ? ' required' : ' required="required"');
		$checked_attribute = ($html5 ? ' checked' : ' checked="checked"');

		// Identify required fields visually and create a message about the indicator.
		$required_indicator = ' ' . wp_required_field_indicator();
		$required_text = ' ' . wp_required_field_message();

		$fields = array(
			'author' => sprintf(
				'<p class="comment-form-author">%s %s</p>',
				sprintf(
					'<label for="author">%s%s</label>',
					__('Name'),
					($req ? $required_indicator : '')
				),
				sprintf(
					'<input id="author" name="author" type="text" value="%s" size="30" maxlength="245" autocomplete="name"%s />',
					esc_attr($commenter['comment_author']),
					($req ? $required_attribute : '')
				)
			),
			'email' => sprintf(
				'<p class="comment-form-email">%s %s</p>',
				sprintf(
					'<label for="email">%s%s</label>',
					__('Email'),
					($req ? $required_indicator : '')
				),
				sprintf(
					'<input id="email" name="email" %s value="%s" size="30" maxlength="100" aria-describedby="email-notes" autocomplete="email"%s />',
					($html5 ? 'type="email"' : 'type="text"'),
					esc_attr($commenter['comment_author_email']),
					($req ? $required_attribute : '')
				)
			),
			'url' => sprintf(
				'<p class="comment-form-url">%s %s</p>',
				sprintf(
					'<label for="url">%s</label>',
					__('Website')
				),
				sprintf(
					'<input id="url" name="url" %s value="%s" size="30" maxlength="200" autocomplete="url" />',
					($html5 ? 'type="url"' : 'type="text"'),
					esc_attr($commenter['comment_author_url'])
				)
			),
		);

		if (has_action('set_comment_cookies', 'wp_set_comment_cookies') && get_option('show_comments_cookies_opt_in')) {
			$consent = empty($commenter['comment_author_email']) ? '' : $checked_attribute;

			$fields['cookies'] = sprintf(
				'<p class="comment-form-cookies-consent">%s %s</p>',
				sprintf(
					'<input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"%s />',
					$consent
				),
				sprintf(
					'<label for="wp-comment-cookies-consent">%s</label>',
					__('Save my name, email, and website in this browser for the next time I comment.')
				)
			);

			// Ensure that the passed fields include cookies consent.
			if (isset($args['fields']) && !isset($args['fields']['cookies'])) {
				$args['fields']['cookies'] = $fields['cookies'];
			}
		}

		/**
		 * Filters the default comment form fields.
		 *
		 * @since 3.0.0
		 *
		 * @param string[] $fields Array of the default comment fields.
		 */
		$fields = apply_filters('comment_form_default_fields', $fields);

		$defaults = array(
			'fields' => $fields,
			'comment_field' => sprintf(
				'<p class="comment-form-comment">%s %s</p>',
				sprintf(
					'<label for="comment">%s%s</label>',
					_x('Comment', 'noun'),
					$required_indicator
				),
				'<textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525"' . $required_attribute . '></textarea>'
			),
			'must_log_in' => sprintf(
				'<p class="must-log-in">%s</p>',
				sprintf(
					/* translators: %s: Login URL. */
					__('You must be <a href="%s">logged in</a> to post a comment.'),
					/** This filter is documented in wp-includes/link-template.php */
					wp_login_url(apply_filters('the_permalink', get_permalink($post_id), $post_id))
				)
			),
			'logged_in_as' => sprintf(
				'<p class="logged-in-as">%s%s</p>',
				sprintf(
					/* translators: 1: User name, 2: Edit user link, 3: Logout URL. */
					__('Logged in as %1$s. <a href="%2$s">Edit your profile</a>. <a href="%3$s">Log out?</a>'),
					$user_identity,
					get_edit_user_link(),
					/** This filter is documented in wp-includes/link-template.php */
					wp_logout_url(apply_filters('the_permalink', get_permalink($post_id), $post_id))
				),
				$required_text
			),
			'comment_notes_before' => sprintf(
				'<p class="comment-notes">%s%s</p>',
				sprintf(
					'<span id="email-notes">%s</span>',
					__('Your email address will not be published.')
				),
				$required_text
			),
			'comment_notes_after' => '',
			'action' => site_url('/wp-comments-post.php'),
			'novalidate' => false,
			'id_form' => 'commentform',
			'id_submit' => 'submit',
			'class_container' => 'comment-respond',
			'class_form' => 'comment-form',
			'class_submit' => 'submit',
			'name_submit' => 'submit',
			'title_reply' => __('Leave a Reply'),
			/* translators: %s: Author of the comment being replied to. */
			'title_reply_to' => __('Leave a Reply to %s'),
			'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
			'title_reply_after' => '</h3>',
			'cancel_reply_before' => ' <small>',
			'cancel_reply_after' => '</small>',
			'cancel_reply_link' => __('Cancel reply'),
			'label_submit' => __('Post Comment'),
			'submit_button' => '<input name="%1$s" type="submit" id="%2$s" class="%3$s" value="%4$s" />',
			'submit_field' => '<p class="form-submit">%1$s %2$s</p>',
			'format' => 'xhtml',
		);

		/**
		 * Filters the comment form default arguments.
		 *
		 * Use {@see 'comment_form_default_fields'} to filter the comment fields.
		 *
		 * @since 3.0.0
		 *
		 * @param array $defaults The default comment form arguments.
		 */
		$args = wp_parse_args($args, apply_filters('comment_form_defaults', $defaults));

		// Ensure that the filtered arguments contain all required default values.
		$args = array_merge($defaults, $args);

		// Remove `aria-describedby` from the email field if there's no associated description.
		if (isset($args['fields']['email']) && !str_contains($args['comment_notes_before'], 'id="email-notes"')) {
			$args['fields']['email'] = str_replace(
				' aria-describedby="email-notes"',
				'',
				$args['fields']['email']
			);
		}

		/**
		 * Fires before the comment form.
		 *
		 * @since 3.0.0
		 */
		do_action('comment_form_before');
		?>
		<div id="respond" class="<?php echo esc_attr($args['class_container']); ?>">
			<?php
			echo $args['title_reply_before'];

			comment_form_title($args['title_reply'], $args['title_reply_to'], true, $post_id);

			if (get_option('thread_comments')) {
				echo $args['cancel_reply_before'];

				cancel_comment_reply_link($args['cancel_reply_link']);

				echo $args['cancel_reply_after'];
			}

			echo $args['title_reply_after'];

			if (get_option('comment_registration') && !is_user_logged_in()):

				echo $args['must_log_in'];
				/**
				 * Fires after the HTML-formatted 'must log in after' message in the comment form.
				 *
				 * @since 3.0.0
				 */
				do_action('comment_form_must_log_in_after');

			else:

				printf(
					'<form action="%s" method="post" id="%s" class="%s"%s>',
					esc_url($args['action']),
					esc_attr($args['id_form']),
					esc_attr($args['class_form']),
					($args['novalidate'] ? ' novalidate' : '')
				);

				/**
				 * Fires at the top of the comment form, inside the form tag.
				 *
				 * @since 3.0.0
				 */
				do_action('comment_form_top');

				if (is_user_logged_in()):

					/**
					 * Filters the 'logged in' message for the comment form for display.
					 *
					 * @since 3.0.0
					 *
					 * @param string $args_logged_in The HTML for the 'logged in as [user]' message,
					 *                               the Edit profile link, and the Log out link.
					 * @param array  $commenter      An array containing the comment author's
					 *                               username, email, and URL.
					 * @param string $user_identity  If the commenter is a registered user,
					 *                               the display name, blank otherwise.
					 */
					echo apply_filters('comment_form_logged_in', $args['logged_in_as'], $commenter, $user_identity);

					/**
					 * Fires after the is_user_logged_in() check in the comment form.
					 *
					 * @since 3.0.0
					 *
					 * @param array  $commenter     An array containing the comment author's
					 *                              username, email, and URL.
					 * @param string $user_identity If the commenter is a registered user,
					 *                              the display name, blank otherwise.
					 */
					do_action('comment_form_logged_in_after', $commenter, $user_identity);

				else:

					echo $args['comment_notes_before'];

				endif;

				// Prepare an array of all fields, including the textarea.
				$comment_fields = array('comment' => $args['comment_field']) + (array) $args['fields'];

				/**
				 * Filters the comment form fields, including the textarea.
				 *
				 * @since 4.4.0
				 *
				 * @param array $comment_fields The comment fields.
				 */
				$comment_fields = apply_filters('comment_form_fields', $comment_fields);

				// Get an array of field names, excluding the textarea.
				$comment_field_keys = array_diff(array_keys($comment_fields), array('comment'));

				// Get the first and the last field name, excluding the textarea.
				$first_field = reset($comment_field_keys);
				$last_field = end($comment_field_keys);

				foreach ($comment_fields as $name => $field) {

					if ('comment' === $name) {

						/**
						 * Filters the content of the comment textarea field for display.
						 *
						 * @since 3.0.0
						 *
						 * @param string $args_comment_field The content of the comment textarea field.
						 */
						echo apply_filters('comment_form_field_comment', $field);

						echo $args['comment_notes_after'];

					} elseif (!is_user_logged_in()) {

						if ($first_field === $name) {
							/**
							 * Fires before the comment fields in the comment form, excluding the textarea.
							 *
							 * @since 3.0.0
							 */
							do_action('comment_form_before_fields');
						}

						/**
						 * Filters a comment form field for display.
						 *
						 * The dynamic portion of the hook name, `$name`, refers to the name
						 * of the comment form field.
						 *
						 * Possible hook names include:
						 *
						 *  - `comment_form_field_comment`
						 *  - `comment_form_field_author`
						 *  - `comment_form_field_email`
						 *  - `comment_form_field_url`
						 *  - `comment_form_field_cookies`
						 *
						 * @since 3.0.0
						 *
						 * @param string $field The HTML-formatted output of the comment form field.
						 */
						echo apply_filters("comment_form_field_{$name}", $field) . "\n";

						if ($last_field === $name) {
							/**
							 * Fires after the comment fields in the comment form, excluding the textarea.
							 *
							 * @since 3.0.0
							 */
							do_action('comment_form_after_fields');
						}
					}
				}

				$submit_button = sprintf(
					$args['submit_button'],
					esc_attr($args['name_submit']),
					esc_attr($args['id_submit']),
					esc_attr($args['class_submit']),
					esc_attr($args['label_submit'])
				);

				/**
				 * Filters the submit button for the comment form to display.
				 *
				 * @since 4.2.0
				 *
				 * @param string $submit_button HTML markup for the submit button.
				 * @param array  $args          Arguments passed to comment_form().
				 */
				$submit_button = apply_filters('comment_form_submit_button', $submit_button, $args);

				$submit_field = sprintf(
					$args['submit_field'],
					$submit_button,
					get_comment_id_fields($post_id)
				);

				/**
				 * Filters the submit field for the comment form to display.
				 *
				 * The submit field includes the submit button, hidden fields for the
				 * comment form, and any wrapper markup.
				 *
				 * @since 4.2.0
				 *
				 * @param string $submit_field HTML markup for the submit field.
				 * @param array  $args         Arguments passed to comment_form().
				 */
				echo apply_filters('comment_form_submit_field', $submit_field, $args);

				/**
				 * Fires at the bottom of the comment form, inside the closing form tag.
				 *
				 * @since 1.5.0
				 *
				 * @param int $post_id The post ID.
				 */
				do_action('comment_form', $post_id);

				echo '</form>';

			endif;
			?>
		</div><!-- #respond -->
		<?php

		/**
		 * Fires after the comment form.
		 *
		 * @since 3.0.0
		 */
		do_action('comment_form_after');
	}

}
