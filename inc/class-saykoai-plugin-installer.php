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
	const ORG_PLUGIN_SLUG         = 'saykoai-companion';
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
	 * Friendly message when the package is not yet on WordPress.org.
	 *
	 * @return string
	 */
	public function get_org_unavailable_message() {
		return __( 'This feature will soon be available through the official WordPress.org repository.', 'saykoai' );
	}

	/**
	 * Fetch plugin metadata from the WordPress.org plugin directory.
	 *
	 * @return object|WP_Error
	 */
	private function get_org_plugin_api_info() {
		if ( ! function_exists( 'plugins_api' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		}

		return plugins_api(
			'plugin_information',
			array(
				'slug'   => self::ORG_PLUGIN_SLUG,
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
	}

	/**
	 * Whether SaykoAI Companion is listed on WordPress.org with a download link.
	 *
	 * @return bool
	 */
	public function is_wordpress_org_available() {
		$api = $this->get_org_plugin_api_info();

		return ! is_wp_error( $api ) && ! empty( $api->download_link );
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

		$is_installed   = $this->is_plugin_installed();
		$org_available  = $this->is_wordpress_org_available();
		$action_text    = $is_installed
			? __( 'Activate SaykoAI Companion', 'saykoai' )
			: __( 'Install & Activate SaykoAI Companion', 'saykoai' );
		$action_class   = $is_installed ? 'saykoai-activate-companion' : 'saykoai-install-companion';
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
							<?php if ( $is_installed ) : ?>
								<button type="button" class="button button-primary saykoai-notice-button <?php echo esc_attr( $action_class ); ?>" data-action="activate">
									<span class="button-text"><?php echo esc_html( $action_text ); ?></span>
									<span class="button-spinner">
										<span class="spinner is-active saykoai-notice-spinner"></span>
									</span>
								</button>
							<?php elseif ( $org_available && current_user_can( 'install_plugins' ) ) : ?>
								<button type="button" class="button button-primary saykoai-notice-button <?php echo esc_attr( $action_class ); ?>" data-action="install">
									<span class="button-text"><?php echo esc_html( $action_text ); ?></span>
									<span class="button-spinner">
										<span class="spinner is-active saykoai-notice-spinner"></span>
									</span>
								</button>
							<?php else : ?>
								<p class="saykoai-notice-coming-soon"><?php echo esc_html( $this->get_org_unavailable_message() ); ?></p>
							<?php endif; ?>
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
					'coming_soon'    => $this->get_org_unavailable_message(),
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

		$api = $this->get_org_plugin_api_info();

		if ( is_wp_error( $api ) || empty( $api->download_link ) ) {
			wp_send_json_error(
				array(
					'message'      => $this->get_org_unavailable_message(),
					'coming_soon'  => true,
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

		$install_result = $upgrader->install( $api->download_link );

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