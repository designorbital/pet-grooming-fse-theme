<?php
/**
 * DesignOrbital Starter Blocks banner: text, buttons and picture.
 *
 * Shared by the admin notice and the Theme Info page. Loaded from a
 * Pet_Grooming_FSE_Theme_Theme_Info method, so $this is that class and $pet_grooming_fse_theme_context
 * is 'notice' or 'page'. Styled with WordPress admin classes; the few inline
 * styles put the text beside the picture and let the picture drop below the
 * text on small screens.
 *
 * @package Pet Grooming FSE Theme
 * @since Pet Grooming FSE Theme 1.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pet_grooming_fse_theme_status = $this->get_plugin_status();

// Theme Info page, plugin active: a short status line instead of the banner.
if ( 'active' === $pet_grooming_fse_theme_status ) :
	?>
	<p>
		<strong><?php esc_html_e( 'DesignOrbital Starter Blocks is active.', 'pet-grooming-fse-theme' ); ?></strong>
		<?php esc_html_e( 'Find its blocks and the Design Library in the block editor.', 'pet-grooming-fse-theme' ); ?>
	</p>
	<p>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::PLUGIN_SLUG ) ); ?>" class="button button-primary"><?php esc_html_e( 'Open Starter Blocks', 'pet-grooming-fse-theme' ); ?></a>
		<a href="<?php echo esc_url( self::PLUGIN_URL ); ?>" class="button button-secondary" target="_blank" rel="noopener"><?php esc_html_e( 'Learn More', 'pet-grooming-fse-theme' ); ?></a>
	</p>
	<?php
	return;
endif;
?>
<div style="display:flex;flex-wrap:wrap;align-items:center;gap:0 32px;padding:24px 24px 0">
	<div style="flex:1 1 320px;max-width:540px;padding-bottom:24px">
		<?php if ( 'notice' === $pet_grooming_fse_theme_context ) : ?>
			<p>
				<?php
				/* translators: %s: Theme name. */
				printf( esc_html__( 'Thanks for installing %s!', 'pet-grooming-fse-theme' ), esc_html( wp_get_theme()->get( 'Name' ) ) );
				?>
			</p>
		<?php endif; ?>
		<h2 style="font-size:1.75em;line-height:1.3;margin:.25em 0 .5em"><?php esc_html_e( 'Install DesignOrbital Starter Blocks', 'pet-grooming-fse-theme' ); ?></h2>
		<p><?php esc_html_e( 'Add sliders, counters, countdowns, before and after images and a Design Library of ready-made patterns to your site. Free from WordPress.org.', 'pet-grooming-fse-theme' ); ?></p>
		<p>
			<?php if ( current_user_can( 'install_plugins' ) && current_user_can( 'activate_plugins' ) ) : ?>
				<a href="<?php echo esc_url( $this->get_plugin_action_url( $pet_grooming_fse_theme_status ) ); ?>" class="button button-primary button-hero pet-grooming-fse-theme-install">
					<?php 'installed' === $pet_grooming_fse_theme_status ? esc_html_e( 'Activate Starter Blocks', 'pet-grooming-fse-theme' ) : esc_html_e( 'Install Starter Blocks', 'pet-grooming-fse-theme' ); ?>
				</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( self::PLUGIN_URL ); ?>" class="button button-secondary button-hero" target="_blank" rel="noopener">
				<?php esc_html_e( 'Learn More', 'pet-grooming-fse-theme' ); ?>
			</a>
		</p>
	</div>
	<div style="flex:1 1 420px;max-width:700px;align-self:flex-end">
		<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/starter-blocks-banner.webp' ) ); ?>" width="1400" height="620" alt="" style="display:block;width:100%;height:auto">
	</div>
</div>
