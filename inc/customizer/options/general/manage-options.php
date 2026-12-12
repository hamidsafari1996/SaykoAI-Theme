<?php
/**
 * Manage Options Section (Core > Manage Options)
 *
 * @package SaykoAI
 */

class SaykoAI_Manage_Options_Customizer {

    public function __construct( $wp_customize ) {
        $this->register_section( $wp_customize );
    }

    private function register_section( $wp_customize ) {
        // Add section under Core (after WordPress core sections)
        $wp_customize->add_section( 'saykoai_manage_options_section', [
            'title'    => __( 'Manage Options', 'saykoai' ),
            'priority' => 67,
        ] );

        // Dummy setting just to attach the custom control
        $wp_customize->add_setting( 'saykoai_manage_options_dummy', [
            'sanitize_callback' => 'sanitize_text_field',
        ] );

        // Add the custom control UI
        $wp_customize->add_control( new Saykoai_Manage_Options_Control( $wp_customize, 'saykoai_manage_options_dummy', [
            'section' => 'saykoai_manage_options_section',
        ] ) );
    }
}

// --------------------- Sanitization Helper ---------------------

/**
 * Recursively sanitize theme mod values from external import.
 * Data that cannot be validated must be sanitized per ThemeForest security requirements.
 *
 * @param mixed $value Raw value from import.
 * @return mixed Sanitized value safe for storage.
 */
function saykoai_sanitize_theme_mod_import_value( $value ) {
	if ( is_array( $value ) ) {
		$sanitized = array();
		foreach ( $value as $k => $v ) {
			$key = is_string( $k ) ? sanitize_key( $k ) : $k;
			$sanitized[ $key ] = saykoai_sanitize_theme_mod_import_value( $v );
		}
		return $sanitized;
	}

	if ( is_string( $value ) ) {
		$trimmed = trim( $value );
		if ( ( strlen( $trimmed ) >= 2 && ( ( $trimmed[0] === '{' && $trimmed[ strlen( $trimmed ) - 1 ] === '}' ) || ( $trimmed[0] === '[' && $trimmed[ strlen( $trimmed ) - 1 ] === ']' ) ) ) ) {
			$decoded = json_decode( $trimmed, true );
			if ( json_last_error() === JSON_ERROR_NONE && ( is_array( $decoded ) || is_object( $decoded ) ) ) {
				return saykoai_sanitize_theme_mod_import_value( $decoded );
			}
		}
		return sanitize_text_field( $value );
	}

	if ( is_bool( $value ) ) {
		return wp_validate_boolean( $value );
	}

	if ( is_int( $value ) || is_float( $value ) ) {
		return is_float( $value ) ? floatval( $value ) : absint( $value );
	}

	return $value;
}

// --------------------- Export Data Helper ---------------------

/**
 * Resolve a page title for export (used by pages_ids_options).
 *
 * @param int $page_id Page ID.
 * @return string
 */
function saykoai_get_page_title_for_export( $page_id ) {
	$page_id = absint( $page_id );
	if ( $page_id <= 0 ) {
		return '';
	}

	$page = get_post( $page_id );
	if ( ! $page || 'page' !== $page->post_type ) {
		return '';
	}

	return $page->post_title;
}

/**
 * Build title-based homepage settings for cross-site import resolution.
 *
 * @param array<string, mixed>|null $options Optional options subset with numeric page IDs.
 * @return array<string, string>
 */
function saykoai_build_pages_ids_options( $options = null ) {
	if ( null === $options ) {
		$options = array(
			'page_on_front'  => (int) get_option( 'page_on_front', 0 ),
			'page_for_posts' => (int) get_option( 'page_for_posts', 0 ),
		);
	}

	$pages_ids = array();

	foreach ( array( 'page_on_front', 'page_for_posts' ) as $key ) {
		if ( empty( $options[ $key ] ) ) {
			continue;
		}

		$title = saykoai_get_page_title_for_export( $options[ $key ] );
		if ( '' !== $title ) {
			$pages_ids[ $key ] = $title;
		}
	}

	return $pages_ids;
}

/**
 * Resolve a page ID from its title during Customizer option import.
 *
 * @param string $title Page title.
 * @return int
 */
