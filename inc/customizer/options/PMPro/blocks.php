<?php
/**
 * PMPro > Blocks Customizer Settings
 * Customize styles for PMPro plugin blocks
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PMPro Blocks Customizer Class
 */
class SaykoAI_PMPro_Blocks_Customizer {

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
	 * Register PMPro Blocks settings
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	private function register_settings( $wp_customize ) {
		// Create panel for PMPro Blocks
		$wp_customize->add_panel( 'saykoai_pmpro_blocks_panel', array(
			'title'    => __( 'PMPro Blocks', 'saykoai' ),
			'priority' => 22, // After PMPro General (21)
		) );

		// Section for General styling under the panel
		$wp_customize->add_section( 'saykoai_pmpro_blocks_general_section', array(
			'title'    => __( 'General', 'saykoai' ),
			'panel'    => 'saykoai_pmpro_blocks_panel',
			'priority' => 10,
		) );

		// ========================================
		// General Styling Controls
		// ========================================

		// Background Color
		$wp_customize->add_setting( 'pmpro_blocks_general_background', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_general_background',
			array(
				'label'            => __( 'Background Color', 'saykoai' ),
				'description'      => __( 'Set the background color or gradient for PMPro blocks.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_general_section',
				'settings'         => 'pmpro_blocks_general_background',
				'size'             => 40,
				'show_label'       => true,
				'show_description' => true,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_opacity'     => true,
				'show_color_code'  => true,
				'show_swatches'    => true,
				'show_gradients'   => true,
				'show_image'       => false,
			)
		) );

		// Border Style
		$wp_customize->add_setting( 'pmpro_blocks_general_border_style', array(
			'default'           => 'none',
			'sanitize_callback' => array( 'Saykoai_Select_Box_Control', 'sanitize_select_box' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Select_Box_Control(
			$wp_customize,
			'pmpro_blocks_general_border_style',
			array(
				'label'       => __( 'Border Style', 'saykoai' ),
				'description' => __( 'Choose the border style for PMPro blocks.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_blocks_general_section',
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

		// Border Width (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_blocks_general_border_width', array(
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
			'pmpro_blocks_general_border_width',
			array(
				'label'       => __( 'Border Width', 'saykoai' ),
				'description' => __( 'Set the border width for PMPro blocks.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_blocks_general_section',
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

		// Border Color
		$wp_customize->add_setting( 'pmpro_blocks_general_border_color', array(
			'default'           => '#e5e7eb',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_general_border_color',
			array(
				'label'            => __( 'Border Color', 'saykoai' ),
				'description'      => __( 'Set the border color for PMPro blocks.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_general_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Border Radius (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_blocks_general_border_radius', array(
			'default'           => json_encode( array(
				'desktop' => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
					'linked' => true,
					'unit'   => 'px',
				),
				'tablet'  => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
					'linked' => true,
					'unit'   => 'px',
				),
				'mobile'  => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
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
			'pmpro_blocks_general_border_radius',
			array(
				'label'       => __( 'Border Radius', 'saykoai' ),
				'description' => __( 'Set the border radius for PMPro blocks.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_blocks_general_section',
				'units'       => array( 'px', 'em', 'rem' ),
				'default'     => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
					'linked' => true,
					'unit'   => 'px',
				),
			)
		) );

		// Padding (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_blocks_general_padding', array(
			'default'           => json_encode( array(
				'desktop' => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
					'linked' => true,
					'unit'   => 'px',
				),
				'tablet'  => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
					'linked' => true,
					'unit'   => 'px',
				),
				'mobile'  => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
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
			'pmpro_blocks_general_padding',
			array(
				'label'       => __( 'Padding', 'saykoai' ),
				'description' => __( 'Set the padding for PMPro blocks.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_blocks_general_section',
				'units'       => array( 'px', 'em', 'rem' ),
				'default'     => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
					'linked' => true,
					'unit'   => 'px',
				),
			)
		) );

		// Margin (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_blocks_general_margin', array(
			'default'           => json_encode( array(
				'desktop' => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
					'linked' => true,
					'unit'   => 'px',
				),
				'tablet'  => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
					'linked' => true,
					'unit'   => 'px',
				),
				'mobile'  => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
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
			'pmpro_blocks_general_margin',
			array(
				'label'       => __( 'Margin', 'saykoai' ),
				'description' => __( 'Set the margin for PMPro blocks.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_blocks_general_section',
				'units'       => array( 'px', 'em', 'rem' ),
				'default'     => array(
					'top'    => 0,
					'right'  => 0,
					'bottom' => 0,
					'left'   => 0,
					'linked' => true,
					'unit'   => 'px',
				),
			)
		) );

		// Box Shadow
		$wp_customize->add_setting( 'pmpro_blocks_general_box_shadow', array(
			'default'           => 'none',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( 'pmpro_blocks_general_box_shadow', array(
			'label'       => __( 'Box Shadow', 'saykoai' ),
			'description' => __( 'Set the box shadow for PMPro blocks. Use CSS box-shadow syntax (e.g., "0 2px 4px rgba(0,0,0,0.1)" or "none").', 'saykoai' ),
			'section'     => 'saykoai_pmpro_blocks_general_section',
			'type'        => 'text',
		) );

		// Card Title Color (h2.pmpro_card_title)
		$wp_customize->add_setting( 'pmpro_blocks_card_title_color', array(
			'default'           => '#1a202c',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_card_title_color',
			array(
				'label'            => __( 'Card Title Color', 'saykoai' ),
				'description'      => __( 'Set the text color for card titles (h2.pmpro_card_title).', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_general_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Paragraph Text Color (<p> tags)
		$wp_customize->add_setting( 'pmpro_blocks_paragraph_color', array(
			'default'           => '#4a5568',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_paragraph_color',
			array(
				'label'            => __( 'Paragraph Text Color', 'saykoai' ),
				'description'      => __( 'Set the text color for paragraphs inside PMPro blocks.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_general_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );
	}
}

