
/**
 * @param {object} wp
 */
export function registerArchivesTaxonomiesPreview(wp) {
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

    const bindArchivePostCategoryColors = (prefix) => {
        const categoryMap = [
            [`${prefix}_post_category_color`, `--theme-customizer-${prefix}-post-category-color`, '--theme-customizer-categories-post-category-color'],
            [`${prefix}_post_category_hover_color`, `--theme-customizer-${prefix}-post-category-hover-color`, '--theme-customizer-categories-post-category-hover-color'],
            [`${prefix}_post_category_bg_color`, `--theme-customizer-${prefix}-post-category-bg-color`, '--theme-customizer-categories-post-category-bg-color'],
            [`${prefix}_post_category_bg_hover_color`, `--theme-customizer-${prefix}-post-category-bg-hover-color`, '--theme-customizer-categories-post-category-bg-hover-color'],
            [`${prefix}_post_category_border_style`, `--theme-customizer-${prefix}-post-category-border-style`, '--theme-customizer-categories-post-category-border-style'],
            [`${prefix}_post_category_border_color`, `--theme-customizer-${prefix}-post-category-border-color`, '--theme-customizer-categories-post-category-border-color'],
            [`${prefix}_post_category_border_hover_color`, `--theme-customizer-${prefix}-post-category-border-hover-color`, '--theme-customizer-categories-post-category-border-hover-color'],
        ];

        categoryMap.forEach(([settingId, prefixVar, categoriesVar]) => {
            wp.customize(settingId, (value) => {
                value.bind((newValue) => {
                    document.documentElement.style.setProperty(prefixVar, newValue);
                    document.documentElement.style.setProperty(categoriesVar, newValue);
                });
            });
        });
    };

    bindArchivePostCategoryColors('author');
    bindArchivePostCategoryColors('search');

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

    // Author Card Spacing (inner padding only)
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
                        applySpacing('', buildSpacingValues(data.desktop, 30));
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        applySpacing('-tablet', buildSpacingValues(data.tablet, 30));
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        applySpacing('-mobile', buildSpacingValues(data.mobile, 30));
                    }
                }
            } catch (_) {}
        });
    });

    wp.customize('author_row_gap', (value) => {
        value.bind((v) => {
            const gap = `${parseInt(v, 10) || 0}px`;
            document.documentElement.style.setProperty('--theme-customizer-author-row-gap', gap);
            document.documentElement.style.setProperty('--theme-customizer-categories-row-gap', gap);
        });
    });

    wp.customize('author_column_gap', (value) => {
        value.bind((v) => {
            const gap = `${parseInt(v, 10) || 0}px`;
            document.documentElement.style.setProperty('--theme-customizer-author-column-gap', gap);
            document.documentElement.style.setProperty('--theme-customizer-categories-column-gap', gap);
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
                        const desktop = buildSpacingValues(data.desktop, 30);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing', desktop.spacing);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-top', desktop.top);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-right', desktop.right);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-bottom', desktop.bottom);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-left', desktop.left);
                    }
                    
                    // Tablet spacing
                    if (data.tablet && typeof data.tablet === 'object') {
                        const tablet = buildSpacingValues(data.tablet, 30);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-tablet', tablet.spacing);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-top-tablet', tablet.top);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-right-tablet', tablet.right);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-bottom-tablet', tablet.bottom);
                        document.documentElement.style.setProperty('--theme-customizer-categories-post-card-spacing-left-tablet', tablet.left);
                    }
                    
                    // Mobile spacing
                    if (data.mobile && typeof data.mobile === 'object') {
                        const mobile = buildSpacingValues(data.mobile, 30);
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

    wp.customize('categories_row_gap', (value) => {
        value.bind((v) => {
            const gap = `${parseInt(v, 10) || 0}px`;
            document.documentElement.style.setProperty('--theme-customizer-categories-row-gap', gap);
        });
    });

    wp.customize('categories_column_gap', (value) => {
        value.bind((v) => {
            const gap = `${parseInt(v, 10) || 0}px`;
            document.documentElement.style.setProperty('--theme-customizer-categories-column-gap', gap);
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
}
