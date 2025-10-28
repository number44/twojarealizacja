<?php

$colors = $attributes["colors"] ?: [];
$styles = "";
foreach ($colors as $colorName => $color) {
	$styles .= "--" . $colorName . "-color:" . $color . "!important;";
}
$block_attributes = [
	"style" => $styles
];
$context = [];
?>
<div <?php echo get_block_wrapper_attributes($block_attributes); ?> data-wp-interactive="block-starter" <?php echo wp_interactivity_data_wp_context($context); ?>>

	<div class="container">
		<?php
		$strUppercase = str_replace("-", " ", strtoupper("block-starter"));
		echo $strUppercase;
		?>
	</div>
</div>