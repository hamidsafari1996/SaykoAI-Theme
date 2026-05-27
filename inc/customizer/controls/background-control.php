<?php
/**
 * SaykoAI Background Control (Color | Gradient | Image)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'WP_Customize_Control' ) ) {
    return;
}

class SaykoAI_Background_Control extends WP_Customize_Control {
    /** @var string */
    public $type = 'saykoai-background-control';

    /** @var string */
    public $color_setting = '';
    /** @var string */
    public $gradient_setting = '';
    /** @var string */
    public $image_setting = '';
    /** @var string */
    public $mode_setting = '';

    /**
     * Render control content
     */
    public function render_content() {
        $color_id    = isset( $this->settings['color'] ) ? $this->settings['color']->id : $this->color_setting;
        $gradient_id = isset( $this->settings['gradient'] ) ? $this->settings['gradient']->id : $this->gradient_setting;
        $image_id    = isset( $this->settings['image'] ) ? $this->settings['image']->id : $this->image_setting;
        $mode_id     = isset( $this->settings['mode'] ) ? $this->settings['mode']->id : $this->mode_setting;

        $color_val    = $color_id ? $this->manager->get_setting( $color_id )->value() : '';
        $gradient_val = $gradient_id ? $this->manager->get_setting( $gradient_id )->value() : '';
        $image_val    = $image_id ? $this->manager->get_setting( $image_id )->value() : '';
        $mode_val     = $mode_id ? $this->manager->get_setting( $mode_id )->value() : 'color';
        ?>
        <div class="saykoai-background-control"
             data-label="<?php echo esc_attr( $this->label ); ?>"
             data-description="<?php echo esc_attr( $this->description ); ?>"
             data-color-id="<?php echo esc_attr( $color_id ); ?>"
             data-gradient-id="<?php echo esc_attr( $gradient_id ); ?>"
             data-image-id="<?php echo esc_attr( $image_id ); ?>"
             data-mode-id="<?php echo esc_attr( $mode_id ); ?>"
             data-value-color="<?php echo esc_attr( $color_val ); ?>"
             data-value-gradient="<?php echo esc_attr( $gradient_val ); ?>"
             data-value-image="<?php echo esc_attr( $image_val ); ?>"
             data-value-mode="<?php echo esc_attr( $mode_val ); ?>">

            <div class="saykoai-background-container"><!-- React mounts here --></div>

            <?php if ( $color_id ): ?>
            <input id="<?php echo esc_attr( '_customize-input-' . $color_id ); ?>" type="hidden" <?php $this->link( 'color' ); ?> value="<?php echo esc_attr( $color_val ); ?>" />
            <?php endif; ?>
            <?php if ( $gradient_id ): ?>
            <input id="<?php echo esc_attr( '_customize-input-' . $gradient_id ); ?>" type="hidden" <?php $this->link( 'gradient' ); ?> value="<?php echo esc_attr( $gradient_val ); ?>" />
            <?php endif; ?>
            <?php if ( $image_id ): ?>
            <input id="<?php echo esc_attr( '_customize-input-' . $image_id ); ?>" type="hidden" <?php $this->link( 'image' ); ?> value="<?php echo esc_attr( $image_val ); ?>" />
            <?php endif; ?>
            <?php if ( $mode_id ): ?>
            <input id="<?php echo esc_attr( '_customize-input-' . $mode_id ); ?>" type="hidden" <?php $this->link( 'mode' ); ?> value="<?php echo esc_attr( $mode_val ); ?>" />
            <?php endif; ?>
        </div>
        <?php
    }

    public function enqueue() {
        wp_enqueue_script( 'saykoai-customizer-controls' );
        wp_enqueue_style( 'saykoai-customizer-styles' );
    }
}


