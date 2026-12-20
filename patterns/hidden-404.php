<?php
/**
 * Title: Page Not Found
 * Slug: pet-grooming-fse-theme/hidden-404
 * Template Types: 404
 * Inserter: no
 * Description: The page shown for a wrong address: a friendly title, buttons and a search field beside an arch photo, over a band of useful links, then a booking band.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

?>
<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"tagName":"main","metadata":{"name":"<?php echo esc_html_x( 'Body', 'Name of the main content area group', 'pet-grooming-fse-theme' ); ?>"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Page Opener', 'Name of the first section of a page, with the breadcrumbs, title and photo', 'pet-grooming-fse-theme' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"58.33%","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"},"@tablet":{"spacing":{"padding":{"bottom":"0"}}},"@mobile":{"spacing":{"padding":{"bottom":"0"}}}},"layout":{"type":"constrained","contentSize":"620px","justifyContent":"left"}} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="padding-bottom:var(--wp--preset--spacing--70);flex-basis:58.33%"><!-- wp:breadcrumbs {"fontSize":"small"} /-->

<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'This page has', 'pet-grooming-fse-theme' ); ?><br><?php esc_html_e( 'wandered off.', 'pet-grooming-fse-theme' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'The page you are looking for has moved, or it was never here. Try one of these instead.', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'pet-grooming-fse-theme' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#book' ) ); ?>"><?php esc_html_e( 'Book appointment', 'pet-grooming-fse-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'pet-grooming-fse-theme' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search this site', 'pet-grooming-fse-theme' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'pet-grooming-fse-theme' ); ?>"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"41.67%","layout":{"type":"constrained","contentSize":"520px"}} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:41.67%"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Arch Photo', 'Name of the group holding the photo that hangs over the next section', 'pet-grooming-fse-theme' ); ?>"},"style":{"spacing":{"margin":{"bottom":"calc(var(--wp--preset--spacing--80) * -1)"}},"@tablet":{"spacing":{"margin":{"bottom":"calc(var(--wp--preset--spacing--60) * -1)"}}},"@mobile":{"spacing":{"margin":{"bottom":"calc(var(--wp--preset--spacing--60) * -1)"}}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-bottom:calc(var(--wp--preset--spacing--80) * -1)"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-arch"} -->
<figure class="wp-block-image size-full is-style-arch"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/not-found.webp" alt="<?php esc_attr_e( 'Golden spaniel puppy sitting on a tiled floor', 'pet-grooming-fse-theme' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Useful Links Band', 'Name of the band with links to other pages', 'pet-grooming-fse-theme' ); ?>"},"align":"full","className":"is-style-section-secondary","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}},"@tablet":{"spacing":{"padding":{"top":"calc(var(--wp--preset--spacing--60) * 2)"}}},"@mobile":{"spacing":{"padding":{"top":"calc(var(--wp--preset--spacing--60) * 2)"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-secondary" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Useful Links', 'Name of the row of links to other pages', 'pet-grooming-fse-theme' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"right":"46%"},"blockGap":"var:preset|spacing|20"},"dimensions":{"minHeight":"64px"},"@tablet":{"spacing":{"padding":{"right":"0"}}},"@mobile":{"spacing":{"padding":{"right":"0"}}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide" style="min-height:64px;padding-right:46%"><!-- wp:paragraph {"backgroundColor":"white","className":"is-style-pill","fontSize":"small"} -->
<p class="is-style-pill has-white-background-color has-background has-small-font-size"><a href="<?php echo esc_url( home_url( '/#prices' ) ); ?>"><?php esc_html_e( 'Prices', 'pet-grooming-fse-theme' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"backgroundColor":"white","className":"is-style-pill","fontSize":"small"} -->
<p class="is-style-pill has-white-background-color has-background has-small-font-size"><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Services', 'pet-grooming-fse-theme' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"backgroundColor":"white","className":"is-style-pill","fontSize":"small"} -->
<p class="is-style-pill has-white-background-color has-background has-small-font-size"><a href="<?php echo esc_url( home_url( '/#locations' ) ); ?>"><?php esc_html_e( 'Locations', 'pet-grooming-fse-theme' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"backgroundColor":"white","className":"is-style-pill","fontSize":"small"} -->
<p class="is-style-pill has-white-background-color has-background has-small-font-size"><a href="<?php echo esc_url( home_url( '/#faqs' ) ); ?>"><?php esc_html_e( 'FAQs', 'pet-grooming-fse-theme' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"backgroundColor":"white","className":"is-style-pill","fontSize":"small"} -->
<p class="is-style-pill has-white-background-color has-background has-small-font-size"><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'pet-grooming-fse-theme' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"pet-grooming-fse-theme/home-book"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->
