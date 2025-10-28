<?php

$unique_id = wp_unique_id('p-');

$facebookId = $attributes["socials"]["facebook"] ?? "";
$instagramId = $attributes["socials"]["instagram"] ?? "";
$facebookUrl = "https://www.facebook.com/" . urlencode($facebookId);
$instagramUrl = "https://www.instagram.com/" . urlencode($instagramId);
wp_interactivity_state(
	'daniel',
	array(
		'scrollPosition' => 0,
		"scrollPositionPercentage" => 0,
		"isModalOpen" => false,
		"isMobileMenuOpen" => false,
		"facebook_url" => $facebookUrl,
		"instagram_url" => $instagramUrl,
	)
);


$icons_folder = get_template_directory_uri() . "/assets/icons/";
$images_folder = get_template_directory_uri() . "/assets/images/";

$desktop_navbar_links = $attributes["desktop_navbar_links"] ?? [];
$footer_navbar_links = $attributes["footer_navbar_links"] ?? [];
$mobile_navbar_links = $attributes["mobile_navbar_links"] ?? [];

$facebookId = $attributes["socials"]["facebook"];
$instagramId = $attributes["socials"]["instagram"];

// Standard URL structures for profiles:
// Facebook: https://www.facebook.com/USER_ID_OR_USERNAME
// Instagram: https://www.instagram.com/USER_ID_OR_USERNAME



// Changed $colors to use the new attributes
$progress_colors = $attributes["progress_colors"] ?? [];
$navbar_colors = $attributes["navbar_colors"] ?? [];

$styles = "";

