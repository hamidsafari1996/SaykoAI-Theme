<?php
/**
 * Starter Sites Import Modal
 *
 * Class for rendering import modal with multiple steps.
 * Handles modal HTML generation, step management, and user interactions.
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Starter Sites Import Modal Class
 */
class SaykoAI_Starter_Sites_Modal {

	/**
	 * Current site key
	 *
	 * @var string
	 */
	private $site_key = '';

	/**
	 * Required plugins
	 *
	 * @var array
	 */
	private $required_plugins = array();

	/**
	 * Modal configuration
	 *
	 * @var array
	 */
	private $config = array();

	/**
	 * Constructor
	 *
	 * @param string $site_key         Site key/slug.
	 * @param array  $required_plugins Required plugins array.
	 * @param array  $config           Optional. Modal configuration.
	 */
	public function __construct( $site_key, $required_plugins = array(), $config = array() ) {
		$this->site_key = $site_key;
		$this->required_plugins = $required_plugins;
		$this->config = wp_parse_args(
			$config,
			array(
				'modal_id'           => 'saykoai-import-modal',
				'title_id'           => 'saykoai-import-title',
				'close_button_id'    => 'saykoai-import-close',
				'step_1_id'          => 'saykoai-import-step-1',
				'step_2_id'          => 'saykoai-import-step-2',
				'next_button_id'     => 'saykoai-next-btn',
				'back_button_id'     => 'saykoai-back-btn',
				'install_button_id'  => 'saykoai-install-btn',
				'plugins_list_id'   => 'saykoai-plugins-list',
				'clean_install_id'   => 'saykoai-clean-install',
			)
		);
	}

	/**
	 * Render the modal HTML
	 *
	 * @param array $args Optional. Additional rendering arguments.
	 * @return string Modal HTML.
	 */
	public function render( $args = array() ) {
		ob_start();
		$this->render_modal( $args );
		return ob_get_clean();
	}

