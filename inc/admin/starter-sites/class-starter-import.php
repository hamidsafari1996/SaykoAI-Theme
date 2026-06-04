<?php
/**
 * Starter sites import AJAX handlers.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SaykoAI_Starter_Import {

	/** @var array<string, callable> */
	private $ajax_callbacks = array();

	public function __construct() {
		$actions = array(
			'saykoai_starter_list_demos'          => array( $this, 'ajax_list_demos' ),
			'saykoai_starter_fetch_package'       => array( $this, 'ajax_fetch_package' ),
			'saykoai_starter_get_plugins_status'  => array( $this, 'ajax_get_plugins_status' ),
			'saykoai_starter_activate_plugins'    => array( 'SaykoAI_Starter_Plugins_Installer', 'handle_activate' ),
			'saykoai_starter_erase_content'       => array( 'SaykoAI_Starter_Content_Eraser', 'handle_erase' ),
			'saykoai_starter_import_options'      => array( 'SaykoAI_Starter_Options_Installer', 'handle_import' ),
			'saykoai_starter_import_widgets'      => array( 'SaykoAI_Starter_Widgets_Installer', 'handle_import' ),
			'saykoai_starter_import_content'      => array( 'SaykoAI_Starter_Content_Installer', 'handle_import' ),
			'saykoai_starter_import_finish'       => array( 'SaykoAI_Starter_Finish_Actions', 'handle_import' ),
		);

		foreach ( $actions as $action => $callback ) {
			add_action( 'wp_ajax_' . $action, array( $this, 'dispatch_ajax' ) );
			$this->ajax_callbacks[ $action ] = $callback;
		}
	}

	public function dispatch_ajax() {
		while ( ob_get_level() ) {
			ob_end_clean();
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'saykoai' ) ) );
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$action = isset( $_REQUEST['action'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['action'] ) ) : '';

		if ( ! $this->verify_nonce() ) {
			if ( 'saykoai_starter_import_content' === $action ) {
				header( 'Content-Type: text/event-stream' );
				echo 'event: error' . "\n";
				echo 'data: ' . wp_json_encode( array( 'message' => __( 'Invalid security token.', 'saykoai' ) ) ) . "\n\n";
				exit;
			}
			wp_send_json_error( array( 'message' => __( 'Invalid security token.', 'saykoai' ) ) );
		}

		if ( empty( $this->ajax_callbacks[ $action ] ) ) {
			wp_send_json_error( array( 'message' => __( 'Unknown action.', 'saykoai' ) ) );
		}

		$this->maybe_load_import_dependencies();

		call_user_func( $this->ajax_callbacks[ $action ] );
	}

	private function verify_nonce() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$nonce = isset( $_REQUEST['nonce'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['nonce'] ) ) : '';

		return (bool) wp_verify_nonce( $nonce, 'saykoai_starter_sites' );
	}

	private function maybe_load_import_dependencies() {
		static $loaded = false;

		if ( $loaded ) {
			return;
		}

		require_once get_parent_theme_file_path( '/inc/admin/starter-sites/import/class-demo-session.php' );
		require_once get_parent_theme_file_path( '/inc/admin/starter-sites/import/class-plugins-installer.php' );
		require_once get_parent_theme_file_path( '/inc/admin/starter-sites/import/class-content-eraser.php' );
		require_once get_parent_theme_file_path( '/inc/admin/starter-sites/import/class-options-installer.php' );
		require_once get_parent_theme_file_path( '/inc/admin/starter-sites/import/class-widgets-installer.php' );
		require_once get_parent_theme_file_path( '/inc/admin/starter-sites/import/class-content-installer.php' );
		require_once get_parent_theme_file_path( '/inc/admin/starter-sites/import/class-finish-actions.php' );

		$loaded = true;
	}

	public function ajax_list_demos() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$force = ! empty( $_POST['force'] );

		$demos = SaykoAI_Starter_API::get_catalog( null, $force );

		if ( is_wp_error( $demos ) ) {
			wp_send_json_error( array( 'message' => $demos->get_error_message() ) );
		}

		wp_send_json_success(
			array(
				'demos'   => array_map( array( 'SaykoAI_Starter_API', 'normalize_demo_for_display' ), $demos ),
				'api_url' => SaykoAI_Starter_API::get_api_url(),
			)
		);
	}

	public function ajax_fetch_package() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$slug = isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$name = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';

		if ( ! $slug ) {
			wp_send_json_error( array( 'message' => __( 'Invalid demo slug.', 'saykoai' ) ) );
		}

		$package = SaykoAI_Starter_API::get_demo_package( $slug );

		if ( is_wp_error( $package ) ) {
			wp_send_json_error( array( 'message' => $package->get_error_message() ) );
		}

		if ( ! SaykoAI_Starter_Demo_Session::store_installing_demo( $package ) ) {
			wp_send_json_error( array( 'message' => __( 'Could not store the demo package on the server.', 'saykoai' ) ) );
		}

		$stored = SaykoAI_Starter_Demo_Session::get_installing_demo();

		if ( empty( $stored['demo']['content'] ) && empty( $stored['content_file'] ) ) {
			wp_send_json_error(
				array(
					'message' => __( 'Demo content could not be saved. The package may be too large for this server.', 'saykoai' ),
				)
			);
		}

		SaykoAI_Starter_Demo_Session::register_current_demo( $slug, $name ? $name : ( isset( $package['site_name'] ) ? $package['site_name'] : $slug ) );

		wp_send_json_success(
			array(
				'plugins' => isset( $package['plugins'] ) ? $package['plugins'] : array(),
				'slug'    => $slug,
			)
		);
	}

	public function ajax_get_plugins_status() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$plugins_raw = isset( $_POST['plugins'] ) ? wp_unslash( $_POST['plugins'] ) : '[]';
		$plugins     = json_decode( $plugins_raw, true );

		if ( ! is_array( $plugins ) ) {
			$plugins = array();
		}

		wp_send_json_success(
			array(
				'status' => SaykoAI_Starter_Demo_Session::get_plugins_status( $plugins ),
			)
		);
	}
}
