<?php

/**
 * General Customizer Settings
 *
 * @package SaykoAI
 */

/**
 * General Customizer Class
 */
class SaykoAI_General_Customizer
{
	/**
	 * Constructor
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	public function __construct($wp_customize)
	{
		$this->register_general_settings($wp_customize);
	}

	/**
	 * Register general settings
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	private function register_general_settings($wp_customize)
	{
		// General Panel
		$wp_customize->add_panel('saykoai_general_panel', [
			'title' => __('General', 'saykoai'),
			'priority' => 2,
		]);

	}
}
