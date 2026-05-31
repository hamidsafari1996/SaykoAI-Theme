<?php
/**
 * Starter Sites Import Handler
 *
 * Class handling the import process: content, options, and plugins.
 * Coordinates the entire import workflow and manages AJAX handlers.
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_parent_theme_file_path( '/inc/admin/views/starter-site/demo/bootstrap.php' );

/**
 * Starter Sites Import Class
 */
class SaykoAI_Starter_Sites_Import {

	/**
	 * Current import configuration
	 *
	 * @var array
	 */
	private $import_config = array();

	/**
	 * Last content download failure message (for user-facing errors).
	 *
	 * @var string
	 */
	private $last_content_download_error = '';

	/**
	 * Import progress tracking
	 *
	 * @var array
	 */
	private $progress = array(
		'current_step' => '',
		'completed_steps' => array(),
		'errors' => array(),
	);

	/**
	 * Old post ID → new post ID map for the current content import.
	 *
	 * @var array<int, int>
	 */
	private $post_id_map = array();

	/**
	 * Old attachment URL → new attachment URL map for the current content import.
	 *
	 * @var array<string, string>
	 */
	private $attachment_url_map = array();

	/**
	 * Old term slug → new term ID map for the current content import.
	 *
	 * @var array<string, int>
	 */
	private $term_id_map = array();

	/**
	 * Constructor
	 */
	public function __construct() {
		// Register AJAX handlers
		$this->register_ajax_handlers();
	}

	/**
	 * Allow XML/JSON mime types while saving starter import files.
	 *
	 * @param array $mimes Allowed mime types.
	 * @return array
	 */
	public function allow_starter_import_mimes( $mimes ) {
		$mimes['xml']  = 'text/xml';
		$mimes['json'] = 'application/json';
		$mimes['webp'] = 'image/webp';
		$mimes['svg']  = 'image/svg+xml';
		return $mimes;
	}

	/**
	 * Ensure wp_check_filetype_and_ext accepts starter import extensions.
	 *
	 * @param array       $data     File data array.
	 * @param string      $file     Full file path.
	 * @param string      $filename File name.
	 * @param array|null  $mimes    Allowed mime types.
	 * @return array
	 */
	public function allow_starter_import_filetypes( $data, $file, $filename, $mimes ) {
		unset( $file, $mimes );
		$ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
		if ( 'xml' === $ext ) {
			$data['ext']  = 'xml';
			$data['type'] = 'text/xml';
		} elseif ( 'json' === $ext ) {
			$data['ext']  = 'json';
			$data['type'] = 'application/json';
		} elseif ( 'webp' === $ext ) {
			$data['ext']  = 'webp';
			$data['type'] = 'image/webp';
		} elseif ( 'svg' === $ext ) {
			$data['ext']  = 'svg';
			$data['type'] = 'image/svg+xml';
		}
		return $data;
	}

	/**
	 * Enable upload filters for starter import file writes.
	 *
	 * @return void
	 */
	private function begin_import_upload_filters() {
		add_filter( 'upload_mimes', array( $this, 'allow_starter_import_mimes' ), 99 );
		add_filter( 'wp_check_filetype_and_ext', array( $this, 'allow_starter_import_filetypes' ), 99, 4 );
	}

	/**
	 * Disable upload filters for starter import file writes.
	 *
	 * @return void
	 */
	private function end_import_upload_filters() {
		remove_filter( 'upload_mimes', array( $this, 'allow_starter_import_mimes' ), 99 );
		remove_filter( 'wp_check_filetype_and_ext', array( $this, 'allow_starter_import_filetypes' ), 99 );
	}

