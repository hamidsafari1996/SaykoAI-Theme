<?php
/**
 * Footer Customizer Settings
 *
 * @package SaykoAI
 */

/**
 * Footer Customizer Class
 */
class SaykoAI_Footer_Customizer {
    /**
     * Constructor
     *
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    public function __construct($wp_customize) {
        $this->register_footer_settings($wp_customize);
    }

    /**
     * Register footer settings
     *
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    private function register_footer_settings($wp_customize) {
        $wp_customize->add_section( 'footer_section', array(
            'title'    => __( 'Footer', 'saykoai' ),
            'priority' => 4,
        ) );

        // Footer Background - single color button with tabs (Color | Gradient | Image)
        $wp_customize->add_setting('footer_bg_color', [
            'default'           => '#f8f9fa',
            'sanitize_callback' => 'wp_kses_post',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'footer_bg_color',
            [
                'label'       => __('Footer Background', 'saykoai'),
                'description' => __('Pick a color, gradient, or image for the footer background.', 'saykoai'),
                'section'     => 'footer_section',
                'settings'    => 'footer_bg_color',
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
                    'repeat'          => 'footer_bg_repeat',
                    'size'            => 'footer_bg_size',
                    'attachment'      => 'footer_bg_attachment',
                    'overlay_enabled' => 'footer_bg_overlay_enabled',
                    'overlay_color'   => 'footer_bg_overlay_color',
                    'background_color'=> 'footer_bg_base_color',
                ],
            ]
        ));

        // Additional image option settings (for the Image tab)
        $wp_customize->add_setting('footer_bg_repeat', [
            'default'           => 'no-repeat',
            'sanitize_callback' => function($v){ $allowed=['no-repeat','repeat','repeat-x','repeat-y']; return in_array($v,$allowed,true)?$v:'no-repeat'; },
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('footer_bg_size', [
            'default'           => 'cover',
            'sanitize_callback' => function($v){ $allowed=['auto','cover','contain']; return in_array($v,$allowed,true)?$v:'cover'; },
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('footer_bg_attachment', [
            'default'           => 'scroll',
            'sanitize_callback' => function($v){ $allowed=['scroll','fixed','inherit']; return in_array($v,$allowed,true)?$v:'scroll'; },
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('footer_bg_overlay_enabled', [
            'default'           => false,
            'sanitize_callback' => 'rest_sanitize_boolean',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('footer_bg_overlay_color', [
            'default'           => 'rgba(0,0,0,0.4)',
            'sanitize_callback' => 'wp_kses_post',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('footer_bg_base_color', [
            'default'           => '#000000',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        // Footer Border Style
        $wp_customize->add_setting('footer_border_style', array(
            'default' => 'none',
            'sanitize_callback' => 'Saykoai_Select_Box_Control::sanitize_select_box',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'footer_border_style',
            array(
                'label' => __('Border Style', 'saykoai'),
                'description' => __('Choose the border style for the footer.', 'saykoai'),
                'section' => 'footer_section',
                'choices' => array(
                    'none' => __('None', 'saykoai'),
                    'solid' => __('Solid', 'saykoai'),
                    'dashed' => __('Dashed', 'saykoai'),
                    'dotted' => __('Dotted', 'saykoai'),
                    'double' => __('Double', 'saykoai'),
                    'groove' => __('Groove', 'saykoai'),
                    'ridge' => __('Ridge', 'saykoai'),
                    'inset' => __('Inset', 'saykoai'),
                    'outset' => __('Outset', 'saykoai'),
                ),
            )
        ));

        // Border Width (Spacing Control)
        $wp_customize->add_setting('footer_border_width', array(
            'default' => wp_json_encode(array(
                'desktop' => array('top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px'),
                'tablet' => array('top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px'),
                'mobile' => array('top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px'),
                '_is_responsive' => true,
            )),
            'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'footer_border_width',
            array(
                'label' => __('Border Width', 'saykoai'),
                'description' => __('Set the border width for each side of the footer.', 'saykoai'),
                'section' => 'footer_section',
                'is_responsive' => true,
            )
        ));

        // Border Color
        $wp_customize->add_setting('footer_border_color', [
            'default'           => '#e5e7eb',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'footer_border_color',
            [
                'label'       => __('Border Color', 'saykoai'),
                'description' => __('Set the border color for the footer.', 'saykoai'),
                'section'     => 'footer_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));
    }
}