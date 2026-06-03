/**
 * SaykoAI Starter Sites import wizard
 *
 * @package SaykoAI
 */
(function($) {
	'use strict';

	var cfg = window.saykoaiStarterSites || {};
	var i18n = cfg.i18n || {};

	var state = {
		demo: null,
		stepIndex: 0,
		wizardSteps: ['content', 'plugins', 'progress'],
		config: {
			content: true,
			settings: true,
			cleanup: true,
			plugins: []
		},
		pluginsStatus: {},
		installing: false,
		importerData: null,
		contentDuration: 600
	};

	var $modal, $back, $next, $footer, $indicators, $modalBusyTargets, $successModal;

	$(document).ready(init);

	function openModal($el) {
		$el.removeClass('hidden').addClass('flex').attr('aria-hidden', 'false');
	}

	function closeModal($el) {
		$el.addClass('hidden').removeClass('flex').attr('aria-hidden', 'true');
	}

	function setModalBusy(isBusy) {
		if (!$modalBusyTargets) return;
		$modalBusyTargets.toggleClass('pointer-events-none opacity-50', isBusy);
	}

	function init() {
		if (!$('#saykoai-starter-modal').length) return;

		$modal = $('#saykoai-starter-modal');
		$successModal = $('#saykoai-starter-success-modal');
		$back = $('#saykoai-starter-back');
		$next = $('#saykoai-starter-next');
		$footer = $('.saykoai-starter-modal-footer');
		$indicators = $('.saykoai-starter-steps-indicator span');
		$modalBusyTargets = $modal.find('.saykoai-starter-modal-close, .saykoai-starter-modal-footer');

		$(document).on('click', '.saykoai-starter-open-import', openImport);
		$modal.find('.saykoai-starter-modal-backdrop, .saykoai-starter-modal-close').on('click', tryCloseModal);
		$back.on('click', goBack);
		$next.on('click', goNext);
		$('#saykoai-starter-retry').on('click', retryImport);
		$('#saykoai-starter-refresh').on('click', refreshCatalog);
		$('#saykoai-starter-success-modal').find('.saykoai-starter-modal-backdrop, .saykoai-starter-modal-close').on('click', closeSuccessModal);

		maybeShowImportSuccessModal();

		window.addEventListener('beforeunload', function(e) {
			if (state.installing) {
				e.preventDefault();
				e.returnValue = '';
			}
		});
	}

	function getPluginName(slug) {
		var map = cfg.pluginMap || {};
		if (map[slug]) return map[slug];
		return slug.replace(/-/g, ' ').replace(/\b\w/g, function(c) { return c.toUpperCase(); });
	}

	function getEffectivePlugins() {
		var required = cfg.requiredPlugins || [];
		var demo = state.demo && state.demo.plugins ? state.demo.plugins : [];
		var merged = required.slice();
		demo.forEach(function(slug) {
			if (merged.indexOf(slug) === -1) {
				merged.push(slug);
			}
		});
		return merged;
	}

	function openImport(e) {
		e.preventDefault();
		var $card = $(this).closest('.saykoai-starter-card');
		state.demo = {
			slug: $card.data('slug'),
			name: $card.data('name'),
			plugins: parsePlugins($card.data('plugins')),
			preview: $card.data('preview')
		};
		resetWizard();
		buildPluginsList();
		openModal($modal);
	}

	function parsePlugins(raw) {
		if (Array.isArray(raw)) return raw;
		if (typeof raw === 'string') {
			try { return JSON.parse(raw); } catch (err) { return []; }
		}
		return [];
	}

	function resetWizard() {
		state.stepIndex = 0;
		state.installing = false;
		state.importerData = null;
		state.config = {
			content: true,
			settings: true,
			cleanup: true,
			plugins: getEffectivePlugins().map(function(p) {
				return { plugin: p, enabled: true };
			})
		};
		setModalBusy(false);
		$('input[name="import_content"]').prop('checked', true);
		$('input[name="import_settings"]').prop('checked', true);
		$('input[name="cleanup"]').prop('checked', true);
		showWizardStep('content');
		updateFooter();
	}

	function buildPluginsList() {
		var $list = $('#saykoai-starter-plugins-list').empty();
		var plugins = getEffectivePlugins();

		if (!plugins.length) {
			$list.html('<p class="text-sm text-gray-500">' + (i18n.no_plugins || 'No additional plugins required.') + '</p>');
			return;
		}

		$.post(cfg.ajax_url, {
			action: 'saykoai_starter_get_plugins_status',
			nonce: cfg.nonce,
			plugins: JSON.stringify(plugins)
		}).done(function(res) {
			if (res.success) {
				state.pluginsStatus = res.data.status || {};
			}
			renderPluginsList($list, plugins);
		}).fail(function() {
			renderPluginsList($list, plugins);
		});
	}

	function renderPluginsList($list, plugins) {
		var checkboxClass = 'flex items-start gap-2.5 p-3 border border-gray-200 rounded-md cursor-pointer';
		var checkboxSpanClass = 'flex flex-col gap-1 text-sm text-gray-700';

		plugins.forEach(function(slug) {
			var active = !!state.pluginsStatus[slug];
			var suffix = active ? ' ✓' : '';
			var $label = $('<label class="' + checkboxClass + (active ? ' opacity-55' : '') + '">' +
				'<input class="mt-0.5 rounded border-gray-300 text-saykoai-green focus:ring-saykoai-green" type="checkbox" data-plugin="' + slug + '" ' + (active ? 'disabled checked' : 'checked') + ' />' +
				'<span class="' + checkboxSpanClass + (active ? ' text-green-600' : '') + '">' + getPluginName(slug) + (active ? ' (active)' : '') + suffix + '</span></label>');
			$list.append($label);
		});
	}

	function readConfigFromForm() {
		state.config.content = $('input[name="import_content"]').is(':checked');
		state.config.settings = $('input[name="import_settings"]').is(':checked');
		state.config.cleanup = $('input[name="cleanup"]').is(':checked');
		state.config.plugins = [];
		$('#saykoai-starter-plugins-list input[type="checkbox"][data-plugin]').each(function() {
			var slug = $(this).data('plugin');
			if (!$(this).prop('disabled')) {
				state.config.plugins.push({ plugin: slug, enabled: $(this).is(':checked') });
			}
		});

		// Fallback when the plugin step was skipped or checkboxes are not rendered yet.
		if (!state.config.plugins.length) {
			getEffectivePlugins().forEach(function(slug) {
				if (!state.pluginsStatus[slug]) {
					state.config.plugins.push({ plugin: slug, enabled: true });
				}
			});
		}
	}

	function getPluginsToInstall() {
		return state.config.plugins.filter(function(p) {
			return p.enabled && !state.pluginsStatus[p.plugin];
		}).map(function(p) {
			return p.plugin;
		});
	}

	function showWizardStep(step) {
		$('.saykoai-starter-step').addClass('hidden');
		$('.saykoai-starter-step[data-step="' + step + '"]').removeClass('hidden');

		var idx = state.wizardSteps.indexOf(step);
		if (idx >= 0) {
			state.stepIndex = idx;
			$indicators.removeClass('bg-saykoai-green').addClass('bg-gray-300').eq(idx).removeClass('bg-gray-300').addClass('bg-saykoai-green');
		}
		updateFooter();
	}

	function updateFooter() {
		var step = state.wizardSteps[state.stepIndex];
		var isProgress = step === 'progress';

		$footer.toggle(!isProgress && step !== 'complete' && step !== 'error');
		$back.toggle(state.stepIndex > 0 && !isProgress);
		$next.text(state.stepIndex === state.wizardSteps.length - 2 ? (i18n.install || 'Install') : (i18n.next || 'Next'));
		$next.toggle(!isProgress);
	}

	function goBack() {
		if (state.stepIndex <= 0) return;
		showWizardStep(state.wizardSteps[state.stepIndex - 1]);
	}

	function goNext() {
		readConfigFromForm();

		if (state.stepIndex === 0) {
			var plugins = getEffectivePlugins();
			var needsPluginsStep = plugins.some(function(slug) {
				return !state.pluginsStatus[slug];
			});
			if (needsPluginsStep && plugins.length) {
				showWizardStep('plugins');
				return;
			}
			startInstall();
			return;
		}

		if (state.stepIndex === 1) {
			startInstall();
		}
	}

	function tryCloseModal() {
		if (state.installing) return;
		closeModal($modal);
	}

	function closeSuccessModal() {
		closeModal($successModal);
	}

	function maybeShowImportSuccessModal() {
		var params = new URLSearchParams(window.location.search);
		if (params.get('import') !== 'complete') return;

		params.delete('import');
		var query = params.toString();
		var cleanUrl = window.location.pathname + (query ? '?' + query : '') + window.location.hash;
		window.history.replaceState({}, '', cleanUrl);

		openModal($successModal);
	}

	function reloadAfterImport() {
		var url = new URL(window.location.href);
		url.searchParams.set('import', 'complete');
		window.location.href = url.toString();
	}

	function setProgress(percent, label) {
		if (percent !== null && percent !== undefined) {
			$('#saykoai-starter-progress-fill').css('width', percent + '%');
			$('#saykoai-starter-progress-percent').text(Math.round(percent) + '%');
		}
		if (label) $('#saykoai-starter-progress-label').text(label);
	}

	function getInstallSteps() {
		var steps = [];

		if (getPluginsToInstall().length) {
			steps.push('plugins');
		}
		if (state.config.cleanup) {
			steps.push('erase_content');
		}
		if (state.config.settings) {
			steps.push('options');
			steps.push('widgets');
		}
		if (state.config.content) {
			steps.push('content');
		}
		steps.push('finish');
		return steps;
	}

	function stepLabel(key) {
		var labels = {
			fetch_package: i18n.fetching || 'Fetching demo package…',
			plugins: i18n.plugins_step || 'Installing plugins…',
			erase_content: i18n.erase_step || 'Cleaning previous content…',
			options: i18n.options_step || 'Importing settings…',
			widgets: i18n.widgets_step || 'Importing widgets…',
			content: i18n.content_step || 'Importing content…',
			finish: i18n.finish_step || 'Finishing import…'
		};
		return labels[key] || key;
	}

	function ajaxPost(action, data) {
		return $.ajax({
			url: cfg.ajax_url,
			type: 'POST',
			data: $.extend({ action: action, nonce: cfg.nonce }, data || {})
		});
	}

	function withBackoff(fn, retries) {
		retries = retries || 0;
		return fn().fail(function(xhr) {
			if (retries >= 4) return $.Deferred().reject(xhr).promise();
			var delay = Math.pow(2, retries) * 1000;
			return $.Deferred(function(def) {
				setTimeout(function() {
					withBackoff(fn, retries + 1).then(def.resolve, def.reject);
				}, delay);
			}).promise();
		});
	}

	function runContentImport() {
		var url = cfg.ajax_url + '?action=saykoai_starter_import_content&nonce=' + encodeURIComponent(cfg.nonce);
		var body = {};

		if (state.importerData) {
			body.importer_data = state.importerData;
			body.duration = state.contentDuration;
		}

		return fetch(url, {
			method: 'POST',
			headers: {
				'Accept': 'text/event-stream',
				'Content-Type': 'application/json'
			},
			body: JSON.stringify(body),
			credentials: 'same-origin'
		}).then(function(response) {
			if (!response.ok) throw new Error(i18n.generic_error || 'Request failed');
			return readSSE(response);
		});
	}

	function readSSE(response) {
		var reader = response.body.getReader();
		var decoder = new TextDecoder();
		var buffer = '';
		var completed = false;

		function process() {
			return reader.read().then(function(result) {
				if (result.done) {
					if (!completed) return $.Deferred().reject(new Error(i18n.generic_error)).promise();
					return;
				}
				buffer += decoder.decode(result.value, { stream: true });
				var parts = buffer.split('\n\n');
				buffer = parts.pop();

				parts.forEach(function(chunk) {
					var event = 'message';
					var data = '';
					chunk.split('\n').forEach(function(line) {
						if (line.indexOf('event:') === 0) event = line.slice(6).trim();
						if (line.indexOf('data:') === 0) data = line.slice(5).trim();
					});
					if (!data) return;
					var parsed = JSON.parse(data);
					if (event === 'status' && parsed.message) {
						setProgress(null, parsed.message);
					}
					if (event === 'complete') {
						if (parsed.status === 'content_import_timeout_reached') {
							state.importerData = parsed.importer_data;
							throw { resume: true };
						}
						completed = true;
					}
					if (event === 'error') {
						throw new Error(parsed.message || i18n.generic_error);
					}
				});

				if (completed) return;
				return process();
			});
		}

		return process().catch(function(err) {
			if (err && err.resume) {
				return runContentImport();
			}
			return $.Deferred().reject(err).promise();
		});
	}

	function runStep(stepKey, progressBase, progressSpan) {
		setProgress(progressBase, stepLabel(stepKey));

		if (stepKey === 'plugins') {
			var enabled = getPluginsToInstall();

			if (!enabled.length) return $.when();

			return withBackoff(function() {
				return ajaxPost('saykoai_starter_activate_plugins', { plugins: enabled.join(':') });
			}).then(function(res) {
				if (!res.success) throw new Error((res.data && res.data.message) || i18n.generic_error);
				if (res.data && res.data.warnings && res.data.warnings.length) {
					console.warn('Starter Sites plugin warnings:', res.data.warnings);
				}
			});
		}

		if (stepKey === 'erase_content') {
			return withBackoff(function() {
				return ajaxPost('saykoai_starter_erase_content', { scope: 'all' });
			}).then(function(res) {
				if (!res.success) throw new Error((res.data && res.data.message) || i18n.generic_error);
			});
		}

		if (stepKey === 'options') {
			return withBackoff(function() {
				return ajaxPost('saykoai_starter_import_options');
			}).then(function(res) {
				if (!res.success) throw new Error((res.data && res.data.message) || i18n.generic_error);
			});
		}

		if (stepKey === 'widgets') {
			return withBackoff(function() {
				return ajaxPost('saykoai_starter_import_widgets');
			}).then(function(res) {
				if (!res.success) throw new Error((res.data && res.data.message) || i18n.generic_error);
			});
		}

		if (stepKey === 'content') {
			state.importerData = null;
			return runContentImport().then(function() { return; });
		}

		if (stepKey === 'finish') {
			return withBackoff(function() {
				return ajaxPost('saykoai_starter_import_finish');
			}).then(function(res) {
				if (!res.success) throw new Error((res.data && res.data.message) || i18n.generic_error);
			});
		}

		return $.when();
	}

	function startInstall() {
		readConfigFromForm();
		state.installing = true;
		setModalBusy(true);
		showWizardStep('progress');
		$footer.hide();

		var steps = ['fetch_package'].concat(getInstallSteps());
		var total = steps.length;
		var current = 0;

		function advance() {
			if (current >= total) {
				state.installing = false;
				setProgress(100, i18n.complete || 'Import complete!');
				reloadAfterImport();
				return;
			}

			var key = steps[current];
			var pct = (current / total) * 100;
			setProgress(pct, stepLabel(key));

			var promise;

			if (key === 'fetch_package') {
				promise = ajaxPost('saykoai_starter_fetch_package', {
					slug: state.demo.slug,
					name: state.demo.name
				}).then(function(res) {
					if (!res.success) throw new Error((res.data && res.data.message) || i18n.generic_error);
				});
			} else {
				promise = runStep(key, pct);
			}

			promise.then(function() {
				current++;
				setProgress((current / total) * 100);
				advance();
			}).catch(showError);
		}

		advance();
	}

	function showError(err) {
		state.installing = false;
		setModalBusy(false);
		var msg = (err && err.message) ? err.message : (i18n.generic_error || 'Import failed');
		$('#saykoai-starter-error-message').text(msg);
		$('.saykoai-starter-step').addClass('hidden');
		$('.saykoai-starter-step-error').removeClass('hidden');
		$footer.hide();
	}

	function retryImport() {
		resetWizard();
		startInstall();
	}

	function refreshCatalog() {
		var $btn = $('#saykoai-starter-refresh').prop('disabled', true);
		$.post(cfg.ajax_url, { action: 'saykoai_starter_list_demos', nonce: cfg.nonce, force: 1 })
			.always(function() { $btn.prop('disabled', false); })
			.done(function(res) {
				if (res.success) window.location.reload();
			});
	}

})(jQuery);