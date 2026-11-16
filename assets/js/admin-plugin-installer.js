/**
 * SaykoAI Companion plugin installer (wp-admin notice).
 */
( function ( $ ) {
	'use strict';

	$( document ).ready( function () {
		var $installers = $( '.saykoai-companion-installer' );

		if ( ! $installers.length ) {
			return;
		}

		$installers.on(
			'click',
			'.saykoai-install-companion, .saykoai-activate-companion',
			function ( e ) {
				e.preventDefault();

				var $button = $( this );
				var $buttonText = $button.find( '.button-text' );
				var $buttonSpinner = $button.find( '.button-spinner' );
				var action = $button.data( 'action' );
				var originalText = $buttonText.text();

				$button.prop( 'disabled', true );
				var loadingText =
					action === 'install'
						? saykoaiPluginInstaller.i18n.installing
						: saykoaiPluginInstaller.i18n.activating;
				$buttonText.text( loadingText ).show();
				$buttonSpinner.show();

				if ( action === 'install' ) {
					installPlugin(
						$button,
						$buttonText,
						$buttonSpinner,
						originalText
					);
				} else if ( action === 'activate' ) {
					activatePlugin(
						$button,
						$buttonText,
						$buttonSpinner,
						originalText
					);
				}
			}
		);

		$installers.on(
			'click',
			'.saykoai-dismiss-notice, .notice-dismiss',
			function ( e ) {
				e.preventDefault();

				var $notice = $( this ).closest( '.saykoai-companion-installer' );

				$.ajax( {
					url: saykoaiPluginInstaller.ajax_url,
					type: 'POST',
					data: {
						action: 'saykoai_dismiss_engine_notice',
						nonce: saykoaiPluginInstaller.nonce,
					},
					complete: function () {
						$notice.fadeOut( 300, function () {
							$( this ).remove();
						} );
					},
				} );
			}
		);

		function installPlugin(
			$button,
			$buttonText,
			$buttonSpinner,
			originalText
		) {
			$.ajax( {
				url: saykoaiPluginInstaller.ajax_url,
				type: 'POST',
				data: {
					action: 'saykoai_install_engine_plugin',
					nonce: saykoaiPluginInstaller.nonce,
				},
				success: function ( response ) {
					if ( response.success ) {
						if ( response.data && response.data.installed ) {
							$button
								.removeClass( 'saykoai-install-companion' )
								.addClass( 'saykoai-activate-companion' );
							$button.data( 'action', 'activate' );
							$buttonText
								.text( saykoaiPluginInstaller.i18n.activating )
								.show();

							activatePlugin(
								$button,
								$buttonText,
								$buttonSpinner,
								originalText
							);
						} else {
							goToCompanionDashboard( response );
						}
					} else {
						var message =
							response.data && response.data.coming_soon
								? saykoaiPluginInstaller.i18n.coming_soon
								: response.data && response.data.message
									? response.data.message
									: saykoaiPluginInstaller.i18n.error_install;
						showError(
							$button,
							$buttonText,
							$buttonSpinner,
							originalText,
							message
						);
					}
				},
				error: function () {
					showError(
						$button,
						$buttonText,
						$buttonSpinner,
						originalText,
						saykoaiPluginInstaller.i18n.error_install
					);
				},
			} );
		}

		function activatePlugin(
			$button,
			$buttonText,
			$buttonSpinner,
			originalText
		) {
			$.ajax( {
				url: saykoaiPluginInstaller.ajax_url,
				type: 'POST',
				data: {
					action: 'saykoai_activate_engine_plugin',
					nonce: saykoaiPluginInstaller.nonce,
				},
				success: function ( response ) {
					if ( response.success ) {
						goToCompanionDashboard( response );
					} else {
						showError(
							$button,
							$buttonText,
							$buttonSpinner,
							originalText,
							response.data && response.data.message
								? response.data.message
								: saykoaiPluginInstaller.i18n.error_activate
						);
					}
				},
				error: function () {
					showError(
						$button,
						$buttonText,
						$buttonSpinner,
						originalText,
						saykoaiPluginInstaller.i18n.error_activate
					);
				},
			} );
		}

		function goToCompanionDashboard( response ) {
			var url =
				response && response.data && response.data.redirect
					? response.data.redirect
					: saykoaiPluginInstaller.dashboard_url;

			window.location.href = url || 'index.php';
		}

		function showError(
			$button,
			$buttonText,
			$buttonSpinner,
			originalText,
			message
		) {
			$buttonText.text( originalText ).show();
			$buttonSpinner.hide();
			$button.prop( 'disabled', false );

			var $errorMsg = $(
				'<p class="error-message saykoai-notice-error-message"></p>'
			).text( message );
			$button.closest( '.saykoai-companion-installer' ).find( '.error-message' ).remove();
			$button.closest( '.saykoai-notice-actions' ).after( $errorMsg );

			setTimeout( function () {
				$errorMsg.fadeOut( 300, function () {
					$( this ).remove();
				} );
			}, 5000 );
		}
	} );
} )( jQuery );
