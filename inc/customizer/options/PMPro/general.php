<?php
/**
 * PMPro > General Customizer Settings
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PMPro General Customizer Class
 */
class SaykoAI_PMPro_General_Customizer {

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
	 * Register PMPro General settings
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	private function register_settings( $wp_customize ) {
		// Section under PMPro title
		$wp_customize->add_section( 'saykoai_pmpro_general_section', array(
			'title'    => __( 'PMPro General', 'saykoai' ),
			'priority' => 21, // Under PMPro title (priority 20)
		) );

		// Add tabs control
		$wp_customize->add_setting( 'pmpro_general_tabs', array(
			'default'           => 'general',
			'sanitize_callback' => 'saykoai_sanitize_select',
			'transport'         => 'postMessage',
		) );

		$wp_customize->add_control( new Saykoai_React_Tabs_Control(
			$wp_customize,
			'pmpro_general_tabs',
			array(
				'label'       => __( 'PMPro General Settings', 'saykoai' ),
				'description' => __( 'Customize general Paid Memberships Pro settings.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'tabs'        => array(
					'general' => array(
						'title'       => __( 'General', 'saykoai' ),
						'description' => __( 'General PMPro settings and options.', 'saykoai' ),
					),
					'design'  => array(
						'title'       => __( 'Design', 'saykoai' ),
						'description' => __( 'Visual design and styling options.', 'saykoai' ),
					),
				),
				'active_tab'  => 'general',
			)
		) );

		// Toggle: Make prompt box completely free or use membership restrictions
		$wp_customize->add_setting( 'pmpro_prompt_box_free', array(
			'default'           => false,
			'sanitize_callback' => array( 'Saykoai_Switch_Control', 'sanitize_switch' ),
			'transport'         => 'refresh',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Switch_Control(
			$wp_customize,
			'pmpro_prompt_box_free',
			array(
				'label'       => __( 'Make Prompt Box Completely Free', 'saykoai' ),
				'description' => __( 'When enabled, the prompt box block will be completely free for all users. When disabled, it will function according to the membership levels configured below.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
			)
		) );

		// Map toggle control to general tab
		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_prompt_box_free', 'general' );
		}

		// Get all PMPro membership levels
		$membership_levels = $this->get_membership_levels();

		// Register settings and controls for each membership level
		if ( ! empty( $membership_levels ) ) {
			foreach ( $membership_levels as $level ) {
				$level_id   = isset( $level->id ) ? $level->id : 0;
				$level_name = isset( $level->name ) ? $level->name : sprintf(
					// translators: %d is the numeric ID of the membership level.
					__( 'Level %d', 'saykoai' ),
					$level_id
				);
				$level_name_escaped = esc_html( $level_name );

				// Setting for allowed requests per level
				$setting_id = 'pmpro_level_' . $level_id . '_allowed_requests';
				$wp_customize->add_setting( $setting_id, array(
					'default'           => 0,
					'sanitize_callback' => array( 'Saykoai_Number_Input_Control', 'sanitize_number_input' ),
					'transport'         => 'refresh',
					'type'              => 'theme_mod',
				) );

				// Control: Number input for allowed requests
				$wp_customize->add_control( new Saykoai_Number_Input_Control(
					$wp_customize,
					$setting_id,
					array(
						'label'       => $level_name_escaped,
						'description' => sprintf(
							// translators: %s is the membership level name.
							esc_html__( 'Set the allowed number of requests for %s members.', 'saykoai' ),
							$level_name_escaped
						),
						'section'     => 'saykoai_pmpro_general_section',
						'min'         => 0,
						'max'         => 999999,
						'step'        => 1,
						'unit'        => '',
						'default'     => 0,
					)
				) );

				// Map control to general tab
				if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
					Saykoai_React_Tabs_Control::add_control_to_tab( $setting_id, 'general' );
				}
			}
		} else {
			// Show message if no levels found
			$wp_customize->add_setting( 'pmpro_no_levels_message', array(
				'sanitize_callback' => '__return_empty_string',
			) );

			$wp_customize->add_control( 'pmpro_no_levels_message', array(
				'section'     => 'saykoai_pmpro_general_section',
				'label'       => __( 'No Membership Levels', 'saykoai' ),
				'description' => __( 'No membership levels found. Please create membership levels in Paid Memberships Pro settings.', 'saykoai' ),
				'type'        => 'hidden',
			) );

			if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
				Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_no_levels_message', 'general' );
			}
		}

