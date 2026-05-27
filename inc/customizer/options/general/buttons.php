<?php
/**
 * Buttons Section (General > Buttons)
 *
 * @package SaykoAI
 */

class SaykoAI_Buttons_Customizer {
    public function __construct( $wp_customize ) {
        $this->register_section( $wp_customize );
    }

    private function register_section( $wp_customize ) {
        // Add Buttons section under General Panel
        $wp_customize->add_section( 'saykoai_buttons_section', [
            'title'    => __( 'Buttons', 'saykoai' ),
            'priority' => 15,
            'panel'    => 'saykoai_general_panel',
        ] );

        // Add Tabs Control
        $wp_customize->add_setting('button_tabs', array(
            'default' => 'general',
            'sanitize_callback' => 'saykoai_sanitize_select',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_React_Tabs_Control(
            $wp_customize,
            'button_tabs',
            array(
                'label' => __('Button Settings', 'saykoai'),
                'description' => __('Customize button appearance and behavior.', 'saykoai'),
                'section' => 'saykoai_buttons_section',
                'tabs' => array(
                    'general' => array(
                        'title' => __('General', 'saykoai'),
                        'icon' => 'dashicons-admin-generic',
                        'description' => __('General button settings and behavior.', 'saykoai'),
                    ),
                    'design' => array(
                        'title' => __('Design', 'saykoai'),
                        'icon' => 'dashicons-art',
                        'description' => __('Visual design and styling options.', 'saykoai'),
                    ),
                ),
                'active_tab' => 'general',
            )
        ));

        // ===== GENERAL TAB CONTROLS =====

        // Min Height (Responsive Slider)
        $wp_customize->add_setting('button_min_height', array(
            'default' => json_encode([
                'desktop' => 40,
                'tablet' => 40,
                'mobile' => 36,
                '_is_responsive' => true,
            ]),
            'sanitize_callback' => array('Saykoai_Responsive_Control', 'sanitize_responsive'),
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Responsive_Control(
            $wp_customize,
            'button_min_height',
            array(
                'label' => __('Min Height', 'saykoai'),
                'description' => __('Set the minimum height for buttons.', 'saykoai'),
            'section' => 'saykoai_buttons_section',
                'child_type' => 'slider',
                'child_options' => array(
                    'min' => 20,
                    'max' => 100,
                    'step' => 1,
                    'unit' => 'px',
                ),
            )
        ));

        // Hover Effect Switch
        $wp_customize->add_setting('button_hover_effect', array(
            'default' => true,
            'sanitize_callback' => 'Saykoai_Switch_Control::sanitize_switch',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'button_hover_effect',
            array(
                'label' => __('Hover Effect', 'saykoai'),
                'description' => __('Enable hover effects for buttons.', 'saykoai'),
                'section' => 'saykoai_buttons_section',
            )
        ));

        // ===== DESIGN TAB CONTROLS =====

        // Font Color (Color Button Pair)
        $wp_customize->add_setting('button_font_color', [
            'default'           => '#ffffff',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('button_font_hover_color', [
            'default'           => '#ffffff',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'button_font_color_pair',
                [
                    'label'       => __('Font Color', 'saykoai'),
                    'description' => __('Set the normal and hover colors for button text.', 'saykoai'),
                    'section'     => 'saykoai_buttons_section',
                    'settings'    => [
                        'first'  => 'button_font_color',
                        'second' => 'button_font_hover_color',
                    ],
                    'first_label'  => __('Normal', 'saykoai'),
                    'second_label' => __('Hover', 'saykoai'),
                    'size'         => 26,
                    'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                    'default_gradients' => [],
                ]
            )
        );

        // Background Color (Color Button Pair)
        $wp_customize->add_setting('button_bg_color', [
            'default'           => '#0073aa',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('button_bg_hover_color', [
            'default'           => '#005177',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'button_bg_color_pair',
                [
                    'label'       => __('Background Color', 'saykoai'),
                    'description' => __('Set the normal and hover colors for button background.', 'saykoai'),
                    'section'     => 'saykoai_buttons_section',
                    'settings'    => [
                        'first'  => 'button_bg_color',
                        'second' => 'button_bg_hover_color',
                    ],
                    'first_label'  => __('Normal', 'saykoai'),
                    'second_label' => __('Hover', 'saykoai'),
                    'size'         => 26,
                    'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                    'default_gradients' => [],
                ]
            )
        );

        // Border Style Select
        $wp_customize->add_setting('button_border_style', array(
            'default' => 'solid',
            'sanitize_callback' => 'Saykoai_Select_Box_Control::sanitize_select_box',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'button_border_style',
            array(
                'label' => __('Border Style', 'saykoai'),
                'description' => __('Choose the border style for buttons.', 'saykoai'),
            'section' => 'saykoai_buttons_section',
            'choices' => array(
                    'none' => __('None', 'saykoai'),
                    'solid' => __('Solid', 'saykoai'),
                    'dashed' => __('Dashed', 'saykoai'),
                    'dotted' => __('Dotted', 'saykoai'),
                ),
            )
        ));

        // Border Width (Number Input) - Only shows when border style is not 'none'
        $wp_customize->add_setting('button_border_width', array(
            'default' => 1,
            'transport' => 'postMessage',
            'sanitize_callback' => array('Saykoai_Number_Input_Control', 'sanitize_number_input'),
        ));

        $wp_customize->add_control(new Saykoai_Number_Input_Control(
            $wp_customize,
            'button_border_width',
            array(
                'label' => __('Border Width', 'saykoai'),
                'description' => __('Set the border width for buttons.', 'saykoai'),
                'section' => 'saykoai_buttons_section',
                'min' => 0,
                'max' => 10,
                'step' => 1,
                'unit' => 'px',
            )
        ));

        // Border Color (Color Button Pair) - Only shows when border style is not 'none'
        $wp_customize->add_setting('button_border_color', [
            'default'           => '#0073aa',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('button_border_hover_color', [
            'default'           => '#005177',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'button_border_color_pair',
                [
                    'label'       => __('Border Color', 'saykoai'),
                    'description' => __('Set the normal and hover colors for button borders.', 'saykoai'),
                    'section'     => 'saykoai_buttons_section',
                    'settings'    => [
                        'first'  => 'button_border_color',
                        'second' => 'button_border_hover_color',
                    ],
                    'first_label'  => __('Normal', 'saykoai'),
                    'second_label' => __('Hover', 'saykoai'),
                    'size'         => 26,
                    'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                    'default_gradients' => [],
                ]
            )
        );

        // Padding (Responsive Spacing)
        $wp_customize->add_setting('button_padding', array(
            'default' => json_encode([
                'desktop' => [
                'top' => 12,
                'right' => 24,
                'bottom' => 12,
                'left' => 24,
                'linked' => false,
                'unit' => 'px',
                ],
                'tablet' => [
                    'top' => 10,
                    'right' => 20,
                    'bottom' => 10,
                    'left' => 20,
                    'linked' => false,
                    'unit' => 'px',
                ],
                'mobile' => [
                    'top' => 8,
                    'right' => 16,
                    'bottom' => 8,
                    'left' => 16,
                    'linked' => false,
                    'unit' => 'px',
                ],
                '_is_responsive' => true,
            ]),
            'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
            'transport' => 'postMessage',
            'type' => 'theme_mod',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'button_padding',
            array(
                'label' => __('Padding', 'saykoai'),
                'description' => __('Set the padding for buttons.', 'saykoai'),
                'section' => 'saykoai_buttons_section',
                'units' => ['px', 'em', 'rem'],
                'default' => [
                    'top' => 12,
                    'right' => 24,
                    'bottom' => 12,
                    'left' => 24,
                    'linked' => false,
                    'unit' => 'px',
                ],
            )
        ));

        // Border Radius (Responsive Spacing)
        $wp_customize->add_setting('button_border_radius', array(
            'default' => json_encode([
                'desktop' => [
                    'top' => 4,
                    'right' => 4,
                    'bottom' => 4,
                    'left' => 4,
                    'linked' => true,
                    'unit' => 'px',
                ],
                'tablet' => [
                    'top' => 4,
                    'right' => 4,
                    'bottom' => 4,
                    'left' => 4,
                    'linked' => true,
                    'unit' => 'px',
                ],
                'mobile' => [
                    'top' => 4,
                    'right' => 4,
                    'bottom' => 4,
                    'left' => 4,
                    'linked' => true,
                    'unit' => 'px',
                ],
                '_is_responsive' => true,
            ]),
            'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
            'transport' => 'postMessage',
            'type' => 'theme_mod',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'button_border_radius',
            array(
                'label' => __('Border Radius', 'saykoai'),
                'description' => __('Set the border radius for buttons.', 'saykoai'),
                'section' => 'saykoai_buttons_section',
                'units' => ['px', 'em', 'rem'],
                'default' => [
                    'top' => 4,
                    'right' => 4,
                    'bottom' => 4,
                    'left' => 4,
                    'linked' => true,
                    'unit' => 'px',
                ],
            )
        ));

        // Add tab classes to organize controls
        Saykoai_React_Tabs_Control::add_control_to_tab('button_min_height', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('button_hover_effect', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('button_font_color_pair', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('button_bg_color_pair', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('button_border_style', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('button_border_width', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('button_border_color_pair', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('button_padding', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('button_border_radius', 'design');
    }
}
