<?php
/**
 * SaykoAI Custom Fonts Handler
 *
 * Handles font upload, storage, and integration with the Font Manager.
 *
 * @package SaykoAI
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SaykoAI Custom Fonts class
 */
class SaykoAI_Custom_Fonts {

	/**
	 * Option key for storing custom fonts
	 */
	const OPTION_KEY = 'saykoai_custom_fonts';

	/**
	 * Upload subdirectory
	 */
	const UPLOAD_SUBDIR = 'saykoai-fonts';

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'wp_ajax_saykoai_upload_custom_font', array( $this, 'ajax_upload_font' ) );
		add_action( 'wp_ajax_saykoai_delete_custom_font', array( $this, 'ajax_delete_font' ) );
		add_action( 'wp_ajax_saykoai_toggle_font_preload', array( $this, 'ajax_toggle_preload' ) );
	}

	/**
	 * Infer font weight and style from filename.
	 *
	 * @param string $filename Filename without path.
	 * @return array [weight, style]
	 */
	private static function infer_weight_style_from_filename( $filename ) {
		$base  = pathinfo( $filename, PATHINFO_FILENAME );
		$style = 'normal';
		$weight = '400';
		$lower = strtolower( $base );
		if ( strpos( $lower, 'italic' ) !== false ) {
			$style = 'italic';
		}
		if ( preg_match( '/\b(thin|hairline)\b/i', $base ) ) {
			$weight = '100';
		} elseif ( preg_match( '/\bextralight|ultralight\b/i', $base ) ) {
			$weight = '200';
		} elseif ( preg_match( '/\blight\b/i', $base ) ) {
			$weight = '300';
		} elseif ( preg_match( '/\bregular|normal|book\b/i', $base ) || preg_match( '/-400(?:i)?$/i', $base ) ) {
			$weight = '400';
		} elseif ( preg_match( '/\bmedium\b/i', $base ) ) {
			$weight = '500';
		} elseif ( preg_match( '/\bsemibold|demibold|demi\b/i', $base ) ) {
			$weight = '600';
		} elseif ( preg_match( '/\bbold\b/i', $base ) ) {
			$weight = '700';
		} elseif ( preg_match( '/\bextrabold|ultrabold\b/i', $base ) ) {
			$weight = '800';
		} elseif ( preg_match( '/\bblack|heavy\b/i', $base ) ) {
			$weight = '900';
		} elseif ( preg_match( '/(\d{3})/', $base, $m ) ) {
			$weight = $m[1];
		}
		return array( $weight, $style );
	}

	/**
	 * Get all custom fonts
	 *
	 * @return array
	 */
	public static function get_fonts() {
		$fonts = get_option( self::OPTION_KEY, array() );
		return is_array( $fonts ) ? $fonts : array();
	}

	/**
	 * Get unique font family names from custom fonts (for dropdown)
	 *
	 * @return array
	 */
	public static function get_font_families() {
		$fonts   = self::get_fonts();
		$families = array();
		foreach ( $fonts as $entry ) {
			if ( ! empty( $entry['family'] ) ) {
				$families[ $entry['family'] ] = $entry['family'];
			}
		}
		return array_unique( $families );
	}

	/**
	 * Get custom font entries for a given family (for @font-face generation)
	 *
	 * @param string $family Font family name.
	 * @return array
	 */
	public static function get_entries_for_family( $family ) {
		$fonts  = self::get_fonts();
		$result = array();
		foreach ( $fonts as $id => $entry ) {
			$has_file = ! empty( $entry['file_url'] ) || ! empty( $entry['woff_url'] ) || ! empty( $entry['ttf_url'] );
			if ( isset( $entry['family'] ) && $entry['family'] === $family && $has_file ) {
				$result[ $id ] = $entry;
			}
		}
		return $result;
	}

	/**
	 * Check if a font family is a custom font
	 *
	 * @param string $family Font family name.
	 * @return bool
	 */
	public static function is_custom_font( $family ) {
		$families = self::get_font_families();
		return isset( $families[ $family ] );
	}

	/**
	 * Get preload URLs for custom fonts marked for preload
	 *
	 * @return array
	 */
	public static function get_preload_urls() {
		$fonts = self::get_fonts();
		$urls  = array();
		foreach ( $fonts as $entry ) {
			if ( empty( $entry['preload'] ) ) {
				continue;
			}
			$url = ! empty( $entry['file_url'] ) ? $entry['file_url'] : ( ! empty( $entry['woff_url'] ) ? $entry['woff_url'] : ( ! empty( $entry['ttf_url'] ) ? $entry['ttf_url'] : '' ) );
			if ( $url ) {
				$urls[] = $url;
			}
		}
		return $urls;
	}

	/**
	 * Ensure upload directory exists
	 *
	 * @return string|WP_Error Path or error.
	 */
	private function get_upload_dir() {
		$upload = wp_upload_dir();
		if ( $upload['error'] ) {
			return new WP_Error( 'upload_dir', $upload['error'] );
		}
		$dir = $upload['basedir'] . '/' . self::UPLOAD_SUBDIR;
		if ( ! file_exists( $dir ) ) {
			wp_mkdir_p( $dir );
		}
		return $dir;
	}

	/**
	 * AJAX: Upload custom font
	 */
	public function ajax_upload_font() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'saykoai' ) ), 403 );
		}
		check_ajax_referer( 'saykoai_custom_fonts', 'nonce' );

		$family  = isset( $_POST['family'] ) ? sanitize_text_field( wp_unslash( $_POST['family'] ) ) : '';
		$preload = wp_validate_boolean( isset( $_POST['preload'] ) ? wp_unslash( $_POST['preload'] ) : false );

		if ( empty( $family ) ) {
			wp_send_json_error( array( 'message' => __( 'Font family name is required.', 'saykoai' ) ), 400 );
		}

		$woff2 = isset( $_FILES['file'] ) && $_FILES['file']['error'] === UPLOAD_ERR_OK ? $_FILES['file'] : null;
		$woff  = isset( $_FILES['file_woff'] ) && $_FILES['file_woff']['error'] === UPLOAD_ERR_OK ? $_FILES['file_woff'] : null;
		$ttf   = isset( $_FILES['file_ttf'] ) && $_FILES['file_ttf']['error'] === UPLOAD_ERR_OK ? $_FILES['file_ttf'] : null;

		if ( ! $woff2 ) {
			wp_send_json_error( array( 'message' => __( 'Please select a .woff2 font file. WOFF and TTF are optional.', 'saykoai' ) ), 400 );
		}

		$ext = strtolower( pathinfo( $woff2['name'], PATHINFO_EXTENSION ) );
		if ( $ext !== 'woff2' ) {
			wp_send_json_error( array( 'message' => __( 'The required file must be .woff2. WOFF and TTF are optional.', 'saykoai' ) ), 400 );
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		$upload_dir = $this->get_upload_dir();
		if ( is_wp_error( $upload_dir ) ) {
			wp_send_json_error( array( 'message' => $upload_dir->get_error_message() ), 500 );
		}

		$id     = wp_generate_uuid4();
		$slug   = sanitize_title( $family );
		$subdir = $slug . '-' . substr( $id, 0, 8 );
		$target = $upload_dir . '/' . $subdir;

		if ( ! file_exists( $target ) ) {
			wp_mkdir_p( $target );
		}

		$upload_base = wp_upload_dir();
		$base_url    = $upload_base['baseurl'] . '/' . self::UPLOAD_SUBDIR . '/' . $subdir . '/';
		$entry       = array(
			'family'  => $family,
			'weight'  => '400',
			'style'   => 'normal',
			'preload' => $preload,
		);

		$files_to_save = array( array( 'file' => $woff2, 'key' => 'file_url' ) );
		if ( $woff ) {
			$woff_ext = strtolower( pathinfo( $woff['name'], PATHINFO_EXTENSION ) );
			if ( $woff_ext === 'woff' ) {
				$files_to_save[] = array( 'file' => $woff, 'key' => 'woff_url' );
			}
		}
		if ( $ttf ) {
			$ttf_ext = strtolower( pathinfo( $ttf['name'], PATHINFO_EXTENSION ) );
			if ( $ttf_ext === 'ttf' ) {
				$files_to_save[] = array( 'file' => $ttf, 'key' => 'ttf_url' );
			}
		}

		foreach ( $files_to_save as $idx => $item ) {
			$f     = $item['file'];
			$f_ext = strtolower( pathinfo( $f['name'], PATHINFO_EXTENSION ) );
			$fname = sanitize_file_name( $f['name'] );
			if ( empty( $fname ) ) {
				$fname = ( 0 === $idx ? 'font' : $item['key'] ) . '.' . $f_ext;
			}
			$filepath = $target . '/' . $fname;
			if ( ! move_uploaded_file( $f['tmp_name'], $filepath ) ) {
				wp_send_json_error( array( 'message' => __( 'Failed to save the uploaded file.', 'saykoai' ) ), 500 );
			}
			$entry[ $item['key'] ] = $base_url . $fname;
			if ( 0 === $idx ) {
				list( $entry['weight'], $entry['style'] ) = self::infer_weight_style_from_filename( $fname );
			}
		}

		$fonts       = self::get_fonts();
		$fonts[ $id ] = $entry;
		update_option( self::OPTION_KEY, $fonts );

		wp_send_json_success( array(
			'id'      => $id,
			'family'  => $family,
			'preload' => $preload,
		) );
	}

	/**
	 * AJAX: Delete custom font
	 */
	public function ajax_delete_font() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'saykoai' ) ), 403 );
		}
		check_ajax_referer( 'saykoai_custom_fonts', 'nonce' );

		$id = isset( $_POST['id'] ) ? sanitize_text_field( wp_unslash( $_POST['id'] ) ) : '';
		if ( empty( $id ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid font ID.', 'saykoai' ) ), 400 );
		}

		$fonts = self::get_fonts();
		if ( ! isset( $fonts[ $id ] ) ) {
			wp_send_json_error( array( 'message' => __( 'Font not found.', 'saykoai' ) ), 404 );
		}

		$entry      = $fonts[ $id ];
		$upload_dir = wp_upload_dir();
		$url_keys   = array( 'file_url', 'woff_url', 'ttf_url' );
		$dir_path   = null;
		foreach ( $url_keys as $key ) {
			if ( empty( $entry[ $key ] ) ) {
				continue;
			}
			$rel_path  = str_replace( $upload_dir['baseurl'] . '/', '', $entry[ $key ] );
			$file_path = $upload_dir['basedir'] . '/' . $rel_path;
			if ( file_exists( $file_path ) ) {
				wp_delete_file( $file_path );
			}
			if ( null === $dir_path ) {
				$dir_path = dirname( $file_path );
			}
		}
		if ( $dir_path && is_dir( $dir_path ) && count( glob( $dir_path . '/*' ) ) === 0 ) {
			rmdir( $dir_path );
		}

		unset( $fonts[ $id ] );
		update_option( self::OPTION_KEY, $fonts );

		wp_send_json_success( array( 'deleted' => true ) );
	}

	/**
	 * AJAX: Toggle preload for a font
	 */
	public function ajax_toggle_preload() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'saykoai' ) ), 403 );
		}
		check_ajax_referer( 'saykoai_custom_fonts', 'nonce' );

		$id      = isset( $_POST['id'] ) ? sanitize_text_field( wp_unslash( $_POST['id'] ) ) : '';
		$preload = wp_validate_boolean( isset( $_POST['preload'] ) ? wp_unslash( $_POST['preload'] ) : false );

		if ( empty( $id ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid font ID.', 'saykoai' ) ), 400 );
		}

		$fonts = self::get_fonts();
		if ( ! isset( $fonts[ $id ] ) ) {
			wp_send_json_error( array( 'message' => __( 'Font not found.', 'saykoai' ) ), 404 );
		}

		$fonts[ $id ]['preload'] = $preload;
		update_option( self::OPTION_KEY, $fonts );

		wp_send_json_success( array( 'preload' => $preload ) );
	}

	/**
	 * Generate @font-face CSS for custom fonts
	 *
	 * @return string
	 */
	public static function generate_font_face_css() {
		$fonts = self::get_fonts();
		$css   = '';
		foreach ( $fonts as $entry ) {
			$has_file = ! empty( $entry['file_url'] ) || ! empty( $entry['woff_url'] ) || ! empty( $entry['ttf_url'] );
			if ( empty( $entry['family'] ) || ! $has_file ) {
				continue;
			}
			$family = sanitize_text_field( $entry['family'] );
			$weight = isset( $entry['weight'] ) ? $entry['weight'] : '400';
			$style  = isset( $entry['style'] ) ? $entry['style'] : 'normal';

			$src_parts = array();
			if ( ! empty( $entry['file_url'] ) ) {
				$src_parts[] = "url('" . esc_url( $entry['file_url'] ) . "') format('woff2')";
			}
			if ( ! empty( $entry['woff_url'] ) ) {
				$src_parts[] = "url('" . esc_url( $entry['woff_url'] ) . "') format('woff')";
			}
			if ( ! empty( $entry['ttf_url'] ) ) {
				$src_parts[] = "url('" . esc_url( $entry['ttf_url'] ) . "') format('truetype')";
			}
			if ( empty( $src_parts ) ) {
				continue;
			}

			$css .= "@font-face {\n";
			$css .= "  font-family: '{$family}';\n";
			$css .= "  font-style: {$style};\n";
			$css .= "  font-weight: {$weight};\n";
			$css .= "  font-display: swap;\n";
			$css .= "  src: " . implode( ', ', $src_parts ) . ";\n";
			$css .= "}\n\n";
		}
		return $css;
	}
}
