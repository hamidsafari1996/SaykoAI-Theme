<?php
/**
 * Optional dismissible notice recommending SaykoAI Companion from WordPress.org.
 *
 * @package SaykoAI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the companion plugin is loaded.
 *
 * @return bool
 */
function saykoai_is_companion_loaded() {
	return class_exists( '\SaykoAI\Companion\Bootstrap' );
}

/**
 * Show a single admin notice linking to the WordPress.org plugin page.
 *
 * @return void
 */
function saykoai_companion_admin_notice() {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}

	if ( saykoai_is_companion_loaded() ) {
		return;
	}

	$user_id = get_current_user_id();
	if ( $user_id && get_user_meta( $user_id, 'saykoai_companion_notice_dismissed', true ) ) {
		return;
	}

	$plugin_url  = 'https://wordpress.org/plugins/saykoai-companion/';
	$dismiss_url = wp_nonce_url(
		add_query_arg( 'saykoai_dismiss_companion_notice', '1' ),
		'saykoai_dismiss_companion_notice'
	);
	?>
	<div class="notice notice-info">
		<p>
			<?php
			echo wp_kses(
				sprintf(
					/* translators: 1: Appearance admin page URL, 2: WordPress.org plugin URL */
					__( 'SaykoAI Companion is optional. It adds template layouts and extra features. Install it from <a href="%1$s">Appearance → SaykoAI</a>, or from <a href="%2$s">WordPress.org</a>.', 'saykoai' ),
					esc_url( admin_url( 'themes.php?page=saykoai-theme' ) ),
					esc_url( $plugin_url )
				),
				array(
					'a' => array(
						'href' => array(),
					),
				)
			);
			?>
		</p>
		<p>
			<a href="<?php echo esc_url( $dismiss_url ); ?>"><?php esc_html_e( 'Dismiss this notice', 'saykoai' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'saykoai_companion_admin_notice' );

/**
 * Persist notice dismissal in user meta (not a theme option).
 *
 * @return void
 */
function saykoai_companion_handle_notice_dismiss() {
	if ( empty( $_GET['saykoai_dismiss_companion_notice'] ) ) {
		return;
	}

	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}

	check_admin_referer( 'saykoai_dismiss_companion_notice' );

	$user_id = get_current_user_id();
	if ( $user_id ) {
		update_user_meta( $user_id, 'saykoai_companion_notice_dismissed', '1' );
	}

	wp_safe_redirect( remove_query_arg( array( 'saykoai_dismiss_companion_notice', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'saykoai_companion_handle_notice_dismiss' );
