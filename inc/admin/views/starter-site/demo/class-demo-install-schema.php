<?php
/**
 * Demo install schema constants (theme-side).
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared meta keys and option names for demo install.
 */
class SaykoAI_Demo_Install_Schema {

	const META_DEMO_ITEM          = '_saykoai_demo_item';
	const META_ORIGINAL_POST_ID   = '_saykoai_original_post_id';
	const META_IMPORTED_TERM      = '_saykoai_demo_imported_term';
	const OPTION_CURRENTLY_INSTALLING = 'currently_installing_demo';
	const OPTION_CURRENT_DEMO     = 'current_demo';
	const MANIFEST_FILENAME       = 'demo.manifest.json';
	const HOOK_INSTALL_FINISH     = 'theme:demo-install:finish';

	/**
	 * Import step order.
	 *
	 * @return string[]
	 */
	public static function get_steps() {
		if ( class_exists( 'SaykoAI_Demo_Package_Schema' ) ) {
			return SaykoAI_Demo_Package_Schema::get_import_steps();
		}

		return array(
			'register',
			'plugins',
			'erase',
			'options',
			'content',
			'images',
			'finish',
		);
	}
}