function saykoai_resolve_page_id_by_title( $title ) {
	$title = trim( (string) $title );
	if ( '' === $title ) {
		return 0;
	}

	$query = new WP_Query(
		array(
			'post_type'              => 'page',
			'title'                  => $title,
			'post_status'            => 'any',
			'posts_per_page'         => 1,
			'no_found_rows'          => true,
			'ignore_sticky_posts'    => true,
			'update_post_term_cache' => false,
			'update_post_meta_cache' => false,
			'orderby'                => 'post_date ID',
			'order'                  => 'ASC',
		)
	);

	if ( ! empty( $query->posts ) ) {
		return (int) $query->posts[0]->ID;
	}

	return 0;
}

/**
 * Import Manage Options payload used by the Customizer export/import UI.
 *
 * @param array<string, mixed> $decoded Decoded options JSON.
 * @param array<string, mixed> $args    Import arguments.
 * @return true|WP_Error
 */
function saykoai_import_manage_options_payload( $decoded, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'defer_page_ids'        => false,
			'resolve_page_ids'      => true,
			'skip_page_options'     => false,
			'import_site_options'   => false,
			'import_custom_css'     => false,
		)
	);

	// Legacy: starter-site import defers homepage IDs and must not apply site options here.
	if ( ! empty( $args['skip_page_options'] ) ) {
		$args['import_site_options'] = false;
	}

	if ( ! is_array( $decoded ) ) {
		return new WP_Error( 'invalid_payload', __( 'Invalid import file.', 'saykoai' ) );
	}

	$mods = isset( $decoded['mods'] ) && is_array( $decoded['mods'] ) ? $decoded['mods'] : array();

	$validated_mods = array();
	foreach ( $mods as $key => $val ) {
		if ( is_string( $key ) && preg_match( '/^[a-zA-Z0-9_-]+$/', $key ) && strlen( $key ) <= 100 ) {
			$validated_mods[ $key ] = saykoai_sanitize_theme_mod_import_value( $val );
		}
	}

	if ( ! empty( $validated_mods['nav_menu_locations'] ) && is_array( $validated_mods['nav_menu_locations'] ) ) {
		$locs = $validated_mods['nav_menu_locations'];
		foreach ( $locs as $loc => $menu_id ) {
			$menu_id = absint( $menu_id );
			if ( $menu_id > 0 && ! wp_get_nav_menu_object( $menu_id ) ) {
				unset( $locs[ $loc ] );
			}
		}
		$validated_mods['nav_menu_locations'] = $locs;
	}

	$current = get_theme_mods();
	if ( ! is_array( $current ) ) {
		$current = array();
	}

	$merged      = array_merge( $current, $validated_mods );
	$option_key  = 'theme_mods_' . get_stylesheet();
	$update_ok   = update_option( $option_key, $merged );

	if ( false === $update_ok ) {
		$current_after = get_option( $option_key, array() );
		if ( $current_after !== $merged && serialize( $current_after ) !== serialize( $merged ) ) {
			return new WP_Error( 'update_failed', __( 'Failed to update theme options.', 'saykoai' ) );
		}
	}

	if ( ! empty( $args['import_site_options'] ) && ! empty( $decoded['options'] ) && is_array( $decoded['options'] ) ) {
		$opts = $decoded['options'];

		if ( isset( $opts['blogname'] ) ) {
			update_option( 'blogname', sanitize_text_field( $opts['blogname'] ) );
		}
		if ( isset( $opts['blogdescription'] ) ) {
			update_option( 'blogdescription', sanitize_text_field( $opts['blogdescription'] ) );
		}
		if ( isset( $opts['site_icon'] ) ) {
			$icon_id = absint( $opts['site_icon'] );
			if ( 0 === $icon_id || false !== get_post_status( $icon_id ) ) {
				update_option( 'site_icon', $icon_id );
			}
		}
		if ( isset( $opts['show_on_front'] ) && in_array( $opts['show_on_front'], array( 'posts', 'page' ), true ) ) {
			update_option( 'show_on_front', $opts['show_on_front'] );
		}

		if ( ! $args['defer_page_ids'] ) {
			$page_on_front  = isset( $opts['page_on_front'] ) ? absint( $opts['page_on_front'] ) : 0;
			$page_for_posts = isset( $opts['page_for_posts'] ) ? absint( $opts['page_for_posts'] ) : 0;

			if ( $args['resolve_page_ids'] && ! empty( $decoded['pages_ids_options'] ) && is_array( $decoded['pages_ids_options'] ) ) {
				if ( ! empty( $decoded['pages_ids_options']['page_on_front'] ) ) {
					$resolved = saykoai_resolve_page_id_by_title( $decoded['pages_ids_options']['page_on_front'] );
					if ( $resolved > 0 ) {
						$page_on_front = $resolved;
					}
				}
				if ( ! empty( $decoded['pages_ids_options']['page_for_posts'] ) ) {
					$resolved = saykoai_resolve_page_id_by_title( $decoded['pages_ids_options']['page_for_posts'] );
					if ( $resolved > 0 ) {
						$page_for_posts = $resolved;
					}
				}
			}

			if ( isset( $opts['page_on_front'] ) ) {
				if ( 0 === $page_on_front || false !== get_post_status( $page_on_front ) ) {
					update_option( 'page_on_front', $page_on_front );
				}
			}
			if ( isset( $opts['page_for_posts'] ) ) {
				if ( 0 === $page_for_posts || false !== get_post_status( $page_for_posts ) ) {
					update_option( 'page_for_posts', $page_for_posts );
				}
			}
		}
	}

	if ( ! empty( $args['import_custom_css'] ) && isset( $decoded['custom_css'] ) && is_string( $decoded['custom_css'] ) && function_exists( 'wp_update_custom_css_post' ) ) {
		wp_update_custom_css_post(
			wp_strip_all_tags( $decoded['custom_css'] ),
			array( 'stylesheet' => get_stylesheet() )
		);
	}

	return true;
}

