
/**
 * @param {object} wp
 */
export function registerPagesSidebarPreview(wp) {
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
