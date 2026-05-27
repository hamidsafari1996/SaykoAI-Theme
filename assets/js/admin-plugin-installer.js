/**
 * SaykoAI Plugin Installer
 * Handles installation and activation of required plugins via AJAX
 */
(function($) {
	'use strict';

	$(document).ready(function() {
		var $notice = $('#saykoai-engine-notice');
		
		if (!$notice.length) {
			return;
		}

		// Handle install/activate button click
		$notice.on('click', '.saykoai-install-engine, .saykoai-activate-engine', function(e) {
			e.preventDefault();
			
			var $button = $(this);
			var $buttonText = $button.find('.button-text');
			var $buttonSpinner = $button.find('.button-spinner');
			var action = $button.data('action');
			var originalText = $buttonText.text();
			
			// Disable button and show spinner
			$button.prop('disabled', true);
			var loadingText = action === 'install' ? saykoaiPluginInstaller.i18n.installing : saykoaiPluginInstaller.i18n.activating;
			$buttonText.text(loadingText).show();
			$buttonSpinner.show();
			
			// Determine which action to perform
			if (action === 'install') {
				installPlugin($button, $buttonText, $buttonSpinner, originalText);
			} else if (action === 'activate') {
				activatePlugin($button, $buttonText, $buttonSpinner, originalText);
			}
		});

		// Handle info link click
		$notice.on('click', '.saykoai-notice-link', function(e) {
			e.preventDefault();
			// You can add functionality here, like opening a modal or redirecting to documentation
			// For now, just prevent default behavior
		});

		// Handle dismiss button click
		$notice.on('click', '.saykoai-dismiss-notice, .notice-dismiss', function(e) {
			e.preventDefault();
			
			var $button = $(this);
			
			$.ajax({
				url: saykoaiPluginInstaller.ajax_url,
				type: 'POST',
				data: {
					action: 'saykoai_dismiss_engine_notice',
					nonce: saykoaiPluginInstaller.nonce
				},
				success: function() {
					$notice.fadeOut(300, function() {
						$(this).remove();
					});
				}
			});
		});

		/**
		 * Install plugin
		 */
		function installPlugin($button, $buttonText, $buttonSpinner, originalText) {
			// Text already set in click handler
			
			$.ajax({
				url: saykoaiPluginInstaller.ajax_url,
				type: 'POST',
				data: {
					action: 'saykoai_install_engine_plugin',
					nonce: saykoaiPluginInstaller.nonce
				},
				success: function(response) {
					if (response.success) {
						// If plugin was installed, try to activate it
						if (response.data && response.data.installed) {
							// Update button to activate
							$button.removeClass('saykoai-install-engine').addClass('saykoai-activate-engine');
							$button.data('action', 'activate');
							$buttonText.text(saykoaiPluginInstaller.i18n.activating).show();
							
							// Activate plugin
							activatePlugin($button, $buttonText, $buttonSpinner, originalText);
						} else {
							showSuccess($button, $buttonText, $buttonSpinner, saykoaiPluginInstaller.i18n.success);
						}
					} else {
						showError($button, $buttonText, $buttonSpinner, originalText, response.data && response.data.message ? response.data.message : saykoaiPluginInstaller.i18n.error_install);
					}
				},
				error: function() {
					showError($button, $buttonText, $buttonSpinner, originalText, saykoaiPluginInstaller.i18n.error_install);
				}
			});
		}

		/**
		 * Activate plugin
		 */
		function activatePlugin($button, $buttonText, $buttonSpinner, originalText) {
			// Text already set in click handler
			
			$.ajax({
				url: saykoaiPluginInstaller.ajax_url,
				type: 'POST',
				data: {
					action: 'saykoai_activate_engine_plugin',
					nonce: saykoaiPluginInstaller.nonce
				},
				success: function(response) {
					if (response.success) {
						showSuccess($button, $buttonText, $buttonSpinner, saykoaiPluginInstaller.i18n.success);
						
						// Hide notice after a short delay
						setTimeout(function() {
							$notice.fadeOut(300, function() {
								$(this).remove();
							});
						}, 2000);
					} else {
						showError($button, $buttonText, $buttonSpinner, originalText, response.data && response.data.message ? response.data.message : saykoaiPluginInstaller.i18n.error_activate);
					}
				},
				error: function() {
					showError($button, $buttonText, $buttonSpinner, originalText, saykoaiPluginInstaller.i18n.error_activate);
				}
			});
		}

		/**
		 * Show success state
		 */
		function showSuccess($button, $buttonText, $buttonSpinner, message) {
			$button.removeClass('button-primary').addClass('button-secondary');
			$buttonText.text(message).show();
			$buttonSpinner.hide();
			$button.prop('disabled', true);
		}

		/**
		 * Show error state
		 */
		function showError($button, $buttonText, $buttonSpinner, originalText, message) {
			$buttonText.text(originalText).show();
			$buttonSpinner.hide();
			$button.prop('disabled', false);
			
			// Show error message
			var $errorMsg = $('<p class="error-message saykoai-notice-error-message">' + message + '</p>');
			$button.closest('.notice').find('.error-message').remove();
			$button.closest('div').after($errorMsg);
			
			// Remove error message after 5 seconds
			setTimeout(function() {
				$errorMsg.fadeOut(300, function() {
					$(this).remove();
				});
			}, 5000);
		}
	});

})(jQuery);

