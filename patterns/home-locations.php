<?php
/**
 * Title: Home Locations
 * Slug: pet-grooming-fse-theme/home-locations
 * Categories: contact, pet-grooming-fse-theme-patterns
 * Viewport width: 1440
 * Description: A heading above two salon cards, each with a photo, the address, phone, opening hours and a phone button.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Locations', 'Name of the salon locations section', 'pet-grooming-fse-theme' ); ?>"},"anchor":"locations","align":"full","className":"is-style-section-surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div id="locations" class="wp-block-group alignfull is-style-section-surface" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Section Heading', 'Name of the group holding a section heading', 'pet-grooming-fse-theme' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"620px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Locations', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Two salons, the same standards.', 'pet-grooming-fse-theme' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-style-card"><!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"var:preset|border-radius|medium"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/salon-1.webp" alt="<?php esc_attr_e( 'Bright salon room with mirrors, chairs and tall windows', 'pet-grooming-fse-theme' ); ?>" style="border-radius:var(--wp--preset--border-radius--medium);aspect-ratio:16/10;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Northgate', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( '22 Alder Road, Northgate', 'pet-grooming-fse-theme' ); ?><br><?php esc_html_e( '(555) 288-0150 · free parking', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"className":"is-style-lines","fontSize":"small"} -->
<figure class="wp-block-table is-style-lines has-small-font-size"><table class="has-fixed-layout"><tbody><tr><td><?php esc_html_e( 'Monday – Friday', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '8:00 am – 6:00 pm', 'pet-grooming-fse-theme' ); ?></td></tr><tr><td><?php esc_html_e( 'Saturday', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '9:00 am – 3:00 pm', 'pet-grooming-fse-theme' ); ?></td></tr><tr><td><?php esc_html_e( 'Sunday', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( 'Closed', 'pet-grooming-fse-theme' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="tel:+15552880150"><?php esc_html_e( 'Call Northgate', 'pet-grooming-fse-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-style-card"><!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"var:preset|border-radius|medium"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/salon-2.webp" alt="<?php esc_attr_e( 'Shop window with green shutters in a pink wall', 'pet-grooming-fse-theme' ); ?>" style="border-radius:var(--wp--preset--border-radius--medium);aspect-ratio:16/10;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Harbour', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( '5 Quay Street, Harbour', 'pet-grooming-fse-theme' ); ?><br><?php esc_html_e( '(555) 288-0177 · by the tram stop', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"className":"is-style-lines","fontSize":"small"} -->
<figure class="wp-block-table is-style-lines has-small-font-size"><table class="has-fixed-layout"><tbody><tr><td><?php esc_html_e( 'Tuesday – Saturday', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '8:30 am – 5:30 pm', 'pet-grooming-fse-theme' ); ?></td></tr><tr><td><?php esc_html_e( 'Sunday, Monday', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( 'Closed', 'pet-grooming-fse-theme' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="tel:+15552880177"><?php esc_html_e( 'Call Harbour', 'pet-grooming-fse-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
