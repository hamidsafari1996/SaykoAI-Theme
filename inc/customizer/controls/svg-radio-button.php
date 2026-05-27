<?php
/**
 * SVG Radio Button Control
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Custom SVG radio button control with React
 */
class Saykoai_Svg_Radio_Button_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'saykoai-svg-radio-button';

	/**
	 * Default values
	 *
	 * @var array
	 */
	public $default = [
		'selected' => '',
	];

	/**
	 * Available options
	 *
	 * @var array
	 */
	public $options = [];

	/**
	 * Number of columns for the grid layout
	 *
	 * @var int
	 */
	public $columns = 3;

	/**
	 * Constructor
	 *
	 * @param WP_Customize_Manager $manager Customizer manager.
	 * @param string               $id      Control ID.
	 * @param array                $args    Control arguments.
	 */
	public function __construct( $manager, $id, $args = array() ) {
		parent::__construct( $manager, $id, $args );

		// Set default options if not provided
		if ( empty( $this->options ) ) {
			$this->options = [
				[
					'value' => 'option1',
					'label' => 'Option 1',
					'svg' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>'
				],
				[
					'value' => 'option2',
					'label' => 'Option 2',
					'svg' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>'
				]
			];
		}
	}

	/**
	 * Enqueue control related scripts/styles.
	 */
	public function enqueue() {
		// Scripts are handled by the main customizer controls bundle
		// No need to enqueue individual component scripts
	}

	/**
	 * Refresh the parameters passed to the JavaScript via JSON.
	 */
	public function to_json() {
		parent::to_json();

		// Ensure value is always in correct JSON format
		$raw_value = $this->value();
		$value = $this->normalize_value( $raw_value );

		$this->json['controlId'] = $this->id;
		$this->json['default'] = $this->default;
		$this->json['options'] = $this->options;
		$this->json['label'] = $this->label;
		$this->json['description'] = $this->description;
		$this->json['columns'] = $this->columns;
		$this->json['value'] = $value;
	}

	/**
	 * Normalize value to ensure it's always in JSON format.
	 *
	 * @param mixed $raw_value The raw value from the database.
	 * @return string JSON encoded value.
	 */
	private function normalize_value( $raw_value ) {
		if ( empty( $raw_value ) ) {
			return json_encode( $this->default );
		}

		// If it's already a string, try to decode it
		if ( is_string( $raw_value ) ) {
			$decoded = json_decode( $raw_value, true );
			// Check if JSON decode was successful and result is an array
			if ( json_last_error() === JSON_ERROR_NONE && is_array( $decoded ) ) {
				// Valid JSON array, return as-is
				return $raw_value;
			} else {
				// Plain string (old format), convert to new format
				return json_encode( array( 'selected' => sanitize_text_field( $raw_value ) ) );
			}
		}

		// If it's already an array, encode it
		if ( is_array( $raw_value ) ) {
			return json_encode( $raw_value );
		}

		// Fallback to default
		return json_encode( $this->default );
	}

	/**
	 * Render the control's content.
	 */
	public function render_content() {
		// Ensure value is always in correct JSON format
		$raw_value = $this->value();
		$value = $this->normalize_value( $raw_value );
		?>
		<div class="saykoai-svg-radio-button-control" 
			 data-control-id="<?php echo esc_attr( $this->id ); ?>"
			 data-value="<?php echo esc_attr( $value ); ?>"
			 data-default="<?php echo esc_attr( json_encode( $this->default ) ); ?>"
			 data-options="<?php echo esc_attr( json_encode( $this->options ) ); ?>"
			 data-label="<?php echo esc_attr( $this->label ); ?>"
			 data-description="<?php echo esc_attr( $this->description ); ?>"
			 data-columns="<?php echo esc_attr( $this->columns ); ?>">
			<input type="hidden" 
				   id="_customize-input-<?php echo esc_attr( $this->id ); ?>" 
				   data-customize-setting-link="<?php echo esc_attr( $this->id ); ?>"
				   value="<?php echo esc_attr( $value ); ?>" />
		</div>
		<?php
	}

	/**
	 * Sanitize the control's value.
	 *
	 * @param mixed $value The value to sanitize.
	 * @param WP_Customize_Setting $setting The setting object.
	 * @return string Sanitized value as JSON string
	 */
	public static function sanitize_svg_radio_button( $value, $setting ) {
		$control = $setting->manager->get_control( $setting->id );
		$default = [
			'selected' => '',
		];

		if ( ! $control || $control->type !== 'saykoai-svg-radio-button' ) {
			return json_encode($default);
		}
		
		// If the value is already a string, try to parse it to an array
		if ( is_string( $value ) ) {
			$parsed = json_decode( $value, true );
			// If it's valid JSON and an array, use it
			if ( json_last_error() === JSON_ERROR_NONE && is_array( $parsed ) ) {
				$value = $parsed;
			} else {
				// If it's a plain string (old format), convert it to the new format
				$value = array( 'selected' => sanitize_text_field( $value ) );
			}
		}

		// If the value is not an array, use default
		if ( ! is_array( $value ) ) {
			return json_encode($default);
		}

		$sanitized = wp_parse_args($value, $default);
		
		// Sanitize selected value
		if (isset($sanitized['selected'])) {
			$sanitized['selected'] = sanitize_text_field($sanitized['selected']);
		}

		// Always return as a JSON string for consistency
		return json_encode($sanitized);
	}
} 