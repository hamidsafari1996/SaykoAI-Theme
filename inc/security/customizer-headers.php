<?php
defined( 'ABSPATH' ) || exit;

function saykoai_customizer_headers_cleanup() {

	if ( ! is_customize_preview() || headers_sent() ) {
		return;
	}

	header_remove( 'X-Frame-Options' );
	header_remove( 'x-frame-options' );
	header_remove( 'Content-Security-Policy' );
	header_remove( 'X-Content-Security-Policy' );
}

add_action( 'init', 'saykoai_customizer_headers_cleanup', 1 );
add_action( 'template_redirect', 'saykoai_customizer_headers_cleanup', 1 );
add_action( 'send_headers', 'saykoai_customizer_headers_cleanup', 999 );