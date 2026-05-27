<?php
/**
 * PMPro > Blocks > Button Customizer Settings
 * Style submit and cancel buttons in PMPro blocks
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PMPro Blocks Button Customizer Class
 */
class SaykoAI_PMPro_Blocks_Button_Customizer {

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
	 * Register PMPro Blocks Button settings
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	private function register_settings( $wp_customize ) {
		// Button section under PMPro Blocks panel
		$wp_customize->add_section( 'saykoai_pmpro_blocks_button_section', array(
			'title'    => __( 'Button', 'saykoai' ),
			'panel'    => 'saykoai_pmpro_blocks_panel',
			'priority' => 15,
		) );

		// Tabs: Button | Cancel
		$wp_customize->add_setting( 'pmpro_blocks_button_tabs', array(
			'default'           => 'button',
			'sanitize_callback' => 'saykoai_sanitize_select',
			'transport'         => 'postMessage',
		) );

		$wp_customize->add_control( new Saykoai_React_Tabs_Control(
			$wp_customize,
			'pmpro_blocks_button_tabs',
			array(
				'label'       => __( 'Button Settings', 'saykoai' ),
				'description' => __( 'Style the submit and cancel buttons in PMPro blocks.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_blocks_button_section',
				'tabs'        => array(
					'button' => array(
						'title'       => __( 'Button', 'saykoai' ),
						'description' => __( 'Submit buttons: .pmpro_btn-submit-update-profile, .pmpro_btn-submit-change-password', 'saykoai' ),
					),
					'cancel' => array(
						'title'       => __( 'Cancel', 'saykoai' ),
						'description' => __( 'Cancel button: .pmpro_btn-cancel', 'saykoai' ),
					),
				),
				'active_tab'  => 'button',
			)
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

		// ---------- Button tab (submit) ----------
		$wp_customize->add_setting( 'pmpro_blocks_btn_background', array(
			'default'           => '#0073aa',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_btn_background',
			array(
				'label'            => __( 'Background Color', 'saykoai' ),
				'description'      => __( 'Normal state. Targets .pmpro_btn-submit-update-profile, .pmpro_btn-submit-change-password.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_button_section',
				'settings'         => 'pmpro_blocks_btn_background',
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

		$wp_customize->add_setting( 'pmpro_blocks_btn_background_hover', array(
			'default'           => '#005a87',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_btn_background_hover',
			array(
				'label'            => __( 'Background Color (Hover)', 'saykoai' ),
				'description'      => __( 'Hover state for submit buttons.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_button_section',
				'settings'         => 'pmpro_blocks_btn_background_hover',
				'size'             => 40,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => true,
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_btn_text_color', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_btn_text_color',
			array(
				'label'            => __( 'Text Color', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_button_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_btn_border_style', array(
			'default'           => 'solid',
			'sanitize_callback' => array( 'Saykoai_Select_Box_Control', 'sanitize_select_box' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Select_Box_Control(
			$wp_customize,
			'pmpro_blocks_btn_border_style',
			array(
				'label'       => __( 'Border Style', 'saykoai' ),
				'section'     => 'saykoai_pmpro_blocks_button_section',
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

		$wp_customize->add_setting( 'pmpro_blocks_btn_border_width', array(
			'default'           => json_encode( $default_border_width ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_btn_border_width',
			array(
				'label'   => __( 'Border Width', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_button_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'linked' => true, 'unit' => 'px' ),
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_btn_border_color', array(
			'default'           => '#0073aa',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_btn_border_color',
			array(
				'label'            => __( 'Border Color', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_button_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_btn_border_radius', array(
			'default'           => json_encode( $default_border_radius ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_btn_border_radius',
			array(
				'label'   => __( 'Border Radius', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_button_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'linked' => true, 'unit' => 'px' ),
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_btn_padding', array(
			'default'           => json_encode( $default_spacing_padding ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_btn_padding',
			array(
				'label'   => __( 'Padding', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_button_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 12, 'right' => 20, 'bottom' => 12, 'left' => 20, 'linked' => false, 'unit' => 'px' ),
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_btn_margin', array(
			'default'           => json_encode( $default_spacing ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_btn_margin',
			array(
				'label'   => __( 'Margin', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_button_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => true, 'unit' => 'px' ),
			)
		) );

		// ---------- Cancel tab ----------
		$wp_customize->add_setting( 'pmpro_blocks_cancel_btn_background', array(
			'default'           => '#f3f4f6',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_cancel_btn_background',
			array(
				'label'            => __( 'Background Color', 'saykoai' ),
				'description'      => __( 'Normal state. Targets .pmpro_btn-cancel.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_button_section',
				'settings'         => 'pmpro_blocks_cancel_btn_background',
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

		$wp_customize->add_setting( 'pmpro_blocks_cancel_btn_background_hover', array(
			'default'           => '#e5e7eb',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_cancel_btn_background_hover',
			array(
				'label'            => __( 'Background Color (Hover)', 'saykoai' ),
				'description'      => __( 'Hover state for cancel button.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_button_section',
				'settings'         => 'pmpro_blocks_cancel_btn_background_hover',
				'size'             => 40,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => true,
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_cancel_btn_text_color', array(
			'default'           => '#374151',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_cancel_btn_text_color',
			array(
				'label'            => __( 'Text Color', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_button_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_cancel_btn_border_style', array(
			'default'           => 'solid',
			'sanitize_callback' => array( 'Saykoai_Select_Box_Control', 'sanitize_select_box' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Select_Box_Control(
			$wp_customize,
			'pmpro_blocks_cancel_btn_border_style',
			array(
				'label'       => __( 'Border Style', 'saykoai' ),
				'section'     => 'saykoai_pmpro_blocks_button_section',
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

		$wp_customize->add_setting( 'pmpro_blocks_cancel_btn_border_width', array(
			'default'           => json_encode( $default_border_width ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_cancel_btn_border_width',
			array(
				'label'   => __( 'Border Width', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_button_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'linked' => true, 'unit' => 'px' ),
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_cancel_btn_border_color', array(
			'default'           => '#d1d5db',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_blocks_cancel_btn_border_color',
			array(
				'label'            => __( 'Border Color', 'saykoai' ),
				'section'          => 'saykoai_pmpro_blocks_button_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_cancel_btn_border_radius', array(
			'default'           => json_encode( $default_border_radius ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_cancel_btn_border_radius',
			array(
				'label'   => __( 'Border Radius', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_button_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'linked' => true, 'unit' => 'px' ),
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_cancel_btn_padding', array(
			'default'           => json_encode( $default_spacing_padding ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_cancel_btn_padding',
			array(
				'label'   => __( 'Padding', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_button_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 12, 'right' => 20, 'bottom' => 12, 'left' => 20, 'linked' => false, 'unit' => 'px' ),
			)
		) );

		$wp_customize->add_setting( 'pmpro_blocks_cancel_btn_margin', array(
			'default'           => json_encode( $default_spacing ),
			'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );
		$wp_customize->add_control( new Saykoai_Spacing_Control(
			$wp_customize,
			'pmpro_blocks_cancel_btn_margin',
			array(
				'label'   => __( 'Margin', 'saykoai' ),
				'section' => 'saykoai_pmpro_blocks_button_section',
				'units'   => array( 'px', 'em', 'rem' ),
				'default' => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'linked' => true, 'unit' => 'px' ),
			)
		) );

		// Map controls to tabs
		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_btn_background', 'button' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_btn_background_hover', 'button' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_btn_text_color', 'button' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_btn_border_style', 'button' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_btn_border_width', 'button' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_btn_border_color', 'button' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_btn_border_radius', 'button' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_btn_padding', 'button' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_btn_margin', 'button' );

			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_cancel_btn_background', 'cancel' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_cancel_btn_background_hover', 'cancel' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_cancel_btn_text_color', 'cancel' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_cancel_btn_border_style', 'cancel' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_cancel_btn_border_width', 'cancel' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_cancel_btn_border_color', 'cancel' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_cancel_btn_border_radius', 'cancel' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_cancel_btn_padding', 'cancel' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_blocks_cancel_btn_margin', 'cancel' );
		}
	}
}
