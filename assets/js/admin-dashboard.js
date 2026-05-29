/**
 * SaykoAI Admin Dashboard
 * Handles starter sites, changelog tabs, extensions tabs, and custom fonts
 *
 * @package SaykoAI
 */
(function($) {
	'use strict';

	var dash = window.saykoaiAdminDashboard || {};
	var starterData = window.saykoaiStarterSites || {
		ajax_url: window.ajaxurl || '/wp-admin/admin-ajax.php',
		nonce: '',
		i18n: {}
	};

	function getI18n(key) {
		return (dash.i18n && dash.i18n[key]) || (starterData.i18n && starterData.i18n[key]) || key;
	}

	$(document).ready(function() {
		initChangelogTabs();
		initExtensionsTabs();
		initStarterSites();
		initCustomFonts();
		initStarterSiteImageFallback();
	});

	/**
	 * Changelog tab switching
	 */
	function initChangelogTabs() {
		var tabs = document.querySelectorAll('.saykoai-changelog-tab');
		var panels = document.querySelectorAll('.saykoai-changelog-panel');
		if (!tabs.length || !panels.length) return;

		tabs.forEach(function(tab) {
			tab.addEventListener('click', function() {
				var targetId = tab.getAttribute('aria-controls');
				tabs.forEach(function(t) {
					t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
					t.classList.toggle('saykoai-changelog-tab-active', t === tab);
					t.classList.toggle('text-gray-600', t !== tab);
				});
				panels.forEach(function(panel) {
					panel.classList.toggle('hidden', panel.id !== targetId);
				});
			});
		});
	}

	/**
	 * Extensions / Help tab switching
	 */
	function initExtensionsTabs() {
		$('.help-tab-btn').on('click', function() {
			var targetTab = $(this).data('tab');
			$('.help-tab-content').fadeOut(200, function() {
				$('#' + targetTab + '-content').fadeIn(300);
			});
		});

		$('.help-topic-btn').on('click', function() {
			var targetTab = $(this).data('target');
			$('.help-tab-btn[data-tab="' + targetTab + '"]').trigger('click');
			$('html, body').animate({ scrollTop: 0 }, 300);
		});

		if ($('#extensions-content').length) {
			$('#extensions-content').show();
		}
	}

	/**
	 * Starter site thumbnail image error fallback
	 */
	function initStarterSiteImageFallback() {
		var placeholder = dash.i18n && dash.i18n.placeholder_img;
		if (!placeholder) return;

		$('.starter-site-card img.starter-site-thumbnail, .starter-site-card img').on('error', function() {
			this.src = placeholder;
		});
	}

	/**
	 * Starter sites import / modify modals
	 */
	function initStarterSites() {
		if (!$('.import-site-btn').length && !$('.modify-site-btn').length) return;

		var currentSiteKey = '';
		var importInProgress = false;
		var ajaxData = {
			ajax_url: dash.ajax_url || starterData.ajax_url || window.ajaxurl,
			nonce: dash.nonce || starterData.nonce,
			i18n: Object.assign({}, starterData.i18n || {}, dash.i18n || {})
		};

		function openModal(siteKey, plugins) {
			currentSiteKey = siteKey;
			$('#saykoai-import-step-1').show();
			$('#saykoai-import-step-2').hide();
			$('#saykoai-import-step-3').hide();
			$('#saykoai-progress-view').show();
			$('#saykoai-success-view').hide();
			$('#saykoai-progress-bar').css('width', '0%');
			$('#saykoai-progress-percent').text('0%');
			$('#saykoai-progress-title').text(getI18n('installing'));
			$('#saykoai-progress-message').text(getI18n('setup_starter_site')).removeClass('text-red-600');
			$('#saykoai-import-title').text(getI18n('import_content'));
			$('.step-dot').removeClass('bg-blue-500 bg-saykoai-green').addClass('bg-gray-300');
			$('.step-dot[data-step="1"]').removeClass('bg-gray-300').addClass('bg-blue-500');
			$('#saykoai-import-close').prop('disabled', false).css('opacity', '1');

			var $list = $('#saykoai-plugins-list').empty();
			(plugins || []).forEach(function(p) {
				var row = '<label class="flex items-center justify-between py-2 border-b">' +
					'<span class="text-gray-800 text-medium font-medium">' + (p.name || '') + '</span>' +
					'<input type="checkbox" class="saykoai-plugin-check" data-slug="' + (p.slug || '') + '" ' + (p.checked ? 'checked' : '') + '>' +
					'</label>';
				$list.append(row);
			});

			$('#saykoai-import-modal').removeClass('hidden');
			importInProgress = false;
		}

		function closeModal() {
			if (!importInProgress) $('#saykoai-import-modal').addClass('hidden');
		}

		function openModifyModal(siteKey) {
			currentSiteKey = siteKey;
			$('#saykoai-modify-modal').removeClass('hidden');
		}

		function closeModifyModal() {
			$('#saykoai-modify-modal').addClass('hidden');
		}

		function updateNotice(message, type, subMessage) {
			var $notice = $('#import-notice');
			type = type || 'info';
			var iconClass = type === 'error' ? 'text-red-600' : (type === 'success' ? 'text-green-600' : 'text-blue-600');
			var bgClass = type === 'error' ? 'bg-red-50 border-red-200' : (type === 'success' ? 'bg-green-50 border-green-200' : 'bg-blue-50 border-blue-200');
			var textClass = type === 'error' ? 'text-red-900' : (type === 'success' ? 'text-green-900' : 'text-blue-900');
			var textClass2 = type === 'error' ? 'text-red-700' : (type === 'success' ? 'text-green-700' : 'text-blue-700');
			$notice.removeClass('bg-blue-50 border-blue-200 bg-red-50 border-red-200 bg-green-50 border-green-200')
				.addClass(bgClass)
				.find('svg').removeClass('text-blue-600 text-red-600 text-green-600').addClass(iconClass).end()
				.find('h4').removeClass('text-blue-900 text-red-900 text-green-900').addClass(textClass).text(message).end()
				.find('p').removeClass('text-blue-700 text-red-700 text-green-700').addClass(textClass2)
				.text(subMessage || (type === 'success' ? getI18n('import_success') : getI18n('demo_importing')));

			if (!$notice.hasClass('hidden')) $notice.hide().fadeIn();
			else $notice.removeClass('hidden').hide().fadeIn();
		}

		function processStep(step, config) {
			return $.ajax({
				url: ajaxData.ajax_url,
				type: 'POST',
				data: {
					action: 'saykoai_process_step',
					nonce: ajaxData.nonce,
					step: step,
					site: config.site,
					plugins: config.plugins,
					flags: config.flags,
					clean: config.clean
				}
			});
		}

		function showProgressStep() {
			$('#saykoai-import-step-1').hide();
			$('#saykoai-import-step-2').hide();
			$('#saykoai-import-step-3').show();
			$('#saykoai-progress-view').show();
			$('#saykoai-success-view').hide();
			$('.step-dot').removeClass('bg-blue-500 bg-saykoai-green').addClass('bg-gray-300');
			$('.step-dot[data-step="3"]').removeClass('bg-gray-300').addClass('bg-blue-500');
			$('#saykoai-import-close').prop('disabled', true).css('opacity', '0.5');
			$('#saykoai-import-title').text(getI18n('installing'));
		}

		function updateProgress(percent, title, message) {
			$('#saykoai-progress-bar').css('width', percent + '%');
			$('#saykoai-progress-percent').text(percent + '%');
			if (title) $('#saykoai-progress-title').text(title);
			if (message) $('#saykoai-progress-message').text(message);
		}

		function showSuccessStep() {
			$('#saykoai-progress-view').hide();
			$('#saykoai-success-view').show();
			$('#saykoai-import-title').text(getI18n('install_complete_title'));
			$('#saykoai-import-close').prop('disabled', false).css('opacity', '1');
			importInProgress = false;
		}

		function processImportSteps(config) {
			var steps = ['register', 'plugins', 'erase', 'options', 'content', 'images', 'finish'];
			var currentStepIndex = 0;
			var totalSteps = steps.length;
			var stepNames = {
				register: getI18n('register') || 'Register',
				plugins: getI18n('plugins') || 'Plugins',
				erase: getI18n('erase') || 'Clean',
				options: getI18n('options') || 'Options',
				content: getI18n('content') || 'Content',
				images: getI18n('images') || 'Images',
				finish: getI18n('finishing') || 'Finishing'
			};

			$(window).on('beforeunload.saykoaiImport', function() {
				if (importInProgress) {
					return getI18n('import_in_progress') || 'Demo import is in progress.';
				}
			});

			function handleStepError(err) {
				importInProgress = false;
				$(window).off('beforeunload.saykoaiImport');
				$('#saykoai-progress-title').text(getI18n('install_failed'));
				$('#saykoai-progress-message').text(err).addClass('text-red-600');
				$('#saykoai-import-close').prop('disabled', false).css('opacity', '1');
			}

			function processNextStep() {
				if (currentStepIndex >= steps.length) {
					importInProgress = false;
					$(window).off('beforeunload.saykoaiImport');
					updateProgress(100, getI18n('install_complete'), getI18n('starter_site_ready'));
					setTimeout(showSuccessStep, 500);
					return;
				}
				var step = steps[currentStepIndex];
				var baseProgress = Math.round((currentStepIndex / totalSteps) * 100);
				updateProgress(baseProgress, stepNames[step] || step, getI18n('processing_step'));

				processStep(step, config).done(function(response) {
					if (!response.success) {
						handleStepError(response.data && response.data.message || getI18n('import_failed'));
						return;
					}

					var stepResult = (response.data && response.data.data) || response.data || {};

					if (step === 'images' && stepResult.done === false) {
						var current = stepResult.current || 0;
						var imgTotal = stepResult.total || 1;
						var imgFraction = imgTotal > 0 ? (current / imgTotal) : 0;
						var segmentSize = 100 / totalSteps;
						var imgProgress = Math.round(baseProgress + segmentSize * imgFraction);
						var msg = (getI18n('importing_image') || 'Importing image') + ' ' + current + ' / ' + imgTotal;
						updateProgress(imgProgress, stepNames.images, msg);
						setTimeout(function() { processNextStep(); }, 100);
						return;
					}

					currentStepIndex++;
					updateProgress(Math.round((currentStepIndex / totalSteps) * 100));
					setTimeout(processNextStep, 500);
				}).fail(function(xhr) {
					var err = getI18n('error');
					if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) err = xhr.responseJSON.data.message;
					else if (xhr.responseText) {
						try {
							var r = JSON.parse(xhr.responseText);
							if (r.data && r.data.message) err = r.data.message;
						} catch(e) {}
					}
					handleStepError(err);
				});
			}
			processNextStep();
		}

		function startImport() {
			if (importInProgress) return;
			importInProgress = true;

			var selectedPlugins = $('.saykoai-plugin-check:checked').map(function() { return $(this).data('slug'); }).get();
			var flags = {};
			$('.saykoai-import-flag').each(function() { flags[$(this).data('flag')] = $(this).is(':checked'); });
			var clean = $('#saykoai-clean-install').is(':checked');
			var config = { site: currentSiteKey, plugins: selectedPlugins, flags: flags, clean: clean };

			showProgressStep();
			$.ajax({
				url: ajaxData.ajax_url,
				type: 'POST',
				data: {
					action: 'saykoai_start_import',
					nonce: ajaxData.nonce,
					site: config.site,
					plugins: config.plugins,
					flags: config.flags,
					clean: config.clean
				},
				success: function(response) {
					if (response.success) processImportSteps(config);
					else {
						importInProgress = false;
						updateNotice(response.data && response.data.message || getI18n('import_failed'), 'error');
					}
				},
				error: function(xhr) {
					importInProgress = false;
					var err = getI18n('error');
					if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) err = xhr.responseJSON.data.message;
					updateNotice(err, 'error');
				}
			});
		}

		$('.import-site-btn').on('click', function() {
			openModal($(this).data('site'), $(this).data('plugins') || []);
		});

		$('.modify-site-btn').on('click', function() {
			openModifyModal($(this).data('site'), $(this).data('plugins'));
		});

		$('#saykoai-import-close').on('click', function() {
			if (!importInProgress) closeModal();
		});

		$('#saykoai-modify-close').on('click', closeModifyModal);

		$(document).on('click', function(e) {
			if ($(e.target).is('#saykoai-modify-modal > .absolute')) closeModifyModal();
			if ($(e.target).is('#saykoai-import-modal > .absolute') && !importInProgress) closeModal();
		});

		$('#saykoai-next-btn').on('click', function() {
			$('#saykoai-import-title').text(getI18n('install_activate_plugins'));
			$('#saykoai-import-step-1').hide();
			$('#saykoai-import-step-2').show();
			$('.step-dot').removeClass('bg-blue-500 bg-saykoai-green').addClass('bg-gray-300');
			$('.step-dot[data-step="2"]').removeClass('bg-gray-300').addClass('bg-blue-500');
		});

		$('#saykoai-back-btn').on('click', function() {
			$('#saykoai-import-title').text(getI18n('import_content'));
			$('#saykoai-import-step-2').hide();
			$('#saykoai-import-step-1').show();
			$('.step-dot').removeClass('bg-blue-500 bg-saykoai-green').addClass('bg-gray-300');
			$('.step-dot[data-step="1"]').removeClass('bg-gray-300').addClass('bg-blue-500');
		});

		$('#saykoai-install-btn').on('click', function() {
			var $btn = $(this);
			if ($btn.prop('disabled')) return;
			$btn.prop('disabled', true);
			startImport();
			setTimeout(function() { $btn.prop('disabled', false); }, 1000);
		});

		$('#saykoai-remove-btn').on('click', function() {
			var siteKey = currentSiteKey;
			if (!confirm(getI18n('confirm_remove_demo'))) return;

			$('#saykoai-remove-btn').prop('disabled', true).html(
				'<svg class="w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>' + getI18n('removing')
			);

			$.ajax({
				url: ajaxData.ajax_url,
				type: 'POST',
				data: { action: 'saykoai_remove_demo', nonce: ajaxData.nonce, site: siteKey },
				success: function(response) {
					if (response.success) {
						closeModifyModal();
						location.reload();
					} else {
						alert(response.data && response.data.message || getI18n('failed_remove_demo'));
						$('#saykoai-remove-btn').prop('disabled', false).html(
							'<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' + getI18n('remove')
						);
					}
				},
				error: function() {
					alert(getI18n('error_removing_demo'));
					$('#saykoai-remove-btn').prop('disabled', false).html(
						'<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' + getI18n('remove')
					);
				}
			});
		});

		$('#saykoai-reinstall-btn').on('click', function() {
			var plugins = $('.modify-site-btn[data-site="' + currentSiteKey + '"]').data('plugins') || [];
			closeModifyModal();
			openModal(currentSiteKey, plugins);
		});

		$('.starter-site-card').each(function(index) {
			$(this).css('opacity', '0').delay(index * 100).animate({ opacity: 1 }, 300);
		});
	}

	/**
	 * Custom fonts: add, delete, preload toggle
	 */
	function initCustomFonts() {
		if (!$('#saykoai-add-custom-font').length) return;

		var nonce = dash.font_nonce || '';
		var i18n = dash.i18n || {};

		function showMessage($el, msg, isError) {
			$el.removeClass('hidden text-green-600 text-red-600')
				.addClass(isError ? 'text-red-600' : 'text-green-600')
				.text(msg).show();
			setTimeout(function() { $el.addClass('hidden'); }, 4000);
		}

		function addFontRow(data) {
			var $list = $('#saykoai-custom-fonts-list');
			if ($list.find('.saykoai-font-row').length === 0) $list.empty();
			var preloadText = i18n.preload || 'Preload';
			var row = '<div class="saykoai-font-row flex items-center justify-between px-4 py-3 hover:bg-gray-50" data-id="' + (data.id || '') + '">' +
				'<div class="flex-1 min-w-0"><span class="font-medium text-gray-900">' + (data.family || '') + '</span></div>' +
				'<div class="flex items-center gap-4">' +
				'<label class="flex items-center gap-2 cursor-pointer">' +
				'<input type="checkbox" class="saykoai-toggle-preload rounded border-gray-300 text-blue-600 focus:ring-blue-500" ' + (data.preload ? 'checked' : '') + ' data-id="' + (data.id || '') + '" />' +
				'<span class="text-sm text-gray-600">' + preloadText + '</span></label>' +
				'<button type="button" class="saykoai-delete-font text-red-600 hover:text-red-800 text-sm font-medium" data-id="' + (data.id || '') + '">' + (i18n.delete_btn || 'Delete') + '</button>' +
				'</div></div>';
			$list.append(row);
			bindRowEvents();
		}

		function bindRowEvents() {
			$('.saykoai-delete-font').off('click').on('click', function() {
				var id = $(this).data('id');
				var $row = $('.saykoai-font-row[data-id="' + id + '"]');
				if (!confirm(i18n.delete_font || 'Delete this font?')) return;
				$.post(window.ajaxurl, { action: 'saykoai_delete_custom_font', nonce: nonce, id: id })
					.done(function(r) {
						if (r.success) {
							$row.fadeOut(200, function() { $(this).remove(); });
							if (!$('#saykoai-custom-fonts-list .saykoai-font-row').length) {
								$('#saykoai-custom-fonts-list').html(
									'<div class="px-4 py-8 text-center text-gray-500 text-sm">' + (i18n.no_fonts_yet || 'No custom fonts yet. Add one above.') + '</div>'
								);
							}
						} else {
							showMessage($('#saykoai-font-message'), r.data && r.data.message ? r.data.message : (i18n.error_label || 'Error'), true);
						}
					})
					.fail(function() {
						showMessage($('#saykoai-font-message'), i18n.request_failed || 'Request failed.', true);
					});
			});

			$('.saykoai-toggle-preload').off('change').on('change', function() {
				var id = $(this).data('id');
				var preload = $(this).is(':checked');
				$.post(window.ajaxurl, { action: 'saykoai_toggle_font_preload', nonce: nonce, id: id, preload: preload ? 1 : 0 });
			});
		}

		$('#saykoai-add-custom-font').on('submit', function(e) {
			e.preventDefault();
			var $form = $(this);
			var $btn = $form.find('button[type="submit"]');
			var $msg = $('#saykoai-font-message');
			var $file = $('#saykoai-font-file')[0];
			if (!$file || !$file.files || !$file.files[0]) {
				showMessage($msg, i18n.select_woff2 || 'Please select a .woff2 font file.', true);
				return;
			}
			var fd = new FormData();
			fd.append('action', 'saykoai_upload_custom_font');
			fd.append('nonce', nonce);
			fd.append('family', $('#saykoai-font-family').val());
			fd.append('preload', $('#saykoai-font-preload').is(':checked') ? 1 : 0);
			fd.append('file', $file.files[0]);
			var $woff = $('#saykoai-font-woff')[0];
			if ($woff && $woff.files && $woff.files[0]) fd.append('file_woff', $woff.files[0]);
			var $ttf = $('#saykoai-font-ttf')[0];
			if ($ttf && $ttf.files && $ttf.files[0]) fd.append('file_ttf', $ttf.files[0]);

			$btn.prop('disabled', true).text(i18n.uploading || 'Uploading...');
			$.ajax({ url: window.ajaxurl, type: 'POST', data: fd, processData: false, contentType: false })
				.done(function(r) {
					if (r.success) {
						addFontRow(r.data);
						$form[0].reset();
						$('#saykoai-font-file, #saykoai-font-woff, #saykoai-font-ttf').val('');
						showMessage($msg, i18n.font_added || 'Font added successfully.', false);
					} else {
						showMessage($msg, (r.data && r.data.message) ? r.data.message : (i18n.upload_failed || 'Upload failed.'), true);
					}
				})
				.fail(function() {
					showMessage($msg, i18n.request_failed || 'Request failed.', true);
				})
				.always(function() {
					$btn.prop('disabled', false).text(i18n.add_font || 'Add Font');
				});
		});

		bindRowEvents();
	}

})(jQuery);
