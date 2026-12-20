/**
 * Admin notice: dismiss for good, and install or activate DesignOrbital Starter Blocks in one click.
 *
 * Without this script the notice still works: the button is a link to WordPress's own
 * install screen or activation link.
 *
 * @param {jQuery} $ jQuery.
 */
( function ( $ ) {
	'use strict';

	$( function () {
		const data = window.pet_grooming_fse_theme_notice;

		if ( ! data || ! data.notice_class || ! data.ajax_url || ! data.action || ! data.nonce ) {
			return;
		}

		const noticeClass = data.notice_class;
		const installClass = noticeClass.replace( /-notice$/, '' ) + '-install';

		/**
		 * Remove the notice from the page.
		 *
		 * @param {jQuery} $notice The notice.
		 */
		function removeNotice( $notice ) {
			$notice.fadeOut( 200, function () {
				$( this ).remove();
			} );
		}

		/**
		 * Dismiss: store it for this user; the notice does not come back.
		 *
		 * @param {Event} e Click event.
		 */
		function handleNoticeDismiss( e ) {
			e.preventDefault();

			const $notice = $( this ).closest( `.${ noticeClass }` );

			if ( $notice.data( 'dismissing' ) ) {
				return;
			}

			$notice.data( 'dismissing', true );

			$.post( data.ajax_url, { action: data.action, nonce: data.nonce } ).always( function () {
				removeNotice( $notice );
			} );
		}

		/**
		 * Install from WordPress.org, then activate, then reload.
		 * Activation keeps the plain link; anything unexpected falls back to that link.
		 *
		 * @param {Event} e Click event.
		 */
		function handleInstall( e ) {
			const $button = $( this );
			const fallback = $button.attr( 'href' );

			if ( data.status !== 'not-installed' || ! window.wp || ! wp.updates ) {
				return; // Follow the link.
			}

			e.preventDefault();

			if ( $button.hasClass( 'updating-message' ) ) {
				return;
			}

			$button.addClass( 'updating-message' ).text( data.installing );

			wp.updates.installPlugin( {
				slug: data.plugin_slug,
				success( response ) {
					if ( ! response || ! response.activateUrl ) {
						window.location.href = fallback;
						return;
					}

					$button.text( data.activating );

					fetch( response.activateUrl, { credentials: 'same-origin' } )
						.then( function () {
							$button.removeClass( 'updating-message' ).addClass( 'updated-message' ).text( data.done );
							window.location.reload();
						} )
						.catch( function () {
							window.location.href = response.activateUrl;
						} );
				},
				error() {
					window.location.href = fallback;
				},
			} );
		}

		$( document ).on( 'click', `.${ noticeClass } .notice-dismiss`, handleNoticeDismiss );
		// The install button lives in the notice and on the Theme Info page.
		$( document ).on( 'click', `.${ installClass }`, handleInstall );
	} );
} )( jQuery );
