<?php
/**
 * LLM > Single Chat-like settings (priority 13 under LLM)
 * Mirrors Single Chat controls but scoped to LLM usage.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SaykoAI_LLM_Single_Chat_Customizer {
    public function __construct( WP_Customize_Manager $wp_customize ) {
        $this->register_settings( $wp_customize );

        // Add selective refresh for single chat layout
        if ( isset( $wp_customize->selective_refresh ) ) {
            $wp_customize->selective_refresh->add_partial( 'saykoai_active_single_post_layout', array(
                'selector' => '.single-chat',
                'render_callback' => function() {
                    ob_start();
                    // You can add your single chat render callback here
                    return ob_get_clean();
                },
            ) );
            
            // Add selective refresh for single chat header
            $wp_customize->selective_refresh->add_partial( 'llm_single_chat_header', array(
                'selector' => '#sa-masthead',
                'render_callback' => function() {
                    ob_start();
                    saykoai_header();
                    return ob_get_clean();
                },
            ) );
            
            // Add selective refresh for single chat footer
            $wp_customize->selective_refresh->add_partial( 'llm_single_chat_footer', array(
                'selector' => '#sa-colophon',
                'render_callback' => function() {
                    ob_start();
                    saykoai_footer();
                    return ob_get_clean();
                },
            ) );
        }
    }

    private function register_settings( WP_Customize_Manager $wp_customize ) {
        // Section under LLM title
        $wp_customize->add_section( 'saykoai_llm_single_chat_section', array(
            'title'    => __( 'LLM Single Chat', 'saykoai' ),
            // placed under LLM title
            'priority' => 13,
        ) );

        // Tabs
        $wp_customize->add_setting('llm_single_chat_tabs', array(
            'default' => 'general',
            'sanitize_callback' => 'saykoai_sanitize_select',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_React_Tabs_Control(
            $wp_customize,
            'llm_single_chat_tabs',
            array(
                'label' => __('LLM Single Chat Settings', 'saykoai'),
                'description' => __('Customize LLM-related chat settings and layout.', 'saykoai'),
                'section' => 'saykoai_llm_single_chat_section',
                'tabs' => array(
                    'general' => array(
                        'title' => __('General', 'saykoai'),
                        'description' => __('General settings and layout.', 'saykoai'),
                    ),
                    'design' => array(
                        'title' => __('Design', 'saykoai'),
                        'description' => __('Visual design and styling options.', 'saykoai'),
                    ),
                ),
                'active_tab' => 'general',
            )
        ));

        // GENERAL
        $wp_customize->add_setting('llm_single_chat_builder_button', array(
            'sanitize_callback' => '__return_empty_string',
        ));

        $wp_customize->add_control('llm_single_chat_builder_button', array(
            'section' => 'saykoai_llm_single_chat_section',
            'label'   => __('Single Chat Builder', 'saykoai'),
            'description' => sprintf(
                /* translators: %s: URL to edit single chat layouts */
                __( 'Design your single chat layout using Gutenberg blocks. %s', 'saykoai' ),
                '<br><a href="' . esc_url( admin_url('edit.php?post_type=saykoai_template') ) . '" class="flex justify-center items-center bg-saykoai-green hover:bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2 font-medium px-4 py-2 w-full !not-italic mt-3" target="_top">' . esc_html__('Open Single Chat Builder', 'saykoai') . '</a>'
            ),
            'type'    => 'hidden',
        ));

        // Active Single Chat Layout
        $wp_customize->add_setting( 'saykoai_active_single_chat_layout', array(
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
            'meta_value'     => 'single_chat',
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
            'saykoai_active_single_chat_layout',
            array(
                'label'       => __( 'Active Single Chat Layout', 'saykoai' ),
                'description' => __( 'Choose which single chat layout to use. Falls back to the default layout if none selected.', 'saykoai' ),
                'section'     => 'saykoai_llm_single_chat_section',
                'choices'     => $choices,
            )
        ));

        $wp_customize->add_setting('llm_single_chat_show_title', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'llm_single_chat_show_title',
            array(
                'label'       => __('Show Chat Title', 'saykoai'),
                'description' => __('Display the title in LLM single chat context.', 'saykoai'),
                'section'     => 'saykoai_llm_single_chat_section',
            )
        ));

        $wp_customize->add_setting('llm_single_chat_layout', array(
            'default'           => json_encode(['selected' => 'wide']),
            'sanitize_callback' => 'Saykoai_Svg_Radio_Button_Control::sanitize_svg_radio_button',
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Svg_Radio_Button_Control(
            $wp_customize,
            'llm_single_chat_layout',
            [
                'label'       => __('Chat Layout', 'saykoai'),
                'description' => __('Choose the layout.', 'saykoai'),
                'section'     => 'saykoai_llm_single_chat_section',
                'columns'     => 3,
                'options'     => [
                    [
                        'value' => 'narrow',
                        'tooltip' => __('Narrow (678px)', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="60" rx="4" fill="#F3F4F6"/><rect x="25" y="10" width="50" height="40" rx="2" fill="#374151"/></svg>'
                    ],
                    [
                        'value' => 'wide',
                        'tooltip' => __('Wide (container max-width)', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="60" rx="4" fill="#F3F4F6"/><rect x="10" y="10" width="80" height="40" rx="2" fill="#374151"/></svg>'
                    ],
                    [
                        'value' => 'none',
                        'tooltip' => __('Full width (no max-width)', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="60" rx="4" fill="#F3F4F6"/><rect x="2" y="10" width="96" height="40" rx="2" fill="#374151"/></svg>'
                    ],
                ],
            ]
        ));

        // Separator for Header/Footer section (with top border)
        $wp_customize->add_setting('llm_single_chat_header_footer_separator', array(
            'sanitize_callback' => '__return_empty_string',
        ));

        $wp_customize->add_control(new Saykoai_Section_Separator_Control(
            $wp_customize,
            'llm_single_chat_header_footer_separator',
            array(
                'section' => 'saykoai_llm_single_chat_section',
                'label'   => '',
                'input_attrs' => array(
                    'border_top' => true,
                ),
            )
        ));

        // Header Selection for Single Chat Pages
        $wp_customize->add_setting( 'llm_single_chat_header', array(
            'default'           => '',
            'transport'         => 'postMessage',
            'sanitize_callback' => array('Saykoai_Select_Box_Control', 'sanitize_select_box'),
        ) );

        $header_choices = array( '' => __( '— Default —', 'saykoai' ) );
        $headers = get_posts( array(
            'post_type'      => 'saykoai_template',
            'posts_per_page' => -1,
            'post_status'    => array( 'publish', 'draft' ),
            'meta_key'       => 'saykoai_template_driver_type',
            'meta_value'     => 'header',
        ) );
        if ( ! is_wp_error( $headers ) ) {
            foreach ( $headers as $header ) {
                // Skip null or invalid header objects
                if ( ! $header || ! is_object( $header ) || ! isset( $header->ID ) ) {
                    continue;
                }
                $header_choices[ (string) $header->ID ] = $header->post_title . ( 'publish' === $header->post_status ? '' : ' (' . ucfirst( $header->post_status ) . ')' );
            }
        }

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'llm_single_chat_header',
            array(
                'label'       => __( 'Header for Single Chat Pages', 'saykoai' ),
                'description' => __( 'Select a custom header for single chat pages. If "Default" is selected, the header from Header settings will be used.', 'saykoai' ),
                'section'     => 'saykoai_llm_single_chat_section',
                'choices'     => $header_choices,
            )
        ));

        // Footer Selection for Single Chat Pages
        $wp_customize->add_setting( 'llm_single_chat_footer', array(
            'default'           => '',
            'transport'         => 'postMessage',
            'sanitize_callback' => array('Saykoai_Select_Box_Control', 'sanitize_select_box'),
        ) );

        $footer_choices = array( '' => __( '— Default —', 'saykoai' ) );
        $footers = get_posts( array(
            'post_type'      => 'saykoai_template',
            'posts_per_page' => -1,
            'post_status'    => array( 'publish', 'draft' ),
            'meta_key'       => 'saykoai_template_driver_type',
            'meta_value'     => 'footer',
        ) );
        if ( ! is_wp_error( $footers ) ) {
            foreach ( $footers as $footer ) {
                // Skip null or invalid footer objects
                if ( ! $footer || ! is_object( $footer ) || ! isset( $footer->ID ) ) {
                    continue;
                }
                $footer_choices[ (string) $footer->ID ] = $footer->post_title . ( 'publish' === $footer->post_status ? '' : ' (' . ucfirst( $footer->post_status ) . ')' );
            }
        }

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'llm_single_chat_footer',
            array(
                'label'       => __( 'Footer for Single Chat Pages', 'saykoai' ),
                'description' => __( 'Select a custom footer for single chat pages. If "Default" is selected, the footer from Footer settings will be used.', 'saykoai' ),
                'section'     => 'saykoai_llm_single_chat_section',
                'choices'     => $footer_choices,
            )
        ));

        // DESIGN
        $wp_customize->add_setting('llm_single_chat_title_color', [
            'default'           => '#1f2937',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'llm_single_chat_title_color',
            [
                'label'       => __('Chat Title Color', 'saykoai'),
                'description' => __('Set the color for the title.', 'saykoai'),
                'section'     => 'saykoai_llm_single_chat_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Map controls to tabs
        if ( class_exists('Saykoai_React_Tabs_Control') ) {
            Saykoai_React_Tabs_Control::add_control_to_tab('llm_single_chat_builder_button', 'general');
            Saykoai_React_Tabs_Control::add_control_to_tab('saykoai_active_single_chat_layout', 'general');
            Saykoai_React_Tabs_Control::add_control_to_tab('llm_single_chat_show_title', 'general');
            Saykoai_React_Tabs_Control::add_control_to_tab('llm_single_chat_layout', 'general');
            Saykoai_React_Tabs_Control::add_control_to_tab('llm_single_chat_header_footer_separator', 'general');
            Saykoai_React_Tabs_Control::add_control_to_tab('llm_single_chat_header', 'general');
            Saykoai_React_Tabs_Control::add_control_to_tab('llm_single_chat_footer', 'general');
            Saykoai_React_Tabs_Control::add_control_to_tab('llm_single_chat_title_color', 'design');
        }
    }
}


