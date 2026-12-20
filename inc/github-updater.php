<?php
/**
 * Updates the theme from its GitHub releases and keeps WordPress.org updates out.
 *
 * Only a zip attached to a release of designorbital/pet-grooming-fse-theme is ever installed. WordPress.org
 * is not asked about this theme, so a theme with the same folder name there can
 * never replace it.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'pet_grooming_fse_theme_github_release' ) ) :
	/**
	 * Returns the latest GitHub release, cached for 12 hours.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @return array|null Version, package and url, or null when there is none.
	 */
	function pet_grooming_fse_theme_github_release() {
		$release = get_site_transient( 'pet_grooming_fse_theme_github_release' );

		if ( false === $release ) {
			$release  = 'none';
			$response = wp_remote_get(
				'https://api.github.com/repos/designorbital/pet-grooming-fse-theme/releases/latest',
				array(
					'timeout' => 10,
					'headers' => array( 'Accept' => 'application/vnd.github+json' ),
				)
			);

			if ( 200 === wp_remote_retrieve_response_code( $response ) ) {
				$data    = json_decode( wp_remote_retrieve_body( $response ), true );
				$version = isset( $data['tag_name'] ) ? ltrim( (string) $data['tag_name'], 'vV' ) : '';
				$package = '';

				if ( ! empty( $data['assets'] ) && is_array( $data['assets'] ) ) {
					foreach ( $data['assets'] as $asset ) {
						if ( isset( $asset['name'], $asset['browser_download_url'] ) && 'pet-grooming-fse-theme.zip' === $asset['name'] ) {
							$package = (string) $asset['browser_download_url'];
						}
					}
				}

				if ( preg_match( '/^\d+(\.\d+)*$/', $version ) && pet_grooming_fse_theme_is_own_package( $package ) ) {
					$release = array(
						'version' => $version,
						'package' => $package,
						'url'     => isset( $data['html_url'] ) ? (string) $data['html_url'] : 'https://github.com/designorbital/pet-grooming-fse-theme/releases',
					);
				}
			}

			// A failed check is tried again after an hour, not twelve.
			set_site_transient( 'pet_grooming_fse_theme_github_release', $release, is_array( $release ) ? 12 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );
		}

		return is_array( $release ) ? $release : null;
	}
endif;

if ( ! function_exists( 'pet_grooming_fse_theme_is_own_package' ) ) :
	/**
	 * Whether a zip address is a release download of this theme's own repository.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @param string $package Zip address.
	 * @return bool
	 */
	function pet_grooming_fse_theme_is_own_package( $package ) {
		// GitHub names are not case sensitive.
		return is_string( $package ) && 0 === stripos( $package, 'https://github.com/designorbital/pet-grooming-fse-theme/releases/download/' );
	}
endif;

if ( ! function_exists( 'pet_grooming_fse_theme_check_github_update' ) ) :
	/**
	 * Adds the GitHub release to WordPress's theme update list when it is newer.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @param object $transient The update_themes site transient.
	 * @return object
	 */
	function pet_grooming_fse_theme_check_github_update( $transient ) {
		if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
			return $transient;
		}

		$slug    = get_template();
		$release = pet_grooming_fse_theme_github_release();

		if ( ! $release ) {
			return $transient;
		}

		$item = array(
			'theme'       => $slug,
			'new_version' => $release['version'],
			'url'         => $release['url'],
			'package'     => $release['package'],
		);

		$installed = wp_get_theme( $slug )->get( 'Version' );

		if ( version_compare( $release['version'], $installed, '>' ) ) {
			$transient->response[ $slug ] = $item;
			unset( $transient->no_update[ $slug ] );
		} else {
			// Listed as up to date, so the Themes screen offers the auto-update switch.
			$transient->no_update[ $slug ] = $item;
			unset( $transient->response[ $slug ] );
		}

		return $transient;
	}
endif;
add_filter( 'pre_set_site_transient_update_themes', 'pet_grooming_fse_theme_check_github_update' );

if ( ! function_exists( 'pet_grooming_fse_theme_hide_from_wporg' ) ) :
	/**
	 * Leaves this theme out of the list WordPress sends to WordPress.org's
	 * update check, so WordPress.org never offers an update for it.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @param array  $args HTTP request arguments.
	 * @param string $url  Request address.
	 * @return array
	 */
	function pet_grooming_fse_theme_hide_from_wporg( $args, $url ) {
		if ( false === strpos( $url, '//api.wordpress.org/themes/update-check/' ) || empty( $args['body']['themes'] ) ) {
			return $args;
		}

		$themes = json_decode( $args['body']['themes'], true );

		if ( is_array( $themes ) && isset( $themes['themes'][ get_template() ] ) ) {
			unset( $themes['themes'][ get_template() ] );
			$args['body']['themes'] = wp_json_encode( $themes );
		}

		return $args;
	}
endif;
add_filter( 'http_request_args', 'pet_grooming_fse_theme_hide_from_wporg', 10, 2 );

if ( ! function_exists( 'pet_grooming_fse_theme_only_own_updates' ) ) :
	/**
	 * Drops any update or translation for this theme that does not come from
	 * its own GitHub releases.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @param object $value The update_themes site transient.
	 * @return object
	 */
	function pet_grooming_fse_theme_only_own_updates( $value ) {
		if ( ! is_object( $value ) ) {
			return $value;
		}

		$slug = get_template();

		if ( isset( $value->response[ $slug ] ) ) {
			$package = isset( $value->response[ $slug ]['package'] ) ? $value->response[ $slug ]['package'] : '';

			if ( ! pet_grooming_fse_theme_is_own_package( $package ) ) {
				unset( $value->response[ $slug ] );
			}
		}

		if ( ! empty( $value->translations ) && is_array( $value->translations ) ) {
			foreach ( $value->translations as $key => $translation ) {
				if ( isset( $translation['slug'] ) && $slug === $translation['slug'] ) {
					unset( $value->translations[ $key ] );
				}
			}
		}

		return $value;
	}
endif;
add_filter( 'site_transient_update_themes', 'pet_grooming_fse_theme_only_own_updates' );

if ( ! function_exists( 'pet_grooming_fse_theme_force_github_check' ) ) :
	/**
	 * Asks GitHub again when "Check again" is clicked on Dashboard → Updates.
	 *
	 * @since Pet Grooming FSE Theme 1.0
	 *
	 * @return void
	 */
	function pet_grooming_fse_theme_force_github_check() {
		// Core's own link; it reads the same parameter without a nonce.
		if ( isset( $_GET['force-check'] ) && current_user_can( 'update_themes' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			delete_site_transient( 'pet_grooming_fse_theme_github_release' );
		}
	}
endif;
add_action( 'load-update-core.php', 'pet_grooming_fse_theme_force_github_check' );
