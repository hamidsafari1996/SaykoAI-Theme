<?php
/**
 * Pages Customizer Settings (Post Types panel)
 *
 * @package SaykoAI
 */

class SaykoAI_Pages_Customizer {
    public function __construct( WP_Customize_Manager $wp_customize ) {
        $this->register_pages_settings( $wp_customize );
    }

    private function register_pages_settings( WP_Customize_Manager $wp_customize ) {
        // Pages Section
        $wp_customize->add_section( 'saykoai_pages_section', array(
            'title'       => __( 'Pages', 'saykoai' ),
            'description' => __( 'Layout and styling for static pages (the Page post type). Does not affect archives or the blog listing.', 'saykoai' ),
            'priority'    => 55, // After Categories section
        ) );

        // Add Pages Tabs Control
        $wp_customize->add_setting('pages_tabs', array(
            'default' => 'general',
            'sanitize_callback' => 'saykoai_sanitize_select',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_React_Tabs_Control(
            $wp_customize,
            'pages_tabs',
            array(
                'label' => __('Pages Settings', 'saykoai'),
                'description' => __('Customize page appearance and layout.', 'saykoai'),
                'section' => 'saykoai_pages_section',
                'tabs' => array(
                    'general' => array(
                        'title' => __('General', 'saykoai'),
                        'description' => __('General page display settings.', 'saykoai'),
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

        // Show Page Title Toggle
        $wp_customize->add_setting('pages_show_title', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'pages_show_title',
            array(
                'label'       => __('Show Page Title', 'saykoai'),
                'description' => __('Display the page title on pages.', 'saykoai'),
                'section'     => 'saykoai_pages_section',
            )
        ));

        // Page Layout (SVG Radio with 4 designs)
        $wp_customize->add_setting('pages_layout', array(
            'default'           => json_encode(['selected' => 'wide']),
            'sanitize_callback' => 'Saykoai_Svg_Radio_Button_Control::sanitize_svg_radio_button',
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Svg_Radio_Button_Control(
            $wp_customize,
            'pages_layout',
            [
                'label'       => __('Page Layout', 'saykoai'),
                'description' => __('Choose how to display pages.', 'saykoai'),
                'section'     => 'saykoai_pages_section',
                'columns'     => 2,
                'options'     => [
                    [
                        'value' => 'narrow',
                        'tooltip' => __('Narrow (678px)', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#F3F4F6"/>
                                    <rect x="25" y="10" width="50" height="40" rx="2" fill="#374151"/>
                                    </svg>'
                    ],
                    [
                        'value' => 'wide',
                        'tooltip' => __('Wide 100%', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#F3F4F6"/>
                                    <rect x="10" y="10" width="80" height="40" rx="2" fill="#374151"/>
                                    </svg>'
                    ],
                    [
                        'value' => 'right-sidebar',
                        'tooltip' => __('Right Sidebar', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#F3F4F6"/>
                                    <rect x="10" y="10" width="55" height="40" rx="2" fill="#374151"/>
                                    <rect x="70" y="10" width="20" height="40" rx="2" fill="#6B7280"/>
                                    </svg>'
                    ],
                    [
                        'value' => 'left-sidebar',
                        'tooltip' => __('Left Sidebar', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#F3F4F6"/>
                                    <rect x="10" y="10" width="20" height="40" rx="2" fill="#6B7280"/>
                                    <rect x="35" y="10" width="55" height="40" rx="2" fill="#374151"/>
                                    </svg>'
                    ]
                ],
            ]
        ));

        // Show Page Image Toggle
        $wp_customize->add_setting('pages_show_image', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'pages_show_image',
            array(
                'label'       => __('Show Page Image', 'saykoai'),
                'description' => __('Display the featured image on pages.', 'saykoai'),
                'section'     => 'saykoai_pages_section',
            )
        ));

        // ===========================================
        // DESIGN TAB
        // ===========================================

        // Page Title Color
        $wp_customize->add_setting('pages_title_color', [
            'default'           => '#1f2937',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'pages_title_color',
            [
                'label'       => __('Page Title Color', 'saykoai'),
                'description' => __('Set the color for page titles.', 'saykoai'),
                'section'     => 'saykoai_pages_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Page Background Color
        $wp_customize->add_setting('pages_background_color', [
            'default'           => '#ffffff',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'pages_background_color',
            [
                'label'       => __('Page Background Color', 'saykoai'),
                'description' => __('Set the background color for pages.', 'saykoai'),
                'section'     => 'saykoai_pages_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Page Content Spacing
        $wp_customize->add_setting('pages_content_spacing', array(
            'default' => json_encode([
                'desktop' => ['top' => 40, 'right' => 40, 'bottom' => 40, 'left' => 40, 'unit' => 'px'],
                'tablet' => ['top' => 30, 'right' => 30, 'bottom' => 30, 'left' => 30, 'unit' => 'px'],
                'mobile' => ['top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20, 'unit' => 'px'],
                '_is_responsive' => true,
            ]),
            'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'pages_content_spacing',
            array(
                'label' => __('Content Spacing', 'saykoai'),
                'description' => __('Set the spacing around the page content.', 'saykoai'),
                'section' => 'saykoai_pages_section',
                'is_responsive' => true,
            )
        ));

        // Page Border Radius (Responsive Spacing)
        $wp_customize->add_setting('pages_border_radius', array(
            'default' => json_encode([
                'desktop' => ['top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px'],
                'tablet' => ['top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px'],
                'mobile' => ['top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px'],
                '_is_responsive' => true,
            ]),
            'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'pages_border_radius',
            array(
                'label' => __('Border Radius', 'saykoai'),
                'description' => __('Set the border radius for page content area.', 'saykoai'),
                'section' => 'saykoai_pages_section',
                'is_responsive' => true,
            )
        ));

        // Add tab classes to organize controls
        Saykoai_React_Tabs_Control::add_control_to_tab('pages_show_title', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('pages_layout', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('pages_show_image', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('pages_title_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('pages_background_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('pages_content_spacing', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('pages_border_radius', 'design');
    }
}