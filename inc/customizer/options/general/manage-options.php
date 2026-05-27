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
 * Build the Manage Options export payload.
 *
 * @return array<string, mixed>
 */
function saykoai_get_manage_options_export_data() {
	$mods = get_theme_mods();
	if ( ! is_array( $mods ) ) {
		$mods = array();
	}

	// Site Identity (options, not theme_mods)
	$options = array(
		'blogname'        => get_option( 'blogname', '' ),
		'blogdescription' => get_option( 'blogdescription', '' ),
		'site_icon'       => get_option( 'site_icon', 0 ),
	);

	// Homepage Settings
	$options['show_on_front']  = get_option( 'show_on_front', 'posts' );
	$options['page_on_front']  = (int) get_option( 'page_on_front', 0 );
	$options['page_for_posts'] = (int) get_option( 'page_for_posts', 0 );

	// Additional CSS
	$custom_css = '';
	if ( function_exists( 'wp_get_custom_css' ) ) {
		$custom_css = wp_get_custom_css();
	}

	// Menus: nav_menu_locations (include in mods - do not unset)
	// Already in $mods from get_theme_mods()

	$export = array(
		'theme'        => get_stylesheet(),
		'generated_at' => gmdate( 'c' ),
		'mods'         => $mods,
		'options'      => $options,
		'custom_css'   => $custom_css,
	);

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
    if ( ! current_user_can( 'customize' ) ) {
        wp_send_json_error( [ 'message' => __( 'Permission denied.', 'saykoai' ) ], 403 );
    }

    if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'saykoai_manage_options' ) ) {
        wp_send_json_error( [ 'message' => __( 'Security check failed.', 'saykoai' ) ], 403 );
    }

    $export = saykoai_get_manage_options_export_data();

    // JSON directly (no base64)
    $payload = wp_json_encode( $export );

    wp_send_json_success( [
        'payload'  => $payload,
        'filename' => 'saykoai-options-' . gmdate( 'Ymd-His' ) . '.json',
    ] );
} );

// Import theme options
add_action( 'wp_ajax_saykoai_import_options', function () {
    if ( ! current_user_can( 'customize' ) ) {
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

    $mods = isset( $decoded['mods'] ) && is_array( $decoded['mods'] ) ? $decoded['mods'] : [];

    // Validate mod keys and sanitize values (data from external import must be sanitized)
    $validated_mods = array();
    foreach ( $mods as $key => $val ) {
        if ( is_string( $key ) && preg_match( '/^[a-zA-Z0-9_-]+$/', $key ) && strlen( $key ) <= 100 ) {
            $validated_mods[ $key ] = saykoai_sanitize_theme_mod_import_value( $val );
        }
    }

    // For nav_menu_locations: only keep assignments where the menu exists on this site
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

    $mods = $validated_mods;

    $current = get_theme_mods();
    if ( ! is_array( $current ) ) {
        $current = [];
    }

    $merged = array_merge( $current, $mods );
    $option_key = 'theme_mods_' . get_stylesheet();
    update_option( $option_key, $merged );

    // Import Site Identity
    if ( ! empty( $decoded['options'] ) && is_array( $decoded['options'] ) ) {
        $opts = $decoded['options'];
        if ( isset( $opts['blogname'] ) ) {
            update_option( 'blogname', sanitize_text_field( $opts['blogname'] ) );
        }
        if ( isset( $opts['blogdescription'] ) ) {
            update_option( 'blogdescription', sanitize_text_field( $opts['blogdescription'] ) );
        }
        if ( isset( $opts['site_icon'] ) ) {
            $icon_id = absint( $opts['site_icon'] );
            if ( $icon_id === 0 || get_post_status( $icon_id ) !== false ) {
                update_option( 'site_icon', $icon_id );
            }
        }
        if ( isset( $opts['show_on_front'] ) && in_array( $opts['show_on_front'], array( 'posts', 'page' ), true ) ) {
            update_option( 'show_on_front', $opts['show_on_front'] );
        }
        if ( isset( $opts['page_on_front'] ) ) {
            $page_id = absint( $opts['page_on_front'] );
            if ( $page_id === 0 || get_post_status( $page_id ) !== false ) {
                update_option( 'page_on_front', $page_id );
            }
        }
        if ( isset( $opts['page_for_posts'] ) ) {
            $page_id = absint( $opts['page_for_posts'] );
            if ( $page_id === 0 || get_post_status( $page_id ) !== false ) {
                update_option( 'page_for_posts', $page_id );
            }
        }
    }

    // Import Additional CSS
    if ( isset( $decoded['custom_css'] ) && is_string( $decoded['custom_css'] ) && function_exists( 'wp_update_custom_css_post' ) ) {
        wp_update_custom_css_post( wp_strip_all_tags( $decoded['custom_css'] ), array( 'stylesheet' => get_stylesheet() ) );
    }

    wp_send_json_success( [ 'message' => __( 'Options imported successfully. Reloading…', 'saykoai' ) ] );
} );

// Reset theme options
add_action( 'wp_ajax_saykoai_reset_options', function () {
    if ( ! current_user_can( 'customize' ) ) {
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
			'reset_confirm'  => esc_html__( 'Are you sure you want to reset all options to default?', 'saykoai' ),
			'import_failed'  => esc_html__( 'Import failed', 'saykoai' ),
			'reset_failed'   => esc_html__( 'Reset failed', 'saykoai' ),
		),
	) );
} );