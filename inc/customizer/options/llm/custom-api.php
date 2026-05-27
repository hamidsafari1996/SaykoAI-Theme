<?php
/**
 * LLM > Custom AI API (API Base URL + API Key)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SaykoAI_LLM_Custom_API_Customizer {
	public function __construct( $wp_customize ) {
		$this->register_controls( $wp_customize );
	}

	private function register_controls( $wp_customize ) {
		$wp_customize->add_section( 'saykoai_llm_custom_api_section', array(
            'title'    => __( 'Custom AI API', 'saykoai' ),
            // placed under LLM title
            'priority' => 12,
        ) );
		// Setting: Custom AI Model Name
		$wp_customize->add_setting( 'llm_custom_api_model', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
			'type'              => 'theme_mod',
		) );

		// Control: Model Name
		$wp_customize->add_control( 'llm_custom_api_model', array(
			'label'       => __( 'Model Name', 'saykoai' ),
			'description' => __( 'Enter the model name to use with your Custom AI API.', 'saykoai' ),
			'section'     => 'saykoai_llm_custom_api_section',
			'settings'    => 'llm_custom_api_model',
			'type'        => 'text',
			'input_attrs' => array( 'autocomplete' => 'off', 'spellcheck' => 'false' ),
		) );
		// Setting: Custom AI API Base URL
		$wp_customize->add_setting( 'llm_custom_api_base', array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
			'type'              => 'theme_mod',
		) );

		// Control: API Base URL
		$wp_customize->add_control( 'llm_custom_api_base', array(
			'label'       => __( 'Custom AI API Base URL', 'saykoai' ),
			'description' => __( 'Enter the base URL of your custom AI API.', 'saykoai' ),
			'section'     => 'saykoai_llm_custom_api_section',
			'settings'    => 'llm_custom_api_base',
			'type'        => 'url',
		) );

		// Setting: Custom AI API Key
		$wp_customize->add_setting( 'llm_custom_api_key', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
			'type'              => 'theme_mod',
		) );

		// Control: API Key (password-style input)
		$wp_customize->add_control( 'llm_custom_api_key', array(
			'label'       => __( 'Custom AI API Key', 'saykoai' ),
			'description' => __( 'Enter your API key for the custom AI endpoint.', 'saykoai' ),
			'section'     => 'saykoai_llm_custom_api_section',
			'settings'    => 'llm_custom_api_key',
			'type'        => 'text',
			'input_attrs' => array( 'type' => 'password', 'autocomplete' => 'off', 'spellcheck' => 'false' ),
		) );
	}
}


