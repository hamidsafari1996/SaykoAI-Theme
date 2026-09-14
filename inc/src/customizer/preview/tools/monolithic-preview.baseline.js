/**
 * Customizer Preview with CSS Variables
 * 
 * @package SaykoAI
 */

import { __ } from '@wordpress/i18n';

// Initialize live preview when customizer preview is ready
// The script is loaded with 'customize-preview' dependency, so wp.customize should be available
(function() {
    'use strict';
    
    var initialized = false;
    
    // Use WordPress standard pattern for customizer preview initialization
    function init() {
        if (typeof wp === 'undefined' || !wp.customize) {
            // Retry if wp.customize not ready yet (max 20 attempts = 1 second)
            if (init.retries === undefined) init.retries = 0;
            if (init.retries < 20) {
                init.retries++;
                setTimeout(init, 50);
            } else {
                console.error('[SaykoAI Preview] wp.customize not available after retries');
            }
            return;
        }
        
        // Check if customizer is already ready
        var isReady = false;
        try {
            if (wp.customize.state && wp.customize.state('ready')) {
                isReady = wp.customize.state('ready').get();
            }
        } catch (e) {
            // State API might not be available, that's okay
        }
        
        if (isReady && !initialized) {
            // Already ready, initialize immediately
            try {
                initLivePreview();
                initialized = true;
            } catch (error) {
                console.error('[SaykoAI Preview] Error initializing live preview:', error);
            }
        } else if (!initialized) {
            // Not ready yet, wait for ready event
            wp.customize.bind('ready', function() {
                if (!initialized) {
                    try {
                        initLivePreview();
                        initialized = true;
                    } catch (error) {
                        console.error('[SaykoAI Preview] Error initializing live preview:', error);
                    }
                }
            });
            
            // Fallback: if ready event doesn't fire within 1 second, try to initialize anyway
            setTimeout(function() {
                if (!initialized) {
                    try {
                        initLivePreview();
                        initialized = true;
                    } catch (error) {
                        console.error('[SaykoAI Preview] Error initializing live preview (timeout):', error);
                    }
                }
            }, 1000);
        }
    }
    
    // Start initialization immediately
    // In preview iframe, wp.customize should be available, but we wait for ready event
    init();
})();

/**
 * Initialize live preview
 */
