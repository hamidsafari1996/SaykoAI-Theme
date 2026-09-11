<?php
/**
 * Typography Customizer Settings
 *
 * @package SaykoAI
 */

/**
 * Typography Customizer Class
 */
class SaykoAI_Typography_Customizer {
    /**
     * Constructor
     *
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    public function __construct($wp_customize) {
        $this->register_typography_settings($wp_customize);
    }

    /**
     * Register typography settings
     *
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    private function register_typography_settings($wp_customize) {
        // Get font manager instance
        $font_manager = SaykoAI_Font_Manager::get_instance();
        $available_fonts = $font_manager->get_all_fonts();
        
        // Common options arrays
        $font_weights = [
            '100' => '100 (Thin)',
            '200' => '200 (Extra Light)',
            '300' => '300 (Light)',
            '400' => '400 (Regular)',
            '500' => '500 (Medium)',
            '600' => '600 (Semi Bold)',
            '700' => '700 (Bold)',
            '800' => '800 (Extra Bold)',
            '900' => '900 (Black)',
        ];
        
        $text_transforms = [
            'capitalize' => 'Capitalize Each Word',
            'uppercase' => 'Uppercase',
            'line-through' => 'Line Through',
            'underline' => 'Underline',
        ];
        
        /**
         * Helper function to get common control settings
         *
         * @param array $custom_settings Custom settings to override defaults
         * @return array
         */
        $get_common_control_settings = function($custom_settings = []) use ($available_fonts, $font_weights, $text_transforms) {
            $defaults = [
                'font_families' => $available_fonts,
                'font_weights' => $font_weights,
                'text_transforms' => $text_transforms,
            ];
            
            return array_merge($defaults, $custom_settings);
        };
        // Typography Section
        $wp_customize->add_section('saykoai_typography_section', [
            'title'    => __('Typography', 'saykoai'),
            'priority' => 7,
        ]);

        // Base Font Typography (for body, input, select, textarea, li, span)
        $wp_customize->add_setting('base_font_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '400',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 16,
                    'tablet' => 16,
                    'mobile' => 16,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.6,
                    'tablet' => 1.6,
                    'mobile' => 1.6,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0,
                    'tablet' => 0,
                    'mobile' => 0,
                    'unit' => 'rem',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'base_font_typography',
            array_merge($get_common_control_settings(), [
                'label'       => __('Base Font Typography', 'saykoai'),
                'description' => __('Customize the typography for body, input, select, textarea, li, and span elements.', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'base_font_typography',
                'font_size_options' => [
                    'min' => 8,
                    'max' => 100,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 0.5,
                    'max' => 3,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => -2,
                    'max' => 10,
                    'step' => 0.1,
                    'unit' => 'rem',
                ],
            ])
        ));

        // P (Paragraph) Typography
        $wp_customize->add_setting('p_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '400',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 16,
                    'tablet' => 16,
                    'mobile' => 16,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.6,
                    'tablet' => 1.6,
                    'mobile' => 1.6,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0,
                    'tablet' => 0,
                    'mobile' => 0,
                    'unit' => 'rem',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'p_typography',
            array_merge($get_common_control_settings(), [
                'label'       => __('Paragraph (p) Typography', 'saykoai'),
                'description' => __('Customize the typography for paragraph elements.', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'p_typography',
                'font_size_options' => [
                    'min' => 8,
                    'max' => 100,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 0.5,
                    'max' => 3,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => -2,
                    'max' => 10,
                    'step' => 0.1,
                    'unit' => 'rem',
                ],
            ])
        ));

        // H1 Typography
        $wp_customize->add_setting('h1_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '700',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 48,
                    'tablet' => 40,
                    'mobile' => 32,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.1,
                    'tablet' => 1.1,
                    'mobile' => 1.1,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0,
                    'tablet' => 0,
                    'mobile' => 0,
                    'unit' => 'rem',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'h1_typography',
            array_merge($get_common_control_settings(), [
                'label'       => __('H1 Typography', 'saykoai'),
                'description' => __('Customize the typography for H1 headings.', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'h1_typography',
                'font_size_options' => [
                    'min' => 16,
                    'max' => 120,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 0.8,
                    'max' => 2,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => -2,
                    'max' => 10,
                    'step' => 0.1,
                    'unit' => 'rem',
                ],
            ])
        ));

        // H2 Typography
        $wp_customize->add_setting('h2_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '700',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 36,
                    'tablet' => 32,
                    'mobile' => 28,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.2,
                    'tablet' => 1.2,
                    'mobile' => 1.2,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0,
                    'tablet' => 0,
                    'mobile' => 0,
                    'unit' => 'rem',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'h2_typography',
            [
                'label'       => __('H2 Typography', 'saykoai'),
                'description' => __('Customize the typography for H2 headings.', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'h2_typography',
                'font_families' => $available_fonts,
                'font_weights' => $font_weights,
                'text_transforms' => $text_transforms,
                'font_size_options' => [
                    'min' => 14,
                    'max' => 100,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 0.8,
                    'max' => 2,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => -2,
                    'max' => 10,
                    'step' => 0.1,
                    'unit' => 'rem',
                ],
            ]
        ));

