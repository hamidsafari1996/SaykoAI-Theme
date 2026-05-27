<?php
/**
 * Dynamic CSS: LLM Single Chat (alongside inc/customizer/options/llm/single-chat.php)
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate LLM Single Chat CSS variables
 *
 * @return string CSS for LLM Single Chat variables (inner content of :root).
 */
function saykoai_dynamic_css_llm_single_chat() {
	$css = '';

	$layout = function_exists( 'saykoai_get_llm_single_chat_layout' )
		? saykoai_get_llm_single_chat_layout()
		: 'wide';
	$css .= ' --theme-customizer-llm-single-chat-layout: ' . esc_attr( $layout ) . ';';

	$show_title = get_theme_mod( 'llm_single_chat_show_title', true ) ? '1' : '0';
	$css .= ' --theme-customizer-llm-single-chat-show-title: ' . $show_title . ';';

	$title_color = get_theme_mod( 'llm_single_chat_title_color', '#1f2937' );
	$css .= ' --theme-customizer-llm-single-chat-title-color: ' . esc_attr( $title_color ) . ';';

	return $css;
}
