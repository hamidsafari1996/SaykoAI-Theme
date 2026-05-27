<?php
/**
 * Comments Section (General > Comments)
 *
 * @package SaykoAI
 */

class SaykoAI_Comments_Customizer {
    public function __construct( $wp_customize ) {
        $this->register_section( $wp_customize );
    }

    private function register_section( $wp_customize ) {
        $wp_customize->add_section(
            'saykoai_comments_section',
            array(
                'title'    => __( 'Comments', 'saykoai' ),
                'priority' => 21,
                'panel'    => 'saykoai_general_panel',
            )
        );

        $wp_customize->add_setting(
            'comments_tabs',
            array(
                'default'           => 'general',
                'sanitize_callback' => 'saykoai_sanitize_select',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_React_Tabs_Control(
                $wp_customize,
                'comments_tabs',
                array(
                    'label'       => __( 'Comment Settings', 'saykoai' ),
                    'description' => __( 'Customize comment display and styling.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                    'tabs'        => array(
                        'general' => array(
                            'title'       => __( 'General', 'saykoai' ),
                            'description' => __( 'Comment list and form behavior.', 'saykoai' ),
                        ),
                        'design'  => array(
                            'title'       => __( 'Design', 'saykoai' ),
                            'description' => __( 'Colors and spacing for the comments area.', 'saykoai' ),
                        ),
                    ),
                    'active_tab'  => 'general',
                )
            )
        );

        $palette = function_exists( 'saykoai_get_global_palette_colors' )
            ? saykoai_get_global_palette_colors()
            : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() );

        // ===== GENERAL TAB =====

        $wp_customize->add_setting(
            'comments_show_avatars',
            array(
                'default'           => true,
                'sanitize_callback' => 'Saykoai_Switch_Control::sanitize_switch',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Switch_Control(
                $wp_customize,
                'comments_show_avatars',
                array(
                    'label'       => __( 'Show avatars', 'saykoai' ),
                    'description' => __( 'Display author avatars beside each comment.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                )
            )
        );

        $wp_customize->add_setting(
            'comments_show_dates',
            array(
                'default'           => true,
                'sanitize_callback' => 'Saykoai_Switch_Control::sanitize_switch',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Switch_Control(
                $wp_customize,
                'comments_show_dates',
                array(
                    'label'       => __( 'Show dates', 'saykoai' ),
                    'description' => __( 'Display the date and time under each comment.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                )
            )
        );

        // Form field layout relative to the comment textarea.
        $wp_customize->add_setting(
            'comments_form_layout',
            array(
                'default'           => wp_json_encode( array( 'selected' => 'above' ) ),
                'sanitize_callback' => 'Saykoai_Svg_Radio_Button_Control::sanitize_svg_radio_button',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Svg_Radio_Button_Control(
                $wp_customize,
                'comments_form_layout',
                array(
                    'label'       => __( 'Comment form layout', 'saykoai' ),
                    'description' => __( 'Show the comment list above or below the comment form.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                    'columns'     => 2,
                    'options'     => array(
                        array(
                            'value'   => 'above',
                            'tooltip' => __( 'Fields above textarea', 'saykoai' ),
                            'svg'     => '<svg width="100" height="60" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="60" rx="4" fill="#F3F4F6"/><rect x="12" y="10" width="76" height="10" rx="2" fill="#9CA3AF"/><rect x="12" y="24" width="56" height="8" rx="2" fill="#D1D5DB"/><rect x="12" y="36" width="76" height="14" rx="2" fill="#374151"/></svg>',
                        ),
                        array(
                            'value'   => 'below',
                            'tooltip' => __( 'Fields below textarea', 'saykoai' ),
                            'svg'     => '<svg width="100" height="60" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="60" rx="4" fill="#F3F4F6"/><rect x="12" y="10" width="76" height="14" rx="2" fill="#374151"/><rect x="12" y="28" width="76" height="10" rx="2" fill="#9CA3AF"/><rect x="12" y="42" width="56" height="8" rx="2" fill="#D1D5DB"/></svg>',
                        ),
                    ),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_textarea_height',
            array(
                'default'           => 120,
                'sanitize_callback' => array( 'Saykoai_Number_Input_Control', 'sanitize_number_input' ),
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Number_Input_Control(
                $wp_customize,
                'comments_textarea_height',
                array(
                    'label'       => __( 'Textarea height', 'saykoai' ),
                    'description' => __( 'Minimum height of the comment textarea.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                    'min'         => 80,
                    'max'         => 400,
                    'step'        => 10,
                    'unit'        => 'px',
                )
            )
        );

        // ===== DESIGN TAB =====

        $wp_customize->add_setting(
            'comments_count_color',
            array(
                'default'           => '#1f2937',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Control(
                $wp_customize,
                'comments_count_color',
                array(
                    'label'             => __( 'Comment count color', 'saykoai' ),
                    'description'       => __( 'Color for the comment count heading.', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_text_color',
            array(
                'default'           => '#374151',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Control(
                $wp_customize,
                'comments_text_color',
                array(
                    'label'             => __( 'Comment text color', 'saykoai' ),
                    'description'       => __( 'Color for the comment body (.comment-content).', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_meta_color',
            array(
                'default'           => '#6b7280',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Control(
                $wp_customize,
                'comments_meta_color',
                array(
                    'label'             => __( 'Meta color', 'saykoai' ),
                    'description'       => __( 'Color for author names, dates, and reply links.', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_item_bg_color',
            array(
                'default'           => '#f9fafb',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Control(
                $wp_customize,
                'comments_item_bg_color',
                array(
                    'label'             => __( 'Comment background', 'saykoai' ),
                    'description'       => __( 'Background color for each comment.', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_meta_footer_bg_color',
            array(
                'default'           => 'transparent',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Control(
                $wp_customize,
                'comments_meta_footer_bg_color',
                array(
                    'label'             => __( 'Comment meta background', 'saykoai' ),
                    'description'       => __( 'Background color for the comment author and date footer.', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_item_border_color',
            array(
                'default'           => '#e5e7eb',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Control(
                $wp_customize,
                'comments_item_border_color',
                array(
                    'label'             => __( 'Comment border color', 'saykoai' ),
                    'description'       => __( 'Border color for each comment and form fields.', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_item_border_width',
            array(
                'default'           => wp_json_encode(
                    array(
                        'desktop'        => array(
                            'top'    => 1,
                            'right'  => 1,
                            'bottom' => 1,
                            'left'   => 1,
                            'unit'   => 'px',
                        ),
                        'tablet'         => array(
                            'top'    => 1,
                            'right'  => 1,
                            'bottom' => 1,
                            'left'   => 1,
                            'unit'   => 'px',
                        ),
                        'mobile'         => array(
                            'top'    => 1,
                            'right'  => 1,
                            'bottom' => 1,
                            'left'   => 1,
                            'unit'   => 'px',
                        ),
                        '_is_responsive' => true,
                    )
                ),
                'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Spacing_Control(
                $wp_customize,
                'comments_item_border_width',
                array(
                    'label'         => __( 'Comment border width', 'saykoai' ),
                    'description'   => __( 'Border width for each comment and the comment textarea.', 'saykoai' ),
                    'section'       => 'saykoai_comments_section',
                    'is_responsive' => true,
                )
            )
        );

        $wp_customize->add_setting(
            'comments_item_border_radius',
            array(
                'default'           => 8,
                'sanitize_callback' => array( 'Saykoai_Number_Input_Control', 'sanitize_number_input' ),
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Number_Input_Control(
                $wp_customize,
                'comments_item_border_radius',
                array(
                    'label'       => __( 'Comment border radius', 'saykoai' ),
                    'description' => __( 'Corner radius for each comment and the comment textarea.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                    'min'         => 0,
                    'max'         => 48,
                    'step'        => 1,
                    'unit'        => 'px',
                )
            )
        );

        $wp_customize->add_setting(
            'comments_side_border_width',
            array(
                'default'           => 1,
                'sanitize_callback' => array( 'Saykoai_Number_Input_Control', 'sanitize_number_input' ),
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Number_Input_Control(
                $wp_customize,
                'comments_side_border_width',
                array(
                    'label'       => __( 'Side border width', 'saykoai' ),
                    'description' => __( 'Width of the reply thread line and the avatar divider.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                    'min'         => 0,
                    'max'         => 10,
                    'step'        => 1,
                    'unit'        => 'px',
                )
            )
        );

        $wp_customize->add_setting(
            'comments_side_border_color',
            array(
                'default'           => '#e5e7eb',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Control(
                $wp_customize,
                'comments_side_border_color',
                array(
                    'label'             => __( 'Side border color', 'saykoai' ),
                    'description'       => __( 'Color of the reply thread line and the avatar divider.', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_form_label_color',
            array(
                'default'           => '#374151',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Control(
                $wp_customize,
                'comments_form_label_color',
                array(
                    'label'             => __( 'Form label color', 'saykoai' ),
                    'description'       => __( 'Color for comment form labels and field text.', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_area_spacing',
            array(
                'default'           => wp_json_encode(
                    array(
                        'desktop'        => array(
                            'top'    => 32,
                            'right'  => 0,
                            'bottom' => 0,
                            'left'   => 0,
                            'unit'   => 'px',
                        ),
                        'tablet'         => array(
                            'top'    => 28,
                            'right'  => 0,
                            'bottom' => 0,
                            'left'   => 0,
                            'unit'   => 'px',
                        ),
                        'mobile'         => array(
                            'top'    => 24,
                            'right'  => 0,
                            'bottom' => 0,
                            'left'   => 0,
                            'unit'   => 'px',
                        ),
                        '_is_responsive' => true,
                    )
                ),
                'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Spacing_Control(
                $wp_customize,
                'comments_area_spacing',
                array(
                    'label'         => __( 'Comments area spacing', 'saykoai' ),
                    'description'   => __( 'Top spacing before the comments block.', 'saykoai' ),
                    'section'       => 'saykoai_comments_section',
                    'is_responsive' => true,
                )
            )
        );

        $wp_customize->add_control(
            new Saykoai_Section_Separator_Control(
                $wp_customize,
                'comments_submit_button_separator',
                array(
                    'label'   => __( 'Post Comment button', 'saykoai' ),
                    'section' => 'saykoai_comments_section',
                )
            )
        );

        $wp_customize->add_setting(
            'comments_submit_font_color',
            array(
                'default'           => '#ffffff',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );
        $wp_customize->add_setting(
            'comments_submit_font_hover_color',
            array(
                'default'           => '#ffffff',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'comments_submit_font_color_pair',
                array(
                    'label'             => __( 'Button text color', 'saykoai' ),
                    'description'       => __( 'Normal and hover colors for the Post Comment button label.', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'settings'          => array(
                        'first'  => 'comments_submit_font_color',
                        'second' => 'comments_submit_font_hover_color',
                    ),
                    'first_label'       => __( 'Normal', 'saykoai' ),
                    'second_label'      => __( 'Hover', 'saykoai' ),
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_submit_bg_color',
            array(
                'default'           => '#0073aa',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );
        $wp_customize->add_setting(
            'comments_submit_bg_hover_color',
            array(
                'default'           => '#005177',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'comments_submit_bg_color_pair',
                array(
                    'label'             => __( 'Button background', 'saykoai' ),
                    'description'       => __( 'Normal and hover background colors for the Post Comment button.', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'settings'          => array(
                        'first'  => 'comments_submit_bg_color',
                        'second' => 'comments_submit_bg_hover_color',
                    ),
                    'first_label'       => __( 'Normal', 'saykoai' ),
                    'second_label'      => __( 'Hover', 'saykoai' ),
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_submit_border_style',
            array(
                'default'           => 'solid',
                'sanitize_callback' => 'Saykoai_Select_Box_Control::sanitize_select_box',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Select_Box_Control(
                $wp_customize,
                'comments_submit_border_style',
                array(
                    'label'       => __( 'Button border style', 'saykoai' ),
                    'description' => __( 'Border style for the Post Comment button.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                    'choices'     => array(
                        'none'   => __( 'None', 'saykoai' ),
                        'solid'  => __( 'Solid', 'saykoai' ),
                        'dashed' => __( 'Dashed', 'saykoai' ),
                        'dotted' => __( 'Dotted', 'saykoai' ),
                    ),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_submit_border_width',
            array(
                'default'           => 1,
                'sanitize_callback' => array( 'Saykoai_Number_Input_Control', 'sanitize_number_input' ),
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Number_Input_Control(
                $wp_customize,
                'comments_submit_border_width',
                array(
                    'label'       => __( 'Button border width', 'saykoai' ),
                    'description' => __( 'Border width for the Post Comment button.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                    'min'         => 0,
                    'max'         => 10,
                    'step'        => 1,
                    'unit'        => 'px',
                )
            )
        );

        $wp_customize->add_setting(
            'comments_submit_border_color',
            array(
                'default'           => '#0073aa',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );
        $wp_customize->add_setting(
            'comments_submit_border_hover_color',
            array(
                'default'           => '#005177',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'comments_submit_border_color_pair',
                array(
                    'label'             => __( 'Button border color', 'saykoai' ),
                    'description'       => __( 'Normal and hover border colors for the Post Comment button.', 'saykoai' ),
                    'section'           => 'saykoai_comments_section',
                    'settings'          => array(
                        'first'  => 'comments_submit_border_color',
                        'second' => 'comments_submit_border_hover_color',
                    ),
                    'first_label'       => __( 'Normal', 'saykoai' ),
                    'second_label'      => __( 'Hover', 'saykoai' ),
                    'size'              => 26,
                    'default_colors'    => $palette,
                    'default_gradients' => array(),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_submit_padding',
            array(
                'default'           => wp_json_encode(
                    array(
                        'desktop'        => array(
                            'top'    => 10,
                            'right'  => 20,
                            'bottom' => 10,
                            'left'   => 20,
                            'unit'   => 'px',
                        ),
                        'tablet'         => array(
                            'top'    => 10,
                            'right'  => 18,
                            'bottom' => 10,
                            'left'   => 18,
                            'unit'   => 'px',
                        ),
                        'mobile'         => array(
                            'top'    => 8,
                            'right'  => 16,
                            'bottom' => 8,
                            'left'   => 16,
                            'unit'   => 'px',
                        ),
                        '_is_responsive' => true,
                    )
                ),
                'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Spacing_Control(
                $wp_customize,
                'comments_submit_padding',
                array(
                    'label'       => __( 'Button padding', 'saykoai' ),
                    'description' => __( 'Padding inside the Post Comment button.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                    'units'       => array( 'px', 'em', 'rem' ),
                )
            )
        );

        $wp_customize->add_setting(
            'comments_submit_border_radius',
            array(
                'default'           => wp_json_encode(
                    array(
                        'desktop'        => array(
                            'top'    => 4,
                            'right'  => 4,
                            'bottom' => 4,
                            'left'   => 4,
                            'unit'   => 'px',
                        ),
                        'tablet'         => array(
                            'top'    => 4,
                            'right'  => 4,
                            'bottom' => 4,
                            'left'   => 4,
                            'unit'   => 'px',
                        ),
                        'mobile'         => array(
                            'top'    => 4,
                            'right'  => 4,
                            'bottom' => 4,
                            'left'   => 4,
                            'unit'   => 'px',
                        ),
                        '_is_responsive' => true,
                    )
                ),
                'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Spacing_Control(
                $wp_customize,
                'comments_submit_border_radius',
                array(
                    'label'       => __( 'Button border radius', 'saykoai' ),
                    'description' => __( 'Corner radius for the Post Comment button.', 'saykoai' ),
                    'section'     => 'saykoai_comments_section',
                    'units'       => array( 'px', 'em', 'rem' ),
                )
            )
        );

        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_show_avatars', 'general' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_show_dates', 'general' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_form_layout', 'general' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_textarea_height', 'general' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_count_color', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_text_color', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_meta_color', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_meta_footer_bg_color', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_item_bg_color', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_item_border_color', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_item_border_width', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_item_border_radius', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_side_border_width', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_side_border_color', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_form_label_color', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_area_spacing', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_submit_button_separator', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_submit_font_color_pair', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_submit_bg_color_pair', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_submit_border_style', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_submit_border_width', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_submit_border_color_pair', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_submit_padding', 'design' );
        Saykoai_React_Tabs_Control::add_control_to_tab( 'comments_submit_border_radius', 'design' );
    }
}