/**
 * Build the Manage Options export payload.
 *
 * @param array<string, mixed> $args Export arguments.
 * @return array<string, mixed>
 */
function saykoai_get_manage_options_export_data( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'include_site_settings' => false,
		)
	);

	$mods = get_theme_mods();
	if ( ! is_array( $mods ) ) {
		$mods = array();
	}

	$export = array(
		'theme'        => get_stylesheet(),
		'generated_at' => gmdate( 'c' ),
		'mods'         => $mods,
	);

	if ( ! empty( $args['include_site_settings'] ) ) {
		$options = array(
			'blogname'        => get_option( 'blogname', '' ),
			'blogdescription' => get_option( 'blogdescription', '' ),
			'site_icon'       => get_option( 'site_icon', 0 ),
			'show_on_front'   => get_option( 'show_on_front', 'posts' ),
			'page_on_front'   => (int) get_option( 'page_on_front', 0 ),
			'page_for_posts'  => (int) get_option( 'page_for_posts', 0 ),
		);

		$custom_css = '';
		if ( function_exists( 'wp_get_custom_css' ) ) {
			$custom_css = wp_get_custom_css();
		}

		$export['options']           = $options;
		$export['pages_ids_options'] = saykoai_build_pages_ids_options( $options );
		$export['custom_css']        = $custom_css;
	}

	/**
	 * Filter the Manage Options export payload.
	 *
	 * @param array $export Export payload.
	 */
	return apply_filters( 'saykoai_export_options_payload', $export );
}

// --------------------- AJAX Handlers ---------------------

// Export theme options
add_action( 'wp_ajax_saykoai_export_options', function () {
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        wp_send_json_error( [ 'message' => __( 'Permission denied.', 'saykoai' ) ], 403 );
    }

    if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'saykoai_manage_options' ) ) {
        wp_send_json_error( [ 'message' => __( 'Security check failed.', 'saykoai' ) ], 403 );
    }

    $include_site_settings = ! empty( $_POST['include_site_settings'] );

    if ( ! $include_site_settings ) {
        wp_send_json_error(
            array(
                'message' => __( 'Enable the site settings checkbox before exporting or importing.', 'saykoai' ),
            ),
            400
        );
    }

    $export = saykoai_get_manage_options_export_data(
        array(
            'include_site_settings' => $include_site_settings,
        )
    );

    // JSON directly (no base64)
    $payload = wp_json_encode( $export );

    wp_send_json_success( [
        'payload'  => $payload,
        'filename' => 'saykoai-options-' . gmdate( 'Ymd-His' ) . '.json',
    ] );
} );

