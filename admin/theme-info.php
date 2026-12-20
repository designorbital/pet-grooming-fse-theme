<?php
/**
 * Theme Info page and the notice that offers DesignOrbital Starter Blocks.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Pet_Grooming_FSE_Theme_Theme_Info' ) ) {

	/**
	 * Theme Admin Info class (Singleton).
	 */
	class Pet_Grooming_FSE_Theme_Theme_Info {

		const NOTICE_USER_META_KEY = 'pet_grooming_fse_theme_starter_blocks_notice_dismissed'; // Own key: closing an older theme notice must not hide this one.
		const NOTICE_CSS_CLASS     = 'pet-grooming-fse-theme-notice';
		const NOTICE_SCREENS       = array( 'dashboard', 'themes' ); // The Theme Info page shows the banner as page content instead.
		const CHILD_THEMES         = false; // true in a parent theme whose child themes carry no code: the Theme Info page then belongs to the active theme.

		const PLUGIN_SLUG     = 'designorbital-starter-blocks';
		const PLUGIN_FILE     = 'designorbital-starter-blocks/designorbital-starter-blocks.php';
		const PLUGIN_PRO_FILE = 'designorbital-starter-blocks-pro/designorbital-starter-blocks-pro.php';
		const PLUGIN_URL      = 'https://designorbital.com/wordpress-plugin/designorbital-starter-blocks-plugin/';

		/**
		 * Hold the class instance
		 *
		 * @var Pet_Grooming_FSE_Theme_Theme_Info|null
		 */
		private static $instance = null;

		/**
		 * Cached decision for whether to show the notice this request
		 *
		 * @var bool|null
		 */
		private $notice_display_decision = null;

		/**
		 * Get the singleton instance
		 *
		 * @return Pet_Grooming_FSE_Theme_Theme_Info
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Private constructor to prevent multiple instances
		 */
		private function __construct() {
			add_action( 'admin_menu', array( $this, 'theme_page' ) );
			add_action( 'admin_notices', array( $this, 'render_theme_notification' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_notice_script' ) );
			add_action( 'wp_ajax_pet_grooming_fse_theme_notification_dismissal', array( $this, 'theme_notification_ajax_callback' ) );
		}

		/**
		 * Prevent cloning
		 */
		public function __clone() {
			_doing_it_wrong(
				__FUNCTION__,
				esc_html__( 'Cloning is not allowed.', 'pet-grooming-fse-theme' ),
				'1.0.0'
			);
		}

		/**
		 * Prevent unserialization
		 */
		public function __wakeup() {
			_doing_it_wrong(
				__FUNCTION__,
				esc_html__( 'Unserializing instances is not allowed.', 'pet-grooming-fse-theme' ),
				'1.0.0'
			);
		}

		/**
		 * Theme Page under Appearance
		 *
		 * @return void
		 */
		public function theme_page() {
			add_theme_page(
				esc_html__( 'Theme Info', 'pet-grooming-fse-theme' ),
				esc_html__( 'Theme Info', 'pet-grooming-fse-theme' ),
				'edit_theme_options',
				$this->page_slug(),
				array( $this, 'theme_page_render_callback' )
			);
		}

		/**
		 * Theme Info page slug. With CHILD_THEMES, an active child theme gets its own
		 * (child-slug-page), as it had when it carried its own copy of this code.
		 *
		 * @return string
		 */
		public function page_slug() {
			return ( self::CHILD_THEMES ? get_stylesheet() : 'pet-grooming-fse-theme' ) . '-page';
		}

		/**
		 * Theme Page Render Callback
		 *
		 * @return void
		 */
		public function theme_page_render_callback() {
			$template = get_theme_file_path( 'admin/theme-page-template.php' );

			if ( file_exists( $template ) ) {
				require $template;
			}
		}

		/**
		 * Starter Blocks status: 'active' (Lite or Pro), 'installed' or 'not-installed'.
		 *
		 * @return string
		 */
		public function get_plugin_status() {
			if ( ! function_exists( 'is_plugin_active' ) ) {
				require_once ABSPATH . 'wp-admin/includes/plugin.php';
			}

			if ( is_plugin_active( self::PLUGIN_FILE ) || is_plugin_active( self::PLUGIN_PRO_FILE ) ) {
				return 'active';
			}

			if ( file_exists( WP_PLUGIN_DIR . '/' . self::PLUGIN_FILE ) ) {
				return 'installed';
			}

			return 'not-installed';
		}

		/**
		 * Link for the main button: core's install screen, or the activation link.
		 * The script turns the install link into a one-click install.
		 *
		 * @param string $status Plugin status from get_plugin_status().
		 * @return string
		 */
		public function get_plugin_action_url( $status ) {
			if ( 'installed' === $status ) {
				return wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( self::PLUGIN_FILE ) ), 'activate-plugin_' . self::PLUGIN_FILE );
			}

			// On multisite, plugins are installed from the network admin.
			$install_url = is_multisite() ? network_admin_url( 'update.php?action=install-plugin&plugin=' . self::PLUGIN_SLUG ) : self_admin_url( 'update.php?action=install-plugin&plugin=' . self::PLUGIN_SLUG );

			return wp_nonce_url( $install_url, 'install-plugin_' . self::PLUGIN_SLUG );
		}

		/**
		 * Check if notice should be displayed
		 *
		 * @return bool
		 */
		private function should_display_notice() {
			// Micro-optimization: only compute once per request.
			if ( null !== $this->notice_display_decision ) {
				return $this->notice_display_decision;
			}

			$this->notice_display_decision = false;

			if ( is_network_admin() || ! current_user_can( 'install_plugins' ) || ! current_user_can( 'activate_plugins' ) ) {
				return false;
			}

			$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

			if ( ! $screen || ! in_array( $screen->id, self::NOTICE_SCREENS, true ) ) {
				return false;
			}

			if ( 'active' === $this->get_plugin_status() ) {
				return false;
			}

			// Closed once, closed for good (WordPress.org: notices are one-time or permanently dismissible).
			if ( get_user_meta( get_current_user_id(), self::NOTICE_USER_META_KEY, true ) ) {
				return false;
			}

			$this->notice_display_decision = true;
			return true;
		}

		/**
		 * Render Theme Notification (if allowed and needed)
		 *
		 * @return void
		 */
		public function render_theme_notification() {
			if ( ! $this->should_display_notice() ) {
				return;
			}

			$template = get_parent_theme_file_path( 'admin/theme-notice-template.php' ); // Never a child theme's old notice.

			if ( file_exists( $template ) ) {
				require $template;
			}
		}

		/**
		 * Print the Starter Blocks banner (text, buttons, picture).
		 *
		 * @param string $context 'notice' or 'page'.
		 * @return void
		 */
		public function render_banner( $context = 'page' ) {
			$pet_grooming_fse_theme_context = $context; // Read by the template.
			$template            = get_parent_theme_file_path( 'admin/starter-blocks-banner.php' );

			if ( file_exists( $template ) ) {
				require $template;
			}
		}

		/**
		 * Starter Blocks section of the Theme Info page. Page content, not a notice:
		 * always there, never dismissible, and it follows the plugin's status.
		 *
		 * @return void
		 */
		public function render_page_banner() {
			?>
			<div class="notice notice-info inline pet-grooming-fse-theme-banner" style="padding:<?php echo esc_attr( 'active' === $this->get_plugin_status() ? '0 12px' : '0' ); ?>;overflow:hidden;margin:16px 0">
				<?php $this->render_banner( 'page' ); ?>
			</div>
			<?php
		}

		/**
		 * Enqueue Notice Script (notice screens, and the Theme Info page while the plugin is not active)
		 *
		 * @param string $hook_suffix Current admin page.
		 * @return void
		 */
		public function enqueue_notice_script( $hook_suffix = '' ) {
			$on_page = ( 'appearance_page_' . $this->page_slug() === $hook_suffix && 'active' !== $this->get_plugin_status() && current_user_can( 'install_plugins' ) );

			if ( ! $on_page && ! $this->should_display_notice() ) {
				return;
			}

			$status = $this->get_plugin_status();

			wp_enqueue_script(
				'pet-grooming-fse-theme-admin-notice',
				get_parent_theme_file_uri( 'admin/admin-notice.js' ),
				array( 'jquery', 'updates' ),
				$this->get_theme_version(),
				true
			);

			wp_localize_script(
				'pet-grooming-fse-theme-admin-notice',
				'pet_grooming_fse_theme_notice',
				array(
					'nonce'        => wp_create_nonce( 'pet_grooming_fse_theme_notification_nonce' ),
					'action'       => 'pet_grooming_fse_theme_notification_dismissal',
					'ajax_url'     => admin_url( 'admin-ajax.php' ),
					'notice_class' => self::NOTICE_CSS_CLASS,
					'plugin_slug'  => self::PLUGIN_SLUG,
					'status'       => $status,
					'installing'   => esc_html__( 'Installing…', 'pet-grooming-fse-theme' ),
					'activating'   => esc_html__( 'Activating…', 'pet-grooming-fse-theme' ),
					'done'         => esc_html__( 'Done', 'pet-grooming-fse-theme' ),
				)
			);
		}

		/**
		 * Get Theme Version
		 *
		 * @return string
		 */
		private function get_theme_version() {
			$theme = wp_get_theme();
			return $theme->get( 'Version' );
		}

		/**
		 * Theme Notification Ajax Callback
		 *
		 * @return void
		 */
		public function theme_notification_ajax_callback() {
			check_ajax_referer( 'pet_grooming_fse_theme_notification_nonce', 'nonce' );

			if ( ! current_user_can( 'install_plugins' ) ) {
				wp_send_json_error(
					array( 'message' => esc_html__( 'Unauthorized access.', 'pet-grooming-fse-theme' ) ),
					403
				);
			}

			// Store when it was closed; should_display_notice() never shows it again.
			update_user_meta( get_current_user_id(), self::NOTICE_USER_META_KEY, time() );

			wp_send_json_success(
				array( 'message' => esc_html__( 'Notice dismissed successfully.', 'pet-grooming-fse-theme' ) )
			);
		}
	}

	// Instantiate singleton.
	Pet_Grooming_FSE_Theme_Theme_Info::get_instance();
}
