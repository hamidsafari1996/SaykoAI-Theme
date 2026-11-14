<?php
/**
 * Dynamic CSS: Notification (alongside inc/customizer/options/general/)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate notification CSS variables.
 *
 * @return string CSS for notification variables (inner content of :root).
 */
function saykoai_dynamic_css_notification() {
	$css = '';

	$css .= ' --theme-customizer-notification-text-color: ' . esc_attr( saykoai_theme_mod( 'notification_text_color', '#ffffff' ) ) . ';';
	$css .= ' --theme-customizer-notification-border-style: ' . esc_attr( saykoai_theme_mod( 'notification_border_style', 'solid' ) ) . ';';
	$css .= ' --theme-customizer-notification-border-color: ' . esc_attr( saykoai_theme_mod( 'notification_border_color', '#d1d5db' ) ) . ';';

	$css .= ' --theme-customizer-notification-success-bg-color: ' . esc_attr( saykoai_theme_mod( 'notification_success_bg_color', '#10b981' ) ) . ';';
	$css .= ' --theme-customizer-notification-error-bg-color: ' . esc_attr( saykoai_theme_mod( 'notification_error_bg_color', '#ef4444' ) ) . ';';
	$css .= ' --theme-customizer-notification-info-bg-color: ' . esc_attr( saykoai_theme_mod( 'notification_info_bg_color', '#3b82f6' ) ) . ';';

	saykoai_dynamic_css_append_responsive_sides( $css, saykoai_theme_mod( 'notification_padding', '' ), 'notification-padding' );
	saykoai_dynamic_css_append_responsive_spacing_shorthand( $css, saykoai_theme_mod( 'notification_border_width', '' ), 'notification-border-width' );
	saykoai_dynamic_css_append_responsive_sides( $css, saykoai_theme_mod( 'notification_border_radius', '' ), 'notification-border-radius' );

	return $css;
}
