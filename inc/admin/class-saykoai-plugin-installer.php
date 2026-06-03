<?php
/**
 * SaykoAI Plugin Installer
 * Handles installation and activation of required plugins
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SaykoAI Plugin Installer class
 */
class SaykoAI_Plugin_Installer {

	/**
	 * Plugin slug
	 */
	const PLUGIN_SLUG = 'saykoai-engine/saykoai-engine.php';

	/**
	 * Option name to track if notice was dismissed
	 */
	const NOTICE_DISMISSED_OPTION = 'saykoai_engine_notice_dismissed';

	/**
	 * Option name to track theme activation
	 */
	const THEME_ACTIVATED_OPTION = 'saykoai_theme_activated';

	/**
	 * Constructor
	 */
	public function __construct() {
		// Track theme activation
		add_action( 'after_switch_theme', array( $this, 'track_theme_activation' ) );

		// Show admin notice
		add_action( 'admin_notices', array( $this, 'show_plugin_notice' ) );

		// AJAX handlers
		add_action( 'wp_ajax_saykoai_install_engine_plugin', array( $this, 'ajax_install_plugin' ) );
		add_action( 'wp_ajax_saykoai_activate_engine_plugin', array( $this, 'ajax_activate_plugin' ) );
		add_action( 'wp_ajax_saykoai_dismiss_engine_notice', array( $this, 'ajax_dismiss_notice' ) );

		// Enqueue admin scripts
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
	}

	/**
	 * Track theme activation
	 */
	public function track_theme_activation() {
		update_option( self::THEME_ACTIVATED_OPTION, true );
		// Reset dismissed notice when theme is activated
		delete_option( self::NOTICE_DISMISSED_OPTION );
	}

	/**
	 * Check if plugin is installed
	 */
	public function is_plugin_installed() {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$all_plugins = get_plugins();
		return isset( $all_plugins[ self::PLUGIN_SLUG ] );
	}

	/**
	 * Check if plugin is activated
	 */
	public function is_plugin_activated() {
		// ThemeForest requirement: avoid is_plugin_active(); rely on plugin's main class instead.
		// The SaykoAI Blocks plugin boots the \SaykoAI\SaykoAIPlugin class when active.
		return class_exists( '\SaykoAI\SaykoAIPlugin' );
	}

	/**
	 * Check if notice should be shown
	 */
	public function should_show_notice() {
		// Don't show if plugin is already activated
		if ( $this->is_plugin_activated() ) {
			return false;
		}

		// Don't show if notice was dismissed
		if ( get_option( self::NOTICE_DISMISSED_OPTION, false ) ) {
			return false;
		}

		// Show if theme was activated (or always show if plugin is not activated)
		$theme_activated = get_option( self::THEME_ACTIVATED_OPTION, false );
		
		// Show notice if theme was activated or if we're in admin and plugin is not activated
		return $theme_activated || ( is_admin() && ! $this->is_plugin_activated() );
	}

