<?php
/**
 * Demo import session storage.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stores and retrieves the demo package during import.
 */
class SaykoAI_Starter_Demo_Session {

	const OPTION_INSTALLING = 'saykoai_installing_demo';
	const OPTION_CURRENT    = 'saykoai_current_demo';
	const OPTION_LAST       = 'saykoai_starter_last_import';

	public static function get_installing_demo() {
		$data = get_option( self::OPTION_INSTALLING, array() );

		if ( ! is_array( $data ) ) {
			$data = array();
		}

		if ( ! empty( $data['demo'] ) && is_string( $data['demo'] ) ) {
			$decoded      = json_decode( $data['demo'], true );
			$data['demo'] = is_array( $decoded ) ? $decoded : array();
		}

		if (
			! empty( $data['content_file'] )
			&& is_string( $data['content_file'] )
			&& file_exists( $data['content_file'] )
		) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			$content = file_get_contents( $data['content_file'] );

			if ( false !== $content && is_array( $data['demo'] ) ) {
				$data['demo']['content'] = $content;
			}
		}

		return $data;
	}

	public static function get_storage_dir() {
		$upload = wp_upload_dir();

		if ( ! empty( $upload['error'] ) ) {
			return false;
		}

		$dir = trailingslashit( $upload['basedir'] ) . 'saykoai-starter';

		if ( ! file_exists( $dir ) ) {
			wp_mkdir_p( $dir );
		}

		return $dir;
	}

	public static function store_installing_demo( $demo ) {
		if ( ! is_array( $demo ) ) {
			return false;
		}

		$content      = isset( $demo['content'] ) ? $demo['content'] : '';
		$package_meta = $demo;
		unset( $package_meta['content'] );

		$storage = array(
			'demo'     => wp_json_encode( $package_meta ),
			'site_url' => isset( $demo['site_url'] ) ? $demo['site_url'] : '',
		);

		$dir = self::get_storage_dir();

		if ( $dir && '' !== $content ) {
			$content_file = trailingslashit( $dir ) . 'import-' . get_current_user_id() . '.xml';

			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			if ( false !== file_put_contents( $content_file, $content ) ) {
				$storage['content_file'] = $content_file;
			} else {
				$storage['demo'] = wp_json_encode( $demo );
			}
		} else {
			$storage['demo'] = wp_json_encode( $demo );
		}

		update_option( self::OPTION_INSTALLING, $storage );

		return true;
	}

	public static function clear_installing_demo() {
		$data = get_option( self::OPTION_INSTALLING, array() );

		if (
			is_array( $data )
			&& ! empty( $data['content_file'] )
			&& is_string( $data['content_file'] )
			&& file_exists( $data['content_file'] )
		) {
			wp_delete_file( $data['content_file'] );
		}

		delete_option( self::OPTION_INSTALLING );
	}

	public static function register_current_demo( $slug, $name = '' ) {
		update_option(
			self::OPTION_CURRENT,
			array(
				'slug' => sanitize_title( $slug ),
				'name' => sanitize_text_field( $name ),
				'time' => time(),
			)
		);
	}

	/**
	 * Get the slug of the demo that was last installed successfully.
	 *
	 * @return array{slug: string, name: string}
	 */
	public static function get_current_demo() {
		$data = get_option( self::OPTION_CURRENT, array() );

		if ( ! is_array( $data ) || empty( $data['slug'] ) ) {
			return array(
				'slug' => '',
				'name' => '',
			);
		}

		return array(
			'slug' => sanitize_title( $data['slug'] ),
			'name' => isset( $data['name'] ) ? (string) $data['name'] : '',
		);
	}

	/**
	 * Whether a starter demo has been installed on this site.
	 *
	 * @param string $slug Demo slug.
	 * @return bool
	 */
	public static function is_demo_installed( $slug ) {
		if ( ! $slug ) {
			return false;
		}

		return self::get_current_demo()['slug'] === sanitize_title( $slug );
	}

	public static function is_plugin_active_by_slug( $slug ) {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		foreach ( get_plugins() as $plugin_file => $data ) {
			$parts = explode( '/', $plugin_file );
			if ( strtolower( $parts[0] ) === strtolower( $slug ) ) {
				return is_plugin_active( $plugin_file );
			}
		}

		return false;
	}

	public static function get_plugins_status( $plugins ) {
		$status = array();

		if ( ! is_array( $plugins ) ) {
			return $status;
		}

		foreach ( $plugins as $plugin ) {
			$plugin = sanitize_key( $plugin );
			if ( $plugin ) {
				$status[ $plugin ] = self::is_plugin_active_by_slug( $plugin );
			}
		}

		return $status;
	}
}
