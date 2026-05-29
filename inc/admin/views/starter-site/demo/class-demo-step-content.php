<?php
/**
 * Content install step.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Imports WXR content via demo content importer.
 */
class SaykoAI_Demo_Step_Content {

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
	 * Run content step.
	 *
	 * @param array<string, mixed> $config Import configuration.
	 * @return array<string, mixed>|WP_Error
	 */
	public function run( $config ) {
		if ( empty( $config['flags']['content'] ) ) {
			return array(
				'success' => true,
				'skipped' => true,
				'message' => __( 'Content import skipped.', 'saykoai' ),
			);
		}

		$this->import->set_import_config_public( $config );

		$site_key = isset( $config['site'] ) ? sanitize_key( $config['site'] ) : '';
		$xml_file = $this->import->get_content_file_path_public( $site_key );

		if ( empty( $xml_file ) || ! file_exists( $xml_file ) ) {
			return new WP_Error(
				'xml_file_not_found',
				__( 'Content file not found for demo import.', 'saykoai' )
			);
		}

		$importer = new SaykoAI_Demo_Content_Importer( $this->import );
		return $importer->import( $xml_file );
	}
}
