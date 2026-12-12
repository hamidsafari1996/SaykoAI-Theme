<?php
/**
 * Manage Options Control
 *
 * @package SaykoAI
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
    return;
}

class Saykoai_Manage_Options_Control extends WP_Customize_Control {
    /**
     * Control type
     *
     * @var string
     */
    public $type = 'saykoai-manage-options';

    /**
     * Render control content
     */
    public function render_content() {
        $container_id = 'saykoai-manage-options';
        ?>
        <span class="customize-control-title text-base font-medium text-gray-900 dark:text-gray-300"><?php echo esc_html__( 'Manage Options', 'saykoai' ); ?></span>
        <span class="description customize-control-description text-sm text-gray-600 dark:!text-gray-300"><?php echo esc_html__( 'Export, import, or reset your theme customizer options.', 'saykoai' ); ?></span>
        <label class="flex items-start gap-2 text-xs text-gray-700 dark:text-gray-300 mt-2 mb-3 cursor-pointer">
            <input type="checkbox" id="saykoai-manage-options-site-settings" class="mt-0.5" />
            <span><?php echo esc_html__( 'Include site settings in export and import (site title, tagline, site icon, homepage, Additional CSS)', 'saykoai' ); ?></span>
        </label>
        <div id="<?php echo esc_attr( $container_id ); ?>" class="saykoai-manage-options space-y-4">

            <div class="p-4">
                <h4 class="text-sm font-semibold text-gray-900 mb-1 dark:text-gray-300"><?php echo esc_html__( 'Export Options', 'saykoai' ); ?></h4>
                <p class="text-xs text-gray-600 mb-2 dark:text-gray-300"><?php echo esc_html__( 'Download a JSON backup of your theme customizer settings.', 'saykoai' ); ?></p>
                <button type="button" id="saykoai-export-options" disabled class="bg-saykoai-green hover:bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2 font-medium px-4 py-2 w-full disabled:opacity-60">
                    <?php echo esc_html__( 'Export Customizations', 'saykoai' ); ?>
                </button>
            </div>

            <div class="border-t border-gray-200 p-4 dark:border-saykoai-dark-gray-3">
                <h4 class="text-sm font-semibold text-gray-900 mb-1 dark:text-gray-300"><?php echo esc_html__( 'Import Options', 'saykoai' ); ?></h4>
                <p class="text-xs text-gray-600 mb-2 dark:text-gray-300"><?php echo esc_html__( 'Upload a JSON backup to restore customizer settings.', 'saykoai' ); ?></p>
                <div id="saykoai-import-drop" class="border-2 border-dashed border-gray-300 p-4 text-center text-gray-600 bg-white cursor-pointer select-none mb-2">
                    <?php echo esc_html__( 'Click or drop to upload a file…', 'saykoai' ); ?>
                </div>
                <div class="flex gap-2">
                    <input type="file" accept="application/json,.json" id="saykoai-import-file" class="hidden" />
                    <button type="button" id="saykoai-import-options" disabled class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-4 py-2 disabled:opacity-60 w-full">
                        <?php echo esc_html__( 'Import Customizations', 'saykoai' ); ?>
                    </button>
                </div>
            </div>

            <div class="border-t border-gray-200 p-4 dark:border-saykoai-dark-gray-3">
                <h4 class="text-sm font-semibold text-gray-900 mb-1 dark:text-gray-300"><?php echo esc_html__( 'Reset Options', 'saykoai' ); ?></h4>
                <p class="text-xs text-gray-600 mb-2 dark:text-gray-300"><?php echo esc_html__( 'Click this button if you want to reset all settings to their default values.', 'saykoai' ); ?></p>
                <button type="button" id="saykoai-reset-options" class="bg-saykoai-green hover:bg-saykoai-green text-gray-50 dark:text-saykoai-dark-gray-2 font-medium px-4 py-2 w-full">
                    <?php echo esc_html__( 'Reset Options', 'saykoai' ); ?>
                </button>
            </div>
        </div>
        <?php
    }
}