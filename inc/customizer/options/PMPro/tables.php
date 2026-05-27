<?php
/**
 * PMPro > Tables Customizer Settings
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PMPro Tables Customizer Class
 */
class SaykoAI_PMPro_Tables_Customizer {

	/**
	 * Constructor
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	public function __construct( $wp_customize ) {
		// Only register if PMPro is active
		if ( ! $this->is_pmpro_active() ) {
			return;
		}

		$this->register_settings( $wp_customize );
	}

	/**
	 * Check if Paid Memberships Pro is active
	 *
	 * @return bool True if PMPro is active, false otherwise.
	 */
	private function is_pmpro_active() {
		return function_exists( 'pmpro_getAllLevels' ) || class_exists( 'PMPro' );
	}

	/**
	 * Register PMPro Tables settings
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	private function register_settings( $wp_customize ) {
		// Section under PMPro Blocks panel
		$wp_customize->add_section( 'saykoai_pmpro_tables_section', array(
			'title'    => __( 'Tables', 'saykoai' ),
			'panel'    => 'saykoai_pmpro_blocks_panel',
			'priority' => 30, // After Membership Login Page (20)
		) );

		// Background Color
		$wp_customize->add_setting( 'pmpro_table_background', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_table_background',
			array(
				'label'            => __( 'Table Background', 'saykoai' ),
				'description'      => __( 'Set the background color for PMPro tables.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_tables_section',
				'settings'         => 'pmpro_table_background',
				'size'             => 40,
				'show_label'       => true,
				'show_description' => true,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_opacity'     => true,
				'show_color_code'  => true,
				'show_swatches'    => true,
				'show_gradients'   => false,
				'show_image'       => false,
			)
		) );

		// Text Color
		$wp_customize->add_setting( 'pmpro_table_text_color', array(
			'default'           => '#333333',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_table_text_color',
			array(
				'label'            => __( 'Table Text Color', 'saykoai' ),
				'description'      => __( 'Set the text color for PMPro tables.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_tables_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Link Color
		$wp_customize->add_setting( 'pmpro_table_link_color', array(
			'default'           => '#0073aa',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_table_link_color',
			array(
				'label'            => __( 'Table Link Color', 'saykoai' ),
				'description'      => __( 'Set the color for links inside PMPro tables.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_tables_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// ========================================
		// Success Tag Styles
		// ========================================

		// Section Separator
		$wp_customize->add_setting( 'pmpro_tag_success_separator', array(
			'sanitize_callback' => '__return_empty_string',
		) );

		$wp_customize->add_control( new Saykoai_Section_Separator_Control(
			$wp_customize,
			'pmpro_tag_success_separator',
			array(
				'label'       => __( 'Success Tag Styling', 'saykoai' ),
				'description' => __( 'Customize the appearance of success tags (span.pmpro_tag.pmpro_tag-success).', 'saykoai' ),
				'section'     => 'saykoai_pmpro_tables_section',
			)
		) );

		// Success Tag Background
		$wp_customize->add_setting( 'pmpro_tag_success_background', array(
			'default'           => '#d4edda',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_tag_success_background',
			array(
				'label'            => __( 'Background Color', 'saykoai' ),
				'description'      => __( 'Set the background color for success tags.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_tables_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Success Tag Border Style
		$wp_customize->add_setting( 'pmpro_tag_success_border_style', array(
			'default'           => 'solid',
			'sanitize_callback' => array( 'Saykoai_Select_Box_Control', 'sanitize_select_box' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Select_Box_Control(
			$wp_customize,
			'pmpro_tag_success_border_style',
			array(
				'label'       => __( 'Border Style', 'saykoai' ),
				'description' => __( 'Choose the border style for success tags.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_tables_section',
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

		// Success Tag Border Width
		$wp_customize->add_setting( 'pmpro_tag_success_border_width', array(
			'default'           => json_encode( array(
				'desktop' => array(
					'top'    => 1,
					'right'  => 1,
					'bottom' => 1,
					'left'   => 1,
					'linked' => true,
					'unit'   => 'px',
				),
				'tablet'  => array(
					'top'    => 1,
					'right'  => 1,
					'bottom' => 1,
					'left'   => 1,
					'linked' => true,
					'unit'   => 'px',
				),
				'mobile'  => array(
					'top'    => 1,
					'right'  => 1,
					'bottom' => 1,
					'left'   => 1,
					'linked' => true,
					'unit'   => 'px',
				),
				'_is_responsive' => true,
			) ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_tag_success_border_width',
			array(
				'label'       => __( 'Border Width', 'saykoai' ),
				'description' => __( 'Set the border width for success tags.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_tables_section',
				'units'       => array( 'px', 'em', 'rem' ),
				'default'     => array(
					'top'    => 1,
					'right'  => 1,
					'bottom' => 1,
					'left'   => 1,
					'linked' => true,
					'unit'   => 'px',
				),
			)
		) );

		// Success Tag Border Color
		$wp_customize->add_setting( 'pmpro_tag_success_border_color', array(
			'default'           => '#c3e6cb',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_tag_success_border_color',
			array(
				'label'            => __( 'Border Color', 'saykoai' ),
				'description'      => __( 'Set the border color for success tags.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_tables_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Success Tag Border Radius
		$wp_customize->add_setting( 'pmpro_tag_success_border_radius', array(
			'default'           => json_encode( array(
				'desktop' => array(
					'top'    => 4,
					'right'  => 4,
					'bottom' => 4,
					'left'   => 4,
					'linked' => true,
					'unit'   => 'px',
				),
				'tablet'  => array(
					'top'    => 4,
					'right'  => 4,
					'bottom' => 4,
					'left'   => 4,
					'linked' => true,
					'unit'   => 'px',
				),
				'mobile'  => array(
					'top'    => 4,
					'right'  => 4,
					'bottom' => 4,
					'left'   => 4,
					'linked' => true,
					'unit'   => 'px',
				),
				'_is_responsive' => true,
			) ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_tag_success_border_radius',
			array(
				'label'       => __( 'Border Radius', 'saykoai' ),
				'description' => __( 'Set the border radius for success tags.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_tables_section',
				'units'       => array( 'px', 'em', 'rem', '%' ),
				'default'     => array(
					'top'    => 4,
					'right'  => 4,
					'bottom' => 4,
					'left'   => 4,
					'linked' => true,
					'unit'   => 'px',
				),
			)
		) );

		// Success Tag Text Color
		$wp_customize->add_setting( 'pmpro_tag_success_text_color', array(
			'default'           => '#155724',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_tag_success_text_color',
			array(
				'label'            => __( 'Text Color', 'saykoai' ),
				'description'      => __( 'Set the text color for success tags.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_tables_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );
	}
}

