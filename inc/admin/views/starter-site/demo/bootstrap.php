<?php
/**
 * Demo install module bootstrap.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo_dir = __DIR__;

require_once $demo_dir . '/class-demo-install-schema.php';
require_once $demo_dir . '/class-demo-install-state.php';
require_once $demo_dir . '/class-demo-content-importer.php';
require_once $demo_dir . '/class-demo-step-register.php';
require_once $demo_dir . '/class-demo-step-erase.php';
require_once $demo_dir . '/class-demo-step-plugins.php';
require_once $demo_dir . '/class-demo-step-options.php';
require_once $demo_dir . '/class-demo-step-content.php';
require_once $demo_dir . '/class-demo-step-finish.php';
