<?php
/**
 * Customizer Pro purchase button section.
 *
 * @package SaykoAI
 */

/**
 * Non-expandable customizer section that renders a Pro purchase button.
 */
class SaykoAI_Pro_Button extends WP_Customize_Section {
	/**
	 * Section type.
	 *
	 * @var string
	 */
	public $type = 'saykoai-pro-button';

	/**
	 * Destination URL for the purchase button.
	 *
	 * @var string
	 */
	public $button_url = 'https://saykoai.site/#Pricing';

	/**
	 * Button label.
	 *
	 * @var string
	 */
	public $button_text = '';

	/**
	 * Render the section markup.
	 */
	public function render() {
		$button_text = $this->button_text
			? $this->button_text
			: __( 'Get SaykoAI Pro', 'saykoai' );
		$button_url  = $this->button_url
			? $this->button_url
			: 'https://saykoai.site/#Pricing';
		?>
		<li
			id="accordion-section-<?php echo esc_attr( $this->id ); ?>"
			class="accordion-section control-section control-section-<?php echo esc_attr( $this->type ); ?> saykoai-pro-button cannot-expand px-3 pt-4 pb-2"
		>
			<a
				href="<?php echo esc_url( $button_url ); ?>"
				class="saykoai-pro-button__link"
				target="_blank"
				rel="noopener noreferrer"
			>
				<?php echo esc_html( $button_text ); ?>
			</a>
		</li>
		<?php
	}
}