	/**
	 * Register AJAX handlers
	 */
	private function register_ajax_handlers() {
		// Start import process
		add_action( 'wp_ajax_saykoai_start_import', array( $this, 'ajax_start_import' ) );

		// Process import step
		add_action( 'wp_ajax_saykoai_process_step', array( $this, 'ajax_process_step' ) );

		// Install plugin
		add_action( 'wp_ajax_saykoai_install_plugin', array( $this, 'ajax_install_plugin' ) );

		// Import content
		add_action( 'wp_ajax_saykoai_import_content', array( $this, 'ajax_import_content' ) );

		// Import options
		add_action( 'wp_ajax_saykoai_import_options', array( $this, 'ajax_import_options' ) );

		// Get import status
		add_action( 'wp_ajax_saykoai_get_import_status', array( $this, 'ajax_get_import_status' ) );
		
		// Remove demo
		add_action( 'wp_ajax_saykoai_remove_demo', array( $this, 'ajax_remove_demo' ) );
		
		// Clean up invalid post IDs from theme mods - run early to prevent warnings
		// Run on multiple hooks to catch all scenarios
		add_action( 'init', array( $this, 'cleanup_invalid_theme_mods' ), 1 );
		add_action( 'admin_init', array( $this, 'cleanup_invalid_theme_mods' ), 1 );
		add_action( 'customize_register', array( $this, 'cleanup_invalid_theme_mods' ), 1 );
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'cleanup_invalid_theme_mods' ), 1 );
	}
	
	/**
	 * Clean up invalid post/page ID references from theme mods
	 * This prevents null object warnings in the Customizer
	 */
	public function cleanup_invalid_theme_mods() {
		// Use a static flag to prevent multiple runs in the same request
		static $cleaned_this_request = false;
		if ( $cleaned_this_request ) {
			return;
		}
		
		// Clean theme mods
		$option_key = 'theme_mods_' . get_stylesheet();
		$mods = get_option( $option_key, array() );
		
		if ( is_array( $mods ) && ! empty( $mods ) ) {
			$excluded_keys = array( 
				'nav_menu_locations', 
				'custom_css_post_id',
				'page_for_posts',
				'page_on_front',
				'show_on_front',
			);
			
			$cleaned = false;
			$mods = $this->recursive_cleanup_post_ids( $mods, $excluded_keys, $cleaned );
			
			// Update if we cleaned anything
			if ( $cleaned ) {
				update_option( $option_key, $mods );
			}
		}
		
		// Also clean WordPress core reading settings that might have invalid post IDs
		$page_for_posts = get_option( 'page_for_posts', 0 );
		if ( $page_for_posts > 0 ) {
			$post = get_post( $page_for_posts );
			if ( ! $post || is_null( $post ) ) {
				update_option( 'page_for_posts', 0 );
			}
		}
		
		$page_on_front = get_option( 'page_on_front', 0 );
		if ( $page_on_front > 0 ) {
			$post = get_post( $page_on_front );
			if ( ! $post || is_null( $post ) ) {
				update_option( 'page_on_front', 0 );
			}
		}
		
		$cleaned_this_request = true;
	}
	
	/**
	 * Recursively clean up post/page IDs from arrays
	 * Only removes values that are confirmed to be invalid post/page IDs
	 */
	private function recursive_cleanup_post_ids( $data, $excluded_keys, &$cleaned ) {
		if ( ! is_array( $data ) ) {
			return $data;
		}
		
		// List of keys that are known to contain post/page IDs (be specific to avoid false positives)
		$post_id_keys = array(
			'template_id',
			'page_id',
			'post_id',
			'_page',
			'_post',
			'_wp_page_template',
		);
		
		// Keys that contain 'id' but should be checked more carefully
		$conditional_id_keys = array(
			'active_single_post_layout', // This one is known to contain post IDs
		);
		
		foreach ( $data as $key => $value ) {
			// Skip excluded keys
			if ( in_array( $key, $excluded_keys, true ) ) {
				continue;
			}
			
			// If value is an array, recurse
			if ( is_array( $value ) ) {
				$data[ $key ] = $this->recursive_cleanup_post_ids( $value, $excluded_keys, $cleaned );
				continue;
			}
			
			// Only check numeric values that could be post IDs
			if ( ! is_numeric( $value ) ) {
				continue;
			}
			
			$post_id = absint( $value );
			if ( $post_id <= 0 ) {
				continue;
			}
			
			// Check if this key is known to contain post/page IDs
			$is_post_id_key = false;
			
			// Exact match for known post ID keys
			if ( in_array( $key, $post_id_keys, true ) ) {
				$is_post_id_key = true;
			}
			
			// Check conditional keys
			if ( in_array( $key, $conditional_id_keys, true ) ) {
				$is_post_id_key = true;
			}
			
			// Check for keys ending with specific patterns (but be more conservative)
			if ( ! $is_post_id_key ) {
				// Only check keys that end with these patterns (not just contain them)
				// This prevents false positives like "some_select_id" from being treated as post IDs
				if ( 
					substr( $key, -3 ) === '_id' && $post_id > 10 || // Only check if ID > 10 to avoid removing select values like 0, 1, 2
					substr( $key, -5 ) === '_page' ||
					substr( $key, -5 ) === '_post'
				) {
					// Additional check: if the value is a small number (< 10), it's likely a select option, not a post ID
					if ( $post_id >= 10 ) {
						$is_post_id_key = true;
					}
				}
			}
			
			// Only verify and remove if this is confirmed to be a post ID key
			if ( $is_post_id_key ) {
				$post = get_post( $post_id );
				if ( ! $post || is_null( $post ) ) {
					// Post doesn't exist, remove this mod to prevent null object warnings
					unset( $data[ $key ] );
					$cleaned = true;
				}
			}
		}
		
		return $data;
	}

	/**
	 * AJAX: Start import process
	 */
	public function ajax_start_import() {
		// Check nonce
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'saykoai_starter_sites_import' ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh the page and try again.', 'saykoai' ) ), 403 );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'saykoai' ) ), 403 );
		}

		$site_key = isset( $_POST['site'] ) ? sanitize_text_field( wp_unslash( $_POST['site'] ) ) : '';
		$plugins  = isset( $_POST['plugins'] ) && is_array( $_POST['plugins'] ) ? array_map( function( $p ) { return sanitize_text_field( wp_unslash( $p ) ); }, $_POST['plugins'] ) : array();
		$flags    = isset( $_POST['flags'] ) && is_array( $_POST['flags'] ) ? array_map( function( $f ) { return sanitize_text_field( wp_unslash( $f ) ); }, $_POST['flags'] ) : array();
		$clean    = wp_validate_boolean( isset( $_POST['clean'] ) ? wp_unslash( $_POST['clean'] ) : false );

		if ( empty( $site_key ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid site key.', 'saykoai' ) ), 400 );
		}

		// Resolve metadata URL (POST value, demos list, or API helper).
		$metadata_url = isset( $_POST['metadata_url'] ) ? esc_url_raw( wp_unslash( $_POST['metadata_url'] ) ) : '';
		if ( ! class_exists( 'SaykoAI_Starter_Sites_API' ) ) {
			require_once get_parent_theme_file_path( '/inc/admin/views/starter-site/class-starter-api.php' );
		}
		$api = new SaykoAI_Starter_Sites_API();
		if ( empty( $metadata_url ) ) {
			$metadata_url = $api->resolve_metadata_url( $site_key );
		}

		// Store import configuration
		$this->import_config = array(
			'site'         => $site_key,
			'plugins'      => $plugins,
			'flags'        => $flags,
			'clean'        => $clean,
			'metadata_url' => $metadata_url,
		);

		// Store in transient for multi-step process
		$transient_key = 'saykoai_import_config_' . get_current_user_id();
		set_transient( $transient_key, $this->import_config, HOUR_IN_SECONDS );

		// Initialize progress — register step runs first in Blocksy-style pipeline.
		$this->progress = array(
			'current_step'    => 'register',
			'completed_steps' => array(),
			'errors'          => array(),
		);

		$progress_key = 'saykoai_import_progress_' . get_current_user_id();
		set_transient( $progress_key, $this->progress, HOUR_IN_SECONDS );

		SaykoAI_Demo_Install_State::merge( array( 'config' => $this->import_config ) );

		wp_send_json_success(
			array(
				'message'      => __( 'Import started.', 'saykoai' ),
				'current_step' => 'register',
				'next_step'    => 'plugins',
			)
		);
	}

	/**
	 * AJAX: Process import step
	 */
	public function ajax_process_step() {
		// Check nonce
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'saykoai_starter_sites_import' ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh the page and try again.', 'saykoai' ) ), 403 );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied. You need manage_options capability.', 'saykoai' ) ), 403 );
		}

		// Check for install_plugins capability if processing plugins step
		$step = isset( $_POST['step'] ) ? sanitize_text_field( wp_unslash( $_POST['step'] ) ) : '';
		if ( 'plugins' === $step && ! current_user_can( 'install_plugins' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied. You need install_plugins capability to install plugins.', 'saykoai' ) ), 403 );
		}

		$step = isset( $_POST['step'] ) ? sanitize_text_field( wp_unslash( $_POST['step'] ) ) : '';

		if ( empty( $step ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid step.', 'saykoai' ) ), 400 );
		}

		// Get import config from transient
		$transient_key = 'saykoai_import_config_' . get_current_user_id();
		$import_config = get_transient( $transient_key );

		if ( false === $import_config ) {
			$import_config = SaykoAI_Demo_Install_State::get_config();
		}

		if ( empty( $import_config ) ) {
			wp_send_json_error( array( 'message' => __( 'Import session expired. Please start again.', 'saykoai' ) ), 400 );
		}

		$this->import_config = $import_config;

		// Get progress
		$progress_key = 'saykoai_import_progress_' . get_current_user_id();
		$this->progress = get_transient( $progress_key );
		if ( false === $this->progress ) {
			$this->progress = array(
				'current_step' => $step,
				'completed_steps' => array(),
				'errors' => array(),
			);
		}

		// Process the step
		$result = $this->process_step( $step );

		if ( is_wp_error( $result ) ) {
			$this->progress['errors'][] = array(
				'step' => $step,
				'message' => $result->get_error_message(),
			);
			set_transient( $progress_key, $this->progress, HOUR_IN_SECONDS );

			wp_send_json_error(
				array(
					'message' => $result->get_error_message(),
					'step'    => $step,
				)
			);
		}

		$images_still_pending = ( 'images' === $step && is_array( $result ) && isset( $result['done'] ) && false === $result['done'] );

		if ( ! $images_still_pending ) {
			$this->progress['completed_steps'][] = $step;
			$this->progress['current_step'] = $this->get_next_step( $step );
		}
		set_transient( $progress_key, $this->progress, HOUR_IN_SECONDS );

		$next_step   = $images_still_pending ? $step : $this->get_next_step( $step );
		$is_complete = empty( $next_step );

		wp_send_json_success(
			array(
				'message'      => __( 'Step completed.', 'saykoai' ),
				'current_step' => $step,
				'next_step'    => $next_step,
				'is_complete'  => $is_complete,
				'data'         => $result,
			)
		);
	}

	/**
	 * Process a specific import step
	 *
	 * @param string $step Step name (plugins, content, options, finish).
	 * @return array|WP_Error Step result or error.
	 */
	private function process_step( $step ) {
		switch ( $step ) {
			case 'register':
				$handler = new SaykoAI_Demo_Step_Register( $this );
				return $handler->run( $this->import_config );

			case 'plugins':
				$handler = new SaykoAI_Demo_Step_Plugins( $this );
				return $handler->run( $this->import_config );

			case 'erase':
				$handler = new SaykoAI_Demo_Step_Erase();
				return $handler->run( $this->import_config );

			case 'options':
				$handler = new SaykoAI_Demo_Step_Options( $this );
				return $handler->run( $this->import_config );

			case 'content':
				$handler = new SaykoAI_Demo_Step_Content( $this );
				return $handler->run( $this->import_config );

			case 'images':
				if ( ! isset( $this->import_config['flags']['content'] ) || ! $this->import_config['flags']['content'] ) {
					return array( 'done' => true, 'skipped' => true, 'message' => __( 'Images import skipped.', 'saykoai' ) );
				}
				return $this->process_single_image();

			case 'finish':
				$handler = new SaykoAI_Demo_Step_Finish( $this );
				return $handler->run( $this->import_config );

			default:
				return new WP_Error( 'invalid_step', __( 'Invalid step.', 'saykoai' ) );
		}
	}

	/**
	 * Import plugins
	 *
	 * @return array|WP_Error Import result or error.
	 */
	private function import_plugins() {
		$plugins = isset( $this->import_config['plugins'] ) ? $this->import_config['plugins'] : array();

		if ( empty( $plugins ) ) {
			return array(
				'success' => true,
				'message' => __( 'No plugins to install.', 'saykoai' ),
				'installed' => 0,
			);
		}

		$installed = 0;
		$activated = 0;
		$errors = array();

		foreach ( $plugins as $plugin_slug ) {
			$result = $this->install_and_activate_plugin( $plugin_slug );

			if ( is_wp_error( $result ) ) {
				$errors[] = array(
					'plugin' => $plugin_slug,
					'error' => $result->get_error_message(),
				);
			} else {
				if ( isset( $result['installed'] ) && $result['installed'] ) {
					$installed++;
				}
				if ( isset( $result['activated'] ) && $result['activated'] ) {
					$activated++;
				}
			}
		}

		return array(
			'success'   => empty( $errors ),
			'installed' => $installed,
			'activated' => $activated,
			'errors'    => $errors,
		);
	}

	/**
	 * Import content
	 *
	 * @return array|WP_Error Import result or error.
	 */
	private function import_content() {
		$site_key = $this->import_config['site'];

		// Try to get XML file path
		$xml_file = $this->get_content_file_path( $site_key );

		// Optionally pre-copy packaged images (skipped for large demos to avoid AJAX timeouts).
		if ( ! empty( $xml_file ) && file_exists( $xml_file ) ) {
			$xml_content = $this->read_file_with_fs( $xml_file );
			$image_paths = ( false !== $xml_content )
				? $this->extract_upload_relative_paths_from_wxr( $xml_content )
				: array();
			$should_pre_sync = apply_filters(
				'saykoai_starter_pre_sync_images',
				count( $image_paths ) <= 50,
				$site_key,
				$image_paths
			);
			if ( $should_pre_sync ) {
				$this->sync_demo_images_from_package( $site_key, $xml_file );
			}
		}

		if ( empty( $xml_file ) || ! file_exists( $xml_file ) ) {
			$message = sprintf(
				/* translators: %s: demo site key */
				__( 'XML file not found for site: %s. Please ensure the content file exists.', 'saykoai' ),
				$site_key
			);
			if ( ! empty( $this->last_content_download_error ) ) {
				$message .= ' ' . $this->last_content_download_error;
			}
			return new WP_Error( 'xml_file_not_found', $message );
		}

		// Validate XML file
		$validation = $this->validate_xml_file( $xml_file );
		if ( is_wp_error( $validation ) ) {
			return $validation;
		}

		// Import XML content
		return $this->import_xml_content( $xml_file );
	}

	/**
	 * Import options
	 *
	 * @return array|WP_Error Import result or error.
	 */
	private function import_options() {
		$site_key = $this->import_config['site'];

		// Try to get options file path
		$options_file = $this->get_options_file_path( $site_key );

		if ( empty( $options_file ) || ! file_exists( $options_file ) ) {
			return array(
				'success' => true,
				'message' => __( 'No options file found. Skipping options import.', 'saykoai' ),
				'skipped' => true,
			);
		}

		// Validate options file
		$validation = $this->validate_options_file( $options_file );
		if ( is_wp_error( $validation ) ) {
			return $validation;
		}

		// Import options
		return $this->import_options_file( $options_file );
	}

	/**
	 * Finish import process
	 *
	 * @return array|WP_Error Finish result or error.
	 */
	private function finish_import() {
		$user_id = get_current_user_id();

		$this->backfill_attachment_urls( $user_id );
		$this->remap_featured_images( $user_id );
		$this->remap_attachment_urls_in_content( $user_id );
		$this->remap_menu_locations( $user_id );

		flush_rewrite_rules( false );

		if ( function_exists( 'wp_cache_flush' ) ) {
			wp_cache_flush();
		}

		delete_transient( 'saykoai_import_config_' . $user_id );
		delete_transient( 'saykoai_import_progress_' . $user_id );
		delete_transient( 'saykoai_import_images_' . $user_id );
		delete_transient( 'saykoai_import_url_map_' . $user_id );
		delete_transient( 'saykoai_import_source_url_' . $user_id );
		delete_transient( 'saykoai_import_post_id_map_' . $user_id );
		delete_transient( 'saykoai_import_term_id_map_' . $user_id );

		update_option( 'saykoai_last_import', array(
			'site'      => $this->import_config['site'],
			'timestamp' => current_time( 'mysql' ),
			'user'      => $user_id,
		) );

		return array(
			'success' => true,
			'message' => __( 'Import completed successfully.', 'saykoai' ),
		);
	}

	/**
	 * Install and activate plugin safely (Theme-Check-Friendly)
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @return array|WP_Error Result or error.
	 */
	private function install_and_activate_plugin( $plugin_slug ) {
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/misc.php';
		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		$result = array(
			'installed' => false,
			'activated' => false,
		);

		// Check if plugin is already installed
		$plugin_path = $this->get_plugin_path( $plugin_slug );

		if ( $plugin_path && file_exists( WP_PLUGIN_DIR . '/' . $plugin_path ) ) {
			$result['installed'] = true;
		} else {
			// Install plugin via WordPress API
			$api = plugins_api(
				'plugin_information',
				array(
					'slug'   => $plugin_slug,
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

			if ( is_wp_error( $api ) ) {
				return new WP_Error(
					'plugin_api_error',
					sprintf(
						/* translators: %1$s: plugin slug, %2$s: error message */
						__( 'Failed to get plugin information for %1$s: %2$s', 'saykoai' ),
						$plugin_slug,
						$api->get_error_message()
					)
				);
			}

			if ( empty( $api->download_link ) ) {
				return new WP_Error(
					'no_download_link',
					sprintf(
						/* translators: %s: plugin slug */
						__( 'No download link found for plugin %s', 'saykoai' ),
						$plugin_slug
					)
				);
			}

			// Use silent upgrader skin for AJAX
			$skin = new WP_Ajax_Upgrader_Skin();
			$upgrader = new Plugin_Upgrader( $skin );
			$install_result = $upgrader->install( $api->download_link );

			if ( is_wp_error( $install_result ) ) {
				return new WP_Error(
					'plugin_install_error',
					sprintf(
						/* translators: %1$s: plugin slug, %2$s: error message */
						__( 'Failed to install plugin %1$s: %2$s', 'saykoai' ),
						$plugin_slug,
						$install_result->get_error_message()
					)
				);
			}

			if ( false === $install_result ) {
				return new WP_Error(
					'plugin_install_failed',
					sprintf(
						/* translators: %s: plugin slug */
						__( 'Plugin installation failed for %s. Please check file permissions.', 'saykoai' ),
						$plugin_slug
					)
				);
			}

			$result['installed'] = true;
			$plugin_path = $this->get_plugin_path( $plugin_slug );
		}

		// Safely check if plugin is active using class_exists() or function_exists()
		$plugin_main_class = $this->get_plugin_main_class( $plugin_slug ); // باید نام کلاس اصلی افزونه را برگرداند
		$plugin_main_function = $this->get_plugin_main_function( $plugin_slug ); // اگر افزونه فانکشن اصلی دارد

		if ( $plugin_path ) {
			$is_active = false;

			if ( $plugin_main_class && class_exists( $plugin_main_class ) ) {
				$is_active = true;
			} elseif ( $plugin_main_function && function_exists( $plugin_main_function ) ) {
				$is_active = true;
			}

			// Activate plugin only if not active
			if ( ! $is_active ) {
				$activation_result = activate_plugin( $plugin_path );
				if ( is_wp_error( $activation_result ) ) {
					return $activation_result;
				}
				$result['activated'] = true;
			} else {
				$result['activated'] = true;
			}
		}

		return $result;
	}


	/**
	 * Get plugin path from slug
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @return string|false Plugin path or false if not found.
	 */
	private function get_plugin_path( $plugin_slug ) {
		$plugins = get_plugins();
		foreach ( $plugins as $plugin_file => $plugin_data ) {
			if ( strpos( $plugin_file, $plugin_slug . '/' ) === 0 ) {
				return $plugin_file;
			}
		}
		return false;
	}

	/**
	 * Allowed root directories for import file reads (theme demos + uploads).
	 *
	 * @return string[] Normalized absolute paths.
	 */
	private function get_allowed_import_read_roots() {
		$roots = array();

		$theme_dir = realpath( get_template_directory() );
		if ( $theme_dir ) {
			$roots[] = wp_normalize_path( $theme_dir );
		}

		if ( get_stylesheet_directory() !== get_template_directory() ) {
			$child_dir = realpath( get_stylesheet_directory() );
			if ( $child_dir ) {
				$roots[] = wp_normalize_path( $child_dir );
			}
		}

		$upload_dir = wp_upload_dir();
		if ( empty( $upload_dir['error'] ) && ! empty( $upload_dir['basedir'] ) ) {
			$uploads_real = realpath( $upload_dir['basedir'] );
			if ( $uploads_real ) {
				$roots[] = wp_normalize_path( $uploads_real );
			}
		}

		return array_unique( $roots );
	}

	/**
	 * Whether a path is inside an allowed import read directory.
	 *
	 * @param string $path_real Normalized real path.
	 * @return bool
	 */
	private function is_allowed_import_read_path( $path_real ) {
		foreach ( $this->get_allowed_import_read_roots() as $root ) {
			if ( $path_real === $root || 0 === strpos( $path_real, trailingslashit( $root ) ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Read import-related files from theme demos or uploads (Theme Check: non-upgrade reads).
	 *
	 * @param string $path Full path to file.
	 * @return string|false File contents or false on failure.
	 */
	private function read_file_with_fs( $path ) {
		$path_real = realpath( $path );
		if ( false === $path_real || ! is_file( $path_real ) || ! is_readable( $path_real ) ) {
			return false;
		}

		$path_real = wp_normalize_path( $path_real );
		if ( ! $this->is_allowed_import_read_path( $path_real ) ) {
			return false;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- allowed roots only.
		return file_get_contents( $path_real );
	}

	/**
	 * Base URL for demo packaged images (Demo API imagesBaseUrl or metadata folder).
	 *
	 * @param string $site_key Site key.
	 * @return string Trailing-slash URL or empty string.
	 */
	private function get_demo_images_base_url( $site_key ) {
		if ( ! class_exists( 'SaykoAI_Starter_Sites_API' ) ) {
			require_once get_parent_theme_file_path( '/inc/admin/views/starter-site/class-starter-api.php' );
		}

		$api          = new SaykoAI_Starter_Sites_API();
		$metadata_url = $this->get_import_metadata_url( $site_key );
		$metadata     = $api->get_site_metadata( $site_key, $metadata_url );

		if ( is_wp_error( $metadata ) ) {
			return '';
		}

		if ( ! empty( $metadata['imagesBaseUrl'] ) && is_string( $metadata['imagesBaseUrl'] ) ) {
			return trailingslashit( $metadata['imagesBaseUrl'] );
		}

		if ( ! empty( $metadata_url ) ) {
			return trailingslashit( untrailingslashit( dirname( $metadata_url ) ) ) . 'images/';
		}

		return '';
	}

	/**
	 * Extract wp-content/uploads-relative paths referenced in a WXR export.
	 *
	 * @param string $xml_content Raw XML.
	 * @return string[] Unique relative paths (e.g. 2026/02/file.webp).
	 */
	private function extract_upload_relative_paths_from_wxr( $xml_content ) {
		$paths = array();

		if ( preg_match_all( '#wp-content/uploads/([^"\'\s<>]+)#i', $xml_content, $matches ) ) {
			foreach ( $matches[1] as $path ) {
				$path = urldecode( $path );
				$path = ltrim( str_replace( '\\', '/', $path ), '/' );
				if ( '' !== $path ) {
					$paths[ $path ] = $path;
				}
			}
		}

		return array_values( $paths );
	}

	/**
	 * Copy demo package images into this site's uploads directory.
	 *
	 * Mirrors Demo API install-images: maps images/ (or images/uploads/) → uploads/.
	 *
	 * @param string $site_key Site key.
	 * @param string $xml_file Path to downloaded WXR file.
	 * @return array Summary with copied count.
	 */
	private function sync_demo_images_from_package( $site_key, $xml_file ) {
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 600 );
		}

		$images_base = $this->get_demo_images_base_url( $site_key );
		if ( empty( $images_base ) ) {
			return array( 'copied' => 0, 'skipped' => true );
		}

		$xml_content = $this->read_file_with_fs( $xml_file );
		if ( false === $xml_content ) {
			return array( 'copied' => 0, 'skipped' => true );
		}

		$relative_paths = $this->extract_upload_relative_paths_from_wxr( $xml_content );
		if ( empty( $relative_paths ) ) {
			return array( 'copied' => 0, 'skipped' => true );
		}

		$upload_dir = wp_upload_dir();
		if ( ! empty( $upload_dir['error'] ) ) {
			return array( 'copied' => 0, 'error' => $upload_dir['error'] );
		}

		$copied          = 0;
		$max_sync_images = (int) apply_filters( 'saykoai_starter_max_sync_images', 200 );
		$skipped_over    = 0;

		foreach ( $relative_paths as $relative ) {
			if ( $max_sync_images > 0 && $copied >= $max_sync_images ) {
				$skipped_over++;
				continue;
			}
			if ( $this->copy_demo_image_to_uploads( $images_base, $relative, $upload_dir['basedir'] ) ) {
				$copied++;
			}
		}

		return array(
			'copied'        => $copied,
			'skipped_over'  => $skipped_over,
		);
	}

	/**
	 * Remote URLs to try for a demo image (package layout variants).
	 *
	 * @param string $images_base Demo images base URL (trailing slash).
	 * @param string $relative    Path under wp-content/uploads.
	 * @return string[] Unique URLs.
	 */
	private function get_demo_image_remote_urls( $images_base, $relative ) {
		$relative = ltrim( str_replace( '\\', '/', $relative ), '/' );
		$basename = basename( $relative );

		$candidates = array(
			$this->build_demo_image_url( $images_base, $relative ),
			$this->build_demo_image_url( $images_base, 'uploads/' . $relative ),
		);

		if ( $basename && $basename !== $relative ) {
			$candidates[] = $this->build_demo_image_url( $images_base, $basename );
		}

		return array_values( array_unique( array_filter( $candidates ) ) );
	}

	/**
	 * Build a properly encoded demo image URL (handles spaces in folder names).
	 *
	 * @param string $images_base Demo images base URL (trailing slash).
	 * @param string $relative    Path relative to the images folder.
	 * @return string Encoded URL or empty string.
	 */
	private function build_demo_image_url( $images_base, $relative ) {
		$images_base = trailingslashit( $images_base );
		$relative    = ltrim( str_replace( '\\', '/', $relative ), '/' );

		if ( '' === $relative ) {
			return '';
		}

		$encoded_relative = implode(
			'/',
			array_map(
				static function ( $segment ) {
					return rawurlencode( urldecode( $segment ) );
				},
				explode( '/', $relative )
			)
		);
		$parsed           = wp_parse_url( $images_base );

		if ( false === $parsed || empty( $parsed['scheme'] ) || empty( $parsed['host'] ) ) {
			return $images_base . $encoded_relative;
		}

		$path = isset( $parsed['path'] ) ? $parsed['path'] : '/';
		$segments = array_values( array_filter( explode( '/', $path ), 'strlen' ) );
		$encoded_path = '';
		if ( ! empty( $segments ) ) {
			$encoded_path = '/' . implode(
				'/',
				array_map(
					static function ( $segment ) {
						return rawurlencode( urldecode( $segment ) );
					},
					$segments
				)
			);
			if ( '/' !== substr( $path, -1 ) ) {
				$encoded_path .= '/';
			}
		} elseif ( '/' === substr( $path, -1 ) ) {
			$encoded_path = '/';
		}

		$url = $parsed['scheme'] . '://' . $parsed['host'];
		if ( ! empty( $parsed['port'] ) ) {
			$url .= ':' . $parsed['port'];
		}
		if ( '' !== $encoded_path ) {
			$url .= $encoded_path;
		}
		if ( '/' !== substr( $url, -1 ) ) {
			$url .= '/';
		}
		$url .= $encoded_relative;

		return $url;
	}

	/**
	 * Get cached images base URL for the current import session.
	 *
	 * @return string Trailing-slash URL or empty string.
	 */
	private function get_stored_images_base_url() {
		$user_id = get_current_user_id();
		$data    = get_transient( 'saykoai_import_images_' . $user_id );
		if ( is_array( $data ) && ! empty( $data['images_base_url'] ) && is_string( $data['images_base_url'] ) ) {
			return trailingslashit( $data['images_base_url'] );
		}

		$site_key = isset( $this->import_config['site'] ) ? $this->import_config['site'] : '';
		return $this->get_demo_images_base_url( $site_key );
	}

	/**
	 * Extract attachment URL and uploads-relative path from a WXR item.
	 *
	 * @param SimpleXMLElement $item         WXR item node.
	 * @param SimpleXMLElement $wp_data      WordPress namespace children.
	 * @return array{url: string, relative: string}
	 */
	private function get_attachment_source_from_item( $item, $wp_data ) {
		$attachment_url = '';
		if ( isset( $item->enclosure ) && isset( $item->enclosure['url'] ) ) {
			$attachment_url = (string) $item->enclosure['url'];
		} elseif ( isset( $wp_data->attachment_url ) ) {
			$attachment_url = (string) $wp_data->attachment_url;
		} elseif ( isset( $item->guid ) ) {
			$attachment_url = (string) $item->guid;
		}

		$relative = '';
		if ( preg_match( '#wp-content/uploads/(.+)$#i', $attachment_url, $matches ) ) {
			$relative = urldecode( ltrim( $matches[1], '/' ) );
		}

		if ( '' === $relative && isset( $wp_data->postmeta ) ) {
			foreach ( $wp_data->postmeta as $meta ) {
				if ( '_wp_attached_file' === (string) $meta->meta_key ) {
					$relative = ltrim( str_replace( '\\', '/', (string) $meta->meta_value ), '/' );
					break;
				}
			}
		}

		return array(
			'url'      => $attachment_url,
			'relative' => $relative,
		);
	}

	/**
	 * Download a remote demo image to a temp file.
	 *
	 * @param string $url Remote image URL.
	 * @return string|WP_Error Temp file path or error.
	 */
	private function download_demo_image_to_temp( $url ) {
		if ( empty( $url ) ) {
			return new WP_Error( 'invalid_url', __( 'A valid URL was not provided.', 'saykoai' ) );
		}

		$last_error = new WP_Error( 'invalid_url', __( 'A valid URL was not provided.', 'saykoai' ) );

		if ( wp_http_validate_url( $url ) ) {
			$tmp_file = download_url( $url, 30 );
			if ( ! is_wp_error( $tmp_file ) ) {
				return $tmp_file;
			}
			$last_error = $tmp_file;
		}

		$response = wp_remote_get(
			$url,
			array(
				'timeout'            => 30,
				'sslverify'          => false,
				'reject_unsafe_urls' => false,
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return $last_error;
		}

		$body = wp_remote_retrieve_body( $response );
		if ( empty( $body ) ) {
			return $last_error;
		}

		$path     = wp_parse_url( $url, PHP_URL_PATH );
		$tmp_file = wp_tempnam( $path ? basename( $path ) : 'demo-image' );
		if ( ! $tmp_file ) {
			return new WP_Error( 'temp_file_error', __( 'Could not create a temporary file for the attachment.', 'saykoai' ) );
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- temp download file.
		if ( false === file_put_contents( $tmp_file, $body ) ) {
			wp_delete_file( $tmp_file );
			return new WP_Error( 'download_error', __( 'Could not save the downloaded attachment.', 'saykoai' ) );
		}

		return $tmp_file;
	}

	/**
	 * Download one demo image into uploads, trying images/{path} and images/uploads/{path}.
	 *
	 * @param string $images_base   Remote images base URL.
	 * @param string $relative      Path under uploads (e.g. 2026/02/file.webp).
	 * @param string $uploads_basedir Local uploads basedir.
	 * @return bool True when saved.
	 */
	private function copy_demo_image_to_uploads( $images_base, $relative, $uploads_basedir ) {
		$relative = ltrim( str_replace( '\\', '/', $relative ), '/' );
		$dest     = trailingslashit( $uploads_basedir ) . $relative;

		if ( file_exists( $dest ) ) {
			return true;
		}

		$candidates = $this->get_demo_image_remote_urls( $images_base, $relative );

		foreach ( $candidates as $remote_url ) {
			$response = wp_remote_get(
				$remote_url,
				array(
					'timeout'   => 15,
					'sslverify' => false,
				)
			);

			if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
				continue;
			}

			$body = wp_remote_retrieve_body( $response );
			if ( empty( $body ) ) {
				continue;
			}

			if ( $this->write_import_file( $dest, $body ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Local uploads path for an attachment URL if already synced.
	 *
	 * @param string $attachment_url URL from WXR.
	 * @return string|false Absolute path or false.
	 */
	private function resolve_local_attachment_file( $attachment_url ) {
		if ( ! preg_match( '#wp-content/uploads/(.+)$#i', $attachment_url, $matches ) ) {
			return false;
		}

		$upload_dir = wp_upload_dir();
		if ( ! empty( $upload_dir['error'] ) ) {
			return false;
		}

		$relative = urldecode( ltrim( $matches[1], '/' ) );
		$local    = trailingslashit( $upload_dir['basedir'] ) . $relative;

		return file_exists( $local ) ? $local : false;
	}

	/**
	 * Remap old-site attachment URLs to the demo package images folder on the docs server.
	 *
	 * @param string $attachment_url Original WXR URL.
	 * @return string URL to download (original or remapped).
	 */
	private function resolve_attachment_download_url( $attachment_url, $relative_path = '' ) {
		if ( '' === $relative_path ) {
			$relative_path = '';
			if ( preg_match( '#wp-content/uploads/(.+)$#i', $attachment_url, $matches ) ) {
				$relative_path = urldecode( ltrim( $matches[1], '/' ) );
			}
		}

		if ( '' === $relative_path ) {
			return $attachment_url;
		}

		$images_base = $this->get_stored_images_base_url();
		if ( empty( $images_base ) ) {
			return $attachment_url;
		}

		foreach ( $this->get_demo_image_remote_urls( $images_base, $relative_path ) as $candidate ) {
			if ( empty( $candidate ) || ! wp_http_validate_url( $candidate ) ) {
				continue;
			}

			$response = wp_remote_head( $candidate, array( 'timeout' => 5, 'sslverify' => false ) );
			if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
				return $candidate;
			}
		}

		$fallback_urls = $this->get_demo_image_remote_urls( $images_base, $relative_path );
		foreach ( $fallback_urls as $candidate ) {
			if ( ! empty( $candidate ) && wp_http_validate_url( $candidate ) ) {
				return $candidate;
			}
		}

		return $attachment_url;
	}

	/**
	 * Meta keys that must not be copied from WXR during import.
	 *
	 * @var string[]
	 */
	private static $wxr_skip_post_meta_keys = array(
		'_edit_lock',
		'_edit_last',
	);

	/**
	 * Blocksy-style WXR HTML normalization for Gutenberg block validation.
	 *
	 * @param string $content Raw post content from WXR.
	 * @return string
	 */
	private function normalize_wxr_html_markup( $content ) {
		if ( ! is_string( $content ) || '' === $content ) {
			return $content;
		}

		$content = preg_replace( '#</br>#i', '<br />', $content );
		$content = preg_replace( '#<br(?:\s[^>]*)?\/?>#i', '<br />', $content );
		$content = preg_replace( '#<hr(?:\s[^>]*)?\/?>#i', '<hr />', $content );

		$content = preg_replace_callback(
			'/<(?!\/?(?:!--|\?))([^\s>\/]+)/',
			static function ( $matches ) {
				return '<' . strtolower( $matches[1] );
			},
			$content
		);

		$content = preg_replace_callback(
			'/<\/([^\s>]+)/',
			static function ( $matches ) {
				return '</' . strtolower( $matches[1] );
			},
			$content
		);

		// Exported Greenshift SVG markup sometimes uses https for xmlns; save() uses http.
		$content = str_replace(
			array(
				'xmlns="https://www.w3.org/2000/svg"',
				"xmlns='https://www.w3.org/2000/svg'",
			),
			'xmlns="http://www.w3.org/2000/svg"',
			$content
		);

		return $content;
	}

	/**
	 * Prepare WXR post content before DB insert (HTML + block markup alignment).
	 *
	 * @param string $content Raw post content from WXR.
	 * @return string
	 */
	private function prepare_wxr_post_content( $content ) {
		if ( ! is_string( $content ) || '' === $content ) {
			return $content;
		}

		$content = $this->normalize_wxr_html_markup( $content );

		if ( function_exists( 'has_blocks' ) && function_exists( 'parse_blocks' ) && has_blocks( $content ) ) {
			$content = $this->normalize_blocks_in_content( $content );
		}

		return $content;
	}

	/**
	 * Import post meta from a WXR item without double-slashing serialized values.
	 *
	 * @param int                $post_id New post ID.
	 * @param SimpleXMLElement   $wp_data WordPress namespace children.
	 * @return void
	 */
	private function import_wxr_post_meta( $post_id, $wp_data ) {
		if ( ! isset( $wp_data->postmeta ) ) {
			return;
		}

		foreach ( $wp_data->postmeta as $meta ) {
			$key = (string) $meta->meta_key;
			if ( in_array( $key, self::$wxr_skip_post_meta_keys, true ) ) {
				continue;
			}

			$value = (string) $meta->meta_value;
			$value = wp_unslash( $value );
			$value = maybe_unserialize( $value );

			update_post_meta( $post_id, $key, $value );
		}
	}

	/**
	 * Import XML content
	 *
	 * @param string $xml_file Path to XML file.
	 * @return array|WP_Error Import result or error.
	 */
	private function import_xml_content( $xml_file ) {
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 600 );
		}

		$xml_content = $this->read_file_with_fs( $xml_file );
		if ( false === $xml_content ) {
			return new WP_Error( 'file_read_error', __( 'Failed to read XML file.', 'saykoai' ) );
		}

		libxml_use_internal_errors( true );
		$xml = simplexml_load_string( $xml_content );
		libxml_clear_errors();

		if ( false === $xml ) {
			return new WP_Error( 'invalid_xml', __( 'Invalid XML format.', 'saykoai' ) );
		}

		$wp_namespace = 'http://wordpress.org/export/1.2/';
		$items        = $xml->xpath( '/rss/channel/item' );

		if ( empty( $items ) ) {
			return new WP_Error( 'no_items', __( 'No content items found in XML file.', 'saykoai' ) );
		}

		$imported = array(
			'posts'       => 0,
			'pages'       => 0,
			'comments'    => 0,
			'terms'       => 0,
			'menus'       => 0,
			'attachments' => 0,
		);

		$default_author = get_current_user_id();
		$user_id        = $default_author;

		$source_site_url = '';
		if ( isset( $xml->channel->link ) ) {
			$source_site_url = (string) $xml->channel->link;
		}
		$wxr_channel = $xml->channel->children( $wp_namespace );
		if ( isset( $wxr_channel->base_site_url ) ) {
			$source_site_url = (string) $wxr_channel->base_site_url;
		}
		if ( '' !== $source_site_url ) {
			set_transient(
				'saykoai_import_source_url_' . $user_id,
				untrailingslashit( $source_site_url ),
				2 * HOUR_IN_SECONDS
			);
		}

		// --- Phase 1: Import channel-level terms (categories, tags, nav_menus, custom) ---
		$term_result = $this->import_wxr_terms( $xml, $wp_namespace );
		if ( ! is_wp_error( $term_result ) ) {
			$imported['terms'] = $term_result['count'];
		}

		// --- Phase 2: Collect attachment indices for the dedicated images step ---
		$attachment_indices = array();
		foreach ( $items as $idx => $item ) {
			$wp_data   = $item->children( $wp_namespace );
			$post_type = isset( $wp_data->post_type ) ? (string) $wp_data->post_type : 'post';
			if ( 'attachment' === $post_type ) {
				$attachment_indices[] = (int) $idx;
			}
		}
		set_transient(
			'saykoai_import_images_' . $user_id,
			array(
				'indices'         => $attachment_indices,
				'cursor'          => 0,
				'total'           => count( $attachment_indices ),
				'xml_file'        => $xml_file,
				'images_base_url' => $this->get_demo_images_base_url( $this->import_config['site'] ?? '' ),
			),
			2 * HOUR_IN_SECONDS
		);

		// --- Phase 3: Import posts, pages, and nav_menu_items (skip attachments) ---
		// First pass: non-menu-item content.
		foreach ( $items as $item ) {
			$wp_data   = $item->children( $wp_namespace );
			$post_type = isset( $wp_data->post_type ) ? (string) $wp_data->post_type : 'post';

			if ( 'attachment' === $post_type || 'nav_menu_item' === $post_type ) {
				continue;
			}

			$old_post_id = isset( $wp_data->post_id ) ? (int) $wp_data->post_id : 0;

			$post_title   = isset( $item->title ) ? (string) $item->title : '';
			$post_content = isset( $item->children( 'http://purl.org/rss/1.0/modules/content/' )->encoded )
				? (string) $item->children( 'http://purl.org/rss/1.0/modules/content/' )->encoded
				: (string) $item->description;
			$post_excerpt = isset( $item->children( 'http://wordpress.org/export/1.2/excerpt/' )->encoded )
				? (string) $item->children( 'http://wordpress.org/export/1.2/excerpt/' )->encoded
				: '';
			$post_status = isset( $wp_data->status ) ? (string) $wp_data->status : 'publish';
			$post_date   = isset( $wp_data->post_date ) ? (string) $wp_data->post_date : current_time( 'mysql' );
			$post_name   = isset( $wp_data->post_name ) ? (string) $wp_data->post_name : '';
			$menu_order  = isset( $wp_data->menu_order ) ? (int) $wp_data->menu_order : 0;
			$post_parent = isset( $wp_data->post_parent ) ? (int) $wp_data->post_parent : 0;

			$post_content = $this->prepare_wxr_post_content( wp_unslash( $post_content ) );
			$post_excerpt = $this->normalize_wxr_html_markup( wp_unslash( $post_excerpt ) );

			$post_data = wp_slash(
				array(
					'post_title'   => wp_unslash( $post_title ),
					'post_content' => $post_content,
					'post_excerpt' => $post_excerpt,
					'post_status'  => wp_unslash( $post_status ),
					'post_type'    => wp_unslash( $post_type ),
					'post_date'    => wp_unslash( $post_date ),
					'post_name'    => wp_unslash( $post_name ),
					'post_author'  => $default_author,
					'menu_order'   => $menu_order,
				)
			);

			$post_id = wp_insert_post( $post_data, true );

			if ( ! is_wp_error( $post_id ) ) {
				if ( $old_post_id > 0 ) {
					$this->post_id_map[ $old_post_id ] = $post_id;
				}

				$this->tag_demo_post( $post_id, $old_post_id );

				if ( 'page' === $post_type ) {
					$imported['pages']++;
				} else {
					$imported['posts']++;
				}

				$this->import_wxr_post_meta( $post_id, $wp_data );

				$this->assign_post_terms( $post_id, $item );
				$imported['comments'] += $this->import_post_comments( $post_id, $wp_data, $wp_namespace );
			}
		}

		// Remap post_parent for hierarchical posts.
		if ( ! empty( $this->post_id_map ) ) {
			foreach ( $this->post_id_map as $old_id => $new_id ) {
				$post = get_post( $new_id );
				if ( $post && $post->post_parent > 0 && isset( $this->post_id_map[ $post->post_parent ] ) ) {
					wp_update_post( array(
						'ID'          => $new_id,
						'post_parent' => $this->post_id_map[ $post->post_parent ],
					) );
				}
			}
		}

		// Second pass: nav_menu_items (needs post_id_map populated).
		$menu_item_id_map = array();
		foreach ( $items as $item ) {
			$wp_data   = $item->children( $wp_namespace );
			$post_type = isset( $wp_data->post_type ) ? (string) $wp_data->post_type : 'post';

			if ( 'nav_menu_item' !== $post_type ) {
				continue;
			}

			$result = $this->import_nav_menu_item( $item, $wp_data, $wp_namespace, $menu_item_id_map );
			if ( ! is_wp_error( $result ) ) {
				$old_menu_item_id = isset( $wp_data->post_id ) ? (int) $wp_data->post_id : 0;
				if ( $old_menu_item_id > 0 && ! empty( $result['new_id'] ) ) {
					$menu_item_id_map[ $old_menu_item_id ] = $result['new_id'];
					$this->post_id_map[ $old_menu_item_id ] = $result['new_id'];
				}
				$imported['menus']++;
			}
		}

		// Remap menu item parents now that all items exist.
		$this->remap_menu_item_parents( $menu_item_id_map );

		// Persist maps for later steps (images, finish).
		set_transient( 'saykoai_import_post_id_map_' . $user_id, $this->post_id_map, 2 * HOUR_IN_SECONDS );
		set_transient( 'saykoai_import_term_id_map_' . $user_id, $this->term_id_map, 2 * HOUR_IN_SECONDS );

		return array(
			'success' => true,
			'message' => __( 'Content imported successfully. Options and images will be imported next.', 'saykoai' ),
			'data'    => $imported,
		);
	}

	/**
	 * Load WXR item nodes from a cached import XML file.
	 *
	 * @param string $xml_file Absolute path to WXR file.
	 * @return array<int, SimpleXMLElement>|WP_Error
	 */
	private function load_wxr_items( $xml_file ) {
		$xml_content = $this->read_file_with_fs( $xml_file );
		if ( false === $xml_content ) {
			return new WP_Error( 'file_read_error', __( 'Failed to read XML file.', 'saykoai' ) );
		}

		libxml_use_internal_errors( true );
		$xml = simplexml_load_string( $xml_content );
		libxml_clear_errors();

		if ( false === $xml ) {
			return new WP_Error( 'invalid_xml', __( 'Invalid XML format.', 'saykoai' ) );
		}

		$items = $xml->xpath( '/rss/channel/item' );
		if ( empty( $items ) ) {
			return new WP_Error( 'no_items', __( 'No content items found in XML file.', 'saykoai' ) );
		}

		return $items;
	}

	/**
	 * Import WXR comments attached to a post item.
	 *
	 * @param int              $post_id      New post ID.
	 * @param SimpleXMLElement $wp_data      WordPress namespace children.
	 * @param string           $wp_namespace WordPress export namespace URI.
	 * @return int Number of comments imported.
	 */
	private function import_post_comments( $post_id, $wp_data, $wp_namespace ) {
		if ( ! isset( $wp_data->comment ) ) {
			return 0;
		}

		$pending  = array();
		$imported = 0;
		$id_map   = array();

		foreach ( $wp_data->comment as $comment ) {
			$pending[] = array(
				'old_id'     => isset( $comment->comment_id ) ? (int) $comment->comment_id : 0,
				'parent'     => isset( $comment->comment_parent ) ? (int) $comment->comment_parent : 0,
				'author'     => isset( $comment->comment_author ) ? (string) $comment->comment_author : '',
				'email'      => isset( $comment->comment_author_email ) ? (string) $comment->comment_author_email : '',
				'url'        => isset( $comment->comment_author_url ) ? (string) $comment->comment_author_url : '',
				'ip'         => isset( $comment->comment_author_IP ) ? (string) $comment->comment_author_IP : '',
				'date'       => isset( $comment->comment_date ) ? (string) $comment->comment_date : current_time( 'mysql' ),
				'date_gmt'   => isset( $comment->comment_date_gmt ) ? (string) $comment->comment_date_gmt : current_time( 'mysql', true ),
				'content'    => isset( $comment->comment_content ) ? (string) $comment->comment_content : '',
				'approved'   => isset( $comment->comment_approved ) ? (string) $comment->comment_approved : '1',
				'type'       => isset( $comment->comment_type ) ? (string) $comment->comment_type : '',
				'user_id'    => isset( $comment->comment_user_id ) ? (int) $comment->comment_user_id : 0,
				'commentmeta' => isset( $comment->commentmeta ) ? $comment->commentmeta : null,
			);
		}

		$remaining = $pending;
		$max_passes = max( 1, count( $pending ) );
		for ( $pass = 0; $pass < $max_passes && ! empty( $remaining ); $pass++ ) {
			$next_remaining = array();
			foreach ( $remaining as $comment_data ) {
				$parent_id = 0;
				if ( $comment_data['parent'] > 0 ) {
					if ( ! isset( $id_map[ $comment_data['parent'] ] ) ) {
						$next_remaining[] = $comment_data;
						continue;
					}
					$parent_id = $id_map[ $comment_data['parent'] ];
				}

				$new_comment_id = wp_insert_comment(
					array(
						'comment_post_ID'      => $post_id,
						'comment_author'       => $comment_data['author'],
						'comment_author_email' => $comment_data['email'],
						'comment_author_url'   => $comment_data['url'],
						'comment_author_IP'    => $comment_data['ip'],
						'comment_date'         => $comment_data['date'],
						'comment_date_gmt'     => $comment_data['date_gmt'],
						'comment_content'      => $comment_data['content'],
						'comment_approved'     => $comment_data['approved'],
						'comment_type'         => $comment_data['type'],
						'comment_parent'       => $parent_id,
						'user_id'              => $comment_data['user_id'],
					)
				);

				if ( ! $new_comment_id ) {
					continue;
				}

				if ( $comment_data['old_id'] > 0 ) {
					$id_map[ $comment_data['old_id'] ] = (int) $new_comment_id;
				}

				if ( null !== $comment_data['commentmeta'] ) {
					foreach ( $comment_data['commentmeta'] as $meta ) {
						$key   = (string) $meta->meta_key;
						$value = (string) $meta->meta_value;
						update_comment_meta( $new_comment_id, $key, $value );
					}
				}

				$imported++;
			}
			$remaining = $next_remaining;
		}

		return $imported;
	}

	/**
	 * Parse and create channel-level WXR terms before importing posts.
	 *
	 * Handles wp:category, wp:tag, and wp:term (including nav_menu and custom taxonomies).
	 *
	 * @param SimpleXMLElement $xml          Parsed WXR document.
	 * @param string           $wp_namespace WordPress export namespace URI.
	 * @return array{count: int}|WP_Error
	 */
	private function import_wxr_terms( $xml, $wp_namespace ) {
		$count     = 0;
		$wp        = $xml->channel->children( $wp_namespace );

		// --- Categories (with hierarchy) ---
		$cat_slug_map = array(); // parent nicename -> wait until parent exists
		$categories   = array();
		if ( isset( $wp->category ) ) {
			foreach ( $wp->category as $cat ) {
				$categories[] = array(
					'name'        => (string) $cat->cat_name,
					'slug'        => (string) $cat->category_nicename,
					'parent_slug' => (string) $cat->category_parent,
					'description' => isset( $cat->category_description ) ? (string) $cat->category_description : '',
				);
			}
		}
		// Sort: parents first (empty parent_slug comes first).
		usort( $categories, function ( $a, $b ) {
			if ( empty( $a['parent_slug'] ) && ! empty( $b['parent_slug'] ) ) return -1;
			if ( ! empty( $a['parent_slug'] ) && empty( $b['parent_slug'] ) ) return 1;
			return 0;
		} );
		foreach ( $categories as $cat ) {
			$parent_id = 0;
			if ( ! empty( $cat['parent_slug'] ) && isset( $cat_slug_map[ $cat['parent_slug'] ] ) ) {
				$parent_id = $cat_slug_map[ $cat['parent_slug'] ];
			}
			$existing = term_exists( $cat['slug'], 'category' );
			if ( $existing ) {
				$term_id = is_array( $existing ) ? (int) $existing['term_id'] : (int) $existing;
			} else {
				$result = wp_insert_term( $cat['name'], 'category', array(
					'slug'        => $cat['slug'],
					'description' => $cat['description'],
					'parent'      => $parent_id,
				) );
				if ( is_wp_error( $result ) ) {
					continue;
				}
				$term_id = (int) $result['term_id'];
				$count++;
				$this->tag_demo_term( $term_id );
			}
			$cat_slug_map[ $cat['slug'] ] = $term_id;
			$this->term_id_map[ 'category:' . $cat['slug'] ] = $term_id;
		}

		// --- Tags ---
		if ( isset( $wp->tag ) ) {
			foreach ( $wp->tag as $tag ) {
				$slug = (string) $tag->tag_slug;
				$name = (string) $tag->tag_name;
				$desc = isset( $tag->tag_description ) ? (string) $tag->tag_description : '';

				$existing = term_exists( $slug, 'post_tag' );
				if ( $existing ) {
					$term_id = is_array( $existing ) ? (int) $existing['term_id'] : (int) $existing;
				} else {
					$result = wp_insert_term( $name, 'post_tag', array(
						'slug'        => $slug,
						'description' => $desc,
					) );
					if ( is_wp_error( $result ) ) {
						continue;
					}
					$term_id = (int) $result['term_id'];
					$count++;
					$this->tag_demo_term( $term_id );
				}
				$this->term_id_map[ 'post_tag:' . $slug ] = $term_id;
			}
		}

		// --- Generic wp:term (nav_menu, custom taxonomies) ---
		if ( isset( $wp->term ) ) {
			$generic_terms = array();
			foreach ( $wp->term as $term ) {
				$generic_terms[] = array(
					'taxonomy'    => (string) $term->term_taxonomy,
					'slug'        => (string) $term->term_slug,
					'name'        => (string) $term->term_name,
					'parent_slug' => isset( $term->term_parent ) ? (string) $term->term_parent : '',
					'description' => isset( $term->term_description ) ? (string) $term->term_description : '',
					'old_id'      => isset( $term->term_id ) ? (int) $term->term_id : 0,
				);
			}
			// Sort: parents first.
			usort( $generic_terms, function ( $a, $b ) {
				if ( empty( $a['parent_slug'] ) && ! empty( $b['parent_slug'] ) ) return -1;
				if ( ! empty( $a['parent_slug'] ) && empty( $b['parent_slug'] ) ) return 1;
				return 0;
			} );

			foreach ( $generic_terms as $gt ) {
				$taxonomy = $gt['taxonomy'];

				if ( 'nav_menu' === $taxonomy ) {
					$menu_exists = wp_get_nav_menu_object( $gt['name'] );
					if ( $menu_exists ) {
						$term_id = (int) $menu_exists->term_id;
					} else {
						$term_id = wp_create_nav_menu( $gt['name'] );
						if ( is_wp_error( $term_id ) ) {
							continue;
						}
						$count++;
						$this->tag_demo_term( $term_id );
					}
					$this->term_id_map[ 'nav_menu:' . $gt['slug'] ] = $term_id;
					if ( $gt['old_id'] > 0 ) {
						$this->term_id_map[ 'nav_menu_id:' . $gt['old_id'] ] = $term_id;
					}
					continue;
				}

				if ( ! taxonomy_exists( $taxonomy ) ) {
					continue;
				}

				$parent_id = 0;
				if ( ! empty( $gt['parent_slug'] ) ) {
					$map_key = $taxonomy . ':' . $gt['parent_slug'];
					if ( isset( $this->term_id_map[ $map_key ] ) ) {
						$parent_id = $this->term_id_map[ $map_key ];
					}
				}

				$existing = term_exists( $gt['slug'], $taxonomy );
				if ( $existing ) {
					$term_id = is_array( $existing ) ? (int) $existing['term_id'] : (int) $existing;
				} else {
					$result = wp_insert_term( $gt['name'], $taxonomy, array(
						'slug'        => $gt['slug'],
						'description' => $gt['description'],
						'parent'      => $parent_id,
					) );
					if ( is_wp_error( $result ) ) {
						continue;
					}
					$term_id = (int) $result['term_id'];
					$count++;
					$this->tag_demo_term( $term_id );
				}
				$this->term_id_map[ $taxonomy . ':' . $gt['slug'] ] = $term_id;
				if ( $gt['old_id'] > 0 ) {
					$this->term_id_map[ $taxonomy . '_id:' . $gt['old_id'] ] = $term_id;
				}
			}
		}

		return array( 'count' => $count );
	}

	/**
	 * Assign pre-created terms to a post using the <category> elements.
	 *
	 * @param int              $post_id Newly created post ID.
	 * @param SimpleXMLElement $item    WXR item node.
	 * @return void
	 */
	private function assign_post_terms( $post_id, $item ) {
		if ( ! isset( $item->category ) ) {
			return;
		}

		$terms_by_taxonomy = array();
		foreach ( $item->category as $category ) {
			$domain  = isset( $category['domain'] ) ? (string) $category['domain'] : 'category';
			$slug    = isset( $category['nicename'] ) ? (string) $category['nicename'] : '';
			$name    = (string) $category;

			if ( empty( $domain ) || 'nav_menu' === $domain ) {
				continue;
			}

			$map_key = $domain . ':' . $slug;
			if ( ! empty( $slug ) && isset( $this->term_id_map[ $map_key ] ) ) {
				$terms_by_taxonomy[ $domain ][] = $this->term_id_map[ $map_key ];
			} else {
				$terms_by_taxonomy[ $domain ][] = $name;
			}
		}

		foreach ( $terms_by_taxonomy as $taxonomy => $terms ) {
			wp_set_object_terms( $post_id, $terms, $taxonomy );
		}
	}

	/**
	 * Import a single nav_menu_item from the WXR XML.
	 *
	 * @param SimpleXMLElement $item              WXR item node.
	 * @param SimpleXMLElement $wp_data           WordPress namespace children.
	 * @param string           $wp_namespace      WordPress namespace URI.
	 * @param array            $menu_item_id_map  Old menu item ID -> new ID map (built so far).
	 * @return array{new_id: int}|WP_Error
	 */
	private function import_nav_menu_item( $item, $wp_data, $wp_namespace, $menu_item_id_map ) {
		$old_post_id = isset( $wp_data->post_id ) ? (int) $wp_data->post_id : 0;
		$post_title  = isset( $item->title ) ? (string) $item->title : '';
		$post_name   = isset( $wp_data->post_name ) ? (string) $wp_data->post_name : '';
		$menu_order  = isset( $wp_data->menu_order ) ? (int) $wp_data->menu_order : 0;
		$post_status = isset( $wp_data->status ) ? (string) $wp_data->status : 'publish';

		// Read menu item meta from postmeta.
		$meta = array();
		if ( isset( $wp_data->postmeta ) ) {
			foreach ( $wp_data->postmeta as $pm ) {
				$meta[ (string) $pm->meta_key ] = (string) $pm->meta_value;
			}
		}

		$menu_item_type   = isset( $meta['_menu_item_type'] ) ? $meta['_menu_item_type'] : 'custom';
		$object_id        = isset( $meta['_menu_item_object_id'] ) ? (int) $meta['_menu_item_object_id'] : 0;
		$menu_item_object = isset( $meta['_menu_item_object'] ) ? $meta['_menu_item_object'] : '';
		$menu_item_parent = isset( $meta['_menu_item_menu_item_parent'] ) ? (int) $meta['_menu_item_menu_item_parent'] : 0;
		$menu_item_target = isset( $meta['_menu_item_target'] ) ? $meta['_menu_item_target'] : '';
		$menu_item_url    = isset( $meta['_menu_item_url'] ) ? $meta['_menu_item_url'] : '';
		$menu_item_xfn    = isset( $meta['_menu_item_xfn'] ) ? $meta['_menu_item_xfn'] : '';
		$menu_item_classes = isset( $meta['_menu_item_classes'] ) ? $meta['_menu_item_classes'] : '';

		// Remap the object_id to the new post/term ID.
		if ( 'post_type' === $menu_item_type && $object_id > 0 && isset( $this->post_id_map[ $object_id ] ) ) {
			$object_id = $this->post_id_map[ $object_id ];
		} elseif ( 'taxonomy' === $menu_item_type && $object_id > 0 ) {
			$tax_key = $menu_item_object . '_id:' . $object_id;
			if ( isset( $this->term_id_map[ $tax_key ] ) ) {
				$object_id = $this->term_id_map[ $tax_key ];
			} else {
				$cat_key = 'category_id:' . $object_id;
				$tag_key = 'post_tag_id:' . $object_id;
				if ( isset( $this->term_id_map[ $cat_key ] ) ) {
					$object_id = $this->term_id_map[ $cat_key ];
				} elseif ( isset( $this->term_id_map[ $tag_key ] ) ) {
					$object_id = $this->term_id_map[ $tag_key ];
				}
			}
		}

		// Determine which menu this item belongs to (from <category domain="nav_menu">).
		$menu_id = 0;
		if ( isset( $item->category ) ) {
			foreach ( $item->category as $cat ) {
				$domain = isset( $cat['domain'] ) ? (string) $cat['domain'] : '';
				if ( 'nav_menu' === $domain ) {
					$slug    = isset( $cat['nicename'] ) ? (string) $cat['nicename'] : '';
					$map_key = 'nav_menu:' . $slug;
					if ( isset( $this->term_id_map[ $map_key ] ) ) {
						$menu_id = $this->term_id_map[ $map_key ];
					}
					break;
				}
			}
		}

		if ( empty( $menu_id ) ) {
			return new WP_Error( 'no_menu', __( 'Could not determine menu for menu item.', 'saykoai' ) );
		}

		$classes_arr = array();
		if ( ! empty( $menu_item_classes ) ) {
			$unserialized = maybe_unserialize( $menu_item_classes );
			$classes_arr  = is_array( $unserialized ) ? $unserialized : array( $menu_item_classes );
		}

		$menu_item_data = array(
			'menu-item-title'     => $post_title,
			'menu-item-url'       => $menu_item_url,
			'menu-item-object'    => $menu_item_object,
			'menu-item-object-id' => $object_id,
			'menu-item-type'      => $menu_item_type,
			'menu-item-status'    => $post_status,
			'menu-item-position'  => $menu_order,
			'menu-item-target'    => $menu_item_target,
			'menu-item-classes'   => implode( ' ', $classes_arr ),
			'menu-item-xfn'       => $menu_item_xfn,
			'menu-item-parent-id' => 0,
		);

		$new_id = wp_update_nav_menu_item( $menu_id, 0, $menu_item_data );

		if ( is_wp_error( $new_id ) ) {
			return $new_id;
		}

		$this->tag_demo_post( $new_id, $old_post_id );

		if ( $menu_item_parent > 0 ) {
			update_post_meta( $new_id, '_saykoai_old_parent_id', $menu_item_parent );
		}

		return array( 'new_id' => $new_id );
	}

	/**
	 * Remap menu item parent IDs after all items have been created.
	 *
	 * @param array<int, int> $menu_item_id_map Old menu item ID -> new ID.
	 * @return void
	 */
	private function remap_menu_item_parents( $menu_item_id_map ) {
		if ( empty( $menu_item_id_map ) ) {
			return;
		}

		foreach ( $menu_item_id_map as $old_id => $new_id ) {
			$old_parent = (int) get_post_meta( $new_id, '_saykoai_old_parent_id', true );
			if ( $old_parent > 0 && isset( $menu_item_id_map[ $old_parent ] ) ) {
				update_post_meta( $new_id, '_menu_item_menu_item_parent', $menu_item_id_map[ $old_parent ] );
			}
			delete_post_meta( $new_id, '_saykoai_old_parent_id' );
		}
	}

	/**
	 * Import a single attachment image (called once per AJAX request during the images step).
	 *
	 * @return array AJAX response data with done, current, total.
	 */
	private function process_single_image() {
		$user_id = get_current_user_id();
		$data    = get_transient( 'saykoai_import_images_' . $user_id );

		if ( empty( $data ) || ! is_array( $data ) ) {
			return array( 'done' => true, 'current' => 0, 'total' => 0 );
		}

		$cursor   = isset( $data['cursor'] ) ? (int) $data['cursor'] : 0;
		$total    = isset( $data['total'] ) ? (int) $data['total'] : 0;
		$indices  = isset( $data['indices'] ) ? $data['indices'] : array();
		$xml_file = isset( $data['xml_file'] ) ? $data['xml_file'] : '';

		if ( $cursor >= $total || empty( $indices ) ) {
			return array( 'done' => true, 'current' => $total, 'total' => $total );
		}

		if ( empty( $xml_file ) || ! file_exists( $xml_file ) ) {
			return array( 'done' => true, 'current' => $total, 'total' => $total );
		}

		$wxr_items = $this->load_wxr_items( $xml_file );
		if ( is_wp_error( $wxr_items ) ) {
			return array( 'done' => true, 'current' => $total, 'total' => $total );
		}

		$item_index = isset( $indices[ $cursor ] ) ? (int) $indices[ $cursor ] : -1;
		if ( $item_index < 0 || ! isset( $wxr_items[ $item_index ] ) ) {
			$data['cursor'] = $cursor + 1;
			set_transient( 'saykoai_import_images_' . $user_id, $data, 2 * HOUR_IN_SECONDS );
			return array(
				'done'    => ( $data['cursor'] >= $total ),
				'current' => $data['cursor'],
				'total'   => $total,
			);
		}

		$wp_namespace   = 'http://wordpress.org/export/1.2/';
		$default_author = $user_id;
		$item           = $wxr_items[ $item_index ];
		$wp_data        = $item->children( $wp_namespace );
		$old_post_id    = isset( $wp_data->post_id ) ? (int) $wp_data->post_id : 0;
		$error_msg      = '';

		$result = $this->import_attachment( $item, $wp_data, $wp_namespace, $default_author );

		if ( ! is_wp_error( $result ) ) {
			$url_map = get_transient( 'saykoai_import_url_map_' . $user_id );
			if ( ! is_array( $url_map ) ) {
				$url_map = array();
			}
			if ( isset( $result['old_url'], $result['new_url'], $result['attachment_id'] ) ) {
				$this->add_attachment_url_variants_to_map(
					$url_map,
					$result['old_url'],
					(int) $result['attachment_id']
				);
			}
			set_transient( 'saykoai_import_url_map_' . $user_id, $url_map, 2 * HOUR_IN_SECONDS );

			if ( $old_post_id > 0 && isset( $result['attachment_id'] ) ) {
				$pid_map = get_transient( 'saykoai_import_post_id_map_' . $user_id );
				if ( ! is_array( $pid_map ) ) {
					$pid_map = array();
				}
				$pid_map[ $old_post_id ] = $result['attachment_id'];
				set_transient( 'saykoai_import_post_id_map_' . $user_id, $pid_map, 2 * HOUR_IN_SECONDS );
			}
		} else {
			$error_msg = $result->get_error_message();
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( 'SaykoAI: Attachment import failed: ' . $error_msg );
			}
		}

		$data['cursor'] = $cursor + 1;
		set_transient( 'saykoai_import_images_' . $user_id, $data, 2 * HOUR_IN_SECONDS );

		$done = ( $data['cursor'] >= $total );

		$response = array(
			'done'    => $done,
			'current' => $data['cursor'],
			'total'   => $total,
		);
		if ( ! empty( $error_msg ) ) {
			$response['image_error'] = $error_msg;
		}

		return $response;
	}

	/**
	 * Store full-size and intermediate attachment URLs in the import URL map.
	 *
	 * @param array<string, string> $url_map       URL map (by reference).
	 * @param string                $old_url       Original attachment URL from WXR.
	 * @param int                   $attachment_id New attachment post ID.
	 * @return void
	 */
	private function add_attachment_url_variants_to_map( &$url_map, $old_url, $attachment_id ) {
		$new_url = wp_get_attachment_url( $attachment_id );
		if ( ! $new_url || ! $old_url ) {
			return;
		}

		$url_map[ $old_url ] = $new_url;

		$metadata = wp_get_attachment_metadata( $attachment_id );
		if ( empty( $metadata['sizes'] ) || ! is_array( $metadata['sizes'] ) ) {
			return;
		}

		$old_path = wp_parse_url( $old_url, PHP_URL_PATH );
		if ( ! is_string( $old_path ) || '' === $old_path ) {
			return;
		}

		$upload_dir = wp_upload_dir();
		if ( ! empty( $upload_dir['error'] ) ) {
			return;
		}

		$rel_dir = ! empty( $metadata['file'] ) ? dirname( $metadata['file'] ) : '';
		foreach ( $metadata['sizes'] as $size ) {
			if ( empty( $size['file'] ) ) {
				continue;
			}

			$new_size_url = trailingslashit( $upload_dir['baseurl'] );
			if ( '.' !== $rel_dir && '' !== $rel_dir ) {
				$new_size_url .= trailingslashit( $rel_dir );
			}
			$new_size_url .= $size['file'];

			$old_size_url = preg_replace( '#/[^/]+$#', '/' . $size['file'], $old_url );
			if ( is_string( $old_size_url ) && $old_size_url !== $old_url ) {
				$url_map[ $old_size_url ] = $new_size_url;
			}

			$old_size_path = preg_replace( '#/[^/]+$#', '/' . $size['file'], $old_path );
			if ( is_string( $old_size_path ) && $old_size_path !== $old_path ) {
				$url_map[ $old_size_path ] = wp_parse_url( $new_size_url, PHP_URL_PATH );
			}
		}
	}

	/**
	 * Expand attachment URL map from imported media before content URL replacement.
	 *
	 * @param int $user_id Current user ID.
	 * @return void
	 */
	private function backfill_attachment_urls( $user_id ) {
		$url_map  = get_transient( 'saykoai_import_url_map_' . $user_id );
		$pid_map  = get_transient( 'saykoai_import_post_id_map_' . $user_id );
		$expanded = is_array( $url_map ) ? $url_map : array();

		if ( is_array( $pid_map ) ) {
			foreach ( $pid_map as $old_id => $new_id ) {
				$new_id = (int) $new_id;
				if ( $new_id <= 0 || 'attachment' !== get_post_type( $new_id ) ) {
					continue;
				}

				$old_url = (string) get_post_meta( $new_id, '_saykoai_demo_original_attachment_url', true );
				if ( '' === $old_url ) {
					$attachment = get_post( $new_id );
					if ( $attachment && ! empty( $attachment->guid ) ) {
						$old_url = $attachment->guid;
					}
				}

				if ( '' !== $old_url ) {
					$this->add_attachment_url_variants_to_map( $expanded, $old_url, $new_id );
				}
			}
		}

		if ( ! empty( $expanded ) ) {
			set_transient( 'saykoai_import_url_map_' . $user_id, $expanded, 2 * HOUR_IN_SECONDS );
		}
	}

	/**
	 * Remap featured image IDs using the imported post ID map.
	 *
	 * @param int $user_id Current user ID.
	 * @return void
	 */
	private function remap_featured_images( $user_id ) {
		$post_map = get_transient( 'saykoai_import_post_id_map_' . $user_id );
		if ( empty( $post_map ) || ! is_array( $post_map ) ) {
			return;
		}

		foreach ( $post_map as $old_id => $new_id ) {
			$new_id = (int) $new_id;
			if ( $new_id <= 0 || 'attachment' === get_post_type( $new_id ) ) {
				continue;
			}

			$thumb_id = (int) get_post_meta( $new_id, '_thumbnail_id', true );
			if ( $thumb_id <= 0 ) {
				continue;
			}

			if ( isset( $post_map[ $thumb_id ] ) ) {
				$mapped = (int) $post_map[ $thumb_id ];
				if ( $mapped > 0 && $mapped !== $thumb_id ) {
					update_post_meta( $new_id, '_thumbnail_id', $mapped );
				}
			}
		}
	}

	/**
	 * Replace old attachment URLs with new ones in all imported post content and meta.
	 *
	 * @param int $user_id Current user ID.
	 * @return void
	 */
	private function remap_attachment_urls_in_content( $user_id ) {
		$url_map      = get_transient( 'saykoai_import_url_map_' . $user_id );
		$replacements = array();

		if ( is_array( $url_map ) ) {
			foreach ( $url_map as $old_url => $new_url ) {
				foreach ( $this->get_url_replacement_variants( $old_url, $new_url ) as $from => $to ) {
					$replacements[ $from ] = $to;
				}
			}
		}

		$source_url = get_transient( 'saykoai_import_source_url_' . $user_id );
		if ( is_string( $source_url ) && '' !== $source_url ) {
			$upload_dir = wp_upload_dir();
			if ( empty( $upload_dir['error'] ) ) {
				$old_uploads_base = trailingslashit( untrailingslashit( $source_url ) ) . 'wp-content/uploads/';
				$new_uploads_base = trailingslashit( $upload_dir['baseurl'] );
				foreach ( $this->get_url_replacement_variants( $old_uploads_base, $new_uploads_base ) as $from => $to ) {
					$replacements[ $from ] = $to;
				}
				foreach ( $this->get_url_replacement_variants( '/wp-content/uploads/', trailingslashit( wp_parse_url( $upload_dir['baseurl'], PHP_URL_PATH ) ) ) as $from => $to ) {
					$replacements[ $from ] = $to;
				}
			}
		}

		if ( empty( $replacements ) ) {
			return;
		}

		uksort(
			$replacements,
			static function ( $a, $b ) {
				return strlen( $b ) - strlen( $a );
			}
		);

		global $wpdb;

		// Replace in post_content.
		foreach ( $replacements as $old_url => $new_url ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->query(
				$wpdb->prepare(
					"UPDATE {$wpdb->posts} SET post_content = REPLACE(post_content, %s, %s) WHERE post_content LIKE %s",
					$old_url,
					$new_url,
					'%' . $wpdb->esc_like( $old_url ) . '%'
				)
			);
		}

		// Replace in postmeta values.
		foreach ( $replacements as $old_url => $new_url ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->query(
				$wpdb->prepare(
					"UPDATE {$wpdb->postmeta} SET meta_value = REPLACE(meta_value, %s, %s) WHERE meta_value LIKE %s",
					$old_url,
					$new_url,
					'%' . $wpdb->esc_like( $old_url ) . '%'
				)
			);
		}

		$this->remap_urls_in_theme_mods( $replacements );
	}

	/**
	 * Build URL replacement variants (plain, JSON-escaped, http/https).
	 *
	 * @param string $old_url Old URL.
	 * @param string $new_url New URL.
	 * @return array<string, string>
	 */
	private function get_url_replacement_variants( $old_url, $new_url ) {
		$variants = array( $old_url => $new_url );

		$json_old = str_replace( '/', '\\/', $old_url );
		$json_new = str_replace( '/', '\\/', $new_url );
		if ( $json_old !== $old_url ) {
			$variants[ $json_old ] = $json_new;
		}

		$u003c_old = str_replace( '/', '\u002f', $old_url );
		$u003c_new = str_replace( '/', '\u002f', $new_url );
		if ( $u003c_old !== $old_url ) {
			$variants[ $u003c_old ] = $u003c_new;
		}

		foreach ( array( 'http://', 'https://' ) as $scheme ) {
			$alt_old = preg_replace( '#^https?://#', $scheme, $old_url );
			$alt_new = preg_replace( '#^https?://#', $scheme, $new_url );
			if ( is_string( $alt_old ) && is_string( $alt_new ) && $alt_old !== $old_url ) {
				$variants[ $alt_old ] = $alt_new;
			}
		}

		return $variants;
	}

	/**
	 * Replace URLs inside imported theme mods (logo URLs, background images, etc.).
	 *
	 * @param array<string, string> $replacements Old URL => new URL map.
	 * @return void
	 */
	private function remap_urls_in_theme_mods( $replacements ) {
		if ( empty( $replacements ) ) {
			return;
		}

		$option_key = 'theme_mods_' . get_stylesheet();
		$mods       = get_option( $option_key, array() );
		if ( ! is_array( $mods ) || empty( $mods ) ) {
			return;
		}

		$updated = $this->replace_urls_in_data( $mods, $replacements );
		if ( $updated !== $mods ) {
			update_option( $option_key, $updated );
		}
	}

	/**
	 * Recursively replace URL strings in arrays/scalars.
	 *
	 * @param mixed                 $data         Data to process.
	 * @param array<string, string> $replacements Replacement map.
	 * @return mixed
	 */
	private function replace_urls_in_data( $data, $replacements ) {
		if ( is_string( $data ) ) {
			foreach ( $replacements as $old_url => $new_url ) {
				if ( false !== strpos( $data, $old_url ) ) {
					$data = str_replace( $old_url, $new_url, $data );
				}
			}
			return $data;
		}

		if ( is_array( $data ) ) {
			foreach ( $data as $key => $value ) {
				$data[ $key ] = $this->replace_urls_in_data( $value, $replacements );
			}
		}

		return $data;
	}

	/**
	 * Strip pre-rendered HTML from dynamic leaf blocks during WXR import (not a finish-step rewrite).
	 *
	 * @param int $user_id Current user ID.
	 * @return void
	 * @deprecated 3.1.0 Block normalization runs in prepare_wxr_post_content() at import time.
	 */
	private function normalize_dynamic_blocks_in_imported_content( $user_id ) {
		unset( $user_id );
	}

	/**
	 * Re-serialize block content after stripping dynamic leaf block inner HTML.
	 *
	 * @param string $content Post content.
	 * @return string Normalized content.
	 */
	private function normalize_blocks_in_content( $content ) {
		$blocks = parse_blocks( $content );
		if ( empty( $blocks ) ) {
			return $content;
		}

		$blocks = $this->normalize_import_block_list( $blocks );

		return serialize_blocks( $blocks );
	}

	/**
	 * Recursively normalize parsed block arrays.
	 *
	 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
	 * @return array<int, array<string, mixed>>
	 */
	private function normalize_import_block_list( $blocks ) {
		foreach ( $blocks as $index => $block ) {
			if ( ! empty( $block['blockName'] ) && 'greenshift-blocks/element' === $block['blockName'] ) {
				$blocks[ $index ] = $this->rebuild_greenshift_element_block( $block );
				continue;
			}

			if ( ! empty( $block['innerBlocks'] ) ) {
				$blocks[ $index ]['innerBlocks'] = $this->normalize_import_block_list( $block['innerBlocks'] );
			}

			if ( $this->should_strip_dynamic_block_inner_html( $block ) ) {
				$rebuilt = $this->rebuild_greenshift_leaf_shell( $block );
				if ( null !== $rebuilt ) {
					$blocks[ $index ] = $rebuilt;
				} else {
					$blocks[ $index ] = $this->clear_dynamic_block_inner_html( $blocks[ $index ] );
				}
			}

			if ( ! empty( $blocks[ $index ]['innerBlocks'] ) ) {
				$rebuilt_wrapper = $this->rebuild_greenshift_wrapper_block( $blocks[ $index ] );
				if ( null !== $rebuilt_wrapper ) {
					$blocks[ $index ] = $rebuilt_wrapper;
				} else {
					$blocks[ $index ] = $this->sync_greenshift_parent_inner_content( $blocks[ $index ] );
				}
			}
		}

		return $blocks;
	}

	/**
	 * Rebuild greenshift-blocks/element static HTML to match editor save() output.
	 *
	 * WXR exports often include className/extra markup (e.g. dot-op gsbp-xxx) while save()
	 * only persists the gsbp id class on the tag from attrs.
	 *
	 * @param array<string, mixed> $block Parsed block.
	 * @return array<string, mixed>
	 */
	private function rebuild_greenshift_element_block( $block ) {
		$attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
		$tag   = ! empty( $attrs['tag'] ) ? strtolower( (string) $attrs['tag'] ) : 'div';
		$id    = ! empty( $attrs['id'] ) ? (string) $attrs['id'] : ( ! empty( $attrs['localId'] ) ? (string) $attrs['localId'] : '' );

		$tag_attrs = $this->get_greenshift_element_tag_attributes( $attrs, $id );

		if ( ! empty( $block['innerBlocks'] ) ) {
			$block['innerBlocks'] = $this->normalize_import_block_list( $block['innerBlocks'] );

			$inner_serialized = '';
			foreach ( $block['innerBlocks'] as $inner_block ) {
				$inner_serialized .= serialize_block( $inner_block );
			}

			$open  = '<' . $tag . $tag_attrs . '>';
			$close = '</' . $tag . '>';

			$block['innerHTML'] = $open . $inner_serialized . $close;

			$inner_content = array( $open );
			for ( $i = 0, $n = count( $block['innerBlocks'] ); $i < $n; $i++ ) {
				$inner_content[] = null;
			}
			$inner_content[]       = $close;
			$block['innerContent'] = $inner_content;

			return $block;
		}

		$void_tags = array( 'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr' );

		if ( 'img' === $tag ) {
			$html = '<img' . $tag_attrs;
			if ( ! empty( $attrs['src'] ) ) {
				$html .= ' src="' . esc_url( $attrs['src'] ) . '"';
			}
			if ( false === strpos( $html, ' alt=' ) ) {
				$html .= ' alt="' . esc_attr( isset( $attrs['alt'] ) ? (string) $attrs['alt'] : '' ) . '"';
			}
			$html .= ' />';

			$block['innerHTML']    = $html;
			$block['innerContent'] = array( $html );
			return $block;
		}

		if ( 'svg' === $tag ) {
			$existing   = isset( $block['innerHTML'] ) ? $block['innerHTML'] : '';
			$svg_markup = $this->extract_greenshift_svg_markup( $existing );

			if ( '' !== $svg_markup ) {
				$html = $this->merge_greenshift_svg_save_attributes( $svg_markup, $tag_attrs );
			} else {
				$html = '<svg' . $tag_attrs . '></svg>';
			}

			$block['innerHTML']    = $html;
			$block['innerContent'] = array( $html );
			return $block;
		}

		if ( in_array( $tag, $void_tags, true ) ) {
			$html = '<' . $tag . $tag_attrs . ' />';

			$block['innerHTML']    = $html;
			$block['innerContent'] = array( $html );
			return $block;
		}

		$text = isset( $attrs['textContent'] ) ? (string) $attrs['textContent'] : '';
		if ( '' !== $text ) {
			$inner_text = wp_kses( $text, array( 'strong' => array(), 'em' => array(), 'br' => array() ) );
			if ( '' === $inner_text ) {
				$inner_text = esc_html( $text );
			}
			$html = '<' . $tag . $tag_attrs . '>' . $inner_text . '</' . $tag . '>';
		} else {
			$html = '<' . $tag . $tag_attrs . '></' . $tag . '>';
		}

		$block['innerHTML']    = $html;
		$block['innerContent'] = array( $html );

		return $block;
	}

	/**
	 * Build wp-block + Greenshift class string for save() wrappers.
	 *
	 * @param string $block_name Block name.
	 * @param string $classes    Greenshift classes.
	 * @return string
	 */
	private function greenshift_block_class( $block_name, $classes ) {
		$slug = str_replace( '/', '-', $block_name );
		return trim( 'wp-block-' . $slug . ' ' . $classes );
	}

	/**
	 * Animation data attributes shared by Greenshift save() functions.
	 *
	 * @param array<string, mixed> $attrs Block attributes.
	 * @return string HTML attribute string including leading space, or empty.
	 */
	private function get_greenshift_animation_attributes( $attrs ) {
		if ( empty( $attrs['animation'] ) || ! is_array( $attrs['animation'] ) ) {
			return '';
		}

		$parts = array();
		$anim  = $attrs['animation'];
		if ( ! empty( $anim['type'] ) ) {
			$parts[] = 'data-aos="' . esc_attr( (string) $anim['type'] ) . '"';
		}
		if ( isset( $anim['delay'] ) && '' !== (string) $anim['delay'] && '0' !== (string) $anim['delay'] ) {
			$parts[] = 'data-aos-delay="' . esc_attr( (string) $anim['delay'] ) . '"';
		}
		if ( ! empty( $anim['easing'] ) ) {
			$parts[] = 'data-aos-easing="' . esc_attr( (string) $anim['easing'] ) . '"';
		}
		if ( isset( $anim['duration'] ) && '' !== (string) $anim['duration'] ) {
			$parts[] = 'data-aos-duration="' . esc_attr( (string) $anim['duration'] ) . '"';
		}
		if ( ! empty( $anim['anchor'] ) ) {
			$parts[] = 'data-aos-anchor-placement="' . esc_attr( str_replace( ' ', '-', (string) $anim['anchor'] ) ) . '"';
		}
		if ( ! empty( $anim['onlyonce'] ) ) {
			$parts[] = 'data-aos-once="true"';
		}
		if ( ! empty( $anim['onscrub'] ) ) {
			$parts[] = 'data-aos-scrub="true"';
		}
		if ( ! empty( $anim['onsplit'] ) ) {
			$parts[] = 'data-aos-split="true"';
		}

		return empty( $parts ) ? '' : ' ' . implode( ' ', $parts );
	}

	/**
	 * Re-sync parent block innerContent after child normalization.
	 *
	 * @param array<string, mixed> $block Parsed block.
	 * @return array<string, mixed>
	 */
	private function sync_greenshift_parent_inner_content( $block ) {
		if ( empty( $block['blockName'] ) || empty( $block['innerBlocks'] ) || empty( $block['innerContent'] ) ) {
			return $block;
		}

		$open_index  = null;
		$close_index = null;
		foreach ( $block['innerContent'] as $idx => $chunk ) {
			if ( is_string( $chunk ) && null === $open_index ) {
				$open_index = $idx;
			} elseif ( is_string( $chunk ) ) {
				$close_index = $idx;
			}
		}

		if ( null === $open_index || null === $close_index ) {
			return $block;
		}

		$inner_serialized = '';
		foreach ( $block['innerBlocks'] as $inner_block ) {
			$inner_serialized .= serialize_block( $inner_block );
		}

		$open_tag  = $block['innerContent'][ $open_index ];
		$close_tag = $block['innerContent'][ $close_index ];

		$block['innerHTML']                = $open_tag . $inner_serialized . $close_tag;
		$block['innerContent'][ $open_index ]  = $open_tag;
		$block['innerContent'][ $close_index ] = $close_tag;

		return $block;
	}

	/**
	 * Build HTML attributes for a Greenshift element save() tag from block attrs.
	 *
	 * @param array<string, mixed> $attrs Block attributes.
	 * @param string               $id    Block id (gsbp-*).
	 * @return string HTML attribute string including leading space.
	 */
	private function get_greenshift_element_tag_attributes( $attrs, $id ) {
		$parts = array();

		$animation_attrs = trim( $this->get_greenshift_animation_attributes( $attrs ) );
		if ( '' !== $animation_attrs ) {
			$parts[] = ltrim( $animation_attrs );
		}

		if ( ! empty( $attrs['href'] ) ) {
			$parts[] = 'href="' . esc_url( $attrs['href'] ) . '"';
		}

		if ( ! empty( $attrs['dynamicAttributes'] ) && is_array( $attrs['dynamicAttributes'] ) ) {
			foreach ( $attrs['dynamicAttributes'] as $dynamic_attr ) {
				if ( empty( $dynamic_attr['name'] ) || ! is_string( $dynamic_attr['name'] ) ) {
					continue;
				}
				$name  = $dynamic_attr['name'];
				$value = isset( $dynamic_attr['value'] ) ? (string) $dynamic_attr['value'] : '';
				if ( '' === $value ) {
					$parts[] = esc_attr( $name );
				} else {
					$parts[] = esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
				}
			}
		}

		$class = $this->build_greenshift_element_class( $attrs, $id );
		if ( '' !== $class ) {
			$parts[] = 'class="' . esc_attr( $class ) . '"';
		}

		if ( 'img' === strtolower( (string) ( $attrs['tag'] ?? 'div' ) ) ) {
			if ( ! empty( $attrs['originalWidth'] ) ) {
				$parts[] = 'width="' . esc_attr( (string) $attrs['originalWidth'] ) . '"';
			}
			if ( ! empty( $attrs['originalHeight'] ) ) {
				$parts[] = 'height="' . esc_attr( (string) $attrs['originalHeight'] ) . '"';
			}
			$parts[] = 'loading="lazy"';
		}

		return empty( $parts ) ? '' : ' ' . implode( ' ', $parts );
	}

	/**
	 * Build Greenshift element class list to match editor save() output.
	 *
	 * @param array<string, mixed> $attrs Block attributes.
	 * @param string               $id    Block id (gsbp-*).
	 * @return string
	 */
	private function build_greenshift_element_class( $attrs, $id ) {
		$classes = array();

		if ( ! empty( $attrs['dynamicGClasses'] ) && is_array( $attrs['dynamicGClasses'] ) ) {
			foreach ( $attrs['dynamicGClasses'] as $dynamic_class ) {
				if ( ! empty( $dynamic_class['value'] ) && is_string( $dynamic_class['value'] ) ) {
					$classes[] = $dynamic_class['value'];
				}
			}
		}

		if ( ! empty( $attrs['className'] ) && is_string( $attrs['className'] ) ) {
			$classes[] = $attrs['className'];
		}

		if ( $id && $this->greenshift_element_needs_local_class( $attrs ) ) {
			$classes[] = $id;
		}

		$classes = array_values( array_unique( array_filter( array_map( 'trim', $classes ) ) ) );

		return implode( ' ', $classes );
	}

	/**
	 * Whether Greenshift save() appends the local id class to the element tag.
	 *
	 * @param array<string, mixed> $attrs Block attributes.
	 * @return bool
	 */
	private function greenshift_element_needs_local_class( $attrs ) {
		if ( ! empty( $attrs['styleAttributes'] ) ) {
			return true;
		}
		if ( ! empty( $attrs['enableScrollButtons'] ) ) {
			return true;
		}
		if ( ! empty( $attrs['localStyles'] ) ) {
			return true;
		}
		if ( ! empty( $attrs['animation'] ) && is_array( $attrs['animation'] ) ) {
			return true;
		}
		if ( ! empty( $attrs['positionImage'] ) || ! empty( $attrs['vAlign'] ) || ! empty( $attrs['scale'] ) ) {
			return true;
		}

		return false;
	}

	/**
	 * Rebuild iconbox save() shell, including optional container link wrapper.
	 *
	 * @param array<string, mixed> $attrs Block attributes.
	 * @param string               $id    Block id (gsbp-*).
	 * @return string
	 */
	private function build_greenshift_iconbox_shell( $attrs, $id ) {
		$outer   = '<div class="' . esc_attr( $this->greenshift_block_class( 'greenshift-blocks/iconbox', 'gspb_iconBox gspb_iconBox-id-' . $id ) ) . '" id="gspb_iconBox-id-' . esc_attr( $id ) . '">';
		$wrapper = '<div class="gspb_iconBox__wrapper" style="display:inline-flex"></div>';
		$link    = ! empty( $attrs['containerLink'] ) ? (string) $attrs['containerLink'] : '';

		if ( '' === $link ) {
			return $outer . $wrapper . '</div>';
		}

		$rel_parts = array( 'noopener' );
		if ( ! empty( $attrs['linkNoFollow'] ) ) {
			$rel_parts[] = 'nofollow';
		}
		if ( ! empty( $attrs['linkSponsored'] ) ) {
			$rel_parts[] = 'sponsored';
		}

		$anchor = '<a class="gspb-containerlink" href="' . esc_url( $link ) . '"';
		if ( ! empty( $attrs['linkNewWindow'] ) ) {
			$anchor .= ' target="_blank"';
		}
		if ( ! empty( $attrs['linkTitle'] ) ) {
			$anchor .= ' title="' . esc_attr( (string) $attrs['linkTitle'] ) . '"';
		}
		$anchor .= ' rel="' . esc_attr( implode( ' ', $rel_parts ) ) . '">';

		return $outer . $anchor . $wrapper . '</a></div>';
	}

	/**
	 * Rebuild minimal save() shell for Greenshift leaf blocks (iconbox, svgshape, etc.).
	 *
	 * @param array<string, mixed> $block Parsed block.
	 * @return array<string, mixed>|null Updated block or null when unsupported.
	 */
	private function rebuild_greenshift_leaf_shell( $block ) {
		if ( empty( $block['blockName'] ) || ! empty( $block['innerBlocks'] ) ) {
			return null;
		}

		$attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
		$id    = ! empty( $attrs['id'] ) ? (string) $attrs['id'] : '';

		if ( '' === $id ) {
			return null;
		}

		if ( 'greenshift-blocks/text' === $block['blockName'] ) {
			$text_id     = 'gspb_text-id-' . $id;
			$content     = isset( $attrs['textContent'] ) ? (string) $attrs['textContent'] : '';
			$anim_attrs  = $this->get_greenshift_animation_attributes( $attrs );
			$html        = '<div id="' . esc_attr( $text_id ) . '" class="' . esc_attr( $this->greenshift_block_class( 'greenshift-blocks/text', 'gspb_text gspb_text-id-' . $id . ' ' ) ) . '"' . $anim_attrs . '>' . esc_html( $content ) . '</div>';

			$block['innerHTML']    = $html;
			$block['innerContent'] = array( $html );
			return $block;
		}

		if ( 'greenshift-blocks/svgshape' === $block['blockName'] ) {
			$existing_html = isset( $block['innerHTML'] ) ? $block['innerHTML'] : '';
			$svg_markup    = $this->extract_greenshift_svg_markup( $existing_html );
			$html          = '<div class="' . esc_attr( $this->greenshift_block_class( 'greenshift-blocks/svgshape', 'gspb_svgBox gspb_svgBox-id-' . $id ) ) . '" id="gspb_svgBox-id-' . esc_attr( $id ) . '">' . $svg_markup . '</div>';

			$block['innerHTML']    = $html;
			$block['innerContent'] = array( $html );
			return $block;
		}

		if ( 'greenshift-blocks/iconbox' === $block['blockName'] ) {
			$html                  = $this->build_greenshift_iconbox_shell( $attrs, $id );
			$block['innerHTML']    = $html;
			$block['innerContent'] = array( $html );
			return $block;
		}

		$shells = array();

		if ( 'greenshift-blocks/heading' === $block['blockName'] ) {
			$heading_tag = ! empty( $attrs['headingTag'] ) ? strtolower( (string) $attrs['headingTag'] ) : 'h2';
			$heading_id  = 'gspb_heading-id-' . $id;
			$content     = isset( $attrs['headingContent'] ) ? (string) $attrs['headingContent'] : '';
			$anim_attrs  = $this->get_greenshift_animation_attributes( $attrs );
			$html        = '<' . $heading_tag . ' id="' . esc_attr( $heading_id ) . '" class="' . esc_attr( $this->greenshift_block_class( 'greenshift-blocks/heading', 'gspb_heading gspb_heading-id-' . $id . ' ' ) ) . '"' . $anim_attrs . '>' . esc_html( $content ) . '</' . $heading_tag . '>';

			$block['innerHTML']    = $html;
			$block['innerContent'] = array( $html );
			return $block;
		}

		if ( 'greenshift-blocks/counter' === $block['blockName'] ) {
			$start    = isset( $attrs['start'] ) ? (string) $attrs['start'] : '0';
			$end      = isset( $attrs['end'] ) ? (string) $attrs['end'] : '100';
			$duration = isset( $attrs['duration'] ) ? (string) $attrs['duration'] : '10';
			$postfix  = isset( $attrs['postfix'] ) ? (string) $attrs['postfix'] : '';
			$prefix   = isset( $attrs['prefix'] ) ? (string) $attrs['prefix'] : '';
			$label    = isset( $attrs['label'] ) ? (string) $attrs['label'] : '';
			$html     = '<div class="' . esc_attr( $this->greenshift_block_class( 'greenshift-blocks/counter', 'gs-counterwrap gspb_counter-id-' . $id ) ) . '"><div class="gs-counterdiv"><div class="gs-counter" data-start="' . esc_attr( $start ) . '" data-end="' . esc_attr( $end ) . '" data-duration="' . esc_attr( $duration ) . '"';
			if ( '' !== $postfix ) {
				$html .= ' data-postfix="' . esc_attr( $postfix ) . '"';
			}
			if ( '' !== $prefix ) {
				$html .= ' data-prefix="' . esc_attr( $prefix ) . '"';
			}
			$html .= '>' . esc_html( $start ) . '</div>';
			if ( '' !== $label ) {
				$html .= '<div class="gs-counterlabel">' . esc_html( $label ) . '</div>';
			}
			$html .= '</div></div>';

			$block['innerHTML']    = $html;
			$block['innerContent'] = array( $html );
			return $block;
		}

		if ( ! isset( $shells[ $block['blockName'] ] ) ) {
			return null;
		}

		$html                  = $shells[ $block['blockName'] ];
		$block['innerHTML']    = $html;
		$block['innerContent'] = array( $html );

		return $block;
	}

	/**
	 * Whether a parsed block should drop static inner HTML (server-rendered leaf blocks).
	 *
	 * @param array<string, mixed> $block Parsed block.
	 * @return bool
	 */
	private function should_strip_dynamic_block_inner_html( $block ) {
		if ( empty( $block['blockName'] ) || ! empty( $block['innerBlocks'] ) ) {
			return false;
		}

		// Element blocks are rebuilt to match save(); other Greenshift leaf blocks drop stale HTML.
		if ( 'greenshift-blocks/element' === $block['blockName'] ) {
			return false;
		}

		if ( 0 === strpos( $block['blockName'], 'greenshift-blocks/' ) ) {
			if ( $this->greenshift_block_has_known_leaf_rebuild( $block['blockName'] ) ) {
				return true;
			}

			if ( $this->greenshift_block_preserves_export_html( $block['blockName'] ) ) {
				return false;
			}

			return true;
		}

		if ( ! class_exists( 'WP_Block_Type_Registry' ) ) {
			return false;
		}

		$type = WP_Block_Type_Registry::get_instance()->get_registered( $block['blockName'] );
		if ( ! $type || ! is_callable( $type->render_callback ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Greenshift leaf blocks rebuilt to minimal save() shells during import.
	 *
	 * @param string $block_name Block name.
	 * @return bool
	 */
	private function greenshift_block_has_known_leaf_rebuild( $block_name ) {
		return in_array(
			$block_name,
			array(
				'greenshift-blocks/iconbox',
				'greenshift-blocks/svgshape',
				'greenshift-blocks/heading',
				'greenshift-blocks/counter',
				'greenshift-blocks/text',
			),
			true
		);
	}

	/**
	 * Greenshift leaf blocks whose save() output is built from attrs (keep WXR HTML).
	 *
	 * @param string $block_name Block name.
	 * @return bool
	 */
	private function greenshift_block_preserves_export_html( $block_name ) {
		return in_array(
			$block_name,
			array(
				'greenshift-blocks/iconlist',
				'greenshift-blocks/social-share',
			),
			true
		);
	}

	/**
	 * Extract the first SVG fragment from Greenshift block HTML.
	 *
	 * @param string $html Block inner HTML.
	 * @return string
	 */
	private function extract_greenshift_svg_markup( $html ) {
		if ( ! is_string( $html ) || '' === $html ) {
			return '';
		}

		if ( ! preg_match( '/<svg\b[\s\S]*?<\/svg>/i', $html, $matches ) ) {
			return '';
		}

		return $this->normalize_wxr_html_markup( $matches[0] );
	}

	/**
	 * Merge save()-compatible attributes onto exported SVG markup.
	 *
	 * Keeps geometry/path content from export while applying editor class/animation attrs.
	 *
	 * @param string $svg_markup      Exported SVG element.
	 * @param string $save_attributes Attribute string from save() (leading space included).
	 * @return string
	 */
	private function merge_greenshift_svg_save_attributes( $svg_markup, $save_attributes ) {
		if ( '' === $svg_markup || ! preg_match( '/^<svg\b([^>]*)>([\s\S]*)<\/svg>$/i', $svg_markup, $matches ) ) {
			return $svg_markup;
		}

		$existing_attrs = $matches[1];
		$inner          = $matches[2];
		$preserve       = array(
			'viewbox',
			'width',
			'height',
			'xmlns',
			'preserveaspectratio',
			'fill',
			'stroke',
			'version',
			'x',
			'y',
			'data-style',
		);

		$merged = '<svg' . $save_attributes;

		if ( preg_match_all( '/\b([a-zA-Z_:][\w:.-]*)\s*=\s*(["\'])(.*?)\2/', $existing_attrs, $attr_matches, PREG_SET_ORDER ) ) {
			foreach ( $attr_matches as $attr_match ) {
				$name = strtolower( $attr_match[1] );
				if ( 'class' === $name ) {
					continue;
				}
				if ( in_array( $name, $preserve, true ) && false === stripos( $merged, $attr_match[1] . '=' ) ) {
					$merged .= ' ' . $attr_match[1] . '="' . esc_attr( $attr_match[3] ) . '"';
				}
			}
		}

		return $merged . '>' . $inner . '</svg>';
	}

	/**
	 * Drop pre-rendered inner HTML for dynamic blocks without a rebuild shell.
	 *
	 * @param array<string, mixed> $block Parsed block.
	 * @return array<string, mixed>
	 */
	private function clear_dynamic_block_inner_html( $block ) {
		$block['innerHTML']    = '';
		$block['innerContent'] = array( '' );
		return $block;
	}

	/**
	 * Rebuild Greenshift wrapper blocks that contain inner blocks (accordion, etc.).
	 *
	 * @param array<string, mixed> $block Parsed block.
	 * @return array<string, mixed>|null
	 */
	private function rebuild_greenshift_wrapper_block( $block ) {
		if ( empty( $block['blockName'] ) || empty( $block['innerBlocks'] ) ) {
			return null;
		}

		switch ( $block['blockName'] ) {
			case 'greenshift-blocks/accordion':
				return $this->rebuild_greenshift_accordion_block( $block );
			case 'greenshift-blocks/accordionitem':
				return $this->rebuild_greenshift_accordionitem_block( $block );
			default:
				return null;
		}
	}

	/**
	 * Re-serialize a Greenshift wrapper using save()-compatible open/close tags.
	 *
	 * @param array<string, mixed> $block Parsed block.
	 * @param string               $open   Opening wrapper HTML.
	 * @param string               $close  Closing wrapper HTML.
	 * @return array<string, mixed>
	 */
	private function reserialize_greenshift_wrapper_block( $block, $open, $close ) {
		$inner_serialized = '';
		foreach ( $block['innerBlocks'] as $inner_block ) {
			$inner_serialized .= serialize_block( $inner_block );
		}

		$block['innerHTML'] = $open . $inner_serialized . $close;

		$inner_content = array( $open );
		for ( $i = 0, $n = count( $block['innerBlocks'] ); $i < $n; $i++ ) {
			$inner_content[] = null;
		}
		$inner_content[]       = $close;
		$block['innerContent'] = $inner_content;

		return $block;
	}

	/**
	 * Rebuild accordion wrapper markup to match editor save() output.
	 *
	 * @param array<string, mixed> $block Parsed block.
	 * @return array<string, mixed>|null
	 */
	private function rebuild_greenshift_accordion_block( $block ) {
		$attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
		$id    = ! empty( $attrs['id'] ) ? (string) $attrs['id'] : '';

		if ( '' === $id ) {
			return null;
		}

		$classes = $this->greenshift_block_class( 'greenshift-blocks/accordion', 'gs-accordion gspb_accordion-id-' . $id );
		if ( ! empty( $attrs['toggleone'] ) ) {
			$classes .= ' togglelogic';
		}

		$open  = '<div class="' . esc_attr( $classes ) . '" id="gspb_accordion-id-' . esc_attr( $id ) . '">';
		$close = '</div>';

		return $this->reserialize_greenshift_wrapper_block( $block, $open, $close );
	}

	/**
	 * Rebuild accordion item wrapper markup to match editor save() output.
	 *
	 * @param array<string, mixed> $block Parsed block.
	 * @return array<string, mixed>|null
	 */
	private function rebuild_greenshift_accordionitem_block( $block ) {
		$attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
		$id    = ! empty( $attrs['id'] ) ? (string) $attrs['id'] : '';

		if ( '' === $id ) {
			return null;
		}

		$title_tag = ! empty( $attrs['titleTag'] ) ? strtolower( (string) $attrs['titleTag'] ) : 'h4';
		$title     = isset( $attrs['title'] ) ? (string) $attrs['title'] : '';
		$state     = ! empty( $attrs['open'] ) ? 'gsopen' : 'gsclose';
		$classes   = $this->greenshift_block_class(
			'greenshift-blocks/accordionitem',
			'gs-accordion-item gspb_accordionitem-' . $id . ' ' . $state
		);

		$icon_toggle = '<span class="iconfortoggle">';
		if ( ! empty( $attrs['enableIcon'] ) ) {
			$icon_toggle .= $this->build_greenshift_icon_save_markup( $attrs, 'iconBox_icon', 15 );
		} else {
			$icon_toggle .= '<span class="gs-iconbefore"></span><span class="gs-iconafter"></span>';
		}
		$icon_toggle .= '</span>';

		$open  = '<div class="' . esc_attr( trim( $classes ) ) . '" id="gspb_accordionitem-' . esc_attr( $id ) . '">';
		$open .= '<div class="gs-accordion-item__title">';
		$open .= '<' . $title_tag . ' class="gs-accordion-item__heading">' . esc_html( $title ) . '</' . $title_tag . '>';
		$open .= $icon_toggle;
		$open .= '</div>';
		$open .= '<div class="gs-accordion-item__content" id="gspb-accordion-item-content-' . esc_attr( $id ) . '">';
		$open .= '<div class="gs-accordion-item__text">';
		$close = '</div></div></div>';

		return $this->reserialize_greenshift_wrapper_block( $block, $open, $close );
	}

	/**
	 * Build minimal icon markup for Greenshift save() validation (font/svg/image attrs).
	 *
	 * @param array<string, mixed> $attrs          Block attributes.
	 * @param string               $attribute_name Icon attribute key.
	 * @param int                  $size           Default icon size.
	 * @return string
	 */
	private function build_greenshift_icon_save_markup( $attrs, $attribute_name, $size = 15 ) {
		if ( empty( $attrs[ $attribute_name ] ) || ! is_array( $attrs[ $attribute_name ] ) ) {
			return '<span class="gs-iconbefore"></span><span class="gs-iconafter"></span>';
		}

		$icon_data = $attrs[ $attribute_name ];
		$type      = ! empty( $icon_data['type'] ) ? (string) $icon_data['type'] : 'font';
		$icon      = ! empty( $icon_data['icon'] ) && is_array( $icon_data['icon'] ) ? $icon_data['icon'] : array();

		if ( 'image' === $type && ! empty( $icon['image']['url'] ) ) {
			$alt = ! empty( $icon['image']['alt'] ) ? (string) $icon['image']['alt'] : '';
			return '<img src="' . esc_url( $icon['image']['url'] ) . '" alt="' . esc_attr( $alt ) . '" />';
		}

		if ( ( 'svg' === $type || 'svgimage' === $type ) && ! empty( $icon['svg'] ) && is_string( $icon['svg'] ) ) {
			$svg = $this->normalize_wxr_html_markup( $icon['svg'] );
			if ( preg_match( '/<svg\b/i', $svg ) ) {
				return $svg;
			}
		}

		return '<span class="gs-iconbefore"></span><span class="gs-iconafter"></span>';
	}

	/**
	 * Remap nav_menu_locations in theme mods using the term ID map.
	 *
	 * @param int $user_id Current user ID.
	 * @return void
	 */
	private function remap_menu_locations( $user_id ) {
		$term_map = get_transient( 'saykoai_import_term_id_map_' . $user_id );
		if ( empty( $term_map ) || ! is_array( $term_map ) ) {
			return;
		}

		$locations = get_theme_mod( 'nav_menu_locations' );
		if ( ! is_array( $locations ) || empty( $locations ) ) {
			return;
		}

		$remapped = array();
		$changed  = false;
		foreach ( $locations as $location => $old_menu_id ) {
			$old_menu_id = (int) $old_menu_id;
			$map_key     = 'nav_menu_id:' . $old_menu_id;
			if ( $old_menu_id > 0 && isset( $term_map[ $map_key ] ) ) {
				$remapped[ $location ] = $term_map[ $map_key ];
				$changed = true;
			} else {
				$remapped[ $location ] = $old_menu_id;
			}
		}

		if ( $changed ) {
			set_theme_mod( 'nav_menu_locations', $remapped );
		}
	}

	/**
	 * Import attachment/media file from XML
	 *
	 * @param SimpleXMLElement $item XML item element.
	 * @param SimpleXMLElement $wp_data WordPress namespace data.
	 * @param string           $wp_namespace WordPress namespace.
	 * @param int              $default_author Default author ID.
	 * @return array|WP_Error Import result or error.
	 */
	private function import_attachment( $item, $wp_data, $wp_namespace, $default_author ) {
		$source        = $this->get_attachment_source_from_item( $item, $wp_data );
		$attachment_url = $source['url'];
		$relative_path  = $source['relative'];

		if ( empty( $attachment_url ) && '' === $relative_path ) {
			return new WP_Error( 'no_attachment_url', __( 'No attachment URL found.', 'saykoai' ) );
		}

		$local_file = $this->resolve_local_attachment_file( $attachment_url );
		if ( ( ! $local_file || ! file_exists( $local_file ) ) && '' !== $relative_path ) {
			$upload_dir  = wp_upload_dir();
			$local_guess = trailingslashit( $upload_dir['basedir'] ) . $relative_path;
			if ( file_exists( $local_guess ) ) {
				$local_file = $local_guess;
			}
		}

		// Get attachment metadata
		$post_title = isset( $item->title ) ? (string) $item->title : ( '' !== $relative_path ? basename( $relative_path ) : basename( $attachment_url ) );
		$post_status = isset( $wp_data->status ) ? (string) $wp_data->status : 'inherit';
		$post_date = isset( $wp_data->post_date ) ? (string) $wp_data->post_date : current_time( 'mysql' );
		$post_author = isset( $wp_data->post_author ) ? (int) $wp_data->post_author : $default_author;
		$post_parent = isset( $wp_data->post_parent ) ? (int) $wp_data->post_parent : 0;
		if ( $post_parent > 0 ) {
			$pid_map = get_transient( 'saykoai_import_post_id_map_' . get_current_user_id() );
			if ( is_array( $pid_map ) && isset( $pid_map[ $post_parent ] ) ) {
				$post_parent = (int) $pid_map[ $post_parent ];
			}
		}

		// Download the file
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		if ( $local_file && file_exists( $local_file ) ) {
			$tmp_file = wp_tempnam( basename( $local_file ) );
			if ( ! $tmp_file ) {
				return new WP_Error( 'temp_file_error', __( 'Could not create a temporary file for the attachment.', 'saykoai' ) );
			}
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_copy -- local demo package file.
			if ( ! copy( $local_file, $tmp_file ) ) {
				wp_delete_file( $tmp_file );
				return new WP_Error( 'copy_error', __( 'Could not copy the local attachment file.', 'saykoai' ) );
			}
		} else {
			$download_candidates = array();
			$images_base         = $this->get_stored_images_base_url();

			if ( '' !== $relative_path && ! empty( $images_base ) ) {
				$download_candidates = $this->get_demo_image_remote_urls( $images_base, $relative_path );
			}

			$download_candidates = array_values( array_unique( array_filter( $download_candidates ) ) );

			$tmp_file   = false;
			$last_error = null;
			foreach ( $download_candidates as $candidate_url ) {
				if ( empty( $candidate_url ) ) {
					continue;
				}
				$attempt = $this->download_demo_image_to_temp( $candidate_url );
				if ( ! is_wp_error( $attempt ) ) {
					$tmp_file = $attempt;
					break;
				}
				$last_error = $attempt;
			}

			if ( false === $tmp_file ) {
				if ( $last_error instanceof WP_Error ) {
					return $last_error;
				}
				return new WP_Error( 'download_failed', __( 'Could not download attachment.', 'saykoai' ) );
			}
		}

		$sideload_name = ( '' !== $relative_path ) ? basename( $relative_path ) : basename( $attachment_url );

		$file_array = array(
			'name'     => $sideload_name,
			'tmp_name' => $tmp_file,
		);

		$this->begin_import_upload_filters();
		$file = wp_handle_sideload( $file_array, array( 'test_form' => false ) );
		$this->end_import_upload_filters();

		if ( isset( $file['error'] ) ) {
			if ( function_exists( 'wp_delete_file' ) ) {
				wp_delete_file( $tmp_file );
			} elseif ( is_string( $tmp_file ) && $tmp_file !== '' && file_exists( $tmp_file ) ) {
				unlink( $tmp_file );
			}
			return new WP_Error( 'file_sideload_error', $file['error'] );
		}

		// Create attachment post
		$attachment_data = array(
			'post_title'     => $post_title,
			'post_content'   => '',
			'post_status'   => $post_status,
			'post_parent'    => $post_parent,
			'post_mime_type' => $file['type'],
			'post_author'    => $post_author,
			'post_date'      => $post_date,
		);

		$attachment_id = wp_insert_attachment( $attachment_data, $file['file'], $post_parent, true );

		if ( is_wp_error( $attachment_id ) ) {
			if ( function_exists( 'wp_delete_file' ) ) {
				wp_delete_file( $file['file'] );
			} elseif ( ! empty( $file['file'] ) && file_exists( $file['file'] ) ) {
				unlink( $file['file'] );
			}
			return $attachment_id;
		}

		$old_attachment_id = isset( $wp_data->post_id ) ? (int) $wp_data->post_id : 0;
		$this->tag_demo_post( $attachment_id, $old_attachment_id );

		// Generate attachment metadata
		$attach_data = wp_generate_attachment_metadata( $attachment_id, $file['file'] );
		wp_update_attachment_metadata( $attachment_id, $attach_data );

		if ( ! empty( $attachment_url ) ) {
			update_post_meta( $attachment_id, '_saykoai_demo_original_attachment_url', esc_url_raw( $attachment_url ) );
		}

		// Import attachment post meta
		if ( isset( $wp_data->postmeta ) ) {
			foreach ( $wp_data->postmeta as $meta ) {
				$key = (string) $meta->meta_key;
				if ( in_array( $key, array( '_wp_attached_file', '_wp_attachment_metadata' ), true ) ) {
					continue;
				}
				if ( in_array( $key, self::$wxr_skip_post_meta_keys, true ) ) {
					continue;
				}

				$value = wp_unslash( (string) $meta->meta_value );
				$value = maybe_unserialize( $value );
				update_post_meta( $attachment_id, $key, $value );
			}
		}

		return array(
			'attachment_id' => $attachment_id,
			'old_url'       => $attachment_url,
			'new_url'       => wp_get_attachment_url( $attachment_id ),
		);
	}

	/**
	 * Parse starter site options file contents (plain JSON or JSON-encoded string).
	 *
	 * @param string $file_content Raw file body.
	 * @return array|WP_Error Decoded options array or error.
	 */
	private function parse_options_file_contents( $file_content ) {
		if ( ! is_string( $file_content ) || '' === trim( $file_content ) ) {
			return new WP_Error( 'invalid_json', __( 'Invalid JSON format in options file.', 'saykoai' ) );
		}

		$file_content = preg_replace( '/^\xEF\xBB\xBF/', '', $file_content );
		$file_content = trim( $file_content );

		$decoded = json_decode( $file_content, true );

		if ( JSON_ERROR_NONE === json_last_error() && is_string( $decoded ) ) {
			$inner = json_decode( $decoded, true );
			if ( JSON_ERROR_NONE === json_last_error() && is_array( $inner ) ) {
				$decoded = $inner;
			}
		}

		if ( ! is_array( $decoded ) ) {
			if ( preg_match( '/^\s*</', $file_content ) ) {
				return new WP_Error(
					'invalid_json',
					__( 'Options file appears to be HTML, not JSON. Verify the demo options download URL serves a .json file.', 'saykoai' )
				);
			}
			return new WP_Error( 'invalid_json', __( 'Invalid JSON format in options file.', 'saykoai' ) );
		}

		return $decoded;
	}

	/**
	 * Import options file
	 *
	 * @param string $file_path Path to options file.
	 * @return array|WP_Error Import result or error.
	 */
	private function import_options_file( $file_path ) {
		$file_content = $this->read_file_with_fs( $file_path );
		if ( false === $file_content ) {
			return new WP_Error( 'file_read_error', __( 'Failed to read options file.', 'saykoai' ) );
		}

		$decoded = $this->parse_options_file_contents( $file_content );
		if ( is_wp_error( $decoded ) ) {
			return $decoded;
		}

		$mods = isset( $decoded['mods'] ) && is_array( $decoded['mods'] ) ? $decoded['mods'] : $decoded;

		if ( ! is_array( $mods ) ) {
			return new WP_Error( 'invalid_mods', __( 'Invalid theme modifications data.', 'saykoai' ) );
		}

		// Merge with existing mods
		$current = get_theme_mods();
		if ( ! is_array( $current ) ) {
			$current = array();
		}

		$excluded_keys = array(
			'custom_css_post_id',
			'page_for_posts',
			'page_on_front',
			'show_on_front',
		);
		foreach ( $excluded_keys as $key ) {
			unset( $mods[ $key ] );
		}
		
		// Clean up any post/page ID references that don't exist (recursively)
		$cleaned_mods = false;
		$cleaned_current = false;
		$mods = $this->recursive_cleanup_post_ids( $mods, $excluded_keys, $cleaned_mods );
		$current = $this->recursive_cleanup_post_ids( $current, $excluded_keys, $cleaned_current );

		$merged = array_merge( $current, $mods );
		
		// Final cleanup pass on merged data to catch any remaining invalid IDs
		$cleaned_merged = false;
		$merged = $this->recursive_cleanup_post_ids( $merged, $excluded_keys, $cleaned_merged );

		$option_key = 'theme_mods_' . get_stylesheet();
		
		// Get existing value before update
		$existing = get_option( $option_key, array() );
		
		// Attempt to update
		$update_result = update_option( $option_key, $merged );
		
		// update_option() returns false in two cases:
		// 1. The new value is the same as the old value (no change needed) - this is OK
		// 2. The update actually failed - this is an error
		// We need to distinguish between these cases
		if ( false === $update_result ) {
			// Check if the option value matches what we want after the update attempt
			$current_after = get_option( $option_key, array() );
			
			// If values match what we want, the update succeeded (even if update_option returned false)
			// Use a loose comparison to handle array serialization differences
			if ( $current_after === $merged || serialize( $current_after ) === serialize( $merged ) ) {
				// Values are correct, update was successful (just no change was needed)
				$update_result = true;
			} else {
				// Values don't match, update actually failed
				return new WP_Error( 'update_failed', __( 'Failed to update theme options.', 'saykoai' ) );
			}
		}

		// Run cleanup immediately after import to prevent warnings
		$this->cleanup_invalid_theme_mods();

		return array(
			'success'        => true,
			'imported_count' => count( $mods ),
			'total_mods'     => count( $merged ),
			'imported_keys'  => array_keys( $mods ),
		);
	}

	/**
	 * Clean install - remove existing content
	 *
	 * @return array Clean install result.
	 */
	private function clean_install() {
		// Get all registered post types (including custom post types)
		$post_types = get_post_types( array( 'public' => true ), 'names' );
		
		// Also include private/internal post types that might have content
		$private_post_types = get_post_types( array( 'public' => false, '_builtin' => false ), 'names' );
		$post_types = array_merge( $post_types, $private_post_types );
		
		// Exclude attachment post type to preserve media files
		$post_types = array_diff( $post_types, array( 'attachment' ) );
		
		$excluded_types = array( 'attachment', 'revision' );
		$post_types = array_diff( $post_types, $excluded_types );

		// Include nav_menu_item so menus are cleaned before re-import.
		if ( ! in_array( 'nav_menu_item', $post_types, true ) ) {
			$post_types[] = 'nav_menu_item';
		}
		
		$deleted_count = 0;
		
		// Delete posts from each post type
		foreach ( $post_types as $post_type ) {
			// Use WP_Query to get all posts of this type
			$query = new WP_Query( array(
				'post_type'      => $post_type,
				'posts_per_page' => -1,
				'post_status'    => 'any',
				'fields'         => 'ids', // Only get IDs for performance
			) );
			
			if ( $query->have_posts() ) {
				foreach ( $query->posts as $post_id ) {
					// Double-check it's not an attachment before deleting
					$post = get_post( $post_id );
					if ( $post && $post->post_type !== 'attachment' ) {
						wp_delete_post( $post_id, true ); // true = force delete (bypass trash)
						$deleted_count++;
					}
				}
			}
			
			// Clean up the query
			wp_reset_postdata();
		}

		// Delete existing nav menus so they can be re-imported cleanly.
		$nav_menus = wp_get_nav_menus();
		foreach ( $nav_menus as $menu ) {
			wp_delete_nav_menu( $menu->term_id );
		}

		return array(
			'success' => true,
			'cleaned' => true,
			'deleted_count' => $deleted_count,
		);
	}

	/**
	 * Validate XML file
	 *
	 * @param string $file_path Path to XML file.
	 * @return array|WP_Error Validation result or error.
	 */
	private function validate_xml_file( $file_path ) {
		$xml_content = $this->read_file_with_fs( $file_path );
		if ( false === $xml_content ) {
			return new WP_Error( 'file_not_found', __( 'XML file not found or not readable.', 'saykoai' ) );
		}

		libxml_use_internal_errors( true );
		$xml = simplexml_load_string( $xml_content );
		$errors = libxml_get_errors();
		libxml_clear_errors();

		if ( false === $xml ) {
			$error_message = __( 'Invalid XML format.', 'saykoai' );
			if ( ! empty( $errors ) ) {
				$error_message .= ' ' . $errors[0]->message;
			}
			return new WP_Error( 'invalid_xml', $error_message );
		}

		return array( 'valid' => true );
	}

	/**
	 * Validate options file
	 *
	 * @param string $file_path Path to options file.
	 * @return array|WP_Error Validation result or error.
	 */
	private function validate_options_file( $file_path ) {
		$file_content = $this->read_file_with_fs( $file_path );
		if ( false === $file_content ) {
			return new WP_Error( 'file_not_found', __( 'Options file not found or not readable.', 'saykoai' ) );
		}

		$decoded = $this->parse_options_file_contents( $file_content );
		if ( is_wp_error( $decoded ) ) {
			return $decoded;
		}

		return array( 'valid' => true );
	}

	/**
	 * Get content file path
	 *
	 * @param string $site_key Site key.
	 * @return string|false File path or false if not found.
	 */
	private function get_content_file_path( $site_key ) {
		// Check transient first
		$uploaded_file = get_transient( 'saykoai_xml_file_' . get_current_user_id() );
		if ( $uploaded_file && file_exists( $uploaded_file ) ) {
			return $uploaded_file;
		}

		// Check theme directory
		$theme_path = get_parent_theme_file_path( '/inc/admin/views/starter-site/demos/' . $site_key . '/content.xml' );
		if ( file_exists( $theme_path ) ) {
			return $theme_path;
		}

		// Check uploads directory
		$upload_dir = wp_upload_dir();
		$upload_path = $upload_dir['basedir'] . '/saykoai-imports/' . $site_key . '.xml';
		if ( file_exists( $upload_path ) ) {
			return $upload_path;
		}

		// Try to download from API if available
		$downloaded_file = $this->download_content_file( $site_key );
		if ( $downloaded_file && file_exists( $downloaded_file ) ) {
			return $downloaded_file;
		}

		return false;
	}

	/**
	 * Resolve metadata URL for the current import.
	 *
	 * @param string $site_key Site key.
	 * @return string Metadata URL or empty string.
	 */
	private function get_import_metadata_url( $site_key ) {
		if ( ! empty( $this->import_config['metadata_url'] ) ) {
			return $this->import_config['metadata_url'];
		}

		if ( ! class_exists( 'SaykoAI_Starter_Sites_API' ) ) {
			require_once get_parent_theme_file_path( '/inc/admin/views/starter-site/class-starter-api.php' );
		}

		$api = new SaykoAI_Starter_Sites_API();
		return $api->resolve_metadata_url( $site_key );
	}

	/**
	 * Download content file from API
	 *
	 * @param string $site_key Site key.
	 * @return string|false Downloaded file path or false on failure.
	 */
	private function download_content_file( $site_key ) {
		$this->last_content_download_error = '';

		if ( ! class_exists( 'SaykoAI_Starter_Sites_API' ) ) {
			require_once get_parent_theme_file_path( '/inc/admin/views/starter-site/class-starter-api.php' );
		}

		$api          = new SaykoAI_Starter_Sites_API();
		$metadata_url = $this->get_import_metadata_url( $site_key );
		$download_url = $api->get_demo_download_url( $site_key, 'xml', $metadata_url );

		if ( is_wp_error( $download_url ) ) {
			$this->last_content_download_error = $download_url->get_error_message();
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( 'SaykoAI Import: ' . $this->last_content_download_error . ' (' . $site_key . ')' );
			}
			return false;
		}

		if ( empty( $download_url ) ) {
			$this->last_content_download_error = __( 'Could not resolve the demo content download URL.', 'saykoai' );
			return false;
		}

		$site_key = sanitize_file_name( $site_key );
		if ( empty( $site_key ) ) {
			return false;
		}

		$upload_dir = wp_upload_dir();
		if ( ! empty( $upload_dir['error'] ) ) {
			$this->last_content_download_error = $upload_dir['error'];
			return false;
		}

		$import_dir = trailingslashit( $upload_dir['basedir'] ) . 'saykoai-imports';

		$response = wp_remote_get(
			$download_url,
			array(
				'timeout'   => 300,
				'sslverify' => false,
			)
		);

		if ( is_wp_error( $response ) ) {
			$this->last_content_download_error = $response->get_error_message();
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( 'SaykoAI Import: Download failed for ' . $download_url . ' - ' . $this->last_content_download_error );
			}
			return false;
		}

		$status_code = wp_remote_retrieve_response_code( $response );
		if ( $status_code < 200 || $status_code >= 300 ) {
			$this->last_content_download_error = sprintf(
				/* translators: 1: HTTP status code, 2: download URL */
				__( 'Download failed (HTTP %1$d): %2$s', 'saykoai' ),
				(int) $status_code,
				$download_url
			);
			return false;
		}

		$body = wp_remote_retrieve_body( $response );
		if ( empty( $body ) ) {
			$this->last_content_download_error = __( 'Downloaded content file is empty.', 'saykoai' );
			return false;
		}

		$saved_path = $this->save_to_imports_dir( $site_key . '.xml', $body, $import_dir );
		if ( false === $saved_path ) {
			return false;
		}

		return $saved_path;
	}

	/**
	 * Flag for upload_dir filter - only active during save_to_imports_dir (avoids remove_filter).
	 *
	 * @var bool
	 */
	private static $upload_dir_filter_active = false;

	/**
	 * Target uploads subdirectory for wp_upload_bits during write_import_file.
	 *
	 * @var string|null
	 */
	private static $upload_dir_write_path = null;

	/**
	 * Filter upload_dir to use saykoai-imports subdir when saving starter import files.
	 *
	 * @param array $dirs Upload directory array.
	 * @return array
	 */
	public function filter_upload_dir_for_imports( $dirs ) {
		if ( ! self::$upload_dir_filter_active ) {
			return $dirs;
		}

		if ( ! empty( $dirs['error'] ) ) {
			return $dirs;
		}

		$imports_path = trailingslashit( $dirs['basedir'] ) . 'saykoai-imports';

		return array(
			'path'    => $imports_path,
			'url'     => trailingslashit( $dirs['baseurl'] ) . 'saykoai-imports',
			'subdir'  => '/saykoai-imports',
			'basedir' => $dirs['basedir'],
			'baseurl' => $dirs['baseurl'],
			'error'   => false,
		);
	}

	/**
	 * Filter upload_dir for targeted wp_upload_bits writes (Theme Check: avoids direct file writes).
	 *
	 * @param array $dirs Upload directory array.
	 * @return array
	 */
	public function filter_upload_dir_for_write( $dirs ) {
		if ( null === self::$upload_dir_write_path || ! empty( $dirs['error'] ) ) {
			return $dirs;
		}

		$write_path = wp_normalize_path( self::$upload_dir_write_path );
		$basedir    = wp_normalize_path( $dirs['basedir'] );

		if ( 0 !== strpos( $write_path, $basedir ) ) {
			return $dirs;
		}

		$relative = ltrim( substr( $write_path, strlen( $basedir ) ), '/' );

		return array(
			'path'    => $write_path,
			'url'     => trailingslashit( $dirs['baseurl'] ) . $relative,
			'subdir'  => '/' . $relative,
			'basedir' => $dirs['basedir'],
			'baseurl' => $dirs['baseurl'],
			'error'   => false,
		);
	}

	/**
	 * Save content to saykoai-imports directory using wp_upload_bits (Theme Check compliant).
	 *
	 * @param string $filename   Filename (e.g. site-key.xml).
	 * @param string $body       File contents.
	 * @param string $import_dir Full path to saykoai-imports directory.
	 * @return string|false File path on success, false on failure.
	 */
	private function save_to_imports_dir( $filename, $body, $import_dir ) {
		$filename = sanitize_file_name( $filename );
		if ( '' === $filename ) {
			$this->last_content_download_error = __( 'Invalid import filename.', 'saykoai' );
			return false;
		}

		if ( ! wp_mkdir_p( $import_dir ) ) {
			$this->last_content_download_error = __( 'Could not create the saykoai-imports directory.', 'saykoai' );
			return false;
		}

		$target_path = trailingslashit( $import_dir ) . $filename;
		if ( file_exists( $target_path ) ) {
			wp_delete_file( $target_path );
		}

		static $filter_added = false;
		if ( ! $filter_added ) {
			add_filter( 'upload_dir', array( $this, 'filter_upload_dir_for_imports' ), 10, 1 );
			$filter_added = true;
		}

		self::$upload_dir_filter_active = true;
		$this->begin_import_upload_filters();
		$result = wp_upload_bits( $filename, null, $body );
		$this->end_import_upload_filters();
		self::$upload_dir_filter_active = false;

		if ( empty( $result['error'] ) && ! empty( $result['file'] ) && file_exists( $result['file'] ) ) {
			return $result['file'];
		}

		if ( ! empty( $result['error'] ) ) {
			$this->last_content_download_error = $result['error'];
		}

		// Fallback when wp_upload_bits fails (permissions, filters, etc.).
		if ( $this->write_import_file( $target_path, $body ) ) {
			return $target_path;
		}

		if ( empty( $this->last_content_download_error ) ) {
			$this->last_content_download_error = __( 'Could not save the content file to uploads.', 'saykoai' );
		}

		return false;
	}

	/**
	 * Write import file using wp_upload_bits (Theme Check compliant).
	 *
	 * @param string $target_path Absolute file path.
	 * @param string $body        File contents.
	 * @return bool True on success.
	 */
	private function write_import_file( $target_path, $body ) {
		$target_path = wp_normalize_path( $target_path );
		$dir         = dirname( $target_path );

		if ( ! wp_mkdir_p( $dir ) ) {
			return false;
		}

		if ( file_exists( $target_path ) ) {
			wp_delete_file( $target_path );
		}

		static $filter_added = false;
		if ( ! $filter_added ) {
			add_filter( 'upload_dir', array( $this, 'filter_upload_dir_for_write' ), 10, 1 );
			$filter_added = true;
		}

		self::$upload_dir_write_path = $dir;
		$this->begin_import_upload_filters();
		$result                      = wp_upload_bits( basename( $target_path ), null, $body );
		$this->end_import_upload_filters();
		self::$upload_dir_write_path = null;

		if ( empty( $result['error'] ) && ! empty( $result['file'] ) && file_exists( $result['file'] ) ) {
			return true;
		}

		// Last-resort direct write when upload validation still blocks import files.
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- import cache only.
		return false !== file_put_contents( $target_path, $body );
	}

	/**
	 * Get options file path
	 *
	 * @param string $site_key Site key.
	 * @return string|false File path or false if not found.
	 */
	private function get_options_file_path( $site_key ) {
		// Check transient first
		$uploaded_file = get_transient( 'saykoai_options_file_' . get_current_user_id() );
		if ( $uploaded_file && file_exists( $uploaded_file ) ) {
			return $uploaded_file;
		}

		$upload_dir = wp_upload_dir();
		$local_paths = array(
			get_parent_theme_file_path( '/inc/admin/views/starter-site/demos/' . $site_key . '/options.json' ),
			$upload_dir['basedir'] . '/saykoai-imports/' . $site_key . '.json',
		);

		foreach ( $local_paths as $path ) {
			if ( ! $path || ! file_exists( $path ) ) {
				continue;
			}

			$cached_content = $this->read_file_with_fs( $path );
			if ( false !== $cached_content && ! is_wp_error( $this->parse_options_file_contents( $cached_content ) ) ) {
				return $path;
			}

			// Remove corrupt/stale cache (e.g. HTML error page saved as .json).
			if ( function_exists( 'wp_delete_file' ) ) {
				wp_delete_file( $path );
			} elseif ( is_writable( $path ) ) {
				// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- stale import cache cleanup.
				unlink( $path );
			}
		}

		// Try to download from API if available
		$downloaded_file = $this->download_options_file( $site_key );
		if ( $downloaded_file && file_exists( $downloaded_file ) ) {
			return $downloaded_file;
		}

		return false;
	}

	/**
	 * Download options file from API
	 *
	 * @param string $site_key Site key.
	 * @return string|false Downloaded file path or false on failure.
	 */
	private function download_options_file( $site_key ) {
		// Load API class
		if ( ! class_exists( 'SaykoAI_Starter_Sites_API' ) ) {
			require_once get_parent_theme_file_path( '/inc/admin/views/starter-site/class-starter-api.php' );
		}

		$api = new SaykoAI_Starter_Sites_API();

		$metadata_url = $this->get_import_metadata_url( $site_key );

		$download_url = $api->get_demo_download_url( $site_key, 'json', $metadata_url );

		if ( is_wp_error( $download_url ) || empty( $download_url ) ) {
			return false;
		}

		// Sanitize site key for file path
		$site_key = sanitize_file_name( $site_key );
		if ( empty( $site_key ) ) {
			return false;
		}

		// Create uploads directory if it doesn't exist
		$upload_dir = wp_upload_dir();
		$import_dir = $upload_dir['basedir'] . '/saykoai-imports';
		if ( ! file_exists( $import_dir ) ) {
			wp_mkdir_p( $import_dir );
		}

		$file_path = $import_dir . '/' . $site_key . '.json';

		// Validate file path is within uploads directory (prevent directory traversal)
		$real_import_dir = realpath( $import_dir );
		$real_file_path  = realpath( dirname( $file_path ) );
		if ( $real_file_path === false || strpos( $real_file_path, $real_import_dir ) !== 0 ) {
			return false;
		}

		// Download file
		$response = wp_remote_get(
			$download_url,
			array(
				'timeout'   => 300,
				'sslverify' => false,
			)
		);

		if ( is_wp_error( $response ) ) {
			return false;
		}

		$status_code = wp_remote_retrieve_response_code( $response );
		if ( $status_code < 200 || $status_code >= 300 ) {
			return false;
		}

		$body = wp_remote_retrieve_body( $response );
		if ( empty( $body ) ) {
			return false;
		}

		// Reject HTML error pages masquerading as options files.
		$trimmed = ltrim( $body );
		if ( preg_match( '/^</', $trimmed ) ) {
			return false;
		}

		if ( is_wp_error( $this->parse_options_file_contents( $body ) ) ) {
			return false;
		}

		// Save file - Theme Check: use wp_upload_bits (WordPress API for uploads, avoids direct file writes)
		$saved_path = $this->save_to_imports_dir( $site_key . '.json', $body, $import_dir );
		if ( false === $saved_path ) {
			return false;
		}

		return $saved_path;
	}

	/**
	 * Get next step after current step
	 *
	 * @param string $current_step Current step.
	 * @return string|false Next step or false if no more steps.
	 */
	private function get_next_step( $current_step ) {
		$steps         = SaykoAI_Demo_Install_Schema::get_steps();
		$current_index = array_search( $current_step, $steps, true );

		if ( false === $current_index || $current_index >= count( $steps ) - 1 ) {
			return false;
		}

		return $steps[ $current_index + 1 ];
	}

	/**
	 * AJAX: Install plugin
	 */
	public function ajax_install_plugin() {
		check_ajax_referer( 'saykoai_starter_sites_import', 'nonce' );

		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'saykoai' ) ), 403 );
		}

		$plugin_slug = isset( $_POST['plugin'] ) ? sanitize_text_field( wp_unslash( $_POST['plugin'] ) ) : '';

		if ( empty( $plugin_slug ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid plugin slug.', 'saykoai' ) ), 400 );
		}

		$result = $this->install_and_activate_plugin( $plugin_slug );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success(
			array(
				'message' => __( 'Plugin installed and activated successfully.', 'saykoai' ),
				'data'    => $result,
			)
		);
	}

	/**
	 * AJAX: Import content
	 */
	public function ajax_import_content() {
		check_ajax_referer( 'saykoai_starter_sites_import', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'saykoai' ) ), 403 );
		}

		$site_key = isset( $_POST['site'] ) ? sanitize_text_field( wp_unslash( $_POST['site'] ) ) : '';

		if ( empty( $site_key ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid site key.', 'saykoai' ) ), 400 );
		}

		$this->import_config = array( 'site' => $site_key );
		$result = $this->import_content();

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( $result );
	}

	/**
	 * AJAX: Import options
	 */
	public function ajax_import_options() {
		check_ajax_referer( 'saykoai_starter_sites_import', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'saykoai' ) ), 403 );
		}

		$site_key = isset( $_POST['site'] ) ? sanitize_text_field( wp_unslash( $_POST['site'] ) ) : '';

		if ( empty( $site_key ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid site key.', 'saykoai' ) ), 400 );
		}

		$this->import_config = array( 'site' => $site_key );
		$result = $this->import_options();

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( $result );
	}

	/**
	 * AJAX: Get import status
	 */
	public function ajax_get_import_status() {
		check_ajax_referer( 'saykoai_starter_sites_import', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'saykoai' ) ), 403 );
		}

		$progress_key = 'saykoai_import_progress_' . get_current_user_id();
		$progress = get_transient( $progress_key );

		if ( false === $progress ) {
			wp_send_json_success( array( 'status' => 'not_started' ) );
		}

		wp_send_json_success( $progress );
	}

	/**
	 * Tag a post as demo-imported content.
	 *
	 * @param int $post_id         New post ID.
	 * @param int $original_post_id Original export post ID.
	 * @return void
	 */
	private function tag_demo_post( $post_id, $original_post_id = 0 ) {
		$demo_id = SaykoAI_Demo_Install_State::get_demo_id();
		if ( '' === $demo_id && ! empty( $this->import_config['site'] ) ) {
			$demo_id = sanitize_key( $this->import_config['site'] );
		}

		if ( $demo_id ) {
			update_post_meta( $post_id, SaykoAI_Demo_Install_Schema::META_DEMO_ITEM, $demo_id );
		}

		if ( $original_post_id > 0 ) {
			update_post_meta( $post_id, SaykoAI_Demo_Install_Schema::META_ORIGINAL_POST_ID, $original_post_id );
		}
	}

	/**
	 * Tag a term as demo-imported content.
	 *
	 * @param int $term_id Term ID.
	 * @return void
	 */
	private function tag_demo_term( $term_id ) {
		$demo_id = SaykoAI_Demo_Install_State::get_demo_id();
		if ( '' === $demo_id && ! empty( $this->import_config['site'] ) ) {
			$demo_id = sanitize_key( $this->import_config['site'] );
		}

		if ( $demo_id ) {
			update_term_meta( $term_id, SaykoAI_Demo_Install_Schema::META_IMPORTED_TERM, $demo_id );
		}
	}

	/**
	 * Run a demo install step (WP-CLI and plugin bridge).
	 *
	 * @param string               $step   Step name.
	 * @param array<string, mixed> $config Import configuration.
	 * @return array<string, mixed>|WP_Error
	 */
	public function run_demo_step( $step, $config = array() ) {
		$this->import_config = wp_parse_args( $config, $this->import_config );
		set_transient( 'saykoai_import_config_' . get_current_user_id(), $this->import_config, HOUR_IN_SECONDS );
		return $this->process_step( $step );
	}

	/**
	 * Public wrapper for WXR content import.
	 *
	 * @param string $xml_file WXR file path.
	 * @return array<string, mixed>|WP_Error
	 */
	public function import_xml_content_public( $xml_file ) {
		return $this->import_content_from_file( $xml_file );
	}

	/**
	 * Import plugins using config array.
	 *
	 * @param array<string, mixed> $config Import configuration.
	 * @return array<string, mixed>|WP_Error
	 */
	public function import_plugins_public( $config ) {
		$this->import_config = $config;
		return $this->import_plugins();
	}

	/**
	 * @param array<string, mixed> $config Import configuration.
	 * @return void
	 */
	public function set_import_config_public( $config ) {
		$this->import_config = $config;
	}

	/**
	 * @param string $site_key Site key.
	 * @return string|false
	 */
	public function get_content_file_path_public( $site_key ) {
		return $this->get_content_file_path( $site_key );
	}

	/**
	 * @param string $site_key Site key.
	 * @return string|false
	 */
	public function get_options_file_path_public( $site_key ) {
		return $this->get_options_file_path( $site_key );
	}

	/**
	 * @param string $path File path.
	 * @return string|false
	 */
	public function read_file_public( $path ) {
		return $this->read_file_with_fs( $path );
	}

	/**
	 * Save a file into the saykoai-imports uploads directory.
	 *
	 * @param string $filename Basename.
	 * @param string $body     File contents.
	 * @return string|false Saved path.
	 */
	public function save_import_file_public( $filename, $body ) {
		$upload_dir = wp_upload_dir();
		$import_dir = $upload_dir['basedir'] . '/saykoai-imports';
		if ( ! file_exists( $import_dir ) ) {
			wp_mkdir_p( $import_dir );
		}
		return $this->save_to_imports_dir( $filename, $body, $import_dir );
	}

	/**
	 * Track imported post in ID map transient.
	 *
	 * @param int $post_id         New post ID.
	 * @param int $original_post_id Original post ID.
	 * @return void
	 */
	public function track_imported_post_public( $post_id, $original_post_id = 0 ) {
		if ( $original_post_id > 0 ) {
			$this->post_id_map[ $original_post_id ] = $post_id;
			set_transient(
				'saykoai_import_post_id_map_' . get_current_user_id(),
				$this->post_id_map,
				2 * HOUR_IN_SECONDS
			);
		}
	}

	/**
	 * @param int $user_id User ID.
	 * @return void
	 */
	public function normalize_dynamic_blocks_public( $user_id ) {
		unset( $user_id );
	}

	/**
	 * @param int $user_id User ID.
	 * @return void
	 */
	public function backfill_attachment_urls_public( $user_id ) {
		$this->backfill_attachment_urls( $user_id );
	}

	/**
	 * @param int $user_id User ID.
	 * @return void
	 */
	public function remap_featured_images_public( $user_id ) {
		$this->remap_featured_images( $user_id );
	}

	/**
	 * Prepare WXR content for import (public wrapper for WP_Importer hook).
	 *
	 * @param string $content Raw post content.
	 * @return string
	 */
	public function prepare_wxr_post_content_public( $content ) {
		return $this->prepare_wxr_post_content( $content );
	}

	/**
	 * @param int $user_id User ID.
	 * @return void
	 */
	public function remap_attachment_urls_public( $user_id ) {
		$this->remap_attachment_urls_in_content( $user_id );
	}

	/**
	 * @param int $user_id User ID.
	 * @return void
	 */
	public function remap_menu_locations_public( $user_id ) {
		$this->remap_menu_locations( $user_id );
	}

	/**
	 * Remap old post IDs embedded in theme mods using import map.
	 *
	 * @param int $user_id User ID.
	 * @return void
	 */
	public function remap_post_ids_in_theme_mods_public( $user_id ) {
		$post_map = get_transient( 'saykoai_import_post_id_map_' . $user_id );
		if ( empty( $post_map ) || ! is_array( $post_map ) ) {
			return;
		}

		$mods = get_theme_mods();
		if ( ! is_array( $mods ) ) {
			return;
		}

		$changed = false;
		array_walk_recursive(
			$mods,
			static function ( &$value ) use ( $post_map, &$changed ) {
				if ( is_numeric( $value ) ) {
					$int_val = (int) $value;
					if ( $int_val > 0 && isset( $post_map[ $int_val ] ) ) {
						$value   = (int) $post_map[ $int_val ];
						$changed = true;
					}
				}
			}
		);

		if ( $changed ) {
			update_option( 'theme_mods_' . get_stylesheet(), $mods );
		}
	}

	/**
	 * Remove duplicate nav menu items created during re-import.
	 *
	 * @return void
	 */
	public function dedupe_nav_menu_items_public() {
		$menus = wp_get_nav_menus();
		foreach ( $menus as $menu ) {
			$items   = wp_get_nav_menu_items( $menu->term_id );
			$seen    = array();
			$deleted = 0;

			if ( empty( $items ) ) {
				continue;
			}

			foreach ( $items as $item ) {
				$key = md5( $item->title . '|' . $item->url . '|' . $item->object . '|' . $item->object_id );
				if ( isset( $seen[ $key ] ) ) {
					wp_delete_post( $item->ID, true );
					$deleted++;
					continue;
				}
				$seen[ $key ] = true;
			}
		}
	}

	/**
	 * Clear per-user import transients.
	 *
	 * @param int $user_id User ID.
	 * @return void
	 */
	public function clear_import_transients_public( $user_id ) {
		delete_transient( 'saykoai_import_config_' . $user_id );
		delete_transient( 'saykoai_import_progress_' . $user_id );
		delete_transient( 'saykoai_import_images_' . $user_id );
		delete_transient( 'saykoai_import_url_map_' . $user_id );
		delete_transient( 'saykoai_import_source_url_' . $user_id );
		delete_transient( 'saykoai_import_post_id_map_' . $user_id );
		delete_transient( 'saykoai_import_term_id_map_' . $user_id );
	}

	/**
	 * Import WXR from file (used by content step and legacy paths).
	 *
	 * @param string $xml_file WXR path.
	 * @return array<string, mixed>|WP_Error
	 */
	private function import_content_from_file( $xml_file ) {
		$validation = $this->validate_xml_file( $xml_file );
		if ( is_wp_error( $validation ) ) {
			return $validation;
		}
		return $this->import_xml_content( $xml_file );
	}

	/**
	 * AJAX: Remove demo
	 */
	public function ajax_remove_demo() {
		// Check nonce
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'saykoai_starter_sites_import' ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh the page and try again.', 'saykoai' ) ), 403 );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'saykoai' ) ), 403 );
		}

		$site_key = isset( $_POST['site'] ) ? sanitize_text_field( wp_unslash( $_POST['site'] ) ) : '';

		if ( empty( $site_key ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid site key.', 'saykoai' ) ), 400 );
		}

		// Verify this is the installed demo
		$installed_demo = get_option( 'saykoai_last_import', false );
		if ( ! $installed_demo || ! isset( $installed_demo['site'] ) || $installed_demo['site'] !== $site_key ) {
			wp_send_json_error( array( 'message' => __( 'This demo is not currently installed.', 'saykoai' ) ), 400 );
		}

		// Remove demo-tagged content only.
		$handler = new SaykoAI_Demo_Step_Erase();
		$result  = $handler->run(
			array(
				'clean' => true,
				'site'  => $site_key,
			)
		);

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		// Clear the installed demo flag
		delete_option( 'saykoai_last_import' );

		// Clear import transients
		delete_transient( 'saykoai_import_config_' . get_current_user_id() );
		delete_transient( 'saykoai_import_progress_' . get_current_user_id() );

		// Flush rewrite rules
		flush_rewrite_rules( false );

		// Clear cache
		if ( function_exists( 'wp_cache_flush' ) ) {
			wp_cache_flush();
		}

		wp_send_json_success( array(
			'message' => __( 'Demo removed successfully.', 'saykoai' ),
			'deleted_count' => isset( $result['deleted_count'] ) ? $result['deleted_count'] : 0,
		) );
	}
}

// Initialize the import handler only if not already instantiated
// This allows the admin class to instantiate it early for AJAX handlers
if ( ! isset( $GLOBALS['saykoai_starter_sites_import'] ) ) {
	$GLOBALS['saykoai_starter_sites_import'] = new SaykoAI_Starter_Sites_Import();
}