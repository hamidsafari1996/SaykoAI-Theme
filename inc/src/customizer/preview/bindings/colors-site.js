
/**
 * @param {object} wp
 */
export function registerColorsSitePreview(wp) {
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
}
