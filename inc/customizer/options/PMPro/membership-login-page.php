<?php
/**
 * PMPro > Membership Login Page Customizer Settings
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PMPro Membership Login Page Customizer Class
 */
class SaykoAI_PMPro_Membership_Login_Page_Customizer {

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
	 * Register Membership Login Page settings
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	private function register_settings( $wp_customize ) {
		// Section under PMPro Blocks panel
		$wp_customize->add_section( 'saykoai_pmpro_membership_login_page_section', array(
			'title'    => __( 'Membership Login Page', 'saykoai' ),
			'panel'    => 'saykoai_pmpro_blocks_panel',
			'priority' => 20, // After Blocks Styling (10)
		) );

		// Add tabs control
		$wp_customize->add_setting( 'pmpro_membership_login_page_tabs', array(
			'default'           => 'general',
			'sanitize_callback' => 'saykoai_sanitize_select',
			'transport'         => 'postMessage',
		) );

		$wp_customize->add_control( new Saykoai_React_Tabs_Control(
			$wp_customize,
			'pmpro_membership_login_page_tabs',
			array(
				'label'       => __( 'Membership Login Page Settings', 'saykoai' ),
				'description' => __( 'Customize the membership login page appearance and behavior.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
				'tabs'        => array(
					'general' => array(
						'title'       => __( 'General', 'saykoai' ),
						'description' => __( 'General login page settings.', 'saykoai' ),
					),
					'design'  => array(
						'title'       => __( 'Design', 'saykoai' ),
						'description' => __( 'Visual design and styling options.', 'saykoai' ),
					),
				),
				'active_tab'  => 'general',
			)
		) );

		// Justify-content control for .login-username label
		$wp_customize->add_setting( 'pmpro_login_username_label_justify_content', array(
			'default'           => json_encode( array( 'selected' => 'left' ) ),
			'sanitize_callback' => array( 'Saykoai_Svg_Radio_Button_Control', 'sanitize_svg_radio_button' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Svg_Radio_Button_Control(
			$wp_customize,
			'pmpro_login_username_label_justify_content',
			array(
				'label'       => __( 'Username or Email Address', 'saykoai' ),
				'description' => __( 'Set the justify-content property for the label tag under .login-username.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
				'columns'     => 3,
				'options'     => array(
					array(
						'value' => 'left',
						'label' => __( 'Left', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" /></svg>',
					),
					array(
						'value' => 'center',
						'label' => __( 'Center', 'saykoai' ),
						'svg'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="10" x2="6" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="18" y1="18" x2="6" y2="18"/></svg>',
					),
					array(
						'value' => 'right',
						'label' => __( 'Right', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25" /></svg>',
					),
				),
			)
		) );

		// Justify-content control for .login-remember
		$wp_customize->add_setting( 'pmpro_login_remember_justify_content', array(
			'default'           => json_encode( array( 'selected' => 'left' ) ),
			'sanitize_callback' => array( 'Saykoai_Svg_Radio_Button_Control', 'sanitize_svg_radio_button' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Svg_Radio_Button_Control(
			$wp_customize,
			'pmpro_login_remember_justify_content',
			array(
				'label'       => __( ' Remember Me', 'saykoai' ),
				'description' => __( 'Set the justify-content property for .login-remember.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
				'columns'     => 3,
				'options'     => array(
					array(
						'value' => 'left',
						'label' => __( 'Left', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" /></svg>',
					),
					array(
						'value' => 'center',
						'label' => __( 'Center', 'saykoai' ),
						'svg'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="10" x2="6" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="18" y1="18" x2="6" y2="18"/></svg>',
					),
					array(
						'value' => 'right',
						'label' => __( 'Right', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25" /></svg>',
					),
				),
			)
		) );

		// Text-align control for .pmpro_actions_nav
		$wp_customize->add_setting( 'pmpro_actions_nav_text_align', array(
			'default'           => json_encode( array( 'selected' => 'left' ) ),
			'sanitize_callback' => array( 'Saykoai_Svg_Radio_Button_Control', 'sanitize_svg_radio_button' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Svg_Radio_Button_Control(
			$wp_customize,
			'pmpro_actions_nav_text_align',
			array(
				'label'       => __( 'Lost Password', 'saykoai' ),
				'description' => __( 'Set the text-align property for .pmpro_actions_nav.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
				'columns'     => 4,
				'options'     => array(
					array(
						'value' => 'left',
						'label' => __( 'Left', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
						<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
						</svg>
						',
					),
					array(
						'value' => 'center',
						'label' => __( 'Center', 'saykoai' ),
						'svg'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="10" x2="6" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="18" y1="18" x2="6" y2="18"/></svg>',
					),
					array(
						'value' => 'right',
						'label' => __( 'Right', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
						<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25" />
						</svg>
						',
					),
					array(
						'value' => 'justify',
						'label' => __( 'Justify', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
						<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" />
						</svg>
						',
					),
				),
			)
		) );

		// Text-align control for .login-submit
		$wp_customize->add_setting( 'pmpro_login_submit_text_align', array(
			'default'           => json_encode( array( 'selected' => 'left' ) ),
			'sanitize_callback' => array( 'Saykoai_Svg_Radio_Button_Control', 'sanitize_svg_radio_button' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Svg_Radio_Button_Control(
			$wp_customize,
			'pmpro_login_submit_text_align',
			array(
				'label'       => __( 'Submit Button Alignment', 'saykoai' ),
				'description' => __( 'Set the text-align property for p.login-submit.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
				'columns'     => 4,
				'options'     => array(
					array(
						'value' => 'left',
						'label' => __( 'Left', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
						<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
						</svg>
						',
					),
					array(
						'value' => 'center',
						'label' => __( 'Center', 'saykoai' ),
						'svg'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="10" x2="6" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="18" y1="18" x2="6" y2="18"/></svg>',
					),
					array(
						'value' => 'right',
						'label' => __( 'Right', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
						<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25" />
						</svg>
						',
					),
					array(
						'value' => 'justify',
						'label' => __( 'Justify', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
						<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" />
						</svg>
						',
					),
				),
			)
		) );

		// ========================================
		// Design Tab Settings - Login Card
		// ========================================

		// Background Color (solid and gradient options)
		$wp_customize->add_setting( 'pmpro_login_card_background', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_card_background',
			array(
				'label'            => __( 'Login Card Background', 'saykoai' ),
				'description'      => __( 'Set the background color or gradient for .pmpro_card.pmpro_login_wrap.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'settings'         => 'pmpro_login_card_background',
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
		$wp_customize->add_setting( 'pmpro_login_card_border_style', array(
			'default'           => 'none',
			'sanitize_callback' => array( 'Saykoai_Select_Box_Control', 'sanitize_select_box' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Select_Box_Control(
			$wp_customize,
			'pmpro_login_card_border_style',
			array(
				'label'       => __( 'Border Style', 'saykoai' ),
				'description' => __( 'Choose the border style for .pmpro_card.pmpro_login_wrap.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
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
		$wp_customize->add_setting( 'pmpro_login_card_border_width', array(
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
			'pmpro_login_card_border_width',
			array(
				'label'       => __( 'Border Width', 'saykoai' ),
				'description' => __( 'Set the border width for .pmpro_card.pmpro_login_wrap.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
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
		$wp_customize->add_setting( 'pmpro_login_card_border_color', array(
			'default'           => '#e5e7eb',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_card_border_color',
			array(
				'label'            => __( 'Border Color', 'saykoai' ),
				'description'      => __( 'Set the border color for .pmpro_card.pmpro_login_wrap.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Border Radius (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_login_card_border_radius', array(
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
			'pmpro_login_card_border_radius',
			array(
				'label'       => __( 'Border Radius', 'saykoai' ),
				'description' => __( 'Set the border radius for .pmpro_card.pmpro_login_wrap.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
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
		$wp_customize->add_setting( 'pmpro_login_card_padding', array(
			'default'           => json_encode( array(
				'desktop' => array(
					'top'    => 24,
					'right'  => 24,
					'bottom' => 24,
					'left'   => 24,
					'linked' => true,
					'unit'   => 'px',
				),
				'tablet'  => array(
					'top'    => 20,
					'right'  => 20,
					'bottom' => 20,
					'left'   => 20,
					'linked' => true,
					'unit'   => 'px',
				),
				'mobile'  => array(
					'top'    => 16,
					'right'  => 16,
					'bottom' => 16,
					'left'   => 16,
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
			'pmpro_login_card_padding',
			array(
				'label'       => __( 'Padding', 'saykoai' ),
				'description' => __( 'Set the padding for .pmpro_card.pmpro_login_wrap.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
				'units'       => array( 'px', 'em', 'rem' ),
				'default'     => array(
					'top'    => 24,
					'right'  => 24,
					'bottom' => 24,
					'left'   => 24,
					'linked' => true,
					'unit'   => 'px',
				),
			)
		) );

		// Margin (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_login_card_margin', array(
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
			'pmpro_login_card_margin',
			array(
				'label'       => __( 'Margin', 'saykoai' ),
				'description' => __( 'Set the margin for .pmpro_card.pmpro_login_wrap.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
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

		// Text Color Controls
		// Username label text color
		$wp_customize->add_setting( 'pmpro_login_username_label_color', array(
			'default'           => '#333333',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_username_label_color',
			array(
				'label'            => __( 'Username Label Color', 'saykoai' ),
				'description'      => __( 'Set the text color for the label tag under .login-username.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Password label text color
		$wp_customize->add_setting( 'pmpro_login_password_label_color', array(
			'default'           => '#333333',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_password_label_color',
			array(
				'label'            => __( 'Password Label Color', 'saykoai' ),
				'description'      => __( 'Set the text color for the label tag under .login-password.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Password toggle state span text color
		$wp_customize->add_setting( 'pmpro_login_password_toggle_color', array(
			'default'           => '#666666',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_password_toggle_color',
			array(
				'label'            => __( 'Password Toggle Color', 'saykoai' ),
				'description'      => __( 'Set the text color for the span tag with class pmpro_form_field-password-toggle-state.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Remember label text color
		$wp_customize->add_setting( 'pmpro_login_remember_label_color', array(
			'default'           => '#333333',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_remember_label_color',
			array(
				'label'            => __( 'Remember Me Label Color', 'saykoai' ),
				'description'      => __( 'Set the text color for the label tag under .login-remember.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Actions nav link text color
		$wp_customize->add_setting( 'pmpro_actions_nav_link_color', array(
			'default'           => '#0073aa',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_actions_nav_link_color',
			array(
				'label'            => __( 'Lost Password Link Color', 'saykoai' ),
				'description'      => __( 'Set the text color for the a tag under .pmpro_actions_nav.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );


		// Section Separator - Submit Button
		$wp_customize->add_setting( 'pmpro_login_input_fields_separator', array(
			'sanitize_callback' => '__return_empty_string',
		) );

		$wp_customize->add_control( new Saykoai_Section_Separator_Control(
			$wp_customize,
			'pmpro_login_input_fields_separator',
			array(
				'label'       => __( 'Input Fields Styling', 'saykoai' ),
				'description' => __( 'Customize the input fields appearance and layout.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
			)
		) );
		// ========================================
		// Input Field Controls (Unified for Username & Password)
		// ========================================

		// Input Fields Background Color
		$wp_customize->add_setting( 'pmpro_login_input_bg_color', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_input_bg_color',
			array(
				'label'            => __( 'Input Fields Background Color', 'saykoai' ),
				'description'      => __( 'Set the background color for input fields under .login-username and .login-password.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Input Fields Border Style
		$wp_customize->add_setting( 'pmpro_login_input_border_style', array(
			'default'           => 'solid',
			'sanitize_callback' => array( 'Saykoai_Select_Box_Control', 'sanitize_select_box' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Select_Box_Control(
			$wp_customize,
			'pmpro_login_input_border_style',
			array(
				'label'       => __( 'Input Fields Border Style', 'saykoai' ),
				'description' => __( 'Set the border style for input fields under .login-username and .login-password.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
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

		// Input Fields Border Width (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_login_input_border_width', array(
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
			'pmpro_login_input_border_width',
			array(
				'label'       => __( 'Input Fields Border Width', 'saykoai' ),
				'description' => __( 'Set the border width for input fields under .login-username and .login-password.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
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

		// Input Fields Border Color
		$wp_customize->add_setting( 'pmpro_login_input_border_color', array(
			'default'           => '#d1d5db',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_input_border_color',
			array(
				'label'            => __( 'Input Fields Border Color', 'saykoai' ),
				'description'      => __( 'Set the border color for input fields under .login-username and .login-password.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Input Fields Border Radius (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_login_input_border_radius', array(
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
			'pmpro_login_input_border_radius',
			array(
				'label'       => __( 'Input Fields Border Radius', 'saykoai' ),
				'description' => __( 'Set the border radius for input fields under .login-username and .login-password.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
				'units'       => array( 'px', 'em', 'rem' ),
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

		// Input Fields Text Color
		$wp_customize->add_setting( 'pmpro_login_input_text_color', array(
			'default'           => '#333333',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_input_text_color',
			array(
				'label'            => __( 'Input Fields Text Color', 'saykoai' ),
				'description'      => __( 'Set the text color for input fields under .login-username and .login-password.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Section Separator - Submit Button
		$wp_customize->add_setting( 'pmpro_login_submit_button_separator', array(
			'sanitize_callback' => '__return_empty_string',
		) );

		$wp_customize->add_control( new Saykoai_Section_Separator_Control(
			$wp_customize,
			'pmpro_login_submit_button_separator',
			array(
				'label'       => __( 'Submit Button Styling', 'saykoai' ),
				'description' => __( 'Customize the submit button appearance and layout.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
			)
		) );

		// ========================================
		// Submit Button Controls
		// ========================================

		// Submit Button Background Color
		$wp_customize->add_setting( 'pmpro_login_submit_bg_color', array(
			'default'           => '#0073aa',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_submit_bg_color',
			array(
				'label'            => __( 'Submit Button Background Color', 'saykoai' ),
				'description'      => __( 'Set the background color for the submit button under .login-submit.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => true,
			)
		) );

		// Submit Button Text Color
		$wp_customize->add_setting( 'pmpro_login_submit_text_color', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_submit_text_color',
			array(
				'label'            => __( 'Submit Button Text Color', 'saykoai' ),
				'description'      => __( 'Set the text color for the submit button under .login-submit.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Submit Button Border Style
		$wp_customize->add_setting( 'pmpro_login_submit_border_style', array(
			'default'           => 'solid',
			'sanitize_callback' => array( 'Saykoai_Select_Box_Control', 'sanitize_select_box' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Select_Box_Control(
			$wp_customize,
			'pmpro_login_submit_border_style',
			array(
				'label'       => __( 'Submit Button Border Style', 'saykoai' ),
				'description' => __( 'Set the border style for the submit button under .login-submit.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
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

		// Submit Button Border Width (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_login_submit_border_width', array(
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
			'pmpro_login_submit_border_width',
			array(
				'label'       => __( 'Submit Button Border Width', 'saykoai' ),
				'description' => __( 'Set the border width for the submit button under .login-submit.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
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

		// Submit Button Border Color
		$wp_customize->add_setting( 'pmpro_login_submit_border_color', array(
			'default'           => '#0073aa',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_login_submit_border_color',
			array(
				'label'            => __( 'Submit Button Border Color', 'saykoai' ),
				'description'      => __( 'Set the border color for the submit button under .login-submit.', 'saykoai' ),
				'section'          => 'saykoai_pmpro_membership_login_page_section',
				'size'             => 26,
				'default_colors'   => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_gradients'   => false,
			)
		) );

		// Submit Button Border Radius (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_login_submit_border_radius', array(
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
			'pmpro_login_submit_border_radius',
			array(
				'label'       => __( 'Submit Button Border Radius', 'saykoai' ),
				'description' => __( 'Set the border radius for the submit button under .login-submit.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
				'units'       => array( 'px', 'em', 'rem' ),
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

		// Submit Button Padding (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_login_submit_padding', array(
			'default'           => json_encode( array(
				'desktop' => array(
					'top'    => 10,
					'right'  => 20,
					'bottom' => 10,
					'left'   => 20,
					'linked' => false,
					'unit'   => 'px',
				),
				'tablet'  => array(
					'top'    => 10,
					'right'  => 20,
					'bottom' => 10,
					'left'   => 20,
					'linked' => false,
					'unit'   => 'px',
				),
				'mobile'  => array(
					'top'    => 10,
					'right'  => 20,
					'bottom' => 10,
					'left'   => 20,
					'linked' => false,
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
			'pmpro_login_submit_padding',
			array(
				'label'       => __( 'Submit Button Padding', 'saykoai' ),
				'description' => __( 'Set the padding for the submit button under .login-submit.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
				'units'       => array( 'px', 'em', 'rem' ),
				'default'     => array(
					'top'    => 10,
					'right'  => 20,
					'bottom' => 10,
					'left'   => 20,
					'linked' => false,
					'unit'   => 'px',
				),
			)
		) );

		// Submit Button Margin (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_login_submit_margin', array(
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
			'pmpro_login_submit_margin',
			array(
				'label'       => __( 'Submit Button Margin', 'saykoai' ),
				'description' => __( 'Set the margin for the submit button under .login-submit.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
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

		// Submit Button Width (SvgRadioButtonControl)
		$wp_customize->add_setting( 'pmpro_login_submit_width', array(
			'default'           => json_encode( array( 'selected' => '100%' ) ),
			'sanitize_callback' => array( 'Saykoai_Svg_Radio_Button_Control', 'sanitize_svg_radio_button' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Svg_Radio_Button_Control(
			$wp_customize,
			'pmpro_login_submit_width',
			array(
				'label'       => __( 'Submit Button Width', 'saykoai' ),
				'description' => __( 'Set the width for the submit button under .login-submit.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_membership_login_page_section',
				'columns'     => 4,
				'options'     => array(
					array(
						'value' => '25%',
						'label' => __( '25%', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h6" /></svg>',
					),
					array(
						'value' => '50%',
						'label' => __( '50%', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25" /></svg>',
					),
					array(
						'value' => '75%',
						'label' => __( '75%', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h12" /></svg>',
					),
					array(
						'value' => '100%',
						'label' => __( '100%', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>',
					),
				),
			)
		) );

		// Map controls to tabs
		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			// Map all controls to general tab
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_username_label_justify_content', 'general' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_remember_justify_content', 'general' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_actions_nav_text_align', 'general' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_text_align', 'general' );

			// Map all design controls to design tab
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_card_background', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_card_border_style', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_card_border_width', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_card_border_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_card_border_radius', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_card_padding', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_card_margin', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_username_label_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_password_label_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_remember_label_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_password_toggle_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_actions_nav_link_color', 'design' );
			
			// Input Fields Separator
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_input_fields_separator', 'design' );
			
			// Unified Input Field Controls
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_input_bg_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_input_border_style', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_input_border_width', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_input_border_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_input_border_radius', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_input_text_color', 'design' );
			
			// Submit Button Separator
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_button_separator', 'design' );
			
			// Submit Button Controls
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_bg_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_text_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_border_style', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_border_width', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_border_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_border_radius', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_padding', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_margin', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_login_submit_width', 'design' );
		}
	}
}
