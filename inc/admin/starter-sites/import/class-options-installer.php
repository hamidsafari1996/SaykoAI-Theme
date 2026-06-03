<?php
/**
 * Import demo theme/customizer options.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SaykoAI_Starter_Options_Installer {

	public static function handle_import() {
		if ( ! function_exists( 'saykoai_import_manage_options_payload' ) ) {
			require_once get_parent_theme_file_path( '/inc/customizer/options/general/manage-options.php' );
		}

		$demo = SaykoAI_Starter_Demo_Session::get_installing_demo();

		if ( empty( $demo['demo']['options'] ) ) {
			wp_send_json_success( array( 'message' => __( 'No settings to import.', 'saykoai' ) ) );
		}

		$payload = $demo['demo']['options'];

		if ( is_string( $payload ) ) {
			$payload = json_decode( $payload, true );
		}

		if ( ! is_array( $payload ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid settings payload.', 'saykoai' ) ) );
		}

		$import_payload = array_merge(
			$payload,
			array(
				'pages_ids_options' => isset( $demo['demo']['pages_ids_options'] ) ? $demo['demo']['pages_ids_options'] : array(),
			)
		);

		$result = saykoai_import_manage_options_payload(
			$import_payload,
			array(
				'defer_page_ids'   => true,
				'resolve_page_ids' => false,
				'skip_page_options' => true,
			)
		);

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success();
	}
}
