<?php
/**
 * Title: Home Services
 * Slug: pet-grooming-fse-theme/home-services
 * Categories: services, pet-grooming-fse-theme-patterns
 * Viewport width: 1440
 * Description: A heading and a link above six service cards, each with an icon, a title, a short text, the time it takes and a starting price.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Services', 'Name of the services section', 'pet-grooming-fse-theme' ); ?>"},"anchor":"services","align":"full","className":"is-style-section-surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div id="services" class="wp-block-group alignfull is-style-section-surface" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Section Heading', 'Name of the group holding a section heading', 'pet-grooming-fse-theme' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"620px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Services', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Everything your pet needs, nothing they don’t.', 'pet-grooming-fse-theme' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/#prices' ) ); ?>"><?php esc_html_e( 'See package prices', 'pet-grooming-fse-theme' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"280px"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"pet-grooming/scissors","backgroundColor":"secondary","textColor":"primary","style":{"dimensions":{"width":"48px"},"spacing":{"padding":{"top":"12px","right":"12px","bottom":"12px","left":"12px"}},"border":{"radius":"var:preset|border-radius|medium"}}} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Full groom', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Bath, dry, breed or custom cut, nails, ears and a skin and coat check.', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"},"margin":{"top":"auto"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:auto;padding-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( '2 – 3 h', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-price","fontSize":"large"} -->
<p class="is-style-price has-large-font-size"><?php esc_html_e( 'from $68', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"pet-grooming/bath","backgroundColor":"secondary","textColor":"primary","style":{"dimensions":{"width":"48px"},"spacing":{"padding":{"top":"12px","right":"12px","bottom":"12px","left":"12px"}},"border":{"radius":"var:preset|border-radius|medium"}}} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Bath and tidy', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Two-step wash, hand dry, and a tidy of the face, feet and hygiene areas.', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"},"margin":{"top":"auto"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:auto;padding-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( '1 – 1.5 h', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-price","fontSize":"large"} -->
<p class="is-style-price has-large-font-size"><?php esc_html_e( 'from $46', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"pet-grooming/dryer","backgroundColor":"secondary","textColor":"primary","style":{"dimensions":{"width":"48px"},"spacing":{"padding":{"top":"12px","right":"12px","bottom":"12px","left":"12px"}},"border":{"radius":"var:preset|border-radius|medium"}}} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'De-shed treatment', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Undercoat removal for double coats, finished with a conditioning mask.', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"},"margin":{"top":"auto"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:auto;padding-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( '1.5 – 2 h', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-price","fontSize":"large"} -->
<p class="is-style-price has-large-font-size"><?php esc_html_e( 'from $58', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"pet-grooming/dog","backgroundColor":"secondary","textColor":"primary","style":{"dimensions":{"width":"48px"},"spacing":{"padding":{"top":"12px","right":"12px","bottom":"12px","left":"12px"}},"border":{"radius":"var:preset|border-radius|medium"}}} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Puppy intro', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'A short, calm first visit to meet the sounds, the table and the dryer.', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"},"margin":{"top":"auto"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:auto;padding-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( '45 min', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-price","fontSize":"large"} -->
<p class="is-style-price has-large-font-size"><?php esc_html_e( '$32', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"pet-grooming/cat","backgroundColor":"secondary","textColor":"primary","style":{"dimensions":{"width":"48px"},"spacing":{"padding":{"top":"12px","right":"12px","bottom":"12px","left":"12px"}},"border":{"radius":"var:preset|border-radius|medium"}}} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Cat groom', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Comb-out, bath or lion cut by a cat-trained groomer in a quiet room.', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"},"margin":{"top":"auto"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:auto;padding-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( '1 – 2 h', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-price","fontSize":"large"} -->
<p class="is-style-price has-large-font-size"><?php esc_html_e( 'from $72', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"pet-grooming/paw","backgroundColor":"secondary","textColor":"primary","style":{"dimensions":{"width":"48px"},"spacing":{"padding":{"top":"12px","right":"12px","bottom":"12px","left":"12px"}},"border":{"radius":"var:preset|border-radius|medium"}}} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Nails and paws', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Clip or grind, paw pad trim and balm. Walk-ins welcome.', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"},"margin":{"top":"auto"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:auto;padding-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( '15 min', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-price","fontSize":"large"} -->
<p class="is-style-price has-large-font-size"><?php esc_html_e( '$16', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
