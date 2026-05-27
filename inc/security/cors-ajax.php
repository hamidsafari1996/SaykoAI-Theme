<?php
defined( 'ABSPATH' ) || exit;

add_action( 'send_headers', function () {

	if ( ! defined( 'DOING_AJAX' ) || ! DOING_AJAX ) {
		return;
	}

	$origin = get_http_origin();
	if ( empty( $origin ) ) {
		return;
	}

	$site_host   = wp_parse_url( home_url(), PHP_URL_HOST );
	$origin_host = wp_parse_url( $origin, PHP_URL_HOST );

	$is_customizer_request =
		is_customize_preview()
		|| isset( $_REQUEST['wp_customize'] )
		|| (
			isset( $_REQUEST['action'] ) &&
			(
				strpos( sanitize_key( $_REQUEST['action'] ), 'customize' ) !== false ||
				strpos( sanitize_key( $_REQUEST['action'] ), 'saykoai' ) !== false
			)
		);

	if ( $origin_host !== $site_host && ! $is_customizer_request ) {
		return;
	}

	if ( headers_sent() ) {
		return;
	}

	header( 'Access-Control-Allow-Origin: ' . esc_url_raw( $origin ) );
	header( 'Access-Control-Allow-Credentials: true' );
	header( 'Access-Control-Allow-Methods: GET, POST, OPTIONS' );
	header( 'Access-Control-Allow-Headers: Content-Type, X-Requested-With, X-WP-Nonce' );

	if ( wp_is_options_request() ) {
		status_header( 200 );
		exit;
	}

}, 1 );