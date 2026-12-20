<?php
/**
 * Pet and grooming icons for the core Icon block.
 *
 * Registers the SVG files in assets/icons as an icon collection, so they show in the
 * Icon block's picker. The collection name stays the same in every version, so
 * patterns keep their icons. Icon collections need WordPress 7.1.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'pet_grooming_fse_theme_register_icons' ) ) :
	/**
	 * Registers the icon collection and its icons.
	 *
	 * The shapes in the SVG files have fill="none", because the Icon block fills
	 * every icon with the text color and would turn line icons into solid shapes.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @return void
	 */
	function pet_grooming_fse_theme_register_icons() {
		if ( ! function_exists( 'wp_register_icon_collection' ) || ! function_exists( 'wp_register_icon' ) ) {
			return;
		}

		wp_register_icon_collection(
			'pet-grooming',
			array(
				'label'       => __( 'Pet Grooming', 'pet-grooming-fse-theme' ),
				'description' => __( 'Pet and grooming icons from the theme.', 'pet-grooming-fse-theme' ),
			)
		);

		// File name => label and search words.
		$icons = array(
			'paw'       => array( __( 'Paw', 'pet-grooming-fse-theme' ), array( 'pet', 'dog', 'cat', 'nails' ) ),
			'scissors'  => array( __( 'Scissors', 'pet-grooming-fse-theme' ), array( 'haircut', 'trim', 'groom' ) ),
			'bath'      => array( __( 'Bath', 'pet-grooming-fse-theme' ), array( 'wash', 'tub' ) ),
			'shower'    => array( __( 'Shower', 'pet-grooming-fse-theme' ), array( 'wash', 'rinse' ) ),
			'drops'     => array( __( 'Water drops', 'pet-grooming-fse-theme' ), array( 'wash', 'shampoo' ) ),
			'bubbles'   => array( __( 'Bubbles', 'pet-grooming-fse-theme' ), array( 'soap', 'shampoo' ) ),
			'dryer'     => array( __( 'Dryer', 'pet-grooming-fse-theme' ), array( 'blow-dry', 'air', 'de-shed' ) ),
			'brush'     => array( __( 'Brush', 'pet-grooming-fse-theme' ), array( 'coat', 'comb' ) ),
			'sparkles'  => array( __( 'Sparkles', 'pet-grooming-fse-theme' ), array( 'spa', 'shine', 'clean' ) ),
			'heart'     => array( __( 'Heart', 'pet-grooming-fse-theme' ), array( 'love', 'care' ) ),
			'care'      => array( __( 'Caring hand', 'pet-grooming-fse-theme' ), array( 'kind', 'calm', 'gentle' ) ),
			'dog'       => array( __( 'Dog', 'pet-grooming-fse-theme' ), array( 'puppy', 'pet' ) ),
			'cat'       => array( __( 'Cat', 'pet-grooming-fse-theme' ), array( 'kitten', 'pet' ) ),
			'bone'      => array( __( 'Bone', 'pet-grooming-fse-theme' ), array( 'treat', 'dog' ) ),
			'health'    => array( __( 'Health check', 'pet-grooming-fse-theme' ), array( 'vet', 'heartbeat' ) ),
			'vet'       => array( __( 'Stethoscope', 'pet-grooming-fse-theme' ), array( 'vet', 'doctor', 'health' ) ),
			'first-aid' => array( __( 'First aid', 'pet-grooming-fse-theme' ), array( 'emergency', 'kit' ) ),
			'shield'    => array( __( 'Shield', 'pet-grooming-fse-theme' ), array( 'safe', 'certified', 'trust' ) ),
			'award'     => array( __( 'Award', 'pet-grooming-fse-theme' ), array( 'diploma', 'qualified', 'certificate' ) ),
			'leaf'      => array( __( 'Leaf', 'pet-grooming-fse-theme' ), array( 'natural', 'organic', 'products' ) ),
			'clock'     => array( __( 'Clock', 'pet-grooming-fse-theme' ), array( 'time', 'hours', 'duration' ) ),
			'calendar'  => array( __( 'Calendar', 'pet-grooming-fse-theme' ), array( 'booking', 'appointment' ) ),
			'pin'       => array( __( 'Map pin', 'pet-grooming-fse-theme' ), array( 'address', 'location' ) ),
			'phone'     => array( __( 'Phone', 'pet-grooming-fse-theme' ), array( 'call' ) ),
			'mail'      => array( __( 'Mail', 'pet-grooming-fse-theme' ), array( 'email', 'message' ) ),
			'tag'       => array( __( 'Price tag', 'pet-grooming-fse-theme' ), array( 'price', 'cost' ) ),
			'home'      => array( __( 'Home', 'pet-grooming-fse-theme' ), array( 'house', 'salon' ) ),
		);

		foreach ( $icons as $name => $icon ) {
			wp_register_icon(
				'pet-grooming/' . $name,
				array(
					'label'     => $icon[0],
					'file_path' => get_parent_theme_file_path( 'assets/icons/' . $name . '.svg' ),
					'keywords'  => $icon[1],
				)
			);
		}
	}
endif;
add_action( 'init', 'pet_grooming_fse_theme_register_icons' );
