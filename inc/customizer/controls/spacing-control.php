<?php
/**
 * Spacing Control
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	require_once ABSPATH . WPINC . '/class-wp-customize-control.php';
}

/**
 * Custom spacing control with four inputs for top, right, bottom, left.
 * Live preview uses the Customizer API (setting.set / postMessage). Values are
 * persisted by WordPress through the control's sanitize_spacing callback.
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

            return wp_json_encode( $sanitized_responsive );
        }

        // Fallback: treat as single spacing object (existing behaviour)
        // First parse if JSON string (already done above), now sanitize
        $value_to_sanitize = $value;

        $sanitized = $sanitize_single( $value_to_sanitize );

        return wp_json_encode( $sanitized );
    }		
} 