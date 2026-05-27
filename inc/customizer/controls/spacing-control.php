<?php
/**
 * Spacing Control
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/** Option key prefixes (no leading underscore per ThemeForest reserved prefixes). */
define( 'SAYKOAI_SPACING_BACKUP_OPTION_PREFIX', 'saykoai_spacing_backup_' );
define( 'SAYKOAI_SPACING_OPTION_PREFIX', 'saykoai_spacing_' );
define( 'SAYKOAI_SPACING_DIRECT_OPTION_PREFIX', 'saykoai_spacing_direct_' );

/**
 * Validate and sanitize spacing value (supports simple and responsive structures).
 *
 * @param mixed $value Raw value (string or array).
 * @return string|false Sanitized JSON string or false on invalid input.
 */
function saykoai_validate_spacing_value( $value ) {
	$sides = array( 'top', 'right', 'bottom', 'left' );
	$units = array( 'px', '%', 'em', 'rem', 'pt' );

	$sanitize_single = function( $raw ) use ( $sides, $units ) {
		if ( is_string( $raw ) ) {
			$raw = json_decode( $raw, true );
		}
		if ( ! is_array( $raw ) ) {
			$raw = array();
		}
		$out = array();
		foreach ( $sides as $side ) {
			$out[ $side ] = isset( $raw[ $side ] ) && is_numeric( $raw[ $side ] ) ? max( 0, floatval( $raw[ $side ] ) ) : 0;
		}
		$out['linked'] = isset( $raw['linked'] ) ? wp_validate_boolean( $raw['linked'] ) : true;
		$out['unit']   = ( isset( $raw['unit'] ) && in_array( $raw['unit'], $units, true ) ) ? $raw['unit'] : 'px';
		return $out;
	};

	if ( is_string( $value ) ) {
		$value = json_decode( $value, true );
	}
	if ( ! is_array( $value ) ) {
		return false;
	}

	if ( ! empty( $value['_is_responsive'] ) ) {
		$out = array( '_is_responsive' => true );
		foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
			$out[ $device ] = $sanitize_single( isset( $value[ $device ] ) ? $value[ $device ] : array() );
		}
		return wp_json_encode( $out );
	}

	return wp_json_encode( $sanitize_single( $value ) );
}

/**
 * Get spacing option value, migrating from legacy _saykoai_ keys if present.
 *
 * @param string $option_suffix Suffix (e.g. control_id) to append to prefix.
 * @param string $prefix One of SAYKOAI_SPACING_BACKUP_OPTION_PREFIX, SAYKOAI_SPACING_OPTION_PREFIX, SAYKOAI_SPACING_DIRECT_OPTION_PREFIX.
 * @return mixed Option value or false.
 */
function saykoai_get_spacing_option( $option_suffix, $prefix ) {
	$new_key = $prefix . $option_suffix;
	$value   = get_option( $new_key, false );
	if ( false !== $value && '' !== $value ) {
		return $value;
	}
	if ( SAYKOAI_SPACING_BACKUP_OPTION_PREFIX === $prefix ) {
		$legacy_key = '_saykoai_spacing_backup_' . $option_suffix;
	} elseif ( SAYKOAI_SPACING_OPTION_PREFIX === $prefix ) {
		$legacy_key = '_saykoai_spacing_' . $option_suffix;
	} else {
		$legacy_key = '_saykoai_spacing_direct_' . $option_suffix;
	}
	$legacy_value = get_option( $legacy_key, false );
	if ( false !== $legacy_value && '' !== $legacy_value ) {
		update_option( $new_key, $legacy_value, false );
		delete_option( $legacy_key );
		return $legacy_value;
	}
	return false;
}

/**
 * Handle direct theme_mod updates via AJAX
 */
