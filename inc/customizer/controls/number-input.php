<?php
/**
 * Number Input Control
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Custom number input control with increment/decrement buttons
 */
class Saykoai_Number_Input_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'saykoai-number-input';

	/**
	 * Default value (numeric)
	 *
	 * @var float|int
	 */
	public $default = 0;

	/**
	 * Additional metadata
	 */
	public $min = 0;
	public $max = 100;
	public $step = 1;
	public $unit = '';

	/**
	 * Enqueue control related scripts/styles.
	 */
	public function enqueue() {
		// Number-input change handler moved to inc/src/customizer/settings/settings.js
	}

	/**
	 * Refresh the parameters passed to the JavaScript via JSON.
	 */
	public function to_json() {
		parent::to_json();
		$this->json['min'] = (float) $this->min;
		$this->json['max'] = (float) $this->max;
		$this->json['step'] = (float) $this->step;
		$this->json['unit'] = $this->unit;
		$this->json['default'] = is_numeric( $this->default ) ? (float) $this->default : 0;

		// Current value stored in the setting (numeric expected)
		$value = $this->value();
		if ( is_numeric( $value ) ) {
			$this->json['value'] = (float) $value;
		} else {
			// Fallback to default
			$this->json['value'] = $this->json['default'];
		}

		$this->json['isRtl'] = is_rtl();
	}

	/**
	 * Render control content
	 */
	public function render_content() {
		$input_id = '_customize-input-' . $this->id;

		// Determine numeric value for attributes
		$value = $this->value();
		if ( ! is_numeric( $value ) ) {
			$value = $this->default;
		}
		$value = is_numeric( $value ) ? (float) $value : 0;

		$default_value = is_numeric( $this->default ) ? (float) $this->default : 0;
		?>
		<div class="saykoai-react-number-input-control"
			data-control-id="<?php echo esc_attr( $this->id ); ?>"
			data-value="<?php echo esc_attr( $value ); ?>"
			data-min="<?php echo esc_attr( $this->min ); ?>"
			data-max="<?php echo esc_attr( $this->max ); ?>"
			data-step="<?php echo esc_attr( $this->step ); ?>"
			data-unit="<?php echo esc_attr( $this->unit ); ?>"
			data-default="<?php echo esc_attr( $default_value ); ?>"
			data-label="<?php echo esc_attr( $this->label ); ?>"
			data-description="<?php echo esc_attr( $this->description ); ?>"
			data-is-rtl="<?php echo esc_attr( is_rtl() ? 'true' : 'false' ); ?>">

			<!-- React will render here -->
			<div class="saykoai-react-number-input-container"></div>

			<!-- Hidden input -->
			<input
				type="hidden"
				id="<?php echo esc_attr( $input_id ); ?>"
				name="<?php echo esc_attr( $this->id ); ?>"
				value="<?php echo esc_attr( $value ); ?>"
				<?php $this->link(); ?>
				data-customize-setting-link="<?php echo esc_attr( $this->id ); ?>"
			/>
		</div>
		<?php
	}

	/**
	 * Sanitize the input before save (numeric clamp to control bounds)
	 *
	 * @param mixed                 $value   Value attempting to save.
	 * @param WP_Customize_Setting $setting The setting instance.
	 * @return float Sanitized numeric value.
	 */
	public static function sanitize_number_input( $value, $setting ) {
		$control = $setting->manager->get_control( $setting->id );

		// Parse numeric value
		if ( is_array( $value ) ) {
			// In case something posts an array by mistake
			$value = reset( $value );
		}
		$value = is_scalar( $value ) ? floatval( $value ) : 0;

		// Bounds from control if available
		$min  = isset( $control->min ) ? floatval( $control->min ) : 0;
		$max  = isset( $control->max ) ? floatval( $control->max ) : 100;
		$step = isset( $control->step ) ? floatval( $control->step ) : 1;

		// Clamp to [min, max]
		$value = max( $min, min( $max, $value ) );

		// Normalize to step precision (decimal handling)
		$precision = 0;
		if ( is_numeric( $step ) ) {
			$step_str = (string) $step;
			$pos = strpos( $step_str, '.' );
			$precision = $pos !== false ? ( strlen( $step_str ) - $pos - 1 ) : 0;
		}
		if ( $precision > 0 ) {
			$value = floatval( number_format( $value, $precision, '.', '' ) );
		} else {
			$value = floatval( round( $value ) );
		}

		return $value;
	}
}
