
/**
 * @param {object} wp
 */
export function registerSinglePostPreview(wp) {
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

    // Single Post Show Excerpt / Description
    wp.customize('single_post_show_excerpt', (value) => {
        value.bind((newValue) => {
            document.documentElement.style.setProperty('--theme-customizer-single-post-show-excerpt', newValue ? '1' : '0');
            document.body.setAttribute('data-single-post-show-excerpt', newValue ? '1' : '0');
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
}
