<?php
/**
 * Demo install persistent state (Blocksy-style currently_installing_demo).
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manages demo blob and install configuration in wp_options.
 */
class SaykoAI_Demo_Install_State {

	/**
	 * Get the full currently_installing_demo blob.
	 *
	 * @return array<string, mixed>
	 */
	public static function get() {
		$state = get_option( SaykoAI_Demo_Install_Schema::OPTION_CURRENTLY_INSTALLING, array() );
		return is_array( $state ) ? $state : array();
	}

	/**
	 * Merge data into install state.
	 *
	 * @param array<string, mixed> $data Partial state.
	 * @return void
	 */
	public static function merge( $data ) {
		$current = self::get();
		update_option(
			SaykoAI_Demo_Install_Schema::OPTION_CURRENTLY_INSTALLING,
			array_merge( $current, $data )
		);
	}

	/**
	 * Replace install state entirely.
	 *
	 * @param array<string, mixed> $state Full state blob.
	 * @return void
	 */
	public static function set( $state ) {
		update_option( SaykoAI_Demo_Install_Schema::OPTION_CURRENTLY_INSTALLING, $state );
	}

	/**
	 * Clear install state after finish.
	 *
	 * @return void
	 */
	public static function clear() {
		delete_option( SaykoAI_Demo_Install_Schema::OPTION_CURRENTLY_INSTALLING );
	}

	/**
	 * Get demo id from state.
	 *
	 * @return string
	 */
	public static function get_demo_id() {
		$state = self::get();
		if ( ! empty( $state['id'] ) ) {
			return (string) $state['id'];
		}
		if ( ! empty( $state['config']['site'] ) ) {
			return (string) $state['config']['site'];
		}
		return '';
	}

	/**
	 * Get import config from state.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_config() {
		$state = self::get();
		return isset( $state['config'] ) && is_array( $state['config'] ) ? $state['config'] : array();
	}

	/**
	 * Get manifest options payload.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_options_payload() {
		$state = self::get();
		if ( ! empty( $state['options'] ) && is_array( $state['options'] ) ) {
			return $state['options'];
		}
		return array();
	}
}
