<?php
/**
 * Remote starter sites API client.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fetches demo catalog and packages from demo-transfer-host.
 */
class SaykoAI_Starter_API {

	const DEFAULT_API_URL = 'http://saykoai-test.local';
	const TIMEOUT         = 120;
	const CACHE_KEY       = 'saykoai_starter_catalog';
	const CACHE_TTL       = 900;

	public static function get_api_url() {
		$url = get_option( 'saykoai_starter_sites_api_url', self::DEFAULT_API_URL );
		$url = apply_filters( 'saykoai_starter_sites_api_url', $url );
		$url = untrailingslashit( trim( $url ) );

		return $url ? $url : self::DEFAULT_API_URL;
	}

	public static function normalize_base_url( $url ) {
		$url = untrailingslashit( trim( $url ) );

		if ( ! $url ) {
			return '';
		}

		if ( ! preg_match( '#^https?://#i', $url ) ) {
			$url = 'http://' . $url;
		}

		return $url;
	}

	public static function get_rest_url( $base_url, $path = '' ) {
		$base = self::normalize_base_url( $base_url );
		$path = ltrim( $path, '/' );

		return $base . '/wp-json/demo-transfer/v1/' . $path;
	}

	public static function request( $url ) {
		$response = wp_remote_get(
			$url,
			array(
				'timeout'   => self::TIMEOUT,
				'sslverify' => false,
				'headers'   => array(
					'Accept' => 'application/json',
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = wp_remote_retrieve_response_code( $response );
		$body = wp_remote_retrieve_body( $response );

		if ( 200 !== (int) $code ) {
			return new WP_Error(
				'remote_api_error',
				sprintf(
					/* translators: %d: HTTP status code */
					__( 'Remote API returned HTTP %d.', 'saykoai' ),
					$code
				)
			);
		}

		$data = json_decode( $body, true );

		if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $data ) ) {
			return new WP_Error(
				'remote_api_error',
				__( 'Remote API returned invalid JSON.', 'saykoai' )
			);
		}

		return $data;
	}

	public static function get_catalog( $base_url = null, $force = false ) {
		if ( ! $force ) {
			$cached = get_transient( self::CACHE_KEY );
			if ( is_array( $cached ) ) {
				return $cached;
			}
		}

		$url  = self::get_rest_url( $base_url ? $base_url : self::get_api_url(), 'demos' );
		$data = self::request( $url );

		if ( is_wp_error( $data ) ) {
			return $data;
		}

		if ( ! isset( $data[0] ) && ! empty( $data ) ) {
			$data = array_values( $data );
		}

		$catalog = is_array( $data ) ? $data : array();
		set_transient( self::CACHE_KEY, $catalog, self::CACHE_TTL );

		return $catalog;
	}

	public static function get_demo_package( $slug, $base_url = null ) {
		$slug = sanitize_title( $slug );

		if ( ! $slug ) {
			return new WP_Error( 'invalid_slug', __( 'Invalid demo slug.', 'saykoai' ) );
		}

		$url  = self::get_rest_url( $base_url ? $base_url : self::get_api_url(), 'demos/' . $slug );
		$data = self::request( $url );

		if ( is_wp_error( $data ) ) {
			return $data;
		}

		if ( empty( $data['content'] ) ) {
			return new WP_Error(
				'invalid_package',
				__( 'Remote demo package is missing content.', 'saykoai' )
			);
		}

		return $data;
	}

	public static function get_plugin_download_url( $slug ) {
		$slug = sanitize_key( $slug );

		if ( ! $slug ) {
			return '';
		}

		return self::get_rest_url( self::get_api_url(), 'plugins/' . $slug );
	}

	public static function normalize_demo_for_display( $demo ) {
		if ( ! is_array( $demo ) ) {
			return array();
		}

		$slug = isset( $demo['slug'] ) ? sanitize_title( $demo['slug'] ) : '';

		$plugins = isset( $demo['plugins'] ) && is_array( $demo['plugins'] ) ? $demo['plugins'] : array();
		$plugins = array_values(
			array_unique(
				array_merge(
					SaykoAI_Admin::get_starter_required_plugins(),
					$plugins
				)
			)
		);

		return array(
			'slug'        => $slug,
			'name'        => isset( $demo['name'] ) ? sanitize_text_field( $demo['name'] ) : $slug,
			'tags'        => isset( $demo['tags'] ) && is_array( $demo['tags'] ) ? $demo['tags'] : array(),
			'plugins'     => $plugins,
			'screenshot'  => isset( $demo['screenshot'] ) ? esc_url_raw( $demo['screenshot'] ) : '',
			'preview_url' => isset( $demo['preview_url'] ) ? esc_url_raw( $demo['preview_url'] ) : '',
			'demo_url'    => esc_url_raw( SaykoAI_Starter_Demo_Session::extract_demo_url( $demo ) ),
		);
	}
}
