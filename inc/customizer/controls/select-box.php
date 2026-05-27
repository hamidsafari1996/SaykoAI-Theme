<?php
/**
 * Select Box Control
 *
 * @package SaykoAI
 */

// Ensure WP_Customize_Control is available
if (!class_exists('WP_Customize_Control')) {
	return;
}

/**
 * Custom Select Box Control
 */
class Saykoai_Select_Box_Control extends WP_Customize_Control {
    /**
     * Control type
     *
     * @var string
     */
    public $type = 'saykoai-select-box';

    /**
     * Choices for the select box
     *
     * @var array
     */
    public $choices = array();

    /**
     * Whether to show description
     *
     * @var bool
     */
    public $show_description = true;

    /**
     * Enqueue control related scripts/styles
     * Note: JavaScript is handled in customizer-controls.js
     */
    public function enqueue() {
        // JavaScript is handled in customizer-controls.js
    }

    /**
     * Refresh the parameters passed to the JavaScript via JSON.
     */
    public function to_json() {
        parent::to_json();
        $this->json['controlId'] = $this->id;
        $this->json['value'] = $this->value();
        $this->json['choices'] = $this->choices;
        $this->json['label'] = $this->label;
        $this->json['description'] = $this->description;
        $this->json['isRtl'] = is_rtl();
    }

    /**
     * Render the control's content
     */
    protected function render_content() {
        $choices = $this->choices;
        if (empty($choices)) {
            $choices = array(
                '' => __('— Select an option —', 'saykoai')
            );
        }

        // Convert choices to the format expected by React component
        $reactChoices = array();
        foreach ($choices as $value => $label) {
            $reactChoices[] = array(
                'value' => $value,
                'label' => $label
            );
        }

        $controlId = $this->id;
        $value = $this->value();
        $label = $this->label;
        $description = $this->description;
        $isRtl = is_rtl();
        


        ?>
        <div class="saykoai-react-select-box-control"
             data-control-id="<?php echo esc_attr($controlId); ?>"
             data-value="<?php echo esc_attr($value); ?>"
             data-choices="<?php echo esc_attr(wp_json_encode($reactChoices)); ?>"
             data-label="<?php echo esc_attr($label); ?>"
             data-description="<?php echo esc_attr($description); ?>"
             data-is-rtl="<?php echo esc_attr($isRtl ? 'true' : 'false'); ?>">
        </div>
        <?php
    }

    /**
     * Sanitize the select box value
     *
     * @param mixed $value The value to sanitize
     * @return string The sanitized value
     */
    public static function sanitize_select_box($value) {
        if (is_scalar($value)) {
            return sanitize_text_field((string) $value);
        }
        return '';
    }
    
}
