
/**
 * @param {object} wp
 */
export function registerUiChromePreview(wp) {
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

    // Breadcrumbs Separator Icon (CSS var + refresh trail when icon type changes)
    wp.customize('breadcrumb_separator_icon', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (data && data.selected) {
                    document.documentElement.style.setProperty('--theme-customizer-breadcrumb-separator-icon', `'${data.selected}'`);
                }
            } catch(_) {}
            const partial = wp.customize.selectiveRefresh && wp.customize.selectiveRefresh.partial('saykoai_single_post_breadcrumb_partial');
            if (partial && typeof partial.refresh === 'function') {
                partial.refresh();
            }
        });
    });

    const refreshSinglePostBreadcrumbPartial = () => {
        const partial = wp.customize.selectiveRefresh && wp.customize.selectiveRefresh.partial('saykoai_single_post_breadcrumb_partial');
        if (partial && typeof partial.refresh === 'function') {
            partial.refresh();
        }
    };

    ['breadcrumb_home_page', 'breadcrumb_single_taxonomy', 'breadcrumb_blog_page'].forEach((settingId) => {
        wp.customize(settingId, (value) => {
            value.bind(() => refreshSinglePostBreadcrumbPartial());
        });
    });

    const commentsArea = () => document.querySelector('.comments-area');

    const toggleCommentsAreaClass = (className, enabled) => {
        const el = commentsArea();
        if (!el) {
            return;
        }
        el.classList.toggle(className, !enabled);
    };

    wp.customize('comments_show_avatars', (value) => {
        value.bind((newValue) => {
            toggleCommentsAreaClass('comments-hide-avatars', !!newValue);
        });
    });

    wp.customize('comments_show_dates', (value) => {
        value.bind((newValue) => {
            toggleCommentsAreaClass('comments-hide-dates', !!newValue);
        });
    });

    const commentColorSettings = [
        ['comments_count_color', '--theme-customizer-comments-count-color'],
        ['comments_text_color', '--theme-customizer-comments-text-color'],
        ['comments_meta_color', '--theme-customizer-comments-meta-color'],
        ['comments_meta_footer_bg_color', '--theme-customizer-comments-meta-footer-bg-color'],
        ['comments_item_bg_color', '--theme-customizer-comments-item-bg-color'],
        ['comments_item_border_color', '--theme-customizer-comments-item-border-color'],
        ['comments_side_border_color', '--theme-customizer-comments-side-border-color'],
        ['comments_form_label_color', '--theme-customizer-comments-form-label-color'],
    ];

    commentColorSettings.forEach(([settingId, cssVar]) => {
        wp.customize(settingId, (value) => {
            value.bind((newValue) => {
                document.documentElement.style.setProperty(cssVar, newValue);
            });
        });
    });

    wp.customize('comments_area_spacing', (value) => {
        value.bind((newValue) => {
            try {
                const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                if (!data || typeof data !== 'object') {
                    return;
                }
                const extractTop = (device) => {
                    const node = data[device];
                    if (node && typeof node === 'object' && node.top !== undefined) {
                        return parseFloat(node.top);
                    }
                    return parseFloat(node);
                };
                const unit = data.desktop?.unit || 'px';
                const d = extractTop('desktop');
                const t = extractTop('tablet');
                const m = extractTop('mobile');
                if (!isNaN(d)) {
                    document.documentElement.style.setProperty('--theme-customizer-comments-area-margin-top', `${d}${unit}`);
                }
                if (!isNaN(t)) {
                    document.documentElement.style.setProperty('--theme-customizer-comments-area-margin-top-tablet', `${t}${unit}`);
                }
                if (!isNaN(m)) {
                    document.documentElement.style.setProperty('--theme-customizer-comments-area-margin-top-mobile', `${m}${unit}`);
                }
            } catch (_) {}
        });
    });

    wp.customize('comments_textarea_height', (value) => {
        value.bind((newValue) => {
            const height = parseFloat(newValue);
            if (!isNaN(height)) {
                document.documentElement.style.setProperty('--theme-customizer-comments-textarea-min-height', `${height}px`);
            }
        });
    });

    const applyResponsiveSides = (data, prefix) => {
        if (!data || !data._is_responsive) {
            return;
        }
        const devices = [
            ['desktop', ''],
            ['tablet', '-tablet'],
            ['mobile', '-mobile'],
        ];
        devices.forEach(([device, suffix]) => {
            const box = data[device];
            if (!box || typeof box !== 'object') {
                return;
            }
            const unit = box.unit || 'px';
            ['top', 'right', 'bottom', 'left'].forEach((side) => {
                if (box[side] !== undefined && !isNaN(parseFloat(box[side]))) {
                    document.documentElement.style.setProperty(
                        `--theme-customizer-${prefix}-${side}${suffix}`,
                        `${box[side]}${unit}`
                    );
                }
            });
        });
    };

    const bindResponsiveSpacingSetting = (settingId, prefix) => {
        wp.customize(settingId, (setting) => {
            const update = (val) => {
                try {
                    const data = typeof val === 'string' ? JSON.parse(val) : val;
                    applyResponsiveSides(data, prefix);
                } catch (_) {}
            };
            setting.bind(update);
            update(setting.get());
        });
    };

    bindResponsiveSpacingSetting('comments_submit_padding', 'comments-submit-padding');
    bindResponsiveSpacingSetting('comments_submit_border_radius', 'comments-submit-border-radius');

    const submitColorSettings = [
        ['comments_submit_font_color', '--theme-customizer-comments-submit-font-color'],
        ['comments_submit_font_hover_color', '--theme-customizer-comments-submit-font-hover-color'],
        ['comments_submit_bg_color', '--theme-customizer-comments-submit-bg-color'],
        ['comments_submit_bg_hover_color', '--theme-customizer-comments-submit-bg-hover-color'],
        ['comments_submit_border_color', '--theme-customizer-comments-submit-border-color'],
        ['comments_submit_border_hover_color', '--theme-customizer-comments-submit-border-hover-color'],
    ];

    submitColorSettings.forEach(([settingId, cssVar]) => {
        wp.customize(settingId, (value) => {
            value.bind((newValue) => {
                document.documentElement.style.setProperty(cssVar, newValue);
            });
        });
    });

    wp.customize('comments_submit_border_style', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-comments-submit-border-style', newValue);
        });
    });

    wp.customize('comments_submit_border_width', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-comments-submit-border-width', `${newValue}px`);
        });
    });

    const bindResponsiveBorderWidthSetting = (settingId, prefix) => {
        wp.customize(settingId, (setting) => {
            const update = (newValue) => {
                try {
                    const data = typeof newValue === 'string' ? JSON.parse(newValue) : newValue;
                    if (!data || typeof data !== 'object') {
                        return;
                    }
                    const applyDevice = (device, suffix) => {
                        const box = data[device];
                        if (!box || typeof box !== 'object') {
                            return;
                        }
                        const unit = box.unit || 'px';
                        const top = box.top ?? 1;
                        const right = box.right ?? 1;
                        const bottom = box.bottom ?? 1;
                        const left = box.left ?? 1;
                        if (!suffix) {
                            ['top', 'right', 'bottom', 'left'].forEach((side) => {
                                document.documentElement.style.setProperty(
                                    `--theme-customizer-${prefix}-${side}`,
                                    `${box[side] ?? 1}${unit}`
                                );
                            });
                        }
                        document.documentElement.style.setProperty(
                            `--theme-customizer-${prefix}${suffix}`,
                            `${top}${unit} ${right}${unit} ${bottom}${unit} ${left}${unit}`
                        );
                    };
                    applyDevice('desktop', '');
                    applyDevice('tablet', '-tablet');
                    applyDevice('mobile', '-mobile');
                } catch (_) {}
            };
            setting.bind(update);
            update(setting.get());
        });
    };

    bindResponsiveBorderWidthSetting('comments_item_border_width', 'comments-item-border-width');

    wp.customize('comments_item_border_radius', (value) => {
        value.bind((newValue) => {
            const radius = parseFloat(newValue);
            if (!isNaN(radius)) {
                document.documentElement.style.setProperty('--theme-customizer-comments-item-border-radius', `${radius}px`);
            }
        });
    });

    wp.customize('comments_side_border_width', (value) => {
        value.bind((newValue) => {
            const width = parseFloat(newValue);
            if (!isNaN(width)) {
                document.documentElement.style.setProperty('--theme-customizer-comments-side-border-width', `${width}px`);
            }
        });
    });
}