function saykoai_handle_theme_mod_update() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( 'Unauthorized' );
		exit;
	}

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'save-customize_' . get_stylesheet() ) ) {
		wp_send_json_error( 'Security check failed' );
		exit;
	}

	if ( ! wp_is_post_request() ) {
		wp_send_json_error( 'Invalid request method' );
		exit;
	}

	if ( ! isset( $_POST['mod_name'] ) || ! isset( $_POST['mod_value'] ) ) {
		wp_send_json_error( 'Missing required fields' );
		exit;
	}

	$mod_name  = sanitize_text_field( wp_unslash( $_POST['mod_name'] ) );
	$mod_value = isset( $_POST['mod_value'] ) ? wp_unslash( $_POST['mod_value'] ) : '';

	// Validate that mod_value is valid JSON for spacing controls and sanitize structure
	if ( strpos( $mod_name, 'spacing' ) !== false || strpos( $mod_name, 'padding' ) !== false || strpos( $mod_name, 'margin' ) !== false ) {
		$validated = saykoai_validate_spacing_value( $mod_value );
		if ( false === $validated ) {
			wp_send_json_error( 'Invalid JSON format for spacing value' );
			exit;
		}
		$mod_value = $validated;
	}

	// Update the theme mod
	set_theme_mod( $mod_name, $mod_value );
	
	// Also store in a separate option for backup
	update_option( SAYKOAI_SPACING_BACKUP_OPTION_PREFIX . $mod_name, $mod_value, false );

	// Return success
	wp_send_json_success( array(
		'mod_name' => $mod_name,
		'message' => 'Theme mod updated successfully'
	) );
	exit;
}
add_action( 'wp_ajax_saykoai_update_theme_mod', 'saykoai_handle_theme_mod_update' );

/**
 * Retrieve spacing values via AJAX
 */
function saykoai_get_spacing_value() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( 'Unauthorized' );
		exit;
	}

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'save-customize_' . get_stylesheet() ) ) {
		wp_send_json_error( 'Security check failed' );
		exit;
	}

	if ( ! wp_is_post_request() ) {
		wp_send_json_error( 'Invalid request method' );
		exit;
	}

	if ( ! isset( $_POST['control_id'] ) ) {
		wp_send_json_error( 'Missing control_id' );
		exit;
	}

	$control_id = sanitize_text_field( wp_unslash( $_POST['control_id'] ) );
	
	// First try to get from theme mod
	$value = get_theme_mod( $control_id );
	if ( empty( $value ) ) {
		$value = saykoai_get_spacing_option( $control_id, SAYKOAI_SPACING_BACKUP_OPTION_PREFIX );
	}
	if ( empty( $value ) ) {
		$value = saykoai_get_spacing_option( $control_id, SAYKOAI_SPACING_OPTION_PREFIX );
	}
	if ( empty( $value ) ) {
		$value = saykoai_get_spacing_option( $control_id, SAYKOAI_SPACING_DIRECT_OPTION_PREFIX );
	}
	if ( empty( $value ) ) {
		$value = json_encode( array(
			'top'    => 0,
			'right'  => 0,
			'bottom' => 0,
			'left'   => 0,
			'linked' => true,
			'unit'   => 'px',
		) );
	}

	wp_send_json_success( $value );
	exit;
}
add_action( 'wp_ajax_saykoai_get_spacing_value', 'saykoai_get_spacing_value' );

/**
 * Retrieve spacing values via AJAX (fallback when nonce may not be available on first load)
 */
function saykoai_get_spacing_value_no_nonce() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( 'Unauthorized' );
		exit;
	}

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'save-customize_' . get_stylesheet() ) ) {
		wp_send_json_error( 'Security check failed' );
		exit;
	}

	if ( ! isset( $_POST['control_id'] ) ) {
		wp_send_json_error( 'Missing control_id' );
		exit;
	}

	$control_id = sanitize_text_field( wp_unslash( $_POST['control_id'] ) );
	$value      = get_theme_mod( $control_id );
	if ( empty( $value ) ) {
		$value = saykoai_get_spacing_option( $control_id, SAYKOAI_SPACING_BACKUP_OPTION_PREFIX );
	}
	if ( empty( $value ) ) {
		$value = saykoai_get_spacing_option( $control_id, SAYKOAI_SPACING_OPTION_PREFIX );
	}
	if ( empty( $value ) ) {
		$value = saykoai_get_spacing_option( $control_id, SAYKOAI_SPACING_DIRECT_OPTION_PREFIX );
	}
	if ( empty( $value ) ) {
		$value = json_encode( array(
			'top'    => 0,
			'right'  => 0,
			'bottom' => 0,
			'left'   => 0,
			'linked' => true,
			'unit'   => 'px',
		) );
	}

	wp_send_json_success( $value );
	exit;
}
add_action( 'wp_ajax_saykoai_get_spacing_value_no_nonce', 'saykoai_get_spacing_value_no_nonce' );

