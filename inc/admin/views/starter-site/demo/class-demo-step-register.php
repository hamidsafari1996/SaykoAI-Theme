<?php
/**
 * Register current demo step — fetch manifest once and persist state.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fetches demo manifest/blob and stores currently_installing_demo.
 */
class SaykoAI_Demo_Step_Register {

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
	 * Run register step.
	 *
	 * @param array<string, mixed> $config Import configuration.
	 * @return array<string, mixed>|WP_Error
	 */
	public function run( $config ) {
		$site_key = isset( $config['site'] ) ? sanitize_key( $config['site'] ) : '';
		if ( '' === $site_key ) {
			return new WP_Error( 'invalid_site', __( 'Invalid site key.', 'saykoai' ) );
		}

		if ( ! class_exists( 'SaykoAI_Starter_Sites_API' ) ) {
			require_once get_parent_theme_file_path( '/inc/admin/views/starter-site/class-starter-api.php' );
		}

		$api          = new SaykoAI_Starter_Sites_API();
		$metadata_url = isset( $config['metadata_url'] ) ? esc_url_raw( $config['metadata_url'] ) : '';
		$metadata     = $api->get_site_metadata( $site_key, $metadata_url );

		if ( is_wp_error( $metadata ) ) {
			return $metadata;
		}

		$manifest = $api->get_demo_manifest( $site_key, $metadata );

		if ( is_wp_error( $manifest ) ) {
			$manifest = $this->build_legacy_blob( $api, $site_key, $metadata );
		}

		if ( is_wp_error( $manifest ) ) {
			return $manifest;
		}

		$manifest['config'] = $config;

		SaykoAI_Demo_Install_State::set( $manifest );
		update_option( SaykoAI_Demo_Install_Schema::OPTION_CURRENT_DEMO, $site_key );

		$this->persist_manifest_files( $site_key, $manifest );

		return array(
			'success' => true,
			'message' => __( 'Demo registered.', 'saykoai' ),
			'demo_id' => $site_key,
		);
	}

	/**
	 * Build demo blob from separate content/options URLs (legacy packages).
	 *
	 * @param SaykoAI_Starter_Sites_API $api      API instance.
	 * @param string                    $site_key Site key.
	 * @param array<string, mixed>      $metadata Site metadata.
	 * @return array<string, mixed>|WP_Error
	 */
	private function build_legacy_blob( $api, $site_key, $metadata ) {
		$metadata_url = isset( $metadata['metadata_url'] ) ? $metadata['metadata_url'] : '';

		$content_url = $api->get_demo_download_url( $site_key, 'xml', $metadata_url );
		if ( is_wp_error( $content_url ) ) {
			return $content_url;
		}

		$content_response = wp_remote_get( $content_url, array( 'timeout' => 300, 'sslverify' => false ) );
		if ( is_wp_error( $content_response ) ) {
			return $content_response;
		}

		$content = wp_remote_retrieve_body( $content_response );
		if ( '' === $content ) {
			return new WP_Error( 'empty_content', __( 'Demo content file is empty.', 'saykoai' ) );
		}

		$options = array();
		$options_url = $api->get_demo_download_url( $site_key, 'json', $metadata_url );
		if ( ! is_wp_error( $options_url ) ) {
			$options_response = wp_remote_get( $options_url, array( 'timeout' => 120, 'sslverify' => false ) );
			if ( ! is_wp_error( $options_response ) ) {
				$options_body = wp_remote_retrieve_body( $options_response );
				$decoded      = json_decode( $options_body, true );
				if ( is_array( $decoded ) ) {
					$options = $decoded;
				}
			}
		}

		if ( class_exists( 'SaykoAI_Demo_Importer' ) ) {
			$bridge = new SaykoAI_Demo_Importer();
			return $bridge->build_blob_from_legacy( $metadata, $content, $options );
		}

		return array(
			'id'      => isset( $metadata['id'] ) ? $metadata['id'] : $site_key,
			'title'   => isset( $metadata['title'] ) ? $metadata['title'] : $site_key,
			'options' => array(
				'mods'              => isset( $options['mods'] ) ? $options['mods'] : array(),
				'options'           => isset( $options['options'] ) ? $options['options'] : array(),
				'pages_ids_options' => isset( $options['pages_ids_options'] ) ? $options['pages_ids_options'] : array(),
				'custom_css'        => isset( $options['custom_css'] ) ? $options['custom_css'] : '',
			),
			'content'  => $content,
			'plugins'  => isset( $metadata['plugins'] ) ? (array) $metadata['plugins'] : array(),
			'metadata' => $metadata,
		);
	}

	/**
	 * Write inline manifest content/options to imports directory.
	 *
	 * @param string               $site_key Site key.
	 * @param array<string, mixed> $manifest Manifest blob.
	 * @return void
	 */
	private function persist_manifest_files( $site_key, $manifest ) {
		if ( ! empty( $manifest['content'] ) && is_string( $manifest['content'] ) ) {
			$this->import->save_import_file_public( $site_key . '.xml', $manifest['content'] );
		}

		if ( ! empty( $manifest['options'] ) && is_array( $manifest['options'] ) ) {
			$options_json = wp_json_encode(
				array_merge(
					$manifest['options'],
					array(
						'theme'        => get_stylesheet(),
						'generated_at' => gmdate( 'c' ),
					)
				)
			);
			if ( $options_json ) {
				$this->import->save_import_file_public( $site_key . '.json', $options_json );
			}
		}
	}
}
