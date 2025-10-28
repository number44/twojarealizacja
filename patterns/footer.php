<?php
/**
 * Title: footer
 * Slug: twojarealizacja/footer
 * Inserter: no
 */
?>
<!-- wp:group {"className":"is-style-section-5","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}},"elements":{"link":{"color":{"text":"var:preset|color|dark-charcoal"}}},"color":{"gradient":"linear-gradient(0deg,rgb(235,236,226) 0%,rgba(255,255,255,0) 100%)"}},"textColor":"dark-charcoal","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-section-5 has-dark-charcoal-color has-text-color has-background has-link-color" style="background:linear-gradient(0deg,rgb(235,236,226) 0%,rgba(255,255,255,0) 100%);padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:site-logo /-->

<!-- wp:navigation /--></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"var:preset|spacing|70"} -->
<div style="height:var(--wp--preset--spacing--70)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php /* Translators: 1. is the start of a 'a' HTML element, 2. is the end of a 'a' HTML element */ 
echo sprintf( esc_html__( 'Copyright 2006-2025 %1$s© twojarealizacja.pl.%2$s Wszystkie prawa zastrzeżone.', 'twojarealizacja' ), '<a href="' . esc_url( 'http://localhost/' ) . '" data-type="page" data-id="160">', '</a>' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php /* Translators: 1. is the start of a 'a' HTML element, 2. is the end of a 'a' HTML element */ 
echo sprintf( esc_html__( 'Designed  with %1$sDaniel%2$s', 'twojarealizacja' ), '<a href="' . esc_url( 'https://wordpress.org' ) . '" rel="nofollow">', '</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->