/**
 * Update option via AJAX
 */
function saykoai_update_option() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( 'Unauthorized' );
		exit;
	}

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'save-customize_' . get_stylesheet() ) ) {
		wp_send_json_error( 'Security check failed' );
		exit;
	}

	if ( ! isset( $_POST['option_name'] ) || ! isset( $_POST['option_value'] ) ) {
		wp_send_json_error( 'Missing required fields' );
		exit;
	}

	$option_name  = sanitize_text_field( wp_unslash( $_POST['option_name'] ) );
	$option_value = isset( $_POST['option_value'] ) ? wp_unslash( $_POST['option_value'] ) : '';

	// Validate option_name: only allow saykoai-themed option keys
	if ( strpos( $option_name, 'saykoai_' ) !== 0 && strpos( $option_name, 'theme_mods_' ) !== 0 ) {
		wp_send_json_error( 'Invalid option name' );
		exit;
	}

	// Sanitize option_value if it's spacing JSON
	if ( strpos( $option_name, 'spacing' ) !== false ) {
		$validated = saykoai_validate_spacing_value( $option_value );
		if ( false !== $validated ) {
			$option_value = $validated;
		}
	}

	// Update the option
	update_option( $option_name, $option_value, false );
	


	// Return success
	wp_send_json_success( array(
		'option_name' => $option_name,
		'message' => 'Option updated successfully'
	) );
	exit;
}
add_action( 'wp_ajax_saykoai_update_option', 'saykoai_update_option' );

/**
 * Expose nonce to JavaScript
 */
function saykoai_expose_nonce() {
	wp_localize_script( 'customize-controls', 'saykoai_nonce', array(
		'nonce' => wp_create_nonce( 'save-customize_' . get_stylesheet() ),
	) );
}
add_action( 'customize_controls_enqueue_scripts', 'saykoai_expose_nonce' );

/**
 * Custom spacing control with four inputs for top, right, bottom, left
 */
