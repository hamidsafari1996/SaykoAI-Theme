<?php
/**
 * Switch Button Control
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Custom switch button control with Material UI and React
 */
class Saykoai_Switch_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'saykoai-switch';


	/**
	 * Render control content
	 */
	public function render_content() {
		$input_id = '_customize-input-' . $this->id;
		$current_value = $this->value();
		
		// Convert value to boolean-like string for the React component
		$current_value = $current_value ? '1' : '0';
		?>
		<div class="saykoai-react-switch-control"
			data-control-id="<?php echo esc_attr( $this->id ); ?>"
			data-value="<?php echo esc_attr( $current_value ); ?>"
			data-label="<?php echo esc_attr( $this->label ); ?>"
			data-description="<?php echo esc_attr( $this->description ); ?>">
			
			<!-- React will render here -->
			<div class="saykoai-react-switch-container"></div>
			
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

	/**
	 * Sanitize the switch value.
	 *
	 * @param mixed $value The value to sanitize.
	 * @return bool
	 */
	public static function sanitize_switch( $value ) {
		return (bool) $value;
	}
}
