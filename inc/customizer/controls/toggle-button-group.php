<?php
/**
 * Toggle Button Group Control
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Custom toggle button group control with React
 */
class Saykoai_Toggle_Button_Group_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'saykoai-toggle-button-group';

	/**
	 * Whether the control is responsive
	 *
	 * @var bool
	 */
	public $is_responsive = false;

	/**
	 * Whether to show device selector
	 *
	 * @var bool
	 */
	public $show_device_selector = true;

	/**
	 * Custom options for the toggle buttons
	 *
	 * @var array
	 */
	public $options = array();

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
			$this->options = array(
				array(
					'value' => 'visible',
					'label' => __( 'Visible', 'saykoai' ),
					'icon'  => 'eye'
				),
				array(
					'value' => 'hidden',
					'label' => __( 'Hidden', 'saykoai' ),
					'icon'  => 'eye-off'
				)
			);
		}
	}

	/**
	 * Render control content
	 */
	public function render_content() {
		$input_id = '_customize-input-' . $this->id;
		$current_value = $this->value();
		
		// Handle responsive values
		if ( $this->is_responsive ) {
			if ( ! is_array( $current_value ) ) {
				$current_value = array(
					'desktop' => $current_value ?: 'visible',
					'tablet'  => $current_value ?: 'visible',
					'mobile'  => $current_value ?: 'visible',
					'_is_responsive' => true
				);
			}
		} else {
			// For non-responsive, ensure we have a string value
			if ( is_array( $current_value ) ) {
				$current_value = isset( $current_value['desktop'] ) ? $current_value['desktop'] : 'visible';
			}
			$current_value = $current_value ?: 'visible';
		}
		
		?>
		<div class="saykoai-toggle-button-group-control"
			data-control-id="<?php echo esc_attr( $this->id ); ?>"
			data-value="<?php echo esc_attr( is_array( $current_value ) ? wp_json_encode( $current_value ) : $current_value ); ?>"
			data-label="<?php echo esc_attr( $this->label ); ?>"
			data-description="<?php echo esc_attr( $this->description ); ?>"
			data-is-responsive="<?php echo esc_attr( $this->is_responsive ? 'true' : 'false' ); ?>"
			data-show-device-selector="<?php echo esc_attr( $this->show_device_selector ? 'true' : 'false' ); ?>"
			data-options="<?php echo esc_attr( wp_json_encode( $this->options ) ); ?>">
			
			<!-- React will render here -->
			<div class="saykoai-toggle-button-group-container"></div>
			
			<!-- Hidden input for WordPress -->
			<input
				type="hidden"
				id="<?php echo esc_attr( $input_id ); ?>"
				name="<?php echo esc_attr( $this->id ); ?>"
				value="<?php echo esc_attr( is_array( $current_value ) ? wp_json_encode( $current_value ) : $current_value ); ?>"
				<?php $this->link(); ?>
				data-customize-setting-link="<?php echo esc_attr( $this->id ); ?>"
			/>
		</div>
		<?php
	}

	/**
	 * Sanitize the toggle button group value.
	 *
	 * @param mixed $value The value to sanitize.
	 * @return mixed
	 */
	public static function sanitize_toggle_button_group( $value ) {
		// If it's a JSON string, decode it
		if ( is_string( $value ) && ( $value[0] === '{' || $value[0] === '[' ) ) {
			$decoded = json_decode( $value, true );
			if ( json_last_error() === JSON_ERROR_NONE ) {
				$value = $decoded;
			}
		}

		// If it's an array (responsive), sanitize each device value
		if ( is_array( $value ) && isset( $value['_is_responsive'] ) ) {
			$allowed_values = array( 'visible', 'hidden' );
			
			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				if ( isset( $value[ $device ] ) ) {
					$value[ $device ] = in_array( $value[ $device ], $allowed_values ) ? $value[ $device ] : 'visible';
				} else {
					$value[ $device ] = 'visible';
				}
			}
			
			$value['_is_responsive'] = true;
			return $value;
		}

		// If it's a single value, sanitize it
		$allowed_values = array( 'visible', 'hidden' );
		return in_array( $value, $allowed_values ) ? $value : 'visible';
	}
} 