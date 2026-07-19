<?php
/**
 * LLM > OpenAI API (API Key + Model Selection)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Helper function to get available OpenAI models
if ( ! function_exists( 'saykoai_get_available_openai_models' ) ) {
	/**
	 * Get available OpenAI models
	 *
	 * @return array Array of model options.
	 */
	function saykoai_get_available_openai_models() {
		return array(
			'gpt-5.2'          => 'GPT‑5.2',
			'gpt-5-mini'       => 'GPT‑5 mini',
			'gpt-4.1'          => 'GPT‑4.1',
			'gpt-4.1-mini'     => 'GPT‑4.1 mini',
		);
	}
}

// Helper function to resolve the OpenAI API key from WordPress core's
// Connectors API (WordPress 7.0+, Settings > Connectors), instead of a
// theme_mod. The API key field was removed from Customizer > OpenAI; models
// and personality remain configured there.
if ( ! function_exists( 'saykoai_get_openai_api_key' ) ) {
	/**
	 * Resolve the OpenAI API key.
	 *
	 * Mirrors the resolution order documented for WordPress 7.0's Connectors
	 * API for api_key-type connectors: environment variable, then PHP
	 * constant, then the database option the Connectors screen saves to
	 * (pattern: connectors_ai_{id}_api_key).
	 *
	 * NOTE: The Connectors API is new (WordPress 7.0, and marked
	 * experimental as of Gutenberg 22.7 at the time this was written). The
	 * exact connector id WordPress core uses for its bundled OpenAI
	 * connector is expected to be 'openai', but this should be verified
	 * against the actual installed WordPress/Gutenberg version - if core
	 * ever exposes a stable helper for reading a connector's raw credential
	 * (as opposed to wp_get_connector(), which returns connector metadata
	 * and may mask the key), prefer that over this manual resolution.
	 *
	 * @return string API key, or empty string if not configured anywhere.
	 */
	function saykoai_get_openai_api_key() {
		$connectorId = 'openai';

		// 1) Environment variable (highest priority per Connectors API docs)
		$envKey = getenv( 'OPENAI_API_KEY' );
		if ( is_string( $envKey ) && $envKey !== '' ) {
			return $envKey;
		}

		// 2) PHP constant (define('OPENAI_API_KEY', 'sk-...') in wp-config.php)
		if ( defined( 'OPENAI_API_KEY' ) && OPENAI_API_KEY !== '' ) {
			return (string) OPENAI_API_KEY;
		}

		// 3) Database option saved via the Settings > Connectors screen
		$dbKey = get_option( "connectors_ai_{$connectorId}_api_key", '' );
		if ( is_string( $dbKey ) && $dbKey !== '' ) {
			return $dbKey;
		}

		// 4) Backward-compat fallback: the old Customizer field, in case this
		// runs on a site not yet upgraded to WordPress 7.0 / Connectors, or
		// mid-migration. Remove this fallback once all sites are confirmed
		// migrated.
		$legacyKey = get_theme_mod( 'llm_openai_api_key', '' );
		if ( is_string( $legacyKey ) && $legacyKey !== '' ) {
			return $legacyKey;
		}

		return '';
	}
}

class SaykoAI_LLM_OpenAI_Customizer {
	/**
	 * Available OpenAI models
	 *
	 * @return array Array of model options.
	 */
	private function get_available_models() {
		return saykoai_get_available_openai_models();
	}

	public function __construct( $wp_customize ) {
		$this->register_controls( $wp_customize );
	}

	private function register_controls( $wp_customize ) {
        $wp_customize->add_section( 'saykoai_llm_openai_section', array(
            'title'       => __( 'OpenAI', 'saykoai' ),
            // placed under LLM title
            'priority'    => 11,
            'description' => sprintf(
				/* translators: %s: link to the Settings > Connectors screen */
				__( 'The OpenAI API key is configured under Settings > Connectors (introduced in WordPress 7.0), not here. The settings below (models, personality) still apply on top of that connection. %s', 'saykoai' ),
				'<br><a href="' . esc_url( admin_url('options-connectors.php') ) . '" class="flex justify-center items-center bg-saykoai-green hover:bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2 font-medium px-4 py-2 w-full !not-italic mt-3" target="_top">' . esc_html__('Open Settings > Connectors', 'saykoai') . '</a>'
			),
        ) );
		// NOTE: The OpenAI API key is no longer configured here.
		// As of WordPress 7.0, API keys are managed centrally via
		// Settings > Connectors (Connectors API). See
		// saykoai_get_openai_api_key() below for how the key is resolved.

		// Setting: Selected OpenAI Models (stored as array of model IDs)
		$wp_customize->add_setting( 'llm_openai_models', array(
			'default'           => array(),
			'sanitize_callback' => array( $this, 'sanitize_models_array' ),
			'transport'         => 'refresh',
			'type'              => 'theme_mod',
		) );

		// Setting: Chat Personality / System Instruction
		$wp_customize->add_setting( 'llm_chat_personality', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'refresh',
			'type'              => 'theme_mod',
		) );

