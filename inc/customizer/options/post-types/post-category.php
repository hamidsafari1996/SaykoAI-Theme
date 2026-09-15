<?php
/**
 * Post Category Customizer Settings (Post Types)
 *
 * @package SaykoAI
 */

class SaykoAI_Post_Category_Customizer {
    public function __construct( $wp_customize ) {
        $this->register_section( $wp_customize );
    }

    private function register_section( $wp_customize ) {
        $sections = array(
            'categories' => 'saykoai_categories_section',
            'blog'       => 'saykoai_blog_section',
            'author'     => 'saykoai_author_section',
            'search'     => 'saykoai_search_section',
        );

        foreach ( $sections as $prefix => $section_id ) {
            $this->register_post_category_controls( $wp_customize, $prefix, $section_id );
        }
    }

    private function get_post_category_defaults( $prefix ) {
        unset( $prefix );

        return function_exists( 'saykoai_get_post_category_defaults' )
            ? saykoai_get_post_category_defaults()
            : array(
                'color'              => '#9ca3af',
                'hover_color'        => '#9ca3af',
                'bg_color'           => 'rgba(0, 0, 0, 0)',
                'bg_hover_color'     => 'rgba(0, 0, 0, 0)',
                'border_color'       => 'rgba(0, 0, 0, 0)',
                'border_hover_color' => 'rgba(0, 0, 0, 0)',
            );
    }

