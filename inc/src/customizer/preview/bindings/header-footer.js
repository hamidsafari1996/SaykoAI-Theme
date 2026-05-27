
/**
 * @param {object} wp
 */
export function registerHeaderFooterPreview(wp) {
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
}
