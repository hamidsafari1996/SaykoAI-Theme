<?php
/**
 * Header Customizer Settings
 *
 * @package SaykoAI
 */

/**
 * Header Customizer Class
 */
class SaykoAI_Header_Customizer {
    /**
     * Constructor
     *
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    public function __construct($wp_customize) {
        $this->register_header_settings($wp_customize);

        if ( isset( $wp_customize->selective_refresh ) ) {
            $wp_customize->selective_refresh->add_partial( 'saykoai_active_header_layout', array(
                'selector' => '#sa-masthead',
                'render_callback' => function() {
                    ob_start();
                    saykoai_header();
                    return ob_get_clean();
                },
            ) );
        }
    }

    /**
     * Register header settings
     *
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    private function register_header_settings($wp_customize) {
        // Header Section
        $wp_customize->add_section('header_section', array(
            'title'    => __('Header', 'saykoai'),
            'priority' => 3, // After General section
        ));
        // Add Tabs Control
        $wp_customize->add_setting('header_tabs', array(
            'default' => 'general',
            'sanitize_callback' => 'saykoai_sanitize_select',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_React_Tabs_Control(
            $wp_customize,
            'header_tabs',
            array(
                'label' => __('Header Settings', 'saykoai'),
                'description' => __('Customize button appearance and behavior.', 'saykoai'),
                'section' => 'header_section',
                'tabs' => array(
                    'general' => array(
                        'title' => __('General', 'saykoai'),
                        'description' => __('General header settings and behavior.', 'saykoai'),
                    ),
                    'design' => array(
                        'title' => __('Design', 'saykoai'),
                        'description' => __('Visual design and styling options.', 'saykoai'),
                    ),
                ),
                'active_tab' => 'general',
            )
        ));
        // ===========================================
        // GENERAL TAB
        // ===========================================

        // Header Builder Button
        $wp_customize->add_setting('header_builder_button', array(
            'sanitize_callback' => '__return_empty_string',
        ));

        $wp_customize->add_control('header_builder_button', array(
            'section' => 'header_section',
            'label'   => __('Header Builder', 'saykoai'),
            'description' => sprintf(
                /* translators: %s: URL to edit header layouts */
                __( 'Design your header using Gutenberg blocks. %s', 'saykoai' ),
                '<br><a href="' . esc_url( admin_url('edit.php?post_type=saykoai_template') ) . '" class="flex justify-center items-center bg-saykoai-green hover:bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2 font-medium px-4 py-2 w-full !not-italic mt-3" target="_top">' . esc_html__('Open Header Builder', 'saykoai') . '</a>'
            ),
            'type'    => 'hidden',
        ));

        // Select specific header layout
        $wp_customize->add_setting('saykoai_active_header_layout', array(
            'default' => '',
            'transport' => 'postMessage',
            'sanitize_callback' => array('Saykoai_Select_Box_Control', 'sanitize_select_box'),
        ));

        // Build choices from existing header layouts
        $choices = array( '' => __('— Default —', 'saykoai') );
        $layouts = get_posts(array(
            'post_type'      => 'saykoai_template',
            'posts_per_page' => -1,
            'post_status'    => array('publish', 'draft'),
            'meta_key'       => 'saykoai_template_driver_type',
            'meta_value'     => 'header',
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
            'saykoai_active_header_layout',
            array(
                'label'       => __('Active Header Layout', 'saykoai'),
                'description' => __('Choose which header layout to use site-wide. Falls back to the default header if none selected.', 'saykoai'),
                'section'     => 'header_section',
                'choices'     => $choices,
            )
        ));

        // Sticky Header Toggle
        $wp_customize->add_setting('header_sticky_enabled', array(
            'default' => false,
            'transport' => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'header_sticky_enabled',
            array(
                'label'       => __('Enable Sticky Header', 'saykoai'),
                'description' => __('Make the header stick to the top when scrolling.', 'saykoai'),
                'section'     => 'header_section',
            )
        ));

        // ===========================================
        // DESIGN TAB
        // ===========================================

        // Header Background Color
        $wp_customize->add_setting('header_bg_color', [
            'default'           => '#ffffff',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'header_bg_color',
            [
                'label'       => __('Header Background Color', 'saykoai'),
                'description' => __('Set the background color for the header.', 'saykoai'),
                'section'     => 'header_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Sticky Header Background Color
        $wp_customize->add_setting('header_sticky_bg_color', [
            'default'           => '#ffffff',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'header_sticky_bg_color',
            [
                'label'       => __('Sticky Header Background Color', 'saykoai'),
                'description' => __('Set the background color for the sticky header.', 'saykoai'),
                'section'     => 'header_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Header Effects
        $wp_customize->add_setting('header_effects', array(
            'default' => 'default',
            'sanitize_callback' => 'Saykoai_Select_Box_Control::sanitize_select_box',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'header_effects',
            array(
                'label' => __('Effects', 'saykoai'),
                'description' => __('Choose the header animation effect.', 'saykoai'),
                'section' => 'header_section',
                'choices' => array(
                    'default' => __('Default', 'saykoai'),
                    'fade' => __('Fade', 'saykoai'),
                    'slide-down' => __('Slide Down', 'saykoai'),
                    'auto-hide-show' => __('Auto Hide/Show', 'saykoai'),
                ),
            )
        ));

        // Animation Speed
        $wp_customize->add_setting('header_animation_speed', array(
            'default' => 300,
            'transport' => 'postMessage',
            'sanitize_callback' => array('Saykoai_Number_Input_Control', 'sanitize_number_input'),
        ));

        $wp_customize->add_control(new Saykoai_Number_Input_Control(
            $wp_customize,
            'header_animation_speed',
            array(
                'label' => __('Animation Speed', 'saykoai'),
                'description' => __('Set the animation speed in milliseconds.', 'saykoai'),
                'section' => 'header_section',
                'min' => 0,
                'max' => 10,
                'step' => .1,
                'unit' => 'ms',
            )
        ));

        // Header Offset (Responsive)
        $wp_customize->add_setting('header_offset', array(
            'default' => json_encode([
                'desktop' => 0,
                'tablet' => 0,
                'mobile' => 0,
                '_is_responsive' => true,
            ]),
            'sanitize_callback' => array('Saykoai_Responsive_Control', 'sanitize_responsive'),
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Responsive_Control(
            $wp_customize,
            'header_offset',
            array(
                'label' => __('Offset', 'saykoai'),
                'description' => __('Set the header offset from the top.', 'saykoai'),
                'section' => 'header_section',
                'child_type' => 'slider',
                'child_options' => array(
                    'min' => -100,
                    'max' => 100,
                    'step' => 1,
                    'unit' => 'px',
                ),
            )
        ));

        // Header Visibility (Responsive Toggle Button Group)
        $wp_customize->add_setting('header_visibility', array(
            'default' => array(
                'desktop' => 'visible',
                'tablet'  => 'visible',
                'mobile'  => 'visible',
                '_is_responsive' => true
            ),
            'transport' => 'postMessage',
            'sanitize_callback' => array('Saykoai_Toggle_Button_Group_Control', 'sanitize_toggle_button_group'),
        ));

        $wp_customize->add_control(new Saykoai_Toggle_Button_Group_Control(
            $wp_customize,
            'header_visibility',
            array(
                'label'             => __('Visibility', 'saykoai'),
                'description'       => __('Control header visibility across different devices.', 'saykoai'),
                'section'           => 'header_section',
                'is_responsive'     => true,
                'show_device_selector' => true,
                'options'           => array(
                    array(
                        'value' => 'visible',
                        'label' => __('Visible', 'saykoai'),
                        'icon'  => 'eye'
                    ),
                    array(
                        'value' => 'hidden',
                        'label' => __('Hidden', 'saykoai'),
                        'icon'  => 'eye-off'
                    )
                )
            )
        ));

        // Header Border Style
        $wp_customize->add_setting('header_border_style', array(
            'default' => 'none',
            'sanitize_callback' => 'Saykoai_Select_Box_Control::sanitize_select_box',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'header_border_style',
            array(
                'label' => __('Border Style', 'saykoai'),
                'description' => __('Choose the border style for the header.', 'saykoai'),
                'section' => 'header_section',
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
        $wp_customize->add_setting('header_border_width', array(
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
            'header_border_width',
            array(
                'label' => __('Border Width', 'saykoai'),
                'description' => __('Set the border width for each side of the header.', 'saykoai'),
                'section' => 'header_section',
                'is_responsive' => true,
            )
        ));

        // Border Color
        $wp_customize->add_setting('header_border_color', [
            'default'           => '#e5e7eb',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'header_border_color',
            [
                'label'       => __('Border Color', 'saykoai'),
                'description' => __('Set the border color for the header.', 'saykoai'),
                'section'     => 'header_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Add tab classes to organize controls
        Saykoai_React_Tabs_Control::add_control_to_tab('header_builder_button', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('saykoai_active_header_layout', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('header_sticky_enabled', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('header_bg_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('header_sticky_bg_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('header_effects', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('header_animation_speed', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('header_offset', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('header_visibility', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('header_border_style', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('header_border_width', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('header_border_color', 'design');
    }
}