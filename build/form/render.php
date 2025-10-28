<?php

$unique_id = wp_unique_id('p-');

wp_interactivity_state(
	'daniel',
	array(
		'scrollPosition' => 0,
	)
);

$colors = $attributes["colors"] ?? [];

$styles = "";

// 1. Process Color Variables
foreach ($colors as $colorName => $color) {
	// Escaping the color value is good practice, though often not strictly necessary for simple hex/name values
	$safeColor = esc_attr($color);
	$styles .= "--" . esc_attr($colorName) . "-color: {$safeColor} !important;";
}


// 3. Assemble the block attributes array
$block_attributes = [
	"style" => $styles
];



$shortcode = $attributes["shortcode"] ?? "";

?>

<div <?php echo get_block_wrapper_attributes($block_attributes); ?> data-wp-interactive="daniel" <?php echo wp_interactivity_data_wp_context(array('isOpen' => false)); ?> data-wp-watch="callbacks.logIsOpen"
	data-wp-on-window--scroll="actions.handleScroll">

	<?php

	echo do_shortcode($shortcode);

	?>
</div>