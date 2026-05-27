<?php
/**
 * SaykoAI Color Button Control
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

/**
 * Color Button Control
 */
class SaykoAI_Color_Button_Control extends WP_Customize_Control {
    /**
     * Control type
     *
     * @var string
     */
    public $type = 'saykoai-color-button';

    /**
     * Button size in pixels
     *
     * @var int
     */
    public $size = 40;

    /**
     * Show label
     *
     * @var bool
     */
    public $show_label = true;

    /**
     * Show description
     *
     * @var bool
     */
    public $show_description = true;

    /**
     * Default colors for swatches
     *
     * @var array
     */
    public $default_colors = [
        '#3B82F6', // Blue
        '#1E40AF', // Dark Blue
        '#374151', // Charcoal Grey
        '#1F2937', // Dark Blue-Grey
        '#9CA3AF', // Light Grey
        '#D1D5DB', // Lighter Grey
        '#FFFFFF', // White
        '#F9FAFB'  // Off White
    ];

    /**
     * Default gradients for swatches
     *
     * @var array
     */
    public $default_gradients = [
        'linear-gradient(135deg, #667eea 0%, #764ba2 100%)', // Purple to Blue
        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)', // Pink to Red
        'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)', // Blue to Cyan
        'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)', // Green to Teal
        'linear-gradient(135deg, #fa709a 0%, #fee140 100%)', // Pink to Yellow
        'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)', // Mint to Pink
        'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)', // Coral to Pink
        'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)', // Peach to Orange
        'linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%)', // Coral to Peach
        'linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%)', // Lavender to Pink
        'linear-gradient(135deg, #fad0c4 0%, #ffd1ff 100%)', // Peach to Lavender
        'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)'  // Cream to Orange
    ];

    /**
     * Show opacity slider
     *
     * @var bool
     */
    public $show_opacity = true;

    /**
     * Show color code input
     *
     * @var bool
     */
    public $show_color_code = true;

    /**
     * Show color swatches
     *
     * @var bool
     */
    public $show_swatches = true;

    /**
     * Show gradient swatches
     *
     * @var bool
     */
    public $show_gradients = true;

    /**
     * Show image tab (for background pickers)
     *
     * @var bool
     */
    public $show_image = false;

    /**
     * Optional extra image settings ids (repeat, size, attachment, overlay_enabled, overlay_color, background_color)
     * @var array
     */
    public $image_settings = [];

    /**
     * Render the control's content.
     */
    public function render_content() {
        $input_id = '_customize-input-' . $this->id;
        $description_id = '_customize-description-' . $this->id;
        $describedby_attr = ( ! empty( $this->description ) ) ? ' aria-describedby="' . esc_attr( $description_id ) . '" ' : '';
        
        // Get control attributes
        $size = isset( $this->size ) ? $this->size : 40;
        $show_label = isset( $this->show_label ) ? $this->show_label : true;
        $show_description = isset( $this->show_description ) ? $this->show_description : true;
        $default_colors = isset( $this->default_colors ) ? $this->default_colors : $this->default_colors;
        $default_gradients = isset( $this->default_gradients ) ? $this->default_gradients : $this->default_gradients;
        $show_opacity = isset( $this->show_opacity ) ? $this->show_opacity : $this->show_opacity;
        $show_color_code = isset( $this->show_color_code ) ? $this->show_color_code : $this->show_color_code;
        $show_swatches = isset( $this->show_swatches ) ? $this->show_swatches : $this->show_swatches;
        $show_gradients = isset( $this->show_gradients ) ? $this->show_gradients : $this->show_gradients;
        // Extra image settings payload
        $image_settings = isset( $this->image_settings ) && is_array( $this->image_settings ) ? $this->image_settings : [];
        ?>
        <div class="saykoai-react-color-button-control" 
             data-control-id="<?php echo esc_attr( $this->id ); ?>"
             data-value="<?php echo esc_attr( $this->value() ); ?>"
             data-label="<?php echo esc_attr( $this->label ); ?>"
             data-description="<?php echo esc_attr( $this->description ); ?>"
             data-size="<?php echo esc_attr( $size ); ?>"
             data-show-label="<?php echo esc_attr( $show_label ? 'true' : 'false' ); ?>"
             data-show-description="<?php echo esc_attr( $show_description ? 'true' : 'false' ); ?>"
             data-default-colors="<?php echo esc_attr( wp_json_encode( $default_colors ) ); ?>"
             data-default-gradients="<?php echo esc_attr( wp_json_encode( $default_gradients ) ); ?>"
             data-show-opacity="<?php echo esc_attr( $show_opacity ? 'true' : 'false' ); ?>"
             data-show-color-code="<?php echo esc_attr( $show_color_code ? 'true' : 'false' ); ?>"
             data-show-swatches="<?php echo esc_attr( $show_swatches ? 'true' : 'false' ); ?>"
             data-show-gradients="<?php echo esc_attr( $show_gradients ? 'true' : 'false' ); ?>"
             data-show-image="<?php echo esc_attr( $this->show_image ? 'true' : 'false' ); ?>"
             data-image-settings="<?php echo esc_attr( wp_json_encode( $image_settings ) ); ?>">
            
            <div class="saykoai-react-color-button-container">
                <!-- React component will be rendered here -->
            </div>
            
            <input
                id="<?php echo esc_attr( $input_id ); ?>"
                class="saykoai-color-button-input"
                type="hidden"
                value="<?php echo esc_attr( $this->value() ); ?>"
                <?php echo wp_kses_post( $describedby_attr ); ?>
                <?php $this->link(); ?>
            />
        </div>
        <?php
    }

    /**
     * Enqueue control related scripts/styles.
     */
    public function enqueue() {
        // Enqueue the main customizer controls script
        wp_enqueue_script( 'saykoai-customizer-controls' );
        wp_enqueue_style( 'saykoai-customizer-styles' );
    }
} 