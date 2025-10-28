<?php

$unique_id = wp_unique_id('p-');

wp_interactivity_state(
	'daniel',
	array(
		'scrollPosition' => 0,
		"scrollPositionPercentage" => 0,
		"isModalOpen" => false,
		"isMobileMenuOpen" => false
	)
);


$images_folder = get_template_directory_uri() . "/assets/images/";
$icons_folder = get_template_directory_uri() . "/assets/icons/";


$images = $attributes["sortable_images"] ?? [];
$tags = $attributes["sortable_tags"] ?? [];

// sort images by order
usort($images, function ($a, $b) {
	return $a['order'] - $b['order'];
});

usort($tags, function ($a, $b) {
	return $a['order'] - $b['order'];
});


$button_colors = $attributes["button_colors"] ?? [];

$styles = "";

// 1. Process Color Variables
// Combine the color arrays for processing
$all_colors = array_merge($button_colors);

foreach ($all_colors as $colorObj) {
	$colorObj = (object) $colorObj;
	// The slug now contains the context (e.g., "progress-background")
	$safeSlug = esc_attr($colorObj->slug);
	$safeColor = esc_attr($colorObj->color);
	// Variable name format: --[slug]-color
	$styles .= "--{$safeSlug}-color: {$safeColor} !important;";
}


// 3. Assemble the block attributes array
$block_attributes = [
	"style" => $styles
];



?>

<div <?php echo get_block_wrapper_attributes($block_attributes); ?> data-wp-interactive="daniel" <?php echo wp_interactivity_data_wp_context(array('isOpen' => false)); ?> data-wp-watch="callbacks.logIsOpen"
	data-wp-init="actions.init">
	<div class="container   hero-grid gap-2 ">
		<div class="left grid place-center">
			<div class="socials flex items-stretch">
				<a data-wp-bind--href="state.facebook_url" title="Facebook">
					<img src="<?php echo esc_attr($icons_folder . 'facebook.svg') ?>" alt="Facebook">
				</a>
				<a data-wp-bind--href="state.instagram_url" title="Instagram">
					<img src="<?php echo esc_attr($icons_folder . 'instagram.svg') ?>" alt="Instagram">
				</a>
			</div>
			<div class="call-to-action grid">
				<div class=" my-3">
					<div class="hero-logo">
						<?php echo get_post_image($attributes["logo_image"]["media_id"], "card_medium", "image-cover"); ?>
					</div>
					<h1 class="hero-title fw-900 uppercase">
						<?php echo $attributes["content"]["title"] ?? "x" ?>
					</h1>
					<p class="hero-text text-md uppercase  my-3  text-grey">
						<?php echo $attributes["content"]["subtitle"] ?>

					</p>
					<div class="flex gap-3 py-3">
						<a href="<?php echo esc_attr($attributes["button_primary"]["url"]); ?>">

							<button class="button-primary button py-3">
								<img src="<?php echo esc_attr($icons_folder . 'phone.svg'); ?>" alt="Facebook">
								<span
									class="fw-900 uppercase"><?php echo $attributes["button_primary"]["text"] ?? "Kontakt"; ?></span>
							</button>
						</a>
						<button class="button-secondary button py-3 " data-wp-on--click="actions.openModal">
							<img src="<?php echo esc_attr($icons_folder . 'form-icon.svg') ?>" alt="Facebook">

							<span
								class="fw-900 uppercase"><?php echo $attributes["button_secondary"]["text"] ?? "Zapytanie"; ?></span>
						</button>
					</div>
				</div>
			</div>
		</div>
		<div class="right grid place-center  ">
			<div class="carousel-container">
				<div class="scroller" data-speed="fast">
					<ul class="tag-list scroller__inner">
						<?php foreach ($tags as $tag): ?>
							<li><?php echo $tag["text"] ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="scroller" data-direction="right" data-speed="slow">
					<div class="scroller__inner">
						<?php foreach ($images as $image): ?>
							<div class="scorller__slide">

								<?php
								echo get_post_image($image["media_id"], "card_medium", "image-cover");
								?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>


		</div>
	</div>
</div>