		$wp_customize->add_control( 'llm_chat_personality', array(
			'label'       => __( 'Chat Personality', 'saykoai' ),
			'description' => __( 'Describe who the AI is or what character it plays. For example: "You are a helpful pirate assistant who speaks in nautical terms." Leave blank for default behavior.', 'saykoai' ),
			'section'     => 'saykoai_llm_openai_section',
			'settings'    => 'llm_chat_personality',
			'type'        => 'textarea',
			'input_attrs' => array(
				'rows'        => 4,
				'placeholder' => __( 'e.g., You are a friendly coding tutor who explains concepts simply.', 'saykoai' ),
			),
		) );

		// Add custom control for model management
		require_once get_parent_theme_file_path( '/inc/customizer/controls/openai-models-checkbox.php' );
		$wp_customize->add_control( new Saykoai_OpenAI_Models_Checkbox_Control(
			$wp_customize,
			'llm_openai_models',
			array(
				'label'       => __( 'Available Models', 'saykoai' ),
				'description' => sprintf(
					/* translators: %s: link to OpenAI models documentation */
					__( 'Add custom OpenAI models that should be available in Gutenberg blocks. View available models %s.', 'saykoai' ),
					'<a href="' . esc_url( 'https://platform.openai.com/docs/models' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'here', 'saykoai' ) . '</a>'
				),
				'section'     => 'saykoai_llm_openai_section',
			)
		) );
	}

	/**
	 * Sanitize models array
	 *
	 * @param mixed $value JSON string or array of model objects.
	 * @return array Sanitized array.
	 */
	public function sanitize_models_array( $value ) {
		// Handle JSON string from control
		if ( is_string( $value ) ) {
			$decoded = json_decode( $value, true );
			if ( is_array( $decoded ) ) {
				$value = $decoded;
			} else {
				$value = array();
			}
		}
		
		if ( ! is_array( $value ) ) {
			return array();
		}
		
		$sanitized = array();
		
		foreach ( $value as $model ) {
			// Handle both old format (string ID) and new format (object)
			if ( is_string( $model ) ) {
				// Legacy format - convert to new format
				$sanitized[] = array(
					'id'            => sanitize_text_field( $model ),
					'title'         => sanitize_text_field( $model ),
					'input_tokens'  => 0,
					'output_tokens' => 0,
				);
			} elseif ( is_array( $model ) ) {
				// New format - validate and sanitize
				$sanitized_model = array(
					'id'            => isset( $model['id'] ) ? sanitize_text_field( $model['id'] ) : '',
					'title'         => isset( $model['title'] ) ? sanitize_text_field( $model['title'] ) : '',
					'input_tokens'  => isset( $model['input_tokens'] ) ? absint( $model['input_tokens'] ) : 0,
					'output_tokens' => isset( $model['output_tokens'] ) ? absint( $model['output_tokens'] ) : 0,
				);
				if ( isset( $model['temperature'] ) && is_numeric( $model['temperature'] ) ) {
					$t = (float) $model['temperature'];
					if ( $t >= 0 && $t <= 2 ) {
						$sanitized_model['temperature'] = $t;
					}
				}
				if ( ! empty( $model['reasoning_effort'] ) ) {
					$sanitized_model['reasoning_effort'] = sanitize_key( $model['reasoning_effort'] );
				}
				if ( ! empty( $model['endpoint_type'] ) ) {
					$sanitized_model['endpoint_type'] = sanitize_key( $model['endpoint_type'] );
				}
				if ( ! empty( $model['fallback_model'] ) ) {
					$sanitized_model['fallback_model'] = sanitize_text_field( $model['fallback_model'] );
				}

				// Only add if ID is not empty
				if ( ! empty( $sanitized_model['id'] ) ) {
					// Use ID as title if title is empty
					if ( empty( $sanitized_model['title'] ) ) {
						$sanitized_model['title'] = $sanitized_model['id'];
					}
					$sanitized[] = $sanitized_model;
				}
			}
		}
		
		return $sanitized;
	}
}

