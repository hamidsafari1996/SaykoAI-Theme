
/**
 * @param {object} wp
 */
export function registerBlogIndexPreview(wp) {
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
                        const desktop = buildSpacingValues(data.desktop, 30);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing', desktop.spacing);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-top', desktop.top);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-right', desktop.right);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-bottom', desktop.bottom);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-left', desktop.left);
                    }
                    if (data.tablet && typeof data.tablet === 'object') {
                        const tablet = buildSpacingValues(data.tablet, 30);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-tablet', tablet.spacing);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-top-tablet', tablet.top);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-right-tablet', tablet.right);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-bottom-tablet', tablet.bottom);
                        document.documentElement.style.setProperty('--theme-customizer-blog-post-card-spacing-left-tablet', tablet.left);
                    }
                    if (data.mobile && typeof data.mobile === 'object') {
                        const mobile = buildSpacingValues(data.mobile, 30);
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

    wp.customize('blog_row_gap', (value) => {
        value.bind((v) => {
            const gap = `${parseInt(v, 10) || 0}px`;
            document.documentElement.style.setProperty('--theme-customizer-blog-row-gap', gap);
        });
    });

    wp.customize('blog_column_gap', (value) => {
        value.bind((v) => {
            const gap = `${parseInt(v, 10) || 0}px`;
            document.documentElement.style.setProperty('--theme-customizer-blog-column-gap', gap);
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
}
