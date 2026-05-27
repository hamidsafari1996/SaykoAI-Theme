<?php
/**
 * Responsive Control
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Responsive control wrapper that can store device-specific values
 */
class Saykoai_Responsive_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'saykoai-responsive';

	/**
	 * Child control type
	 *
	 * @var string
	 */
	public $child_type = '';

	/**
	 * Child control options
	 *
	 * @var array
	 */
	public $child_options = [];

	/**
	 * Default values
	 *
	 * @var array
	 */
	public $default = [
		'desktop' => null,
		'tablet' => null,
		'mobile' => null,
		'_is_responsive' => true,
	];

	/**
	 * Refresh the parameters passed to the JavaScript via JSON.
	 */
	public function to_json() {
		parent::to_json();
		$this->json['default'] = $this->default;
		$this->json['value'] = $this->value();
		$this->json['child_type'] = $this->child_type;
		$this->json['child_options'] = $this->child_options;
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
				if (is_array($parsed_values) && isset($parsed_values['_is_responsive'])) {
					$values = wp_parse_args($parsed_values, $this->default);
				} else if (is_array($parsed_values)) {
					// Convert non-responsive format to responsive
					$values['desktop'] = $parsed_values;
					$values['tablet'] = $parsed_values;
					$values['mobile'] = $parsed_values;
				}
			} elseif (is_array($current_value)) {
				if (isset($current_value['_is_responsive'])) {
					$values = wp_parse_args($current_value, $this->default);
				} else {
					// Convert non-responsive format to responsive
					$values['desktop'] = $current_value;
					$values['tablet'] = $current_value;
					$values['mobile'] = $current_value;
				}
			}
		}
		
		// Convert to JSON for the React component
		$values_json = wp_json_encode($values);
		?>
		<div class="saykoai-react-responsive-control"
			data-control-id="<?php echo esc_attr( $this->id ); ?>"
			data-value="<?php echo esc_attr( $values_json ); ?>"
			data-default="<?php echo esc_attr( wp_json_encode( $this->default ) ); ?>"
			data-label="<?php echo esc_attr( $this->label ); ?>"
			data-description="<?php echo esc_attr( $this->description ); ?>"
			data-child-type="<?php echo esc_attr( $this->child_type ); ?>"
			data-child-options="<?php echo esc_attr( wp_json_encode( $this->child_options ) ); ?>">
			
			<!-- React will render here -->
			<div class="saykoai-react-responsive-container"></div>
			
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
	 * Sanitize the responsive values.
	 *
	 * @param mixed $value The value to sanitize.
	 * @param WP_Customize_Setting $setting The setting object.
	 * @return string Sanitized value as JSON string
	 */
	public static function sanitize_responsive( $value, $setting ) {
		$control = $setting->manager->get_control( $setting->id );
		$default = [
			'desktop' => null,
			'tablet' => null,
			'mobile' => null,
			'_is_responsive' => true,
		];
	
		if ( ! $control || $control->type !== 'saykoai-responsive' ) {
			return json_encode($default);
		}
		
		// Get child control options for validation if available
		$child_options = isset($control->child_options) ? $control->child_options : [];
		$min = isset($child_options['min']) ? floatval($child_options['min']) : null;
		$max = isset($child_options['max']) ? floatval($child_options['max']) : null;
		$step = isset($child_options['step']) ? floatval($child_options['step']) : 1;
	
		// If the value is already a string, parse it to an array
		if ( is_string( $value ) ) {
			$parsed = json_decode( $value, true );
			if (is_array($parsed)) {
				$value = $parsed;
			} else {
				// If parsing failed, return the default
				return json_encode($default);
			}
		}
	
		// If the value is not an array, use default
		if ( ! is_array( $value ) ) {
			return json_encode($default);
		}
	
		$sanitized = [
			'desktop' => isset($value['desktop']) ? $value['desktop'] : null,
			'tablet' => isset($value['tablet']) ? $value['tablet'] : null,
			'mobile' => isset($value['mobile']) ? $value['mobile'] : null,
			'_is_responsive' => true,
		];
		
		// Apply min/max/step constraints if available
		if ($min !== null || $max !== null) {
			foreach (['desktop', 'tablet', 'mobile'] as $device) {
				if (is_numeric($sanitized[$device])) {
					$sanitized[$device] = floatval($sanitized[$device]);
					
					// Apply min constraint if set
					if ($min !== null && $sanitized[$device] < $min) {
						$sanitized[$device] = $min;
					}
					
					// Apply max constraint if set
					if ($max !== null && $sanitized[$device] > $max) {
						$sanitized[$device] = $max;
					}
					
					// Apply step if set
					if ($step > 0) {
						// Round to the nearest step
						$steps = round(($sanitized[$device] - $min) / $step);
						$sanitized[$device] = $min + ($steps * $step);
					}
				}
			}
		}
	
		// Compare with the previous value to avoid unnecessary changes
		$previous = $setting->value();
		if (is_string($previous)) {
			$previous = json_decode($previous, true);
		}
		
		if (is_array($previous) && 
			isset($previous['desktop']) && isset($previous['tablet']) && 
			isset($previous['mobile']) && isset($previous['_is_responsive'])) {
			
			// If the values are the same, return the previous format to avoid dirty state
			$is_same = true;
			
			// Compare each device value
			foreach (['desktop', 'tablet', 'mobile'] as $device) {
				// Handle numeric values with proper comparison
				if (is_numeric($previous[$device]) && is_numeric($sanitized[$device])) {
					// Convert to float for consistent comparison
					if (floatval($previous[$device]) !== floatval($sanitized[$device])) {
						$is_same = false;
						break;
					}
				} 
				// Handle non-numeric values
				else if ($previous[$device] !== $sanitized[$device]) {
					$is_same = false;
					break;
				}
			}
				
			if ($is_same) {
				// Return the original string format if it was a string
				$original_value = $setting->value();
				if (is_string($original_value)) {
					return $original_value;
				}
				return json_encode($previous);
			}
		}
	
		// Always return as a JSON string for consistency
		return json_encode($sanitized);
	}
} 