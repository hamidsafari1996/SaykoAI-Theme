<?php
/**
 * Layout Section (General > Layout)
 *
 * @package SaykoAI
 */

class SaykoAI_Layout_Customizer {
    public function __construct( $wp_customize ) {
        $this->register_section( $wp_customize );
    }

    private function register_section( $wp_customize ) {
        // Add Layout section under General Panel
        $wp_customize->add_section( 'saykoai_layout_section', [
            'title'    => __( 'Layout', 'saykoai' ),
            'priority' => 10,
            'panel'    => 'saykoai_general_panel',
        ] );

        // Maximum Site Width (px only, responsive)
        $wp_customize->add_setting('maximum_site_width_responsive', array(
            'default' => json_encode([
                'desktop' => 1900,
                'tablet' => 1024,
                'mobile' => 700,
                '_is_responsive' => true
            ]),
            'sanitize_callback' => array('Saykoai_Responsive_Control', 'sanitize_responsive'),
            'transport' => 'postMessage',
            'type' => 'theme_mod',
        ));

        $wp_customize->add_control(new Saykoai_Responsive_Control(
            $wp_customize,
            'maximum_site_width_responsive',
            array(
                'label' => __('Maximum Site Width', 'saykoai'),
                'description' => __('Set the maximum width of your site in pixels for each device.', 'saykoai'),
                'section' => 'saykoai_layout_section',
                'child_type' => 'slider',
                'child_options' => [
                    'min' => 700,
                    'max' => 1900,
                    'step' => 10,
                    'unit' => 'px',
                    'units' => ['px']
                ],
                'default' => [
                    'desktop' => 1900,
                    'tablet' => 1024,
                    'mobile' => 700,
                    '_is_responsive' => true
                ],
            )
        ));

        // Content Area Spacing (responsive with multiple units)
        $wp_customize->add_setting('content_area_spacing_responsive', array(
            'default' => json_encode([
                'desktop' => 20,
                'tablet' => 15,
                'mobile' => 10,
                '_is_responsive' => true
            ]),
            'sanitize_callback' => array('Saykoai_Responsive_Control', 'sanitize_responsive'),
            'transport' => 'postMessage',
            'type' => 'theme_mod',
        ));

        $wp_customize->add_control(new Saykoai_Responsive_Control(
            $wp_customize,
            'content_area_spacing_responsive',
            array(
                'label' => __('Content Area Spacing', 'saykoai'),
                'description' => __('Set the spacing around the content area.', 'saykoai'),
                'section' => 'saykoai_layout_section',
                'child_type' => 'slider',
                'child_options' => [
                    'min' => 0,
                    'max' => 300,
                    'step' => 1,
                    'unit' => 'px',
                    'units' => ['px', '%', 'em', 'rem', 'vw', 'vh', 'pt']
                ],
                'default' => [
                    'desktop' => 20,
                    'tablet' => 15,
                    'mobile' => 10,
                    '_is_responsive' => true
                ],
            )
        ));

        // Content Edge Spacing (VW only, responsive)
        $wp_customize->add_setting('content_edge_spacing_responsive', array(
            'default' => json_encode([
                'desktop' => 0,
                'tablet' => 0,
                'mobile' => 0,
                '_is_responsive' => true
            ]),
            'sanitize_callback' => array('Saykoai_Responsive_Control', 'sanitize_responsive'),
            'transport' => 'postMessage',
            'type' => 'theme_mod',
        ));

        $wp_customize->add_control(new Saykoai_Responsive_Control(
            $wp_customize,
            'content_edge_spacing_responsive',
            array(
                'label' => __('Content Edge Spacing', 'saykoai'),
                'description' => __('Set the edge spacing for content in viewport width units.', 'saykoai'),
                'section' => 'saykoai_layout_section',
                'child_type' => 'slider',
                'child_options' => [
                    'min' => 0,
                    'max' => 15,
                    'step' => 0.5,
                    'unit' => 'vw',
                    'units' => ['vw']
                ],
                'default' => [
                    'desktop' => 0,
                    'tablet' => 0,
                    'mobile' => 0,
                    '_is_responsive' => true
                ],
            )
        ));

        // Narrow Container Max Width (px only, responsive)
        $wp_customize->add_setting('narrow_container_max_width_responsive', array(
            'default' => json_encode([
                'desktop' => 800,
                'tablet' => 700,
                'mobile' => 400,
                '_is_responsive' => true
            ]),
            'sanitize_callback' => array('Saykoai_Responsive_Control', 'sanitize_responsive'),
            'transport' => 'postMessage',
            'type' => 'theme_mod',
        ));

        $wp_customize->add_control(new Saykoai_Responsive_Control(
            $wp_customize,
            'narrow_container_max_width_responsive',
            array(
                'label' => __('Narrow Container Max Width', 'saykoai'),
                'description' => __('Set the maximum width for narrow containers in pixels for each device.', 'saykoai'),
                'section' => 'saykoai_layout_section',
                'child_type' => 'slider',
                'child_options' => [
                    'min' => 400,
                    'max' => 1000,
                    'step' => 10,
                    'unit' => 'px',
                    'units' => ['px']
                ],
                'default' => [
                    'desktop' => 800,
                    'tablet' => 700,
                    'mobile' => 400,
                    '_is_responsive' => true
                ],
            )
        ));

        // Wide Alignment Offset (px only, responsive)
        $wp_customize->add_setting('wide_alignment_offset_responsive', array(
            'default' => json_encode([
                'desktop' => 100,
                'tablet' => 50,
                'mobile' => 20,
                '_is_responsive' => true
            ]),
            'sanitize_callback' => array('Saykoai_Responsive_Control', 'sanitize_responsive'),
            'transport' => 'postMessage',
            'type' => 'theme_mod',
        ));

        $wp_customize->add_control(new Saykoai_Responsive_Control(
            $wp_customize,
            'wide_alignment_offset_responsive',
            array(
                'label' => __('Wide Alignment Offset', 'saykoai'),
                'description' => __('Set the offset for wide alignment elements in pixels for each device.', 'saykoai'),
                'section' => 'saykoai_layout_section',
                'child_type' => 'slider',
                'child_options' => [
                    'min' => 20,
                    'max' => 200,
                    'step' => 5,
                    'unit' => 'px',
                    'units' => ['px']
                ],
                'default' => [
                    'desktop' => 100,
                    'tablet' => 50,
                    'mobile' => 20,
                    '_is_responsive' => true
                ],
            )
        ));

    }
}
