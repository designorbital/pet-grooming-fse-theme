<?php
/**
 * Pet Grooming FSE Theme functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

// Loads style.css in the editors too, then the few overrides only the editors need.
if ( ! function_exists( 'pet_grooming_fse_theme_register_editor_styles' ) ) :
	/**
	 * Adds style.css and editor-style.css as editor stylesheets.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @return void
	 */
	function pet_grooming_fse_theme_register_editor_styles() {
		add_editor_style( array( 'style.css', 'assets/css/editor-style.css' ) );
	}
endif;
add_action( 'after_setup_theme', 'pet_grooming_fse_theme_register_editor_styles' );

if ( ! function_exists( 'pet_grooming_fse_theme_add_theme_support' ) ) :
	/**
	 * Adds HTML5 support for navigation widgets, so their lists render inside a
	 * nav element. Block themes already get core's other HTML5 features, and this
	 * call merges with them.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @return void
	 */
	function pet_grooming_fse_theme_add_theme_support() {
		add_theme_support( 'html5', array( 'navigation-widgets' ) );
	}
endif;
add_action( 'after_setup_theme', 'pet_grooming_fse_theme_add_theme_support' );

if ( ! function_exists( 'pet_grooming_fse_theme_enqueue_styles' ) ) :
	/**
	 * Enqueues styles.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @return void
	 */
	function pet_grooming_fse_theme_enqueue_styles() {
		// Use the minified stylesheet unless script debugging is on, as Twenty Twenty-Five does.
		$suffix = SCRIPT_DEBUG ? '' : '.min';
		$src    = 'style' . $suffix . '.css';

		// Register theme stylesheet.
		wp_register_style(
			'pet-grooming-fse-theme-style',
			get_parent_theme_file_uri( $src ),
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);

		// Let WordPress inline the stylesheet, so it is not a render-blocking request.
		wp_style_add_data( 'pet-grooming-fse-theme-style', 'path', get_parent_theme_file_path( $src ) );

		// Enqueue theme stylesheet.
		wp_enqueue_style( 'pet-grooming-fse-theme-style' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'pet_grooming_fse_theme_enqueue_styles' );

if ( ! function_exists( 'pet_grooming_fse_theme_register_pattern_categories' ) ) :
	/**
	 * Registers the theme's own pattern category. The patterns also use core's,
	 * such as Services and Testimonials.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @return void
	 */
	function pet_grooming_fse_theme_register_pattern_categories() {
		register_block_pattern_category(
			'pet-grooming-fse-theme-patterns',
			array(
				'label'       => _x( 'Pet Grooming FSE Theme Patterns', 'Block pattern category', 'pet-grooming-fse-theme' ),
				'description' => __( 'Sections designed for the Pet Grooming FSE Theme theme.', 'pet-grooming-fse-theme' ),
			)
		);
	}
endif;
add_action( 'init', 'pet_grooming_fse_theme_register_pattern_categories' );

if ( ! function_exists( 'pet_grooming_fse_theme_breadcrumb_items' ) ) :
	/**
	 * Adds the blog page to the Breadcrumbs block before a blog category, tag,
	 * author or date, as core leaves it out.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @param array[] $items Breadcrumb items, each with a label and an optional URL.
	 * @return array[] The changed items.
	 */
	function pet_grooming_fse_theme_breadcrumb_items( $items ) {
		$blog_page = (int) get_option( 'page_for_posts' );

		if ( ! $blog_page || ! ( is_category() || is_tag() || is_author() || is_date() ) ) {
			return $items;
		}

		$position = isset( $items[0]['url'] ) && home_url( '/' ) === $items[0]['url'] ? 1 : 0;
		$blog     = array(
			'label' => get_the_title( $blog_page ),
			'url'   => get_permalink( $blog_page ),
		);
		array_splice( $items, $position, 0, array( $blog ) );

		return $items;
	}
endif;
add_filter( 'block_core_breadcrumbs_items', 'pet_grooming_fse_theme_breadcrumb_items' );

// Pet and grooming icons for the core Icon block.
require get_parent_theme_file_path( 'inc/icons.php' );

// Theme Info page and the Starter Blocks notice.
require get_parent_theme_file_path( 'admin/theme-info.php' );

// Updates from this theme's GitHub releases; WordPress.org is never asked about it.
require get_parent_theme_file_path( 'inc/github-updater.php' );