    private function register_post_category_controls( $wp_customize, $prefix, $section_id ) {
        $defaults     = $this->get_post_category_defaults( $prefix );
        $separator_id = "{$prefix}_post_category_separator";

        $wp_customize->add_setting( $separator_id, array(
            'sanitize_callback' => '__return_empty_string',
        ) );

        $wp_customize->add_control( new Saykoai_Section_Separator_Control(
            $wp_customize,
            $separator_id,
            array(
                'label'       => __( 'Post category', 'saykoai' ),
                'description' => __( 'Customize the post category label appearance.', 'saykoai' ),
                'section'     => $section_id,
            )
        ) );

        // Post Category Label Colors (normal + hover)
        $wp_customize->add_setting("{$prefix}_post_category_color", [
            'default'           => $defaults['color'],
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting("{$prefix}_post_category_hover_color", [
            'default'           => $defaults['hover_color'],
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                "{$prefix}_post_category_color_pair",
                [
                    'label'       => __('Post Category Colors', 'saykoai'),
                    'description' => __('Set normal and hover colors for post category links.', 'saykoai'),
                    'section'     => $section_id,
                    'settings'    => [
                        'first'  => "{$prefix}_post_category_color",
                        'second' => "{$prefix}_post_category_hover_color",
                    ],
                    'first_label'  => __('Normal', 'saykoai'),
                    'second_label' => __('Hover', 'saykoai'),
                    'size'         => 26,
                    'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                    'default_gradients' => [],
                ]
            )
        );

        // Post Category Background Colors (normal + hover)
        $wp_customize->add_setting("{$prefix}_post_category_bg_color", [
            'default'           => $defaults['bg_color'],
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting("{$prefix}_post_category_bg_hover_color", [
            'default'           => $defaults['bg_hover_color'],
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                "{$prefix}_post_category_bg_color_pair",
                [
                    'label'       => __('Post Category Background', 'saykoai'),
                    'description' => __('Set normal and hover background colors for post category labels.', 'saykoai'),
                    'section'     => $section_id,
                    'settings'    => [
                        'first'  => "{$prefix}_post_category_bg_color",
                        'second' => "{$prefix}_post_category_bg_hover_color",
                    ],
                    'first_label'  => __('Normal', 'saykoai'),
                    'second_label' => __('Hover', 'saykoai'),
                    'size'         => 26,
                    'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                    'default_gradients' => [],
                ]
            )
        );

        // Post Category Padding
        $wp_customize->add_setting( "{$prefix}_post_category_padding", array(
            'default'           => wp_json_encode( array(
                'desktop'        => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => false, 'unit' => 'px' ),
                'tablet'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => false, 'unit' => 'px' ),
                'mobile'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => false, 'unit' => 'px' ),
                '_is_responsive' => true,
            ) ),
            'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
            'transport'         => 'postMessage',
        ) );

        $wp_customize->add_control( new Saykoai_Spacing_Control(
            $wp_customize,
            "{$prefix}_post_category_padding",
            array(
                'label'         => __( 'Post Category Padding', 'saykoai' ),
                'description'   => __( 'Set the inside spacing for the post category label.', 'saykoai' ),
                'section'       => $section_id,
                'is_responsive' => true,
                'units'         => array( 'px', 'em', 'rem' ),
            )
        ) );

        // Post Category Spacing
        $wp_customize->add_setting( "{$prefix}_post_category_spacing", array(
            'default'           => wp_json_encode( array(
                'desktop'        => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => false, 'unit' => 'px' ),
                'tablet'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => false, 'unit' => 'px' ),
                'mobile'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => false, 'unit' => 'px' ),
                '_is_responsive' => true,
            ) ),
            'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
            'transport'         => 'postMessage',
        ) );

        $wp_customize->add_control( new Saykoai_Spacing_Control(
            $wp_customize,
            "{$prefix}_post_category_spacing",
            array(
                'label'         => __( 'Post Category Spacing', 'saykoai' ),
                'description'   => __( 'Set the outside spacing around the post category label.', 'saykoai' ),
                'section'       => $section_id,
                'is_responsive' => true,
                'units'         => array( 'px', 'em', 'rem' ),
            )
        ) );

        // Post Category Border Style
        $wp_customize->add_setting( "{$prefix}_post_category_border_style", array(
            'default'           => 'none',
            'sanitize_callback' => 'Saykoai_Select_Box_Control::sanitize_select_box',
            'transport'         => 'postMessage',
        ) );

        $wp_customize->add_control( new Saykoai_Select_Box_Control(
            $wp_customize,
            "{$prefix}_post_category_border_style",
            array(
                'label'       => __( 'Post Category Border Style', 'saykoai' ),
                'description' => __( 'Choose the border style for the post category label.', 'saykoai' ),
                'section'     => $section_id,
                'choices'     => array(
                    'none'   => __( 'None', 'saykoai' ),
                    'solid'  => __( 'Solid', 'saykoai' ),
                    'dashed' => __( 'Dashed', 'saykoai' ),
                    'dotted' => __( 'Dotted', 'saykoai' ),
                    'double' => __( 'Double', 'saykoai' ),
                    'groove' => __( 'Groove', 'saykoai' ),
                    'ridge'  => __( 'Ridge', 'saykoai' ),
                    'inset'  => __( 'Inset', 'saykoai' ),
                    'outset' => __( 'Outset', 'saykoai' ),
                ),
            )
        ) );

        // Post Category Border Width
        $wp_customize->add_setting( "{$prefix}_post_category_border_width", array(
            'default'           => wp_json_encode( array(
                'desktop'        => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => true, 'unit' => 'px' ),
                'tablet'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => true, 'unit' => 'px' ),
                'mobile'         => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => true, 'unit' => 'px' ),
                '_is_responsive' => true,
            ) ),
            'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
            'transport'         => 'postMessage',
        ) );

        $wp_customize->add_control( new Saykoai_Spacing_Control(
            $wp_customize,
            "{$prefix}_post_category_border_width",
            array(
                'label'         => __( 'Post Category Border Width', 'saykoai' ),
                'description'   => __( 'Set the border width for the post category label.', 'saykoai' ),
                'section'       => $section_id,
                'is_responsive' => true,
                'units'         => array( 'px', 'em', 'rem' ),
            )
        ) );

        // Post Category Border Colors (normal + hover)
        $wp_customize->add_setting( "{$prefix}_post_category_border_color", array(
            'default'           => 'rgba(0, 0, 0, 0)',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_setting( "{$prefix}_post_category_border_hover_color", array(
            'default'           => 'rgba(0, 0, 0, 0)',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ) );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                "{$prefix}_post_category_border_color_pair",
                array(
                    'label'             => __( 'Post Category Border Colors', 'saykoai' ),
                    'description'       => __( 'Set normal and hover border colors for post category labels.', 'saykoai' ),
                    'section'           => $section_id,
                    'settings'          => array(
                        'first'  => "{$prefix}_post_category_border_color",
                        'second' => "{$prefix}_post_category_border_hover_color",
                    ),
                    'first_label'       => __( 'Normal', 'saykoai' ),
                    'second_label'      => __( 'Hover', 'saykoai' ),
                    'size'              => 26,
                    'default_colors'    => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
                    'default_gradients' => array(),
                )
            )
        );

        // Post Category Border Radius
        $wp_customize->add_setting( "{$prefix}_post_category_border_radius", array(
            'default'           => wp_json_encode( array(
                'desktop'        => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'linked' => true, 'unit' => 'px' ),
                'tablet'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'linked' => true, 'unit' => 'px' ),
                'mobile'         => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'linked' => true, 'unit' => 'px' ),
                '_is_responsive' => true,
            ) ),
            'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
            'transport'         => 'postMessage',
        ) );

        $wp_customize->add_control( new Saykoai_Spacing_Control(
            $wp_customize,
            "{$prefix}_post_category_border_radius",
            array(
                'label'         => __( 'Post Category Border Radius', 'saykoai' ),
                'description'   => __( 'Set the border radius for the post category label.', 'saykoai' ),
                'section'       => $section_id,
                'is_responsive' => true,
                'units'         => array( 'px', 'em', 'rem', '%' ),
            )
        ) );

        foreach ( array(
            "{$prefix}_post_category_separator",
            "{$prefix}_post_category_color_pair",
            "{$prefix}_post_category_bg_color_pair",
            "{$prefix}_post_category_padding",
            "{$prefix}_post_category_spacing",
            "{$prefix}_post_category_border_style",
            "{$prefix}_post_category_border_width",
            "{$prefix}_post_category_border_color_pair",
            "{$prefix}_post_category_border_radius",
        ) as $control_id ) {
            Saykoai_React_Tabs_Control::add_control_to_tab( $control_id, 'design' );
        }

    }
}
