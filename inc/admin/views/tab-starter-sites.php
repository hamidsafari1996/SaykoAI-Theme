<?php
/**
 * Starter Sites Tab Content - Responsive Tailwind CSS Design
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load API class
require_once get_parent_theme_file_path( '/inc/admin/views/starter-site/class-starter-api.php' );

// Import class is loaded early in admin class constructor for AJAX handlers
// No need to require it here, but ensure it's available if needed
if ( ! class_exists( 'SaykoAI_Starter_Sites_Import' ) ) {
	require_once get_parent_theme_file_path( '/inc/admin/views/starter-site/class-starter-import.php' );
}

// Initialize API and fetch demos
$api = new SaykoAI_Starter_Sites_API();
$starter_sites = array();
$starter_required_plugins = array();

// Check if we should force refresh (via query parameter or filter) - only for users who can manage options
$force_refresh = ( current_user_can( 'manage_options' ) && isset( $_GET['refresh_starter_sites'] ) ) || apply_filters( 'saykoai_starter_sites_force_refresh', false );

// If force refresh is requested, clear cache first
if ( $force_refresh ) {
	$api->clear_cache();
}

// Fetch demos from API (with optional force refresh)
$demos_response = $api->get_starter_sites( array(), $force_refresh );

// Check which demo is currently installed
$installed_demo = get_option( 'saykoai_last_import', false );
$installed_site_key = ( $installed_demo && isset( $installed_demo['site'] ) ) ? $installed_demo['site'] : '';

if ( ! is_wp_error( $demos_response ) && ! empty( $demos_response ) ) {
	// Process each demo from API
	foreach ( $demos_response as $site_key => $site_data ) {
		$starter_sites[ $site_key ] = $site_data;

		// Fetch metadata if metadata URL is provided
		$metadata_url = isset( $site_data['metadata_url'] ) ? $site_data['metadata_url'] : '';
		if ( ! empty( $metadata_url ) ) {
			$metadata = $api->get_site_metadata( $site_key, $metadata_url );
			if ( ! is_wp_error( $metadata ) && ! empty( $metadata ) ) {
				// Preserve thumbnail from original site_data if metadata doesn't have one or has empty one
				if ( ! empty( $site_data['thumbnail'] ) && ( empty( $metadata['thumbnail'] ) || ! isset( $metadata['thumbnail'] ) ) ) {
					$metadata['thumbnail'] = $site_data['thumbnail'];
				}
				// Merge metadata into site data
				$starter_sites[ $site_key ] = array_merge( $site_data, $metadata );
				// Always preserve original thumbnail if it exists (metadata might overwrite it)
				if ( ! empty( $site_data['thumbnail'] ) ) {
					$starter_sites[ $site_key ]['thumbnail'] = $site_data['thumbnail'];
				}
			}
		}

		if ( empty( $starter_sites[ $site_key ]['thumbnail'] ) && ! empty( $site_data['thumbnail'] ) ) {
			$starter_sites[ $site_key ]['thumbnail'] = $site_data['thumbnail'];
		}

		// Get required plugins for this site
		$plugins = $api->get_required_plugins( $site_key, $metadata_url );
		if ( ! is_wp_error( $plugins ) ) {
			$starter_required_plugins[ $site_key ] = $plugins;
		} else {
			$starter_required_plugins[ $site_key ] = array();
		}
	}
}

// Fallback data if API returns empty or error
if ( empty( $starter_sites ) ) {
	$starter_sites = array(
		'business' => array(
			'name' => __( 'Business Pro', 'saykoai' ),
			'description' => __( 'Perfect for corporate websites and professional services.', 'saykoai' ),
			'preview_url' => '#',
			'tags' => array( __( 'Business', 'saykoai' ), __( 'Corporate', 'saykoai' ), __( 'Professional', 'saykoai' ) ),
			'thumbnail' => 'business-demo.jpg',
			'category' => 'business',
			'popular' => true,
		),
		'portfolio' => array(
			'name' => __( 'Creative Portfolio', 'saykoai' ),
			'description' => __( 'Showcase your creative work with this stunning portfolio design.', 'saykoai' ),
			'preview_url' => '#',
			'tags' => array( __( 'Portfolio', 'saykoai' ), __( 'Creative', 'saykoai' ), __( 'Photography', 'saykoai' ) ),
			'thumbnail' => 'portfolio-demo.jpg',
			'category' => 'portfolio',
			'popular' => false,
		),
		'blog' => array(
			'name' => __( 'Personal Blog', 'saykoai' ),
			'description' => __( 'Clean and minimal blog design for writers and content creators.', 'saykoai' ),
			'preview_url' => '#',
			'tags' => array( __( 'Blog', 'saykoai' ), __( 'Personal', 'saykoai' ), __( 'Writing', 'saykoai' ) ),
			'thumbnail' => 'blog-demo.jpg',
			'category' => 'blog',
			'popular' => true,
		),
		'ecommerce' => array(
			'name' => __( 'Online Store', 'saykoai' ),
			'description' => __( 'Complete e-commerce solution with WooCommerce integration.', 'saykoai' ),
			'preview_url' => '#',
			'tags' => array( __( 'E-commerce', 'saykoai' ), __( 'WooCommerce', 'saykoai' ), __( 'Shop', 'saykoai' ) ),
			'thumbnail' => 'ecommerce-demo.jpg',
			'category' => 'ecommerce',
			'popular' => true,
		),
		'agency' => array(
			'name' => __( 'Digital Agency', 'saykoai' ),
			'description' => __( 'Modern design for digital agencies and marketing companies.', 'saykoai' ),
			'preview_url' => '#',
			'tags' => array( __( 'Agency', 'saykoai' ), __( 'Marketing', 'saykoai' ), __( 'Services', 'saykoai' ) ),
			'thumbnail' => 'agency-demo.jpg',
			'category' => 'business',
			'popular' => false,
		),
		'restaurant' => array(
			'name' => __( 'Restaurant', 'saykoai' ),
			'description' => __( 'Elegant design for restaurants, cafes, and food businesses.', 'saykoai' ),
			'preview_url' => '#',
			'tags' => array( __( 'Restaurant', 'saykoai' ), __( 'Food', 'saykoai' ), __( 'Business', 'saykoai' ) ),
			'thumbnail' => 'restaurant-demo.jpg',
			'category' => 'business',
			'popular' => false,
		),
	);

	$starter_required_plugins = array(
		'default' => array(
			array(
				'slug'    => 'modula-best-grid-gallery',
				'name'    => __( 'Modula - Image Gallery', 'saykoai' ),
				'checked' => true,
			),
			array(
				'slug'    => 'stackable-ultimate-gutenberg-blocks',
				'name'    => __( 'Stackable - Gutenberg Blocks', 'saykoai' ),
				'checked' => true,
			),
			array(
				'slug'    => 'wpforms-lite',
				'name'    => __( 'WPForms - Contact Form', 'saykoai' ),
				'checked' => true,
			),
		),
	);
}
?>

<div class="max-w-6xl mx-auto py-8 px-6 border-x-[.5px] border-stone-300">
	<!-- Starter Sites Grid -->
	<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-12">
		<?php foreach ( $starter_sites as $site_key => $site_data ) : ?>
		<div class="starter-site-card bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1" data-category="<?php echo esc_attr( $site_data['category'] ); ?>">
			<!-- Thumbnail with Overlay -->
			<div class="relative group">
				<div class="aspect-w-16 aspect-h-10 bg-gray-100">
					<?php
					// Get thumbnail URL - sanitize external API data
					$thumbnail_url = '';
					if ( isset( $site_data['thumbnail'] ) && is_string( $site_data['thumbnail'] ) && ! empty( trim( $site_data['thumbnail'] ) ) ) {
						$raw = trim( $site_data['thumbnail'] );
						$thumbnail_url = esc_url_raw( $raw, array( 'http', 'https', 'data' ) ) ?: '';
					}
					if ( empty( $thumbnail_url ) && isset( $site_data['image'] ) && is_string( $site_data['image'] ) && ! empty( trim( $site_data['image'] ) ) ) {
						$raw = trim( $site_data['image'] );
						$thumbnail_url = esc_url_raw( $raw, array( 'http', 'https', 'data' ) ) ?: '';
					}
					// Fallback to placeholder if no valid thumbnail found
					if ( empty( $thumbnail_url ) ) {
						$thumbnail_url = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjNmNGY2Ii8+PHRleHQgeD0iNTAlIiB5PSI0NSUiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzlDQTNBRiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPjQwMCB4IDI1MDwvdGV4dD48dGV4dCB4PSI1MCUiIHk9IjU1JSIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOUNBM0FGIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+RGVtbyBJbWFnZTwvdGV4dD48L3N2Zz4=';
					}
					?>
					<img 
						src="<?php echo esc_url( $thumbnail_url ); ?>" 
						alt="<?php echo esc_attr( sanitize_text_field( isset( $site_data['name'] ) ? $site_data['name'] : '' ) ); ?>" 
						class="w-full h-full object-cover starter-site-thumbnail"
					>
				</div>
				
				<!-- Popular Badge -->
				<?php if ( $site_data['popular'] ) : ?>
				<div class="absolute top-3 left-3">
					<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
						<svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
							<path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
						</svg>
						<?php esc_html_e( 'Popular', 'saykoai' ); ?>
					</span>
				</div>
				<?php endif; ?>

				<!-- Hover Overlay -->
				<div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
					<div class="flex gap-3">
						<a href="<?php echo esc_url( $site_data['preview_url'] ); ?>" 
						   class="inline-flex items-center px-4 py-2 bg-white text-gray-900 text-sm font-medium rounded-0 hover:bg-gray-100 transition-colors" 
						   target="_blank">
							<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
							</svg>
							<?php esc_html_e( 'Preview', 'saykoai' ); ?>
						</a>
						<?php if ( $installed_site_key === $site_key ) : ?>
							<!-- Modify button for installed demo -->
							<button class="modify-site-btn inline-flex items-center px-4 py-2 bg-orange-500 text-white text-sm font-medium rounded-0 hover:bg-orange-600 transition-colors" 
									data-site="<?php echo esc_attr( $site_key ); ?>"
									data-plugins="<?php echo esc_attr( wp_json_encode( isset( $starter_required_plugins[ $site_key ] ) ? $starter_required_plugins[ $site_key ] : ( isset( $starter_required_plugins['default'] ) ? $starter_required_plugins['default'] : array() ) ) ); ?>">
								<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
								</svg>
								<?php esc_html_e( 'Modify', 'saykoai' ); ?>
							</button>
						<?php else : ?>
							<!-- Import button for not installed demo -->
							<button class="import-site-btn inline-flex items-center px-4 py-2 bg-saykoai-green text-white text-sm font-medium rounded-0 hover:bg-saykoai-dark-green transition-colors" 
									data-site="<?php echo esc_attr( $site_key ); ?>"
									data-plugins="<?php echo esc_attr( wp_json_encode( isset( $starter_required_plugins[ $site_key ] ) ? $starter_required_plugins[ $site_key ] : ( isset( $starter_required_plugins['default'] ) ? $starter_required_plugins['default'] : array() ) ) ); ?>">
								<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
								</svg>
								<?php esc_html_e( 'Import', 'saykoai' ); ?>
							</button>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<!-- Content -->
			<div class="p-6">
				<h3 class="text-lg font-semibold text-gray-900 mb-2"><?php echo esc_html( $site_data['name'] ); ?></h3>
				<p class="text-gray-600 text-sm mb-4 leading-relaxed"><?php echo esc_html( $site_data['description'] ); ?></p>
				
				<!-- Tags -->
				<div class="flex flex-wrap gap-2">
					<?php foreach ( $site_data['tags'] as $tag ) : ?>
						<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
							<?php echo esc_html( $tag ); ?>
						</span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

	<!-- Import Modal -->
	<div id="saykoai-import-modal" class="hidden fixed inset-0 z-50">
		<div class="absolute inset-0 bg-black bg-opacity-50"></div>
		<div class="relative max-w-xl mx-auto mt-24 bg-white rounded-0 shadow-xl overflow-hidden">
		<div class="flex items-center justify-end px-6 py-4">
			<button id="saykoai-import-close" class="text-gray-500 hover:text-gray-700 text-lg">&times;</button>
		</div>
		<h3 id="saykoai-import-title" class="text-lg font-semibold text-gray-900 text-center w-full py-4"><?php esc_html_e('Import Content', 'saykoai'); ?></h3>
		<!-- Step 1: Import Options -->
		<div id="saykoai-import-step-1" class="px-6 py-6">
			<p class="text-gray-600 text-sm text-center mb-5"><?php esc_html_e('This will import posts, pages, comments, navigation menus, custom fields, terms and custom posts.', 'saykoai'); ?></p>
			<ul class="space-y-3">
				<li class="flex items-center justify-between">
					<span class="font-medium text-medium"><?php esc_html_e('Options', 'saykoai'); ?></span>
					<input type="checkbox" class="saykoai-import-flag" data-flag="options" checked>
				</li>
				<li class="flex items-center justify-between">
					<span class="font-medium text-medium"><?php esc_html_e('Content', 'saykoai'); ?></span>
					<input type="checkbox" class="saykoai-import-flag" data-flag="content" checked>
				</li>
			</ul>
			<div class="border-t my-4"></div>
			<label class="flex items-center gap-2 justify-between">
				<span class="text-gray-700 font-medium text-medium"><?php esc_html_e('Clean Install', 'saykoai'); ?></span>
				<input type="checkbox" id="saykoai-clean-install" checked>
			</label>

			<div class="flex items-center justify-between mt-6">
				<button class="bg-gray-100 text-gray-800 px-4 py-2 rounded disabled:opacity-60" disabled><?php esc_html_e('Back', 'saykoai'); ?></button>
				<!-- Step indicators -->
				<div class="flex items-center justify-center gap-2 flex-1">
					<span class="step-dot w-5 h-2 rounded-full bg-saykoai-green" data-step="1"></span>
					<span class="step-dot w-2 h-2 rounded-full bg-gray-300" data-step="2"></span>
					<span class="step-dot w-2 h-2 rounded-full bg-gray-300" data-step="3"></span>
				</div>
				<button id="saykoai-next-btn" class="bg-saykoai-green text-white px-5 py-2 rounded hover:bg-saykoai-dark-green"><?php esc_html_e('Next', 'saykoai'); ?></button>
			</div>
		</div>

		<!-- Step 2: Plugins -->
		<div id="saykoai-import-step-2" class="px-6 py-6 hidden">
			<p class="text-gray-600 text-sm mb-5"><?php esc_html_e('The following plugins are required for this starter site in order to work properly.', 'saykoai'); ?></p>
			<div id="saykoai-plugins-list" class="space-y-3"></div>
			<div class="flex items-center justify-between mt-6">
				<button id="saykoai-back-btn" class="bg-gray-100 text-gray-800 px-4 py-2 rounded"><?php esc_html_e('Back', 'saykoai'); ?></button>
				<!-- Step indicators -->
				<div class="flex items-center justify-center gap-2 flex-1">
					<span class="step-dot w-2 h-2 rounded-full bg-gray-300" data-step="1"></span>
					<span class="step-dot w-5 h-2 rounded-full bg-saykoai-green" data-step="2"></span>
					<span class="step-dot w-2 h-2 rounded-full bg-gray-300" data-step="3"></span>
				</div>
				<button id="saykoai-install-btn" class="bg-saykoai-green text-white px-5 py-2 rounded hover:bg-saykoai-dark-green"><?php esc_html_e('Install', 'saykoai'); ?></button>
			</div>
		</div>

		<!-- Step 3: Progress & Success -->
		<div id="saykoai-import-step-3" class="px-6 py-6 hidden">
			<!-- Progress View -->
			<div id="saykoai-progress-view">
				<div class="text-center mb-6">
					<div class="inline-block w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin mb-4"></div>
					<h4 class="text-lg font-semibold text-gray-900 mb-2" id="saykoai-progress-title"><?php esc_html_e('Installing...', 'saykoai'); ?></h4>
					<p class="text-gray-600 text-sm mb-4" id="saykoai-progress-message"><?php esc_html_e('Please wait while we set up your starter site.', 'saykoai'); ?></p>
					
					<!-- Progress Bar -->
					<div class="w-full bg-gray-200 rounded-full h-2.5 mb-2">
						<div id="saykoai-progress-bar" class="bg-blue-600 h-2.5 rounded-full transition-all duration-300"></div>
					</div>
					<p class="text-sm text-gray-500" id="saykoai-progress-percent">0%</p>
				</div>
			</div>

			<!-- Success View -->
			<div id="saykoai-success-view" class="hidden text-center">
				<div class="mb-6">
					<svg class="w-16 h-16 text-green-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
					</svg>
					<h4 class="text-lg font-semibold text-gray-900 mb-2"><?php esc_html_e('Successfully Installed!', 'saykoai'); ?></h4>
					<p class="text-gray-600 text-sm mb-6"><?php esc_html_e('Your starter site has been imported successfully.', 'saykoai'); ?></p>
				</div>
				
				<div class="flex flex-col sm:flex-row gap-3 justify-center">
					<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" 
					   class="inline-flex items-center justify-center px-6 py-3 bg-saykoai-green text-white hover:bg-saykoai-dark-green transition-colors">
						<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
						</svg>
						<?php esc_html_e('Customize', 'saykoai'); ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" 
					   target="_blank"
					   class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-800 hover:bg-gray-200 transition-colors">
						<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
						</svg>
						<?php esc_html_e('View Homepage', 'saykoai'); ?>
					</a>
				</div>
			</div>
		</div>
		</div>
	</div>

	<!-- Modify Modal -->
	<div id="saykoai-modify-modal" class="hidden fixed inset-0 z-50">
		<div class="absolute inset-0 bg-black bg-opacity-50"></div>
		<div class="relative max-w-md mx-auto mt-32 bg-white rounded-lg shadow-xl overflow-hidden">
			<div class="flex items-center justify-between px-6 py-4 border-b">
				<h3 class="text-lg font-semibold text-gray-900"><?php esc_html_e('Modify Demo', 'saykoai'); ?></h3>
				<button id="saykoai-modify-close" class="text-gray-500 hover:text-gray-700">&times;</button>
			</div>
			<div class="px-6 py-6">
				<p class="text-gray-600 text-sm mb-6"><?php esc_html_e('This demo is already installed. What would you like to do?', 'saykoai'); ?></p>
				<div class="flex items-center justify-center gap-3">
					<button id="saykoai-remove-btn" class="w-full inline-flex items-center justify-center px-4 py-3 bg-red-500 text-white hover:bg-red-600 transition-colors">
						<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
						</svg>
						<?php esc_html_e('Remove', 'saykoai'); ?>
					</button>
					<button id="saykoai-reinstall-btn" class="w-full inline-flex items-center justify-center px-4 py-3 bg-saykoai-green text-white hover:bg-saykoai-dark-green transition-colors">
						<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
						</svg>
						<?php esc_html_e('Reinstall', 'saykoai'); ?>
					</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Import Notice -->
	<div id="import-notice" class="hidden mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
		<div class="flex items-center">
			<svg class="w-5 h-5 text-blue-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
				<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
			</svg>
			<div class="flex-1">
				<h4 class="font-medium text-blue-900"><?php esc_html_e( 'Import Started', 'saykoai' ); ?></h4>
				<p class="text-blue-700 text-sm"><?php esc_html_e( 'Your demo site is being imported. This may take a few minutes...', 'saykoai' ); ?></p>
			</div>
		</div>
	</div>
</div>