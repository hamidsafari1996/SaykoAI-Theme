/**
 * Maps typography customizer JSON to --theme-customizer-* CSS variables.
 *
 * @package SaykoAI
 */
export class TypographyService {
    /**
     * @param {object} wp - wp global from customize preview
     */
    constructor(wp) {
        this._wp = wp;
    }

    /**
     * @param {string} prefix - base, p, h1, breadcrumbs, etc.
     * @param {string|object} typographyData
     */
    update(prefix, typographyData) {
        try {
            const data = typeof typographyData === 'string' ? JSON.parse(typographyData) : typographyData;

            if (!data || typeof data !== 'object') {
                return;
            }

            const root = document.documentElement;

            if (data.font_family) {
                if (data.font_family === 'System Default') {
                    root.style.setProperty(
                        `--theme-customizer-${prefix}-font-family`,
                        'var(--theme-customizer-fallback-font-family)'
                    );
                } else {
                    const fallback = this._wp.customize('fallback_font_family')
                        ? this._wp.customize('fallback_font_family').get()
                        : 'sans-serif';
                    const fontFamily = `'${data.font_family}', ${fallback}`;
                    root.style.setProperty(`--theme-customizer-${prefix}-font-family`, fontFamily);
                }
            }

            if (data.font_weight) {
                root.style.setProperty(`--theme-customizer-${prefix}-font-weight`, data.font_weight);
            }

            if (data.font_style) {
                root.style.setProperty(`--theme-customizer-${prefix}-font-style`, data.font_style);
            }

            if (data.font_size) {
                const extractNum = (raw) =>
                    typeof raw === 'object' ? parseFloat(raw.value ?? raw.val ?? raw.v) : parseFloat(raw);
                const d = extractNum(data.font_size.desktop);
                const t = extractNum(data.font_size.tablet);
                const m = extractNum(data.font_size.mobile);
                const unit = data.font_size.unit || 'px';

                if (!isNaN(d)) {
                    root.style.setProperty(`--theme-customizer-${prefix}-font-size`, `${d}${unit}`);
                    if (!isNaN(t)) {
                        root.style.setProperty(`--theme-customizer-${prefix}-font-size-tablet`, `${t}${unit}`);
                    }
                    if (!isNaN(m)) {
                        root.style.setProperty(`--theme-customizer-${prefix}-font-size-mobile`, `${m}${unit}`);
                    }
                }
            }

            if (data.line_height) {
                const extractNum = (raw) =>
                    typeof raw === 'object' ? parseFloat(raw.value ?? raw.val ?? raw.v) : parseFloat(raw);
                const d = extractNum(data.line_height.desktop);
                const t = extractNum(data.line_height.tablet);
                const m = extractNum(data.line_height.mobile);
                const unit = data.line_height.unit || '';

                if (!isNaN(d)) {
                    root.style.setProperty(`--theme-customizer-${prefix}-line-height`, `${d}${unit}`);
                    if (!isNaN(t)) {
                        root.style.setProperty(`--theme-customizer-${prefix}-line-height-tablet`, `${t}${unit}`);
                    }
                    if (!isNaN(m)) {
                        root.style.setProperty(`--theme-customizer-${prefix}-line-height-mobile`, `${m}${unit}`);
                    }
                }
            }

            if (data.letter_spacing) {
                const extractNum = (raw) =>
                    typeof raw === 'object' ? parseFloat(raw.value ?? raw.val ?? raw.v) : parseFloat(raw);
                const d = extractNum(data.letter_spacing.desktop);
                const t = extractNum(data.letter_spacing.tablet);
                const m = extractNum(data.letter_spacing.mobile);
                const unit = data.letter_spacing.unit || 'rem';

                if (!isNaN(d)) {
                    root.style.setProperty(`--theme-customizer-${prefix}-letter-spacing`, `${d}${unit}`);
                    if (!isNaN(t)) {
                        root.style.setProperty(`--theme-customizer-${prefix}-letter-spacing-tablet`, `${t}${unit}`);
                    }
                    if (!isNaN(m)) {
                        root.style.setProperty(`--theme-customizer-${prefix}-letter-spacing-mobile`, `${m}${unit}`);
                    }
                }
            }

            if (data.text_transform) {
                let tt = data.text_transform;
                if (typeof tt === 'object') {
                    const g1 = tt.group1 || 'none';
                    tt = g1 !== 'none' ? g1 : 'none';
                }
                root.style.setProperty(`--theme-customizer-${prefix}-text-transform`, tt);
            }

            if (data.text_decoration) {
                const td = typeof data.text_decoration === 'string' ? data.text_decoration : 'none';
                root.style.setProperty(`--theme-customizer-${prefix}-text-decoration`, td);
            }
        } catch (error) {
            console.error('Error updating typography variables:', error);
        }
    }
}
