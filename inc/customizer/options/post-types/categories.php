<?php
/**
 * Categories Customizer Settings (Post Types panel)
 *
 * @package SaykoAI
 */

class SaykoAI_Categories_Customizer {
    public function __construct( WP_Customize_Manager $wp_customize ) {
        $this->register_categories_settings( $wp_customize );
    }

    private function register_categories_settings( WP_Customize_Manager $wp_customize ) {
        $read_more_defaults = function_exists( 'saykoai_get_archive_read_more_color_defaults' )
            ? saykoai_get_archive_read_more_color_defaults()
            : array(
                'bg_color'           => '#66c71c',
                'bg_hover_color'     => '#52a816',
                'border_color'       => '#66c71c',
                'border_hover_color' => '#52a816',
            );

        // Categories Section
        $wp_customize->add_section( 'saykoai_categories_section', array(
            'title'    => __( 'Categories', 'saykoai' ),
            'priority' => 54, // After Single Post section
        ) );

        // Add Categories Tabs Control
        $wp_customize->add_setting('categories_tabs', array(
            'default' => 'general',
            'sanitize_callback' => 'saykoai_sanitize_select',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_React_Tabs_Control(
            $wp_customize,
            'categories_tabs',
            array(
                'label' => __('Categories Settings', 'saykoai'),
                'description' => __('Customize category page appearance and layout.', 'saykoai'),
                'section' => 'saykoai_categories_section',
                'tabs' => array(
                    'general' => array(
                        'title' => __('General', 'saykoai'),
                        'description' => __('General category display settings.', 'saykoai'),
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

        // Show Category Title Toggle
        $wp_customize->add_setting('categories_show_title', array(
            'default'           => saykoai_get_archive_show_title_default(),
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'categories_show_title',
                array(
                'label'       => __('Show Category Title', 'saykoai'),
                'description' => __('Display the category title on category pages.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
            )
        ));

        // Category Layout (SVG Radio designs)
        $wp_customize->add_setting('categories_layout', array(
            'default'           => saykoai_get_archive_layout_default_json(),
            'sanitize_callback' => 'Saykoai_Svg_Radio_Button_Control::sanitize_svg_radio_button',
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Svg_Radio_Button_Control(
            $wp_customize,
            'categories_layout',
            [
                'label'       => __('Category Layout', 'saykoai'),
                'description' => __('Choose how to display category posts.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
                'columns'     => 2,
                'options'     => [
                    [
                        'value' => 'normal',
                        'tooltip' => __('Normal - Image left, content right', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#F3F4F6"/>
                                    <rect x="8" y="12" width="25" height="18" rx="2" fill="#6B7280"/>
                                    <rect x="38" y="12" width="50" height="4" rx="1" fill="#374151"/>
                                    <rect x="38" y="18" width="35" height="3" rx="1" fill="#9CA3AF"/>
                                    <rect x="38" y="24" width="45" height="2" rx="1" fill="#D1D5DB"/>
                                    <rect x="38" y="27" width="30" height="2" rx="1" fill="#D1D5DB"/>
                                    </svg>'
                    ],
                    [
                        'value' => 'classic',
                        'tooltip' => __('Classic - Image top, content below', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#F3F4F6"/>
                                    <rect x="8" y="8" width="84" height="20" rx="2" fill="#6B7280"/>
                                    <rect x="8" y="32" width="60" height="4" rx="1" fill="#374151"/>
                                    <rect x="8" y="38" width="45" height="3" rx="1" fill="#9CA3AF"/>
                                    <rect x="8" y="44" width="70" height="2" rx="1" fill="#D1D5DB"/>
                                    <rect x="8" y="48" width="50" height="2" rx="1" fill="#D1D5DB"/>
                                    </svg>'
                    ],
                    [
                    'value' => 'grid',
                        'tooltip' => __('Grid - Three column layout', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#F3F4F6"/>
                                    <rect x="6" y="8" width="26" height="44" rx="2" fill="#6B7280"/>
                                    <rect x="37" y="8" width="26" height="44" rx="2" fill="#6B7280"/>
                                    <rect x="68" y="8" width="26" height="44" rx="2" fill="#6B7280"/>
                                    <rect x="8" y="32" width="22" height="2" rx="1" fill="#F3F4F6"/>
                                    <rect x="39" y="32" width="22" height="2" rx="1" fill="#F3F4F6"/>
                                    <rect x="70" y="32" width="22" height="2" rx="1" fill="#F3F4F6"/>
                                    </svg>'
                    ],
                    [
                        'value' => 'advanced-grid',
                        'tooltip' => __('Advanced Grid - 2-3-2 layout pattern', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#F3F4F6"/>
                                    <!-- Top row: 2 items -->
                                    <rect x="6" y="6" width="42" height="14" rx="1" fill="#6B7280"/>
                                    <rect x="52" y="6" width="42" height="14" rx="1" fill="#6B7280"/>
                                    <!-- Middle row: 3 items -->
                                    <rect x="6" y="23" width="27" height="14" rx="1" fill="#374151"/>
                                    <rect x="36" y="23" width="28" height="14" rx="1" fill="#374151"/>
                                    <rect x="67" y="23" width="27" height="14" rx="1" fill="#374151"/>
                                    <!-- Bottom row: 2 items -->
                                    <rect x="6" y="40" width="42" height="14" rx="1" fill="#6B7280"/>
                                    <rect x="52" y="40" width="42" height="14" rx="1" fill="#6B7280"/>
                    </svg>'
                    ],
                    [
                        'value' => 'gutenberg',
                        'tooltip' => __('Gutenberg - Page built with the block editor', 'saykoai'),
                        'svg' => '<svg width="100" height="60" class="w-[80px]" viewBox="0 0 100 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="100" height="60" rx="4" fill="#F3F4F6"/>
                                    <rect x="8" y="8" width="84" height="5" rx="1" fill="#9CA3AF"/>
                                    <rect x="8" y="16" width="28" height="18" rx="1.5" fill="#6B7280"/>
                                    <rect x="40" y="16" width="52" height="8" rx="1" fill="#374151"/>
                                    <rect x="40" y="26" width="36" height="8" rx="1" fill="#9CA3AF"/>
                                    <rect x="8" y="38" width="84" height="5" rx="1" fill="#D1D5DB"/>
                                    <rect x="8" y="46" width="48" height="6" rx="1" fill="#D1D5DB"/>
                                    <rect x="58" y="46" width="34" height="6" rx="1" fill="#E5E7EB"/>
                                    </svg>'
                    ],
                ],
            ]
        ));

        // Template Builder layouts (saykoai_template meta: Driver Type — Layout)
        $wp_customize->add_setting( 'saykoai_active_category_layout', array(
            'default'           => '',
            'transport'         => 'postMessage',
            'sanitize_callback' => array( 'Saykoai_Select_Box_Control', 'sanitize_select_box' ),
        ) );

        $category_layout_template_choices = array( '' => __( '— Default —', 'saykoai' ) );
        $category_layout_templates = get_posts( array(
            'post_type'      => 'saykoai_template',
            'posts_per_page' => -1,
            'post_status'    => array( 'publish', 'draft' ),
            'orderby'        => 'title',
            'order'          => 'ASC',
            'meta_key'       => 'saykoai_template_driver_type',
            'meta_value'     => 'layout',
        ) );
        if ( ! is_wp_error( $category_layout_templates ) ) {
            foreach ( $category_layout_templates as $layout_tpl ) {
                if ( ! $layout_tpl || ! is_object( $layout_tpl ) || ! isset( $layout_tpl->ID ) ) {
                    continue;
                }
                $category_layout_template_choices[ (string) $layout_tpl->ID ] = $layout_tpl->post_title . ( 'publish' === $layout_tpl->post_status ? '' : ' (' . ucfirst( $layout_tpl->post_status ) . ')' );
            }
        }

        $wp_customize->add_control( new Saykoai_Select_Box_Control(
            $wp_customize,
            'saykoai_active_category_layout',
            array(
                'label'             => __( 'Layout Template', 'saykoai' ),
                'description'       => __( 'Lists Template Builder items with Driver Type set to Layout. Used with the Gutenberg category layout.', 'saykoai' ),
                'section'           => 'saykoai_categories_section',
                'choices'           => $category_layout_template_choices,
                'active_callback'   => static function ( WP_Customize_Control $control ) {
                    $setting = $control->manager->get_setting( 'categories_layout' );
                    if ( ! $setting ) {
                        return false;
                    }
                    $raw  = $setting->value();
                    $data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
                    return is_array( $data ) && isset( $data['selected'] ) && 'gutenberg' === $data['selected'];
                },
            )
        ) );

        // Show Post Image Toggle
        $wp_customize->add_setting('categories_show_image', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'categories_show_image',
            array(
                'label'       => __('Show Post Image', 'saykoai'),
                'description' => __('Display the featured image for each post.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
            )
        ));

        // Show Post Title Toggle
        $wp_customize->add_setting('categories_show_post_title', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'categories_show_post_title',
            array(
                'label'       => __('Show Post Title', 'saykoai'),
                'description' => __('Display the title for each post.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
            )
        ));

        // Show Post Description/Excerpt Toggle
        $wp_customize->add_setting('categories_show_excerpt', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'categories_show_excerpt',
            array(
                'label'       => __('Show Post Description', 'saykoai'),
                'description' => __('Display the excerpt or description for each post.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
            )
        ));

        // Show Publication Date Toggle
        $wp_customize->add_setting('categories_show_date', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'categories_show_date',
                array(
                'label'       => __('Show Publication Date', 'saykoai'),
                'description' => __('Display the publication date for each post.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
            )
        ));

        // Show Read More Button Toggle
        $wp_customize->add_setting('categories_show_read_more', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'categories_show_read_more',
                array(
                'label'       => __('Show Read More Button', 'saykoai'),
                'description' => __('Display a "Read More" button for each post.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
            )
        ));

        // Show Post Reading Time Toggle
        $wp_customize->add_setting('categories_show_reading_time', array(
            'default'           => true,
            'transport'         => 'postMessage',
            'sanitize_callback' => 'wp_validate_boolean',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'categories_show_reading_time',
            array(
                'label'       => __('Show Post Reading Time', 'saykoai'),
                'description' => __('Display estimated reading time for each post.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
            )
        ));

        // Read More Button Text
        $wp_customize->add_setting('categories_read_more_text', array(
            'default'           => __('Read More', 'saykoai'),
            'transport'         => 'postMessage',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control('categories_read_more_text', array(
            'type'        => 'text',
            'section'     => 'saykoai_categories_section',
            'label'       => __('Read More Button Text', 'saykoai'),
            'description' => __('Enter the text to display on the Read More button.', 'saykoai'),
            'input_attrs' => array(
                'placeholder' => __('Read More', 'saykoai'),
            ),
        ));

        // Post card design (archive / search cards)
        $wp_customize->add_setting( 'categories_card_design', array(
            'default'           => saykoai_get_archive_card_design_default(),
            'transport'         => 'refresh',
            'sanitize_callback' => static function ( $value ) {
                $value = Saykoai_Select_Box_Control::sanitize_select_box( $value );
                return in_array( $value, array( 'standard', 'editorial' ), true ) ? $value : 'standard';
            },
        ) );

        $wp_customize->add_control( new Saykoai_Select_Box_Control(
            $wp_customize,
            'categories_card_design',
            array(
                'label'       => __( 'Post card design', 'saykoai' ),
                'description' => __( 'Standard matches the current card. Editorial uses image on top, category badge, date and reading time on one line, title, excerpt, and a text “Read more” link.', 'saykoai' ),
                'section'     => 'saykoai_categories_section',
                'choices'     => array(
                    'standard'  => __( 'Standard (current)', 'saykoai' ),
                    'editorial' => __( 'Editorial (hero card)', 'saykoai' ),
                ),
            )
        ) );

        $card_gap_default = function_exists( 'saykoai_get_archive_card_gap_default' ) ? saykoai_get_archive_card_gap_default() : 25;

        $wp_customize->add_setting( 'categories_row_gap', array(
            'default'           => $card_gap_default,
            'transport'         => 'postMessage',
            'sanitize_callback' => array( 'Saykoai_Number_Input_Control', 'sanitize_number_input' ),
        ) );

        $wp_customize->add_control( new Saykoai_Number_Input_Control(
            $wp_customize,
            'categories_row_gap',
            array(
                'label'       => __( 'Row Gap', 'saykoai' ),
                'description' => __( 'Vertical spacing between post cards.', 'saykoai' ),
                'section'     => 'saykoai_categories_section',
                'min'         => 0,
                'max'         => 200,
                'step'        => 1,
                'unit'        => 'px',
            )
        ) );

        $wp_customize->add_setting( 'categories_column_gap', array(
            'default'           => $card_gap_default,
            'transport'         => 'postMessage',
            'sanitize_callback' => array( 'Saykoai_Number_Input_Control', 'sanitize_number_input' ),
        ) );

        $wp_customize->add_control( new Saykoai_Number_Input_Control(
            $wp_customize,
            'categories_column_gap',
            array(
                'label'       => __( 'Column Gap', 'saykoai' ),
                'description' => __( 'Horizontal spacing between post cards.', 'saykoai' ),
                'section'     => 'saykoai_categories_section',
                'min'         => 0,
                'max'         => 200,
                'step'        => 1,
                'unit'        => 'px',
            )
        ) );

        // ===========================================
        // DESIGN TAB
        // ===========================================

        // Number of Posts
        $wp_customize->add_setting('categories_posts_per_page', array(
            'default' => saykoai_get_archive_posts_per_page_default(),
            'transport' => 'refresh', // Requires page refresh to change query
            'sanitize_callback' => array('Saykoai_Number_Input_Control', 'sanitize_number_input'),
        ));

        $wp_customize->add_control(new Saykoai_Number_Input_Control(
            $wp_customize,
            'categories_posts_per_page',
                array(
                'label' => __('Number of Posts', 'saykoai'),
                'description' => __('Set how many posts to display per page on category/archive pages.', 'saykoai'),
                'section' => 'saykoai_categories_section',
                'min' => 1,
                'max' => 50,
                'step' => 1,
                'unit' => '',
            )
        ));

        // Archive Page Padding
        $wp_customize->add_setting( 'archive_page_padding', [
            'default'           => wp_json_encode( [ 'top' => 6, 'right' => 0, 'bottom' => 6, 'left' => 0, 'linked' => true, 'unit' => 'rem' ] ),
            'sanitize_callback' => [ 'Saykoai_Spacing_Control', 'sanitize_spacing' ],
            'transport'         => 'postMessage',
        ] );
        $wp_customize->add_control( new Saykoai_Spacing_Control(
            $wp_customize,
            'archive_page_padding',
            [
                'label'       => __( 'Padding', 'saykoai' ),
                'description' => __( 'Padding for archive page.', 'saykoai' ),
                'section'     => 'saykoai_categories_section',
                'units'       => [ 'px', 'em', 'rem', '%' ],
            ]
        ) );

        // Category Page Title Color (for the main category/archive title)
        $wp_customize->add_setting('categories_page_title_color', [
            'default'           => '#1f2937',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'categories_page_title_color',
            [
                'label'       => __('Category Title Color', 'saykoai'),
                'description' => __('Set the color for the category/archive page title.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Post Cards Background Color
        $wp_customize->add_setting('categories_card_bg_color', [
            'default'           => '#ffffff',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'categories_card_bg_color',
            [
                'label'       => __('Post Cards Background', 'saykoai'),
                'description' => __('Set the background color for post cards.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Post Title Heading Tag
        $wp_customize->add_setting( 'categories_post_title_tag', array(
            'default'           => 'h5',
            'transport'         => 'refresh',
            'sanitize_callback' => static function ( $value ) {
                $value = Saykoai_Select_Box_Control::sanitize_select_box( $value );
                return in_array( $value, array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ), true ) ? $value : 'h5';
            },
        ) );

        $wp_customize->add_control( new Saykoai_Select_Box_Control(
            $wp_customize,
            'categories_post_title_tag',
            array(
                'label'       => __( 'Post Title Heading Tag', 'saykoai' ),
                'description' => __( 'Choose the HTML heading tag used for post titles in category/archive cards.', 'saykoai' ),
                'section'     => 'saykoai_categories_section',
                'choices'     => array(
                    'h1' => __( 'H1', 'saykoai' ),
                    'h2' => __( 'H2', 'saykoai' ),
                    'h3' => __( 'H3', 'saykoai' ),
                    'h4' => __( 'H4', 'saykoai' ),
                    'h5' => __( 'H5', 'saykoai' ),
                    'h6' => __( 'H6', 'saykoai' ),
                ),
            )
        ) );

        // Post Title Link Typography
        $font_manager    = SaykoAI_Font_Manager::get_instance();
        $available_fonts = $font_manager->get_all_fonts();
        $font_weights    = array(
            '100' => '100 (Thin)',
            '200' => '200 (Extra Light)',
            '300' => '300 (Light)',
            '400' => '400 (Regular)',
            '500' => '500 (Medium)',
            '600' => '600 (Semi Bold)',
            '700' => '700 (Bold)',
            '800' => '800 (Extra Bold)',
            '900' => '900 (Black)',
        );
        $text_transforms = array(
            'capitalize'    => 'Capitalize Each Word',
            'uppercase'     => 'Uppercase',
            'line-through'  => 'Line Through',
            'underline'     => 'Underline',
        );

        $wp_customize->add_setting( 'categories_post_title_link_typography', array(
            'default'           => '',
            'sanitize_callback' => array( 'Saykoai_Font_Selector_Control', 'sanitize_font_selector' ),
            'transport'         => 'refresh',
        ) );

        $wp_customize->add_control( new Saykoai_Font_Selector_Control(
            $wp_customize,
            'categories_post_title_link_typography',
            array(
                'label'                  => __( 'Post Title Link Typography', 'saykoai' ),
                'description'            => __( 'Customize typography for the link inside category post title headings.', 'saykoai' ),
                'section'                => 'saykoai_categories_section',
                'settings'               => 'categories_post_title_link_typography',
                'font_families'          => $available_fonts,
                'font_weights'           => $font_weights,
                'text_transforms'        => $text_transforms,
                'font_size_options'      => array(
                    'min'  => 8,
                    'max'  => 100,
                    'step' => 1,
                    'unit' => 'px',
                ),
                'line_height_options'    => array(
                    'min'  => 0.5,
                    'max'  => 3,
                    'step' => 0.05,
                    'unit' => '',
                ),
                'letter_spacing_options' => array(
                    'min'  => -2,
                    'max'  => 10,
                    'step' => 0.1,
                    'unit' => 'px',
                ),
            )
        ) );

         // Article Title Colors (Two-color button: main and hover)
         $wp_customize->add_setting('categories_title_color', [
            'default'           => '#1f2937',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);
        $wp_customize->add_setting('categories_title_hover_color', [
            'default'           => '#2563eb',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'categories_title_color_pair',
                [
                    'label'       => __('Article Title Colors', 'saykoai'),
                    'description' => __('Set the normal and hover colors for article titles.', 'saykoai'),
                    'section'     => 'saykoai_categories_section',
                    'settings'    => [
                        'first'  => 'categories_title_color',
                        'second' => 'categories_title_hover_color',
                    ],
                    'first_label'  => __('Normal', 'saykoai'),
                    'second_label' => __('Hover', 'saykoai'),
                    'size'         => 26,
                    'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                    'default_gradients' => [],
                ]
            )
        );

        // Article Description Color
        $wp_customize->add_setting('categories_description_color', [
            'default' => '#6b7280',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport' => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'categories_description_color',
            [
                'label' => __('Article Description Color', 'saykoai'),
                'description' => __('Set the color for article descriptions/excerpts.', 'saykoai'),
                'section' => 'saykoai_categories_section',
                'size' => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Article Date Color
        $wp_customize->add_setting('categories_date_color', [
            'default' => '#9ca3af',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport' => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'categories_date_color',
            [
                'label' => __('Article Date Color', 'saykoai'),
                'description' => __('Set the color for article publication dates.', 'saykoai'),
                'section' => 'saykoai_categories_section',
                'size' => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Post Reading Time Color
        $wp_customize->add_setting('categories_reading_time_color', [
            'default'           => '#9ca3af',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'categories_reading_time_color',
            [
                'label' => __('Post Reading Time Color', 'saykoai'),
                'description' => __('Set the color for post reading time text and icon.', 'saykoai'),
                'section' => 'saykoai_categories_section',
                'size' => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));
        // Post Cards Border Radius (Spacing Control)
        $wp_customize->add_setting('categories_card_border_radius', array(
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
            'categories_card_border_radius',
            array(
                'label' => __('Border Radius', 'saykoai'),
                'description' => __('Set the border radius for each corner of post cards.', 'saykoai'),
                'section' => 'saykoai_categories_section',
                'is_responsive' => true,
            )
        ));

        // Image Border Radius (Spacing Control)
        $wp_customize->add_setting('categories_image_border_radius', array(
            'default' => json_encode([
                'desktop' => ['top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px'],
                'tablet' => ['top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px'],
                'mobile' => ['top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px'],
                '_is_responsive' => true,
            ]),
            'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'categories_image_border_radius',
                array(
                'label' => __('Image Border Radius', 'saykoai'),
                'description' => __('Set the border radius for each corner of post images.', 'saykoai'),
                'section' => 'saykoai_categories_section',
                'is_responsive' => true,
            )
        ));

        // Border Style Select
        $wp_customize->add_setting('categories_border_style', array(
            'default' => 'none',
            'sanitize_callback' => 'Saykoai_Select_Box_Control::sanitize_select_box',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Select_Box_Control(
            $wp_customize,
            'categories_border_style',
                array(
                'label' => __('Border Style', 'saykoai'),
                'description' => __('Choose the border style for post cards.', 'saykoai'),
                'section' => 'saykoai_categories_section',
                'choices' => array(
                    'none' => __('None', 'saykoai'),
                    'solid' => __('Solid', 'saykoai'),
                    'dashed' => __('Dashed', 'saykoai'),
                    'dotted' => __('Dotted', 'saykoai'),
                    'double' => __('Double', 'saykoai'),
                    'groove' => __('Groove', 'saykoai'),
                    'ridge' => __('Ridge', 'saykoai'),
                    'inset' => __('Inset', 'saykoai'),
                    'outset' => __('Outset', 'saykoai'),
                ),
            )
        ));

        // Border Width (Spacing Control)
        $wp_customize->add_setting('categories_border_width', array(
            'default' => json_encode([
                'desktop' => ['top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px'],
                'tablet' => ['top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px'],
                'mobile' => ['top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px'],
                '_is_responsive' => true,
            ]),
            'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'categories_border_width',
                array(
                'label' => __('Border Width', 'saykoai'),
                'description' => __('Set the border width for each side of post cards.', 'saykoai'),
                'section' => 'saykoai_categories_section',
                'is_responsive' => true,
            )
        ));

        // Border Color
        $wp_customize->add_setting('categories_border_color', [
            'default'           => '#e5e7eb',
            'sanitize_callback' => 'saykoai_sanitize_color',
            'transport'         => 'postMessage',
        ]);

        $wp_customize->add_control(new SaykoAI_Color_Button_Control(
            $wp_customize,
            'categories_border_color',
            [
                'label'       => __('Border Color', 'saykoai'),
                'description' => __('Set the border color for post cards.', 'saykoai'),
                'section'     => 'saykoai_categories_section',
                'size'        => 26,
                'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                'default_gradients' => [],
            ]
        ));

        // Post Cards Spacing (inner padding only)
        $wp_customize->add_setting('categories_card_spacing', array(
            'default' => function_exists( 'saykoai_get_archive_card_spacing_default_json' ) ? saykoai_get_archive_card_spacing_default_json() : json_encode([
                'desktop' => ['top' => 30, 'right' => 30, 'bottom' => 30, 'left' => 30, 'linked' => false, 'unit' => 'px'],
                'tablet' => ['top' => 30, 'right' => 30, 'bottom' => 30, 'left' => 30, 'linked' => false, 'unit' => 'px'],
                'mobile' => ['top' => 30, 'right' => 30, 'bottom' => 30, 'left' => 30, 'linked' => false, 'unit' => 'px'],
                '_is_responsive' => true,
            ]),
            'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Spacing_Control(
            $wp_customize,
            'categories_card_spacing',
                array(
                'label' => __('Post Cards Spacing', 'saykoai'),
                'description' => __('Set the inner padding inside each post card.', 'saykoai'),
                'section' => 'saykoai_categories_section',
                'is_responsive' => true,
            )
        ));

         // Read More Button Background Colors (Two-color button: main and hover)
         $wp_customize->add_setting('categories_read_more_bg_color', [
             'default'           => $read_more_defaults['bg_color'],
             'sanitize_callback' => 'saykoai_sanitize_color',
             'transport'         => 'postMessage',
         ]);
         $wp_customize->add_setting('categories_read_more_bg_hover_color', [
             'default'           => $read_more_defaults['bg_hover_color'],
             'sanitize_callback' => 'saykoai_sanitize_color',
             'transport'         => 'postMessage',
         ]);

         $wp_customize->add_control(
             new SaykoAI_Color_Button_Pair_Control(
                 $wp_customize,
                 'categories_read_more_bg_color_pair',
                 [
                     'label'       => __('Read More Button Background', 'saykoai'),
                     'description' => __('Set the normal and hover background colors for the Read More button.', 'saykoai'),
                     'section'     => 'saykoai_categories_section',
                     'settings'    => [
                         'first'  => 'categories_read_more_bg_color',
                         'second' => 'categories_read_more_bg_hover_color',
                     ],
                     'first_label'  => __('Normal', 'saykoai'),
                     'second_label' => __('Hover', 'saykoai'),
                     'size'         => 26,
                     'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                     'default_gradients' => [],
                 ]
             )
         );

         // Read More Button Text Colors (Two-color button: main and hover)
         $wp_customize->add_setting('categories_read_more_text_color', [
             'default'           => '#ffffff',
             'sanitize_callback' => 'saykoai_sanitize_color',
             'transport'         => 'postMessage',
         ]);
         $wp_customize->add_setting('categories_read_more_text_hover_color', [
             'default'           => '#ffffff',
             'sanitize_callback' => 'saykoai_sanitize_color',
             'transport'         => 'postMessage',
         ]);

         $wp_customize->add_control(
             new SaykoAI_Color_Button_Pair_Control(
                 $wp_customize,
                 'categories_read_more_text_color_pair',
                 [
                     'label'       => __('Read More Button Text', 'saykoai'),
                     'description' => __('Set the normal and hover text colors for the Read More button.', 'saykoai'),
                     'section'     => 'saykoai_categories_section',
                     'settings'    => [
                         'first'  => 'categories_read_more_text_color',
                         'second' => 'categories_read_more_text_hover_color',
                     ],
                     'first_label'  => __('Normal', 'saykoai'),
                     'second_label' => __('Hover', 'saykoai'),
                     'size'         => 26,
                     'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
                     'default_gradients' => [],
                 ]
             )
         );

         // Read More Button Border Radius (Spacing Control)
         $wp_customize->add_setting('categories_read_more_border_radius', array(
             'default' => json_encode([
                 'desktop' => ['top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px'],
                 'tablet' => ['top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px'],
                 'mobile' => ['top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'unit' => 'px'],
                 '_is_responsive' => true,
             ]),
             'sanitize_callback' => array('Saykoai_Spacing_Control', 'sanitize_spacing'),
             'transport' => 'postMessage',
         ));

         $wp_customize->add_control(new Saykoai_Spacing_Control(
             $wp_customize,
             'categories_read_more_border_radius',
             array(
                 'label' => __('Read More Button Border Radius', 'saykoai'),
                 'description' => __('Set the border radius for each corner of the Read More button.', 'saykoai'),
                 'section' => 'saykoai_categories_section',
                 'is_responsive' => true,
             )
         ));

         // Read More Button Border Style Select
         $wp_customize->add_setting('categories_read_more_border_style', array(
             'default' => 'solid',
             'sanitize_callback' => 'Saykoai_Select_Box_Control::sanitize_select_box',
             'transport' => 'postMessage',
         ));

         $wp_customize->add_control(new Saykoai_Select_Box_Control(
             $wp_customize,
             'categories_read_more_border_style',
             array(
                 'label' => __('Read More Button Border Style', 'saykoai'),
                 'description' => __('Choose the border style for the Read More button.', 'saykoai'),
                 'section' => 'saykoai_categories_section',
                 'choices' => array(
                     'none' => __('None', 'saykoai'),
                     'solid' => __('Solid', 'saykoai'),
                     'dashed' => __('Dashed', 'saykoai'),
                     'dotted' => __('Dotted', 'saykoai'),
                     'double' => __('Double', 'saykoai'),
                     'groove' => __('Groove', 'saykoai'),
                     'ridge' => __('Ridge', 'saykoai'),
                     'inset' => __('Inset', 'saykoai'),
                     'outset' => __('Outset', 'saykoai'),
                 ),
             )
         ));

         // Read More Button Border Width (Number Input)
         $wp_customize->add_setting('categories_read_more_border_width', array(
             'default' => 1,
             'transport' => 'postMessage',
             'sanitize_callback' => array('Saykoai_Number_Input_Control', 'sanitize_number_input'),
         ));

         $wp_customize->add_control(new Saykoai_Number_Input_Control(
             $wp_customize,
             'categories_read_more_border_width',
             array(
                 'label' => __('Read More Button Border Width', 'saykoai'),
                 'description' => __('Set the border width for the Read More button.', 'saykoai'),
                 'section' => 'saykoai_categories_section',
                 'min' => 0,
                 'max' => 10,
                 'step' => 1,
                 'unit' => 'px',
             )
         ));

         // Read More Button Border Colors (Two-color button: main and hover)
         $wp_customize->add_setting('categories_read_more_border_color', [
             'default'           => $read_more_defaults['border_color'],
             'sanitize_callback' => 'saykoai_sanitize_color',
             'transport'         => 'postMessage',
         ]);
         $wp_customize->add_setting('categories_read_more_border_hover_color', [
             'default'           => $read_more_defaults['border_hover_color'],
             'sanitize_callback' => 'saykoai_sanitize_color',
             'transport'         => 'postMessage',
         ]);

         $wp_customize->add_control(
             new SaykoAI_Color_Button_Pair_Control(
                 $wp_customize,
                 'categories_read_more_border_color_pair',
                 [
                     'label'       => __('Read More Button Border Colors', 'saykoai'),
                     'description' => __('Set the normal and hover border colors for the Read More button.', 'saykoai'),
                     'section'     => 'saykoai_categories_section',
                     'settings'    => [
                         'first'  => 'categories_read_more_border_color',
                         'second' => 'categories_read_more_border_hover_color',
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
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_show_title', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_layout', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('saykoai_active_category_layout', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_show_image', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_show_post_title', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_show_excerpt', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_show_date', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_show_read_more', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_show_reading_time', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_read_more_text', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_card_design', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_row_gap', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_column_gap', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_posts_per_page', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_page_title_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_card_bg_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_card_border_radius', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_image_border_radius', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_border_style', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_border_width', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_border_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_card_spacing', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_post_title_tag', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_post_title_link_typography', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_title_color_pair', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_description_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_date_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_reading_time_color', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_read_more_bg_color_pair', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_read_more_text_color_pair', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_read_more_border_radius', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_read_more_border_style', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_read_more_border_width', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('categories_read_more_border_color_pair', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('archive_page_padding', 'design');
    }
}