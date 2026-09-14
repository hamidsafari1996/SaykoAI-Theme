<?php
/**
 * Single Post Customizer Settings (Post Types panel)
 *
 * @package SaykoAI
 */

class SaykoAI_Single_Post_Customizer {
    public function __construct( WP_Customize_Manager $wp_customize ) {
        $this->register_single_post_settings( $wp_customize );
        
        // Add selective refresh for single post layout
        if ( isset( $wp_customize->selective_refresh ) ) {
            $wp_customize->selective_refresh->add_partial( 'saykoai_active_single_post_layout', array(
                'selector' => '.single-post',
                'render_callback' => function() {
                    ob_start();
                    // You can add your single post render callback here
                    return ob_get_clean();
                },
            ) );
        }
    }

    private function register_single_post_settings( WP_Customize_Manager $wp_customize ) {
        $wp_customize->add_section( 'saykoai_single_post_section', array(
            'title'    => __( 'Single Post', 'saykoai' ),
            // placed under Post Type title
            'priority' => 53,
        ) );

        // Add Tabs Control
        $wp_customize->add_setting('single_post_tabs', array(
            'default' => 'general',
            'sanitize_callback' => 'saykoai_sanitize_select',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_React_Tabs_Control(
            $wp_customize,
            'single_post_tabs',
            array(
                'label' => __('Single Post Settings', 'saykoai'),
                'description' => __('Customize single post appearance and behavior.', 'saykoai'),
                'section' => 'saykoai_single_post_section',
                'tabs' => array(
                    'general' => array(
                        'title' => __('General', 'saykoai'),
                        'description' => __('General single post settings and layout.', 'saykoai'),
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

        // Single Post Builder Button
        $wp_customize->add_setting('single_post_builder_button', array(
            'sanitize_callback' => '__return_empty_string',
        ));

        $wp_customize->add_control('single_post_builder_button', array(
            'section' => 'saykoai_single_post_section',
            'label'   => __('Single Post Builder', 'saykoai'),
            'description' => sprintf(
                /* translators: %s: URL to edit single post layouts */
                __( 'Design your single post layout using Gutenberg blocks. %s', 'saykoai' ),
                '<br><a href="' . esc_url( admin_url('edit.php?post_type=saykoai_template') ) . '" class="flex justify-center items-center bg-saykoai-green hover:bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2 font-medium px-4 py-2 w-full !not-italic mt-3" target="_top">' . esc_html__('Open Single Post Builder', 'saykoai') . '</a>'
            ),
            'type'    => 'hidden',
        ));

        // Active Single Post Layout
        $wp_customize->add_setting( 'saykoai_active_single_post_layout', array(
            'default'           => '',
            'transport'         => 'postMessage',
            'sanitize_callback' => array('Saykoai_Select_Box_Control', 'sanitize_select_box'),
        ) );

        $choices = array( '' => __( '— Default —', 'saykoai' ) );
        $layouts = get_posts( array(
            'post_type'      => 'saykoai_template',
            'posts_per_page' => -1,
            'post_status'    => array( 'publish', 'draft' ),
            'meta_key'       => 'saykoai_template_driver_type',
            'meta_value'     => 'single_post',
        ) );
        if ( ! is_wp_error( $layouts ) ) {
            foreach ( $layouts as $layout ) {
                // Skip null or invalid layout objects
                if ( ! $layout || ! is_object( $layout ) || ! isset( $layout->ID ) ) {
                    continue;
                }
                $choices[ (string) $layout->ID ] = $layout->post_title . ( 'publish' === $layout->post_status ? '' : ' (' . ucfirst( $layout->post_status ) . ')' );
            }
        }

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'saykoai_active_single_post_layout',
            array(
                'label'       => __( 'Active Single Post Layout', 'saykoai' ),
                'description' => __( 'Choose which single post layout to use. Falls back to the default layout if none selected.', 'saykoai' ),
                'section'     => 'saykoai_single_post_section',
                'choices'     => $choices,
            )
        ));

        // Post Title Display Toggle
        $wp_customize->add_setting('single_post_show_title', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'single_post_show_title',
            array(
                'label'       => __('Show Post Title', 'saykoai'),
                'description' => __('Display the post title on single post pages.', 'saykoai'),
                'section'     => 'saykoai_single_post_section',
            )
        ));

        // Post Description / Excerpt Display Toggle
        $wp_customize->add_setting('single_post_show_excerpt', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'single_post_show_excerpt',
            array(
                'label'       => __('Show Post Description', 'saykoai'),
                'description' => __('Display the post excerpt or short description below the title on single post pages.', 'saykoai'),
                'section'     => 'saykoai_single_post_section',
            )
        ));

        // Comments enabled by default for new posts
        $wp_customize->add_setting(
            'single_post_comments_enabled',
            array(
                'default'           => true,
                'sanitize_callback' => 'Saykoai_Switch_Control::sanitize_switch',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Switch_Control(
                $wp_customize,
                'single_post_comments_enabled',
                array(
                    'label'       => __( 'Comments on posts', 'saykoai' ),
                    'description' => __( 'When enabled, posts allow comments on the site and new posts default to comments on. When disabled, comments are turned off for all posts (including existing ones).', 'saykoai' ),
                    'section'     => 'saykoai_single_post_section',
                )
            )
        );

        // Single Post Layout (Width and Sidebar)
        $single_post_layout_default = function_exists( 'saykoai_get_single_post_layout_default_json' )
            ? saykoai_get_single_post_layout_default_json()
            : wp_json_encode( array( 'selected' => 'narrow' ) );

        $wp_customize->add_setting('single_post_layout', array(
            'default'           => $single_post_layout_default,
            'sanitize_callback' => 'Saykoai_Svg_Radio_Button_Control::sanitize_svg_radio_button',
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Svg_Radio_Button_Control(
            $wp_customize,
            'single_post_layout',
            [
                'label'       => __('Post Layout', 'saykoai'),
                'description' => __('Choose the layout for single post pages.', 'saykoai'),
                'section'     => 'saykoai_single_post_section',
                'columns'     => 2,
                'default'     => array( 'selected' => 'narrow' ),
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

        // ===========================================
        // DESIGN TAB
        // ===========================================

        // Post Title Color
        $wp_customize->add_setting('single_post_title_color', [
            'default'           => '#1f2937',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'single_post_title_color',
            [
                'label'       => __('Post Title Color', 'saykoai'),
                'description' => __('Set the color for the post title.', 'saykoai'),
                'section'     => 'saykoai_single_post_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Content Spacing
        $wp_customize->add_setting('single_post_content_spacing', array(
            'default' => json_encode([
                'desktop' => ['top' => 20, 'right' => 0, 'bottom' => 20, 'left' => 0, 'unit' => 'px'],
                'tablet' => ['top' => 20, 'right' => 0, 'bottom' => 20, 'left' => 0, 'unit' => 'px'],
                'mobile' => ['top' => 20, 'right' => 0, 'bottom' => 20, 'left' => 0, 'unit' => 'px'],
                '_is_responsive' => true,
            ]),
            'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'single_post_content_spacing',
            array(
                'label' => __('Content Spacing', 'saykoai'),
                'description' => __('Set the spacing around the post content.', 'saykoai'),
                'section' => 'saykoai_single_post_section',
                'is_responsive' => true,
            )
        ));

        // Add tab classes to organize controls
        Saykoai_React_Tabs_Control::add_control_to_tab('single_post_builder_button', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('saykoai_active_single_post_layout', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('single_post_show_title', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('single_post_show_excerpt', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('single_post_comments_enabled', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('single_post_layout', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('single_post_title_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('single_post_content_spacing', 'design');
    }
} 