        // H3 Typography
        $wp_customize->add_setting('h3_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '600',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 28,
                    'tablet' => 24,
                    'mobile' => 22,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.3,
                    'tablet' => 1.3,
                    'mobile' => 1.3,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0,
                    'tablet' => 0,
                    'mobile' => 0,
                    'unit' => 'rem',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'h3_typography',
            [
                'label'       => __('H3 Typography', 'saykoai'),
                'description' => __('Customize the typography for H3 headings.', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'h3_typography',
                'font_families' => $available_fonts,
                'font_weights' => $font_weights,
                'text_transforms' => $text_transforms,
                'font_size_options' => [
                    'min' => 12,
                    'max' => 80,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 0.8,
                    'max' => 2,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => -2,
                    'max' => 10,
                    'step' => 0.1,
                    'unit' => 'rem',
                ],
            ]
        ));

        // H4 Typography
        $wp_customize->add_setting('h4_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '500',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 24,
                    'tablet' => 20,
                    'mobile' => 18,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.4,
                    'tablet' => 1.4,
                    'mobile' => 1.4,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0,
                    'tablet' => 0,
                    'mobile' => 0,
                    'unit' => 'rem',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'h4_typography',
            [
                'label'       => __('H4 Typography', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'h4_typography',
                'font_families' => $available_fonts,
                'font_weights' => $font_weights,
                'text_transforms' => $text_transforms,
                'font_size_options' => [
                    'min' => 10,
                    'max' => 60,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 0.8,
                    'max' => 2,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => -2,
                    'max' => 10,
                    'step' => 0.1,
                    'unit' => 'rem',
                ],
            ]
        ));

        // H5 Typography
        $wp_customize->add_setting('h5_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '500',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 20,
                    'tablet' => 18,
                    'mobile' => 16,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.4,
                    'tablet' => 1.4,
                    'mobile' => 1.4,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0,
                    'tablet' => 0,
                    'mobile' => 0,
                    'unit' => 'rem',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'h5_typography',
            [
                'label'       => __('H5 Typography', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'h5_typography',
                'font_families' => $available_fonts,
                'font_weights' => $font_weights,
                'text_transforms' => $text_transforms,
                'font_size_options' => [
                    'min' => 8,
                    'max' => 50,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 0.8,
                    'max' => 2,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => -2,
                    'max' => 10,
                    'step' => 0.1,
                    'unit' => 'rem',
                ],
            ]
        ));

        // H6 Typography
        $wp_customize->add_setting('h6_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '500',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 18,
                    'tablet' => 16,
                    'mobile' => 14,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.4,
                    'tablet' => 1.4,
                    'mobile' => 1.4,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0,
                    'tablet' => 0,
                    'mobile' => 0,
                    'unit' => 'rem',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'h6_typography',
            [
                'label'       => __('H6 Typography', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'h6_typography',
                'font_families' => $available_fonts,
                'font_weights' => $font_weights,
                'text_transforms' => $text_transforms,
                'font_size_options' => [
                    'min' => 8,
                    'max' => 40,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 0.8,
                    'max' => 2,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => -2,
                    'max' => 10,
                    'step' => 0.1,
                    'unit' => 'rem',
                ],
            ]
        ));

        // Button Typography
        $wp_customize->add_setting('button_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '500',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 14,
                    'tablet' => 14,
                    'mobile' => 13,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.4,
                    'tablet' => 1.4,
                    'mobile' => 1.4,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0.5,
                    'tablet' => 0.5,
                    'mobile' => 0.5,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'uppercase',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'button_typography',
            [
                'label'       => __('Button Typography', 'saykoai'),
                'description' => __('Customize the typography for buttons, links (a), input[type="submit"], and button elements.', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'button_typography',
                'font_families' => $available_fonts,
                'font_weights' => $font_weights,
                'text_transforms' => $text_transforms,
                'font_size_options' => [
                    'min' => 10,
                    'max' => 24,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 1,
                    'max' => 2,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => -1,
                    'max' => 5,
                    'step' => 0.1,
                    'unit' => 'px',
                ],
            ]
        ));

