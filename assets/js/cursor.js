/**
 * Theme custom cursor (dot above, dot+circle, or custom upload)
 *
 * @package SaykoAI
 */
(function () {
	'use strict';

	var state = {
		mode: null,
		overlay: null,
		cursorStyleEl: null,
		mouseMoveHandler: null,
		mouseDownHandler: null,
		mouseUpHandler: null,
	};

	function getCursorVar(name) {
		var root = document.documentElement;
		var val = getComputedStyle(root).getPropertyValue('--theme-customizer-' + name);
		return val ? val.trim() : '';
	}

	// When running inside the Customizer preview, try to read the live
	// responsive slider value directly from wp.customize so changes take
	// effect immediately, even before PHP regenerates dynamic CSS.
	function getResponsiveSizeFromCustomizer() {
		if (typeof wp === 'undefined' || !wp.customize || !wp.customize('cursor_dot_circle_size')) {
			return null;
		}
		try {
			var setting = wp.customize('cursor_dot_circle_size');
			if (!setting) return null;
			var raw = setting.get();
			var data = typeof raw === 'string' ? JSON.parse(raw) : raw;
			if (!data || typeof data !== 'object') return null;

			var desktop = data.desktop;
			if (desktop == null) return null;

			// SliderControl stores { unit, values: { px: 24 } }; ResponsiveControl may use plain numbers.
			if (typeof desktop === 'object' && desktop !== null) {
				if (desktop.values && typeof desktop.values === 'object') {
					var unit = desktop.unit || 'px';
					var v = desktop.values[unit] != null ? desktop.values[unit] : desktop.values.px;
					if (v != null) {
						var n = parseFloat(v);
						if (!isNaN(n)) return n;
					}
				}
				if (typeof desktop.value !== 'undefined') return parseFloat(desktop.value);
				if (typeof desktop.val !== 'undefined') return parseFloat(desktop.val);
			}
			var num = parseFloat(desktop);
			return isNaN(num) ? null : num;
		} catch (e) {
			console.error('Error reading cursor_dot_circle_size from customizer:', e);
			return null;
		}
	}

	// Live offset helper for the "Small dot above cursor" responsive slider.
	function getDotAboveOffsetFromCustomizer() {
		if (typeof wp === 'undefined' || !wp.customize || !wp.customize('cursor_dot_above_offset')) {
			return null;
		}
		try {
			var setting = wp.customize('cursor_dot_above_offset');
			if (!setting) return null;
			var raw = setting.get();
			var data = typeof raw === 'string' ? JSON.parse(raw) : raw;
			if (!data || typeof data !== 'object') return null;

			var desktop = data.desktop;
			if (desktop == null) return null;

			if (typeof desktop === 'object' && desktop !== null) {
				if (desktop.values && typeof desktop.values === 'object') {
					var unit = desktop.unit || 'px';
					var v = desktop.values[unit] != null ? desktop.values[unit] : desktop.values.px;
					if (v != null) {
						var n = parseFloat(v);
						if (!isNaN(n)) return n;
					}
				}
				if (typeof desktop.value !== 'undefined') return parseFloat(desktop.value);
				if (typeof desktop.val !== 'undefined') return parseFloat(desktop.val);
			}
			var num = parseFloat(desktop);
			return isNaN(num) ? null : num;
		} catch (e) {
			console.error('Error reading cursor_dot_above_offset from customizer:', e);
			return null;
		}
	}

	function cleanup() {
		if (state.overlay && state.overlay.parentNode) {
			state.overlay.parentNode.removeChild(state.overlay);
		}
		state.overlay = null;

		if (state.cursorStyleEl && state.cursorStyleEl.parentNode) {
			state.cursorStyleEl.parentNode.removeChild(state.cursorStyleEl);
		}
		state.cursorStyleEl = null;

		if (state.mouseMoveHandler) {
			document.removeEventListener('mousemove', state.mouseMoveHandler);
		}
		if (state.mouseDownHandler) {
			document.removeEventListener('mousedown', state.mouseDownHandler);
		}
		if (state.mouseUpHandler) {
			document.removeEventListener('mouseup', state.mouseUpHandler);
		}

		state.mouseMoveHandler = null;
		state.mouseDownHandler = null;
		state.mouseUpHandler = null;
		state.mode = null;

		// Restore default cursor (remove inline overrides).
		document.documentElement.style.cursor = '';
		document.body.style.cursor = '';
	}

	function isPointerElement(el) {
		if (!el) return false;
		var sel = 'a[href], button, [role="button"], [role="link"], input[type="submit"], input[type="button"], input[type="image"], input[type="reset"], select, .button, .btn, .wp-block-button__link';
		if (el.closest) return !!el.closest(sel);
		var m = el.matches || el.msMatchesSelector || el.webkitMatchesSelector;
		if (!m) return false;
		do {
			if (m.call(el, sel)) return true;
			el = el.parentElement;
		} while (el && el !== document.body);
		return false;
	}

	function parseCursorUrl(urlValue) {
		if (!urlValue || urlValue === 'none') return '';
		if (typeof urlValue === 'string' && urlValue.indexOf('url(') === 0) {
			return urlValue.replace(/^url\s*\(\s*['"]?/, '').replace(/['"]?\s*\)\s*$/, '').trim();
		}
		return urlValue;
	}

	function initCustomUpload() {
		var normal = getCursorVar('cursor-url-normal');
		var normalUrl = parseCursorUrl(normal);
		if (!normalUrl) {
			return;
		}

		var click = getCursorVar('cursor-url-click');
		var clickUrl = parseCursorUrl(click);

		var styleEl = document.createElement('style');
		styleEl.id = 'saykoai-cursor-hide-native';
		styleEl.textContent = '*,*::before,*::after{cursor:none!important}';
		document.head.appendChild(styleEl);
		state.cursorStyleEl = styleEl;

		var el = document.createElement('div');
		el.id = 'saykoai-cursor-overlay';
		el.setAttribute('aria-hidden', 'true');
		el.style.cssText =
			'position:fixed;left:0;top:0;width:100%;height:100%;pointer-events:none;z-index:2147483647;';

		var img = document.createElement('img');
		img.src = normalUrl;
		img.alt = '';
		img.style.cssText =
			'position:fixed;left:0;top:0;transform:translate(-50%,-50%);pointer-events:none;max-width:48px;max-height:48px;width:auto;height:auto;object-fit:contain;';
		el.appendChild(img);

		document.body.appendChild(el);
		state.overlay = el;

		state.mouseMoveHandler = function (e) {
			img.style.left = e.clientX + 'px';
			img.style.top = e.clientY + 'px';
			if (clickUrl) {
				var target = document.elementFromPoint(e.clientX, e.clientY);
				img.src = isPointerElement(target) ? clickUrl : normalUrl;
			}
		};

		document.addEventListener('mousemove', state.mouseMoveHandler, { passive: true });
		state.mode = 'custom_upload';
	}

	function initDotCursor(mode) {
		var color = getCursorVar('cursor-dot-color') || '#333333';
		var dotSize = parseFloat(getCursorVar('cursor-dot-size')) || 8;
		var circleSize = parseFloat(getCursorVar('cursor-circle-size')) || dotSize * 3;

		// In the Customizer preview, prefer the live slider value over the static CSS variable.
		var liveSize = getResponsiveSizeFromCustomizer();
		if (liveSize && !isNaN(liveSize)) {
			dotSize = liveSize;
			circleSize = Math.max(dotSize * 3, dotSize + 12);
		}

		// For the \"small dot above cursor\" style, keep the native cursor visible.
		// For the circle style, hide the native cursor and replace it.
		if (mode === 'dot_circle') {
			document.documentElement.style.cursor = 'none';
			document.body.style.cursor = 'none';
		}

		var el = document.createElement('div');
		el.id = 'saykoai-cursor-overlay';
		el.setAttribute('aria-hidden', 'true');
		el.style.cssText =
			'position:fixed;left:0;top:0;width:100%;height:100%;pointer-events:none;z-index:2147483647;';

		// Base dot.
		var dot = document.createElement('div');
		dot.style.cssText =
			'position:fixed;border-radius:50%;background:' +
			color +
			';transform:translate(-50%,-50%);pointer-events:none;transition:left 80ms ease-out,top 80ms ease-out;';
		dot.style.width = dotSize + 'px';
		dot.style.height = dotSize + 'px';

		if (mode === 'dot_above') {
			// Prefer live Customizer value; fall back to CSS variable.
			var liveOffset = getDotAboveOffsetFromCustomizer();
			var offset = -12;
			if (liveOffset !== null && !isNaN(liveOffset)) {
				offset = liveOffset;
			} else {
				var offsetVar = getCursorVar('cursor-dot-above-offset');
				var parsed = parseFloat(offsetVar);
				if (!isNaN(parsed)) {
					offset = parsed;
				}
			}
			dot.style.marginTop = offset + 'px';
		}

		// Optional dashed circle.
		if (mode === 'dot_circle') {
			var circle = document.createElement('div');
			circle.style.cssText =
				'position:fixed;border:1px dashed ' +
				color +
				';border-radius:50%;transform:translate(-50%,-50%);pointer-events:none;transition:left 80ms ease-out,top 80ms ease-out;';
			circle.style.width = circleSize + 'px';
			circle.style.height = circleSize + 'px';
			el.appendChild(circle);
		}

		el.appendChild(dot);
		document.body.appendChild(el);

		state.overlay = el;

		var elements = el.querySelectorAll('div');
		var lastX = null;
		var lastY = null;
		state.mouseMoveHandler = function (e) {
			var x = e.clientX;
			var y = e.clientY;
			if (lastX === null) {
				lastX = x;
				lastY = y;
			}

			// Base positions for circle and dot.
			elements.forEach(function (node) {
				node.style.left = x + 'px';
				node.style.top = y + 'px';
			});

			// For the circle mode, offset the inner dot within the circle to show direction.
			if (mode === 'dot_circle') {
				var dx = x - lastX;
				var dy = y - lastY;
				lastX = x;
				lastY = y;

				var len = Math.sqrt(dx * dx + dy * dy) || 0;
				if (len > 0) {
					var nx = dx / len;
					var ny = dy / len;
					var maxOffset = circleSize / 3;
					var offset = Math.min(len, maxOffset);
					var offsetX = nx * offset;
					var offsetY = ny * offset;

					dot.style.transform =
						'translate(calc(-50% + ' + offsetX + 'px), calc(-50% + ' + offsetY + 'px))';
				}
			}
		};

		document.addEventListener('mousemove', state.mouseMoveHandler, { passive: true });
		state.mode = mode;
	}

	function init() {
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			return;
		}

		cleanup();

		var style = getCursorVar('cursor-style');
		if (!style || style === 'default') {
			return;
		}

		if (style === 'custom_upload') {
			initCustomUpload();
			return;
		}

		if (style === 'dot_above' || style === 'dot_circle') {
			initDotCursor(style);
		}
	}

	// Expose for Customizer preview to re-run after CSS variable updates
	window.saykoaiCursorInit = init;

	// Initial run on page load.
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}

	// Live update inside the Customizer preview.
	if (typeof wp !== 'undefined' && wp.customize) {
		[
			'cursor_style',
			'cursor_image_normal',
			'cursor_image_click',
			'cursor_dot_circle_color',
			'cursor_dot_circle_size',
			'cursor_dot_above_offset',
		].forEach(
			function (id) {
				if (wp.customize(id)) {
					wp.customize(id, function (setting) {
						setting.bind(function () {
							init();
						});
					});
				}
			}
		);
	}
})();