	/**
	 * Show admin notice
	 */
	public function show_plugin_notice() {
		if ( ! $this->should_show_notice() ) {
			return;
		}

		$is_installed = $this->is_plugin_installed();
		$action_text = $is_installed ? __( 'Activate SaykoAI Engine', 'saykoai' ) : __( 'Install & Activate SaykoAI Engine', 'saykoai' );
		$action_class = $is_installed ? 'saykoai-activate-engine' : 'saykoai-install-engine';
		$logo_url = get_parent_theme_file_uri( '/assets/images/saykologo.svg' );
		?>
		<div class="notice notice-info is-dismissible saykoai-engine-notice" id="saykoai-engine-notice">
			<div class="saykoai-notice-content">
				<div class="saykoai-notice-icon">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'SaykoAI', 'saykoai' ); ?>" />
				</div>
				<div class="saykoai-notice-text">
					<h3 class="saykoai-notice-title"><?php esc_html_e( 'Thanks for installing SaykoAI, you rock!', 'saykoai' ); ?></h3>
					<p class="saykoai-notice-description">
						<?php esc_html_e( 'We strongly recommend you to activate the SaykoAI Engine plugin.', 'saykoai' ); ?><br>
						<?php esc_html_e( 'This way you will have access to custom extensions, demo templates and many other awesome features.', 'saykoai' ); ?>
					</p>
					<div class="saykoai-notice-actions">
						<button type="button" class="button button-primary saykoai-notice-button <?php echo esc_attr( $action_class ); ?>" data-action="<?php echo esc_attr( $is_installed ? 'activate' : 'install' ); ?>">
							<span class="button-text"><?php echo esc_html( $action_text ); ?></span>
							<span class="button-spinner">
								<span class="spinner is-active saykoai-notice-spinner"></span>
							</span>
						</button>
						<a href="#" class="saykoai-notice-link"><?php esc_html_e( 'Why you need SaykoAI Engine?', 'saykoai' ); ?></a>
					</div>
				</div>
			</div>
			<button type="button" class="notice-dismiss saykoai-dismiss-notice">
				<span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice.', 'saykoai' ); ?></span>
			</button>
		</div>
		<?php
	}

	/**
	 * Enqueue admin scripts and styles
	 */
	public function enqueue_scripts( $hook ) {
		// Only load on admin pages
		if ( ! is_admin() ) {
			return;
		}

		// Enqueue notice styles from admin.css when notice is shown
		if ( $this->should_show_notice() ) {
			wp_enqueue_style(
				'saykoai-admin',
				get_parent_theme_file_uri( '/assets/css/backend/admin-min.css' ),
				array( 'common' ),
				SAYKOAI_VERSION
			);
		}

		// Enqueue scripts
		wp_enqueue_script(
			'saykoai-plugin-installer',
			get_parent_theme_file_uri( '/inc/build/js/admin-plugin-installer.js' ),
			array( 'jquery' ),
			SAYKOAI_VERSION,
			true
		);

		wp_localize_script(
			'saykoai-plugin-installer',
			'saykoaiPluginInstaller',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'saykoai_plugin_installer' ),
				'i18n'     => array(
					'installing'   => __( 'Installing...', 'saykoai' ),
					'activating'   => __( 'Activating...', 'saykoai' ),
					'success'      => __( 'Plugin installed and activated successfully!', 'saykoai' ),
					'error'        => __( 'An error occurred. Please try again.', 'saykoai' ),
					'error_install' => __( 'Failed to install plugin. Please try again.', 'saykoai' ),
					'error_activate' => __( 'Failed to activate plugin. Please try again.', 'saykoai' ),
				),
			)
		);
	}

	/**
	 * AJAX handler to install plugin
	 */
	public function ajax_install_plugin() {
		// Check permissions
		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_send_json_error( array( 'message' => __( 'You do not have permission to install plugins.', 'saykoai' ) ), 403 );
		}

		// Verify nonce
		if ( ! check_ajax_referer( 'saykoai_plugin_installer', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'saykoai' ) ), 403 );
		}

		// Check if plugin is already installed
		if ( $this->is_plugin_installed() ) {
			wp_send_json_success( array( 'message' => __( 'Plugin is already installed.', 'saykoai' ), 'installed' => true ) );
		}

		// First, check if plugin already exists locally
		$plugin_path = WP_PLUGIN_DIR . '/saykoai-engine/saykoai-engine.php';
		
		if ( file_exists( $plugin_path ) ) {
			// Plugin already exists locally, just activate it
			wp_clean_plugins_cache();
			wp_send_json_success( array( 'message' => __( 'Plugin found locally.', 'saykoai' ), 'installed' => true ) );
		}

		// If plugin doesn't exist locally, try to get it from WordPress.org
		if ( ! function_exists( 'request_filesystem_credentials' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		if ( ! function_exists( 'install_plugin' ) ) {
			require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
			require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		}

		// Get plugin information from WordPress.org
		$api = plugins_api(
			'plugin_information',
			array(
				'slug'   => 'saykoai-engine',
				'fields' => array(
					'short_description' => false,
					'sections'          => false,
					'requires'          => false,
					'rating'            => false,
					'ratings'           => false,
					'downloaded'        => false,
					'last_updated'      => false,
					'added'             => false,
					'tags'              => false,
					'compatibility'     => false,
					'homepage'          => false,
					'donate_link'       => false,
				),
			)
		);

		if ( is_wp_error( $api ) || ! isset( $api->download_link ) ) {
			// Plugin is not available in WordPress.org
			wp_send_json_error( array( 
				'message' => __( 'The SaykoAI Engine plugin is not available for automatic installation. Please install it manually from the plugins directory.', 'saykoai' ) 
			), 404 );
		}

		// Install plugin from WordPress.org
		$upgrader = new Plugin_Upgrader();
		$install_result = $upgrader->install( $api->download_link );

		if ( is_wp_error( $install_result ) ) {
			wp_send_json_error( array( 'message' => $install_result->get_error_message() ), 500 );
		}

		if ( ! $install_result ) {
			wp_send_json_error( array( 'message' => __( 'Installation failed.', 'saykoai' ) ), 500 );
		}

		// Clear plugin cache
		wp_clean_plugins_cache();

		wp_send_json_success( array( 'message' => __( 'Plugin installed successfully.', 'saykoai' ), 'installed' => true ) );
	}

	/**
	 * AJAX handler to activate plugin
	 */
	public function ajax_activate_plugin() {
		// Check permissions
		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error( array( 'message' => __( 'You do not have permission to activate plugins.', 'saykoai' ) ), 403 );
		}

		// Verify nonce
		if ( ! check_ajax_referer( 'saykoai_plugin_installer', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'saykoai' ) ), 403 );
		}

		// Check if plugin is installed
		if ( ! $this->is_plugin_installed() ) {
			wp_send_json_error( array( 'message' => __( 'Plugin is not installed.', 'saykoai' ) ), 404 );
		}

		// Check if already activated
		if ( $this->is_plugin_activated() ) {
			wp_send_json_success( array( 'message' => __( 'Plugin is already activated.', 'saykoai' ), 'activated' => true ) );
		}

		// Include required files
		if ( ! function_exists( 'activate_plugin' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		// Clear plugin cache
		wp_clean_plugins_cache();

		// Activate plugin
		$result = activate_plugin( self::PLUGIN_SLUG );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ), 500 );
		}

		wp_send_json_success( array( 'message' => __( 'Plugin activated successfully.', 'saykoai' ), 'activated' => true ) );
	}

	/**
	 * AJAX handler to dismiss notice
	 */
	public function ajax_dismiss_notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'saykoai' ) ), 403 );
		}

		if ( ! check_ajax_referer( 'saykoai_plugin_installer', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'saykoai' ) ), 403 );
		}

		update_option( self::NOTICE_DISMISSED_OPTION, true );
		wp_send_json_success( array( 'message' => __( 'Notice dismissed.', 'saykoai' ) ) );
	}
}

// Initialize the plugin installer
new SaykoAI_Plugin_Installer();