// REST API endpoint for Gutenberg blocks
add_action( 'rest_api_init', function() {
	register_rest_route( 'saykoai/v1', '/openai-models', array(
		'methods'             => 'GET',
		'callback'            => function() {
			$selected = get_theme_mod( 'llm_openai_models', array() );
			
			// Handle JSON string format
			if ( is_string( $selected ) ) {
				$decoded = json_decode( $selected, true );
				if ( is_array( $decoded ) ) {
					$selected = $decoded;
				} else {
					$selected = array();
				}
			}
			
			if ( ! is_array( $selected ) ) {
				$selected = array();
			}
			
			$models = array();
			foreach ( $selected as $model ) {
				// Handle both old format (string) and new format (array)
				if ( is_string( $model ) ) {
					$models[] = array(
						'id'            => $model,
						'name'          => $model,
						'input_tokens'  => 0,
						'output_tokens' => 0,
					);
				} elseif ( is_array( $model ) ) {
					$models[] = array(
						'id'            => isset( $model['id'] ) ? $model['id'] : '',
						'name'          => isset( $model['title'] ) ? $model['title'] : ( isset( $model['id'] ) ? $model['id'] : '' ),
						'input_tokens'  => isset( $model['input_tokens'] ) ? absint( $model['input_tokens'] ) : 0,
						'output_tokens' => isset( $model['output_tokens'] ) ? absint( $model['output_tokens'] ) : 0,
					);
				}
			}
			
			return new WP_REST_Response( $models, 200 );
		},
		'permission_callback' => function() {
			return current_user_can( 'edit_posts' );
		},
	) );
} );

// Helper function to get OpenAI models (for use in blocks or other code)
if ( ! function_exists( 'saykoai_get_openai_models' ) ) {
	/**
	 * Get selected OpenAI models
	 *
	 * @return array Array of selected model configurations.
	 */
	function saykoai_get_openai_models() {
		$selected = get_theme_mod( 'llm_openai_models', array() );
		
		// Handle JSON string format
		if ( is_string( $selected ) ) {
			$decoded = json_decode( $selected, true );
			if ( is_array( $decoded ) ) {
				$selected = $decoded;
			} else {
				$selected = array();
			}
		}
		
		if ( ! is_array( $selected ) ) {
			return array();
		}
		
		$models = array();
		foreach ( $selected as $model ) {
			// Handle both old format (string) and new format (array)
			if ( is_string( $model ) ) {
				$models[] = array(
					'id'            => $model,
					'name'          => $model,
					'input_tokens'  => 0,
					'output_tokens' => 0,
				);
			} elseif ( is_array( $model ) ) {
				$entry = array(
					'id'            => isset( $model['id'] ) ? $model['id'] : '',
					'name'          => isset( $model['title'] ) ? $model['title'] : ( isset( $model['id'] ) ? $model['id'] : '' ),
					'input_tokens'  => isset( $model['input_tokens'] ) ? absint( $model['input_tokens'] ) : 0,
					'output_tokens' => isset( $model['output_tokens'] ) ? absint( $model['output_tokens'] ) : 0,
				);
				if ( isset( $model['temperature'] ) && is_numeric( $model['temperature'] ) ) {
					$entry['temperature'] = (float) $model['temperature'];
				}
				if ( ! empty( $model['reasoning_effort'] ) ) {
					$entry['reasoning_effort'] = sanitize_key( $model['reasoning_effort'] );
				}
				if ( ! empty( $model['max_total_tokens'] ) && is_numeric( $model['max_total_tokens'] ) ) {
					$entry['max_total_tokens'] = absint( $model['max_total_tokens'] );
				}
				if ( ! empty( $model['endpoint_type'] ) ) {
					$entry['endpoint_type'] = sanitize_key( $model['endpoint_type'] );
				}
				if ( ! empty( $model['fallback_model'] ) ) {
					$entry['fallback_model'] = sanitize_text_field( $model['fallback_model'] );
				}
				$models[] = $entry;
			}
		}
		
		return $models;
	}
}

// Localize models for Gutenberg editor
add_action( 'enqueue_block_editor_assets', function() {
	$models = saykoai_get_openai_models();
	
	// Add inline script that will be available to all blocks
	$script = "window.saykoaiOpenAIModels = " . wp_json_encode( array(
		'models' => $models,
		'rest_url' => rest_url( 'saykoai/v1/openai-models' ),
		'nonce' => wp_create_nonce( 'wp_rest' ),
	) ) . ";";
	
	wp_add_inline_script( 'wp-blocks', $script, 'before' );
	wp_add_inline_script( 'wp-editor', $script, 'before' );
	wp_add_inline_script( 'wp-element', $script, 'before' );
} );