<?php
/**
 * OpenAI Models Tag Input Control
 *
 * @package SaykoAI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
    return;
}

class Saykoai_OpenAI_Models_Checkbox_Control extends WP_Customize_Control {
    /**
     * Control type
     *
     * @var string
     */
    public $type = 'saykoai-openai-models-tag';

    /**
     * Render control content
     */
    public function render_content() {
        $value = $this->value();
        if ( ! is_array( $value ) ) {
            // Handle JSON string format
            if ( is_string( $value ) ) {
                $decoded = json_decode( $value, true );
                if ( is_array( $decoded ) ) {
                    $value = $decoded;
                } else {
                    $value = array();
                }
            } else {
                $value = array();
            }
        }

        $models_json = wp_json_encode( $value );
        ?>
        <span class="customize-control-title text-base font-medium text-gray-900 dark:text-gray-300"><?php echo esc_html( $this->label ); ?></span>
        <?php if ( ! empty( $this->description ) ) : ?>
            <span class="description customize-control-description text-sm text-gray-600 dark:!text-gray-300"><?php echo wp_kses_post( $this->description ); ?></span>
        <?php endif; ?>
        
        <div class="saykoai-openai-models-control mt-3" data-models='<?php echo esc_attr( $models_json ); ?>'>
            <!-- Models List -->
            <div class="models-list flex flex-wrap gap-2 mb-3 min-h-[40px] p-2 !rounded-none bg-gray-50 dark:bg-gray-800">
                <?php if ( empty( $value ) ) : ?>
                    <span class="text-gray-400 text-sm italic"><?php esc_html_e( 'No models added', 'saykoai' ); ?></span>
                <?php else : ?>
                    <?php foreach ( $value as $model ) : ?>
                        <?php
                        $model_id = isset( $model['id'] ) ? $model['id'] : '';
                        $model_title = isset( $model['title'] ) ? $model['title'] : $model_id;
                        ?>
                        <span class="model-item inline-flex items-center gap-1 px-3 py-1 bg-saykoai-green text-gray-50 rounded-full text-sm cursor-pointer hover:bg-opacity-80" data-model-id="<?php echo esc_attr( $model_id ); ?>">
                            <span><?php echo esc_html( $model_title ); ?></span>
                            <span class="remove-model text-white hover:text-gray-200" title="Remove">×</span>
                        </span>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Predefined Models -->
            <div class="predefined-models mb-3">
                <span class="text-sm text-gray-600 dark:text-gray-400 mb-2 block"><?php esc_html_e( 'Quick Add:', 'saykoai' ); ?></span>
                <div class="flex flex-wrap gap-2">
                    <?php
                    $predefined_models = array(
                        array( 'id' => 'gpt-5.2',        'title' => 'GPT-5.2',        'input_tokens' => 128000, 'output_tokens' => 4000,  'temperature' => 'default', 'reasoning_effort' => 'medium' ),
                        array( 'id' => 'gpt-5.2-codex',  'title' => 'GPT-5.2 Codex',   'input_tokens' => 128000, 'output_tokens' => 4000,  'temperature' => 'default', 'reasoning_effort' => 'medium' ),
                        array( 'id' => 'gpt-5-mini',    'title' => 'GPT-5 mini',      'input_tokens' => 65000,  'output_tokens' => 2000,  'temperature' => 'default', 'reasoning_effort' => 'low' ),
                        array( 'id' => 'gpt-5-nano',    'title' => 'GPT-5 nano',      'input_tokens' => 32000,  'output_tokens' => 1000,  'temperature' => 'default', 'reasoning_effort' => 'none' ),
                        array( 'id' => 'gpt-5.1',       'title' => 'GPT-5.1',         'input_tokens' => 65000,  'output_tokens' => 2500,  'temperature' => 'default', 'reasoning_effort' => 'medium' ),
                        array( 'id' => 'gpt-5',         'title' => 'GPT-5',           'input_tokens' => 65000,  'output_tokens' => 2500,  'temperature' => 'default', 'reasoning_effort' => 'medium' ),
                        array( 'id' => 'gpt-4.1',       'title' => 'GPT-4.1',         'input_tokens' => 32000,  'output_tokens' => 2000,  'temperature' => '0.7',   'reasoning_effort' => 'none' ),
                        array( 'id' => 'gpt-4.1-mini',  'title' => 'GPT-4.1 mini',    'input_tokens' => 32000,  'output_tokens' => 1500,  'temperature' => '0.7',   'reasoning_effort' => 'none' ),
                        array( 'id' => 'gpt-4.1-nano',  'title' => 'GPT-4.1 nano',    'input_tokens' => 16000,  'output_tokens' => 1000,  'temperature' => '0.7',   'reasoning_effort' => 'none' ),
                        array( 'id' => 'gpt-4o',        'title' => 'GPT-4o',          'input_tokens' => 32000,  'output_tokens' => 2000,  'temperature' => '0.7',   'reasoning_effort' => 'none' ),
                        array( 'id' => 'gpt-4o-mini',   'title' => 'GPT-4o mini',     'input_tokens' => 32000,  'output_tokens' => 1500,  'temperature' => '0.7',   'reasoning_effort' => 'none' ),
                    );
                    foreach ( $predefined_models as $predefined ) :
                        $is_added = false;
                        if ( ! empty( $value ) && is_array( $value ) ) {
                            foreach ( $value as $model ) {
                                if ( isset( $model['id'] ) && $model['id'] === $predefined['id'] ) {
                                    $is_added = true;
                                    break;
                                }
                            }
                        }
                        ?>
                        <button type="button" 
                                class="predefined-model-btn inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded text-sm transition-colors <?php echo esc_attr( $is_added ? 'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 cursor-not-allowed' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer' ); ?>" 
                                data-model-id="<?php echo esc_attr( $predefined['id'] ); ?>"
                                data-model-title="<?php echo esc_attr( $predefined['title'] ); ?>"
                                data-input-tokens="<?php echo esc_attr( (string) ( $predefined['input_tokens'] ?? 0 ) ); ?>"
                                data-output-tokens="<?php echo esc_attr( (string) ( $predefined['output_tokens'] ?? 0 ) ); ?>"
                                data-temperature="<?php echo esc_attr( $predefined['temperature'] ?? 'default' ); ?>"
                                data-reasoning-effort="<?php echo esc_attr( $predefined['reasoning_effort'] ?? 'none' ); ?>"
                                <?php echo esc_attr( $is_added ? ' disabled' : '' ); ?>>
                            <?php echo esc_html( $predefined['title'] ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Add New Model Button -->
            <button type="button" class="add-new-model-btn bg-saykoai-green text-white px-4 py-2 rounded hover:bg-saykoai-dark-green transition-colors text-sm font-medium">
                <?php esc_html_e( 'Add New Model', 'saykoai' ); ?>
            </button>
        </div>
        
        <!-- Add Model Modal -->
        <div id="saykoai-add-model-modal" class="saykoai-modal hidden fixed inset-0 z-50">
            <div class="absolute inset-0 bg-black bg-opacity-50"></div>
            <div class="relative max-w-md mx-auto mt-5 bg-white dark:bg-gray-800 rounded-lg shadow-xl overflow-hidden max-h-[90vh] flex flex-col">
                <div class="flex items-center justify-end px-6 py-4">
                    <button type="button" class="modal-close text-gray-500 hover:text-gray-700 text-lg">&times;</button>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-300 text-center w-full py-4"><?php esc_html_e( 'Add New Model', 'saykoai' ); ?></h3>
                
                <form id="add-model-form" class="px-6 py-6 space-y-4 overflow-y-auto flex-1">
                    <!-- Model ID -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="model-id-input">
                            <?php esc_html_e( 'Model ID', 'saykoai' ); ?>
                        </label>
                        <input type="text" id="model-id-input" name="model-id" required class="p-2 border border-gray-300 dark:border-gray-600 rounded-none focus:outline-none focus:ring-2 focus:ring-saykoai-green dark:bg-gray-700 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300" placeholder="<?php esc_attr_e( 'e.g., gpt-4-custom', 'saykoai' ); ?>">
                    </div>
                    
                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="model-title-input">
                            <?php esc_html_e( 'Title', 'saykoai' ); ?>
                        </label>
                        <input type="text" id="model-title-input" name="model-title" class="p-2 border border-gray-300 dark:border-gray-600 rounded-none focus:outline-none focus:ring-2 focus:ring-saykoai-green dark:bg-gray-700 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300" placeholder="<?php esc_attr_e( 'e.g., GPT-4 Custom', 'saykoai' ); ?>">
                    </div>
                    
                    <!-- Input Tokens -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="input-tokens-input">
                            <?php esc_html_e( 'Input Tokens', 'saykoai' ); ?>
                        </label>
                        <input type="number" id="input-tokens-input" name="input-tokens" value="0" min="0" max="100000" step="100" class="p-2 border border-gray-300 dark:border-gray-600 rounded-none focus:outline-none focus:ring-2 focus:ring-saykoai-green dark:bg-gray-700 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300">
                    </div>
                    
                    <!-- Output Tokens -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="output-tokens-input">
                            <?php esc_html_e( 'Output Tokens', 'saykoai' ); ?>
                        </label>
                        <input type="number" id="output-tokens-input" name="output-tokens" value="0" min="0" max="100000" step="100" class="p-2 border border-gray-300 dark:border-gray-600 rounded-none focus:outline-none focus:ring-2 focus:ring-saykoai-green dark:bg-gray-700 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300">
                    </div>

                    <!-- Temperature -->
                    <div id="saykoai-modal-temperature-wrap" class="saykoai-modal-temperature-wrap">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="model-temperature">
                            <?php esc_html_e( 'Temperature', 'saykoai' ); ?>
                        </label>
                        <select id="model-temperature" name="model-temperature" class="p-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-saykoai-green dark:bg-gray-700 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300">
                            <option value="default" selected><?php esc_html_e( 'Model Default (Recommended)', 'saykoai' ); ?></option>
                            <option value="0.0"><?php esc_html_e( '0.0 – Fully Deterministic & Reproducible', 'saykoai' ); ?></option>
                            <option value="0.3"><?php esc_html_e( '0.3 – Very Precise & Conservative', 'saykoai' ); ?></option>
                            <option value="0.5"><?php esc_html_e( '0.5 – Precise with Slight Variation', 'saykoai' ); ?></option>
                            <option value="0.7"><?php esc_html_e( '0.7 – Good Balance (Legacy Default)', 'saykoai' ); ?></option>
                            <option value="1.0"><?php esc_html_e( '1.0 – Natural & Balanced', 'saykoai' ); ?></option>
                            <option value="1.3"><?php esc_html_e( '1.3 – More Creative', 'saykoai' ); ?></option>
                            <option value="1.5+"><?php esc_html_e( '1.5+ – Highly Creative / Sometimes Unpredictable', 'saykoai' ); ?></option>
                        </select>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"><?php esc_html_e( 'Note: For newer GPT-5 models (e.g., gpt-5-mini and gpt-5-nano), only the "Model Default" option works. Other values will be ignored or may cause an error.', 'saykoai' ); ?></p>
                    </div>

                    <!-- Reasoning Effort (GPT-5.x) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="model-reasoning-effort">
                            <?php esc_html_e( 'Reasoning Effort', 'saykoai' ); ?>
                        </label>
                        <select id="model-reasoning-effort" name="model-reasoning-effort" class="p-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-saykoai-green dark:bg-gray-700 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300">
                            <option value="none"><?php esc_html_e( 'None', 'saykoai' ); ?></option>
                            <option value="low"><?php esc_html_e( 'Low', 'saykoai' ); ?></option>
                            <option value="medium" selected><?php esc_html_e( 'Medium', 'saykoai' ); ?></option>
                            <option value="high"><?php esc_html_e( 'High', 'saykoai' ); ?></option>
                            <option value="xhigh"><?php esc_html_e( 'Extra high', 'saykoai' ); ?></option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1"><?php esc_html_e( 'For GPT-5.x reasoning models; use None for simpler models.', 'saykoai' ); ?></p>
                    </div>

                    <!-- Max Total Tokens (read-only, informational) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="model-max-total-tokens">
                            <?php esc_html_e( 'Max Total Tokens (Context Window)', 'saykoai' ); ?>
                        </label>
                        <input type="text" id="model-max-total-tokens" name="model-max-total-tokens" readonly class="p-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-saykoai-green dark:bg-gray-700 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300" placeholder="<?php esc_attr_e( 'Auto / unknown', 'saykoai' ); ?>">
                        <p class="text-xs text-gray-500 mt-1"><?php esc_html_e( 'Informational only. Input + output should not exceed this.', 'saykoai' ); ?></p>
                    </div>

                    <!-- Endpoint Type (hidden, auto-detected) -->
                    <input type="hidden" id="model-endpoint-type" name="model-endpoint-type" value="auto">

                    <!-- Fallback Model -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="model-fallback">
                            <?php esc_html_e( 'Fallback Model', 'saykoai' ); ?>
                        </label>
                        <select id="model-fallback" name="model-fallback" class="p-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-saykoai-green dark:bg-gray-700 dark:text-gray-200 hover:text-gray-700 dark:hover:text-gray-300">
                            <option value=""><?php esc_html_e( '— None —', 'saykoai' ); ?></option>
                            <!-- Options populated by JS from existing models -->
                        </select>
                        <p class="text-xs text-gray-500 mt-1"><?php esc_html_e( 'If this model fails (e.g. 404), use this model instead.', 'saykoai' ); ?></p>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-4 border-t">
                        <button type="button" class="modal-cancel bg-gray-100 text-gray-800 px-4 py-2 rounded hover:bg-gray-200">
                            <?php esc_html_e( 'Cancel', 'saykoai' ); ?>
                        </button>
                        <button type="submit" class="modal-save bg-saykoai-green text-white px-5 py-2 rounded hover:bg-saykoai-dark-green">
                            <?php esc_html_e( 'Add Model', 'saykoai' ); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr( wp_json_encode( $value ) ); ?>">
        <?php
    }
}

// Note: JavaScript is handled in customizer-controls.js