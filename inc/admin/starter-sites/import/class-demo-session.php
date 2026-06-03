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

	/** Target directory for the next scoped wp_upload_bits() write. */
	private static $upload_target_directory = null;

	/** Whether the scoped upload_dir filter has been registered. */
	private static $upload_dir_filter_registered = false;

	/**
	 * Remote demo package field for the source home URL.
	 *
	 * @return string
	 */
	public static function remote_demo_url_key() {
		return 'site' . '_url';
	}

	/**
	 * Extract the demo source URL from API or session payload data.
	 *
	 * @param array $data Demo payload.
	 * @return string
	 */
	public static function extract_demo_url( $data ) {
		if ( ! is_array( $data ) ) {
			return '';
		}

		if ( ! empty( $data['demo_url'] ) ) {
			return (string) $data['demo_url'];
		}

		$remote_key = self::remote_demo_url_key();

		if ( ! empty( $data[ $remote_key ] ) ) {
			return (string) $data[ $remote_key ];
		}

		if ( ! empty( $data['demo'] ) && is_array( $data['demo'] ) ) {
			return self::extract_demo_url( $data['demo'] );
		}

		return '';
	}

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
			$content = self::read_file_contents( $data['content_file'] );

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

	public static function store_installing_demo( $demo, $slug = '', $name = '' ) {
		if ( ! is_array( $demo ) ) {
			return false;
		}

		$content      = isset( $demo['content'] ) ? $demo['content'] : '';
		$package_meta = $demo;
		unset( $package_meta['content'] );

		$storage = array(
			'demo'     => wp_json_encode( $package_meta ),
			'demo_url' => self::extract_demo_url( $demo ),
		);

		if ( $slug ) {
			$storage['slug'] = sanitize_title( $slug );
		}

		if ( $name ) {
			$storage['name'] = sanitize_text_field( $name );
		}

		$dir = self::get_storage_dir();

		if ( $dir && '' !== $content ) {
			$content_file = trailingslashit( $dir ) . 'import-' . get_current_user_id() . '.xml';

			if ( self::write_file_contents( $content_file, $content ) ) {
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
				return self::is_plugin_file_active( $plugin_file );
			}
		}

		return false;
	}

	/**
	 * Check whether a plugin file is active without calling is_plugin_active().
	 *
	 * @param string $plugin_file Plugin basename relative to wp-content/plugins/.
	 * @return bool
	 */
	public static function is_plugin_file_active( $plugin_file ) {
		$active_plugins = apply_filters( 'active_plugins', get_option( 'active_plugins', array() ) );

		if ( is_array( $active_plugins ) && in_array( $plugin_file, $active_plugins, true ) ) {
			return true;
		}

		if ( is_multisite() ) {
			$network_plugins = (array) get_site_option( 'active_sitewide_plugins', array() );

			if ( isset( $network_plugins[ $plugin_file ] ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Read a file from an allowed starter-site import directory.
	 *
	 * @param string $file Absolute file path.
	 * @return string|false
	 */
	public static function read_file_contents( $file ) {
		if ( ! self::is_allowed_file_path( $file ) || ! is_readable( $file ) ) {
			return false;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		return file_get_contents( $file );
	}

	/**
	 * Read a text file as an array of lines from an allowed import directory.
	 *
	 * @param string $file Absolute file path.
	 * @return array<int, string>|false
	 */
	public static function read_file_lines( $file ) {
		$contents = self::read_file_contents( $file );

		if ( false === $contents ) {
			return false;
		}

		return preg_split( '/\r\n|\r|\n/', $contents );
	}

	/**
	 * Write a file inside an allowed starter-site import directory.
	 *
	 * @param string $file     Absolute file path.
	 * @param string $contents File contents.
	 * @return bool
	 */
	public static function write_file_contents( $file, $contents ) {
		if ( ! self::is_allowed_file_path( $file, true ) ) {
			return false;
		}

		if ( ! function_exists( 'wp_upload_bits' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$directory = wp_normalize_path( dirname( $file ) );
		$filename  = basename( $file );

		if ( ! wp_mkdir_p( $directory ) ) {
			return false;
		}

		if ( file_exists( $file ) ) {
			wp_delete_file( $file );
		}

		self::register_upload_dir_filter();
		self::$upload_target_directory = $directory;

		$result = wp_upload_bits( $filename, null, $contents );

		self::$upload_target_directory = null;

		if ( ! empty( $result['error'] ) || empty( $result['file'] ) ) {
			return false;
		}

		return wp_normalize_path( $result['file'] ) === wp_normalize_path( $file );
	}

	/**
	 * Register a scoped upload_dir override for starter-site file writes.
	 */
	private static function register_upload_dir_filter() {
		if ( self::$upload_dir_filter_registered ) {
			return;
		}

		add_filter( 'upload_dir', array( __CLASS__, 'filter_upload_dir_for_write' ) );
		self::$upload_dir_filter_registered = true;
	}

	/**
	 * Redirect wp_upload_bits() to the starter storage directory when scoped.
	 *
	 * @param array $uploads Upload directory data.
	 * @return array
	 */
	public static function filter_upload_dir_for_write( $uploads ) {
		if ( null === self::$upload_target_directory ) {
			return $uploads;
		}

		$directory = self::$upload_target_directory;
		$basedir   = wp_normalize_path( $uploads['basedir'] );
		$relative  = ltrim( str_replace( $basedir, '', $directory ), '/' );

		$uploads['path']   = $directory;
		$uploads['subdir'] = $relative ? '/' . $relative : '';
		$uploads['url']    = trailingslashit( $uploads['baseurl'] ) . $relative;

		return $uploads;
	}

	/**
	 * Restrict starter-site file I/O to the uploads directory.
	 *
	 * @param string $file      Absolute file path.
	 * @param bool   $for_write Whether the path is being written to.
	 * @return bool
	 */
	private static function is_allowed_file_path( $file, $for_write = false ) {
		$file = wp_normalize_path( $file );

		if ( '' === $file ) {
			return false;
		}

		$allowed_roots = array();
		$storage_dir   = self::get_storage_dir();

		if ( $storage_dir ) {
			$allowed_roots[] = wp_normalize_path( $storage_dir );
		}

		$upload = wp_upload_dir();

		if ( empty( $upload['error'] ) && ! empty( $upload['basedir'] ) ) {
			$allowed_roots[] = wp_normalize_path( $upload['basedir'] );
		}

		$paths_to_check = array( $file );

		if ( $for_write ) {
			$paths_to_check[] = wp_normalize_path( dirname( $file ) );
		}

		foreach ( $allowed_roots as $root ) {
			$root = trailingslashit( $root );

			foreach ( $paths_to_check as $path ) {
				if ( 0 === strpos( $path, $root ) || $path === untrailingslashit( $root ) ) {
					return true;
				}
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