	/**
	 * Render modal HTML (outputs directly)
	 *
	 * @param array $args Rendering arguments.
	 */
	public function render_modal( $args = array() ) {
		$defaults = array(
			'wrapper_class' => '',
			'show_step_indicators' => true,
			'initial_step' => 1,
		);

		$args = wp_parse_args( $args, $defaults );

		$modal_class = 'hidden fixed inset-0 z-50';
		if ( ! empty( $args['wrapper_class'] ) ) {
			$modal_class .= ' ' . esc_attr( $args['wrapper_class'] );
		}

		$step_1_class = $args['initial_step'] === 1 ? '' : 'hidden';
		$step_2_class = $args['initial_step'] === 2 ? '' : 'hidden';

		$step_1_dot_class = $args['initial_step'] === 1 ? 'bg-blue-500' : 'bg-gray-300';
		$step_2_dot_class = $args['initial_step'] === 2 ? 'bg-blue-500' : 'bg-gray-300';
		?>
		<!-- Import Modal -->
		<div id="<?php echo esc_attr( $this->config['modal_id'] ); ?>" class="<?php echo esc_attr( $modal_class ); ?>">
			<div class="absolute inset-0 bg-black bg-opacity-50"></div>
			<div class="relative max-w-xl mx-auto mt-24 bg-white rounded-lg shadow-xl overflow-hidden">
				<?php $this->render_header(); ?>
				
				<?php if ( $args['show_step_indicators'] ) : ?>
					<?php $this->render_step_indicators( $step_1_dot_class, $step_2_dot_class ); ?>
				<?php endif; ?>

				<?php $this->render_step_1( $step_1_class ); ?>
				<?php $this->render_step_2( $step_2_class ); ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render modal header
	 */
	private function render_header() {
		?>
		<div class="flex items-center justify-between px-6 py-4 border-b">
			<h3 id="<?php echo esc_attr( $this->config['title_id'] ); ?>" class="text-lg font-semibold text-gray-900">
				<?php esc_html_e( 'Import Content', 'saykoai' ); ?>
			</h3>
			<button id="<?php echo esc_attr( $this->config['close_button_id'] ); ?>" 
					class="text-gray-500 hover:text-gray-700 text-2xl leading-none" 
					aria-label="<?php esc_attr_e( 'Close', 'saykoai' ); ?>">
				&times;
			</button>
		</div>
		<?php
	}

	/**
	 * Render step indicators
	 *
	 * @param string $step_1_class CSS class for step 1 dot.
	 * @param string $step_2_class CSS class for step 2 dot.
	 */
	private function render_step_indicators( $step_1_class = 'bg-blue-500', $step_2_class = 'bg-gray-300' ) {
		?>
		<!-- Step indicators -->
		<div class="flex items-center justify-center gap-2 py-3">
			<span class="step-dot w-2 h-2 rounded-full <?php echo esc_attr( $step_1_class ); ?>" data-step="1"></span>
			<span class="step-dot w-2 h-2 rounded-full <?php echo esc_attr( $step_2_class ); ?>" data-step="2"></span>
		</div>
		<?php
	}

	/**
	 * Render step 1: Import Options
	 *
	 * @param string $wrapper_class Additional CSS class for wrapper.
	 */
	private function render_step_1( $wrapper_class = '' ) {
		?>
		<!-- Step 1: Import Options -->
		<div id="<?php echo esc_attr( $this->config['step_1_id'] ); ?>" class="px-6 py-6 <?php echo esc_attr( $wrapper_class ); ?>">
			<p class="text-gray-600 text-sm mb-5">
				<?php esc_html_e( 'This will import posts, pages, comments, navigation menus, custom fields, terms and custom posts.', 'saykoai' ); ?>
			</p>
			
			<ul class="space-y-3">
				<?php $this->render_import_option( 'options', __( 'Options', 'saykoai' ), true ); ?>
				<?php $this->render_import_option( 'content', __( 'Content', 'saykoai' ), true ); ?>
			</ul>

			<div class="border-t my-4"></div>

			<?php $this->render_clean_install_option(); ?>

			<div class="flex items-center justify-between mt-6">
				<button class="bg-gray-100 text-gray-800 px-4 py-2 rounded disabled:opacity-60" disabled>
					<?php esc_html_e( 'Back', 'saykoai' ); ?>
				</button>
				<button id="<?php echo esc_attr( $this->config['next_button_id'] ); ?>" 
						class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition-colors">
					<?php esc_html_e( 'Next', 'saykoai' ); ?>
				</button>
			</div>
		</div>
		<?php
	}

	/**
	 * Render step 2: Plugins
	 *
	 * @param string $wrapper_class Additional CSS class for wrapper.
	 */
	private function render_step_2( $wrapper_class = '' ) {
		?>
		<!-- Step 2: Plugins -->
		<div id="<?php echo esc_attr( $this->config['step_2_id'] ); ?>" class="px-6 py-6 <?php echo esc_attr( $wrapper_class ); ?>">
			<p class="text-gray-600 text-sm mb-5">
				<?php esc_html_e( 'The following plugins are required for this starter site in order to work properly.', 'saykoai' ); ?>
			</p>
			
			<div id="<?php echo esc_attr( $this->config['plugins_list_id'] ); ?>" class="space-y-3">
				<?php $this->render_plugins_list(); ?>
			</div>

			<div class="flex items-center justify-between mt-6">
				<button id="<?php echo esc_attr( $this->config['back_button_id'] ); ?>" 
						class="bg-gray-100 text-gray-800 px-4 py-2 rounded hover:bg-gray-200 transition-colors">
					<?php esc_html_e( 'Back', 'saykoai' ); ?>
				</button>
				<button id="<?php echo esc_attr( $this->config['install_button_id'] ); ?>" 
						class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition-colors">
					<?php esc_html_e( 'Install', 'saykoai' ); ?>
				</button>
			</div>
		</div>
		<?php
	}

	/**
	 * Render import option checkbox
	 *
	 * @param string $flag      Option flag/key.
	 * @param string $label     Option label.
	 * @param bool   $checked   Whether option is checked by default.
	 */
	private function render_import_option( $flag, $label, $checked = true ) {
		?>
		<li class="flex items-center justify-between">
			<span class="text-gray-800"><?php echo esc_html( $label ); ?></span>
			<input type="checkbox" 
				   class="saykoai-import-flag" 
				   data-flag="<?php echo esc_attr( $flag ); ?>" 
				   <?php checked( $checked ); ?>>
		</li>
		<?php
	}

	/**
	 * Render clean install option
	 */
	private function render_clean_install_option() {
		?>
		<label class="flex items-center gap-2 cursor-pointer">
			<input type="checkbox" 
				   id="<?php echo esc_attr( $this->config['clean_install_id'] ); ?>" 
				   checked
				   class="cursor-pointer">
			<span class="text-gray-700"><?php esc_html_e( 'Clean Install', 'saykoai' ); ?></span>
		</label>
		<?php
	}

	/**
	 * Render plugins list
	 */
	private function render_plugins_list() {
		if ( empty( $this->required_plugins ) ) {
			?>
			<p class="text-gray-500 text-sm italic">
				<?php esc_html_e( 'No plugins required for this starter site.', 'saykoai' ); ?>
			</p>
			<?php
			return;
		}

		foreach ( $this->required_plugins as $plugin ) {
			$plugin_slug = isset( $plugin['slug'] ) ? $plugin['slug'] : '';
			$plugin_name = isset( $plugin['name'] ) ? $plugin['name'] : ucwords( str_replace( array( '-', '_' ), ' ', $plugin_slug ) );
			$checked = isset( $plugin['checked'] ) ? (bool) $plugin['checked'] : true;
			?>
			<label class="flex items-center justify-between py-2 border-b cursor-pointer hover:bg-gray-50 transition-colors">
				<span class="text-gray-800"><?php echo esc_html( $plugin_name ); ?></span>
				<input type="checkbox" 
					   class="saykoai-plugin-check cursor-pointer" 
					   data-slug="<?php echo esc_attr( $plugin_slug ); ?>" 
					   <?php checked( $checked ); ?>>
			</label>
			<?php
		}
	}

	/**
	 * Get modal JavaScript data
	 *
	 * @return array JavaScript data for modal interaction.
	 */
	public function get_js_data() {
		return array(
			'modal_id'          => $this->config['modal_id'],
			'title_id'          => $this->config['title_id'],
			'close_button_id'   => $this->config['close_button_id'],
			'step_1_id'         => $this->config['step_1_id'],
			'step_2_id'         => $this->config['step_2_id'],
			'next_button_id'    => $this->config['next_button_id'],
			'back_button_id'    => $this->config['back_button_id'],
			'install_button_id' => $this->config['install_button_id'],
			'plugins_list_id'   => $this->config['plugins_list_id'],
			'site_key'          => $this->site_key,
			'plugins'           => $this->required_plugins,
			'i18n'              => array(
				'import_content'        => __( 'Import Content', 'saykoai' ),
				'install_plugins'       => __( 'Install & Activate Plugins', 'saykoai' ),
				'next'                  => __( 'Next', 'saykoai' ),
				'back'                  => __( 'Back', 'saykoai' ),
				'install'               => __( 'Install', 'saykoai' ),
				'close'                 => __( 'Close', 'saykoai' ),
			),
		);
	}

	/**
	 * Set site key
	 *
	 * @param string $site_key Site key.
	 */
	public function set_site_key( $site_key ) {
		$this->site_key = $site_key;
	}

	/**
	 * Set required plugins
	 *
	 * @param array $plugins Required plugins array.
	 */
	public function set_required_plugins( $plugins ) {
		$this->required_plugins = $plugins;
	}

	/**
	 * Get site key
	 *
	 * @return string Site key.
	 */
	public function get_site_key() {
		return $this->site_key;
	}

	/**
	 * Get required plugins
	 *
	 * @return array Required plugins.
	 */
	public function get_required_plugins() {
		return $this->required_plugins;
	}
}

