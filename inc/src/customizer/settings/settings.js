(function($) {
	'use strict';

	// Fix postMessage origin mismatch for cross-port communication (Local by Flywheel support)
	// Patch WordPress Customizer Messenger to use correct iframe origin including port
	(function() {
		function getIframeOrigin() {
			try {
				var iframe = document.querySelector('#customize-preview iframe');
				if (iframe && iframe.src) {
					var url = new URL(iframe.src);
					return url.protocol + '//' + url.host;
				}
			} catch (e) {}
			return null;
		}

		if (typeof wp !== 'undefined' && wp.customize && wp.customize.Messenger) {
			var OriginalMessenger = wp.customize.Messenger;

			wp.customize.Messenger = function(url, targetOrigin) {
				var iframeOrigin = getIframeOrigin();
				var finalTargetOrigin = targetOrigin;

				if (iframeOrigin && typeof iframeOrigin === 'string') {
					if (!targetOrigin || typeof targetOrigin !== 'string') {
						finalTargetOrigin = iframeOrigin;
					} else {
						try {
							var targetUrl = new URL(targetOrigin);
							var iframeUrl = new URL(iframeOrigin);
							if (targetUrl.hostname === iframeUrl.hostname) {
								finalTargetOrigin = iframeOrigin;
							}
						} catch (e) {}
					}
				}

				return OriginalMessenger.call(this, url, finalTargetOrigin);
			};
			wp.customize.Messenger.prototype = OriginalMessenger.prototype;

			var originalSend = OriginalMessenger.prototype.send;
			OriginalMessenger.prototype.send = function(message, targetOrigin) {
				var finalTargetOrigin = targetOrigin;

				if (targetOrigin && typeof targetOrigin === 'string') {
					var iframeOrigin = getIframeOrigin();
					if (iframeOrigin && typeof iframeOrigin === 'string') {
						try {
							var targetUrl = new URL(targetOrigin);
							var iframeUrl = new URL(iframeOrigin);
							if (targetUrl.hostname === iframeUrl.hostname) {
								finalTargetOrigin = iframeOrigin;
							}
						} catch (e) {}
					}
				}

				return originalSend.call(this, message, finalTargetOrigin);
			};

			var originalMessengerInit = OriginalMessenger.prototype.init;
			if (originalMessengerInit) {
				OriginalMessenger.prototype.init = function() {
					var result = originalMessengerInit.apply(this, arguments);
					var iframeOrigin = getIframeOrigin();
					if (iframeOrigin && typeof iframeOrigin === 'string' && this.targetOrigin) {
						try {
							var currentUrl = new URL(this.targetOrigin);
							var iframeUrl = new URL(iframeOrigin);
							if (currentUrl.hostname === iframeUrl.hostname) {
								this.targetOrigin = iframeOrigin;
							}
						} catch (e) {}
					}
					return result;
				};
			}
		}

		// Patch contentWindow.postMessage on iframe (existing and future)
		var observer = new MutationObserver(function(mutations) {
			mutations.forEach(function(mutation) {
				mutation.addedNodes.forEach(function(node) {
					if (node.nodeType === 1 && node.tagName === 'IFRAME' && node.id === 'customize-preview') {
						var originalPostMessage = node.contentWindow.postMessage;
						node.contentWindow.postMessage = function(message, targetOrigin) {
							var iframeOrigin = getIframeOrigin();
							var newTargetOrigin = targetOrigin;
							var shouldModify = false;

							if (iframeOrigin && typeof iframeOrigin === 'string' && targetOrigin && typeof targetOrigin === 'string') {
								try {
									var targetUrl = new URL(targetOrigin);
									var iframeUrl = new URL(iframeOrigin);
									if (targetUrl.hostname === iframeUrl.hostname && targetUrl.port !== iframeUrl.port) {
										newTargetOrigin = iframeOrigin;
										shouldModify = true;
									}
								} catch (e) {}
							}

							return originalPostMessage.call(this, message, shouldModify ? newTargetOrigin : targetOrigin);
						};
					}
				});
			});
		});

		observer.observe(document.body || document.documentElement, {
			childList: true,
			subtree: true
		});

		var existingIframe = document.querySelector('#customize-preview iframe');
		if (existingIframe && existingIframe.contentWindow) {
			var originalPostMessage = existingIframe.contentWindow.postMessage;
			existingIframe.contentWindow.postMessage = function(message, targetOrigin) {
				var iframeOrigin = getIframeOrigin();
				var newTargetOrigin = targetOrigin;
				var shouldModify = false;

				if (iframeOrigin && typeof iframeOrigin === 'string' && targetOrigin && typeof targetOrigin === 'string') {
					try {
						var targetUrl = new URL(targetOrigin);
						var iframeUrl = new URL(iframeOrigin);
						if (targetUrl.hostname === iframeUrl.hostname && targetUrl.port !== iframeUrl.port) {
							newTargetOrigin = iframeOrigin;
							shouldModify = true;
						}
					} catch (e) {}
				}

				return originalPostMessage.call(this, message, shouldModify ? newTargetOrigin : targetOrigin);
			};
		}
	})();

	window.SaykoaiTabs = window.SaykoaiTabs || {};

	SaykoaiTabs.addTabClasses = function(map) {
		if (!map || typeof map !== 'object') return;

		function assign() {
			Object.keys(map).forEach(function(controlId) {
				var tabId = map[controlId];
				$('#customize-control-' + controlId).addClass('saykoai-tab-' + tabId);
			});
		}

		assign();
		$(document).ready(assign);
		setTimeout(assign, 100);
		setTimeout(assign, 500);
		setTimeout(assign, 1000);
	};

	function applyTabMapWhenReady() {
		if (window.SaykoaiTabs && typeof window.SaykoaiTabs.addTabClasses === 'function' && window.saykoaiTabMap) {
			window.SaykoaiTabs.addTabClasses(window.saykoaiTabMap);
		}
	}

	// Apply tab classes when PHP outputs saykoaiTabMap (react-tabs-control.php)
	document.addEventListener('saykoaiTabMapReady', applyTabMapWhenReady);

	// If inline script ran before this file (script order), apply now and on ready
	if (window.saykoaiTabMap) {
		applyTabMapWhenReady();
	}
	$(document).ready(function() {
		if (window.saykoaiTabMap) {
			applyTabMapWhenReady();
		}
	});

	// Manage Options: export, import, reset (no inline script in PHP)
	function triggerDownload(filename, content) {
		const blob = new Blob([content], { type: 'application/json' });
		const url = URL.createObjectURL(blob);
		const a = document.createElement('a');
		a.href = url;
		a.download = filename;
		document.body.appendChild(a);
		a.click();
		setTimeout(function() {
			URL.revokeObjectURL(url);
			a.remove();
		}, 0);
	}

	// Number-input control: sync hidden input changes to wp.customize (moved from number-input.php)
	$(document).on('change', '.saykoai-react-number-input-control input[type="hidden"]', function() {
		var settingId = $(this).data('customizeSettingLink');
		if (typeof wp !== 'undefined' && wp.customize && settingId) {
			var setting = wp.customize(settingId);
			if (setting) {
				var raw = $(this).val();
				var num = parseFloat(raw, 10);
				if (!isNaN(num)) {
					setting.set(num);
				}
			}
		}
	});

	$(document).ready(function() {
		var opts = window.saykoaiCustomizerOptions || {};
		var ajaxUrl = opts.ajax_url || '';
		var nonce = opts.nonce || '';
		var i18n = opts.i18n || {};

		var selectedFile = null;
		var siteSettingsHint = i18n.site_settings_required || 'Enable the site settings checkbox before exporting or importing.';

		function isSiteSettingsEnabled() {
			return $('#saykoai-manage-options-site-settings').prop('checked');
		}

		function syncManageOptionsButtons() {
			var allowed = isSiteSettingsEnabled();
			$('#saykoai-export-options').prop('disabled', !allowed);
			$('#saykoai-import-options').prop('disabled', !allowed || !selectedFile);
		}

		syncManageOptionsButtons();
		$(document).on('change', '#saykoai-manage-options-site-settings', syncManageOptionsButtons);

		// Export
		$(document).on('click', '#saykoai-export-options', function() {
			if (!isSiteSettingsEnabled()) {
				alert(siteSettingsHint);
				return;
			}
			var $btn = $(this).prop('disabled', true);
			$.post(ajaxUrl, {
				action: 'saykoai_export_options',
				nonce: nonce,
				include_site_settings: '1',
			}, function(resp) {
				if (resp && resp.success && resp.data) {
					triggerDownload(resp.data.filename || 'saykoai-options.json', resp.data.payload);
				} else {
					alert((resp && resp.data && resp.data.message) || (i18n.export_failed || 'Export failed'));
				}
			}).always(function() {
				syncManageOptionsButtons();
			});
		});

		// Import: file picker and drag-drop
		$(document).on('click', '#saykoai-import-drop', function() {
			$('#saykoai-import-file').trigger('click');
		});
		$(document).on('dragover', '#saykoai-import-drop', function(e) {
			e.preventDefault();
			e.stopPropagation();
			$(this).addClass('dragover');
		});
		$(document).on('dragleave drop', '#saykoai-import-drop', function(e) {
			e.preventDefault();
			e.stopPropagation();
			$(this).removeClass('dragover');
		});
		$(document).on('drop', '#saykoai-import-drop', function(e) {
			var dt = e.originalEvent && e.originalEvent.dataTransfer;
			if (dt && dt.files && dt.files[0]) {
				selectedFile = dt.files[0];
				syncManageOptionsButtons();
				$(this).text(selectedFile.name);
			}
		});
		$(document).on('change', '#saykoai-import-file', function() {
			var f = this.files && this.files[0];
			if (f) {
				selectedFile = f;
				syncManageOptionsButtons();
				$('#saykoai-import-drop').text(f.name);
			}
		});
		$(document).on('click', '#saykoai-import-options', function() {
			if (!selectedFile) return;
			if (!isSiteSettingsEnabled()) {
				alert(siteSettingsHint);
				return;
			}
			if (!confirm(i18n.import_core_confirm || 'This will overwrite WordPress site settings from the file. Continue?')) {
				return;
			}
			var btn = $(this);
			btn.prop('disabled', true);
			var reader = new FileReader();
			reader.onload = function() {
				var text = reader.result;
				$.post(ajaxUrl, {
					action: 'saykoai_import_options',
					nonce: nonce,
					data: text,
					import_site_settings: '1',
				}, function(resp) {
					if (resp && resp.success) {
						location.reload();
					} else {
						alert((resp && resp.data && resp.data.message) || (i18n.import_failed || 'Import failed'));
					}
				}).always(function() {
					syncManageOptionsButtons();
				});
			};
			reader.readAsText(selectedFile);
		});

		// Reset
		$(document).on('click', '#saykoai-reset-options', function() {
			if (!confirm(i18n.reset_confirm || 'Are you sure you want to reset all options to default?')) return;
			var btn = $(this);
			btn.prop('disabled', true);
			$.post(ajaxUrl, { action: 'saykoai_reset_options', nonce: nonce }, function(resp) {
				if (resp && resp.success) {
					location.reload();
				} else {
					alert((resp && resp.data && resp.data.message) || (i18n.reset_failed || 'Reset failed'));
				}
			}).always(function() {
				btn.prop('disabled', false);
			});
		});
	});
})(jQuery);