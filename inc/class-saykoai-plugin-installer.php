<?php
/**
 * SaykoAI Companion plugin installer notice and AJAX handlers.
 *
 * Shown in wp-admin when the SaykoAI Companion plugin is not active.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles installation and activation of the SaykoAI Companion plugin.
 */
class SaykoAI_Theme_Engine_Installer {

	const PLUGIN_SLUG            = 'saykoai-companion/saykoai-companion.php';
	const NOTICE_DISMISSED_OPTION = 'saykoai_engine_notice_dismissed';
	const THEME_ACTIVATED_OPTION  = 'saykoai_theme_activated';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'after_switch_theme', array( $this, 'track_theme_activation' ) );
		add_action( 'admin_notices', array( $this, 'show_plugin_notice' ) );
		add_action( 'network_admin_notices', array( $this, 'show_plugin_notice' ) );
		add_action( 'wp_ajax_saykoai_install_engine_plugin', array( $this, 'ajax_install_plugin' ) );
		add_action( 'wp_ajax_saykoai_activate_engine_plugin', array( $this, 'ajax_activate_plugin' ) );
		add_action( 'wp_ajax_saykoai_dismiss_engine_notice', array( $this, 'ajax_dismiss_notice' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
	}

	/**
	 * Track theme activation and reset the dismissed notice.
	 */
	public function track_theme_activation() {
		update_option( self::THEME_ACTIVATED_OPTION, true );
		delete_option( self::NOTICE_DISMISSED_OPTION );
	}

	/**
	 * Plugin download URL for the SaykoAI Companion ZIP.
	 *
	 * @return string
	 */
	public function get_download_url() {
		/**
		 * Filter the SaykoAI Companion plugin download URL.
		 *
		 * Default points to the SaykoAI demo site's own REST endpoint,
		 * which is where the plugin ZIP is actually hosted for
		 * distribution. This must NOT be home_url() - on a customer's own
		 * site, home_url() resolves to their domain, which has no such
		 * REST route registered, causing installation to fail with a 404
		 * once the theme is sold and used outside the original demo site.
		 *
		 * @param string $url Default: SaykoAI demo site's plugin endpoint.
		 */
		return apply_filters(
			'saykoai_engine_plugin_download_url',
			'https://saykoai.site/demo/wp-json/demo-transfer/v1/plugins/saykoai-companion'
		);
	}

	/**
	 * Whether the plugin files exist in wp-content/plugins.
	 *
	 * @return bool
	 */
	public function is_plugin_installed() {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$all_plugins = get_plugins();

		if ( isset( $all_plugins[ self::PLUGIN_SLUG ] ) ) {
			return true;
		}

		return file_exists( WP_PLUGIN_DIR . '/saykoai-companion/saykoai-companion.php' );
	}

	/**
	 * Whether the notice should be displayed.
	 *
	 * @return bool
	 */
	public function should_show_notice() {
		if ( saykoai_is_engine_active() ) {
			return false;
		}

		if ( ! is_admin() ) {
			return false;
		}

		return current_user_can( 'activate_plugins' ) || current_user_can( 'install_plugins' );
	}

	/**
	 * Render the admin notice.
	 */
	public function show_plugin_notice() {
		if ( ! $this->should_show_notice() ) {
			return;
		}

		$is_installed = $this->is_plugin_installed();
		$action_text  = $is_installed
			? __( 'Activate SaykoAI Companion', 'saykoai' )
			: __( 'Install & Activate SaykoAI Companion', 'saykoai' );
		$action_class = $is_installed ? 'saykoai-activate-engine' : 'saykoai-install-engine';
		$notice_title = $is_installed
			? __( 'SaykoAI Companion must be activated', 'saykoai' )
			: __( 'SaykoAI Companion must be installed', 'saykoai' );
		$notice_description = $is_installed
			? __( 'The SaykoAI Companion plugin is installed but not active. Activate it to access custom extensions, demo templates, and other theme features.', 'saykoai' )
			: __( 'This theme requires the SaykoAI Companion plugin. Install and activate it to access custom extensions, demo templates, and other theme features.', 'saykoai' );
		$logo_url     = get_parent_theme_file_uri( '/assets/images/saykologo.svg' );
		?>
		<div class="notice notice-warning is-dismissible saykoai-companion-notice" id="saykoai-companion-notice">
			<div class="saykoai-notice-content">
				<div class="saykoai-notice-icon">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'SaykoAI', 'saykoai' ); ?>" />
				</div>
				<div class="saykoai-notice-text">
					<h3 class="saykoai-notice-title"><?php echo esc_html( $notice_title ); ?></h3>
					<p class="saykoai-notice-description">
						<?php echo esc_html( $notice_description ); ?>
					</p>
					<div class="saykoai-notice-actions">
						<button type="button" class="button button-primary saykoai-notice-button <?php echo esc_attr( $action_class ); ?>" data-action="<?php echo esc_attr( $is_installed ? 'activate' : 'install' ); ?>">
							<span class="button-text"><?php echo esc_html( $action_text ); ?></span>
							<span class="button-spinner">
								<span class="spinner is-active saykoai-notice-spinner"></span>
							</span>
						</button>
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
	 * Enqueue notice styles and installer script.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_scripts( $hook ) {
		unset( $hook );

		if ( ! $this->should_show_notice() ) {
			return;
		}

		wp_enqueue_style(
			'saykoai-companion-notice',
			get_parent_theme_file_uri( '/assets/css/saykoai-companion-notice.css' ),
			array(),
			SAYKOAI_VERSION
		);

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
					'installing'     => __( 'Installing...', 'saykoai' ),
					'activating'     => __( 'Activating...', 'saykoai' ),
					'success'        => __( 'Plugin installed and activated successfully!', 'saykoai' ),
					'error'          => __( 'An error occurred. Please try again.', 'saykoai' ),
					'error_install'  => __( 'Failed to install plugin. Please try again.', 'saykoai' ),
					'error_activate' => __( 'Failed to activate plugin. Please try again.', 'saykoai' ),
				),
			)
		);
	}

	/**
	 * AJAX: install the SaykoAI Companion plugin from the configured download URL.
	 */
	public function ajax_install_plugin() {
		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_send_json_error(
				array( 'message' => __( 'You do not have permission to install plugins.', 'saykoai' ) ),
				403
			);
		}

		if ( ! check_ajax_referer( 'saykoai_plugin_installer', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'saykoai' ) ), 403 );
		}

		if ( $this->is_plugin_installed() ) {
			wp_send_json_success(
				array(
					'message'   => __( 'Plugin is already installed.', 'saykoai' ),
					'installed' => true,
				)
			);
		}

		$plugin_path = WP_PLUGIN_DIR . '/saykoai-companion/saykoai-companion.php';

		if ( file_exists( $plugin_path ) ) {
			wp_clean_plugins_cache();
			wp_send_json_success(
				array(
					'message'   => __( 'Plugin found locally.', 'saykoai' ),
					'installed' => true,
				)
			);
		}

		if ( ! function_exists( 'request_filesystem_credentials' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		if ( ! class_exists( 'Plugin_Upgrader' ) ) {
			require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		}

		if ( ! class_exists( 'WP_Ajax_Upgrader_Skin' ) ) {
			require_once ABSPATH . 'wp-admin/includes/class-wp-ajax-upgrader-skin.php';
		}

		$download_url = esc_url_raw( $this->get_download_url() );

		if ( '' === $download_url ) {
			wp_send_json_error(
				array(
					'message' => __(
						'The SaykoAI Companion plugin is not available for automatic installation. Please install it manually from the plugins directory.',
						'saykoai'
					),
				),
				404
			);
		}

		// Use WP_Ajax_Upgrader_Skin (not the default Plugin_Upgrader_Skin) because the
		// default skin echoes raw HTML/CSS feedback during install(). In an AJAX request
		// that stray output lands in the response body before wp_send_json_success() runs,
		// corrupting the JSON payload the client tries to parse - jQuery then falls into
		// the ajax `error:` callback even though the plugin was actually installed on disk,
		// which is why a first click reports failure but a second click "succeeds" (it's
		// just detecting the plugin files from the first, silently-successful install).
		$skin     = new WP_Ajax_Upgrader_Skin();
		$upgrader = new Plugin_Upgrader( $skin );

		$install_result = $upgrader->install( $download_url );

		// Belt-and-suspenders: discard any output the skin or a third-party hook may
		// still have produced, so wp_send_json_* always emits clean, parseable JSON.
		while ( ob_get_level() ) {
			ob_end_clean();
		}

		if ( is_wp_error( $install_result ) ) {
			wp_send_json_error( array( 'message' => $install_result->get_error_message() ), 500 );
		}

		if ( ! $install_result ) {
			$errors  = $skin->get_errors();
			$message = ( is_wp_error( $errors ) && $errors->has_errors() )
				? $errors->get_error_message()
				: __( 'Installation failed.', 'saykoai' );

			wp_send_json_error( array( 'message' => $message ), 500 );
		}

		wp_clean_plugins_cache();

		wp_send_json_success(
			array(
				'message'   => __( 'Plugin installed successfully.', 'saykoai' ),
				'installed' => true,
			)
		);
	}

	/**
	 * AJAX: activate the SaykoAI Companion plugin.
	 */
	public function ajax_activate_plugin() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error(
				array( 'message' => __( 'You do not have permission to activate plugins.', 'saykoai' ) ),
				403
			);
		}

		if ( ! check_ajax_referer( 'saykoai_plugin_installer', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'saykoai' ) ), 403 );
		}

		if ( ! $this->is_plugin_installed() ) {
			wp_send_json_error( array( 'message' => __( 'Plugin is not installed.', 'saykoai' ) ), 404 );
		}

		if ( saykoai_is_engine_active() ) {
			wp_send_json_success(
				array(
					'message'    => __( 'Plugin is already activated.', 'saykoai' ),
					'activated'  => true,
				)
			);
		}

		if ( ! function_exists( 'activate_plugin' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		wp_clean_plugins_cache();

		$result = activate_plugin( self::PLUGIN_SLUG );

		// Discard any stray output from third-party activation hooks before responding,
		// so a noisy dependent plugin can't corrupt this AJAX response the same way the
		// unset Plugin_Upgrader skin did for installation above.
		while ( ob_get_level() ) {
			ob_end_clean();
		}

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ), 500 );
		}

		wp_send_json_success(
			array(
				'message'   => __( 'Plugin activated successfully.', 'saykoai' ),
				'activated' => true,
			)
		);
	}

	/**
	 * AJAX: dismiss the engine notice.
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

if ( ! function_exists( 'saykoai_boot_theme_engine_installer' ) ) {
	/**
	 * Boot the theme engine installer once per request.
	 */
	function saykoai_boot_theme_engine_installer() {
		static $booted = false;

		if ( $booted ) {
			return;
		}

		$booted = true;
		new SaykoAI_Theme_Engine_Installer();
	}

	saykoai_boot_theme_engine_installer();
}