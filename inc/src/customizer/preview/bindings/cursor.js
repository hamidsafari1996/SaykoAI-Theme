
/**
 * @param {object} wp
 */
export function registerCursorPreview(wp) {
    wp.customize('cursor_style', (value) => {
        if (!value) return;
        const update = (v) => {
            document.documentElement.style.setProperty('--theme-customizer-cursor-style', v);
            if (typeof window.saykoaiCursorInit === 'function') {
                window.saykoaiCursorInit();
            }
        };
        value.bind(update);
        update(value.get());
    });

    wp.customize('cursor_dot_circle_color', (value) => {
        if (!value) return;
        const update = (v) => {
            document.documentElement.style.setProperty('--theme-customizer-cursor-dot-color', v);
            if (typeof window.saykoaiCursorInit === 'function') {
                window.saykoaiCursorInit();
            }
        };
        value.bind(update);
        update(value.get());
    });

    wp.customize('cursor_dot_circle_size', (setting) => {
        if (!setting) return;
        const updateCursorSize = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                const extract = (raw) => {
                    if (typeof raw === 'object' && raw !== null) {
                        if (raw.values && typeof raw.values === 'object') {
                            const unit = raw.unit || 'px';
                            const v = raw.values[unit] != null ? raw.values[unit] : raw.values.px;
                            if (v != null) return parseFloat(v);
                        }
                        return parseFloat(raw.value ?? raw.val ?? raw.v ?? raw);
                    }
                    return parseFloat(raw);
                };
                const d = extract(data.desktop);
                const t = extract(data.tablet) || d;
                const m = extract(data.mobile) || d;
                if (isNaN(d)) return;
                const dotSize = Math.max(4, d);
                const circleSize = Math.max(dotSize * 3, dotSize + 12);
                document.documentElement.style.setProperty('--theme-customizer-cursor-dot-size', `${dotSize}px`);
                document.documentElement.style.setProperty('--theme-customizer-cursor-circle-size', `${circleSize}px`);
                document.documentElement.style.setProperty('--theme-customizer-cursor-dot-size-tablet', `${Math.max(4, t)}px`);
                document.documentElement.style.setProperty('--theme-customizer-cursor-circle-size-tablet', `${Math.max(Math.max(4, t) * 3, Math.max(4, t) + 12)}px`);
                document.documentElement.style.setProperty('--theme-customizer-cursor-dot-size-mobile', `${Math.max(4, m)}px`);
                document.documentElement.style.setProperty('--theme-customizer-cursor-circle-size-mobile', `${Math.max(Math.max(4, m) * 3, Math.max(4, m) + 12)}px`);
                if (typeof window.saykoaiCursorInit === 'function') {
                    window.saykoaiCursorInit();
                }
            } catch (_) {}
        };
        setting.bind((newValue) => updateCursorSize(newValue));
        updateCursorSize(setting.get());
    });

    wp.customize('cursor_image_normal', (value) => {
        if (!value) return;
        value.bind(() => {
            if (wp.customize && wp.customize.previewer) {
                wp.customize.previewer.refresh();
            }
        });
    });

    wp.customize('cursor_image_click', (value) => {
        if (!value) return;
        value.bind(() => {
            if (wp.customize && wp.customize.previewer) {
                wp.customize.previewer.refresh();
            }
        });
    });
}