// Import theme options
add_action( 'wp_ajax_saykoai_import_options', function () {
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        wp_send_json_error( [ 'message' => __( 'Permission denied.', 'saykoai' ) ], 403 );
    }

    if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'saykoai_manage_options' ) ) {
        wp_send_json_error( [ 'message' => __( 'Security check failed.', 'saykoai' ) ], 403 );
    }

    $raw = isset( $_POST['data'] ) ? wp_unslash( $_POST['data'] ) : '';
    if ( ! is_string( $raw ) ) {
        wp_send_json_error( [ 'message' => __( 'Invalid import file.', 'saykoai' ) ], 400 );
    }

    $decoded = json_decode( $raw, true );

    if ( ! is_array( $decoded ) ) {
        wp_send_json_error( [ 'message' => __( 'Invalid import file.', 'saykoai' ) ], 400 );
    }

    $import_site_settings = ! empty( $_POST['import_site_settings'] );

    if ( ! $import_site_settings ) {
        wp_send_json_error(
            array(
                'message' => __( 'Enable the site settings checkbox before exporting or importing.', 'saykoai' ),
            ),
            400
        );
    }

    $result = saykoai_import_manage_options_payload(
        $decoded,
        array(
            'import_site_options' => $import_site_settings,
            'import_custom_css'     => $import_site_settings,
        )
    );

    if ( is_wp_error( $result ) ) {
        wp_send_json_error( [ 'message' => $result->get_error_message() ], 400 );
    }

    wp_send_json_success( [ 'message' => __( 'Theme and site settings imported successfully. Reloading…', 'saykoai' ) ] );
} );

// Reset theme options
add_action( 'wp_ajax_saykoai_reset_options', function () {
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        wp_send_json_error( [ 'message' => __( 'Permission denied.', 'saykoai' ) ], 403 );
    }

    if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'saykoai_manage_options' ) ) {
        wp_send_json_error( [ 'message' => __( 'Security check failed.', 'saykoai' ) ], 403 );
    }

    remove_theme_mods();

    wp_send_json_success( [ 'message' => __( 'Options reset successfully. Reloading…', 'saykoai' ) ] );
} );

// --------------------- Customizer Scripts ---------------------
add_action( 'customize_controls_enqueue_scripts', function () {
	// Enqueue the handle if not yet queued
	if ( ! wp_script_is( 'saykoai-customizer-controls', 'enqueued' ) && ! wp_script_is( 'saykoai-customizer-controls', 'registered' ) ) {
		$customizer_controls_path = saykoai_get_build_asset_path( 'js/customizer-controls.js' );
		if ( ! file_exists( $customizer_controls_path ) ) {
			return;
		}

		$customizer_controls_deps = array( 'jquery', 'customize-controls', 'wp-element', 'wp-i18n' );
		if ( wp_script_is( 'react-jsx-runtime', 'registered' ) ) {
			$customizer_controls_deps[] = 'react-jsx-runtime';
		}
		wp_enqueue_script(
			'saykoai-customizer-controls',
			get_parent_theme_file_uri( '/inc/build/js/customizer-controls.js' ),
			$customizer_controls_deps,
			saykoai_get_build_asset_version( 'js/customizer-controls.js' ),
			true
		);
	}

	// Provide AJAX and i18n data for Manage Options (used by inc/src/customizer/settings/settings.js)
	wp_localize_script( 'saykoai-customizer-controls', 'saykoaiCustomizerOptions', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'saykoai_manage_options' ),
		'i18n'     => array(
			'reset_confirm'        => esc_html__( 'Are you sure you want to reset all options to default?', 'saykoai' ),
			'import_failed'        => esc_html__( 'Import failed', 'saykoai' ),
			'reset_failed'         => esc_html__( 'Reset failed', 'saykoai' ),
			'import_core_confirm'  => esc_html__( 'This will overwrite WordPress site settings from the file (site title, tagline, site icon, homepage display, and Additional CSS). Continue?', 'saykoai' ),
			'site_settings_required' => esc_html__( 'Enable the site settings checkbox before exporting or importing.', 'saykoai' ),
			'export_failed'          => esc_html__( 'Export failed', 'saykoai' ),
		),
	) );
} );