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

        if ( isset( $wp_customize->selective_refresh ) ) {
            $wp_customize->selective_refresh->add_partial( 'saykoai_active_footer_layout', array(
                'selector' => '#sa-colophon',
                'render_callback' => function() {
                    ob_start();
                    saykoai_footer();
                    return ob_get_clean();
                },
            ) );
        }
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

        // Footer Builder Button
        $wp_customize->add_setting('footer_builder_button', array(
            'sanitize_callback' => '__return_empty_string',
        ));

        $wp_customize->add_control('footer_builder_button', array(
            'section' => 'footer_section',
            'label'   => __('Footer Builder', 'saykoai'),
            'description' => sprintf(
                /* translators: %s: URL to edit footer layouts */
                __( 'Design your footer using Gutenberg blocks. %s', 'saykoai' ),
                '<br><a href="' . esc_url( admin_url('edit.php?post_type=saykoai_template') ) . '" class="flex justify-center items-center bg-saykoai-green hover:bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2 font-medium px-4 py-2 w-full !not-italic mt-3" target="_top">' . esc_html__('Open Footer Builder', 'saykoai') . '</a>'
            ),
            'type'    => 'hidden',
        ));

        // Select specific footer layout
        $wp_customize->add_setting('saykoai_active_footer_layout', array(
            'default' => '',
            'transport' => 'postMessage',
            'sanitize_callback' => array('Saykoai_Select_Box_Control', 'sanitize_select_box'),
        ));

        // Build choices from existing footer layouts
        $choices = array( '' => __('— Default —', 'saykoai') );
        $layouts = get_posts(array(
            'post_type'      => 'saykoai_template',
            'posts_per_page' => -1,
            'post_status'    => array('publish', 'draft'),
            'meta_key'       => 'saykoai_template_driver_type',
            'meta_value'     => 'footer',
        ));
        if ( ! is_wp_error($layouts) ) {
            foreach ($layouts as $layout) {
                // Skip null or invalid layout objects
                if ( ! $layout || ! is_object( $layout ) || ! isset( $layout->ID ) ) {
                    continue;
                }
                $choices[(string) $layout->ID] = $layout->post_title . ( 'publish' === $layout->post_status ? '' : ' (' . ucfirst($layout->post_status) . ')' );
            }
        }

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'saykoai_active_footer_layout',
            array(
                'label'       => __('Active Footer Layout', 'saykoai'),
                'description' => __('Choose which footer layout to use site-wide. Falls back to the default footer if none selected.', 'saykoai'),
                'section'     => 'footer_section',
                'choices'     => $choices,
            )
        ));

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