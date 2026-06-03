<?php
/**
 * Erase previously imported demo content.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SaykoAI_Starter_Content_Eraser {

	public static function handle_erase() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$scope = isset( $_POST['scope'] ) ? sanitize_text_field( wp_unslash( $_POST['scope'] ) ) : 'all';

		if ( ! in_array( $scope, array( 'all', 'content', 'widgets' ), true ) ) {
			$scope = 'all';
		}

		if ( 'content' === $scope || 'all' === $scope ) {
			self::erase_default_pages();
			self::reset_previous_posts();
			self::reset_previous_terms();
			self::reset_menus();
		}

		if ( 'widgets' === $scope || 'all' === $scope ) {
			self::reset_widgets_data();
		}

		wp_send_json_success();
	}

	private static function reset_previous_posts() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$post_ids = $wpdb->get_col(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key='saykoai_starter_imported_post'"
		);

		foreach ( $post_ids as $post_id ) {
			wp_delete_post( (int) $post_id, true );
		}
	}

	private static function reset_previous_terms() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$term_ids = $wpdb->get_col(
			"SELECT term_id FROM {$wpdb->termmeta} WHERE meta_key='saykoai_starter_imported_term'"
		);

		foreach ( $term_ids as $term_id ) {
			if ( ! $term_id ) {
				continue;
			}

			$term = get_term( $term_id );

			if ( ! $term || is_wp_error( $term ) ) {
				continue;
			}

			wp_delete_term( $term_id, $term->taxonomy );
		}
	}

	private static function erase_default_pages() {
		$sample_page      = get_page_by_path( 'sample-page', OBJECT, 'page' );
		$hello_world_post = get_page_by_path( 'hello-world', OBJECT, 'post' );

		if ( $sample_page ) {
			wp_delete_post( $sample_page->ID, true );
		}

		if ( $hello_world_post ) {
			wp_delete_post( $hello_world_post->ID, true );
		}
	}

	private static function reset_menus() {
		$menus = get_terms(
			array(
				'taxonomy'   => 'nav_menu',
				'hide_empty' => false,
			)
		);

		foreach ( $menus as $single_menu ) {
			if ( isset( $single_menu->term_id ) ) {
				wp_delete_nav_menu( $single_menu->term_id );
			}
		}
	}

	private static function reset_widgets_data() {
		$sidebars_widgets = get_option( 'sidebars_widgets', array() );

		if ( ! isset( $sidebars_widgets['wp_inactive_widgets'] ) ) {
			$sidebars_widgets['wp_inactive_widgets'] = array();
		}

		foreach ( $sidebars_widgets as $sidebar_id => $widgets ) {
			if ( ! $widgets || 'wp_inactive_widgets' === $sidebar_id || 'array_version' === $sidebar_id ) {
				continue;
			}

			foreach ( $widgets as $widget_id ) {
				$sidebars_widgets['wp_inactive_widgets'][] = $widget_id;
			}

			$sidebars_widgets[ $sidebar_id ] = array();
		}

		update_option( 'sidebars_widgets', $sidebars_widgets );
		unset( $sidebars_widgets['array_version'] );
		set_theme_mod(
			'sidebars_widgets',
			array(
				'time' => time(),
				'data' => $sidebars_widgets,
			)
		);
	}
}
