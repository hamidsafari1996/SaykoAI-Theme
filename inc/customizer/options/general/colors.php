<?php
/**
 * Colors Customizer Settings
 *
 * @package SaykoAI
 */

/**
 * Colors Customizer Class
 */
class SaykoAI_Colors_Customizer {
    /**
     * Constructor
     *
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    public function __construct($wp_customize) {
        $this->register_colors_settings($wp_customize);
    }

    /**
     * Register colors settings
     *
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    private function register_colors_settings($wp_customize) {
        // Colors Section
        $wp_customize->add_section('saykoai_colors_section', [
            'title'    => __('Colors', 'saykoai'),
            'priority' => 6,
        ]);

        // Global Color Palette separator (title within Colors section)
        $wp_customize->add_setting('saykoai_global_palette_separator', [
            'sanitize_callback' => '__return_empty_string',
        ]);
        $wp_customize->add_control(new Saykoai_Section_Separator_Control(
            $wp_customize,
            'saykoai_global_palette_separator',
            [
                'label'       => __('Global Color Palette', 'saykoai'),
                'description' => __('Set your 8 brand colors. These become the default swatches for other color pickers.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
            ]
        ));

        // Global palette settings (hidden) and single composite control
        $global_defaults = function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : [];
        $setting_ids = array();
        for ($i = 1; $i <= 8; $i++) {
            $setting_id = 'global_palette_' . $i;
            $setting_ids[] = $setting_id;
            $default = isset($global_defaults[$i - 1]) ? $global_defaults[$i - 1] : '#000000';
            $wp_customize->add_setting($setting_id, [
                'default'           => $default,
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'refresh',
            ]);
        }
        // Dummy holder setting so WordPress always renders the composite control
        $wp_customize->add_setting('saykoai_global_palette_holder', [
            'sanitize_callback' => '__return_empty_string',
        ]);

        $wp_customize->add_control(new SaykoAI_Global_Palette_Control(
            $wp_customize,
            'saykoai_global_palette_control',
            [
                'label'       => __('Global Color Palette', 'saykoai'),
                'description' => __('Set your 8 brand colors. These become the default swatches for other color pickers.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'setting_ids' => $setting_ids,
                'settings'    => 'saykoai_global_palette_holder',
            ]
        ));

        // Base Colors Section Separator
        $wp_customize->add_setting('saykoai_base_colors_separator', [
            'sanitize_callback' => '__return_empty_string',
        ]);
        $wp_customize->add_control(new Saykoai_Section_Separator_Control(
            $wp_customize,
            'saykoai_base_colors_separator',
            [
                'label'       => __('Base Colors', 'saykoai'),
                'description' => __('Set colors for basic text elements and borders.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
            ]
        ));

        // Base Text Color
        $wp_customize->add_setting('base_text_color', [
            'default'           => '#3A4F66',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'base_text_color',
            [
                'label'       => __('Base Text Color', 'saykoai'),
                'description' => __('The default text color. It is applied to the body and inherited by other elements.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'settings'    => 'base_text_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => false,
            ]
        ));

        // Links Colors (Pair)
        $wp_customize->add_setting('links_color', [
            'default'           => '#0073aa',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('links_hover_color', [
            'default'           => '#005177',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'links_color_pair',
                [
                    'label'       => __('Links', 'saykoai'),
                    'description' => __('Set the normal and hover colors for links.', 'saykoai'),
                    'section'     => 'saykoai_colors_section',
                    'settings'    => [
                        'first'  => 'links_color',
                        'second' => 'links_hover_color',
                    ],
                    'first_label'  => __('Normal', 'saykoai'),
                    'second_label' => __('Hover', 'saykoai'),
                    'size'         => 26,
                    'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                    'default_gradients' => [],
                ]
            )
        );

        // Text Selection Color
        $wp_customize->add_setting('text_selection_color', [
            'default'           => '#0073aa',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'text_selection_color',
            [
                'label'       => __('Text Selection Color', 'saykoai'),
                'description' => __('The background color when text is selected.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'settings'    => 'text_selection_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => false,
            ]
        ));

        // Borders Color
        $wp_customize->add_setting('borders_color', [
            'default'           => '#e1e5e9',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'borders_color',
            [
                'label'       => __('Borders Color', 'saykoai'),
                'description' => __('The default color for borders and dividers.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'settings'    => 'borders_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => false,
            ]
        ));

        // Headings Colors Section Separator
        $wp_customize->add_setting('saykoai_headings_colors_separator', [
            'sanitize_callback' => '__return_empty_string',
        ]);
        $wp_customize->add_control(new Saykoai_Section_Separator_Control(
            $wp_customize,
            'saykoai_headings_colors_separator',
            [
                'label'       => __('Headings Colors', 'saykoai'),
                'description' => __('Set colors for all heading levels (H1-H6).', 'saykoai'),
                'section'     => 'saykoai_colors_section',
            ]
        ));

        // H1 Color
        $wp_customize->add_setting('h1_color', [
            'default'           => '#192a3d',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'h1_color',
            [
                'label'       => __('H1 Color', 'saykoai'),
                'description' => __('Color for H1 headings.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'settings'    => 'h1_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => false,
            ]
        ));

        // H2 Color
        $wp_customize->add_setting('h2_color', [
            'default'           => '#192a3d',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'h2_color',
            [
                'label'       => __('H2 Color', 'saykoai'),
                'description' => __('Color for H2 headings.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'settings'    => 'h2_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => false,
            ]
        ));

        // H3 Color
        $wp_customize->add_setting('h3_color', [
            'default'           => '#192a3d',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'h3_color',
            [
                'label'       => __('H3 Color', 'saykoai'),
                'description' => __('Color for H3 headings.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'settings'    => 'h3_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => false,
            ]
        ));

        // H4 Color
        $wp_customize->add_setting('h4_color', [
            'default'           => '#192a3d',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'h4_color',
            [
                'label'       => __('H4 Color', 'saykoai'),
                'description' => __('Color for H4 headings.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'settings'    => 'h4_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => false,
            ]
        ));

        // H5 Color
        $wp_customize->add_setting('h5_color', [
            'default'           => '#192a3d',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'h5_color',
            [
                'label'       => __('H5 Color', 'saykoai'),
                'description' => __('Color for H5 headings.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'settings'    => 'h5_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => false,
            ]
        ));
        
        // H6 Color
        $wp_customize->add_setting('h6_color', [
            'default'           => '#192a3d',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'h6_color',
            [
                'label'       => __('H6 Color', 'saykoai'),
                'description' => __('Color for H6 headings.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'settings'    => 'h6_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => false,
            ]
        ));


        // Site Background Section Separator
        $wp_customize->add_setting('saykoai_site_background_separator', [
            'sanitize_callback' => '__return_empty_string',
        ]);
        $wp_customize->add_control(new Saykoai_Section_Separator_Control(
            $wp_customize,
            'saykoai_site_background_separator',
            [
                'label'       => __('Site Background', 'saykoai'),
                'description' => __('Set colors for the site background.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
            ]
        ));
        // Site Background - single color button with tabs (Color | Gradient | Image)
        $wp_customize->add_setting('site_background', [
            'default'           => '#ffffff',
            'sanitize_callback' => 'wp_kses_post',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'site_background',
            [
                'label'       => __('Site Background', 'saykoai'),
                'description' => __('Pick a color, gradient, or image for the site background.', 'saykoai'),
                'section'     => 'saykoai_colors_section',
                'settings'    => 'site_background',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => true,
                'show_image' => true,
                'image_settings' => [
                    'repeat'          => 'site_background_repeat',
                    'size'            => 'site_background_size',
                    'attachment'      => 'site_background_attachment',
                    'overlay_enabled' => 'site_background_overlay_enabled',
                    'overlay_color'   => 'site_background_overlay_color',
                    'background_color'=> 'site_background_base_color',
                ],
            ]
        ));

        // Additional image option settings (for the Image tab)
        $wp_customize->add_setting('site_background_repeat', [
            'default'           => 'no-repeat',
            'sanitize_callback' => function($v){ $allowed=['no-repeat','repeat','repeat-x','repeat-y']; return in_array($v,$allowed,true)?$v:'no-repeat'; },
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('site_background_size', [
            'default'           => 'cover',
            'sanitize_callback' => function($v){ $allowed=['auto','cover','contain']; return in_array($v,$allowed,true)?$v:'cover'; },
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('site_background_attachment', [
            'default'           => 'scroll',
            'sanitize_callback' => function($v){ $allowed=['scroll','fixed','inherit']; return in_array($v,$allowed,true)?$v:'scroll'; },
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('site_background_overlay_enabled', [
            'default'           => false,
            'sanitize_callback' => 'rest_sanitize_boolean',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('site_background_overlay_color', [
            'default'           => 'rgba(0,0,0,0.4)',
            'sanitize_callback' => 'wp_kses_post',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('site_background_base_color', [
            'default'           => '#000000',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

    }

}