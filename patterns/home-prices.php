<?php
/**
 * Title: Home Prices
 * Slug: pet-grooming-fse-theme/home-prices
 * Categories: pet-grooming-fse-theme-patterns
 * Viewport width: 1440
 * Description: A centered heading above three package cards with a photo, a starting price, a table of prices by dog size, a checklist and a booking button.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Prices', 'Name of the prices section', 'pet-grooming-fse-theme' ); ?>"},"anchor":"prices","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div id="prices" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"metadata":{"name":"<?php echo esc_html_x( 'Section Heading', 'Name of the group holding a section heading', 'pet-grooming-fse-theme' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","style":{"typography":{"textAlign":"center"}}} -->
<p class="is-style-eyebrow has-text-align-center"><?php esc_html_e( 'Prices', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Pick a visit. We tell you the price first.', 'pet-grooming-fse-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Every visit includes nails, ears and a health check. Matting or extra time is always discussed before we start.', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"220px"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"var:preset|border-radius|medium"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/package-1.webp" alt="<?php esc_attr_e( 'Small brown and white dog standing in a white bath tub', 'pet-grooming-fse-theme' ); ?>" style="border-radius:var(--wp--preset--border-radius--medium);aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Bath and Tidy', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'For short coats and between full grooms', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-price","fontSize":"xx-large"} -->
<p class="is-style-price has-xx-large-font-size"><?php esc_html_e( 'from $46', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-lines","fontSize":"small"} -->
<figure class="wp-block-table is-style-lines has-small-font-size"><table><tbody><tr><td><?php esc_html_e( 'Small, up to 10 kg', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '$46', 'pet-grooming-fse-theme' ); ?></td></tr><tr><td><?php esc_html_e( 'Medium, 10 to 25 kg', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '$62', 'pet-grooming-fse-theme' ); ?></td></tr><tr><td><?php esc_html_e( 'Large, 25 to 40 kg', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '$82', 'pet-grooming-fse-theme' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:list {"className":"is-style-checklist","fontSize":"small"} -->
<ul class="wp-block-list is-style-checklist has-small-font-size"><!-- wp:list-item -->
<li><?php esc_html_e( 'Two-step wash and blow-dry', 'pet-grooming-fse-theme' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Face, feet and hygiene tidy', 'pet-grooming-fse-theme' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Nails and ears', 'pet-grooming-fse-theme' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"auto"}}}} -->
<div class="wp-block-buttons" style="margin-top:auto"><!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#book' ) ); ?>"><?php esc_html_e( 'Book this visit', 'pet-grooming-fse-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","backgroundColor":"secondary","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card has-secondary-background-color has-background"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"var:preset|border-radius|medium"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/package-2.webp" alt="<?php esc_attr_e( 'Two groomers trimming dogs on grooming tables in a salon', 'pet-grooming-fse-theme' ); ?>" style="border-radius:var(--wp--preset--border-radius--medium);aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"is-style-pill","backgroundColor":"highlight","textColor":"contrast","fontSize":"x-small"} -->
<p class="is-style-pill has-contrast-color has-highlight-background-color has-text-color has-background has-x-small-font-size"><?php esc_html_e( 'Most popular', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Full Groom', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Our most booked visit, about 2 hours', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-price","fontSize":"xx-large"} -->
<p class="is-style-price has-xx-large-font-size"><?php esc_html_e( 'from $68', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-lines","fontSize":"small"} -->
<figure class="wp-block-table is-style-lines has-small-font-size"><table><tbody><tr><td><?php esc_html_e( 'Small, up to 10 kg', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '$68', 'pet-grooming-fse-theme' ); ?></td></tr><tr><td><?php esc_html_e( 'Medium, 10 to 25 kg', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '$84', 'pet-grooming-fse-theme' ); ?></td></tr><tr><td><?php esc_html_e( 'Large, 25 to 40 kg', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '$104', 'pet-grooming-fse-theme' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:list {"className":"is-style-checklist","fontSize":"small"} -->
<ul class="wp-block-list is-style-checklist has-small-font-size"><!-- wp:list-item -->
<li><?php esc_html_e( 'Everything in Bath and Tidy', 'pet-grooming-fse-theme' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Breed or custom haircut', 'pet-grooming-fse-theme' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Skin and coat check', 'pet-grooming-fse-theme' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Photo sent when ready', 'pet-grooming-fse-theme' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"auto"}}}} -->
<div class="wp-block-buttons" style="margin-top:auto"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#book' ) ); ?>"><?php esc_html_e( 'Book this visit', 'pet-grooming-fse-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"var:preset|border-radius|medium"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/package-3.webp" alt="<?php esc_attr_e( 'Golden puppy having its head brushed in the bath', 'pet-grooming-fse-theme' ); ?>" style="border-radius:var(--wp--preset--border-radius--medium);aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Spa Day', 'pet-grooming-fse-theme' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'A half day of extra care', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-price","fontSize":"xx-large"} -->
<p class="is-style-price has-xx-large-font-size"><?php esc_html_e( 'from $96', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-lines","fontSize":"small"} -->
<figure class="wp-block-table is-style-lines has-small-font-size"><table><tbody><tr><td><?php esc_html_e( 'Small, up to 10 kg', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '$96', 'pet-grooming-fse-theme' ); ?></td></tr><tr><td><?php esc_html_e( 'Medium, 10 to 25 kg', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '$112', 'pet-grooming-fse-theme' ); ?></td></tr><tr><td><?php esc_html_e( 'Large, 25 to 40 kg', 'pet-grooming-fse-theme' ); ?></td><td><?php esc_html_e( '$132', 'pet-grooming-fse-theme' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:list {"className":"is-style-checklist","fontSize":"small"} -->
<ul class="wp-block-list is-style-checklist has-small-font-size"><!-- wp:list-item -->
<li><?php esc_html_e( 'Everything in Full Groom', 'pet-grooming-fse-theme' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'De-shed or mud mask', 'pet-grooming-fse-theme' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Teeth brushing and paw balm', 'pet-grooming-fse-theme' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"auto"}}}} -->
<div class="wp-block-buttons" style="margin-top:auto"><!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#book' ) ); ?>"><?php esc_html_e( 'Book this visit', 'pet-grooming-fse-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"muted","fontSize":"small"} -->
<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Giant dogs over 40 kg: add $60 to the small price.', 'pet-grooming-fse-theme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
