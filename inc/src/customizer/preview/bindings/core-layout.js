import { extractResponsiveValue, extractResponsiveUnit } from '../lib/responsive-parsers.js';

/**
 * @param {object} wp
 */
export function registerCoreLayoutPreview(wp) {
    // ===========================================
    // LAYOUT SETTINGS
    // ===========================================

    // Shared: extract numeric value from responsive control (handles plain numbers, SliderControl {unit, values}, or {value, unit})
    const extractResponsiveValue = (raw, fallbackUnit = 'px') => {
        if (raw == null) return NaN;
        if (typeof raw === 'number' && !isNaN(raw)) return raw;
        if (typeof raw === 'object') {
            if (raw.values && typeof raw.values === 'object') {
                const unit = raw.unit || fallbackUnit;
                if (unit && raw.values[unit] != null) return parseFloat(raw.values[unit]);
                for (const k of ['px', 'vw', 'vh', '%', 'em', 'rem', 'pt']) {
                    if (raw.values[k] != null) return parseFloat(raw.values[k]);
                }
                const first = Object.values(raw.values).find(v => !isNaN(parseFloat(v)));
                return first != null ? parseFloat(first) : NaN;
            }
            return parseFloat(raw.value ?? raw.val ?? raw.v ?? raw);
        }
        return parseFloat(raw);
    };

    const extractResponsiveUnit = (raw, fallback = 'px') => {
        if (raw && typeof raw === 'object' && raw.unit) return raw.unit;
        return fallback;
    };

    // Maximum Site Width (responsive)
    wp.customize('maximum_site_width_responsive', function(setting) {
        if (!setting) return;
        const updateMaxWidth = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;

                const dUnit = extractResponsiveUnit(data.desktop, data.unit || 'px');
                const tUnit = extractResponsiveUnit(data.tablet, dUnit);
                const mUnit = extractResponsiveUnit(data.mobile, dUnit);

                const d = extractResponsiveValue(data.desktop, dUnit);
                const t = extractResponsiveValue(data.tablet, tUnit) || d;
                const m = extractResponsiveValue(data.mobile, mUnit) || d;
                if (isNaN(d)) return;

                document.documentElement.style.setProperty('--theme-customizer-container-max-width', `${d}${dUnit}`);
                document.documentElement.style.setProperty('--theme-customizer-container-max-width-tablet', `${t}${tUnit}`);
                document.documentElement.style.setProperty('--theme-customizer-container-max-width-mobile', `${m}${mUnit}`);
            } catch (e) {}
        };
        setting.bind((newValue) => updateMaxWidth(newValue));
        updateMaxWidth(setting.get());
    });

    // Content Area Spacing (responsive with per-device units)
    wp.customize('content_area_spacing_responsive', (setting) => {
        const updateSpacing = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;

                const dUnit = extractResponsiveUnit(data.desktop, data.unit || 'px');
                const tUnit = extractResponsiveUnit(data.tablet, dUnit);
                const mUnit = extractResponsiveUnit(data.mobile, dUnit);

                const d = extractResponsiveValue(data.desktop, dUnit);
                const t = extractResponsiveValue(data.tablet, tUnit);
                const m = extractResponsiveValue(data.mobile, mUnit);
                if (isNaN(d)) return;

                document.documentElement.style.setProperty('--theme-customizer-content-area-spacing', `${d}${dUnit}`);
                document.documentElement.style.setProperty('--theme-customizer-content-area-spacing-tablet', `${(isNaN(t) ? d : t)}${tUnit}`);
                document.documentElement.style.setProperty('--theme-customizer-content-area-spacing-mobile', `${(isNaN(m) ? d : m)}${mUnit}`);
            } catch(_) {}
        };
        setting.bind((newValue) => updateSpacing(newValue));
        updateSpacing(setting.get());
    });

    // Content Edge Spacing (responsive with per-device units)
    wp.customize('content_edge_spacing_responsive', (setting) => {
        const updateEdgeSpacing = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;

                const dUnit = extractResponsiveUnit(data.desktop, data.unit || 'vw');
                const tUnit = extractResponsiveUnit(data.tablet, dUnit);
                const mUnit = extractResponsiveUnit(data.mobile, dUnit);

                const d = extractResponsiveValue(data.desktop, dUnit);
                const t = extractResponsiveValue(data.tablet, tUnit);
                const m = extractResponsiveValue(data.mobile, mUnit);
                if (isNaN(d)) return;

                document.documentElement.style.setProperty('--theme-customizer-content-edge-spacing', `${d}${dUnit}`);
                document.documentElement.style.setProperty('--theme-customizer-content-edge-spacing-tablet', `${(isNaN(t) ? d : t)}${tUnit}`);
                document.documentElement.style.setProperty('--theme-customizer-content-edge-spacing-mobile', `${(isNaN(m) ? d : m)}${mUnit}`);
            } catch(_) {}
        };
        setting.bind((newValue) => updateEdgeSpacing(newValue));
        updateEdgeSpacing(setting.get());
    });

    // Narrow Container Max Width (responsive)
    wp.customize('narrow_container_max_width_responsive', (setting) => {
        const updateNarrowWidth = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;

                const dUnit = extractResponsiveUnit(data.desktop, data.unit || 'px');
                const tUnit = extractResponsiveUnit(data.tablet, dUnit);
                const mUnit = extractResponsiveUnit(data.mobile, dUnit);

                const d = extractResponsiveValue(data.desktop, dUnit);
                const t = extractResponsiveValue(data.tablet, tUnit) || d;
                const m = extractResponsiveValue(data.mobile, mUnit) || d;
                if (isNaN(d)) return;

                document.documentElement.style.setProperty('--theme-customizer-narrow-container-max-width', `${d}${dUnit}`);
                document.documentElement.style.setProperty('--theme-customizer-narrow-container-max-width-tablet', `${t}${tUnit}`);
                document.documentElement.style.setProperty('--theme-customizer-narrow-container-max-width-mobile', `${m}${mUnit}`);
            } catch(_) {}
        };
        setting.bind((newValue) => updateNarrowWidth(newValue));
        updateNarrowWidth(setting.get());
    });

    // Wide Alignment Offset (responsive)
    wp.customize('wide_alignment_offset_responsive', (setting) => {
        const updateWideOffset = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;

                const dUnit = extractResponsiveUnit(data.desktop, data.unit || 'px');
                const tUnit = extractResponsiveUnit(data.tablet, dUnit);
                const mUnit = extractResponsiveUnit(data.mobile, dUnit);

                const d = extractResponsiveValue(data.desktop, dUnit);
                const t = extractResponsiveValue(data.tablet, tUnit) || d;
                const m = extractResponsiveValue(data.mobile, mUnit) || d;
                if (isNaN(d)) return;

                document.documentElement.style.setProperty('--theme-customizer-wide-alignment-offset', `${d}${dUnit}`);
                document.documentElement.style.setProperty('--theme-customizer-wide-alignment-offset-tablet', `${t}${tUnit}`);
                document.documentElement.style.setProperty('--theme-customizer-wide-alignment-offset-mobile', `${m}${mUnit}`);
            } catch(_) {}
        };
        setting.bind((newValue) => updateWideOffset(newValue));
        updateWideOffset(setting.get());
    });
}
