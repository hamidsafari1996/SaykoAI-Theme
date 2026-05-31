<?php
/**
 * Finish install step — pages_ids resolution, URL/ID/menu patching.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Finalizes demo install with Blocksy-style finish patching.
 */
class SaykoAI_Demo_Step_Finish {

	/**
	 * Starter import handler.
	 *
	 * @var SaykoAI_Starter_Sites_Import
	 */
	private $import;

	/**
	 * Constructor.
	 *
	 * @param SaykoAI_Starter_Sites_Import $import Starter import instance.
	 */
	public function __construct( SaykoAI_Starter_Sites_Import $import ) {
		$this->import = $import;
	}

	/**
	 * Run finish step.
	 *
	 * @param array<string, mixed> $config Import configuration.
	 * @return array<string, mixed>|WP_Error
	 */
	public function run( $config ) {
		$user_id = get_current_user_id();

		if ( ! function_exists( 'saykoai_apply_pages_ids_options' ) ) {
			require_once get_parent_theme_file_path( '/inc/customizer/options/general/manage-options.php' );
		}

		$options_payload = SaykoAI_Demo_Install_State::get_options_payload();
		if ( ! empty( $options_payload ) ) {
			saykoai_apply_pages_ids_options(
				array(
					'pages_ids_options' => isset( $options_payload['pages_ids_options'] ) ? $options_payload['pages_ids_options'] : array(),
				)
			);
		}

		$this->import->remap_post_ids_in_theme_mods_public( $user_id );
		$this->import->backfill_attachment_urls_public( $user_id );
		$this->import->remap_featured_images_public( $user_id );
		$this->import->remap_attachment_urls_public( $user_id );
		$this->import->remap_menu_locations_public( $user_id );
		$this->import->dedupe_nav_menu_items_public();

		flush_rewrite_rules( false );

		if ( function_exists( 'wp_cache_flush' ) ) {
			wp_cache_flush();
		}

		$demo_id = SaykoAI_Demo_Install_State::get_demo_id();

		do_action(
			SaykoAI_Demo_Install_Schema::HOOK_INSTALL_FINISH,
			$demo_id,
			$config
		);

		$this->import->clear_import_transients_public( $user_id );
		SaykoAI_Demo_Install_State::clear();

		update_option(
			'saykoai_last_import',
			array(
				'site'      => isset( $config['site'] ) ? $config['site'] : $demo_id,
				'timestamp' => current_time( 'mysql' ),
				'user'      => $user_id,
			)
		);

		return array(
			'success' => true,
			'message' => __( 'Import completed successfully.', 'saykoai' ),
		);
	}
}
