<?php
/**
 * Title: Footer
 * Slug: pet-grooming-fse-theme/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Viewport width: 1440
 * Description: The theme’s footer, on the text color. It has the site title with a short text, a menu, contact details, and a row with the copyright and social links.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Footer', 'Name of the footer group', 'pet-grooming-fse-theme' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|60"},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|base"}}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"50%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"340px","justifyContent":"left"}} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:site-title {"level":0,"fontSize":"x-large"} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Professional dog and cat grooming in Northgate and Harbour.', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"fontSize":"small","layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php echo esc_attr_x( 'Footer', 'Accessible name of the footer navigation', 'pet-grooming-fse-theme' ); ?>"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Prices', 'pet-grooming-fse-theme' ); ?>","url":"<?php echo esc_url( home_url( '/#prices' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Services', 'pet-grooming-fse-theme' ); ?>","url":"<?php echo esc_url( home_url( '/#services' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Locations', 'pet-grooming-fse-theme' ); ?>","url":"<?php echo esc_url( home_url( '/#locations' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'FAQs', 'pet-grooming-fse-theme' ); ?>","url":"<?php echo esc_url( home_url( '/#faqs' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Blog', 'pet-grooming-fse-theme' ); ?>","url":"<?php echo esc_url( home_url( '/blog/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Book a visit', 'pet-grooming-fse-theme' ); ?>","url":"<?php echo esc_url( home_url( '/#book' ) ); ?>","kind":"custom"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"25%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><strong><?php esc_html_e( 'Northgate', 'pet-grooming-fse-theme' ); ?></strong><br><?php esc_html_e( '22 Alder Road', 'pet-grooming-fse-theme' ); ?><br><?php esc_html_e( '(555) 288-0150', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><strong><?php esc_html_e( 'Harbour', 'pet-grooming-fse-theme' ); ?></strong><br><?php esc_html_e( '5 Quay Street', 'pet-grooming-fse-theme' ); ?><br><?php esc_html_e( '(555) 288-0177', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Copyright and Social Links', 'Name of the group holding the copyright and social links', 'pet-grooming-fse-theme' ); ?>"},"align":"wide","style":{"border":{"top":{"color":"var:preset|color|muted","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--muted);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:pattern {"slug":"pet-grooming-fse-theme/hidden-footer-credits"} /-->

<!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<ul class="wp-block-social-links has-small-icon-size is-style-logos-only"><!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"tiktok"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
