<?php
/**
 * Slider Control
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Custom slider control with Material UI and React
 */
class Saykoai_Slider_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'saykoai-slider';

	/**
	 * Default value
	 *
	 * @var int|float
	 */
	public $default = 0;

	/**
	 * Minimum value
	 *
	 * @var int|float
	 */
	public $min = 0;

	/**
	 * Maximum value
	 *
	 * @var int|float
	 */
	public $max = 100;

	/**
	 * Step size
	 *
	 * @var int|float
	 */
	public $step = 1;

	/**
	 * Unit (px, em, %, etc.)
	 *
	 * @var string
	 */
	public $unit = '';


	/**
	 * Refresh the parameters passed to the JavaScript via JSON.
	 */
	public function to_json() {
		parent::to_json();
		$this->json['min'] = $this->min;
		$this->json['max'] = $this->max;
		$this->json['step'] = $this->step;
		$this->json['unit'] = $this->unit;
		$this->json['default'] = $this->default;
	}

	/**
	 * Render control content
	 */
	public function render_content() {
		$input_id = '_customize-input-' . $this->id;
		$current_value = $this->value();
		
		// If no value is set, use the default
		if ( empty( $current_value ) && $current_value !== 0 ) {
			$current_value = $this->default;
		}
		?>
		<div class="saykoai-react-slider-control"
			data-control-id="<?php echo esc_attr( $this->id ); ?>"
			data-value="<?php echo esc_attr( $current_value ); ?>"
			data-min="<?php echo esc_attr( $this->min ); ?>"
			data-max="<?php echo esc_attr( $this->max ); ?>"
			data-step="<?php echo esc_attr( $this->step ); ?>"
			data-unit="<?php echo esc_attr( $this->unit ); ?>"
			data-label="<?php echo esc_attr( $this->label ); ?>"
			data-description="<?php echo esc_attr( $this->description ); ?>">
			
			<!-- React will render here -->
			<div class="saykoai-react-slider-container"></div>
			
			<!-- Hidden input for WordPress -->
			<input
				type="hidden"
				id="<?php echo esc_attr( $input_id ); ?>"
				name="<?php echo esc_attr( $this->id ); ?>"
				value="<?php echo esc_attr( $current_value ); ?>"
				<?php $this->link(); ?>
				data-customize-setting-link="<?php echo esc_attr( $this->id ); ?>"
			/>
		</div>
		<?php
	}
}