function initLivePreview() {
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

    // ===========================================
    // CURSOR SETTINGS
    // ===========================================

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

    // ===========================================
    // COLOR SETTINGS
    // ===========================================

    // Global Color Palette
    for (let i = 1; i <= 8; i++) {
        wp.customize(`global_palette_${i}`, (value) => {
        value.bind((newValue) => {
                document.documentElement.style.setProperty(`--theme-customizer-global-palette-${i}`, newValue);
        });
    });
    }

    // Base Colors
    wp.customize('base_text_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-base-text-color', newValue);
        });
    });

    wp.customize('links_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-links-color', newValue);
        });
    });

    wp.customize('links_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-links-hover-color', newValue);
        });
    });

    wp.customize('text_selection_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-text-selection-color', newValue);
        });
    });

    wp.customize('borders_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-borders-color', newValue);
        });
    });

    // Heading Colors
    wp.customize('h1_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-h1-color', newValue);
        });
    });

    wp.customize('h2_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-h2-color', newValue);
        });
    });

    wp.customize('h3_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-h3-color', newValue);
        });
    });

    wp.customize('h4_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-h4-color', newValue);
        });
    });

    wp.customize('h5_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-h5-color', newValue);
        });
    });

    wp.customize('h6_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-h6-color', newValue);
        });
    });

    // Site Background
    wp.customize('site_background', (value) => {
        value.bind((newValue) => {
            // Determine site background type
            let siteBgType = 'solid'; // default
            if (newValue && (newValue.startsWith('http') || newValue.startsWith('url('))) {
                siteBgType = 'image';
            } else if (newValue && newValue.includes('gradient')) {
                siteBgType = 'gradient';
            }
            
            // Update body class
            const body = document.body;
            // Remove existing site background classes
            body.classList.remove('site-bg-solid', 'site-bg-gradient', 'site-bg-image');
            // Add new class
            body.classList.add('site-bg-' + siteBgType);
            
            // Update CSS variables based on background type
            if (siteBgType === 'image') {
                // It's an image URL
                document.documentElement.style.setProperty('--theme-customizer-site-background-image', newValue);
                document.documentElement.style.setProperty('--theme-customizer-site-background', 'transparent');
                document.documentElement.style.removeProperty('--theme-customizer-site-background-gradient');
            } else if (siteBgType === 'gradient') {
                // It's a gradient
                document.documentElement.style.setProperty('--theme-customizer-site-background-gradient', newValue);
                document.documentElement.style.setProperty('--theme-customizer-site-background', 'transparent');
                document.documentElement.style.removeProperty('--theme-customizer-site-background-image');
            } else {
                // It's a solid color
                document.documentElement.style.setProperty('--theme-customizer-site-background', newValue);
                document.documentElement.style.removeProperty('--theme-customizer-site-background-image');
                document.documentElement.style.removeProperty('--theme-customizer-site-background-gradient');
            }
        });
    });

    wp.customize('site_background_repeat', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-site-background-repeat', newValue);
        });
    });

    wp.customize('site_background_size', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-site-background-size', newValue);
        });
    });

    wp.customize('site_background_attachment', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-site-background-attachment', newValue);
        });
    });

    wp.customize('site_background_overlay_enabled', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-site-background-overlay-enabled', newValue ? '1' : '0');
        });
    });

    wp.customize('site_background_overlay_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-site-background-overlay-color', newValue);
        });
    });

    wp.customize('site_background_base_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-site-background-base-color', newValue);
        });
    });

    // ===========================================
    // TYPOGRAPHY SETTINGS
    // ===========================================

    // Fallback Font Family
    wp.customize('fallback_font_family', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-fallback-font-family', newValue);
        });
    });

    // Base Font Typography
    wp.customize('base_font_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('base', newValue);
        });
    });

    // P (Paragraph) Typography
    wp.customize('p_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('p', newValue);
        });
    });

    // Heading Typography
    wp.customize('h1_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('h1', newValue);
        });
    });

    wp.customize('h2_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('h2', newValue);
        });
    });

    wp.customize('h3_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('h3', newValue);
        });
    });

    wp.customize('h4_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('h4', newValue);
        });
    });

    wp.customize('h5_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('h5', newValue);
        });
    });

    wp.customize('h6_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('h6', newValue);
        });
    });

    wp.customize('button_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('button', newValue);
        });
    });

    wp.customize('quote_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('quote', newValue);
        });
    });

    wp.customize('pullquote_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('pullquote', newValue);
        });
    });

    wp.customize('figcaption_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('figcaption', newValue);
        });
    });

    // ===========================================
    // BUTTON SETTINGS
    // ===========================================

    // Button Min Height (responsive)
    wp.customize('button_min_height', (setting) => {
        const updateMinHeight = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                // Extract numeric values - responsive control stores simple numbers
                const extract = (raw) => {
                    if (typeof raw === 'object' && raw !== null) {
                        return parseFloat(raw.value ?? raw.val ?? raw.v ?? raw.values?.px ?? raw);
                    }
                    return parseFloat(raw);
                };
                
                const d = extract(data.desktop);
                const t = extract(data.tablet) || d;
                const m = extract(data.mobile) || d;
                if (isNaN(d)) return;
                
                const unit = 'px'; // Responsive controls use px by default
                
                // Update CSS variables directly
                document.documentElement.style.setProperty('--theme-customizer-button-min-height', `${d}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-button-min-height-tablet', `${t}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-button-min-height-mobile', `${m}${unit}`);
            } catch(_) {}
        };
        setting.bind((newValue) => updateMinHeight(newValue));
        updateMinHeight(setting.get());
    });

    // Button Font Colors
    wp.customize('button_font_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-button-font-color', newValue);
        });
    });

    wp.customize('button_font_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-button-font-hover-color', newValue);
        });
    });

    // Button Background Colors
    wp.customize('button_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-button-bg-color', newValue);
        });
    });

    wp.customize('button_bg_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-button-bg-hover-color', newValue);
        });
    });

    // Button Border Style
    wp.customize('button_border_style', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-button-border-style', newValue);
        });
    });

    // Button Border Width
    wp.customize('button_border_width', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-button-border-width', `${newValue}px`);
        });
    });

    // Button Border Colors
    wp.customize('button_border_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-button-border-color', newValue);
        });
    });

    wp.customize('button_border_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-button-border-hover-color', newValue);
        });
    });

    // Button Padding (responsive)
    wp.customize('button_padding', (setting) => {
        const updatePadding = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                // Desktop padding
                if (data.desktop && typeof data.desktop === 'object') {
                    const desktop = data.desktop;
                    const unit = desktop.unit || 'px';
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-top', `${desktop.top}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-right', `${desktop.right}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-bottom', `${desktop.bottom}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-left', `${desktop.left}${unit}`);
                }
                
                // Tablet padding
                if (data.tablet && typeof data.tablet === 'object') {
                    const tablet = data.tablet;
                    const unit = tablet.unit || 'px';
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-top-tablet', `${tablet.top}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-right-tablet', `${tablet.right}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-bottom-tablet', `${tablet.bottom}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-left-tablet', `${tablet.left}${unit}`);
                }
                
                // Mobile padding
                if (data.mobile && typeof data.mobile === 'object') {
                    const mobile = data.mobile;
                    const unit = mobile.unit || 'px';
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-top-mobile', `${mobile.top}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-right-mobile', `${mobile.right}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-bottom-mobile', `${mobile.bottom}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-padding-left-mobile', `${mobile.left}${unit}`);
                }
            } catch(_) {}
        };
        setting.bind((newValue) => updatePadding(newValue));
        updatePadding(setting.get());
    });

    // Button Border Radius (responsive)
    wp.customize('button_border_radius', (setting) => {
        const updateBorderRadius = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                // Desktop border radius
                if (data.desktop && typeof data.desktop === 'object') {
                    const desktop = data.desktop;
                    const unit = desktop.unit || 'px';
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-top', `${desktop.top}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-right', `${desktop.right}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-bottom', `${desktop.bottom}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-left', `${desktop.left}${unit}`);
                }
                
                // Tablet border radius
                if (data.tablet && typeof data.tablet === 'object') {
                    const tablet = data.tablet;
                    const unit = tablet.unit || 'px';
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-top-tablet', `${tablet.top}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-right-tablet', `${tablet.right}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-bottom-tablet', `${tablet.bottom}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-left-tablet', `${tablet.left}${unit}`);
                }
                
                // Mobile border radius
                if (data.mobile && typeof data.mobile === 'object') {
                    const mobile = data.mobile;
                    const unit = mobile.unit || 'px';
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-top-mobile', `${mobile.top}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-right-mobile', `${mobile.right}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-bottom-mobile', `${mobile.bottom}${unit}`);
                    document.documentElement.style.setProperty('--theme-customizer-button-border-radius-left-mobile', `${mobile.left}${unit}`);
                }
            } catch(_) {}
        };
        setting.bind((newValue) => updateBorderRadius(newValue));
        updateBorderRadius(setting.get());
    });

    // Button Hover Effect
    wp.customize('button_hover_effect', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-button-hover-effect', newValue ? '1' : '0');
        });
    });

    // ===========================================
    // PAGINATION SETTINGS
    // ===========================================
    wp.customize('pagination_gap', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-gap', `${newValue}rem`);
        });
    });
    wp.customize('pagination_current_border_radius', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-current-border-radius', `${newValue}px`);
        });
    });
    wp.customize('pagination_next_previous_border_radius', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-next-previous-border-radius', `${newValue}px`);
        });
    });

    const updatePaginationSpacing = (varName, val, fallback) => {
        try {
            const data = typeof val === 'string' ? JSON.parse(val) : val;
            if (data && typeof data === 'object') {
                const unit = data.unit || fallback.unit;
                const top = data.top ?? fallback.top;
                const right = data.right ?? fallback.right;
                const bottom = data.bottom ?? fallback.bottom;
                const left = data.left ?? fallback.left;
                document.documentElement.style.setProperty(varName, `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`);
            }
        } catch (_) {}
    };

    wp.customize('pagination_padding', (setting) => {
        const fallback = { top: 2, right: 0, bottom: 2, left: 0, unit: 'rem' };
        setting.bind((newValue) => updatePaginationSpacing('--theme-customizer-pagination-padding', newValue, fallback));
    });
    wp.customize('pagination_margin', (setting) => {
        const fallback = { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' };
        setting.bind((newValue) => updatePaginationSpacing('--theme-customizer-pagination-margin', newValue, fallback));
    });

    wp.customize('pagination_page_n_numbers_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-page-numbers-color', newValue);
        });
    });
    wp.customize('pagination_page_numbers_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-page-numbers-hover-color', newValue);
        });
    });
    wp.customize('pagination_page_numbers_active_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-page-numbers-active-color', newValue);
        });
    });
    wp.customize('pagination_current_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-current-bg-color', newValue);
        });
    });
    wp.customize('pagination_current_text_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-current-text-color', newValue);
        });
    });
    wp.customize('pagination_next_previous_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-next-previous-bg-color', newValue);
        });
    });
    wp.customize('pagination_next_previous_hover_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-next-previous-hover-bg-color', newValue);
        });
    });
    wp.customize('pagination_next_previous_active_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pagination-next-previous-active-bg-color', newValue);
        });
    });

    // ===========================================
    // SCROLL TO TOP SETTINGS
    // ===========================================

    // Scroll to Top Icon
    wp.customize('scroll_to_top_icon', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && data.selected) {
                    const button = document.getElementById('scroll-to-top');
                    const svg = button ? button.querySelector('.scroll-to-top-icon') : null;
                    
                    if (svg) {
                        const icon_paths = {
                            'arrow_up': '<path d="M50,22.5l-0.8,0.7L38.6,33.9l1.5,1.5l8.8-8.8v20.9h2.1V26.6l8.8,8.8l1.5-1.5L50.8,23.2L50,22.5z"></path>',
                            'chevron_up': '<path d="M60.2,34.2C59.9,34.8,59.5,35,59,35h-4.6c0,0-0.8,10.9-1.1,11.4c-0.5,0.6-1.9,1.1-3.3,1.1c-1.2,0-2.9-0.4-3.4-1.1c-0.4-0.5-1-11.4-1-11.4H41c-0.5,0-0.9-0.2-1.2-0.8c-0.1-0.5-0.1-1,0.1-1.4c3.5-5.1,9-10,9.3-10.1c0.2-0.1,0.6-0.2,0.9-0.2s0.6,0.1,0.8,0.2c0.2,0.1,5.7,4.9,9.2,10.1C60.3,33.4,60.4,33.9,60.2,34.2z"></path>',
                            'caret_up': '<path d="M50,21c0,0-6.2,4.1-6.2,13.5c0,0.2,0,0.3,0,0.5c-1.1,0.9-3.1,2.7-3.1,4.2c0,1.9,1.9,5.7,1.9,5.7l3.4-4.3l0.9,2.2h6.2l0.9-2.2l3.4,4.3c0,0,1.9-3.8,1.9-5.7c0-1.5-2.1-3.4-3.1-4.2c0-0.2,0-0.3,0-0.5C56.2,25.1,50,21,50,21zM50,28.3c1.1,0,2.1,0.9,2.1,2.1s-0.9,2.1-2.1,2.1s-2.1-0.9-2.1-2.1S48.9,28.3,50,28.3zM47.3,43.8c-0.3,0.3-0.4,0.7-0.4,1.2c0,2,3.1,4,3.1,4s3.1-2,3.1-4c0-0.4-0.2-0.8-0.4-1.2h-0.9c0,0.1,0.1,0.2,0.1,0.2c0,1.4-1.9,2.1-1.9,2.1s-1.9-0.7-1.9-2.1c0-0.1,0-0.2,0.1-0.2H47.3z"></path>',
                            'angle_up': '<path d="M43.1 39.7l6.9-6.9 6.9 6.9c.5.6 1.1.6 1.6 0s.5-1.1 0-1.7l-7.8-7.8c-.2-.2-.5-.4-.8-.4s-.6.1-.8.4L41.4 38c-.5.5-.5 1.1 0 1.7.6.6 1.1.6 1.7 0z"></path>',
                            'double_up': '<path d="M41.9 41.7h16.2c.2 0 .3 0 .5-.1.1-.1.3-.2.3-.3.1-.2.1-.3.1-.5s-.1-.3-.2-.5l-8.1-11.7c-.2-.2-.4-.4-.7-.4s-.6.1-.7.4l-8.1 11.7c-.1.1-.2.3-.2.5s0 .3.1.5c.1.1.2.3.3.3.2.1.3.1.5.1zm8.1-11l6.4 9.2H43.6l6.4-9.2z"></path>',
                            'triangle_up': '<path d="M41.9 41.7h16.2c.2 0 .3 0 .5-.1.1-.1.3-.2.3-.3.1-.2.1-.3.1-.5s-.1-.3-.2-.5l-8.1-11.7c-.2-.2-.4-.4-.7-.4s-.6.1-.7.4l-8.1 11.7c-.1.1-.2.3-.2.5s0 .3.1.5c.1.1.2.3.3.3.2.1.3.1.5.1z"></path>'
                        };
                        
                        const selectedPath = icon_paths[data.selected] || icon_paths['arrow_up'];
                        svg.innerHTML = selectedPath;
                    }
                }
            } catch(_) {}
        });
    });

    // Scroll to Top Border Radius (responsive)
    wp.customize('scroll_to_top_border_radius', (setting) => {
        const updateBorderRadius = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                // Desktop border radius
                if (data.desktop && typeof data.desktop === 'object') {
                    const desktop = data.desktop;
                    const unit = desktop.unit || '%';
                    document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-border-radius', `${desktop.top}${unit}`);
                }
                
                // Tablet border radius
                if (data.tablet && typeof data.tablet === 'object') {
                    const tablet = data.tablet;
                    const unit = tablet.unit || '%';
                    document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-border-radius-tablet', `${tablet.top}${unit}`);
                }
                
                // Mobile border radius
                if (data.mobile && typeof data.mobile === 'object') {
                    const mobile = data.mobile;
                    const unit = mobile.unit || '%';
                    document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-border-radius-mobile', `${mobile.top}${unit}`);
                }
            } catch(_) {}
        };
        setting.bind((newValue) => updateBorderRadius(newValue));
        updateBorderRadius(setting.get());
    });

    // Scroll to Top Icon Size (responsive)
    wp.customize('scroll_to_top_icon_size', (setting) => {
        const updateIconSize = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                const extract = (raw) => {
                    if (typeof raw === 'object' && raw !== null) {
                        return parseFloat(raw.value ?? raw.val ?? raw.v ?? raw.values?.px ?? raw);
                    }
                    return parseFloat(raw);
                };
                
                const d = extract(data.desktop);
                const t = extract(data.tablet) || d;
                const m = extract(data.mobile) || d;
                if (isNaN(d)) return;
                
                const unit = 'px';
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-icon-size', `${d}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-icon-size-tablet', `${t}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-icon-size-mobile', `${m}${unit}`);
            } catch(_) {}
        };
        setting.bind((newValue) => updateIconSize(newValue));
        updateIconSize(setting.get());
    });

    // Scroll to Top Bottom Offset (responsive)
    wp.customize('scroll_to_top_bottom_offset', (setting) => {
        const updateBottomOffset = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                const extract = (raw) => {
                    if (typeof raw === 'object' && raw !== null) {
                        return parseFloat(raw.value ?? raw.val ?? raw.v ?? raw.values?.px ?? raw);
                    }
                    return parseFloat(raw);
                };
                
                const d = extract(data.desktop);
                const t = extract(data.tablet) || d;
                const m = extract(data.mobile) || d;
                if (isNaN(d)) return;
                
                const unit = 'px';
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-bottom-offset', `${d}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-bottom-offset-tablet', `${t}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-bottom-offset-mobile', `${m}${unit}`);
            } catch(_) {}
        };
        setting.bind((newValue) => updateBottomOffset(newValue));
        updateBottomOffset(setting.get());
    });

    // Scroll to Top Side Offset (responsive)
    wp.customize('scroll_to_top_side_offset', (setting) => {
        const updateSideOffset = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                const extract = (raw) => {
                    if (typeof raw === 'object' && raw !== null) {
                        return parseFloat(raw.value ?? raw.val ?? raw.v ?? raw.values?.px ?? raw);
                    }
                    return parseFloat(raw);
                };
                
                const d = extract(data.desktop);
                const t = extract(data.tablet) || d;
                const m = extract(data.mobile) || d;
                if (isNaN(d)) return;
                
                const unit = 'px';
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-side-offset', `${d}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-side-offset-tablet', `${t}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-side-offset-mobile', `${m}${unit}`);
            } catch(_) {}
        };
        setting.bind((newValue) => updateSideOffset(newValue));
        updateSideOffset(setting.get());
    });

    // Scroll to Top Alignment
    wp.customize('scroll_to_top_alignment', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-alignment', newValue ? 'left' : 'right');
        });
    });

    // Scroll to Top Visibility (Responsive)
    wp.customize('scroll_to_top_visibility', (setting) => {
        const updateVisibility = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                const desktopVisible = (data.desktop ?? 'visible') === 'visible' ? '1' : '0';
                const tabletVisible = (data.tablet ?? 'visible') === 'visible' ? '1' : '0';
                const mobileVisible = (data.mobile ?? 'visible') === 'visible' ? '1' : '0';
                
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-visibility-desktop', desktopVisible);
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-visibility-tablet', tabletVisible);
                document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-visibility-mobile', mobileVisible);
            } catch(_) {}
        };
        setting.bind((newValue) => updateVisibility(newValue));
        updateVisibility(setting.get());
    });

    // Scroll to Top Icon Colors
    wp.customize('scroll_to_top_icon_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-icon-color', newValue);
        });
    });

    wp.customize('scroll_to_top_icon_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-icon-hover-color', newValue);
        });
    });

    // Scroll to Top Background Colors
    wp.customize('scroll_to_top_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-bg-color', newValue);
        });
    });

    wp.customize('scroll_to_top_bg_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-scroll-to-top-bg-hover-color', newValue);
        });
    });

    // Scroll to Top Enable/Disable
    wp.customize('enable_scroll_to_top', (value) => {
        value.bind((newValue) => {
            const button = document.getElementById('scroll-to-top');
            if (button) {
                if (newValue) {
                    button.style.display = 'flex';
                } else {
                    button.style.display = 'none';
                }
            }
        });
    });

    // Breadcrumbs Font Typography
    wp.customize('breadcrumbs_font_typography', (value) => {
        value.bind((newValue) => {
            updateTypographyVariables('breadcrumbs', newValue);
        });
    });

    // Breadcrumbs Colors
    wp.customize('breadcrumbs_text_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-breadcrumbs-text-color', newValue);
        });
    });

    wp.customize('breadcrumbs_text_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-breadcrumbs-text-hover-color', newValue);
        });
    });

    wp.customize('breadcrumbs_separator_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-breadcrumbs-separator-color', newValue);
        });
    });

    // Breadcrumbs Separator Icon
    wp.customize('breadcrumb_separator_icon', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && data.selected) {
                    document.documentElement.style.setProperty('--theme-customizer-breadcrumb-separator-icon', `'${data.selected}'`);
                }
            } catch(_) {}
        });
    });

    // ===========================================
    // HEADER SETTINGS
    // ===========================================

    // Header Background Colors
    wp.customize('header_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-header-bg-color', newValue);
        });
    });

    wp.customize('header_sticky_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-header-sticky-bg-color', newValue);
        });
    });

    // Header Sticky Enabled
    wp.customize('header_sticky_enabled', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-header-sticky-enabled', newValue ? '1' : '0');
        });
    });

    // Header Effects
    wp.customize('header_effects', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-header-effects', newValue);
        });
    });

    // Header Animation Speed
    wp.customize('header_animation_speed', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-header-animation-speed', `${newValue}ms`);
        });
    });

    // Header Offset (responsive)
    wp.customize('header_offset', (setting) => {
        const updateOffset = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                const extract = (raw) => {
                    if (typeof raw === 'object' && raw !== null) {
                        return parseFloat(raw.value ?? raw.val ?? raw.v ?? raw.values?.px ?? raw);
                    }
                    return parseFloat(raw);
                };
                
                const d = extract(data.desktop);
                const t = extract(data.tablet) || d;
                const m = extract(data.mobile) || d;
                if (isNaN(d)) return;
                
                const unit = 'px';
                document.documentElement.style.setProperty('--theme-customizer-header-offset', `${d}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-header-offset-tablet', `${t}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-header-offset-mobile', `${m}${unit}`);
            } catch(_) {}
        };
        setting.bind((newValue) => updateOffset(newValue));
        updateOffset(setting.get());
    });

    // Header Visibility (Responsive)
    wp.customize('header_visibility', (setting) => {
        const updateVisibility = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                const desktopVisible = (data.desktop ?? 'visible') === 'visible' ? '1' : '0';
                const tabletVisible = (data.tablet ?? 'visible') === 'visible' ? '1' : '0';
                const mobileVisible = (data.mobile ?? 'visible') === 'visible' ? '1' : '0';
                
                document.documentElement.style.setProperty('--theme-customizer-header-visibility-desktop', desktopVisible);
                document.documentElement.style.setProperty('--theme-customizer-header-visibility-tablet', tabletVisible);
                document.documentElement.style.setProperty('--theme-customizer-header-visibility-mobile', mobileVisible);
            } catch(_) {}
        };
        setting.bind((newValue) => updateVisibility(newValue));
        updateVisibility(setting.get());
    });

    // Header border (style / responsive width / color) → header.site-header
    wp.customize('header_border_style', (value) => {
        value.bind((v) => {
            document.documentElement.style.setProperty('--theme-customizer-header-border-style', v);
        });
    });

    wp.customize('header_border_width', (setting) => {
        const updateHeaderBorderWidth = (newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (!data || typeof data !== 'object') {
                    return;
                }
                const applyDevice = (deviceKey, cssSuffix) => {
                    const node = data[deviceKey];
                    if (!node || typeof node !== 'object') {
                        return;
                    }
                    const u = node.unit || 'px';
                    const top = node.top ?? 0;
                    const right = node.right ?? 0;
                    const bottom = node.bottom ?? 0;
                    const left = node.left ?? 0;
                    const shorthand = `${top}${u} ${right}${u} ${bottom}${u} ${left}${u}`;
                    if (deviceKey === 'desktop') {
                        document.documentElement.style.setProperty('--theme-customizer-header-border-width-top', `${top}${u}`);
                        document.documentElement.style.setProperty('--theme-customizer-header-border-width-right', `${right}${u}`);
                        document.documentElement.style.setProperty('--theme-customizer-header-border-width-bottom', `${bottom}${u}`);
                        document.documentElement.style.setProperty('--theme-customizer-header-border-width-left', `${left}${u}`);
                    }
                    document.documentElement.style.setProperty(
                        `--theme-customizer-header-border-width${cssSuffix}`,
                        shorthand
                    );
                };
                applyDevice('desktop', '');
                applyDevice('tablet', '-tablet');
                applyDevice('mobile', '-mobile');
            } catch (e) {
                console.error('Error updating header border width:', e);
            }
        };
        setting.bind((newValue) => updateHeaderBorderWidth(newValue));
        updateHeaderBorderWidth(setting.get());
    });

    wp.customize('header_border_color', (value) => {
        value.bind((v) => {
            document.documentElement.style.setProperty('--theme-customizer-header-border-color', v);
        });
    });

    // ===========================================
    // FOOTER SETTINGS
    // ===========================================

    // Footer Background
    wp.customize('footer_bg_color', (value) => {
        value.bind((newValue) => {
            // Determine footer background type
            let footerBgType = 'solid'; // default
            if (newValue && (newValue.startsWith('http') || newValue.startsWith('url('))) {
                footerBgType = 'image';
            } else if (newValue && newValue.includes('gradient')) {
                footerBgType = 'gradient';
            }
            
            // Update body class
            const body = document.body;
            // Remove existing footer background classes
            body.classList.remove('footer-bg-solid', 'footer-bg-gradient', 'footer-bg-image');
            // Add new class
            body.classList.add('footer-bg-' + footerBgType);
            
            // Update CSS variables based on background type
            if (footerBgType === 'image') {
                // It's an image URL
                document.documentElement.style.setProperty('--theme-customizer-footer-bg-image', newValue);
                document.documentElement.style.setProperty('--theme-customizer-footer-bg-color', 'transparent');
                document.documentElement.style.removeProperty('--theme-customizer-footer-bg-gradient');
            } else if (footerBgType === 'gradient') {
                // It's a gradient
                document.documentElement.style.setProperty('--theme-customizer-footer-bg-gradient', newValue);
                document.documentElement.style.setProperty('--theme-customizer-footer-bg-color', 'transparent');
                document.documentElement.style.removeProperty('--theme-customizer-footer-bg-image');
            } else {
                // It's a solid color
                document.documentElement.style.setProperty('--theme-customizer-footer-bg-color', newValue);
                document.documentElement.style.removeProperty('--theme-customizer-footer-bg-image');
                document.documentElement.style.removeProperty('--theme-customizer-footer-bg-gradient');
            }
        });
    });

    wp.customize('footer_bg_repeat', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-footer-bg-repeat', newValue);
        });
    });

    wp.customize('footer_bg_size', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-footer-bg-size', newValue);
        });
    });

    wp.customize('footer_bg_attachment', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-footer-bg-attachment', newValue);
        });
    });

    wp.customize('footer_bg_overlay_enabled', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-footer-bg-overlay-enabled', newValue ? '1' : '0');
        });
    });

    wp.customize('footer_bg_overlay_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-footer-bg-overlay-color', newValue);
        });
    });

    wp.customize('footer_bg_base_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-footer-bg-base-color', newValue);
        });
    });

    // Footer border (style / responsive width / color) → footer.site-footer / #sa-colophon
    wp.customize('footer_border_style', (value) => {
        value.bind((v) => {
            document.documentElement.style.setProperty('--theme-customizer-footer-border-style', v);
        });
    });

    wp.customize('footer_border_width', (setting) => {
        const updateFooterBorderWidth = (newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (!data || typeof data !== 'object') {
                    return;
                }
                const applyDevice = (deviceKey, cssSuffix) => {
                    const node = data[deviceKey];
                    if (!node || typeof node !== 'object') {
                        return;
                    }
                    const u = node.unit || 'px';
                    const top = node.top ?? 0;
                    const right = node.right ?? 0;
                    const bottom = node.bottom ?? 0;
                    const left = node.left ?? 0;
                    const shorthand = `${top}${u} ${right}${u} ${bottom}${u} ${left}${u}`;
                    if (deviceKey === 'desktop') {
                        document.documentElement.style.setProperty('--theme-customizer-footer-border-width-top', `${top}${u}`);
                        document.documentElement.style.setProperty('--theme-customizer-footer-border-width-right', `${right}${u}`);
                        document.documentElement.style.setProperty('--theme-customizer-footer-border-width-bottom', `${bottom}${u}`);
                        document.documentElement.style.setProperty('--theme-customizer-footer-border-width-left', `${left}${u}`);
                    }
                    document.documentElement.style.setProperty(
                        `--theme-customizer-footer-border-width${cssSuffix}`,
                        shorthand
                    );
                };
                applyDevice('desktop', '');
                applyDevice('tablet', '-tablet');
                applyDevice('mobile', '-mobile');
            } catch (e) {
                console.error('Error updating footer border width:', e);
            }
        };
        setting.bind((newValue) => updateFooterBorderWidth(newValue));
        updateFooterBorderWidth(setting.get());
    });

    wp.customize('footer_border_color', (value) => {
        value.bind((v) => {
            document.documentElement.style.setProperty('--theme-customizer-footer-border-color', v);
        });
    });

    // ===========================================
    // SINGLE POST SETTINGS
    // ===========================================

    // Single Post Layout
    wp.customize('single_post_layout', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const layout = data && data.selected ? data.selected : 'narrow';
                const allowedLayouts = ['narrow', 'wide', 'left-sidebar', 'right-sidebar'];
                const resolvedLayout = allowedLayouts.includes(layout) ? layout : 'narrow';
                document.documentElement.style.setProperty('--theme-customizer-single-post-layout', resolvedLayout);
                
                // Update body class and wrapper data attribute
                const wrapper = document.querySelector('.single-post-wrapper');
                if (wrapper) {
                    wrapper.classList.remove('layout-narrow', 'layout-wide', 'layout-left-sidebar', 'layout-right-sidebar');
                    wrapper.classList.add(`layout-${resolvedLayout}`);
                    wrapper.setAttribute('data-layout', resolvedLayout);
                }
                
                // Update body classes
                document.body.classList.remove('single-post-layout-narrow', 'single-post-layout-wide', 'single-post-layout-left-sidebar', 'single-post-layout-right-sidebar');
                document.body.classList.add(`single-post-layout-${resolvedLayout}`);
                
                // Force refresh of the page to properly rebuild sidebar position
                // This is necessary because sidebar positioning requires server-side logic
                if (window.wp && window.wp.customize && window.wp.customize.preview) {
                    try {
                        window.wp.customize.preview.send('refresh');
                    } catch (e) {
                        // Silently fail if messenger is not ready - origin mismatch is handled by customizer.php fix
                    }
                }
            } catch (e) {
                console.error('Error updating single post layout:', e);
            }
        });
    });

    // Single Post Show Title
    wp.customize('single_post_show_title', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-single-post-show-title', newValue ? '1' : '0');
        });
    });

    // Single Post Title Color
    wp.customize('single_post_title_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-single-post-title-color', newValue);
        });
    });

    // Single Post Content Spacing (responsive)
    wp.customize('single_post_content_spacing', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    const setSpacingVars = (device, suffix, fallback) => {
                        const d = data[device];
                        if (d && typeof d === 'object') {
                            const unit = d.unit || 'px';
                            const top = d.top ?? fallback;
                            const right = d.right ?? fallback;
                            const bottom = d.bottom ?? fallback;
                            const left = d.left ?? fallback;

                            // Scalar var kept for existing gap/legacy rules.
                            document.documentElement.style.setProperty(`--theme-customizer-single-post-content-spacing${suffix}`, `${top}${unit}`);
                            // Full spacing var for entry-content padding.
                            document.documentElement.style.setProperty(
                                `--theme-customizer-single-post-content-padding${suffix}`,
                                `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`
                            );
                        } else {
                            document.documentElement.style.setProperty(`--theme-customizer-single-post-content-spacing${suffix}`, `${fallback}px`);
                            document.documentElement.style.setProperty(
                                `--theme-customizer-single-post-content-padding${suffix}`,
                                `${fallback}px ${fallback}px ${fallback}px ${fallback}px`
                            );
                        }
                    };

                    setSpacingVars('desktop', '', 40);
                    setSpacingVars('tablet', '-tablet', 30);
                    setSpacingVars('mobile', '-mobile', 20);
                }
            } catch (e) {
                console.error('Error updating single post content spacing:', e);
            }
        });
    });

    // ===========================================
    // CATEGORIES SETTINGS
    // ===========================================

    const extractCategoriesLayout = (raw) => {
        try {
            const data = typeof raw === 'string' ? JSON.parse(raw) : raw;
            return data && data.selected ? data.selected : 'normal';
        } catch (e) {
            return 'normal';
        }
    };

    let lastCategoriesLayoutForRefresh = extractCategoriesLayout(
        wp.customize('categories_layout').get()
    );

    // Categories Layout
    wp.customize('categories_layout', (value) => {
        value.bind((newValue) => {
            try {
                const layout = extractCategoriesLayout(newValue);
                document.documentElement.style.setProperty('--theme-customizer-categories-layout', layout);

                // Update wrapper class
                const wrapper = document.querySelector('.category-posts-wrapper');
                if (wrapper) {
                    wrapper.classList.remove('layout-normal', 'layout-classic', 'layout-grid', 'layout-advanced-grid', 'layout-gutenberg');
                    wrapper.classList.add(`layout-${layout}`);
                    wrapper.setAttribute('data-layout', layout);
                }

                if (layout === 'gutenberg' || lastCategoriesLayoutForRefresh === 'gutenberg') {
                    wp.customize.previewer.refresh();
                }
                lastCategoriesLayoutForRefresh = layout;
            } catch (e) {
                console.error('Error updating categories layout:', e);
            }
        });
    });

    // ===========================================
    // BLOG (posts index) — mirrors Categories layout behaviour
    // ===========================================
    let lastBlogLayoutForRefresh = 'normal';
    try {
        lastBlogLayoutForRefresh = extractCategoriesLayout(wp.customize('blog_layout').get());
    } catch (e) {
        /* noop */
    }

    wp.customize('blog_layout', (value) => {
        value.bind((newValue) => {
            try {
                const layout = extractCategoriesLayout(newValue);
                document.documentElement.style.setProperty('--theme-customizer-blog-layout', layout);

                const wrapper = document.querySelector('.blog-posts-wrapper');
                if (wrapper) {
                    wrapper.classList.remove('layout-normal', 'layout-classic', 'layout-grid', 'layout-advanced-grid', 'layout-gutenberg');
                    wrapper.classList.add(`layout-${layout}`);
                    wrapper.setAttribute('data-layout', layout);
                }

                if (layout === 'gutenberg' || lastBlogLayoutForRefresh === 'gutenberg') {
                    if (window.wp && window.wp.customize && window.wp.customize.preview) {
                        try {
                            window.wp.customize.preview.send('refresh');
                        } catch (e) { /* noop */ }
                    }
                }
                lastBlogLayoutForRefresh = layout;
            } catch (e) {
                console.error('Error updating blog layout:', e);
            }
        });
    });

    // ===========================================
    // AUTHOR PAGE SETTINGS (mirror Categories)
    // ===========================================

    // Author Layout
    wp.customize('author_layout', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const layout = data && data.selected ? data.selected : 'normal';
                document.documentElement.style.setProperty('--theme-customizer-author-layout', layout);

                const wrapper = document.querySelector('.author-posts-wrapper');
                if (wrapper) {
                    wrapper.classList.remove('layout-normal', 'layout-classic', 'layout-grid', 'layout-advanced-grid');
                    wrapper.classList.add(`layout-${layout}`);
                    wrapper.setAttribute('data-layout', layout);
                }
            } catch (e) { /* noop */ }
        });
    });

    // Author toggles
    wp.customize('author_show_title', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-show-title', newValue ? '1' : '0');
            document.body.setAttribute('data-author-show-title', newValue ? '1' : '0');
        });
    });
    wp.customize('author_show_image', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-show-image', newValue ? '1' : '0');
            document.body.setAttribute('data-author-show-image', newValue ? '1' : '0');
        });
    });
    wp.customize('author_show_post_title', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-show-post-title', newValue ? '1' : '0');
            document.body.setAttribute('data-author-show-post-title', newValue ? '1' : '0');
        });
    });
    wp.customize('author_show_excerpt', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-show-excerpt', newValue ? '1' : '0');
            document.body.setAttribute('data-author-show-excerpt', newValue ? '1' : '0');
        });
    });
    wp.customize('author_show_date', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-show-date', newValue ? '1' : '0');
            document.body.setAttribute('data-author-show-date', newValue ? '1' : '0');
        });
    });
    wp.customize('author_show_read_more', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-show-read-more', newValue ? '1' : '0');
            document.body.setAttribute('data-author-show-read-more', newValue ? '1' : '0');
        });
    });
    wp.customize('author_show_reading_time', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-show-reading-time', newValue ? '1' : '0');
            document.body.setAttribute('data-author-show-reading-time', newValue ? '1' : '0');
        });
    });

    // Author Page Title Color
    wp.customize('author_page_title_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-page-title-color', newValue);
        });
    });

    // Author Card Background
    wp.customize('author_card_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-card-bg-color', newValue);
        });
    });

    // Author Card Border Radius (spacing control)
    wp.customize('author_card_border_radius', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    if (data.desktop && typeof data.desktop === 'object') {
                        const d = data.desktop, u = d.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-author-card-border-radius', `${(d.top||8)}${u} ${(d.right||8)}${u} ${(d.bottom||8)}${u} ${(d.left||8)}${u}`);
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        const t = data.tablet, u = t.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-author-card-border-radius-tablet', `${(t.top||8)}${u} ${(t.right||8)}${u} ${(t.bottom||8)}${u} ${(t.left||8)}${u}`);
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        const m = data.mobile, u = m.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-author-card-border-radius-mobile', `${(m.top||8)}${u} ${(m.right||8)}${u} ${(m.bottom||8)}${u} ${(m.left||8)}${u}`);
                    }
                }
            } catch (_) {}
        });
    });

    // Author Image Border Radius (spacing control)
    wp.customize('author_image_border_radius', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    if (data.desktop && typeof data.desktop === 'object') {
                        const d = data.desktop, u = d.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-author-image-border-radius', `${(d.top||4)}${u} ${(d.right||4)}${u} ${(d.bottom||4)}${u} ${(d.left||4)}${u}`);
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        const t = data.tablet, u = t.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-author-image-border-radius-tablet', `${(t.top||4)}${u} ${(t.right||4)}${u} ${(t.bottom||4)}${u} ${(t.left||4)}${u}`);
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        const m = data.mobile, u = m.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-author-image-border-radius-mobile', `${(m.top||4)}${u} ${(m.right||4)}${u} ${(m.bottom||4)}${u} ${(m.left||4)}${u}`);
                    }
                }
            } catch (_) {}
        });
    });

    // Author Border Style/Width/Color
    wp.customize('author_border_style', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-border-style', newValue);
        });
    });
    wp.customize('author_border_width', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    if (data.desktop && typeof data.desktop === 'object') {
                        const d = data.desktop, u = d.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-author-border-width', `${(d.top||1)}${u} ${(d.right||1)}${u} ${(d.bottom||1)}${u} ${(d.left||1)}${u}`);
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        const t = data.tablet, u = t.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-author-border-width-tablet', `${(t.top||1)}${u} ${(t.right||1)}${u} ${(t.bottom||1)}${u} ${(t.left||1)}${u}`);
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        const m = data.mobile, u = m.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-author-border-width-mobile', `${(m.top||1)}${u} ${(m.right||1)}${u} ${(m.bottom||1)}${u} ${(m.left||1)}${u}`);
                    }
                }
            } catch (_) {}
        });
    });
    wp.customize('author_border_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-border-color', newValue);
        });
    });
    wp.customize('author_reading_time_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-reading-time-color', newValue);
            document.documentElement.style.setProperty('--theme-customizer-categories-reading-time-color', newValue);
        });
    });

    // Author Card Spacing (gap)
    wp.customize('author_card_spacing', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const buildSpacingValues = (device, fallback) => {
                    const unit = device.unit || 'px';
                    const top = device.top ?? fallback;
                    const right = device.right ?? fallback;
                    const bottom = device.bottom ?? fallback;
                    const left = device.left ?? fallback;

                    return {
                        spacing: `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`,
                        top: `${top}${unit}`,
                        right: `${right}${unit}`,
                        bottom: `${bottom}${unit}`,
                        left: `${left}${unit}`,
                    };
                };
                const applySpacing = (suffix, spacing) => {
                    document.documentElement.style.setProperty(`--theme-customizer-author-card-spacing${suffix}`, spacing.spacing);
                    document.documentElement.style.setProperty(`--theme-customizer-author-card-spacing-top${suffix}`, spacing.top);
                    document.documentElement.style.setProperty(`--theme-customizer-author-card-spacing-right${suffix}`, spacing.right);
                    document.documentElement.style.setProperty(`--theme-customizer-author-card-spacing-bottom${suffix}`, spacing.bottom);
                    document.documentElement.style.setProperty(`--theme-customizer-author-card-spacing-left${suffix}`, spacing.left);
                    document.documentElement.style.setProperty(`--theme-customizer-categories-post-card-spacing${suffix}`, spacing.spacing);
                    document.documentElement.style.setProperty(`--theme-customizer-categories-post-card-spacing-top${suffix}`, spacing.top);
                    document.documentElement.style.setProperty(`--theme-customizer-categories-post-card-spacing-right${suffix}`, spacing.right);
                    document.documentElement.style.setProperty(`--theme-customizer-categories-post-card-spacing-bottom${suffix}`, spacing.bottom);
                    document.documentElement.style.setProperty(`--theme-customizer-categories-post-card-spacing-left${suffix}`, spacing.left);
                };
                if (data && typeof data === 'object') {
                    if (data.desktop && typeof data.desktop === 'object') {
                        applySpacing('', buildSpacingValues(data.desktop, 20));
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        applySpacing('-tablet', buildSpacingValues(data.tablet, 15));
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        applySpacing('-mobile', buildSpacingValues(data.mobile, 10));
                    }
                }
            } catch (_) {}
        });
    });

    // Author Read More Colors/Border/Radius
    wp.customize('author_read_more_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-read-more-bg-color', newValue);
        });
    });
    wp.customize('author_read_more_bg_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-read-more-bg-hover-color', newValue);
        });
    });
    wp.customize('author_read_more_text_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-read-more-text-color', newValue);
        });
    });
    wp.customize('author_read_more_text_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-read-more-text-hover-color', newValue);
        });
    });
    wp.customize('author_read_more_border_style', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-read-more-border-style', newValue);
        });
    });
    wp.customize('author_read_more_border_width', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-read-more-border-width', `${newValue}px`);
        });
    });
    wp.customize('author_read_more_border_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-read-more-border-color', newValue);
        });
    });
    wp.customize('author_read_more_border_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-author-read-more-border-hover-color', newValue);
        });
    });
    wp.customize('author_read_more_border_radius', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    if (data.desktop && typeof data.desktop === 'object') {
                        const d = data.desktop, u = d.unit || 'px';
                        const tl = (d.top||4)+u, tr=(d.right||4)+u, br=(d.bottom||4)+u, bl=(d.left||4)+u;
                        document.documentElement.style.setProperty('--theme-customizer-author-read-more-border-radius', `${tl} ${tr} ${br} ${bl}`);
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        const t = data.tablet, u = t.unit || 'px';
                        const tl = (t.top||4)+u, tr=(t.right||4)+u, br=(t.bottom||4)+u, bl=(t.left||4)+u;
                        document.documentElement.style.setProperty('--theme-customizer-author-read-more-border-radius-tablet', `${tl} ${tr} ${br} ${bl}`);
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        const m = data.mobile, u = m.unit || 'px';
                        const tl = (m.top||4)+u, tr=(m.right||4)+u, br=(m.bottom||4)+u, bl=(m.left||4)+u;
                        document.documentElement.style.setProperty('--theme-customizer-author-read-more-border-radius-mobile', `${tl} ${tr} ${br} ${bl}`);
                    }
                }
            } catch (_) {}
        });
    });

    // Categories Show Title
    wp.customize('categories_show_title', (value) => {
        value.bind((newValue) => {
            if (window.wp && window.wp.customize && window.wp.customize.preview) {
                try {
                    window.wp.customize.preview.send('refresh');
                } catch (e) {
                    // noop
                }
            }
        });
    });

    // Categories Post Element Visibility Controls
    wp.customize('categories_show_image', (value) => {
        value.bind((newValue) => {
            if (window.wp && window.wp.customize && window.wp.customize.preview) {
                try {
                    window.wp.customize.preview.send('refresh');
                } catch (e) {
                    // noop
                }
            }
        });
    });

    wp.customize('categories_show_post_title', (value) => {
        value.bind((newValue) => {
            if (window.wp && window.wp.customize && window.wp.customize.preview) {
                try {
                    window.wp.customize.preview.send('refresh');
                } catch (e) {
                    // noop
                }
            }
        });
    });

    wp.customize('categories_show_excerpt', (value) => {
        value.bind((newValue) => {
            if (window.wp && window.wp.customize && window.wp.customize.preview) {
                try {
                    window.wp.customize.preview.send('refresh');
                } catch (e) {
                    // noop
                }
            }
        });
    });

    wp.customize('categories_show_date', (value) => {
        value.bind((newValue) => {
            if (window.wp && window.wp.customize && window.wp.customize.preview) {
                try {
                    window.wp.customize.preview.send('refresh');
                } catch (e) {
                    // noop
                }
            }
        });
    });

    wp.customize('categories_show_read_more', (value) => {
        value.bind((newValue) => {
            if (window.wp && window.wp.customize && window.wp.customize.preview) {
                try {
                    window.wp.customize.preview.send('refresh');
                } catch (e) {
                    // noop
                }
            }
        });
    });
    wp.customize('categories_show_reading_time', (value) => {
        value.bind((newValue) => {
            if (window.wp && window.wp.customize && window.wp.customize.preview) {
                try {
                    window.wp.customize.preview.send('refresh');
                } catch (e) {
                    // noop
                }
            }
        });
    });

    // Categories Read More Button Text
    wp.customize('categories_read_more_text', (value) => {
        value.bind((newValue) => {
            // Update all Read More button texts in real-time
            const readMoreButtons = document.querySelectorAll('.category-posts-wrapper .post-card .read-more');
            readMoreButtons.forEach((button) => {
                button.textContent = newValue || 'Read More';
            });
        });
    });

    // Categories Page Title Color (for the main category/archive title)
    wp.customize('categories_page_title_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-page-title-color', newValue);
        });
    });

    // Categories Card Background Color
    wp.customize('categories_card_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-card-bg-color', newValue);
        });
    });

    // Categories Card Border Radius (spacing control)
    wp.customize('categories_card_border_radius', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    // Desktop border radius (CSS format: top-left top-right bottom-right bottom-left)
                    if (data.desktop && typeof data.desktop === 'object') {
                        const desktop = data.desktop;
                        const d_unit = desktop.unit || 'px';
                        const d_top_left = desktop.top || 8;     // top = top-left corner
                        const d_top_right = desktop.right || 8;  // right = top-right corner
                        const d_bottom_right = desktop.bottom || 8; // bottom = bottom-right corner
                        const d_bottom_left = desktop.left || 8;   // left = bottom-left corner
                        document.documentElement.style.setProperty('--theme-customizer-categories-card-border-radius', `${d_top_left}${d_unit} ${d_top_right}${d_unit} ${d_bottom_right}${d_unit} ${d_bottom_left}${d_unit}`);
                    }
                    
                    // Tablet border radius
                    if (data.tablet && typeof data.tablet === 'object') {
                        const tablet = data.tablet;
                        const t_unit = tablet.unit || 'px';
                        const t_top_left = tablet.top || 8;
                        const t_top_right = tablet.right || 8;
                        const t_bottom_right = tablet.bottom || 8;
                        const t_bottom_left = tablet.left || 8;
                        document.documentElement.style.setProperty('--theme-customizer-categories-card-border-radius-tablet', `${t_top_left}${t_unit} ${t_top_right}${t_unit} ${t_bottom_right}${t_unit} ${t_bottom_left}${t_unit}`);
                    }
                    
                    // Mobile border radius
                    if (data.mobile && typeof data.mobile === 'object') {
                        const mobile = data.mobile;
                        const m_unit = mobile.unit || 'px';
                        const m_top_left = mobile.top || 8;
                        const m_top_right = mobile.right || 8;
                        const m_bottom_right = mobile.bottom || 8;
                        const m_bottom_left = mobile.left || 8;
                        document.documentElement.style.setProperty('--theme-customizer-categories-card-border-radius-mobile', `${m_top_left}${m_unit} ${m_top_right}${m_unit} ${m_bottom_right}${m_unit} ${m_bottom_left}${m_unit}`);
                    }
                }
            } catch (e) {
                console.error('Error updating categories card border radius:', e);
            }
        });
    });

    // Categories Image Border Radius (spacing control)
    wp.customize('categories_image_border_radius', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    // Desktop image border radius (CSS format: top-left top-right bottom-right bottom-left)
                    if (data.desktop && typeof data.desktop === 'object') {
                        const desktop = data.desktop;
                        const d_unit = desktop.unit || 'px';
                        const d_top_left = desktop.top || 4;     // top = top-left corner
                        const d_top_right = desktop.right || 4;  // right = top-right corner
                        const d_bottom_right = desktop.bottom || 4; // bottom = bottom-right corner
                        const d_bottom_left = desktop.left || 4;   // left = bottom-left corner
                        document.documentElement.style.setProperty('--theme-customizer-categories-image-border-radius', `${d_top_left}${d_unit} ${d_top_right}${d_unit} ${d_bottom_right}${d_unit} ${d_bottom_left}${d_unit}`);
                    }
                    
                    // Tablet image border radius
                    if (data.tablet && typeof data.tablet === 'object') {
                        const tablet = data.tablet;
                        const t_unit = tablet.unit || 'px';
                        const t_top_left = tablet.top || 4;
                        const t_top_right = tablet.right || 4;
                        const t_bottom_right = tablet.bottom || 4;
                        const t_bottom_left = tablet.left || 4;
                        document.documentElement.style.setProperty('--theme-customizer-categories-image-border-radius-tablet', `${t_top_left}${t_unit} ${t_top_right}${t_unit} ${t_bottom_right}${t_unit} ${t_bottom_left}${t_unit}`);
                    }
                    
                    // Mobile image border radius
                    if (data.mobile && typeof data.mobile === 'object') {
                        const mobile = data.mobile;
                        const m_unit = mobile.unit || 'px';
                        const m_top_left = mobile.top || 4;
                        const m_top_right = mobile.right || 4;
                        const m_bottom_right = mobile.bottom || 4;
                        const m_bottom_left = mobile.left || 4;
                        document.documentElement.style.setProperty('--theme-customizer-categories-image-border-radius-mobile', `${m_top_left}${m_unit} ${m_top_right}${m_unit} ${m_bottom_right}${m_unit} ${m_bottom_left}${m_unit}`);
                    }
                }
            } catch (e) {
                console.error('Error updating categories image border radius:', e);
            }
        });
    });

    // Categories Border Style
    wp.customize('categories_border_style', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-border-style', newValue);
        });
    });

    // Categories Border Width (spacing control)
    wp.customize('categories_border_width', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    // Desktop border width
                    if (data.desktop && typeof data.desktop === 'object') {
                        const desktop = data.desktop;
                        const d_unit = desktop.unit || 'px';
                        const d_top = desktop.top || 1;
                        const d_right = desktop.right || 1;
                        const d_bottom = desktop.bottom || 1;
                        const d_left = desktop.left || 1;
                        document.documentElement.style.setProperty('--theme-customizer-categories-border-width', `${d_top}${d_unit} ${d_right}${d_unit} ${d_bottom}${d_unit} ${d_left}${d_unit}`);
                    }
                    
                    // Tablet border width
                    if (data.tablet && typeof data.tablet === 'object') {
                        const tablet = data.tablet;
                        const t_unit = tablet.unit || 'px';
                        const t_top = tablet.top || 1;
                        const t_right = tablet.right || 1;
                        const t_bottom = tablet.bottom || 1;
                        const t_left = tablet.left || 1;
                        document.documentElement.style.setProperty('--theme-customizer-categories-border-width-tablet', `${t_top}${t_unit} ${t_right}${t_unit} ${t_bottom}${t_unit} ${t_left}${t_unit}`);
                    }
                    
                    // Mobile border width
                    if (data.mobile && typeof data.mobile === 'object') {
                        const mobile = data.mobile;
                        const m_unit = mobile.unit || 'px';
                        const m_top = mobile.top || 1;
                        const m_right = mobile.right || 1;
                        const m_bottom = mobile.bottom || 1;
                        const m_left = mobile.left || 1;
                        document.documentElement.style.setProperty('--theme-customizer-categories-border-width-mobile', `${m_top}${m_unit} ${m_right}${m_unit} ${m_bottom}${m_unit} ${m_left}${m_unit}`);
                    }
                }
            } catch (e) {
                console.error('Error updating categories border width:', e);
            }
        });
    });

    // Categories Border Color
    wp.customize('categories_border_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-border-color', newValue);
        });
    });

    // Categories Card Spacing (responsive spacing control)
    wp.customize('categories_card_spacing', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const buildSpacingValues = (device, fallback) => {
                    const unit = device.unit || 'px';
                    const top = device.top ?? fallback;
                    const right = device.right ?? fallback;
                    const bottom = device.bottom ?? fallback;
                    const left = device.left ?? fallback;

                    return {
                        spacing: `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`,
                        top: `${top}${unit}`,
                        right: `${right}${unit}`,
                        bottom: `${bottom}${unit}`,
                        left: `${left}${unit}`,
                    };
                };

                if (data && typeof data === 'object') {
                    // Desktop spacing
                    if (data.desktop && typeof data.desktop === 'object') {
                        const desktop = buildSpacingValues(data.desktop, 20);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing', desktop.spacing);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-top', desktop.top);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-right', desktop.right);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-bottom', desktop.bottom);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-left', desktop.left);
                    }
                    
                    // Tablet spacing
                    if (data.tablet && typeof data.tablet === 'object') {
                        const tablet = buildSpacingValues(data.tablet, 15);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-tablet', tablet.spacing);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-top-tablet', tablet.top);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-right-tablet', tablet.right);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-bottom-tablet', tablet.bottom);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-left-tablet', tablet.left);
                    }
                    
                    // Mobile spacing
                    if (data.mobile && typeof data.mobile === 'object') {
                        const mobile = buildSpacingValues(data.mobile, 10);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-mobile', mobile.spacing);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-top-mobile', mobile.top);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-right-mobile', mobile.right);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-bottom-mobile', mobile.bottom);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-left-mobile', mobile.left);
                    }
                }
            } catch (e) {
                console.error('Error updating categories card spacing:', e);
            }
        });
    });

    // Archive Page Padding.
    // Also exposes --theme-customizer-categories-card-spacing as an alias for this setting.
    wp.customize('archive_page_padding', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const buildSpacing = (spacing, fallbackTop, fallbackRight = 0, fallbackBottom = fallbackTop, fallbackLeft = fallbackRight) => {
                    const unit = spacing.unit || 'rem';
                    const top = spacing.top ?? fallbackTop;
                    const right = spacing.right ?? fallbackRight;
                    const bottom = spacing.bottom ?? fallbackBottom;
                    const left = spacing.left ?? fallbackLeft;
                    return `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`;
                };
                const applySpacing = (suffix, spacing) => {
                    document.documentElement.style.setProperty(`--theme-customizer-archive-page-padding${suffix}`, spacing);
                    document.documentElement.style.setProperty(`--theme-customizer-categories-card-spacing${suffix}`, spacing);
                };

                if (!data || typeof data !== 'object') {
                    return;
                }

                if (data.desktop || data.tablet || data.mobile) {
                    if (data.desktop && typeof data.desktop === 'object') {
                        applySpacing('', buildSpacing(data.desktop, 6));
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        applySpacing('-tablet', buildSpacing(data.tablet, 4));
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        applySpacing('-mobile', buildSpacing(data.mobile, 2));
                    }
                    return;
                }

                const spacing = buildSpacing(data, 6);
                applySpacing('', spacing);
                applySpacing('-tablet', spacing);
                applySpacing('-mobile', spacing);
            } catch (e) {
                console.error('Error updating archive page padding:', e);
            }
        });
    });

    const bindArchivePagePadding = (settingId) => {
        wp.customize(settingId, (value) => {
            value.bind((newValue) => {
                try {
                    const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                    if (!data || typeof data !== 'object') {
                        return;
                    }

                    const buildSpacing = (spacing, fallbackTop, fallbackRight = 0, fallbackBottom = fallbackTop, fallbackLeft = fallbackRight) => {
                        const unit = spacing.unit || 'rem';
                        const top = spacing.top ?? fallbackTop;
                        const right = spacing.right ?? fallbackRight;
                        const bottom = spacing.bottom ?? fallbackBottom;
                        const left = spacing.left ?? fallbackLeft;
                        return `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`;
                    };
                    const applySpacing = (suffix, spacing) => {
                        document.documentElement.style.setProperty(`--theme-customizer-archive-page-padding${suffix}`, spacing);
                        document.documentElement.style.setProperty(`--theme-customizer-categories-card-spacing${suffix}`, spacing);
                    };

                    if (data.desktop || data.tablet || data.mobile) {
                        if (data.desktop && typeof data.desktop === 'object') {
                            applySpacing('', buildSpacing(data.desktop, 6));
                        }
                        if (data.tablet && typeof data.tablet === 'object') {
                            applySpacing('-tablet', buildSpacing(data.tablet, 4));
                        }
                        if (data.mobile && typeof data.mobile === 'object') {
                            applySpacing('-mobile', buildSpacing(data.mobile, 2));
                        }
                        return;
                    }

                    const spacing = buildSpacing(data, 6);
                    applySpacing('', spacing);
                    applySpacing('-tablet', spacing);
                    applySpacing('-mobile', spacing);
                } catch (e) {
                    console.error(`Error updating ${settingId}:`, e);
                }
            });
        });
    };

    bindArchivePagePadding('author_archive_page_padding');
    bindArchivePagePadding('search_archive_page_padding');

    const bindBlogArchivePagePadding = () => {
        wp.customize('blog_archive_page_padding', (value) => {
            value.bind((newValue) => {
                try {
                    const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                    const buildSpacing = (spacing, fallbackTop, fallbackRight = 0, fallbackBottom = fallbackTop, fallbackLeft = fallbackRight) => {
                        const unit = spacing.unit || 'rem';
                        const top = spacing.top ?? fallbackTop;
                        const right = spacing.right ?? fallbackRight;
                        const bottom = spacing.bottom ?? fallbackBottom;
                        const left = spacing.left ?? fallbackLeft;
                        return `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`;
                    };
                    const applySpacing = (suffix, spacing) => {
                        document.documentElement.style.setProperty(`--theme-customizer-archive-page-padding${suffix}`, spacing);
                        document.documentElement.style.setProperty(`--theme-customizer-blog-card-spacing${suffix}`, spacing);
                    };

                    if (!data || typeof data !== 'object') {
                        return;
                    }

                    if (data.desktop || data.tablet || data.mobile) {
                        if (data.desktop && typeof data.desktop === 'object') {
                            applySpacing('', buildSpacing(data.desktop, 6));
                        }
                        if (data.tablet && typeof data.tablet === 'object') {
                            applySpacing('-tablet', buildSpacing(data.tablet, 4));
                        }
                        if (data.mobile && typeof data.mobile === 'object') {
                            applySpacing('-mobile', buildSpacing(data.mobile, 2));
                        }
                        return;
                    }

                    const spacing = buildSpacing(data, 6);
                    applySpacing('', spacing);
                    applySpacing('-tablet', spacing);
                    applySpacing('-mobile', spacing);
                } catch (e) {
                    console.error('Error updating blog archive page padding:', e);
                }
            });
        });
    };
    bindBlogArchivePagePadding();

    // ===========================================
    // SEARCH SETTINGS
    // ===========================================
    wp.customize('search_layout', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const layout = data && data.selected ? data.selected : 'normal';
                document.documentElement.style.setProperty('--theme-customizer-search-layout', layout);
                const wrapper = document.querySelector('.search-posts-wrapper');
                if (wrapper) {
                    wrapper.classList.remove('layout-normal', 'layout-classic', 'layout-grid', 'layout-advanced-grid');
                    wrapper.classList.add(`layout-${layout}`);
                    wrapper.setAttribute('data-layout', layout);
                }
            } catch (_) {}
        });
    });
    // Toggles
    wp.customize('search_show_title', (value) => { value.bind((v) => {
        document.documentElement.style.setProperty('--theme-customizer-search-show-title', v ? '1' : '0');
        document.body.setAttribute('data-search-show-title', v ? '1' : '0');
    });});
    wp.customize('search_show_image', (value) => { value.bind((v) => {
        document.documentElement.style.setProperty('--theme-customizer-search-show-image', v ? '1' : '0');
        document.body.setAttribute('data-search-show-image', v ? '1' : '0');
    });});
    wp.customize('search_show_post_title', (value) => { value.bind((v) => {
        document.documentElement.style.setProperty('--theme-customizer-search-show-post-title', v ? '1' : '0');
        document.body.setAttribute('data-search-show-post-title', v ? '1' : '0');
    });});
    wp.customize('search_show_excerpt', (value) => { value.bind((v) => {
        document.documentElement.style.setProperty('--theme-customizer-search-show-excerpt', v ? '1' : '0');
        document.body.setAttribute('data-search-show-excerpt', v ? '1' : '0');
    });});
    wp.customize('search_show_date', (value) => { value.bind((v) => {
        document.documentElement.style.setProperty('--theme-customizer-search-show-date', v ? '1' : '0');
        document.body.setAttribute('data-search-show-date', v ? '1' : '0');
    });});
    wp.customize('search_show_read_more', (value) => { value.bind((v) => {
        document.documentElement.style.setProperty('--theme-customizer-search-show-read-more', v ? '1' : '0');
        document.body.setAttribute('data-search-show-read-more', v ? '1' : '0');
    });});
    wp.customize('search_show_reading_time', (value) => { value.bind((v) => {
        document.documentElement.style.setProperty('--theme-customizer-search-show-reading-time', v ? '1' : '0');
        document.body.setAttribute('data-search-show-reading-time', v ? '1' : '0');
    });});
    // Title color
    wp.customize('search_page_title_color', (value) => { value.bind((newValue) => {
        document.documentElement.style.setProperty('--theme-customizer-search-page-title-color', newValue);
    });});
    // Card BG
    wp.customize('search_card_bg_color', (value) => { value.bind((newValue) => {
        document.documentElement.style.setProperty('--theme-customizer-search-card-bg-color', newValue);
    });});
    // Colors for post items
    wp.customize('search_title_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-title-color', v); });});
    wp.customize('search_title_hover_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-title-hover-color', v); });});
    wp.customize('search_description_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-description-color', v); });});
    wp.customize('search_date_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-date-color', v); });});
    wp.customize('search_reading_time_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-reading-time-color', v); document.documentElement.style.setProperty('--theme-customizer-categories-reading-time-color', v); });});
    // Card radius
    wp.customize('search_card_border_radius', (value) => { value.bind((newValue) => {
        try { const data = typeof newValue==='string' ? JSON.parse(newValue):newValue; if (data&&typeof data==='object'){
            if (data.desktop){ const d=data.desktop,u=d.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-card-border-radius', `${(d.top||8)}${u} ${(d.right||8)}${u} ${(d.bottom||8)}${u} ${(d.left||8)}${u}`); }
            if (data.tablet){ const t=data.tablet,u=t.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-card-border-radius-tablet', `${(t.top||8)}${u} ${(t.right||8)}${u} ${(t.bottom||8)}${u} ${(t.left||8)}${u}`); }
            if (data.mobile){ const m=data.mobile,u=m.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-card-border-radius-mobile', `${(m.top||8)}${u} ${(m.right||8)}${u} ${(m.bottom||8)}${u} ${(m.left||8)}${u}`); }
        }} catch(_){}
    });});
    // Image radius
    wp.customize('search_image_border_radius', (value) => { value.bind((newValue) => {
        try { const data = typeof newValue==='string' ? JSON.parse(newValue):newValue; if (data&&typeof data==='object'){
            if (data.desktop){ const d=data.desktop,u=d.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-image-border-radius', `${(d.top||4)}${u} ${(d.right||4)}${u} ${(d.bottom||4)}${u} ${(d.left||4)}${u}`); }
            if (data.tablet){ const t=data.tablet,u=t.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-image-border-radius-tablet', `${(t.top||4)}${u} ${(t.right||4)}${u} ${(t.bottom||4)}${u} ${(t.left||4)}${u}`); }
            if (data.mobile){ const m=data.mobile,u=m.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-image-border-radius-mobile', `${(m.top||4)}${u} ${(m.right||4)}${u} ${(m.bottom||4)}${u} ${(m.left||4)}${u}`); }
        }} catch(_){}
    });});
    // Border style/width/color
    wp.customize('search_border_style', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-border-style', v); });});
    wp.customize('search_border_width', (value) => { value.bind((newValue) => {
        try { const data = typeof newValue==='string'? JSON.parse(newValue):newValue; if (data&&typeof data==='object'){
            if (data.desktop){ const d=data.desktop,u=d.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-border-width', `${(d.top||1)}${u} ${(d.right||1)}${u} ${(d.bottom||1)}${u} ${(d.left||1)}${u}`); }
            if (data.tablet){ const t=data.tablet,u=t.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-border-width-tablet', `${(t.top||1)}${u} ${(t.right||1)}${u} ${(t.bottom||1)}${u} ${(t.left||1)}${u}`); }
            if (data.mobile){ const m=data.mobile,u=m.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-border-width-mobile', `${(m.top||1)}${u} ${(m.right||1)}${u} ${(m.bottom||1)}${u} ${(m.left||1)}${u}`); }
        }} catch(_){}
    });});
    wp.customize('search_border_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-border-color', v); });});
    // Card spacing
    wp.customize('search_card_spacing', (value) => { value.bind((newValue) => {
        try { const data = typeof newValue==='string'? JSON.parse(newValue):newValue; if (data&&typeof data==='object'){
            if (data.desktop){ const d=data.desktop,u=d.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-card-spacing', `${(d.top||20)}${u}`); }
            if (data.tablet){ const t=data.tablet,u=t.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-card-spacing-tablet', `${(t.top||15)}${u}`); }
            if (data.mobile){ const m=data.mobile,u=m.unit||'px'; document.documentElement.style.setProperty('--theme-customizer-search-card-spacing-mobile', `${(m.top||10)}${u}`); }
        }} catch(_){}
    });});
    // Read more colors/border/radius
    wp.customize('search_read_more_bg_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-read-more-bg-color', v); });});
    wp.customize('search_read_more_bg_hover_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-read-more-bg-hover-color', v); });});
    wp.customize('search_read_more_text_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-read-more-text-color', v); });});
    wp.customize('search_read_more_text_hover_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-read-more-text-hover-color', v); });});
    wp.customize('search_read_more_border_style', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-read-more-border-style', v); });});
    wp.customize('search_read_more_border_width', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-read-more-border-width', `${v}px`); });});
    wp.customize('search_read_more_border_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-read-more-border-color', v); });});
    wp.customize('search_read_more_border_hover_color', (value) => { value.bind((v)=>{ document.documentElement.style.setProperty('--theme-customizer-search-read-more-border-hover-color', v); });});
    wp.customize('search_read_more_border_radius', (value) => { value.bind((newValue) => {
        try { const data= typeof newValue==='string'? JSON.parse(newValue):newValue; if (data&&typeof data==='object'){
            if (data.desktop){ const d=data.desktop,u=d.unit||'px'; const tl=(d.top||4)+u,tr=(d.right||4)+u,br=(d.bottom||4)+u,bl=(d.left||4)+u; document.documentElement.style.setProperty('--theme-customizer-search-read-more-border-radius', `${tl} ${tr} ${br} ${bl}`); document.documentElement.style.setProperty('--theme-customizer-categories-read-more-border-radius', `${tl} ${tr} ${br} ${bl}`); }
            if (data.tablet){ const t=data.tablet,u=t.unit||'px'; const tl=(t.top||4)+u,tr=(t.right||4)+u,br=(t.bottom||4)+u,bl=(t.left||4)+u; document.documentElement.style.setProperty('--theme-customizer-search-read-more-border-radius-tablet', `${tl} ${tr} ${br} ${bl}`); document.documentElement.style.setProperty('--theme-customizer-categories-read-more-border-radius-tablet', `${tl} ${tr} ${br} ${bl}`); }
            if (data.mobile){ const m=data.mobile,u=m.unit||'px'; const tl=(m.top||4)+u,tr=(m.right||4)+u,br=(m.bottom||4)+u,bl=(m.left||4)+u; document.documentElement.style.setProperty('--theme-customizer-search-read-more-border-radius-mobile', `${tl} ${tr} ${br} ${bl}`); document.documentElement.style.setProperty('--theme-customizer-categories-read-more-border-radius-mobile', `${tl} ${tr} ${br} ${bl}`); }
        }} catch(_){}
    });});
    // Categories Article Title Colors (Two separate settings)
    wp.customize('categories_title_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-title-color', newValue);
        });
    });

    wp.customize('categories_title_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-title-hover-color', newValue);
        });
    });
    wp.customize('categories_post_category_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-post-category-color', newValue);
        });
    });
    wp.customize('categories_post_category_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-post-category-hover-color', newValue);
        });
    });
    wp.customize('categories_post_category_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-post-category-bg-color', newValue);
        });
    });
    wp.customize('categories_post_category_bg_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-post-category-bg-hover-color', newValue);
        });
    });
    wp.customize('categories_post_category_border_style', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-post-category-border-style', newValue);
        });
    });
    wp.customize('categories_post_category_border_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-post-category-border-color', newValue);
        });
    });
    wp.customize('categories_post_category_border_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-post-category-border-hover-color', newValue);
        });
    });

    const bindCategoriesPostCategorySpacing = (settingId, cssVar, defaults, themePrefix = 'categories') => {
        wp.customize(settingId, (value) => {
            value.bind((newValue) => {
                try {
                    const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                    if (!data || typeof data !== 'object') {
                        return;
                    }

                    ['desktop', 'tablet', 'mobile'].forEach((device) => {
                        const deviceData = data[device];
                        if (!deviceData || typeof deviceData !== 'object') {
                            return;
                        }
                        const fallback = defaults[device];
                        const unit = deviceData.unit || fallback.unit || 'px';
                        const top = deviceData.top ?? fallback.top;
                        const right = deviceData.right ?? fallback.right;
                        const bottom = deviceData.bottom ?? fallback.bottom;
                        const left = deviceData.left ?? fallback.left;
                        const suffix = device === 'desktop' ? '' : `-${device}`;
                        document.documentElement.style.setProperty(
                            `--theme-customizer-${themePrefix}-${cssVar}${suffix}`,
                            `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`
                        );
                    });
                } catch (e) {
                    console.error(`Error updating ${settingId}:`, e);
                }
            });
        });
    };

    bindCategoriesPostCategorySpacing('categories_post_category_padding', 'post-category-padding', {
        desktop: { top: 6, right: 10, bottom: 6, left: 10, unit: 'px' },
        tablet: { top: 6, right: 10, bottom: 6, left: 10, unit: 'px' },
        mobile: { top: 5, right: 8, bottom: 5, left: 8, unit: 'px' },
    });
    bindCategoriesPostCategorySpacing('categories_post_category_spacing', 'post-category-spacing', {
        desktop: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        tablet: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        mobile: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
    });
    bindCategoriesPostCategorySpacing('categories_post_category_border_width', 'post-category-border-width', {
        desktop: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        tablet: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        mobile: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
    });
    bindCategoriesPostCategorySpacing('categories_post_category_border_radius', 'post-category-border-radius', {
        desktop: { top: 4, right: 4, bottom: 4, left: 4, unit: 'px' },
        tablet: { top: 4, right: 4, bottom: 4, left: 4, unit: 'px' },
        mobile: { top: 4, right: 4, bottom: 4, left: 4, unit: 'px' },
    });

    bindCategoriesPostCategorySpacing('blog_post_category_padding', 'post-category-padding', {
        desktop: { top: 6, right: 10, bottom: 6, left: 10, unit: 'px' },
        tablet: { top: 6, right: 10, bottom: 6, left: 10, unit: 'px' },
        mobile: { top: 5, right: 8, bottom: 5, left: 8, unit: 'px' },
    }, 'blog');
    bindCategoriesPostCategorySpacing('blog_post_category_spacing', 'post-category-spacing', {
        desktop: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        tablet: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        mobile: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
    }, 'blog');
    bindCategoriesPostCategorySpacing('blog_post_category_border_width', 'post-category-border-width', {
        desktop: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        tablet: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        mobile: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
    }, 'blog');
    bindCategoriesPostCategorySpacing('blog_post_category_border_radius', 'post-category-border-radius', {
        desktop: { top: 4, right: 4, bottom: 4, left: 4, unit: 'px' },
        tablet: { top: 4, right: 4, bottom: 4, left: 4, unit: 'px' },
        mobile: { top: 4, right: 4, bottom: 4, left: 4, unit: 'px' },
    }, 'blog');

    // Categories Article Description Color
    wp.customize('categories_description_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-description-color', newValue);
        });
    });

    // Categories Article Date Color
    wp.customize('categories_date_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-date-color', newValue);
        });
    });
    wp.customize('categories_reading_time_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-reading-time-color', newValue);
        });
    });

    // Read More Button Background Colors
    wp.customize('categories_read_more_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-read-more-bg-color', newValue);
        });
    });

    wp.customize('categories_read_more_bg_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-read-more-bg-hover-color', newValue);
        });
    });

    // Read More Button Text Colors
    wp.customize('categories_read_more_text_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-read-more-text-color', newValue);
        });
    });

    wp.customize('categories_read_more_text_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-read-more-text-hover-color', newValue);
        });
    });

    // Read More Button Border Style
    wp.customize('categories_read_more_border_style', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-read-more-border-style', newValue);
        });
    });

    // Read More Button Border Width
    wp.customize('categories_read_more_border_width', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-read-more-border-width', newValue + 'px');
        });
    });

    // Read More Button Border Colors
    wp.customize('categories_read_more_border_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-read-more-border-color', newValue);
        });
    });

    wp.customize('categories_read_more_border_hover_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-categories-read-more-border-hover-color', newValue);
        });
    });

    // Read More Button Border Radius (responsive spacing control)
    wp.customize('categories_read_more_border_radius', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    // Desktop border radius
                    if (data.desktop && typeof data.desktop === 'object') {
                        const desktop = data.desktop;
                        const unit = desktop.unit || 'px';
                        // Map spacing control sides to border-radius corners (top-left top-right bottom-right bottom-left)
                        const topLeft = (desktop.top || 4) + unit;
                        const topRight = (desktop.right || 4) + unit;
                        const bottomRight = (desktop.bottom || 4) + unit;
                        const bottomLeft = (desktop.left || 4) + unit;
                        document.documentElement.style.setProperty('--theme-customizer-categories-read-more-border-radius', `${topLeft} ${topRight} ${bottomRight} ${bottomLeft}`);
                    }
                    
                    // Tablet border radius
                    if (data.tablet && typeof data.tablet === 'object') {
                        const tablet = data.tablet;
                        const unit = tablet.unit || 'px';
                        const topLeft = (tablet.top || 4) + unit;
                        const topRight = (tablet.right || 4) + unit;
                        const bottomRight = (tablet.bottom || 4) + unit;
                        const bottomLeft = (tablet.left || 4) + unit;
                        document.documentElement.style.setProperty('--theme-customizer-categories-read-more-border-radius-tablet', `${topLeft} ${topRight} ${bottomRight} ${bottomLeft}`);
                    }
                    
                    // Mobile border radius
                    if (data.mobile && typeof data.mobile === 'object') {
                        const mobile = data.mobile;
                        const unit = mobile.unit || 'px';
                        const topLeft = (mobile.top || 4) + unit;
                        const topRight = (mobile.right || 4) + unit;
                        const bottomRight = (mobile.bottom || 4) + unit;
                        const bottomLeft = (mobile.left || 4) + unit;
                        document.documentElement.style.setProperty('--theme-customizer-categories-read-more-border-radius-mobile', `${topLeft} ${topRight} ${bottomRight} ${bottomLeft}`);
                    }
                }
            } catch (e) {
                console.error('Error updating read more button border radius:', e);
            }
        });
    });

    // ===========================================
    // BLOG (posts index) — live CSS (mirrors Categories variable names → blog-* on :root)
    // ===========================================
    const blogRefresh = () => {
        if (window.wp && window.wp.customize && window.wp.customize.preview) {
            try {
                window.wp.customize.preview.send('refresh');
            } catch (e) { /* noop */ }
        }
    };
    ['blog_show_title', 'blog_show_image', 'blog_show_post_title', 'blog_show_excerpt', 'blog_show_date', 'blog_show_read_more', 'blog_show_reading_time'].forEach((id) => {
        wp.customize(id, (value) => {
            value.bind(() => blogRefresh());
        });
    });

    wp.customize('blog_read_more_text', (value) => {
        value.bind((newValue) => {
            document.querySelectorAll('.blog-posts-wrapper .post-card .read-more, .blog-posts-wrapper .post-card-2 .read-more').forEach((button) => {
                const arrow = button.querySelector('.read-more-arrow');
                const base = (newValue || 'Read More').replace(/\s*→\s*$/, '').trim();
                button.textContent = base + ' ';
                if (arrow) {
                    button.appendChild(arrow);
                } else {
                    const span = document.createElement('span');
                    span.className = 'read-more-arrow';
                    span.setAttribute('aria-hidden', 'true');
                    span.textContent = '→';
                    button.appendChild(span);
                }
            });
        });
    });

    wp.customize('blog_page_title_color', (value) => {
        value.bind((v) => document.documentElement.style.setProperty('--theme-customizer-blog-page-title-color', v));
    });
    wp.customize('blog_card_bg_color', (value) => {
        value.bind((v) => document.documentElement.style.setProperty('--theme-customizer-blog-card-bg-color', v));
    });
    wp.customize('blog_card_border_radius', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    if (data.desktop && typeof data.desktop === 'object') {
                        const desktop = data.desktop;
                        const d_unit = desktop.unit || 'px';
                        const d_tl = desktop.top || 8;
                        const d_tr = desktop.right || 8;
                        const d_br = desktop.bottom || 8;
                        const d_bl = desktop.left || 8;
                        document.documentElement.style.setProperty('--theme-customizer-blog-card-border-radius', `${d_tl}${d_unit} ${d_tr}${d_unit} ${d_br}${d_unit} ${d_bl}${d_unit}`);
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        const tablet = data.tablet;
                        const t_unit = tablet.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-blog-card-border-radius-tablet', `${tablet.top || 8}${t_unit} ${tablet.right || 8}${t_unit} ${tablet.bottom || 8}${t_unit} ${tablet.left || 8}${t_unit}`);
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        const mobile = data.mobile;
                        const m_unit = mobile.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-blog-card-border-radius-mobile', `${mobile.top || 8}${m_unit} ${mobile.right || 8}${m_unit} ${mobile.bottom || 8}${m_unit} ${mobile.left || 8}${m_unit}`);
                    }
                }
            } catch (e) {
                console.error('Error updating blog card border radius:', e);
            }
        });
    });
    wp.customize('blog_image_border_radius', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    if (data.desktop && typeof data.desktop === 'object') {
                        const d = data.desktop;
                        const u = d.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-blog-image-border-radius', `${d.top || 4}${u} ${d.right || 4}${u} ${d.bottom || 4}${u} ${d.left || 4}${u}`);
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        const t = data.tablet;
                        const u = t.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-blog-image-border-radius-tablet', `${t.top || 4}${u} ${t.right || 4}${u} ${t.bottom || 4}${u} ${t.left || 4}${u}`);
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        const m = data.mobile;
                        const u = m.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-blog-image-border-radius-mobile', `${m.top || 4}${u} ${m.right || 4}${u} ${m.bottom || 4}${u} ${m.left || 4}${u}`);
                    }
                }
            } catch (e) {
                console.error('Error updating blog image border radius:', e);
            }
        });
    });
    wp.customize('blog_border_style', (value) => {
        value.bind((v) => document.documentElement.style.setProperty('--theme-customizer-blog-border-style', v));
    });
    wp.customize('blog_border_width', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    if (data.desktop && typeof data.desktop === 'object') {
                        const d = data.desktop;
                        const u = d.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-blog-border-width-top', `${d.top || 1}${u}`);
                        document.documentElement.style.setProperty('--theme-customizer-blog-border-width-right', `${d.right || 1}${u}`);
                        document.documentElement.style.setProperty('--theme-customizer-blog-border-width-bottom', `${d.bottom || 1}${u}`);
                        document.documentElement.style.setProperty('--theme-customizer-blog-border-width-left', `${d.left || 1}${u}`);
                        document.documentElement.style.setProperty('--theme-customizer-blog-border-width', `${d.top || 1}${u} ${d.right || 1}${u} ${d.bottom || 1}${u} ${d.left || 1}${u}`);
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        const t = data.tablet;
                        const u = t.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-blog-border-width-tablet', `${t.top || 1}${u} ${t.right || 1}${u} ${t.bottom || 1}${u} ${t.left || 1}${u}`);
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        const m = data.mobile;
                        const u = m.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-blog-border-width-mobile', `${m.top || 1}${u} ${m.right || 1}${u} ${m.bottom || 1}${u} ${m.left || 1}${u}`);
                    }
                }
            } catch (e) {
                console.error('Error updating blog border width:', e);
            }
        });
    });
    wp.customize('blog_border_color', (value) => {
        value.bind((v) => document.documentElement.style.setProperty('--theme-customizer-blog-border-color', v));
    });
    wp.customize('blog_card_spacing', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const buildSpacingValues = (device, fallback) => {
                    const unit = device.unit || 'px';
                    const top = device.top ?? fallback;
                    const right = device.right ?? fallback;
                    const bottom = device.bottom ?? fallback;
                    const left = device.left ?? fallback;
                    return {
                        spacing: `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`,
                        top: `${top}${unit}`,
                        right: `${right}${unit}`,
                        bottom: `${bottom}${unit}`,
                        left: `${left}${unit}`,
                    };
                };
                if (data && typeof data === 'object') {
                    if (data.desktop && typeof data.desktop === 'object') {
                        const desktop = buildSpacingValues(data.desktop, 20);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing', desktop.spacing);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-top', desktop.top);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-right', desktop.right);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-bottom', desktop.bottom);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-left', desktop.left);
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        const tablet = buildSpacingValues(data.tablet, 15);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-tablet', tablet.spacing);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-top-tablet', tablet.top);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-right-tablet', tablet.right);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-bottom-tablet', tablet.bottom);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-left-tablet', tablet.left);
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        const mobile = buildSpacingValues(data.mobile, 10);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-mobile', mobile.spacing);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-top-mobile', mobile.top);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-right-mobile', mobile.right);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-bottom-mobile', mobile.bottom);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-left-mobile', mobile.left);
                    }
                }
            } catch (e) {
                console.error('Error updating blog card spacing:', e);
            }
        });
    });

    [
        ['blog_title_color', '--theme-customizer-blog-title-color'],
        ['blog_title_hover_color', '--theme-customizer-blog-title-hover-color'],
        ['blog_post_category_color', '--theme-customizer-blog-post-category-color'],
        ['blog_post_category_hover_color', '--theme-customizer-blog-post-category-hover-color'],
        ['blog_post_category_bg_color', '--theme-customizer-blog-post-category-bg-color'],
        ['blog_post_category_bg_hover_color', '--theme-customizer-blog-post-category-bg-hover-color'],
        ['blog_post_category_border_style', '--theme-customizer-blog-post-category-border-style'],
        ['blog_post_category_border_color', '--theme-customizer-blog-post-category-border-color'],
        ['blog_post_category_border_hover_color', '--theme-customizer-blog-post-category-border-hover-color'],
        ['blog_description_color', '--theme-customizer-blog-description-color'],
        ['blog_date_color', '--theme-customizer-blog-date-color'],
        ['blog_reading_time_color', '--theme-customizer-blog-reading-time-color'],
        ['blog_read_more_bg_color', '--theme-customizer-blog-read-more-bg-color'],
        ['blog_read_more_bg_hover_color', '--theme-customizer-blog-read-more-bg-hover-color'],
        ['blog_read_more_text_color', '--theme-customizer-blog-read-more-text-color'],
        ['blog_read_more_text_hover_color', '--theme-customizer-blog-read-more-text-hover-color'],
        ['blog_read_more_border_style', '--theme-customizer-blog-read-more-border-style'],
        ['blog_read_more_border_color', '--theme-customizer-blog-read-more-border-color'],
        ['blog_read_more_border_hover_color', '--theme-customizer-blog-read-more-border-hover-color'],
    ].forEach(([sid, prop]) => {
        wp.customize(sid, (value) => {
            value.bind((v) => document.documentElement.style.setProperty(prop, v));
        });
    });
    wp.customize('blog_read_more_border_width', (value) => {
        value.bind((v) => document.documentElement.style.setProperty('--theme-customizer-blog-read-more-border-width', `${v}px`));
    });
    wp.customize('blog_read_more_border_radius', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    if (data.desktop && typeof data.desktop === 'object') {
                        const d = data.desktop;
                        const u = d.unit || 'px';
                        const tl = (d.top || 4) + u;
                        const tr = (d.right || 4) + u;
                        const br = (d.bottom || 4) + u;
                        const bl = (d.left || 4) + u;
                        document.documentElement.style.setProperty('--theme-customizer-blog-read-more-border-radius', `${tl} ${tr} ${br} ${bl}`);
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        const t = data.tablet;
                        const u = t.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-blog-read-more-border-radius-tablet', `${(t.top || 4) + u} ${(t.right || 4) + u} ${(t.bottom || 4) + u} ${(t.left || 4) + u}`);
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        const m = data.mobile;
                        const u = m.unit || 'px';
                        document.documentElement.style.setProperty('--theme-customizer-blog-read-more-border-radius-mobile', `${(m.top || 4) + u} ${(m.right || 4) + u} ${(m.bottom || 4) + u} ${(m.left || 4) + u}`);
                    }
                }
            } catch (e) {
                console.error('Error updating blog read more border radius:', e);
            }
        });
    });

    // ===========================================
    // PAGES SETTINGS
    // ===========================================

    // Pages Show Title (requires refresh for PHP conditional rendering)
    wp.customize('pages_show_title', (value) => {
        value.bind((newValue) => {
            // Trigger refresh since this requires server-side PHP rendering
            if (window.wp && window.wp.customize && window.wp.customize.preview) {
                try {
                    window.wp.customize.preview.send('refresh');
                } catch (e) {
                    // Silently fail if messenger is not ready - origin mismatch is handled by customizer.php fix
                }
            }
        });
    });

    // Pages Show Image (requires refresh for PHP conditional rendering)
    wp.customize('pages_show_image', (value) => {
        value.bind((newValue) => {
            // Trigger refresh since this requires server-side PHP rendering
            if (window.wp && window.wp.customize && window.wp.customize.preview) {
                try {
                    window.wp.customize.preview.send('refresh');
                } catch (e) {
                    // Silently fail if messenger is not ready - origin mismatch is handled by customizer.php fix
                }
            }
        });
    });

    // Pages Layout
    wp.customize('pages_layout', (value) => {
        value.bind((newValue) => {
            try {
                const layoutData = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const layout = layoutData && layoutData.selected ? layoutData.selected : 'wide';
                
                document.documentElement.style.setProperty('--theme-customizer-pages-layout', layout);
                
                // Update page wrapper classes
                const pageWrapper = document.querySelector('.page-wrapper');
                if (pageWrapper) {
                    // Remove existing layout classes
                    pageWrapper.classList.remove('layout-narrow', 'layout-wide', 'layout-left-sidebar', 'layout-right-sidebar');
                    // Add new layout class
                    pageWrapper.classList.add(`layout-${layout}`);
                }
                
                // Trigger refresh for server-side sidebar rendering
                if (window.wp && window.wp.customize && window.wp.customize.preview) {
                    try {
                        window.wp.customize.preview.send('refresh');
                    } catch (e) {
                        // Silently fail if messenger is not ready - origin mismatch is handled by customizer.php fix
                    }
                }
            } catch (e) {
                console.error('Error updating pages layout:', e);
            }
        });
    });

    // Pages Title Color
    wp.customize('pages_title_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pages-title-color', newValue);
        });
    });

    // Pages Background Color
    wp.customize('pages_background_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-pages-background-color', newValue);
        });
    });

    // Pages Content Spacing (spacing control)
    wp.customize('pages_content_spacing', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    // Desktop spacing
                    if (data.desktop && typeof data.desktop === 'object') {
                        const desktop = data.desktop;
                        const unit = desktop.unit || 'px';
                        const spacing = `${desktop.top || 40}${unit} ${desktop.right || 40}${unit} ${desktop.bottom || 40}${unit} ${desktop.left || 40}${unit}`;
                        document.documentElement.style.setProperty('--theme-customizer-pages-content-spacing', spacing);
                    }
                    
                    // Tablet spacing
                    if (data.tablet && typeof data.tablet === 'object') {
                        const tablet = data.tablet;
                        const unit = tablet.unit || 'px';
                        const spacing = `${tablet.top || 30}${unit} ${tablet.right || 30}${unit} ${tablet.bottom || 30}${unit} ${tablet.left || 30}${unit}`;
                        document.documentElement.style.setProperty('--theme-customizer-pages-content-spacing-tablet', spacing);
                    }
                    
                    // Mobile spacing
                    if (data.mobile && typeof data.mobile === 'object') {
                        const mobile = data.mobile;
                        const unit = mobile.unit || 'px';
                        const spacing = `${mobile.top || 20}${unit} ${mobile.right || 20}${unit} ${mobile.bottom || 20}${unit} ${mobile.left || 20}${unit}`;
                        document.documentElement.style.setProperty('--theme-customizer-pages-content-spacing-mobile', spacing);
                    }
                }
            } catch (e) {
                console.error('Error updating pages content spacing:', e);
            }
        });
    });

    // Pages Border Radius (spacing control -> border-radius quartet)
    wp.customize('pages_border_radius', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && typeof data === 'object') {
                    // Desktop
                    if (data.desktop && typeof data.desktop === 'object') {
                        const d = data.desktop;
                        const u = d.unit || 'px';
                        const tl = (d.top ?? 8) + u;
                        const tr = (d.right ?? 8) + u;
                        const br = (d.bottom ?? 8) + u;
                        const bl = (d.left ?? 8) + u;
                        document.documentElement.style.setProperty('--theme-customizer-pages-border-radius', `${tl} ${tr} ${br} ${bl}`);
                    }
                    // Tablet
                    if (data.tablet && typeof data.tablet === 'object') {
                        const t = data.tablet;
                        const u = t.unit || 'px';
                        const tl = (t.top ?? 8) + u;
                        const tr = (t.right ?? 8) + u;
                        const br = (t.bottom ?? 8) + u;
                        const bl = (t.left ?? 8) + u;
                        document.documentElement.style.setProperty('--theme-customizer-pages-border-radius-tablet', `${tl} ${tr} ${br} ${bl}`);
                    }
                    // Mobile
                    if (data.mobile && typeof data.mobile === 'object') {
                        const m = data.mobile;
                        const u = m.unit || 'px';
                        const tl = (m.top ?? 8) + u;
                        const tr = (m.right ?? 8) + u;
                        const br = (m.bottom ?? 8) + u;
                        const bl = (m.left ?? 8) + u;
                        document.documentElement.style.setProperty('--theme-customizer-pages-border-radius-mobile', `${tl} ${tr} ${br} ${bl}`);
                    }
                }
            } catch (e) {
                console.error('Error updating pages border radius:', e);
            }
        });
    });

    // ===========================================
    // SIDEBAR SETTINGS
    // ===========================================

    // Sidebar Background Color
    wp.customize('sidebar_bg_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-sidebar-bg-color', newValue);
        });
    });

    // Sidebar Position
    wp.customize('sidebar_position', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const position = data && data.selected ? data.selected : 'right';
                document.documentElement.style.setProperty('--theme-customizer-sidebar-position', position);
            } catch (e) {
                // Fallback to the raw value if JSON parsing fails
                document.documentElement.style.setProperty('--theme-customizer-sidebar-position', newValue);
            }
        });
    });

    // Sidebar Sticky Enabled
    wp.customize('sidebar_sticky_enabled', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-sidebar-sticky-enabled', newValue ? '1' : '0');
        });
    });

    // Sidebar Visibility (Responsive)
    wp.customize('sidebar_visibility', (setting) => {
        const updateVisibility = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                const desktopVisible = (data.desktop ?? 'visible') === 'visible' ? '1' : '0';
                const tabletVisible = (data.tablet ?? 'visible') === 'visible' ? '1' : '0';
                const mobileVisible = (data.mobile ?? 'visible') === 'visible' ? '1' : '0';
                
                document.documentElement.style.setProperty('--theme-customizer-sidebar-visibility-desktop', desktopVisible);
                document.documentElement.style.setProperty('--theme-customizer-sidebar-visibility-tablet', tabletVisible);
                document.documentElement.style.setProperty('--theme-customizer-sidebar-visibility-mobile', mobileVisible);
            } catch(_) {}
        };
        setting.bind((newValue) => updateVisibility(newValue));
        updateVisibility(setting.get());
    });

    // Mobile Sidebar Position
    wp.customize('sidebar_mobile_position', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                const position = data && data.selected ? data.selected : 'top';
                document.documentElement.style.setProperty('--theme-customizer-sidebar-mobile-position', position);
            } catch (e) {
                // Fallback to the raw value if JSON parsing fails
                document.documentElement.style.setProperty('--theme-customizer-sidebar-mobile-position', newValue);
            }
        });
    });

    // Sticky Top Offset (Responsive)
    wp.customize('sidebar_sticky_offset', (setting) => {
        const updateOffset = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                const extract = (raw) => {
                    if (typeof raw === 'object' && raw !== null) {
                        return parseFloat(raw.value ?? raw.val ?? raw.v ?? raw.values?.px ?? raw);
                    }
                    return parseFloat(raw);
                };
                
                const d = extract(data.desktop);
                const t = extract(data.tablet) || d;
                const m = extract(data.mobile) || d;
                if (isNaN(d)) return;
                
                const unit = 'px';
                document.documentElement.style.setProperty('--theme-customizer-sidebar-sticky-offset', `${d}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-sidebar-sticky-offset-tablet', `${t}${unit}`);
                document.documentElement.style.setProperty('--theme-customizer-sidebar-sticky-offset-mobile', `${m}${unit}`);
            } catch(_) {}
        };
        setting.bind((newValue) => updateOffset(newValue));
        updateOffset(setting.get());
    });

    // Border Type
    wp.customize('sidebar_border_type', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-sidebar-border-type', newValue);
        });
    });

    // Border Size
    wp.customize('sidebar_border_size', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-sidebar-border-size', `${newValue}px`);
        });
    });

    // Border Color
    wp.customize('sidebar_border_color', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-sidebar-border-color', newValue);
        });
    });

    // Border Radius (Responsive Spacing)
    wp.customize('sidebar_border_radius', (setting) => {
        const updateBorderRadius = (val) => {
            try {
                const data = typeof val === 'string' ? JSON.parse(val) : val;
                if (!data || !data._is_responsive) return;
                
                // Desktop border radius
                if (data.desktop && typeof data.desktop === 'object') {
                    const desktop = data.desktop;
                    const unit = desktop.unit || 'px';
                    document.documentElement.style.setProperty('--theme-customizer-sidebar-border-radius', `${desktop.top}${unit}`);
                }
                
                // Tablet border radius
                if (data.tablet && typeof data.tablet === 'object') {
                    const tablet = data.tablet;
                    const unit = tablet.unit || 'px';
                    document.documentElement.style.setProperty('--theme-customizer-sidebar-border-radius-tablet', `${tablet.top}${unit}`);
                }
                
                // Mobile border radius
                if (data.mobile && typeof data.mobile === 'object') {
                    const mobile = data.mobile;
                    const unit = mobile.unit || 'px';
                    document.documentElement.style.setProperty('--theme-customizer-sidebar-border-radius-mobile', `${mobile.top}${unit}`);
                }
            } catch(_) {}
        };
        setting.bind((newValue) => updateBorderRadius(newValue));
        updateBorderRadius(setting.get());
    });
}


/**
 * Update typography CSS variables
 * 
 * @param {string} prefix The typography prefix (base, h1, h2, etc.)
 * @param {string|Object} typographyData Typography data object
 */
function updateTypographyVariables(prefix, typographyData) {
    try {
        const data = typeof typographyData === 'string' ? JSON.parse(typographyData) : typographyData;
        
        if (!data || typeof data !== 'object') {
            return;
            }

            // Font family
            if (data.font_family) {
                if (data.font_family === 'System Default') {
                    document.documentElement.style.setProperty(
                        `--theme-customizer-${prefix}-font-family`,
                        'var(--theme-customizer-fallback-font-family)'
                    );
                } else {
                    const fallback = wp.customize('fallback_font_family') ? wp.customize('fallback_font_family').get() : 'sans-serif';
                    const fontFamily = `'${data.font_family}', ${fallback}`;
                    document.documentElement.style.setProperty(`--theme-customizer-${prefix}-font-family`, fontFamily);
                }
            }

            // Font weight
            if (data.font_weight) {
            document.documentElement.style.setProperty(`--theme-customizer-${prefix}-font-weight`, data.font_weight);
            }

            // Font style
            if (data.font_style) {
            document.documentElement.style.setProperty(`--theme-customizer-${prefix}-font-style`, data.font_style);
        }

        // Font size (responsive)
        if (data.font_size) {
            const extractNum = (raw) => (typeof raw === 'object') ? parseFloat(raw.value ?? raw.val ?? raw.v) : parseFloat(raw);
            const d = extractNum(data.font_size.desktop);
            const t = extractNum(data.font_size.tablet);
            const m = extractNum(data.font_size.mobile);
            const unit = data.font_size.unit || 'px';
            
            if (!isNaN(d)) {
                document.documentElement.style.setProperty(`--theme-customizer-${prefix}-font-size`, `${d}${unit}`);
                if (!isNaN(t)) {
                    document.documentElement.style.setProperty(`--theme-customizer-${prefix}-font-size-tablet`, `${t}${unit}`);
                }
                if (!isNaN(m)) {
                    document.documentElement.style.setProperty(`--theme-customizer-${prefix}-font-size-mobile`, `${m}${unit}`);
                }
            }
        }

        // Line height (responsive)
        if (data.line_height) {
            const extractNum = (raw) => (typeof raw === 'object') ? parseFloat(raw.value ?? raw.val ?? raw.v) : parseFloat(raw);
            const d = extractNum(data.line_height.desktop);
            const t = extractNum(data.line_height.tablet);
            const m = extractNum(data.line_height.mobile);
            const unit = data.line_height.unit || '';
            
            if (!isNaN(d)) {
                document.documentElement.style.setProperty(`--theme-customizer-${prefix}-line-height`, `${d}${unit}`);
                if (!isNaN(t)) {
                    document.documentElement.style.setProperty(`--theme-customizer-${prefix}-line-height-tablet`, `${t}${unit}`);
                }
                if (!isNaN(m)) {
                    document.documentElement.style.setProperty(`--theme-customizer-${prefix}-line-height-mobile`, `${m}${unit}`);
                }
            }
        }

        // Letter spacing (responsive)
        if (data.letter_spacing) {
            const extractNum = (raw) => (typeof raw === 'object') ? parseFloat(raw.value ?? raw.val ?? raw.v) : parseFloat(raw);
            const d = extractNum(data.letter_spacing.desktop);
            const t = extractNum(data.letter_spacing.tablet);
            const m = extractNum(data.letter_spacing.mobile);
            const unit = data.letter_spacing.unit || 'rem';
            
            if (!isNaN(d)) {
                document.documentElement.style.setProperty(`--theme-customizer-${prefix}-letter-spacing`, `${d}${unit}`);
                if (!isNaN(t)) {
                    document.documentElement.style.setProperty(`--theme-customizer-${prefix}-letter-spacing-tablet`, `${t}${unit}`);
                }
                if (!isNaN(m)) {
                    document.documentElement.style.setProperty(`--theme-customizer-${prefix}-letter-spacing-mobile`, `${m}${unit}`);
                }
            }
        }

        // Text transform
            if (data.text_transform) {
                let tt = data.text_transform;
                if (typeof tt === 'object') {
                    const g1 = tt.group1 || 'none';
                    tt = g1 !== 'none' ? g1 : 'none';
                }
            document.documentElement.style.setProperty(`--theme-customizer-${prefix}-text-transform`, tt);
            }

            // Text decoration
            if (data.text_decoration) {
                const td = typeof data.text_decoration === 'string' ? data.text_decoration : 'none';
            document.documentElement.style.setProperty(`--theme-customizer-${prefix}-text-decoration`, td);
            }

    } catch (error) {
        console.error('Error updating typography variables:', error);
    }
} 