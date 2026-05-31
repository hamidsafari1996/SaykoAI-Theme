<?php
/**
 * Content importer wrapper (WP_Importer when available, hardened fallback).
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Imports WXR content with demo tagging and original_post_id meta.
 */
class SaykoAI_Demo_Content_Importer {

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
	 * Import content from WXR file path.
	 *
	 * @param string $xml_file Absolute path to WXR file.
	 * @return array<string, mixed>|WP_Error
	 */
	public function import( $xml_file ) {
		if ( $this->can_use_wordpress_importer() ) {
			$result = $this->import_via_wordpress_importer( $xml_file );
			if ( ! is_wp_error( $result ) ) {
				return $result;
			}
		}

		return $this->import->import_xml_content_public( $xml_file );
	}

	/**
	 * Check whether WordPress Importer plugin is available.
	 *
	 * @return bool
	 */
	private function can_use_wordpress_importer() {
		if ( ! defined( 'WP_LOAD_IMPORTERS' ) ) {
			define( 'WP_LOAD_IMPORTERS', true );
		}

		$importer_path = ABSPATH . 'wp-content/plugins/wordpress-importer/wordpress-importer.php';
		if ( ! file_exists( $importer_path ) ) {
			return false;
		}

		require_once $importer_path;
		return class_exists( 'WP_Import' );
	}

	/**
	 * Run import through WordPress Importer with demo tagging hooks.
	 *
	 * @param string $xml_file WXR file path.
	 * @return array<string, mixed>|WP_Error
	 */
	private function import_via_wordpress_importer( $xml_file ) {
		$demo_id = SaykoAI_Demo_Install_State::get_demo_id();
		$import  = $this->import;

		$tag_post = static function ( $post_id, $original_id = 0 ) use ( $demo_id, $import ) {
			if ( $demo_id ) {
				update_post_meta( $post_id, SaykoAI_Demo_Install_Schema::META_DEMO_ITEM, $demo_id );
			}
			if ( $original_id > 0 ) {
				update_post_meta( $post_id, SaykoAI_Demo_Install_Schema::META_ORIGINAL_POST_ID, $original_id );
			}
			$import->track_imported_post_public( $post_id, $original_id );
		};

		$normalize_post = static function ( $postdata ) use ( $import ) {
			if ( ! empty( $postdata['post_content'] ) && is_string( $postdata['post_content'] ) ) {
				$postdata['post_content'] = $import->prepare_wxr_post_content_public( $postdata['post_content'] );
			}
			if ( ! empty( $postdata['post_excerpt'] ) && is_string( $postdata['post_excerpt'] ) ) {
				$postdata['post_excerpt'] = $import->prepare_wxr_post_content_public( $postdata['post_excerpt'] );
			}

			return wp_slash( wp_unslash( $postdata ) );
		};

		add_filter( 'wp_import_post_data_processed', $normalize_post, 20 );
		add_action(
			'wp_import_insert_post',
			static function ( $post_id, $original_id ) use ( $tag_post ) {
				$tag_post( $post_id, (int) $original_id );
			},
			10,
			2
		);

		$importer = new WP_Import();
		ob_start();
		$importer->fetch_attachments = false;
		$importer->import( $xml_file );
		ob_end_clean();

		remove_filter( 'wp_import_post_data_processed', $normalize_post, 20 );
		remove_all_actions( 'wp_import_insert_post' );

		return array(
			'success' => true,
			'message' => __( 'Content imported via WordPress Importer.', 'saykoai' ),
			'engine'  => 'wordpress-importer',
		);
	}
}
