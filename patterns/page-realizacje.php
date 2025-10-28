<?php
/**
 * Title: page-realizacje
 * Slug: twojarealizacja/page-realizacje
 * Inserter: no
 */
?>
<!-- wp:daniel/layout {"global_colors":[{"label":"Background","slug":"background","color":"#383738"},{"label":"Links","slug":"navbar-links","color":"#383738"},{"label":"Accent","slug":"navbar-accent","color":"#0193DC"}],"mobile_navbar_links":[{"text":"O nas","url":"/onas","newTab":false,"order":1},{"text":"Realizacje","url":"/realizacje","newTab":false,"order":2},{"text":"Kontakt","url":"/kontakt","newTab":false,"order":3},{"text":"Kariera","url":"/kariera","newTab":false,"order":4}],"desktop_navbar_links":[{"text":"O nas","url":"/onas","newTab":false,"order":1},{"text":"Realizacje","url":"/realizacje","newTab":false,"order":2},{"text":"Kontakt","url":"/kontakt","newTab":false,"order":3},{"text":"Kariera","url":"/kariera","newTab":false,"order":4}],"footer_navbar_links":[{"text":"Link","url":"#","newTab":false,"order":1},{"text":"Link","url":"#","newTab":false,"order":2}],"modal_shortcode":"[hf_form slug=\u0022formularz\u0022]"} -->
<!-- wp:group {"style":{"dimensions":{"minHeight":"111vh"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group" style="min-height:111vh"><!-- wp:group {"align":"full","style":{"dimensions":{"minHeight":"30rem"},"background":{"backgroundImage":{"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/dragon_2.jpg","id":88,"source":"file","title":"dragon_2"},"backgroundSize":"cover","backgroundAttachment":"fixed"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group alignfull" style="min-height:30rem"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","className":"is-style-text-display","style":{"layout":{"selfStretch":"fit","flexSize":null},"border":{"radius":"4px"},"color":{"gradient":"linear-gradient(135deg,rgb(255,255,255) 0%,rgb(218,192,192) 99%)"}},"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-text-align-center is-style-text-display has-background has-xx-large-font-size" style="border-radius:4px;background:linear-gradient(135deg,rgb(255,255,255) 0%,rgb(218,192,192) 99%)"><?php /* Translators: 1. is the start of a 'strong' HTML element, 2. is the end of a 'strong' HTML element */ 
echo sprintf( esc_html__( '<<< %1$sRealizacje %2$s>>>', 'twojarealizacja' ), '<strong>', '</strong>' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-content {"align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} /--></div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer-columns","area":"footer"} /-->
<!-- /wp:daniel/layout -->