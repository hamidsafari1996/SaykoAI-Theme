<?php
/**
 * Import demo widgets.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SaykoAI_Starter_Widgets_Installer {

	public static function handle_import() {
		if ( ! function_exists( 'saykoai_import_demo_widgets' ) ) {
			require_once get_parent_theme_file_path( '/inc/customizer/options/general/manage-options.php' );
		}

		$demo = SaykoAI_Starter_Demo_Session::get_installing_demo();

		if ( empty( $demo['demo']['widgets'] ) ) {
			wp_send_json_success( array( 'message' => __( 'No widgets to import.', 'saykoai' ) ) );
		}

		$widgets = $demo['demo']['widgets'];

		if ( is_string( $widgets ) ) {
			$widgets = json_decode( $widgets, true );
		}

		if ( ! is_array( $widgets ) || ! function_exists( 'saykoai_import_demo_widgets' ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid widgets payload.', 'saykoai' ) ) );
		}

		saykoai_import_demo_widgets( $widgets );

		wp_send_json_success();
	}
}
