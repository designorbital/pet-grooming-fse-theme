<?php
/**
 * Title: Footer Credits
 * Slug: pet-grooming-fse-theme/hidden-footer-credits
 * Inserter: no
 * Description: The two credit lines at the end of the footer: the copyright with the current year and the site title, then the theme and WordPress credit. The footer includes it by reference, so the year stays current even in a footer saved in the Site Editor.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Copyright and Credits', 'Name of the group holding the copyright and theme credit lines', 'pet-grooming-fse-theme' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">
<?php
printf(
	'%1$s %2$s <a href="%3$s">%4$s</a>. %5$s',
	esc_html__( '&copy;', 'pet-grooming-fse-theme' ),
	esc_html( wp_date( 'Y' ) ),
	esc_url( home_url( '/' ) ),
	esc_html( get_bloginfo( 'name', 'display' ) ),
	esc_html__( 'All rights reserved.', 'pet-grooming-fse-theme' )
);
?>
</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">
<?php
printf(
	'<a href="%1$s" target="_blank">%2$s</a> &sdot; %3$s <a href="%4$s" target="_blank">%5$s</a>',
	esc_url( 'https://designorbital.com/wordpress-theme/free-pet-grooming-fse-pet-care-wordpress-theme/' ),
	esc_html__( 'Pet Grooming FSE Theme', 'pet-grooming-fse-theme' ),
	esc_html__( 'Powered by', 'pet-grooming-fse-theme' ),
	esc_url( __( 'https://wordpress.org/', 'pet-grooming-fse-theme' ) ),
	esc_html__( 'WordPress', 'pet-grooming-fse-theme' )
);
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