		// Limit Popup Template Selection
		// Build choices from saykoai_template CPT with meta field
		$popup_template_choices = array( 0 => __( 'Default', 'saykoai' ) );
		$popup_templates = get_posts( array(
			'post_type'      => 'saykoai_template',
			'post_status'    => array( 'publish', 'draft' ),
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'meta_key'       => 'saykoai_template_driver_type',
			'meta_value'     => 'layout',
		) );
		if ( ! empty( $popup_templates ) && ! is_wp_error( $popup_templates ) ) {
			foreach ( $popup_templates as $template ) {
				// Skip null or invalid template objects
				if ( ! $template || ! is_object( $template ) || ! isset( $template->ID ) ) {
					continue;
				}
				$popup_template_choices[ (string) $template->ID ] = $template->post_title . ( 'publish' === $template->post_status ? '' : ' (' . ucfirst( $template->post_status ) . ')' );
			}
		}

		// Setting: selected limit popup template
		$wp_customize->add_setting( 'pmpro_limit_popup_template_id', array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
			'type'              => 'theme_mod',
		) );

		// Control: select box of templates
		$wp_customize->add_control( new Saykoai_Select_Box_Control(
			$wp_customize,
			'pmpro_limit_popup_template_id',
			array(
				'label'       => __( 'Limit Popup Template', 'saykoai' ),
				'description' => __( 'Choose a Template Builder layout to use for the limit popup. Select "Default" to use the built-in popup with Customizer styles.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'choices'     => $popup_template_choices,
			)
		) );

		// Map template control to general tab
		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_template_id', 'general' );
		}

		// ========================================
		// Design Tab Settings - Limited Popup
		// ========================================

		// Popup Background - single color button with tabs (Color | Gradient | Image)
		$wp_customize->add_setting( 'pmpro_limit_popup_background', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_background',
			array(
				'label'       => __( 'Popup Background', 'saykoai' ),
				'description' => __( 'Pick a color or gradient for .saykoai-limit-modal-content (styles applied via CSS, not inline).', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'settings'    => 'pmpro_limit_popup_background',
				'size'        => 40,
				'show_label'  => true,
				'show_description' => true,
				'default_colors' => function_exists( 'saykoai_get_global_palette_colors' ) ? saykoai_get_global_palette_colors() : ( function_exists( 'saykoai_get_global_palette_defaults' ) ? saykoai_get_global_palette_defaults() : array() ),
				'show_opacity' => true,
				'show_color_code' => true,
				'show_swatches' => true,
				'show_gradients' => true,
				'show_image' => false,
			)
		) );

		// Border Radius (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_limit_popup_border_radius', array(
			'default'           => json_encode( array(
				'desktop' => array(
					'top'    => 8,
					'right'  => 8,
					'bottom' => 8,
					'left'   => 8,
					'linked' => true,
					'unit'   => 'px',
				),
				'tablet'  => array(
					'top'    => 8,
					'right'  => 8,
					'bottom' => 8,
					'left'   => 8,
					'linked' => true,
					'unit'   => 'px',
				),
				'mobile'  => array(
					'top'    => 8,
					'right'  => 8,
					'bottom' => 8,
					'left'   => 8,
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
			'pmpro_limit_popup_border_radius',
			array(
				'label'       => __( 'Border Radius', 'saykoai' ),
				'description' => __( 'Set the border radius for .saykoai-limit-modal-content (styles applied via CSS, not inline).', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'units'       => array( 'px', 'em', 'rem' ),
				'default'     => array(
					'top'    => 8,
					'right'  => 8,
					'bottom' => 8,
					'left'   => 8,
					'linked' => true,
					'unit'   => 'px',
				),
			)
		) );

		// Padding (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_limit_popup_padding', array(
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
			'pmpro_limit_popup_padding',
			array(
				'label'       => __( 'Padding', 'saykoai' ),
				'description' => __( 'Set the padding for .saykoai-limit-modal-content (styles applied via CSS, not inline).', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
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

		// Max Width (Responsive Slider)
		$wp_customize->add_setting( 'pmpro_limit_popup_max_width', array(
			'default'           => json_encode( array(
				'desktop'         => 600,
				'tablet'          => 500,
				'mobile'          => 400,
				'_is_responsive'  => true,
			) ),
			'sanitize_callback' => array( 'Saykoai_Responsive_Control', 'sanitize_responsive' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Responsive_Control(
			$wp_customize,
			'pmpro_limit_popup_max_width',
			array(
				'label'       => __( 'Max Width', 'saykoai' ),
				'description' => __( 'Set the maximum width for .saykoai-limit-modal-content (styles applied via CSS, not inline).', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'child_type' => 'slider',
				'child_options' => array(
					'min'   => 300,
					'max'   => 1200,
					'step'  => 10,
					'unit'  => 'px',
					'units' => array( 'px' ),
				),
				'default' => array(
					'desktop'        => 600,
					'tablet'         => 500,
					'mobile'         => 400,
					'_is_responsive' => true,
				),
			)
		) );

		// Icon Selection (SVG Radio Button)
		$wp_customize->add_setting( 'pmpro_limit_popup_icon', array(
			'default'           => json_encode( array( 'selected' => 'lock' ) ),
			'sanitize_callback' => array( 'Saykoai_Svg_Radio_Button_Control', 'sanitize_svg_radio_button' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Svg_Radio_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_icon',
			array(
				'label'       => __( 'Popup Icon', 'saykoai' ),
				'description' => __( 'Choose an icon to display in the limited popup.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'columns'     => 3,
				'options'     => array(
					array(
						'value' => 'lock',
						'label' => __( 'Lock', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
						<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
						</svg>
						',
					),
					array(
						'value' => 'alert-circle',
						'label' => __( 'Alert Circle', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" /></svg>',
					),
					array(
						'value' => 'info',
						'label' => __( 'Info', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>',
					),
					array(
						'value' => 'shield',
						'label' => __( 'Shield', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.25-8.25-3.286Zm0 13.036h.008v.008H12v-.008Z" /></svg>',
					),
					array(
						'value' => 'star',
						'label' => __( 'Star', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>',
					),
					array(
						'value' => 'sparkles',
						'label' => __( 'sparkles', 'saykoai' ),
						'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" /></svg>',
					),
				),
			)
		) );

		// Text Alignment (SVG Radio Button)
		$wp_customize->add_setting( 'pmpro_limit_popup_text_align', array(
			'default'           => json_encode( array( 'selected' => 'center' ) ),
			'sanitize_callback' => array( 'Saykoai_Svg_Radio_Button_Control', 'sanitize_svg_radio_button' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Svg_Radio_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_text_align',
			array(
				'label'       => __( 'Text Alignment', 'saykoai' ),
				'description' => __( 'Set the text alignment for the popup content.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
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

		// Title Text
		$wp_customize->add_setting( 'pmpro_limit_popup_title_text', array(
			'default'           => __( 'Message Limit Reached', 'saykoai' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( 'pmpro_limit_popup_title_text', array(
			'label'       => __( 'Title Text', 'saykoai' ),
			'description' => __( 'Set the title text for the limit popup.', 'saykoai' ),
			'section'     => 'saykoai_pmpro_general_section',
			'type'        => 'text',
		) );

		// Submessage Text
		$wp_customize->add_setting( 'pmpro_limit_popup_submessage_text', array(
			'default'           => __( 'To continue using the AI assistant, please upgrade your membership to a higher tier with more message allowance.', 'saykoai' ),
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( 'pmpro_limit_popup_submessage_text', array(
			'label'       => __( 'Submessage Text', 'saykoai' ),
			'description' => __( 'Set the submessage text for the limit popup.', 'saykoai' ),
			'section'     => 'saykoai_pmpro_general_section',
			'type'        => 'textarea',
		) );

		// Map text controls to design tab
		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_title_text', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_submessage_text', 'design' );
		}

		// Color Pickers for Text Elements

		// Title Color (h2.saykoai-limit-modal-title)
		$wp_customize->add_setting( 'pmpro_limit_popup_title_color', array(
			'default'           => '#1f2937',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_title_color',
			array(
				'label'       => __( 'Title Color', 'saykoai' ),
				'description' => __( 'Color for h2.saykoai-limit-modal-title', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => false,
			)
		) );

		// Message Color (p.saykoai-limit-modal-message)
		$wp_customize->add_setting( 'pmpro_limit_popup_message_color', array(
			'default'           => '#4b5563',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_message_color',
			array(
				'label'       => __( 'Message Color', 'saykoai' ),
				'description' => __( 'Color for p.saykoai-limit-modal-message', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => false,
			)
		) );

		// Submessage Color (p.saykoai-limit-modal-submessage)
		$wp_customize->add_setting( 'pmpro_limit_popup_submessage_color', array(
			'default'           => '#6b7280',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_submessage_color',
			array(
				'label'       => __( 'Submessage Color', 'saykoai' ),
				'description' => __( 'Color for p.saykoai-limit-modal-submessage', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => false,
			)
		) );

		// Strong Tag Color
		$wp_customize->add_setting( 'pmpro_limit_popup_strong_color', array(
			'default'           => '#111827',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_strong_color',
			array(
				'label'       => __( 'Strong Text Color', 'saykoai' ),
				'description' => __( 'Color for strong tags within the popup', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => false,
			)
		) );

		// Icon Color
		$wp_customize->add_setting( 'pmpro_limit_popup_icon_color', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_icon_color',
			array(
				'label'       => __( 'Icon Color', 'saykoai' ),
				'description' => __( 'Color for .saykoai-limit-modal-icon', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => false,
			)
		) );

		// Progress Fill Background Color
		$wp_customize->add_setting( 'pmpro_limit_popup_progress_fill_bg', array(
			'default'           => '#f59e0b',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_progress_fill_bg',
			array(
				'label'       => __( 'Progress Fill Background', 'saykoai' ),
				'description' => __( 'Background color for .saykoai-limit-modal-progress-fill', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => true,
			)
		) );

		// Progress Text Color
		$wp_customize->add_setting( 'pmpro_limit_popup_progress_text_color', array(
			'default'           => '#6b7280',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_progress_text_color',
			array(
				'label'       => __( 'Progress Text Color', 'saykoai' ),
				'description' => __( 'Text color for .saykoai-limit-modal-progress-text', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => false,
			)
		) );

		// ========================================
		// Button Settings Section
		// ========================================

		// Section Separator
		$wp_customize->add_setting( 'pmpro_limit_popup_buttons_separator', array(
			'sanitize_callback' => '__return_empty_string',
		) );

		$wp_customize->add_control( new Saykoai_Section_Separator_Control(
			$wp_customize,
			'pmpro_limit_popup_buttons_separator',
			array(
				'label'       => __( 'Button Settings', 'saykoai' ),
				'description' => __( 'Customize the footer buttons appearance and behavior.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
			)
		) );

		// Secondary Button Label
		$wp_customize->add_setting( 'pmpro_limit_popup_btn_secondary_label', array(
			'default'           => __( 'Maybe Later', 'saykoai' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( 'pmpro_limit_popup_btn_secondary_label', array(
			'label'       => __( 'Secondary Button Label', 'saykoai' ),
			'description' => __( 'Text for the secondary button (closes the modal).', 'saykoai' ),
			'section'     => 'saykoai_pmpro_general_section',
			'type'        => 'text',
		) );

		// Primary Button Label
		$wp_customize->add_setting( 'pmpro_limit_popup_btn_primary_label', array(
			'default'           => __( 'Upgrade Membership', 'saykoai' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( 'pmpro_limit_popup_btn_primary_label', array(
			'label'       => __( 'Primary Button Label', 'saykoai' ),
			'description' => __( 'Text for the primary button (redirects to membership levels).', 'saykoai' ),
			'section'     => 'saykoai_pmpro_general_section',
			'type'        => 'text',
		) );

		// Primary Button URL
		$wp_customize->add_setting( 'pmpro_limit_popup_btn_primary_url', array(
			'default'           => '/membership-levels/',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( 'pmpro_limit_popup_btn_primary_url', array(
			'label'       => __( 'Primary Button URL', 'saykoai' ),
			'description' => __( 'URL for the primary button (redirects to membership levels page).', 'saykoai' ),
			'section'     => 'saykoai_pmpro_general_section',
			'type'        => 'url',
		) );

		// Button Border Radius (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_limit_popup_btn_border_radius', array(
			'default'           => json_encode( array(
				'desktop' => array(
					'top'    => 8,
					'right'  => 8,
					'bottom' => 8,
					'left'   => 8,
					'linked' => true,
					'unit'   => 'px',
				),
				'tablet'  => array(
					'top'    => 8,
					'right'  => 8,
					'bottom' => 8,
					'left'   => 8,
					'linked' => true,
					'unit'   => 'px',
				),
				'mobile'  => array(
					'top'    => 8,
					'right'  => 8,
					'bottom' => 8,
					'left'   => 8,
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
			'pmpro_limit_popup_btn_border_radius',
			array(
				'label'       => __( 'Button Border Radius', 'saykoai' ),
				'description' => __( 'Set the border radius for buttons (styles applied via CSS, not inline).', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'units'       => array( 'px', 'em', 'rem' ),
				'default'     => array(
					'top'    => 8,
					'right'  => 8,
					'bottom' => 8,
					'left'   => 8,
					'linked' => true,
					'unit'   => 'px',
				),
			)
		) );

		// Button Background Color
		$wp_customize->add_setting( 'pmpro_limit_popup_btn_bg', array(
			'default'           => '#3b82f6',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_btn_bg',
			array(
				'label'       => __( 'Primary Button Background', 'saykoai' ),
				'description' => __( 'Background color for the "Upgrade Membership" button.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => true,
			)
		) );

		// Primary Button Text Color
		$wp_customize->add_setting( 'pmpro_limit_popup_btn_text_color', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_btn_text_color',
			array(
				'label'       => __( 'Primary Button Text Color', 'saykoai' ),
				'description' => __( 'Text color for the "Upgrade Membership" button.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => false,
			)
		) );

		// Secondary Button Background Color
		$wp_customize->add_setting( 'pmpro_limit_popup_btn_secondary_bg', array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_btn_secondary_bg',
			array(
				'label'       => __( 'Secondary Button Background', 'saykoai' ),
				'description' => __( 'Background color for the "Maybe Later" button.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => true,
			)
		) );

		// Secondary Button Text Color
		$wp_customize->add_setting( 'pmpro_limit_popup_btn_secondary_text_color', array(
			'default'           => '#6b7280',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new SaykoAI_Color_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_btn_secondary_text_color',
			array(
				'label'       => __( 'Secondary Button Text Color', 'saykoai' ),
				'description' => __( 'Text color for the "Maybe Later" button.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'show_gradients' => false,
			)
		) );

		// Button Padding (Spacing Control - Responsive)
		$wp_customize->add_setting( 'pmpro_limit_popup_btn_padding', array(
			'default'           => json_encode( array(
				'desktop' => array(
					'top'    => 12,
					'right'  => 24,
					'bottom' => 12,
					'left'   => 24,
					'linked' => false,
					'unit'   => 'px',
				),
				'tablet'  => array(
					'top'    => 12,
					'right'  => 24,
					'bottom' => 12,
					'left'   => 24,
					'linked' => false,
					'unit'   => 'px',
				),
				'mobile'  => array(
					'top'    => 12,
					'right'  => 24,
					'bottom' => 12,
					'left'   => 24,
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
			'pmpro_limit_popup_btn_padding',
			array(
				'label'       => __( 'Button Padding', 'saykoai' ),
				'description' => __( 'Set the padding for buttons (styles applied via CSS, not inline).', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'units'       => array( 'px', 'em', 'rem' ),
				'default'     => array(
					'top'    => 12,
					'right'  => 24,
					'bottom' => 12,
					'left'   => 24,
					'linked' => false,
					'unit'   => 'px',
				),
			)
		) );

		// Button Layout Mode
		$wp_customize->add_setting( 'pmpro_limit_popup_btn_layout', array(
			'default'           => json_encode( array( 'selected' => 'equal' ) ),
			'sanitize_callback' => array( 'Saykoai_Svg_Radio_Button_Control', 'sanitize_svg_radio_button' ),
			'transport'         => 'postMessage',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( new Saykoai_Svg_Radio_Button_Control(
			$wp_customize,
			'pmpro_limit_popup_btn_layout',
			array(
				'label'       => __( 'Button Layout Mode', 'saykoai' ),
				'description' => __( 'Choose how the buttons are sized in the footer.', 'saykoai' ),
				'section'     => 'saykoai_pmpro_general_section',
				'columns'     => 3,
				'options'     => array(
					array(
						'value' => 'equal',
						'label' => __( 'Equal Width', 'saykoai' ),
						'svg'   => '<svg width="160" height="33" viewBox="0 0 160 33" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect width="77" height="33" rx="3" fill="#D9D9D9"/>
						<rect x="83" width="77" height="33" rx="3" fill="#D9D9D9"/>
						</svg>',
					),
					array(
						'value' => 'secondary-large',
						'label' => __( 'Maybe Later Larger', 'saykoai' ),
						'svg'   => '<svg width="158" height="33" viewBox="0 0 158 33" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect width="105" height="33" rx="3" fill="#D9D9D9"/>
						<rect x="111" width="47" height="33" rx="3" fill="#D9D9D9"/>
						</svg>',
					),
					array(
						'value' => 'primary-large',
						'label' => __( 'Upgrade Larger', 'saykoai' ),
						'svg'   => '<svg width="158" height="33" viewBox="0 0 158 33" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect width="47" height="33" rx="3" fill="#D9D9D9"/>
						<rect x="53" width="105" height="33" rx="3" fill="#D9D9D9"/>
						</svg>',
					),
				),
			)
		) );

		// Map all design controls to the design tab
		if ( class_exists( 'Saykoai_React_Tabs_Control' ) ) {
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_background', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_border_radius', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_padding', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_max_width', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_icon', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_text_align', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_title_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_message_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_submessage_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_strong_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_icon_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_progress_fill_bg', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_progress_text_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_buttons_separator', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_btn_secondary_label', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_btn_primary_label', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_btn_primary_url', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_btn_border_radius', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_btn_bg', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_btn_text_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_btn_secondary_bg', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_btn_secondary_text_color', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_btn_padding', 'design' );
			Saykoai_React_Tabs_Control::add_control_to_tab( 'pmpro_limit_popup_btn_layout', 'design' );
		}
	}

	/**
	 * Get all PMPro membership levels
	 *
	 * @return array Array of membership level objects.
	 */
	private function get_membership_levels() {
		$levels = array();

		if ( function_exists( 'pmpro_getAllLevels' ) ) {
			$levels = pmpro_getAllLevels( false, true );
		} elseif ( class_exists( 'PMPro' ) && method_exists( 'PMPro', 'getAllLevels' ) ) {
			$levels = PMPro::getAllLevels( false, true );
		} else {
			// Fallback: try to get levels from database directly when PMPro plugin is not active
			global $wpdb;
			$table_name = $wpdb->prefix . 'pmpro_membership_levels';

			// Check if table exists
			$table_exists = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = %s AND table_name = %s",
					DB_NAME,
					$table_name
				)
			);

			if ( $table_exists ) {
				// Use prepare() with value placeholder - table name is from wpdb prefix + constant (trusted source)
				$levels = $wpdb->get_results(
					$wpdb->prepare(
						"SELECT * FROM `{$wpdb->prefix}pmpro_membership_levels` WHERE 1 = %d ORDER BY id ASC",
						1
					)
				);
			}
		}

		return is_array( $levels ) ? $levels : array();
	}
}
