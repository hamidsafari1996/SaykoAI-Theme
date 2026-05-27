<?php
/**
 * Useful Plugins Tab Content
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Recommended plugins data
$recommended_plugins = array(
	'stackable' => array(
		'name' => __( 'Stackable – Gutenberg Blocks', 'saykoai' ),
		'description' => __( 'A Library of Page Builder Gutenberg Blocks which will reimagine the way you use the WordPress Block Editor.', 'saykoai' ),
		'status' => 'active',
		'action' => 'deactivate',
	),
	'jetengine' => array(
		'name' => __( 'JetEngine', 'saykoai' ),
		'description' => __( 'JetEngine is a dynamic content plugin that lets you build a complex websites fast and cost-effectively.', 'saykoai' ),
		'status' => 'not_installed',
		'action' => 'download',
	),
	'greenshift' => array(
		'name' => __( 'Greenshift', 'saykoai' ),
		'description' => __( 'Greenshift helps you create complex pages and animations without code skills and directly inside core editor.', 'saykoai' ),
		'status' => 'not_installed',
		'action' => 'install',
	),
	'modula' => array(
		'name' => __( 'Modula – Customizable Gallery Plugin', 'saykoai' ),
		'description' => __( 'Build stunning lightbox galleries, masonry grids, custom grids with no more than a few clicks right from the WordPress dashboard.', 'saykoai' ),
		'status' => 'not_installed',
		'action' => 'install',
	),
	'translatepress' => array(
		'name' => __( 'TranslatePress', 'saykoai' ),
		'description' => __( 'A better way to translate your WordPress site and go multilingual, directly from the front-end using a visual translation interface.s.', 'saykoai' ),
		'status' => 'not_installed',
		'action' => 'install',
	),
	'brizy' => array(
		'name' => __( 'Brizy Page Builder', 'saykoai' ),
		'description' => __( 'A new and innovative way of building WordPress pages visually. No designer or developer skills required. The only tools you\'ll need to master are clicks and drags.', 'saykoai' ),
		'status' => 'not_installed',
		'action' => 'install',
	),
	'elementor' => array(
		'name' => __( 'Elementor Page Builder', 'saykoai' ),
		'description' => __( 'The most advanced frontend drag & drop page builder. Create high-end, pixel perfect websites at record speeds. Any theme, any page, any design.', 'saykoai' ),
		'status' => 'not_installed',
		'action' => 'install',
	),
	'hubspot' => array(
		'name' => __( 'HubSpot', 'saykoai' ),
		'description' => __( 'Capture, organize and engage web visitors with free forms, live chat, CRM (contact management), email marketing, and analytics.', 'saykoai' ),
		'status' => 'not_installed',
		'action' => 'install',
	),
	'wpforms' => array(
		'name' => __( 'WPForms - Contact Form', 'saykoai' ),
		'description' => __( 'Drag & Drop online form builder that helps you create beautiful contact forms with just a few clicks.', 'saykoai' ),
		'status' => 'active',
		'action' => 'deactivate',
	),
);
?>

<div class="saykoai-tab-content max-w-6xl mx-auto py-8 px-6 border-x-[.5px] border-stone-300 h-full">
	<div class="plugins-grid grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
		<?php foreach ( $recommended_plugins as $plugin_key => $plugin ) : ?>
		<div class="plugin-card bg-white p-6 rounded-lg shadow-sm border border-gray-100 w-full m-0 flex flex-col">
			<h3 class="text-xl font-medium mb-2"><?php echo esc_html( $plugin['name'] ); ?></h3>
			
			<div class="plugin-description mb-6">
				<p class="text-gray-600"><?php echo esc_html( $plugin['description'] ); ?></p>
			</div>

			<div class="plugin-actions mt-auto">
				<?php if ( $plugin['action'] === 'deactivate' ) : ?>
					<button class="button py-2 px-4 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition-colors">
						<?php esc_html_e( 'Deactivate', 'saykoai' ); ?>
					</button>
				<?php elseif ( $plugin['action'] === 'download' ) : ?>
					<button class="button py-2 px-4 bg-blue-50 text-blue-700 rounded hover:bg-blue-100 transition-colors">
						<?php esc_html_e( 'Download', 'saykoai' ); ?>
					</button>
				<?php else : ?>
					<button class="button py-2 px-4 bg-blue-50 text-blue-700 rounded hover:bg-blue-100 transition-colors">
						<?php esc_html_e( 'Install', 'saykoai' ); ?>
					</button>
				<?php endif; ?>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
</div>