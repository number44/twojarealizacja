<?php
/**
 * Title: page-testing
 * Slug: twojarealizacja/page-testing
 * Inserter: no
 */
?>
<!-- wp:daniel/layout {"global_colors":[{"label":"Background","slug":"background","color":"#383738"},{"label":"Links","slug":"navbar-links","color":"#383738"},{"label":"Accent","slug":"navbar-accent","color":"#0193DC"}],"mobile_navbar_links":[{"text":"O nas","url":"/onas","newTab":false,"order":1},{"text":"Realizacje","url":"/realizacje","newTab":false,"order":2},{"text":"Kontakt","url":"/kontakt","newTab":false,"order":3},{"text":"Kariera","url":"/kariera","newTab":false,"order":4}],"desktop_navbar_links":[{"text":"Link","url":"#","newTab":false,"order":1},{"text":"Link","url":"#","newTab":false,"order":2}],"footer_navbar_links":[{"text":"Link","url":"#","newTab":false,"order":1},{"text":"Link","url":"#","newTab":false,"order":2}],"modal_shortcode":"[hf_form slug=\u0022formularz\u0022]"} -->
<!-- wp:group {"style":{"dimensions":{"minHeight":"100vh"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="min-height:100vh"><!-- wp:group {"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:social-links -->
<ul class="wp-block-social-links"><!-- wp:social-link {"url":"ssssss","service":"facebook"} /-->

<!-- wp:social-link {"url":"ssss","service":"instagram"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:image {"width":"177px","height":"auto","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/SiteIcon.png" alt="" class="" style="width:177px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php /* Translators: 1. is the start of a 'strong' HTML element, 2. is the end of a 'strong' HTML element */ 
echo sprintf( esc_html__( '%1$sTwoja Realizacja%2$s', 'twojarealizacja' ), '<strong>', '</strong>' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php /* Translators: 1. is a 'br' HTML element */ 
echo sprintf( esc_html__( 'asdasdasdasdsadasd%1$ssdasdasdasdasd', 'twojarealizacja' ), '<br>' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left","verticalAlignment":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"textAlign":"center","backgroundColor":"muted-olive","textColor":"off-white-cream","className":"is-style-fill","style":{"border":{"radius":"3px"},"elements":{"link":{"color":{"text":"var:preset|color|off-white-cream"}}}}} -->
<div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-off-white-cream-color has-muted-olive-background-color has-text-color has-background has-link-color has-text-align-center wp-element-button" style="border-radius:3px"><?php esc_html_e('asdasdasdasdasdasd', 'twojarealizacja');?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"layout":{"columnSpan":1,"rowSpan":1}}} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/dragon_2-edited.jpg" alt="" class=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:daniel/layout -->