
/**
 * @param {object} wp
 */
export function registerSearchResultsPreview(wp) {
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
    // Card spacing (inner padding only)
    wp.customize('search_card_spacing', (value) => { value.bind((newValue) => {
        try { const data = typeof newValue==='string'? JSON.parse(newValue):newValue; if (data&&typeof data==='object'){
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
                document.documentElement.style.setProperty(`--theme-customizer-search-card-spacing${suffix}`, spacing.spacing);
                document.documentElement.style.setProperty(`--theme-customizer-search-card-spacing-top${suffix}`, spacing.top);
                document.documentElement.style.setProperty(`--theme-customizer-search-card-spacing-right${suffix}`, spacing.right);
                document.documentElement.style.setProperty(`--theme-customizer-search-card-spacing-bottom${suffix}`, spacing.bottom);
                document.documentElement.style.setProperty(`--theme-customizer-search-card-spacing-left${suffix}`, spacing.left);
                document.documentElement.style.setProperty(`--theme-customizer-categories-post-card-spacing${suffix}`, spacing.spacing);
                document.documentElement.style.setProperty(`--theme-customizer-categories-post-card-spacing-top${suffix}`, spacing.top);
                document.documentElement.style.setProperty(`--theme-customizer-categories-post-card-spacing-right${suffix}`, spacing.right);
                document.documentElement.style.setProperty(`--theme-customizer-categories-post-card-spacing-bottom${suffix}`, spacing.bottom);
                document.documentElement.style.setProperty(`--theme-customizer-categories-post-card-spacing-left${suffix}`, spacing.left);
            };
            if (data.desktop && typeof data.desktop === 'object') { applySpacing('', buildSpacingValues(data.desktop, 30)); }
            if (data.tablet && typeof data.tablet === 'object') { applySpacing('-tablet', buildSpacingValues(data.tablet, 30)); }
            if (data.mobile && typeof data.mobile === 'object') { applySpacing('-mobile', buildSpacingValues(data.mobile, 30)); }
        }} catch(_){}
    });});
    wp.customize('search_row_gap', (value) => { value.bind((v)=>{ const gap = `${parseInt(v, 10) || 0}px`; document.documentElement.style.setProperty('--theme-customizer-search-row-gap', gap); document.documentElement.style.setProperty('--theme-customizer-categories-row-gap', gap); });});
    wp.customize('search_column_gap', (value) => { value.bind((v)=>{ const gap = `${parseInt(v, 10) || 0}px`; document.documentElement.style.setProperty('--theme-customizer-search-column-gap', gap); document.documentElement.style.setProperty('--theme-customizer-categories-column-gap', gap); });});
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
        desktop: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        tablet: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        mobile: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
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
        desktop: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        tablet: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
        mobile: { top: 0, right: 0, bottom: 0, left: 0, unit: 'px' },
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
}
