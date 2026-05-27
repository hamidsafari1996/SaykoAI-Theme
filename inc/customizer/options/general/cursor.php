<?php
/**
 * Cursor Section (General Options → General) – Mouse cursor settings
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cursor Customizer Class
 */
class SaykoAI_Cursor_Customizer {

	/**
	 * Constructor
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	public function __construct( $wp_customize ) {
		$this->register_section( $wp_customize );
	}

	/**
	 * Register section and controls
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	private function register_section( $wp_customize ) {
		$wp_customize->add_section(
			'saykoai_general_cursor_section',
			array(
				'title'    => __( 'Cursor', 'saykoai' ),
				'priority' => 31,
				'panel'    => 'saykoai_general_panel',
			)
		);

		// Tabs control (General / Design).
		$wp_customize->add_setting(
			'saykoai_general_cursor_tabs',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'saykoai_sanitize_select',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new Saykoai_React_Tabs_Control(
				$wp_customize,
				'saykoai_general_cursor_tabs',
				array(
					'label'       => __( 'Cursor Settings', 'saykoai' ),
					'description' => __( 'Configure cursor behavior and design.', 'saykoai' ),
					'section'     => 'saykoai_general_cursor_section',
					'tabs'        => array(
						'general' => array(
							'title'       => __( 'General', 'saykoai' ),
							'description' => __( 'Cursor style and basic behavior.', 'saykoai' ),
						),
						'design'  => array(
							'title'       => __( 'Design', 'saykoai' ),
							'description' => __( 'Cursor images, color, and size.', 'saykoai' ),
						),
					),
					'active_tab'  => 'general',
				)
			)
		);

		// Cursor style select.
		$cursor_style_choices = array(
			'default'       => __( 'Default cursor', 'saykoai' ),
			'custom_upload' => __( 'Upload SVG cursor icon', 'saykoai' ),
			'dot_above'     => __( 'Small dot above cursor', 'saykoai' ),
			'dot_circle'    => __( 'Centered dot with dashed circle', 'saykoai' ),
		);

		$wp_customize->add_setting(
			'cursor_style',
			array(
				'default'           => 'default',
				'sanitize_callback' => function( $value ) {
					$allowed = array( 'default', 'custom_upload', 'dot_above', 'dot_circle' );
					return in_array( $value, $allowed, true ) ? $value : 'default';
				},
				'transport'         => 'postMessage',
				'type'              => 'theme_mod',
			)
		);

		$wp_customize->add_control(
			new Saykoai_Select_Box_Control(
				$wp_customize,
				'cursor_style',
				array(
					'label'       => __( 'Cursor style', 'saykoai' ),
					'description' => __( 'Choose the mouse cursor style. For \"Upload SVG cursor icon\" use the cursor images below.', 'saykoai' ),
					'section'     => 'saykoai_general_cursor_section',
					'choices'     => $cursor_style_choices,
				)
			)
		);

		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'cursor_style', 'general' );
		}

		// Cursor image (normal state) – Design tab.
		$wp_customize->add_setting(
			'cursor_image_normal',
			array(
				'default'           => '',
				'sanitize_callback' => 'absint',
				'transport'         => 'postMessage',
				'type'              => 'theme_mod',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'cursor_image_normal',
				array(
					'label'       => __( 'Cursor image (normal state)', 'saykoai' ),
					'description' => __( 'Upload an image or SVG for the cursor in normal state. Used when \"Upload SVG cursor icon\" is selected.', 'saykoai' ),
					'section'     => 'saykoai_general_cursor_section',
					'mime_type'   => 'image',
				)
			)
		);

		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'cursor_image_normal', 'general' );
		}

		// Cursor image (click state) – Design tab.
		$wp_customize->add_setting(
			'cursor_image_click',
			array(
				'default'           => '',
				'sanitize_callback' => 'absint',
				'transport'         => 'postMessage',
				'type'              => 'theme_mod',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'cursor_image_click',
				array(
					'label'       => __( 'Cursor image (hover state)', 'saykoai' ),
					'description' => __( 'Upload an image or SVG for the cursor when hovering over links, buttons, and other clickable elements. Used when \"Upload SVG cursor icon\" is selected.', 'saykoai' ),
					'section'     => 'saykoai_general_cursor_section',
					'mime_type'   => 'image',
				)
			)
		);

		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'cursor_image_click', 'general' );
		}

		// Color for dot / dashed circle – Design tab.
		$wp_customize->add_setting(
			'cursor_dot_circle_color',
			array(
				'default'           => '#333333',
				'sanitize_callback' => 'saykoai_sanitize_color',
				'transport'         => 'postMessage',
				'type'              => 'theme_mod',
			)
		);

		$palette = function_exists( 'saykoai_get_global_palette_colors' )
			? saykoai_get_global_palette_colors()
			: ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() );

		$wp_customize->add_control(
			new SaykoAI_Color_Button_Control(
				$wp_customize,
				'cursor_dot_circle_color',
				array(
					'label'             => __( 'Dot / circle color', 'saykoai' ),
					'description'       => __( 'Color for the dot or dashed circle when using \"Small dot above cursor\" or \"Centered dot with dashed circle\".', 'saykoai' ),
					'section'           => 'saykoai_general_cursor_section',
					'size'              => 26,
					'default_colors'    => $palette,
					'default_gradients' => array(),
				)
			)
		);

		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'cursor_dot_circle_color', 'design' );
		}

		// Size for dot / dashed circle (responsive slider) – Design tab.
		$wp_customize->add_setting(
			'cursor_dot_circle_size',
			array(
				'default'           => wp_json_encode(
					array(
						'desktop'        => 24,
						'tablet'         => 24,
						'mobile'         => 20,
						'_is_responsive' => true,
					)
				),
				'sanitize_callback' => array( 'Saykoai_Responsive_Control', 'sanitize_responsive' ),
				'transport'         => 'postMessage',
				'type'              => 'theme_mod',
			)
		);

		$wp_customize->add_control(
			new Saykoai_Responsive_Control(
				$wp_customize,
				'cursor_dot_circle_size',
				array(
					'label'        => __( 'Dot / circle size', 'saykoai' ),
					'description'  => __( 'Adjust the size of the dot and dashed circle for the custom cursor modes.', 'saykoai' ),
					'section'      => 'saykoai_general_cursor_section',
					'child_type'   => 'slider',
					'child_options'=> array(
						'min'  => 8,
						'max'  => 100,
						'step' => 1,
						'unit' => 'px',
					),
				)
			)
		);

		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'cursor_dot_circle_size', 'design' );
		}

		// Vertical offset for "Small dot above cursor" – Design tab (responsive slider, same type as Dot / circle size).
		$wp_customize->add_setting(
			'cursor_dot_above_offset',
			array(
				'default'           => wp_json_encode(
					array(
						'desktop'        => -12,
						'tablet'         => -12,
						'mobile'         => -12,
						'_is_responsive' => true,
					)
				),
				'sanitize_callback' => array( 'Saykoai_Responsive_Control', 'sanitize_responsive' ),
				'transport'         => 'postMessage',
				'type'              => 'theme_mod',
			)
		);

		$wp_customize->add_control(
			new Saykoai_Responsive_Control(
				$wp_customize,
				'cursor_dot_above_offset',
				array(
					'label'        => __( 'Dot vertical offset', 'saykoai' ),
					'description'  => __( 'Controls how far above the native cursor the small dot appears in the "Small dot above cursor" mode. Negative values move it up, positive down.', 'saykoai' ),
					'section'      => 'saykoai_general_cursor_section',
					'child_type'   => 'slider',
					'child_options'=> array(
						'min'  => -100,
						'max'  => 100,
						'step' => 1,
						'unit' => 'px',
					),
				)
			)
		);

		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'cursor_dot_above_offset', 'design' );
		}
	}
}