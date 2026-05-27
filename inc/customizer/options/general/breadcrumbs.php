<?php
/**
 * Breadcrumbs Section (General > Breadcrumbs)
 *
 * @package SaykoAI
 */

class SaykoAI_Breadcrumbs_Customizer {
    public function __construct( $wp_customize ) {
        $this->register_section( $wp_customize );

        if ( isset( $wp_customize->selective_refresh ) ) {
            $wp_customize->selective_refresh->add_partial(
                'saykoai_single_post_breadcrumb_partial',
                array(
                    'selector'            => '.sa-single-breadcrumb',
                    'settings'            => array(
                        'breadcrumb_separator_icon',
                        'breadcrumb_home_page',
                        'breadcrumb_single_taxonomy',
                        'breadcrumb_blog_page',
                    ),
                    'container_inclusive' => true,
                    'render_callback'     => static function () {
                        if ( ! is_singular() ) {
                            return '';
                        }
                        ob_start();
                        saykoai_render_single_post_breadcrumb();
                        return ob_get_clean();
                    },
                )
            );
        }
    }

    private function register_section( $wp_customize ) {
        // Add Breadcrumbs section under General Panel
        $wp_customize->add_section( 'saykoai_breadcrumbs_section', [
            'title'    => __( 'Breadcrumbs', 'saykoai' ),
            'priority' => 20,
            'panel'    => 'saykoai_general_panel',
        ] );

        // Add Tabs Control
        $wp_customize->add_setting('breadcrumbs_tabs', array(
            'default' => 'general',
            'sanitize_callback' => 'saykoai_sanitize_select',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_React_Tabs_Control(
            $wp_customize,
            'breadcrumbs_tabs',
            array(
                'label' => __('Breadcrumb Settings', 'saykoai'),
                'description' => __('Customize breadcrumb appearance and behavior.', 'saykoai'),
                'section' => 'saykoai_breadcrumbs_section',
                'tabs' => array(
                    'general' => array(
                        'title' => __('General', 'saykoai'),
                        'description' => __('General breadcrumb settings and behavior.', 'saykoai'),
                    ),
                    'design' => array(
                        'title' => __('Design', 'saykoai'),
                        'description' => __('Visual design and styling options.', 'saykoai'),
                    ),
                ),
                'active_tab' => 'general',
            )
        ));

        // ===== GENERAL TAB CONTROLS =====

        // Separator Icon (SVG Radio Button Control)
        $wp_customize->add_setting('breadcrumb_separator_icon', array(
            'default' => json_encode(['selected' => 'slash']),
            'sanitize_callback' => 'Saykoai_Svg_Radio_Button_Control::sanitize_svg_radio_button',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Svg_Radio_Button_Control($wp_customize, 'breadcrumb_separator_icon', array(
            'label' => __('Separator Icon', 'saykoai'),
            'description' => __('Choose the separator icon for breadcrumbs', 'saykoai'),
            'section' => 'saykoai_breadcrumbs_section',
            'columns' => 3,
            'options' => array(
                array(
                    'value' => 'slash',
                    'tooltip' => __('Type 1', 'saykoai'),
                    'svg' => '<svg width="15" height="15" class="fill-green-900 dark:fill-white m-5" viewBox="0 0 20 20"><path d="M6.1,20c-0.2,0-0.3,0-0.5-0.1c-0.5-0.2-0.7-0.8-0.4-1.3l9.5-17.9C15,0.1,15.6,0,16.1,0.2
		            c0.5,0.2,0.7,0.8,0.4,1.3L6.9,19.4C6.8,19.8,6.5,19.9,6.1,20z"></path></svg>'
                ),
                array(
                    'value' => 'chevron',
                    'tooltip' => __('Type 2', 'saykoai'),
                    'svg' => '<svg width="15" class="fill-green-900 dark:fill-white m-5" height="15" viewBox="0 0 20 20"><path d="M7.7,20c-0.3,0-0.5-0.1-0.7-0.3c-0.4-0.4-0.4-1.1,0-1.5l8.1-8.1L6.7,1.8c-0.4-0.4-0.4-1.1,0-1.5
		            c0.4-0.4,1.1-0.4,1.5,0l9.1,9.1c0.4,0.4,0.4,1.1,0,1.5l-8.8,8.9C8.2,19.9,7.9,20,7.7,20z"></path></svg>'
                ),
                array(
                    'value' => 'arrow',
                    'tooltip' => __('Type 3', 'saykoai'),
                    'svg' => '<svg width="15" class="fill-green-900 dark:fill-white m-5" height="15" viewBox="0 0 20 20"><polygon points="7,0 18,10 7,20 "></polygon></svg>'
                )
            )
        )));

        // Home in Breadcrumbs (same semantics as Blog Page: ON = show, OFF = hide)
        $wp_customize->add_setting(
            'breadcrumb_home_page',
            array(
                'default'           => true,
                'sanitize_callback' => 'Saykoai_Switch_Control::sanitize_switch',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Switch_Control(
                $wp_customize,
                'breadcrumb_home_page',
                array(
                    'label'       => __( 'Home in Breadcrumbs', 'saykoai' ),
                    'description' => __( 'Include the Home link as the first breadcrumb.', 'saykoai' ),
                    'section'     => 'saykoai_breadcrumbs_section',
                )
            )
        );

        // Single Page/Post Taxonomy Title Switch
        $wp_customize->add_setting('breadcrumb_single_taxonomy', array(
            'default' => true,
            'sanitize_callback' => 'Saykoai_Switch_Control::sanitize_switch',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'breadcrumb_single_taxonomy',
            array(
                'label' => __('Single Page/Post Taxonomy Title', 'saykoai'),
                'description' => __('Show taxonomy title for single pages/posts.', 'saykoai'),
            'section' => 'saykoai_breadcrumbs_section',
            )
        ));

        // Blog Page in Breadcrumbs Switch
        $wp_customize->add_setting('breadcrumb_blog_page', array(
            'default' => true,
            'sanitize_callback' => 'Saykoai_Switch_Control::sanitize_switch',
            'transport' => 'postMessage',
        ));

        $wp_customize->add_control(new Saykoai_Switch_Control(
            $wp_customize,
            'breadcrumb_blog_page',
            array(
                'label' => __('Blog Page in Breadcrumbs', 'saykoai'),
                'description' => __('Include blog page in breadcrumb navigation.', 'saykoai'),
                'section' => 'saykoai_breadcrumbs_section',
            )
        ));

        // ===== DESIGN TAB CONTROLS =====

        $font_manager     = SaykoAI_Font_Manager::get_instance();
        $available_fonts  = $font_manager->get_all_fonts();
        $font_weights      = array(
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
        $text_transforms   = array(
            'capitalize'   => __( 'Capitalize Each Word', 'saykoai' ),
            'uppercase'    => __( 'Uppercase', 'saykoai' ),
            'line-through' => __( 'Line Through', 'saykoai' ),
            'underline'    => __( 'Underline', 'saykoai' ),
        );

        // Breadcrumbs Font Typography
        $wp_customize->add_setting(
            'breadcrumbs_font_typography',
            array(
                'default'           => saykoai_get_default_breadcrumbs_font_typography_json(),
                'sanitize_callback' => array( 'Saykoai_Font_Selector_Control', 'sanitize_font_selector' ),
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Saykoai_Font_Selector_Control(
                $wp_customize,
                'breadcrumbs_font_typography',
                array(
                    'label'                  => __( 'Breadcrumbs Font', 'saykoai' ),
                    'description'            => __( 'Set the typography for breadcrumb text.', 'saykoai' ),
                    'section'                => 'saykoai_breadcrumbs_section',
                    'settings'               => 'breadcrumbs_font_typography',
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
                        'unit' => 'rem',
                    ),
                )
            )
        );

        // Breadcrumb text: normal + hover (links and plain labels use the same colors)
        $wp_customize->add_setting(
            'breadcrumbs_text_color',
            array(
                'default'           => '#666666',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );
        $wp_customize->add_setting(
            'breadcrumbs_text_hover_color',
            array(
                'default'           => '#333333',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Pair_Control(
                $wp_customize,
                'breadcrumbs_text_colors',
                array(
                    'label'             => __( 'Breadcrumb text colors', 'saykoai' ),
                    'description'       => __( 'Normal and hover colors for breadcrumb labels and links.', 'saykoai' ),
                    'section'           => 'saykoai_breadcrumbs_section',
                    'settings'          => array(
                        'first'  => 'breadcrumbs_text_color',
                        'second' => 'breadcrumbs_text_hover_color',
                    ),
                    'first_label'       => __( 'Normal', 'saykoai' ),
                    'second_label'      => __( 'Hover', 'saykoai' ),
                    'size'              => 26,
                    'default_colors'    => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
                    'default_gradients' => array(),
                )
            )
        );

        // Separator color (between crumbs)
        $wp_customize->add_setting(
            'breadcrumbs_separator_color',
            array(
                'default'           => '#999999',
                'sanitize_callback' => 'saykoai_sanitize_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new SaykoAI_Color_Button_Control(
                $wp_customize,
                'breadcrumbs_separator_color',
                array(
                    'label'             => __( 'Separator color', 'saykoai' ),
                    'description'       => __( 'Color for characters between breadcrumb items.', 'saykoai' ),
                    'section'           => 'saykoai_breadcrumbs_section',
                    'size'              => 26,
                    'default_colors'    => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
                    'default_gradients' => array(),
                )
            )
        );

        // Add tab classes to organize controls
        Saykoai_React_Tabs_Control::add_control_to_tab('breadcrumb_separator_icon', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('breadcrumb_home_page', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('breadcrumb_single_taxonomy', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('breadcrumb_blog_page', 'general');
        Saykoai_React_Tabs_Control::add_control_to_tab('breadcrumbs_font_typography', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('breadcrumbs_text_colors', 'design');
        Saykoai_React_Tabs_Control::add_control_to_tab('breadcrumbs_separator_color', 'design');
    }
}
