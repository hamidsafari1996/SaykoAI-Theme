<?php
/**
 * Theme options install step.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Imports full Manage Options payload (deferring page ID resolution to finish).
 */
class SaykoAI_Demo_Step_Options {

	/**
	 * Starter import handler.
	 *
	 * @var SaykoAI_Starter_Sites_Import
	 */
	private $import;

	/**
	 * Constructor.
	 *
	 * @param SaykoAI_Starter_Sites_Import $import Starter import instance.
	 */
	public function __construct( SaykoAI_Starter_Sites_Import $import ) {
		$this->import = $import;
	}

	/**
	 * Run options step.
	 *
	 * @param array<string, mixed> $config Import configuration.
	 * @return array<string, mixed>|WP_Error
	 */
	public function run( $config ) {
		if ( empty( $config['flags']['options'] ) ) {
			return array(
				'success' => true,
				'skipped' => true,
				'message' => __( 'Options import skipped.', 'saykoai' ),
			);
		}

		$site_key = isset( $config['site'] ) ? sanitize_key( $config['site'] ) : '';
		$file     = $this->import->get_options_file_path_public( $site_key );

		if ( empty( $file ) || ! file_exists( $file ) ) {
			$payload = SaykoAI_Demo_Install_State::get_options_payload();
			if ( empty( $payload ) ) {
				return array(
					'success' => true,
					'skipped' => true,
					'message' => __( 'No options file found. Skipping options import.', 'saykoai' ),
				);
			}

			$decoded = array_merge(
				$payload,
				array(
					'theme'        => get_stylesheet(),
					'generated_at' => gmdate( 'c' ),
				)
			);
		} else {
			$content = $this->import->read_file_public( $file );
			if ( false === $content ) {
				return new WP_Error( 'file_read_error', __( 'Failed to read options file.', 'saykoai' ) );
			}

			$decoded = json_decode( $content, true );
			if ( ! is_array( $decoded ) ) {
				return new WP_Error( 'invalid_options', __( 'Invalid options file.', 'saykoai' ) );
			}
		}

		if ( ! function_exists( 'saykoai_import_manage_options_payload' ) ) {
			require_once get_parent_theme_file_path( '/inc/customizer/options/general/manage-options.php' );
		}

		$result = saykoai_import_manage_options_payload(
			$decoded,
			array(
				'defer_page_ids' => true,
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return array(
			'success' => true,
			'message' => __( 'Theme options imported.', 'saykoai' ),
		);
	}
}
