<?php
/**
 * Section Separator Control
 *
 * @package Sayko AI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

/**
 * Custom section separator control for visual separation
 */
class Saykoai_Section_Separator_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'saykoai-section-separator';

	/**
	 * Render control content
	 */
	public function render_content() {
		$has_border = isset( $this->input_attrs['border_top'] ) && $this->input_attrs['border_top'];
		$border_class = $has_border ? 'saykoai-section-separator-with-border' : '';
		?>
		<div class="saykoai-section-separator <?php echo esc_attr( $border_class ); ?>">
			<?php if ( ! empty( $this->label ) ) : ?>
				<h4 class="saykoai-section-title text-sm font-bold text-gray-700 dark:text-gray-300"><?php echo esc_html( $this->label ); ?></h4>
			<?php endif; ?>

			<?php if ( ! empty( $this->description ) ) : ?>
				<span class="description customize-control-description text-sm text-gray-500 dark:!text-gray-400"><?php echo wp_kses_post( $this->description ); ?></span>
			<?php endif; ?>
		</div>
		<?php
	}
} 