        // Quote Typography
        $wp_customize->add_setting('quote_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '400',
                'font_style' => 'italic',
                'font_size' => [
                    'desktop' => 18,
                    'tablet' => 16,
                    'mobile' => 16,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.6,
                    'tablet' => 1.6,
                    'mobile' => 1.6,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0,
                    'tablet' => 0,
                    'mobile' => 0,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'quote_typography',
            [
                'label'       => __('Quote Typography', 'saykoai'),
                'description' => __('Customize the typography for blockquote and q elements.', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'quote_typography',
                'font_families' => $available_fonts,
                'font_weights' => $font_weights,
                'text_transforms' => $text_transforms,
                'font_size_options' => [
                    'min' => 12,
                    'max' => 32,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 1.2,
                    'max' => 2,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => -1,
                    'max' => 3,
                    'step' => 0.1,
                    'unit' => 'px',
                ],
            ]
        ));

        // Pullquote Typography
        $wp_customize->add_setting('pullquote_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '300',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 24,
                    'tablet' => 20,
                    'mobile' => 18,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.4,
                    'tablet' => 1.4,
                    'mobile' => 1.4,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 1,
                    'tablet' => 0.8,
                    'mobile' => 0.6,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'pullquote_typography',
            [
                'label'       => __('Pullquote Typography', 'saykoai'),
                'description' => __('Customize the typography for pullquote blocks and highlighted quotes.', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'pullquote_typography',
                'font_families' => $available_fonts,
                'font_weights' => $font_weights,
                'text_transforms' => $text_transforms,
                'font_size_options' => [
                    'min' => 14,
                    'max' => 48,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 1.1,
                    'max' => 1.8,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => 0,
                    'max' => 5,
                    'step' => 0.1,
                    'unit' => 'px',
                ],
            ]
        ));

        // Figcaption Typography
        $wp_customize->add_setting('figcaption_typography', [
            'default'           => json_encode([
                'font_family' => 'Roboto',
                'font_weight' => '400',
                'font_style' => 'normal',
                'font_size' => [
                    'desktop' => 12,
                    'tablet' => 12,
                    'mobile' => 11,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'line_height' => [
                    'desktop' => 1.4,
                    'tablet' => 1.4,
                    'mobile' => 1.4,
                    'unit' => '',
                    '_is_responsive' => true,
                ],
                'letter_spacing' => [
                    'desktop' => 0.5,
                    'tablet' => 0.5,
                    'mobile' => 0.5,
                    'unit' => 'px',
                    '_is_responsive' => true,
                ],
                'text_transform' => [
                    'group1' => 'none',
                    'group2' => 'none'
                ],
                'text_decoration' => 'none',
            ]),
            'sanitize_callback' => ['Saykoai_Font_Selector_Control', 'sanitize_font_selector'],
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Font_Selector_Control(
            $wp_customize,
            'figcaption_typography',
            [
                'label'       => __('Figcaption Typography', 'saykoai'),
                'description' => __('Customize the typography for figcaption elements (image captions).', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'settings'    => 'figcaption_typography',
                'font_families' => $available_fonts,
                'font_weights' => $font_weights,
                'text_transforms' => $text_transforms,
                'font_size_options' => [
                    'min' => 8,
                    'max' => 20,
                    'step' => 1,
                    'unit' => 'px',
                ],
                'line_height_options' => [
                    'min' => 1.2,
                    'max' => 1.8,
                    'step' => 0.05,
                    'unit' => '',
                ],
                'letter_spacing_options' => [
                    'min' => 0,
                    'max' => 2,
                    'step' => 0.1,
                    'unit' => 'px',
                ],
            ]
        ));

        // Fallback Font Family (generic family)
        $wp_customize->add_setting('fallback_font_family', [
            'default'           => 'monospace',
            'sanitize_callback' => 'saykoai_sanitize_fallback_font_family',
            'transport'         => 'refresh',
        ]);

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'fallback_font_family',
            [
                'label'       => __('Fallback Font Family', 'saykoai'),
                'description' => __('Generic fallback family used after custom fonts.', 'saykoai'),
                'section'     => 'saykoai_typography_section',
                'choices'     => [
                    'sans-serif' => 'sans-serif',
                    'serif'      => 'serif',
                    'monospace'  => 'monospace',
                    'cursive'    => 'cursive',
                    'fantasy'    => 'fantasy',
                ],
            ]
        ));

    }
}

/**
 * Sanitize float value
 *
 * @param float $input Value to sanitize.
 * @return float Sanitized value.
 */
function saykoai_sanitize_float($input) {
    return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
}

/**
 * Sanitize fallback font family value
 *
 * @param string $input Selected generic family.
 * @return string Sanitized generic family.
 */
function saykoai_sanitize_fallback_font_family($input) {
    $allowed = array('sans-serif', 'serif', 'monospace', 'cursive', 'fantasy');
    $input = is_string($input) ? strtolower(trim($input)) : '';
    return in_array($input, $allowed, true) ? $input : 'sans-serif';
}

/**
 * Build a responsive typography node for default values.
 *
 * @param mixed  $desktop Desktop value.
 * @param mixed  $tablet  Tablet value.
 * @param mixed  $mobile  Mobile value.
 * @param string $unit    CSS unit.
 * @return array
 */
function saykoai_typography_responsive_default( $desktop, $tablet, $mobile, $unit = 'px' ) {
	return array(
		'desktop'        => $desktop,
		'tablet'         => $tablet,
		'mobile'         => $mobile,
		'unit'           => $unit,
		'_is_responsive' => true,
	);
}

/**
 * Registry of default typography values keyed by Customizer setting ID.
 *
 * @return array<string, array>
 */
function saykoai_get_typography_defaults_registry() {
	static $registry = null;

	if ( null !== $registry ) {
		return $registry;
	}

	$none_transform = array(
		'group1' => 'none',
		'group2' => 'none',
	);

	$registry = array(
		'base_font_typography'  => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '400',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 16, 16, 16 ),
			'line_height'     => saykoai_typography_responsive_default( 1.6, 1.6, 1.6, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0, 0, 0, 'rem' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
		'p_typography'          => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '400',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 16, 16, 16 ),
			'line_height'     => saykoai_typography_responsive_default( 1.6, 1.6, 1.6, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0, 0, 0, 'rem' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
		'h1_typography'         => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '700',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 48, 40, 32 ),
			'line_height'     => saykoai_typography_responsive_default( 1.1, 1.1, 1.1, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0, 0, 0, 'rem' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
		'h2_typography'         => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '700',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 36, 32, 28 ),
			'line_height'     => saykoai_typography_responsive_default( 1.2, 1.2, 1.2, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0, 0, 0, 'rem' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
		'h3_typography'         => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '600',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 28, 24, 22 ),
			'line_height'     => saykoai_typography_responsive_default( 1.3, 1.3, 1.3, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0, 0, 0, 'rem' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
		'h4_typography'         => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '500',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 24, 20, 18 ),
			'line_height'     => saykoai_typography_responsive_default( 1.4, 1.4, 1.4, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0, 0, 0, 'rem' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
		'h5_typography'         => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '500',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 20, 18, 16 ),
			'line_height'     => saykoai_typography_responsive_default( 1.4, 1.4, 1.4, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0, 0, 0, 'rem' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
		'h6_typography'         => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '500',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 18, 16, 14 ),
			'line_height'     => saykoai_typography_responsive_default( 1.4, 1.4, 1.4, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0, 0, 0, 'rem' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
		'button_typography'     => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '500',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 14, 14, 13 ),
			'line_height'     => saykoai_typography_responsive_default( 1.4, 1.4, 1.4, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0.5, 0.5, 0.5, 'px' ),
			'text_transform'  => array(
				'group1' => 'uppercase',
				'group2' => 'none',
			),
			'text_decoration' => 'none',
		),
		'quote_typography'      => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '400',
			'font_style'      => 'italic',
			'font_size'       => saykoai_typography_responsive_default( 18, 16, 16 ),
			'line_height'     => saykoai_typography_responsive_default( 1.6, 1.6, 1.6, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0, 0, 0, 'px' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
		'pullquote_typography'  => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '300',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 24, 20, 18 ),
			'line_height'     => saykoai_typography_responsive_default( 1.4, 1.4, 1.4, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 1, 0.8, 0.6, 'px' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
		'figcaption_typography' => array(
			'font_family'     => 'Roboto',
			'font_weight'     => '400',
			'font_style'      => 'normal',
			'font_size'       => saykoai_typography_responsive_default( 12, 12, 11 ),
			'line_height'     => saykoai_typography_responsive_default( 1.4, 1.4, 1.4, '' ),
			'letter_spacing'  => saykoai_typography_responsive_default( 0.5, 0.5, 0.5, 'px' ),
			'text_transform'  => $none_transform,
			'text_decoration' => 'none',
		),
	);

	return $registry;
}

/**
 * Get default typography data for a Customizer setting.
 *
 * @param string $setting_name Customizer setting ID.
 * @return array|null
 */
function saykoai_get_typography_default_data( $setting_name ) {
	$registry = saykoai_get_typography_defaults_registry();

	return isset( $registry[ $setting_name ] ) ? $registry[ $setting_name ] : null;
}

/**
 * Get default typography JSON for a Customizer setting.
 *
 * Used when theme_mod is empty on fresh install so front-end CSS variables still output.
 *
 * @param string $setting_name Customizer setting ID.
 * @return string JSON string or empty string.
 */
function saykoai_get_default_typography_json( $setting_name ) {
	$data = saykoai_get_typography_default_data( $setting_name );

	return $data ? wp_json_encode( $data ) : '';
}

/**
 * Get default base font typography (used when theme_mod is empty on fresh install).
 *
 * @return string JSON-encoded default typography.
 */
function saykoai_get_default_base_font_typography() {
	return saykoai_get_default_typography_json( 'base_font_typography' );
}