class Saykoai_Spacing_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'saykoai-spacing';

	/**
	 * Default values
	 *
	 * @var array
	 */
	public $default = [
		'top'    => 0,
		'right'  => 0,
		'bottom' => 0,
		'left'   => 0,
		'linked' => true,
		'unit'   => 'px',
	];	

	/**
	 * Available units
	 *
	 * @var array
	 */
	public $units = ['px', '%', 'em', 'rem', 'pt'];

	/**
	 * Refresh the parameters passed to the JavaScript via JSON.
	 */
	public function to_json() {
		parent::to_json();
		$this->json['default'] = $this->default;
		$this->json['units'] = $this->units;
		$this->json['value'] = $this->value();
	}

	/**
	 * Render control content
	 */
	public function render_content() {
		$input_id = '_customize-input-' . $this->id;
		$current_value = $this->value();
		

		
		// Parse the saved value or use defaults
		$values = $this->default;
		if (!empty($current_value)) {
			if (is_string($current_value)) {
				$parsed_values = json_decode($current_value, true);
				if (is_array($parsed_values)) {
					$values = wp_parse_args($parsed_values, $this->default);
				}
			} elseif (is_array($current_value)) {
				$values = wp_parse_args($current_value, $this->default);
			}
		}

		// Ensure all sides are numeric and non-negative
		foreach (['top', 'right', 'bottom', 'left'] as $side) {
			// Convert to float to preserve decimal values
			$values[$side] = isset($values[$side]) ? floatval($values[$side]) : 0;
			if ($values[$side] < 0) {
				$values[$side] = 0;
			}
		}

		// Ensure linked is boolean
		$values['linked'] = isset($values['linked']) ? (bool) $values['linked'] : true;

		// Ensure unit is valid
		$values['unit'] = isset($values['unit']) && in_array($values['unit'], $this->units) ? $values['unit'] : 'px';


		
		// Convert to JSON for the React component
		$values_json = wp_json_encode($values);
		?>
		<div class="saykoai-react-spacing-control"
			data-control-id="<?php echo esc_attr( $this->id ); ?>"
			data-value="<?php echo esc_attr( $values_json ); ?>"
			data-default="<?php echo esc_attr( wp_json_encode( $this->default ) ); ?>"
			data-label="<?php echo esc_attr( $this->label ); ?>"
			data-description="<?php echo esc_attr( $this->description ); ?>"
			data-units="<?php echo esc_attr( wp_json_encode( $this->units ) ); ?>">
			
			<!-- React will render here -->
			<div class="saykoai-react-spacing-container"></div>
			
			<!-- Hidden input for WordPress -->
			<input
				type="hidden"
				id="<?php echo esc_attr( $input_id ); ?>"
				name="<?php echo esc_attr( $this->id ); ?>"
				value="<?php echo esc_attr( $values_json ); ?>"
				<?php $this->link(); ?>
				data-customize-setting-link="<?php echo esc_attr( $this->id ); ?>"
			/>
		</div>
		<?php
	}

	/**
	 * Sanitize the spacing values.
	 *
	 * @param mixed $value The value to sanitize.
	 * @param WP_Customize_Setting $setting The setting object.
	 * @return string|array Sanitized value as JSON string or array
	 */
	public static function sanitize_spacing( $value, $setting ) {
		$control = $setting->manager->get_control( $setting->id );
		$default = [
			'top'    => 0,
			'right'  => 0,
			'bottom' => 0,
			'left'   => 0,
			'linked' => true,
			'unit'   => 'px',
		];

        // Helper callback to sanitize a single spacing array.
        $sanitize_single = function( $raw_value ) use ( $default, $control ) {
            // If string decode.
            if ( is_string( $raw_value ) ) {
                $maybe_decoded = json_decode( $raw_value, true );
                if ( is_array( $maybe_decoded ) ) {
                    $raw_value = $maybe_decoded;
                } else {
                    $raw_value = [];
                }
            }

            if ( ! is_array( $raw_value ) ) {
                $raw_value = [];
            }

            $sanitized_single = [];

            // Ensure consistent numeric values for spacing
            foreach ( [ 'top', 'right', 'bottom', 'left' ] as $side ) {
                $sanitized_single[ $side ] = isset( $raw_value[ $side ] ) && is_numeric( $raw_value[ $side ] ) ? max( 0, floatval( $raw_value[ $side ] ) ) : 0;
            }

            // Ensure boolean for linked
            $sanitized_single['linked'] = isset( $raw_value['linked'] ) ? (bool) $raw_value['linked'] : true;

            // Ensure valid unit
            $valid_units = $control && $control->units ? $control->units : [ 'px', '%', 'em', 'rem', 'pt' ];
            $sanitized_single['unit']   = ( isset( $raw_value['unit'] ) && in_array( $raw_value['unit'], $valid_units, true ) ) ? $raw_value['unit'] : 'px';

            return wp_parse_args( $sanitized_single, $default );
        };

        // Attempt to decode incoming JSON string early so we can reliably inspect structure
        if ( is_string( $value ) ) {
            $decoded = json_decode( $value, true );
            if ( is_array( $decoded ) ) {
                $value = $decoded;
            }
        }

        // Handle responsive structure
        if ( is_array( $value ) && isset( $value['_is_responsive'] ) && $value['_is_responsive'] ) {
            $devices = [ 'desktop', 'tablet', 'mobile' ];
            $sanitized_responsive = [ '_is_responsive' => true ];

            foreach ( $devices as $device ) {
                $device_value = isset( $value[ $device ] ) ? $value[ $device ] : $default;
                $sanitized_responsive[ $device ] = $sanitize_single( $device_value );
            }

                         // Encode and persist
             $json_value = json_encode( $sanitized_responsive );
             update_option( SAYKOAI_SPACING_OPTION_PREFIX . $setting->id, $json_value );

            return $json_value;
        }

        // Fallback: treat as single spacing object (existing behaviour)
        // First parse if JSON string (already done above), now sanitize
        $value_to_sanitize = $value;

                 $sanitized = $sanitize_single( $value_to_sanitize );

         // Store the sanitized value in the database directly
         $json_value = json_encode( $sanitized );
         update_option( SAYKOAI_SPACING_OPTION_PREFIX . $setting->id, $json_value );

        // Always return as a JSON string for consistency
        return $json_value;
    }		
} 