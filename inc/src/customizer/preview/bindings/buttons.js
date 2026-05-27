
/**
 * @param {object} wp
 */
export function registerButtonsPreview(wp) {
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
}
