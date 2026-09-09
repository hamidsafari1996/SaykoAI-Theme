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

	const PLUGIN_SLUG             = 'saykoai-companion/saykoai-companion.php';
	const LEGACY_PLUGIN_SLUG      = 'saykoai-engine/saykoai-engine.php';
	const NOTICE_DISMISSED_OPTION = 'saykoai_engine_notice_dismissed';
	const THEME_ACTIVATED_OPTION  = 'saykoai_theme_activated';
	const HOSTED_PLUGINS_API      = 'https://saykoai.site/demo/wp-json/demo-transfer/v1/plugins';
	const DOWNLOAD_SLUGS          = array( 'saykoai-companion', 'saykoai-engine' );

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
	 * Resolves the hosted package from the demo-transfer catalog when possible,
	 * then falls back through known slugs (companion, legacy engine).
	 *
	 * @return string
	 */
	public function get_download_url() {
		$resolved = $this->resolve_download_url();

		/**
		 * Filter the SaykoAI Companion plugin download URL.
		 *
		 * @param string $url Resolved download URL.
		 */
		$url = apply_filters( 'saykoai_companion_plugin_download_url', $resolved );

		/**
		 * Back-compat filter from the SaykoAI Engine era.
		 *
		 * @param string $url Resolved download URL.
		 */
		return apply_filters( 'saykoai_engine_plugin_download_url', $url );
	}

	/**
	 * Resolve a working download URL for the companion plugin package.
	 *
	 * @return string
	 */
	private function resolve_download_url() {
		$catalog = $this->get_hosted_plugins_catalog();

		foreach ( self::DOWNLOAD_SLUGS as $slug ) {
			if ( isset( $catalog[ $slug ] ) && $this->is_plugin_package_available( $catalog[ $slug ] ) ) {
				return $catalog[ $slug ];
			}
		}

		foreach ( self::DOWNLOAD_SLUGS as $slug ) {
			$url = untrailingslashit( self::HOSTED_PLUGINS_API ) . '/' . $slug;

			if ( $this->is_plugin_package_available( $url ) ) {
				return $url;
			}
		}

		return untrailingslashit( self::HOSTED_PLUGINS_API ) . '/saykoai-companion';
	}

	/**
	 * Fetch the demo host plugin catalog (slug => download URL).
	 *
	 * @return array<string, string>
	 */
	private function get_hosted_plugins_catalog() {
		$response = wp_remote_get(
			self::HOSTED_PLUGINS_API,
			array(
				'timeout'   => 15,
				'sslverify' => false,
				'headers'   => array(
					'Accept' => 'application/json',
				),
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return array();
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $data ) ) {
			return array();
		}

		$catalog = array();

		foreach ( $data as $plugin ) {
			if ( ! is_array( $plugin ) || empty( $plugin['slug'] ) ) {
				continue;
			}

			$slug = sanitize_key( $plugin['slug'] );

			if ( ! $slug ) {
				continue;
			}

			$catalog[ $slug ] = ! empty( $plugin['download_url'] )
				? esc_url_raw( $plugin['download_url'] )
				: untrailingslashit( self::HOSTED_PLUGINS_API ) . '/' . $slug;
		}

		return $catalog;
	}

	/**
	 * Whether a remote URL serves a plugin ZIP (not a JSON error page).
	 *
	 * @param string $url Download URL.
	 * @return bool
	 */
	private function is_plugin_package_available( $url ) {
		$url = esc_url_raw( $url );

		if ( '' === $url ) {
			return false;
		}

		$response = wp_remote_get(
			$url,
			array(
				'timeout'   => 15,
				'sslverify' => false,
				'headers'   => array(
					'Range' => 'bytes=0-3',
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return false;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );

		if ( 200 !== $code && 206 !== $code ) {
			return false;
		}

		$content_type = strtolower( (string) wp_remote_retrieve_header( $response, 'content-type' ) );

		if ( false !== strpos( $content_type, 'json' ) ) {
			return false;
		}

		if ( false !== strpos( $content_type, 'zip' ) || false !== strpos( $content_type, 'octet-stream' ) ) {
			return true;
		}

		$body = wp_remote_retrieve_body( $response );

		return is_string( $body ) && 0 === strpos( $body, 'PK' );
	}

	/**
	 * Installed plugin basename (supports legacy Engine folder/slug).
	 *
	 * @return string
	 */
	public function get_plugin_basename() {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$all_plugins = get_plugins();

		foreach ( array( self::PLUGIN_SLUG, self::LEGACY_PLUGIN_SLUG ) as $slug ) {
			if ( isset( $all_plugins[ $slug ] ) ) {
				return $slug;
			}
		}

		$candidates = array(
			'saykoai-companion/saykoai-companion.php',
			'saykoai-engine/saykoai-engine.php',
			'saykoai-engine/saykoai-companion.php',
		);

		foreach ( $candidates as $relative_path ) {
			if ( file_exists( WP_PLUGIN_DIR . '/' . $relative_path ) ) {
				return $relative_path;
			}
		}

		return '';
	}

	/**
	 * Whether the plugin files exist in wp-content/plugins.
	 *
	 * @return bool
	 */
	public function is_plugin_installed() {
		return self::companion_is_installed();
	}

	/**
	 * Whether Companion plugin files exist (static check, no hooks).
	 *
	 * @return bool
	 */
	public static function companion_is_installed() {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$all_plugins = get_plugins();

		foreach ( array( self::PLUGIN_SLUG, self::LEGACY_PLUGIN_SLUG ) as $slug ) {
			if ( isset( $all_plugins[ $slug ] ) ) {
				return true;
			}
		}

		$candidates = array(
			'saykoai-companion/saykoai-companion.php',
			'saykoai-engine/saykoai-engine.php',
			'saykoai-engine/saykoai-companion.php',
		);

		foreach ( $candidates as $relative_path ) {
			if ( file_exists( WP_PLUGIN_DIR . '/' . $relative_path ) ) {
				return true;
			}
		}

		return false;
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

		if ( get_option( self::NOTICE_DISMISSED_OPTION ) ) {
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

		$this->render_install_box(
			array(
				'id'          => 'saykoai-companion-notice',
				'context'     => 'notice',
				'dismissible' => true,
			)
		);
	}

	/**
	 * Render the Companion install prompt markup.
	 *
	 * @param array<string, mixed> $args Display arguments.
	 */
	public function render_install_box( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'id'          => 'saykoai-companion-notice',
				'context'     => 'notice',
				'dismissible' => true,
			)
		);

		$is_installed = $this->is_plugin_installed();
		$action_text  = $is_installed
			? __( 'Activate SaykoAI Companion', 'saykoai' )
			: __( 'Install & Activate SaykoAI Companion', 'saykoai' );
		$action_class = $is_installed ? 'saykoai-activate-companion' : 'saykoai-install-companion';
		$notice_title = __( 'Great, and thank you for installing SaykoAI!', 'saykoai' );
		$notice_description = __( 'You’ll now have access to custom plugins, starter sites, and a page builder that lets you customize every part of your website, along with many other exciting features.', 'saykoai' );
		$logo_url     = get_parent_theme_file_uri( '/assets/images/saykologo.svg' );

		$wrapper_classes = array(
			'saykoai-companion-notice',
			'saykoai-companion-installer',
		);

		if ( 'page' === $args['context'] ) {
			$wrapper_classes[] = 'saykoai-admin-card';
		} else {
			$wrapper_classes[] = 'notice';
			$wrapper_classes[] = 'notice-warning';

			if ( ! empty( $args['dismissible'] ) ) {
				$wrapper_classes[] = 'is-dismissible';
			}
		}
		?>
		<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>" id="<?php echo esc_attr( $args['id'] ); ?>">
			<div class="saykoai-notice-content">
				<div class="saykoai-notice-icon">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'SaykoAI', 'saykoai' ); ?>" />
				</div>
				<div class="saykoai-notice-text">
					<h3 class="saykoai-notice-title"><?php echo esc_html( $notice_title ); ?></h3>
					<p class="saykoai-notice-description">
						<?php echo esc_html( $notice_description ); ?>
					</p>
					<?php if ( current_user_can( 'activate_plugins' ) || current_user_can( 'install_plugins' ) ) : ?>
						<div class="saykoai-notice-actions">
							<button type="button" class="button button-primary saykoai-notice-button <?php echo esc_attr( $action_class ); ?>" data-action="<?php echo esc_attr( $is_installed ? 'activate' : 'install' ); ?>">
								<span class="button-text"><?php echo esc_html( $action_text ); ?></span>
								<span class="button-spinner">
									<span class="spinner is-active saykoai-notice-spinner"></span>
								</span>
							</button>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( 'notice' === $args['context'] && ! empty( $args['dismissible'] ) ) : ?>
				<button type="button" class="notice-dismiss saykoai-dismiss-notice">
					<span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice.', 'saykoai' ); ?></span>
				</button>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Resolve the installer script URL, preferring built assets with a source fallback.
	 *
	 * The production ZIP ships compiled files in inc/build/. When testing from a raw
	 * checkout without running npm run build, assets/js/admin-plugin-installer.js is
	 * still bundled via .distignore rules and can be used as a fallback.
	 *
	 * @return string
	 */
	private function get_installer_script_url() {
		$candidates = array(
			'/inc/build/js/admin-plugin-installer.js',
			'/assets/js/admin-plugin-installer.js',
		);

		foreach ( $candidates as $relative_path ) {
			if ( file_exists( get_parent_theme_file_path( $relative_path ) ) ) {
				return get_parent_theme_file_uri( $relative_path );
			}
		}

		return get_parent_theme_file_uri( '/assets/js/admin-plugin-installer.js' );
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

		$this->enqueue_installer_assets();
	}

	/**
	 * Enqueue installer JavaScript and localized strings.
	 */
	public function enqueue_installer_assets() {
		wp_enqueue_script(
			'saykoai-plugin-installer',
			$this->get_installer_script_url(),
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

		$legacy_plugin_path = WP_PLUGIN_DIR . '/saykoai-engine/saykoai-engine.php';

		if ( file_exists( $legacy_plugin_path ) ) {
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

		if ( '' === $download_url || ! $this->is_plugin_package_available( $download_url ) ) {
			wp_send_json_error(
				array(
					'message' => __(
						'The SaykoAI Companion plugin package could not be downloaded. Please install it manually from the plugins directory.',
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

		if ( ! $this->is_plugin_installed() ) {
			wp_send_json_error(
				array(
					'message' => __(
						'The plugin package was downloaded but could not be recognized after installation. Please check wp-content/plugins and activate it manually.',
						'saykoai'
					),
				),
				500
			);
		}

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

		$result = activate_plugin( $this->get_plugin_basename() );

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
	 * AJAX: dismiss the companion notice.
	 */
	public function ajax_dismiss_notice() {
		if ( ! current_user_can( 'activate_plugins' ) && ! current_user_can( 'install_plugins' ) ) {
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
	 * Boot the theme companion installer once per request.
	 *
	 * @return SaykoAI_Theme_Engine_Installer|null
	 */
	function saykoai_boot_theme_engine_installer() {
		static $installer = null;

		if ( $installer instanceof SaykoAI_Theme_Engine_Installer ) {
			return $installer;
		}

		$installer = new SaykoAI_Theme_Engine_Installer();

		return $installer;
	}

	saykoai_boot_theme_engine_installer();
}