<?php
/**
 * SaykoAI Color Button Pair Control
 *
 * Renders two color buttons side-by-side under a single label.
 * Uses the existing React ColorButtonControl initializer by outputting
 * two standard color-button mount points and two linked hidden inputs.
 *
 * @package SaykoAI
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Make sure WordPress customizer classes are loaded
if ( ! class_exists( 'WP_Customize_Control' ) ) {
    return;
}

class SaykoAI_Color_Button_Pair_Control extends WP_Customize_Control {
    /** @var string */
    public $type = 'saykoai-color-button-pair';

    /** @var int */
    public $size = 26; // Smaller by default for pair layout

    /** @var bool */
    public $show_description = false;

    /** @var string */
    public $first_label = '';

    /** @var string */
    public $second_label = '';

    /** @var array */
    public $default_colors = [
        '#3B82F6', '#1E40AF', '#374151', '#1F2937',
        '#9CA3AF', '#D1D5DB', '#FFFFFF', '#F9FAFB'
    ];

    /** @var array */
    public $default_gradients = [
        'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
        'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
        'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
        'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
        'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
        'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)',
        'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)',
        'linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%)',
        'linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%)',
        'linear-gradient(135deg, #fad0c4 0%, #ffd1ff 100%)',
        'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)'
    ];

    /**
     * Render the control's content.
     *
     * Expects $this->settings to be an array with keys 'first' and 'second'.
     */
    public function render_content() {
        // Resolve settings
        $first_setting  = isset( $this->settings['first'] ) ? $this->settings['first'] : null;
        $second_setting = isset( $this->settings['second'] ) ? $this->settings['second'] : null;
        if ( ! $first_setting || ! $second_setting ) {
            return;
        }

        $first_id  = $first_setting->id;
        $second_id = $second_setting->id;

        $first_val  = is_object( $first_setting ) ? $first_setting->value() : '';
        $second_val = is_object( $second_setting ) ? $second_setting->value() : '';

        $size = isset( $this->size ) ? (int) $this->size : 26;
        $first_label  = isset( $this->first_label ) ? $this->first_label : '';
        $second_label = isset( $this->second_label ) ? $this->second_label : '';
        $default_colors    = isset( $this->default_colors ) ? $this->default_colors : [];
        $default_gradients = isset( $this->default_gradients ) ? $this->default_gradients : [];

        ?>
        <div class="saykoai-color-button-pair saykoai-option-row flex justify-between items-center">
            <div class="saykoai-color-button-pair__label">
                <?php if ( ! empty( $this->label ) ) : ?>
                    <span class="customize-control-title text-sm font-semibold text-gray-900 mb-1 dark:text-gray-300"><?php echo esc_html( $this->label ); ?></span>
                <?php endif; ?>
            </div>
            <div class="saykoai-color-button-pair__buttons flex gap-2 items-center flex-0-0-auto">
                <div class="saykoai-react-color-button-control"
                     data-control-id="<?php echo esc_attr( $first_id ); ?>"
                     data-value="<?php echo esc_attr( $first_val ); ?>"
                     data-label="<?php echo esc_attr( $first_label ); ?>"
                     data-description=""
                     data-size="<?php echo esc_attr( $size ); ?>"
                     data-show-label="false"
                     data-show-description="false"
                     data-default-colors="<?php echo esc_attr( wp_json_encode( $default_colors ) ); ?>"
                     data-default-gradients="<?php echo esc_attr( wp_json_encode( $default_gradients ) ); ?>"
                     data-show-opacity="true"
                     data-show-color-code="true"
                     data-show-swatches="true"
                     data-show-gradients="false">
                    <div class="saykoai-react-color-button-container"></div>
                    <input
                        id="<?php echo esc_attr( '_customize-input-' . $first_id ); ?>"
                        class="saykoai-color-button-input"
                        type="hidden"
                        value="<?php echo esc_attr( $first_val ); ?>"
                        <?php $this->link( 'first' ); ?>
                    />
                </div>

                <div class="saykoai-react-color-button-control"
                     data-control-id="<?php echo esc_attr( $second_id ); ?>"
                     data-value="<?php echo esc_attr( $second_val ); ?>"
                     data-label="<?php echo esc_attr( $second_label ); ?>"
                     data-description=""
                     data-size="<?php echo esc_attr( $size ); ?>"
                     data-show-label="false"
                     data-show-description="false"
                     data-default-colors="<?php echo esc_attr( wp_json_encode( $default_colors ) ); ?>"
                     data-default-gradients="<?php echo esc_attr( wp_json_encode( $default_gradients ) ); ?>"
                     data-show-opacity="true"
                     data-show-color-code="true"
                     data-show-swatches="true"
                     data-show-gradients="false">
                    <div class="saykoai-react-color-button-container"></div>
                    <input
                        id="<?php echo esc_attr( '_customize-input-' . $second_id ); ?>"
                        class="saykoai-color-button-input"
                        type="hidden"
                        value="<?php echo esc_attr( $second_val ); ?>"
                        <?php $this->link( 'second' ); ?>
                    />
                </div>
            </div>
        </div>
        <?php
    }

    public function enqueue() {
        wp_enqueue_script( 'saykoai-customizer-controls' );
        wp_enqueue_style( 'saykoai-customizer-styles' );
        wp_add_inline_style(
            'saykoai-customizer-styles',
            '.saykoai-color-button-pair.saykoai-option-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }'
            . ' .saykoai-color-button-pair__label { flex: 1 1 auto; }'
            . ' .saykoai-color-button-pair__buttons { display: flex; gap: 12px; align-items: center; flex: 0 0 auto; }'
        );
    }
}


