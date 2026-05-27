
/**
 * @param {object} wp
 * @param {object} typography
 */
export function registerTypographyControlsPreview(wp, typography) {
    const updateTypographyVariables = (prefix, data) => typography.update(prefix, data);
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
}
