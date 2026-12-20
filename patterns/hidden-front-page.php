<?php
/**
 * Title: Home
 * Slug: pet-grooming-fse-theme/hidden-front-page
 * Template Types: front-page
 * Inserter: no
 * Description: The Home template. It has the theme header, the home page sections, and the theme footer.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

?>
<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"tagName":"main","metadata":{"name":"<?php echo esc_html_x( 'Body', 'Name of the main content area group', 'pet-grooming-fse-theme' ); ?>"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0"><!-- wp:pattern {"slug":"pet-grooming-fse-theme/home-hero"} /-->

<!-- wp:pattern {"slug":"pet-grooming-fse-theme/home-credentials"} /-->

<!-- wp:pattern {"slug":"pet-grooming-fse-theme/home-services"} /-->

<!-- wp:pattern {"slug":"pet-grooming-fse-theme/home-prices"} /-->

<!-- wp:pattern {"slug":"pet-grooming-fse-theme/home-process"} /-->

<!-- wp:pattern {"slug":"pet-grooming-fse-theme/home-testimonials"} /-->

<!-- wp:pattern {"slug":"pet-grooming-fse-theme/home-locations"} /-->

<!-- wp:pattern {"slug":"pet-grooming-fse-theme/home-faqs"} /-->

<!-- wp:pattern {"slug":"pet-grooming-fse-theme/home-book"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->
