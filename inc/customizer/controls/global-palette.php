<?php
/**
 * SaykoAI Global Palette Control
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'WP_Customize_Control' ) ) {
    return;
}

/**
 * Global Palette Control (composite) - manages 8 color settings inline via React
 */
class SaykoAI_Global_Palette_Control extends WP_Customize_Control {
    /**
     * Control type
     *
     * @var string
     */
    public $type = 'saykoai-global-palette';

    /**
     * Array of setting IDs to manage
     *
     * @var array
     */
    public $setting_ids = array();

    /**
     * Render the control content
     */
    public function render_content() {
        // Derive the eight setting ids if not explicitly provided
        $ids = ! empty( $this->setting_ids ) && is_array( $this->setting_ids )
            ? array_values( $this->setting_ids )
            : array_map( function( $i ) { return 'global_palette_' . $i; }, range( 1, 8 ) );

        // Current values for each id
        $values = array();
        foreach ( $ids as $sid ) {
            $values[] = get_theme_mod( $sid, '' );
        }

        // Data payload for React
        $data = array(
            'controlId'   => 'global_palette',
            'settingIds'  => $ids,
            'values'      => $values,
            'size'        => 36,
            'showOpacity' => true,
            'showColorCode' => true,
        );
        ?>
        <div class="saykoai-global-palette-control"
             data-payload="<?php echo esc_attr( wp_json_encode( $data ) ); ?>">
            <div class="saykoai-global-palette-container"></div>

            <?php
            // Emit hidden inputs linked to each WP setting so the existing ColorButtonControl can update them
            foreach ( $ids as $index => $sid ) :
                $value = isset( $values[ $index ] ) ? $values[ $index ] : '';
                ?>
                <input
                    type="hidden"
                    id="<?php echo esc_attr( '_customize-input-' . $sid ); ?>"
                    name="<?php echo esc_attr( $sid ); ?>"
                    value="<?php echo esc_attr( $value ); ?>"
                    data-customize-setting-link="<?php echo esc_attr( $sid ); ?>"
                />
            <?php endforeach; ?>
        </div>
        <?php
    }

    /**
     * Enqueue control dependencies
     */
    public function enqueue() {
        wp_enqueue_script( 'saykoai-customizer-controls' );
        wp_enqueue_style( 'saykoai-customizer-styles' );
    }
}


