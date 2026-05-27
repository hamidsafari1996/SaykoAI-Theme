<?php
/**
 * PMPro > Blocks > Tag A Customizer Settings
 * Style links in .pmpro_card_action and .pmpro_actions_nav-right
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PMPro Blocks Tag A Customizer Class
 */
class SaykoAI_PMPro_Blocks_Tag_A_Customizer {

	/**
	 * Constructor
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	public function __construct( $wp_customize ) {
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
	 * Register PMPro Blocks Tag A settings
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	private function register_settings( $wp_customize ) {
		// Tag A section under PMPro Blocks panel
		$wp_customize->add_section( 'saykoai_pmpro_blocks_tag_a_section', array(
			'title'    => __( 'Tag A', 'saykoai' ),
			'panel'    => 'saykoai_pmpro_blocks_panel',
			'priority' => 16,
		) );

		$default_spacing = array(
			'desktop' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => true, 'unit' => 'px' ),
			'tablet'  => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => true, 'unit' => 'px' ),
			'mobile'  => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => true, 'unit' => 'px' ),
			'_is_responsive' => true,
		);
		$default_spacing_padding = array(
			'desktop' => array( 'top' => 12, 'right' => 20, 'bottom' => 12, 'left' => 20, 'linked' => false, 'unit' => 'px' ),
			'tablet'  => array( 'top' => 10, 'right' => 18, 'bottom' => 10, 'left' => 18, 'linked' => false, 'unit' => 'px' ),
			'mobile'  => array( 'top' => 10, 'right' => 16, 'bottom' => 10, 'left' => 16, 'linked' => false, 'unit' => 'px' ),
			'_is_responsive' => true,
		);
		$default_border_radius = array(
			'desktop' => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'linked' => true, 'unit' => 'px' ),
			'tablet'  => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'linked' => true, 'unit' => 'px' ),
			'mobile'  => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'linked' => true, 'unit' => 'px' ),
			'_is_responsive' => true,
		);
		$default_border_width = array(
			'desktop' => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'linked' => true, 'unit' => 'px' ),
			'tablet'  => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'linked' => true, 'unit' => 'px' ),
			'mobile'  => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'linked' => true, 'unit' => 'px' ),
			'_is_responsive' => true,
		);

		$wp_customize->add_setting( 'pmpro_blocks_tag_a_background', array(
			'default'           => '#0073aa',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_tag_a_background',
			array(
				'label'            => __( 'Background Color', 'saykoai' ),
				'description'      => __( 'Normal state. Targets .pmpro_card_action>a, .pmpro_actions_nav-right>a.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_tag_a_section',
				'settings'         => 'pmpro_blocks_tag_a_background',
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

		$wp_customize->add_setting( 'pmpro_blocks_tag_a_background_hover', array(
			'default'           => '#005a87',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_tag_a_background_hover',
			array(
				'label'            => __( 'Background Color (Hover)', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_tag_a_section',
				'settings'         => 'pmpro_blocks_tag_a_background_hover',
				'size'             => 40,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => true,
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_tag_a_text_color', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_tag_a_text_color',
			array(
				'label'            => __( 'Text Color', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_tag_a_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_tag_a_border_style', array(
			'default'           => 'solid',
			'sanitize_callback' => array( 'Saykoai_Select_Box_Control', 'sanitize_select_box' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Select_Box_Control(
			$wp_customize,
			'pmpro_blocks_tag_a_border_style',
			array(
				'label'       => __( 'Border Style', 'saykoai' ),
				'section'     => 'saykoai_pmpro_blocks_tag_a_section',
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

		$wp_customize->add_setting( 'pmpro_blocks_tag_a_border_width', array(
			'default'           => json_encode( $default_border_width ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_tag_a_border_width',
			array(
				'label'   => __( 'Border Width', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_tag_a_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'linked' => true, 'unit' => 'px' ),
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_tag_a_border_color', array(
			'default'           => '#0073aa',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_tag_a_border_color',
			array(
				'label'            => __( 'Border Color', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_tag_a_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_tag_a_border_radius', array(
			'default'           => json_encode( $default_border_radius ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_tag_a_border_radius',
			array(
				'label'   => __( 'Border Radius', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_tag_a_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'linked' => true, 'unit' => 'px' ),
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_tag_a_padding', array(
			'default'           => json_encode( $default_spacing_padding ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_tag_a_padding',
			array(
				'label'   => __( 'Padding', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_tag_a_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 12, 'right' => 20, 'bottom' => 12, 'left' => 20, 'linked' => false, 'unit' => 'px' ),
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_tag_a_margin', array(
			'default'           => json_encode( $default_spacing ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_tag_a_margin',
			array(
				'label'   => __( 'Margin', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_tag_a_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => true, 'unit' => 'px' ),
			)
		) );
	}
}
