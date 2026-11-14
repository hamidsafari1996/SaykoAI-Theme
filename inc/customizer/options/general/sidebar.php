<?php
/**
 * Sidebar Customizer Settings (General panel)
 *
 * @package SaykoAI
 */

class SaykoAI_Sidebar_Customizer {
    public function __construct( WP_Customize_Manager $wp_customize ) {
        $this->add_sidebar_section( $wp_customize );
    }

    private function add_sidebar_section( WP_Customize_Manager $wp_customize ) {
        $wp_customize->add_section( 'saykoai_sidebar_section', array(
            'title'    => __( 'Sidebar', 'saykoai' ),
            'priority' => 5,
        ) );

        // Add Tabs Control
        $wp_customize->add_setting('sidebar_tabs', array(
            'default' => 'general',
            'sanitize_callback' => 'saykoai_sanitize_select',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_React_Tabs_Control(
            $wp_customize,
            'sidebar_tabs',
            array(
                'label' => __('Sidebar Settings', 'saykoai'),
                'description' => __('Customize sidebar appearance and behavior.', 'saykoai'),
                'section' => 'saykoai_sidebar_section',
                'tabs' => array(
                    'general' => array(
                        'title' => __('General', 'saykoai'),
                        'description' => __('General sidebar settings and behavior.', 'saykoai'),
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
        // GENERAL TAB CONTROLS
        // ===========================================

        // Sticky Sidebar Toggle
        $wp_customize->add_setting('sidebar_sticky_enabled', array(
            'default'           => false,
            'sanitize_callback' => 'wp_validate_boolean',
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'sidebar_sticky_enabled',
            array(
                'label'       => __('Sticky Sidebar', 'saykoai'),
                'description' => __('Enable sticky behavior for the sidebar.', 'saykoai'),
            'section'     => 'saykoai_sidebar_section',
            )
        ));

        // Sidebar Visibility (Responsive Toggle Button Group)
        $wp_customize->add_setting('sidebar_visibility', array(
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
            'sidebar_visibility',
            array(
                'label'             => __('Visibility', 'saykoai'),
                'description'       => __('Control sidebar visibility across different devices.', 'saykoai'),
                'section'           => 'saykoai_sidebar_section',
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

        // Mobile Sidebar Position
        $wp_customize->add_setting('sidebar_mobile_position', array(
            'default'           => json_encode(['selected' => 'top']),
            'sanitize_callback' => 'Saykoai_Svg_Radio_Button_Control::sanitize_svg_radio_button',
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Svg_Radio_Button_Control(
            $wp_customize,
            'sidebar_mobile_position',
            [
                'label'       => __('Mobile Sidebar Position', 'saykoai'),
                'description' => __('Choose where the sidebar appears on mobile devices.', 'saykoai'),
                'section'     => 'saykoai_sidebar_section',
                'columns'     => 2,
                'options'     => [
                    [
                        'value' => 'top',
                        'tooltip' => __('Top', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#D9D9D9"/>
                                    <rect x="10" y="10" width="80" height="20" rx="2" fill="#444444"/>
                                    </svg>'
                    ],
                    [
                        'value' => 'bottom',
                        'tooltip' => __('Bottom', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#D9D9D9"/>
                                    <rect x="10" y="30" width="80" height="20" rx="2" fill="#444444"/>
                                    </svg>'
                    ]
                ],
            ]
        ));

        // ===========================================
        // DESIGN TAB CONTROLS
        // ===========================================

        // Sidebar Background Color
        $wp_customize->add_setting('sidebar_bg_color', [
            'default'           => '#f8f9fa',
            'sanitize_callback' => 'wp_kses_post',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'sidebar_bg_color',
            [
                'label'       => __('Sidebar Background', 'saykoai'),
                'description' => __('Pick a color or gradient for the sidebar background.', 'saykoai'),
                'section'     => 'saykoai_sidebar_section',
                'settings'    => 'sidebar_bg_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => true,
                'show_image' => false, // Only color and gradient, no image
            ]
        ));

        // Sticky Top Offset (Responsive)
        $wp_customize->add_setting('sidebar_sticky_offset', array(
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
            'sidebar_sticky_offset',
            array(
                'label' => __('Sticky Top Offset', 'saykoai'),
                'description' => __('Set the top offset when sidebar is sticky.', 'saykoai'),
                'section' => 'saykoai_sidebar_section',
                'child_type' => 'slider',
                'child_options' => array(
                    'min' => 0,
                    'max' => 200,
                    'step' => 5,
                    'unit' => 'px',
                ),
            )
        ));

        // Border Type
        $wp_customize->add_setting('sidebar_border_type', array(
            'default'           => 'none',
            'sanitize_callback' => array('Saykoai_Select_Box_Control', 'sanitize_select_box'),
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'sidebar_border_type',
            array(
                'label'       => __('Border Type', 'saykoai'),
                'description' => __('Choose the border style for the sidebar.', 'saykoai'),
                'section'     => 'saykoai_sidebar_section',
                'choices'     => array(
                    'none'   => __('None', 'saykoai'),
                    'solid'  => __('Solid', 'saykoai'),
                    'dashed' => __('Dashed', 'saykoai'),
                    'dotted' => __('Dotted', 'saykoai'),
                    'double' => __('Double', 'saykoai'),
                ),
            )
        ));

        // Border Size
        $wp_customize->add_setting('sidebar_border_size', array(
            'default'           => 1,
            'sanitize_callback' => 'absint',
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Number_Input_Control(
            $wp_customize,
            'sidebar_border_size',
            array(
                'label'       => __('Border Size', 'saykoai'),
                'description' => __('Set the border width in pixels.', 'saykoai'),
                'section'     => 'saykoai_sidebar_section',
                'min'         => 0,
                'max'         => 20,
                'step'        => 1,
                'unit'        => 'px',
            )
        ));

        // Border Color
        $wp_customize->add_setting('sidebar_border_color', array(
            'default'           => '#e1e5e9',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'sidebar_border_color',
            array(
                'label'       => __('Border Color', 'saykoai'),
                'description' => __('Choose the border color for the sidebar.', 'saykoai'),
                'section'     => 'saykoai_sidebar_section',
                'settings'    => 'sidebar_border_color',
                'size'        => 40,
                'show_label'  => true,
                'show_description' => true,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'show_opacity' => true,
                'show_color_code' => true,
                'show_swatches' => true,
                'show_gradients' => false, // Only solid colors for border
                'show_image' => false,
            )
        ));

        // Border Radius
        $wp_customize->add_setting('sidebar_border_radius', array(
            'default'           => json_encode(array(
                'desktop' => array(
                    'top' => 0,
                    'right' => 0,
                    'bottom' => 0,
                    'left' => 0,
                    'unit' => 'px'
                ),
                'tablet' => array(
                    'top' => 0,
                    'right' => 0,
                    'bottom' => 0,
                    'left' => 0,
                    'unit' => 'px'
                ),
                'mobile' => array(
                    'top' => 0,
                    'right' => 0,
                    'bottom' => 0,
                    'left' => 0,
                    'unit' => 'px'
                ),
                '_is_responsive' => true
            )),
            'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'sidebar_border_radius',
            array(
                'label'       => __('Border Radius', 'saykoai'),
                'description' => __('Set the border radius for the sidebar.', 'saykoai'),
                'section'     => 'saykoai_sidebar_section',
                'is_responsive' => true,
                'show_device_selector' => true,
                'child_options' => array(
                    'min' => 0,
                    'max' => 50,
                    'step' => 1,
                    'unit' => 'px',
                ),
            )
        ));

        // Add tab classes to organize controls
        Saykoai_React_Tabs_Control::add_control_to_tab('sidebar_position', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('sidebar_sticky_enabled', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('sidebar_visibility', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('sidebar_mobile_position', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('sidebar_bg_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('sidebar_sticky_offset', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('sidebar_border_type', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('sidebar_border_size', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('sidebar_border_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('sidebar_border_radius', 'design');
    }
} 