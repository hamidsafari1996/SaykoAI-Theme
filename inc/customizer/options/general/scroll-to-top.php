<?php
/**
 * Scroll to Top Section (General > Scroll to Top)
 *
 * @package SaykoAI
 */

class SaykoAI_Scroll_To_Top_Customizer {
    public function __construct( $wp_customize ) {
        $this->register_section( $wp_customize );
    }

    private function register_section( $wp_customize ) {
        // Add Scroll to Top section under General Panel
        $wp_customize->add_section( 'saykoai_scroll_to_top_section', [
            'title'    => __( 'Scroll to Top', 'saykoai' ),
            'priority' => 30,
            'panel'    => 'saykoai_general_panel',
        ] );

        // Enable Scroll to Top Switch
        $wp_customize->add_setting('enable_scroll_to_top', array(
            'default' => true,
            'sanitize_callback' => 'Saykoai_Switch_Control::sanitize_switch',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'enable_scroll_to_top',
            array(
                'label' => __('Enable Scroll to Top', 'saykoai'),
                'description' => __('Display a scroll to top button on your site.', 'saykoai'),
                'section' => 'saykoai_scroll_to_top_section',
            )
        ));

        // Add Tabs Control
        $wp_customize->add_setting('scroll_to_top_tabs', array(
            'default' => 'general',
            'sanitize_callback' => 'saykoai_sanitize_select',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_React_Tabs_Control(
            $wp_customize,
            'scroll_to_top_tabs',
            array(
                'label' => __('Scroll to Top Settings', 'saykoai'),
                'description' => __('Customize scroll to top button appearance and behavior.', 'saykoai'),
            'section' => 'saykoai_scroll_to_top_section',
                'tabs' => array(
                    'general' => array(
                        'title' => __('General', 'saykoai'),
                        'description' => __('General scroll to top settings and behavior.', 'saykoai'),
                    ),
                    'design' => array(
                        'title' => __('Design', 'saykoai'),
                        'description' => __('Visual design and styling options.', 'saykoai'),
                    ),
                ),
                'active_tab' => 'general',
            'active_callback' => function() {
                return get_theme_mod('enable_scroll_to_top', true);
            },
            )
        ));

        // ===== GENERAL TAB CONTROLS =====

        // Icon Selector (6 selectable icons in 2 rows)
        $wp_customize->add_setting('scroll_to_top_icon', array(
            'default' => json_encode(['selected' => 'arrow_up']),
            'sanitize_callback' => 'Saykoai_Svg_Radio_Button_Control::sanitize_svg_radio_button',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Svg_Radio_Button_Control($wp_customize, 'scroll_to_top_icon', array(
            'label' => __('Icon', 'saykoai'),
            'description' => __('Choose the icon for the scroll to top button', 'saykoai'),
            'section' => 'saykoai_scroll_to_top_section',
            'columns' => 3,
            'options' => array(
                array(
                    'value' => 'arrow_up',
                    'tooltip' => __('Arrow Up', 'saykoai'),
                    'svg' => '<svg width="120" height="50" class="fill-current m-2" viewBox="0 0 100 70"><path d="M50,22.5l-0.8,0.7L38.6,33.9l1.5,1.5l8.8-8.8v20.9h2.1V26.6l8.8,8.8l1.5-1.5L50.8,23.2L50,22.5z"/></svg>'
                ),
                array(
                    'value' => 'chevron_up',
                    'tooltip' => __('Chevron Up', 'saykoai'),
                    'svg' => '<svg width="120" height="50" class="fill-current m-3" viewBox="0 0 100 70"><path d="M60.2,34.2C59.9,34.8,59.5,35,59,35h-4.6c0,0-0.8,10.9-1.1,11.4c-0.5,0.6-1.9,1.1-3.3,1.1c-1.2,0-2.9-0.4-3.4-1.1c-0.4-0.5-1-11.4-1-11.4H41c-0.5,0-0.9-0.2-1.2-0.8c-0.1-0.5-0.1-1,0.1-1.4c3.5-5.1,9-10,9.3-10.1c0.2-0.1,0.6-0.2,0.9-0.2s0.6,0.1,0.8,0.2c0.2,0.1,5.7,4.9,9.2,10.1C60.3,33.4,60.4,33.9,60.2,34.2z"/></svg>'
                ),
                array(
                    'value' => 'caret_up',
                    'tooltip' => __('Caret Up', 'saykoai'),
                    'svg' => '<svg width="120" height="50" class="fill-current m-3" viewBox="0 0 100 70"><path d="M50,21c0,0-6.2,4.1-6.2,13.5c0,0.2,0,0.3,0,0.5c-1.1,0.9-3.1,2.7-3.1,4.2c0,1.9,1.9,5.7,1.9,5.7l3.4-4.3l0.9,2.2h6.2l0.9-2.2l3.4,4.3c0,0,1.9-3.8,1.9-5.7c0-1.5-2.1-3.4-3.1-4.2c0-0.2,0-0.3,0-0.5C56.2,25.1,50,21,50,21zM50,28.3c1.1,0,2.1,0.9,2.1,2.1s-0.9,2.1-2.1,2.1s-2.1-0.9-2.1-2.1S48.9,28.3,50,28.3zM47.3,43.8c-0.3,0.3-0.4,0.7-0.4,1.2c0,2,3.1,4,3.1,4s3.1-2,3.1-4c0-0.4-0.2-0.8-0.4-1.2h-0.9c0,0.1,0.1,0.2,0.1,0.2c0,1.4-1.9,2.1-1.9,2.1s-1.9-0.7-1.9-2.1c0-0.1,0-0.2,0.1-0.2H47.3z"/></svg>'
                ),
                array(
                    'value' => 'angle_up',
                    'tooltip' => __('Angle Up', 'saykoai'),
                    'svg' => '<svg width="120" height="50" class="fill-current m-3" viewBox="0 0 100 70"><path d="M43.1 39.7l6.9-6.9 6.9 6.9c.5.6 1.1.6 1.6 0s.5-1.1 0-1.7l-7.8-7.8c-.2-.2-.5-.4-.8-.4s-.6.1-.8.4L41.4 38c-.5.5-.5 1.1 0 1.7.6.6 1.1.6 1.7 0z"/></svg>'
                ),
                array(
                    'value' => 'double_up',
                    'tooltip' => __('Double Up', 'saykoai'),
                    'svg' => '<svg width="120" height="50" class="fill-current m-3" viewBox="0 0 100 70"><path d="M41.9 41.7h16.2c.2 0 .3 0 .5-.1.1-.1.3-.2.3-.3.1-.2.1-.3.1-.5s-.1-.3-.2-.5l-8.1-11.7c-.2-.2-.4-.4-.7-.4s-.6.1-.7.4l-8.1 11.7c-.1.1-.2.3-.2.5s0 .3.1.5c.1.1.2.3.3.3.2.1.3.1.5.1zm8.1-11l6.4 9.2H43.6l6.4-9.2z"/></svg>'
                ),
                array(
                    'value' => 'triangle_up',
                    'tooltip' => __('Triangle Up', 'saykoai'),
                    'svg' => '<svg width="120" height="50" class="fill-current m-3" viewBox="0 0 100 70"><path d="M41.9 41.7h16.2c.2 0 .3 0 .5-.1.1-.1.3-.2.3-.3.1-.2.1-.3.1-.5s-.1-.3-.2-.5l-8.1-11.7c-.2-.2-.4-.4-.7-.4s-.6.1-.7.4l-8.1 11.7c-.1.1-.2.3-.2.5s0 .3.1.5c.1.1.2.3.3.3.2.1.3.1.5.1z"/></svg>'
                )
            )
        )));

        // Border Radius (Spacing Control)
        $wp_customize->add_setting('scroll_to_top_border_radius', array(
            'default' => json_encode([
                'desktop' => ['top' => 50, 'right' => 50, 'bottom' => 50, 'left' => 50, 'unit' => '%'],
                'tablet' => ['top' => 50, 'right' => 50, 'bottom' => 50, 'left' => 50, 'unit' => '%'],
                'mobile' => ['top' => 50, 'right' => 50, 'bottom' => 50, 'left' => 50, 'unit' => '%'],
                '_is_responsive' => true
            ]),
            'sanitize_callback' => 'Saykoai_Spacing_Control::sanitize_spacing',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'scroll_to_top_border_radius',
            array(
                'label' => __('Border Radius', 'saykoai'),
                'description' => __('Set the border radius for the scroll to top button.', 'saykoai'),
                'section' => 'saykoai_scroll_to_top_section',
                'responsive' => true,
                'linked' => true,
                'unit' => '%',
                'min' => 0,
                'max' => 50,
                'step' => 1,
            )
        ));

        // Icon Size (Responsive Slider)
        $wp_customize->add_setting('scroll_to_top_icon_size', array(
            'default' => json_encode([
                'desktop' => 60,
                'tablet' => 45,
                'mobile' => 40,
                '_is_responsive' => true
            ]),
            'sanitize_callback' => 'Saykoai_Responsive_Control::sanitize_responsive',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Responsive_Control(
            $wp_customize,
            'scroll_to_top_icon_size',
            array(
                'label' => __('Icon Size', 'saykoai'),
                'description' => __('Set the size of the scroll to top icon.', 'saykoai'),
                'section' => 'saykoai_scroll_to_top_section',
                'child_type' => 'slider',
                'child_options' => array(
                    'min' => 30,
                    'max' => 80,
                    'step' => 1,
                    'unit' => 'px',
                ),
            )
        ));

        // Bottom Offset (Responsive Slider)
        $wp_customize->add_setting('scroll_to_top_bottom_offset', array(
            'default' => json_encode([
                'desktop' => 40,
                'tablet' => 25,
                'mobile' => 20,
                '_is_responsive' => true
            ]),
            'sanitize_callback' => 'Saykoai_Responsive_Control::sanitize_responsive',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Responsive_Control(
            $wp_customize,
            'scroll_to_top_bottom_offset',
            array(
                'label' => __('Bottom Offset', 'saykoai'),
                'description' => __('Set the distance from the bottom of the page.', 'saykoai'),
            'section' => 'saykoai_scroll_to_top_section',
                'child_type' => 'slider',
                'child_options' => array(
                    'min' => 20,
                    'max' => 100,
                    'step' => 1,
                    'unit' => 'px',
                ),
            )
        ));

        // Side Offset (Responsive Slider)
        $wp_customize->add_setting('scroll_to_top_side_offset', array(
            'default' => json_encode([
                'desktop' => 40,
                'tablet' => 25,
                'mobile' => 20,
                '_is_responsive' => true
            ]),
            'sanitize_callback' => 'Saykoai_Responsive_Control::sanitize_responsive',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Responsive_Control(
            $wp_customize,
            'scroll_to_top_side_offset',
            array(
                'label' => __('Side Offset', 'saykoai'),
                'description' => __('Set the distance from the side of the page.', 'saykoai'),
                'section' => 'saykoai_scroll_to_top_section',
                'child_type' => 'slider',
                'child_options' => array(
                    'min' => 20,
                    'max' => 100,
                    'step' => 1,
                    'unit' => 'px',
                ),
            )
        ));

        // Left/Right Alignment Switch
        $wp_customize->add_setting('scroll_to_top_alignment', array(
            'default' => false, // false = right, true = left
            'sanitize_callback' => 'Saykoai_Switch_Control::sanitize_switch',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'scroll_to_top_alignment',
            array(
                'label' => __('Left Alignment', 'saykoai'),
                'description' => __('Position the button on the left side of the page.', 'saykoai'),
                'section' => 'saykoai_scroll_to_top_section',
            )
        ));

        // Visibility Settings (Responsive Toggle Button Group)
        $wp_customize->add_setting('scroll_to_top_visibility', array(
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
            'scroll_to_top_visibility',
            array(
                'label'             => __('Visibility', 'saykoai'),
                'description'       => __('Control scroll to top button visibility across different devices.', 'saykoai'),
                'section'           => 'saykoai_scroll_to_top_section',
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

        // ===== DESIGN TAB CONTROLS =====

        // Icon Colors (Color Button Pair)
        $wp_customize->add_setting('scroll_to_top_icon_color', [
            'default'           => '#ffffff',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('scroll_to_top_icon_hover_color', [
            'default'           => '#f0f0f0',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'scroll_to_top_icon_colors',
                [
                    'label'       => __('Icon Color', 'saykoai'),
                    'description' => __('Set the colors for the scroll to top icon.', 'saykoai'),
                    'section'     => 'saykoai_scroll_to_top_section',
                    'settings'    => [
                        'first'  => 'scroll_to_top_icon_color',
                        'second' => 'scroll_to_top_icon_hover_color',
                    ],
                    'first_label'  => __('Normal', 'saykoai'),
                    'second_label' => __('Hover', 'saykoai'),
                    'size'         => 26,
                    'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                    'default_gradients' => [],
                ]
            )
        );

        // Shape Background Colors (Color Button Pair)
        $wp_customize->add_setting('scroll_to_top_bg_color', [
            'default'           => '#0073aa',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('scroll_to_top_bg_hover_color', [
            'default'           => '#005177',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'scroll_to_top_bg_colors',
                [
                    'label'       => __('Shape Background Color', 'saykoai'),
                    'description' => __('Set the background colors for the scroll to top button shape.', 'saykoai'),
                    'section'     => 'saykoai_scroll_to_top_section',
                    'settings'    => [
                        'first'  => 'scroll_to_top_bg_color',
                        'second' => 'scroll_to_top_bg_hover_color',
                    ],
                    'first_label'  => __('Normal', 'saykoai'),
                    'second_label' => __('Hover', 'saykoai'),
                    'size'         => 26,
                    'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                    'default_gradients' => [],
                ]
            )
        );

        // Add tab classes to organize controls
        Saykoai_React_Tabs_Control::add_control_to_tab('scroll_to_top_icon', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('scroll_to_top_border_radius', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('scroll_to_top_icon_size', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('scroll_to_top_bottom_offset', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('scroll_to_top_side_offset', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('scroll_to_top_alignment', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('scroll_to_top_visibility', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('scroll_to_top_icon_colors', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('scroll_to_top_bg_colors', 'design');
    }
}
