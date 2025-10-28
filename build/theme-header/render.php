<?php

use App\Components\Link;
$colors = $attributes["colors"] ?: [];
$styles = "";
foreach ($colors as $colorName => $color) {
	$styles .= "--" . $colorName . "-color:" . $color . "!important;";
}
$block_attributes = [
	"style" => $styles,
];
$post_placeholder = get_option("post_placeholder_media_id");
$attr_links = $attributes["links"] ?: [];

$links = array_map(function ($array) {
	return (object) $array;
}, $attr_links);


$context = [
	"hideClearInput" => true,
	"mobileNavOpen" => false
];

$logo_id = $attributes["logo"]["media_id"] ?: 0;
$searchPage = $attributes["searchPage"] ?: "";

?>
<section <?php echo get_block_wrapper_attributes($block_attributes); ?> <?php echo wp_interactivity_data_wp_context($context); ?> data-wp-interactive="theme-header"
	data-wp-on-document--scroll="callbacks.handleScroll">
	<div class="container header-areas">
		<a href="<?php echo esc_url(home_url()); ?>" title="Logo" class="brand">
			<?php if ($logo_id): ?>
				<?php echo get_post_image($logo_id, "postheader_desktop"); ?>
			<?php else: ?>
			<?php endif; ?>
		</a>
		<div class="search  items-center">
			<form action="<?php echo home_url($searchPage); ?>" method="get" class="search-form">
				<input id="search-input" type="text" name="search" placeholder="Wpisz szukaną frazę"
					data-wp-on--input="actions.handleSearchInput">
				<button class="search-button" id="search-button" type="submit">
					<img src="<?php echo esc_url(get_theme_file_uri('assets/icons/search_icon.svg')); ?>" alt="">
				</button>
				<button class="search-reset" data-wp-class--d-none="context.hideClearInput"
					data-wp-on--click="actions.handleClearSearchInput">
					<img src="<?php echo esc_url(get_theme_file_uri('assets/icons/search_close.svg')); ?>" alt="">
				</button>
			</form>
		</div>
		<div class="links">

			<nav class="hide-on-small flex gap-2 items-center">
				<?php foreach ($links as $link): ?>
					<?php echo Link::render($link, "text-sm"); ?>
				<?php endforeach; ?>
			</nav>
			<button class="hamburger hide-on-large" data-wp-on--click="actions.handleMobileNavToggle"
				data-wp-bind--aria-expanded="context.mobileNavOpen">
				<img src="<?php echo esc_url(get_theme_file_uri('assets/icons/hamburger.svg')); ?>" alt="Otwórz menu">
			</button>
		</div>
	</div>
	<nav class="mobile-nav hide-on-large" data-wp-class--active="context.mobileNavOpen">
		<button class="close-mobile-nav" data-wp-on--click="actions.handleMobileNavToggle">
			<img src="<?php echo esc_url(get_theme_file_uri('assets/icons/close_modal.svg')); ?>" alt="Zamknij menu">
		</button>
		<div class="mobile-links">
			<?php foreach ($links as $link): ?>
				<?php echo Link::render($link); ?>
			<?php endforeach; ?>
		</div>
	</nav>
</section>