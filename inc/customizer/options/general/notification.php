<?php
/**
 * Notification Section (General > Notification)
 *
 * @package SaykoAI
 */

class SaykoAI_Notification_Customizer {
	/**
	 * Default responsive spacing JSON for notification controls.
	 *
	 * @param array $sides Per-side values: top, right, bottom, left.
	 * @param string $unit CSS unit.
	 * @return string
	 */
	private function default_spacing_json( $sides, $unit = 'px' ) {
		$box = array_merge(
			array(
				'top'    => 0,
				'right'  => 0,
				'bottom' => 0,
				'left'   => 0,
				'unit'   => $unit,
			),
			$sides
		);

		return wp_json_encode(
			array(
				'desktop'        => $box,
				'tablet'         => $box,
				'mobile'         => $box,
				'_is_responsive' => true,
			)
		);
	}

	/**
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	public function __construct( $wp_customize ) {
		$this->register_section( $wp_customize );
	}

	/**
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	private function register_section( $wp_customize ) {
		$wp_customize->add_section(
			'saykoai_notification_section',
			array(
				'title'    => __( 'Notification', 'saykoai' ),
				'priority' => 19,
				'panel'    => 'saykoai_general_panel',
			)
		);

		$palette = function_exists( 'saykoai_get_global_palette_colors' )
			? saykoai_get_global_palette_colors()
			: ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() );

		$wp_customize->add_setting(
			'notification_text_color',
			array(
				'default'           => '#ffffff',
				'sanitize_callback' => 'saykoai_sanitize_color',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new SaykoAI_Color_Button_Control(
				$wp_customize,
				'notification_text_color',
				array(
					'label'             => __( 'Text color', 'saykoai' ),
					'description'       => __( 'Text color for SaykoAI Block toast notifications (.saykoai-notification).', 'saykoai' ),
					'section'           => 'saykoai_notification_section',
					'size'              => 26,
					'default_colors'    => $palette,
					'default_gradients' => array(),
				)
			)
		);

		$wp_customize->add_setting(
			'notification_padding',
			array(
				'default'           => $this->default_spacing_json(
					array(
						'top'    => 12,
						'right'  => 20,
						'bottom' => 12,
						'left'   => 20,
					)
				),
				'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Saykoai_Spacing_Control(
				$wp_customize,
				'notification_padding',
				array(
					'label'         => __( 'Padding', 'saykoai' ),
					'description'   => __( 'Inner spacing for notification messages.', 'saykoai' ),
					'section'       => 'saykoai_notification_section',
					'is_responsive' => true,
					'units'         => array( 'px', 'em', 'rem' ),
				)
			)
		);

		$wp_customize->add_setting(
			'notification_border_style',
			array(
				'default'           => 'solid',
				'sanitize_callback' => 'Saykoai_Select_Box_Control::sanitize_select_box',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Saykoai_Select_Box_Control(
				$wp_customize,
				'notification_border_style',
				array(
					'label'       => __( 'Border style', 'saykoai' ),
					'description' => __( 'Border style for notification messages.', 'saykoai' ),
					'section'     => 'saykoai_notification_section',
					'choices'     => array(
						'none'   => __( 'None', 'saykoai' ),
						'solid'  => __( 'Solid', 'saykoai' ),
						'dashed' => __( 'Dashed', 'saykoai' ),
						'dotted' => __( 'Dotted', 'saykoai' ),
					),
				)
			)
		);

		$wp_customize->add_setting(
			'notification_border_width',
			array(
				'default'           => $this->default_spacing_json(
					array(
						'top'    => 0,
						'right'  => 0,
						'bottom' => 0,
						'left'   => 0,
					)
				),
				'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Saykoai_Spacing_Control(
				$wp_customize,
				'notification_border_width',
				array(
					'label'         => __( 'Border size', 'saykoai' ),
					'description'   => __( 'Border width for each side of notification messages.', 'saykoai' ),
					'section'       => 'saykoai_notification_section',
					'is_responsive' => true,
					'units'         => array( 'px' ),
				)
			)
		);

		$wp_customize->add_setting(
			'notification_border_color',
			array(
				'default'           => '#d1d5db',
				'sanitize_callback' => 'saykoai_sanitize_color',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new SaykoAI_Color_Button_Control(
				$wp_customize,
				'notification_border_color',
				array(
					'label'             => __( 'Border color', 'saykoai' ),
					'description'       => __( 'Border color for notification messages.', 'saykoai' ),
					'section'           => 'saykoai_notification_section',
					'size'              => 26,
					'default_colors'    => $palette,
					'default_gradients' => array(),
				)
			)
		);

		$wp_customize->add_setting(
			'notification_border_radius',
			array(
				'default'           => $this->default_spacing_json(
					array(
						'top'    => 8,
						'right'  => 8,
						'bottom' => 8,
						'left'   => 8,
					)
				),
				'sanitize_callback' => array( 'Saykoai_Spacing_Control', 'sanitize_spacing' ),
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Saykoai_Spacing_Control(
				$wp_customize,
				'notification_border_radius',
				array(
					'label'         => __( 'Border radius', 'saykoai' ),
					'description'   => __( 'Corner radius for notification messages.', 'saykoai' ),
					'section'       => 'saykoai_notification_section',
					'is_responsive' => true,
					'units'         => array( 'px', 'em', 'rem' ),
				)
			)
		);

		$wp_customize->add_control(
			new Saykoai_Section_Separator_Control(
				$wp_customize,
				'notification_backgrounds_separator',
				array(
					'label'   => __( 'Backgrounds', 'saykoai' ),
					'section' => 'saykoai_notification_section',
				)
			)
		);

		$wp_customize->add_setting(
			'notification_success_bg_color',
			array(
				'default'           => '#10b981',
				'sanitize_callback' => 'saykoai_sanitize_color',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new SaykoAI_Color_Button_Control(
				$wp_customize,
				'notification_success_bg_color',
				array(
					'label'             => __( 'Success background', 'saykoai' ),
					'description'       => __( 'Background for .saykoai-notification-success.', 'saykoai' ),
					'section'           => 'saykoai_notification_section',
					'size'              => 26,
					'default_colors'    => $palette,
					'default_gradients' => array(),
				)
			)
		);

		$wp_customize->add_setting(
			'notification_error_bg_color',
			array(
				'default'           => '#ef4444',
				'sanitize_callback' => 'saykoai_sanitize_color',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new SaykoAI_Color_Button_Control(
				$wp_customize,
				'notification_error_bg_color',
				array(
					'label'             => __( 'Error background', 'saykoai' ),
					'description'       => __( 'Background for .saykoai-notification-error.', 'saykoai' ),
					'section'           => 'saykoai_notification_section',
					'size'              => 26,
					'default_colors'    => $palette,
					'default_gradients' => array(),
				)
			)
		);

		$wp_customize->add_setting(
			'notification_info_bg_color',
			array(
				'default'           => '#3b82f6',
				'sanitize_callback' => 'saykoai_sanitize_color',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new SaykoAI_Color_Button_Control(
				$wp_customize,
				'notification_info_bg_color',
				array(
					'label'             => __( 'Info background', 'saykoai' ),
					'description'       => __( 'Background for .saykoai-notification-info.', 'saykoai' ),
					'section'           => 'saykoai_notification_section',
					'size'              => 26,
					'default_colors'    => $palette,
					'default_gradients' => array(),
				)
			)
		);

	}
}