// 1. Process Color Variables
// Combine the color arrays for processing
$all_colors = array_merge($progress_colors, $navbar_colors);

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
	data-wp-on-window--scroll="actions.handleScroll" data-wp-init="actions.init">
	<ul class="shapes">
		<li></li>
		<li></li>
		<li></li>
		<li></li>
		<li></li>
		<li></li>
		<li></li>
		<li></li>
	</ul>
	<div class="app-layout ">
		<div class="scroll-indicator">
			<div class="progress"></div>
		</div>
		<header class="header shadow grid " data-wp-class--scrolled="callbacks.isNavScrolled">
			<nav class="container">
				<?php
				echo render_block([
					'blockName' => 'core/site-logo',
					"attrs" => ["className" => "brand"]
				]);
				?>
				<ul class="navigation flex justify-end h-full navigation gap-2 px-3">

					<?php foreach ($desktop_navbar_links as $link): ?>
						<?php
						$current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

						$link_url = home_url() . esc_url($link["url"]);
						$is_active = ($current_url === $link_url) ? ' active' : '';
						?>
						<li class="hide-on-small">
							<a title="<?php echo $link["text"] ?>" class="fw-400 text-md uppercase"
								href="<?php echo $link_url; ?>" class="<?php echo $is_active; ?>">
								<?php echo strtoupper($link["text"]); ?>
							</a>
						</li>
					<?php endforeach; ?>
					<li class="navigation-cta-button py-1 px-1 hide-on-small">
						<button data-wp-on--click="actions.openModal"
							class="button  flex items-center square  fw-500 text-sm uppercase"><span>Kontakt</span>
							<img src="<?php echo esc_attr($icons_folder . 'form-icon.svg') ?>" alt="Facebook">
						</button>
					</li>
				</ul>
				<div class="socials flex items-stretch">
					<a href="<?php echo esc_attr($facebookUrl); ?>" title="Facebook">
						<img src="<?php echo esc_attr($icons_folder . 'facebook.svg') ?>" alt="Facebook">
					</a>
					<a href="<?php echo esc_attr($instagramUrl); ?>" title="Instagram">
						<img src="<?php echo esc_attr($icons_folder . 'instagram.svg') ?>" alt="Instagram">
					</a>
					<button data-wp-on--click="actions.openModal"
						class="button   flex items-center square  fw-500 text-sm uppercase hide-on-large">
						<img src="<?php echo esc_attr($icons_folder . 'form-icon.svg') ?>" alt="Formularz">
					</button>
					<button title="Menu" data-wp-on--click="actions.openMobileMenu"
						class="hide-on-large open-menu-button button   flex items-center square  fw-500 text-sm uppercase ">
						<img src="<?php echo esc_attr($icons_folder . 'hamburger.svg') ?>" alt="Menu">
					</button>

				</div>
			</nav>
		</header>
		<aside class="aside hide-on-large" data-wp-class--show-mobile="state.isMobileMenuOpen">
			<div class="flex justify-end items-center">
				<button class="close-modal-button mx-3 my-3" data-wp-on--click="actions.closeMobileMenu">
					<img src="<?php echo esc_attr($icons_folder . 'close.svg') ?>" alt="Close">
				</button>
			</div>
			<div class="logo-mobile grid place-center">
				<img src="<?php echo esc_attr($images_folder . 'logo-transparent-background.png') ?>"
					alt="TwojaRealizacja.pl">
			</div>
			<div class="mobile-link-list my-3">

				<?php foreach ($mobile_navbar_links as $link): ?>
					<?php
					$current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

					$link_url = home_url() . esc_url($link["url"]);
					$is_active = ($current_url === $link_url) ? ' active' : '';
					?>
					<a data-wp-on--click="actions.closeMobileMenu" class="fw-400 text-md uppercase mobile-link"
						href="<?php echo $link_url; ?>" title="<?php echo $link["text"]; ?>"
						class="<?php echo $is_active; ?>">
						<?php echo strtoupper($link["text"]); ?>
					</a>
				<?php endforeach; ?>
			</div>
			<div class="flex justify-center items-center">
				<button data-wp-on--click="actions.openModal"
					class="button button--circle  flex items-center py-3 px-3 fw-500 text-sm uppercase">
					<img src="<?php echo esc_attr($icons_folder . 'phone.svg') ?>" alt="Formularz">
				</button>
			</div>
		</aside>
		<main class="main">
			<?= $content ?>
		</main>
		<footer class="footer d-none">

			<div class="container py-3 grid-3">
				<div class="logo-footer grid place-center">
					<img src="<?php echo esc_attr($images_folder . 'logo-footer.png') ?>" alt="Close">
				</div>
				<div class="flex flex-col items-start gap-1  py-3">
					<p class="text-grey text-md uppercase">Strony :</p>
					<?php foreach ($desktop_navbar_links as $link): ?>
						<?php
						$current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

						$link_url = home_url() . esc_url($link["url"]);
						$is_active = ($current_url === $link_url) ? ' active' : '';
						?>
						<li class="">
							<a title="<?php echo $link["text"] ?>" class="fw-400 text-md uppercase text-grey"
								href="<?php echo $link_url; ?>" class="<?php echo $is_active; ?>">
								<?php echo strtoupper($link["text"]); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</div>
				<div class="flex flex-col gap-2 py-3">
					<p class="text-grey">TwojaRealizacja.pl</p>
					<div class="grid grid-place-start">

						<p class="text-sm text-grey uppercase">Łódź</p>
						<p class="text-sm text-grey uppercase">ul. Gontowa 26</p>
					</div>
				</div>
			</div>
			<div class="container my-3 px-3 gap-2  py-3 my-1 grid grid-2 justify-between items-center">
				<p class="grid-span-2 small-flex-center uppercase flex gap-2 text-sm text-grey">Copyright 2006-2025 ©
					TwojaRealizacja.pl.
					Wszystkie
					prawa
					zastrzeżone.
				</p>

				<p class="flex small-flex-center flex-wrap justify-end uppercase text-right  gap-2 text-sm text-grey">
					Dev : Daniel</p>
			</div>
		</footer>

	</div>

	<div class="daniel-modal-container" data-wp-class--is-open="state.isModalOpen">
		<div class="daniel-modal-overlay" data-wp-on--click="actions.closeModal"></div>
		<div class="daniel-modal-content">
			<div class="flex justify-between items-center">
				<h3 class="text-xxl fw-900 my-3">Kontakt</h3>
				<button class="close-modal-button" data-wp-on--click="actions.closeModal">
					<img src="<?php echo esc_attr($icons_folder . 'close.svg') ?>" alt="Close">
				</button>
			</div>

			<div class="reform">

				<?php
				$shortcode = $attributes["modal_shortcode"];
				if (!empty($shortcode)) {
					?>
					<?php
					echo do_shortcode($shortcode);
				}
				?>
			</div>

		</div>


	</div>

</div>