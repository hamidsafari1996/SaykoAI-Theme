<?php
/**
 * Pagination Section (General > Pagination)
 *
 * @package SaykoAI
 */

class SaykoAI_Pagination_Customizer {
	public function __construct( $wp_customize ) {
		$this->register_section( $wp_customize );
	}

	private function register_section( $wp_customize ) {
		$wp_customize->add_section( 'saykoai_pagination_section', [
			'title'    => __( 'Pagination', 'saykoai' ),
			'priority' => 16,
			'panel'    => 'saykoai_general_panel',
		] );

		$wp_customize->add_setting( 'pagination_tabs', [
			'default'           => 'general',
			'sanitize_callback' => 'saykoai_sanitize_select',
			'transport'         => 'postMessage',
		] );

		$wp_customize->add_control( new Saykoai_React_Tabs_Control(
			$wp_customize,
			'pagination_tabs',
			[
				'label'       => __( 'Pagination Settings', 'saykoai' ),
				'description' => __( 'Customize pagination styles.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'tabs'        => [
					'general' => [
						'title'       => __( 'General', 'saykoai' ),
						'description' => __( 'Layout and spacing settings.', 'saykoai' ),
					],
					'design'  => [
						'title'       => __( 'Design', 'saykoai' ),
						'description' => __( 'Colors and visual styles.', 'saykoai' ),
					],
				],
				'active_tab'  => 'general',
			]
		) );

		// General tab.
		$wp_customize->add_setting( 'pagination_gap', [
			'default'           => 2,
			'transport'         => 'postMessage',
			'sanitize_callback' => [ 'Saykoai_Number_Input_Control', 'sanitize_number_input' ],
		] );
		$wp_customize->add_control( new Saykoai_Number_Input_Control(
			$wp_customize,
			'pagination_gap',
			[
				'label'       => __( 'Gap', 'saykoai' ),
				'description' => __( 'Gap between pagination elements.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'min'         => 0,
				'max'         => 10,
				'step'        => 0.1,
				'unit'        => 'rem',
			]
		) );

		$wp_customize->add_setting( 'pagination_padding', [
			'default'           => wp_json_encode( [ 'top' => 2, 'right' => 0, 'bottom' => 2, 'left' => 0, 'linked' => false, 'unit' => 'rem' ] ),
			'sanitize_callback' => [ 'Saykoai_Spacing_Control', 'sanitize_spacing' ],
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pagination_padding',
			[
				'label'       => __( 'Padding', 'saykoai' ),
				'description' => __( 'Padding for pagination links wrapper.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'units'       => [ 'px', 'em', 'rem', '%' ],
			]
		) );

		$wp_customize->add_setting( 'pagination_margin', [
			'default'           => wp_json_encode( [ 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => true, 'unit' => 'px' ] ),
			'sanitize_callback' => [ 'Saykoai_Spacing_Control', 'sanitize_spacing' ],
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pagination_margin',
			[
				'label'       => __( 'Margin', 'saykoai' ),
				'description' => __( 'Margin for pagination links wrapper.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'units'       => [ 'px', 'em', 'rem', '%' ],
			]
		) );

		$wp_customize->add_setting( 'pagination_current_border_radius', [
			'default'           => 5,
			'transport'         => 'postMessage',
			'sanitize_callback' => [ 'Saykoai_Number_Input_Control', 'sanitize_number_input' ],
		] );
		$wp_customize->add_control( new Saykoai_Number_Input_Control(
			$wp_customize,
			'pagination_current_border_radius',
			[
				'label'       => __( 'Current Border Radius', 'saykoai' ),
				'description' => __( 'Border radius for current page item.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'min'         => 0,
				'max'         => 100,
				'step'        => 1,
				'unit'        => 'px',
			]
		) );

		$wp_customize->add_setting( 'pagination_next_previous_border_radius', [
			'default'           => 20,
			'transport'         => 'postMessage',
			'sanitize_callback' => [ 'Saykoai_Number_Input_Control', 'sanitize_number_input' ],
		] );
		$wp_customize->add_control( new Saykoai_Number_Input_Control(
			$wp_customize,
			'pagination_next_previous_border_radius',
			[
				'label'       => __( 'Next/Previous Border Radius', 'saykoai' ),
				'description' => __( 'Border radius for next/previous links.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'min'         => 0,
				'max'         => 100,
				'step'        => 1,
				'unit'        => 'px',
			]
		) );

		// Design tab.
		$wp_customize->add_setting( 'pagination_page_n_numbers_color', [
			'default'           => '#333333',
			'sanitize_callback' => 'saykoai_sanitize_color',
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_setting( 'pagination_page_numbers_hover_color', [
			'default'           => '#0073aa',
			'sanitize_callback' => 'saykoai_sanitize_color',
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_control( new SaykoAI_Color_Button_Pair_Control(
			$wp_customize,
			'pagination_page_numbers_color_pair',
			[
				'label'       => __( 'Page Numbers Color', 'saykoai' ),
				'description' => __( 'Normal and hover colors for page numbers.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'settings'    => [
					'first'  => 'pagination_page_n_numbers_color',
					'second' => 'pagination_page_numbers_hover_color',
				],
				'first_label'  => __( 'Normal', 'saykoai' ),
				'second_label' => __( 'Hover', 'saykoai' ),
				'size'         => 26,
				'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
				'default_gradients' => [],
			]
		) );

		$wp_customize->add_setting( 'pagination_page_numbers_active_color', [
			'default'           => '#005177',
			'sanitize_callback' => 'saykoai_sanitize_color',
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pagination_page_numbers_active_color',
			[
				'label'       => __( 'Page Numbers Active Color', 'saykoai' ),
				'description' => __( 'Active color for page numbers.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'size'        => 26,
				'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
				'default_gradients' => [],
			]
		) );

		$wp_customize->add_setting( 'pagination_current_bg_color', [
			'default'           => '#0d0606',
			'sanitize_callback' => 'saykoai_sanitize_color',
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_setting( 'pagination_current_text_color', [
			'default'           => '#ffffff',
			'sanitize_callback' => 'saykoai_sanitize_color',
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_control( new SaykoAI_Color_Button_Pair_Control(
			$wp_customize,
			'pagination_current_colors_pair',
			[
				'label'       => __( 'Current Item Colors', 'saykoai' ),
				'description' => __( 'Background and text colors for current page.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'settings'    => [
					'first'  => 'pagination_current_bg_color',
					'second' => 'pagination_current_text_color',
				],
				'first_label'  => __( 'Background', 'saykoai' ),
				'second_label' => __( 'Text', 'saykoai' ),
				'size'         => 26,
				'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
				'default_gradients' => [],
			]
		) );

		$wp_customize->add_setting( 'pagination_next_previous_bg_color', [
			'default'           => '#f0f0f0',
			'sanitize_callback' => 'saykoai_sanitize_color',
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_setting( 'pagination_next_previous_hover_bg_color', [
			'default'           => '#e0e0e0',
			'sanitize_callback' => 'saykoai_sanitize_color',
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_control( new SaykoAI_Color_Button_Pair_Control(
			$wp_customize,
			'pagination_next_previous_bg_pair',
			[
				'label'       => __( 'Next/Previous Colors', 'saykoai' ),
				'description' => __( 'Normal and hover background colors for next/previous links.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'settings'    => [
					'first'  => 'pagination_next_previous_bg_color',
					'second' => 'pagination_next_previous_hover_bg_color',
				],
				'first_label'  => __( 'Normal', 'saykoai' ),
				'second_label' => __( 'Hover', 'saykoai' ),
				'size'         => 26,
				'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
				'default_gradients' => [],
			]
		) );

		$wp_customize->add_setting( 'pagination_next_previous_active_bg_color', [
			'default'           => '#d0d0d0',
			'sanitize_callback' => 'saykoai_sanitize_color',
			'transport'         => 'postMessage',
		] );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pagination_next_previous_active_bg_color',
			[
				'label'       => __( 'Next/Previous Active Color', 'saykoai' ),
				'description' => __( 'Active background color for next/previous links.', 'saykoai' ),
				'section'     => 'saykoai_pagination_section',
				'size'        => 26,
				'default_colors' => function_exists('saykoai_get_global_palette_colors') ? saykoai_get_global_palette_colors() : (function_exists('saykoai_get_global_palette_defaults') ? saykoai_get_global_palette_defaults() : []),
				'default_gradients' => [],
			]
		) );

		// Tabs.
		Saykoai_React_Tabs_Control::add_control_to_tab( 'pagination_gap', 'general' );
		Saykoai_React_Tabs_Control::add_control_to_tab( 'pagination_padding', 'general' );
		Saykoai_React_Tabs_Control::add_control_to_tab( 'pagination_margin', 'general' );
		Saykoai_React_Tabs_Control::add_control_to_tab( 'pagination_current_border_radius', 'general' );
		Saykoai_React_Tabs_Control::add_control_to_tab( 'pagination_next_previous_border_radius', 'general' );

		Saykoai_React_Tabs_Control::add_control_to_tab( 'pagination_page_numbers_color_pair', 'design' );
		Saykoai_React_Tabs_Control::add_control_to_tab( 'pagination_page_numbers_active_color', 'design' );
		Saykoai_React_Tabs_Control::add_control_to_tab( 'pagination_current_colors_pair', 'design' );
		Saykoai_React_Tabs_Control::add_control_to_tab( 'pagination_next_previous_bg_pair', 'design' );
		Saykoai_React_Tabs_Control::add_control_to_tab( 'pagination_next_previous_active_bg_color', 'design' );
	}
}
