<?php
/**
 * Erase demo-tagged content step.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deletes only content tagged with the current demo id.
 */
class SaykoAI_Demo_Step_Erase {

	/**
	 * Run erase step.
	 *
	 * @param array<string, mixed> $config Import configuration.
	 * @return array<string, mixed>
	 */
	public function run( $config ) {
		if ( empty( $config['clean'] ) ) {
			return array(
				'success' => true,
				'skipped' => true,
				'message' => __( 'Clean install not requested.', 'saykoai' ),
			);
		}

		$demo_id = SaykoAI_Demo_Install_State::get_demo_id();
		if ( '' === $demo_id ) {
			$demo_id = isset( $config['site'] ) ? sanitize_key( $config['site'] ) : '';
		}

		$deleted = 0;

		$post_ids = get_posts(
			array(
				'post_type'      => 'any',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => SaykoAI_Demo_Install_Schema::META_DEMO_ITEM,
				'meta_value'     => $demo_id,
			)
		);

		foreach ( $post_ids as $post_id ) {
			wp_delete_post( $post_id, true );
			$deleted++;
		}

		$terms = get_terms(
			array(
				'taxonomy'   => get_taxonomies(),
				'hide_empty' => false,
				'meta_query' => array(
					array(
						'key'   => SaykoAI_Demo_Install_Schema::META_IMPORTED_TERM,
						'value' => $demo_id,
					),
				),
			)
		);

		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				wp_delete_term( $term->term_id, $term->taxonomy );
				$deleted++;
			}
		}

		return array(
			'success'       => true,
			'cleaned'       => true,
			'deleted_count' => $deleted,
			'message'       => sprintf(
				/* translators: %d: number of deleted items */
				__( 'Removed %d demo-tagged items.', 'saykoai' ),
				$deleted
			),
		);
	}
}
