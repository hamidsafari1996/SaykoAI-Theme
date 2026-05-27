<?php
/**
 * Starter Site Card Renderer
 *
 * Class for rendering a single starter site card.
 * Handles all card HTML generation, data formatting, and styling.
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Starter Site Card Class
 */
class SaykoAI_Starter_Site_Card {

	/**
	 * Site key
	 *
	 * @var string
	 */
	private $site_key;

	/**
	 * Site data
	 *
	 * @var array
	 */
	private $site_data;

	/**
	 * Required plugins for this site
	 *
	 * @var array
	 */
	private $required_plugins;

	/**
	 * Constructor
	 *
	 * @param string $site_key         Site key/slug.
	 * @param array  $site_data        Site data array.
	 * @param array  $required_plugins Optional. Required plugins array.
	 */
	public function __construct( $site_key, $site_data, $required_plugins = array() ) {
		$this->site_key = $site_key;
		$this->site_data = $this->normalize_site_data( $site_data );
		$this->required_plugins = $required_plugins;
	}

	/**
	 * Render the card HTML
	 *
	 * @param array $args Optional. Additional arguments for customization.
	 * @return string Card HTML.
	 */
	public function render( $args = array() ) {
		$defaults = array(
			'wrapper_class' => '',
			'show_popular_badge' => true,
			'show_preview_button' => true,
			'show_import_button' => true,
			'thumbnail_size' => 'medium',
		);

		$args = wp_parse_args( $args, $defaults );

		ob_start();
		$this->render_card( $args );
		return ob_get_clean();
	}

	/**
	 * Render card HTML (outputs directly)
	 *
	 * @param array $args Rendering arguments.
	 */
	public function render_card( $args = array() ) {
		$wrapper_class = 'starter-site-card bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1';
		if ( ! empty( $args['wrapper_class'] ) ) {
			$wrapper_class .= ' ' . esc_attr( $args['wrapper_class'] );
		}
		?>
		<div class="<?php echo esc_attr( $wrapper_class ); ?>" data-category="<?php echo esc_attr( $this->site_data['category'] ); ?>" data-site-key="<?php echo esc_attr( $this->site_key ); ?>">
			<?php $this->render_thumbnail( $args ); ?>
			<?php $this->render_content( $args ); ?>
		</div>
		<?php
	}

	/**
	 * Render thumbnail section
	 *
	 * @param array $args Rendering arguments.
	 */
	private function render_thumbnail( $args ) {
		$thumbnail_url = $this->get_thumbnail_url();
		$thumbnail_alt = $this->site_data['name'];
		?>
		<!-- Thumbnail with Overlay -->
		<div class="relative group">
			<div class="aspect-w-16 aspect-h-10 bg-gray-100">
				<img 
					src="<?php echo esc_url( $thumbnail_url ); ?>" 
					alt="<?php echo esc_attr( $thumbnail_alt ); ?>" 
					class="w-full h-48 object-cover"
					loading="lazy"
				>
			</div>
			
			<?php if ( $args['show_popular_badge'] && $this->site_data['popular'] ) : ?>
				<?php $this->render_popular_badge(); ?>
			<?php endif; ?>

			<?php if ( $args['show_preview_button'] || $args['show_import_button'] ) : ?>
				<?php $this->render_hover_overlay( $args ); ?>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render popular badge
	 */
	private function render_popular_badge() {
		?>
		<!-- Popular Badge -->
		<div class="absolute top-3 left-3">
			<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
				<svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
					<path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
				</svg>
				<?php esc_html_e( 'Popular', 'saykoai' ); ?>
			</span>
		</div>
		<?php
	}

	/**
	 * Render hover overlay with action buttons
	 *
	 * @param array $args Rendering arguments.
	 */
	private function render_hover_overlay( $args ) {
		?>
		<!-- Hover Overlay -->
		<div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
			<div class="flex gap-3">
				<?php if ( $args['show_preview_button'] ) : ?>
					<?php $this->render_preview_button(); ?>
				<?php endif; ?>
				
				<?php if ( $args['show_import_button'] ) : ?>
					<?php $this->render_import_button(); ?>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render preview button
	 */
	private function render_preview_button() {
		$preview_url = $this->site_data['preview_url'];
		?>
		<a href="<?php echo esc_url( $preview_url ); ?>" 
		   class="inline-flex items-center px-4 py-2 bg-white text-gray-900 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors" 
		   target="_blank"
		   rel="noopener noreferrer">
			<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
			</svg>
			<?php esc_html_e( 'Preview', 'saykoai' ); ?>
		</a>
		<?php
	}

	/**
	 * Render import button
	 */
	private function render_import_button() {
		$plugins_json = wp_json_encode( $this->required_plugins );
		?>
		<button class="import-site-btn inline-flex items-center px-4 py-2 bg-blue-500 text-white text-sm font-medium rounded-lg hover:bg-blue-600 transition-colors" 
				data-site="<?php echo esc_attr( $this->site_key ); ?>"
				data-plugins='<?php echo esc_attr( $plugins_json ); ?>'>
			<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
			</svg>
			<?php esc_html_e( 'Import', 'saykoai' ); ?>
		</button>
		<?php
	}

	/**
	 * Render content section
	 *
	 * @param array $args Rendering arguments.
	 */
	private function render_content( $args ) {
		?>
		<!-- Content -->
		<div class="p-6">
			<h3 class="text-lg font-semibold text-gray-900 mb-2"><?php echo esc_html( $this->site_data['name'] ); ?></h3>
			<p class="text-gray-600 text-sm mb-4 leading-relaxed"><?php echo esc_html( $this->site_data['description'] ); ?></p>
			
			<?php if ( ! empty( $this->site_data['tags'] ) ) : ?>
				<?php $this->render_tags(); ?>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render tags
	 */
	private function render_tags() {
		?>
		<!-- Tags -->
		<div class="flex flex-wrap gap-2">
			<?php foreach ( $this->site_data['tags'] as $tag ) : ?>
				<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
					<?php echo esc_html( $tag ); ?>
				</span>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Get thumbnail URL
	 *
	 * @return string Thumbnail URL.
	 */
	private function get_thumbnail_url() {
		$thumbnail = $this->site_data['thumbnail'];

		// If it's already a full URL, validate and sanitize before use
		if ( ! empty( $thumbnail ) && is_string( $thumbnail ) ) {
			$clean_url = esc_url_raw( $thumbnail, array( 'http', 'https' ) );
			if ( $clean_url && filter_var( $clean_url, FILTER_VALIDATE_URL ) ) {
				return $clean_url;
			}
		}

		// If it's a relative path, sanitize to prevent path traversal
		if ( ! empty( $thumbnail ) && is_string( $thumbnail ) ) {
			$safe_thumbnail = sanitize_file_name( basename( $thumbnail ) );
			$safe_site_key  = preg_replace( '/[^a-zA-Z0-9_-]/', '', $this->site_key );
			if ( ! empty( $safe_thumbnail ) ) {
				// Check if it's in theme directory
				$theme_path = get_parent_theme_file_path( '/inc/admin/views/starter-site/demos/' . $safe_site_key . '/' . $safe_thumbnail );
				if ( file_exists( $theme_path ) ) {
					return get_parent_theme_file_uri( '/inc/admin/views/starter-site/demos/' . $safe_site_key . '/' . $safe_thumbnail );
				}

				// Check if it's in assets/images
				$assets_path = get_parent_theme_file_path( '/assets/images/starter-sites/' . $safe_thumbnail );
				if ( file_exists( $assets_path ) ) {
					return get_parent_theme_file_uri( '/assets/images/starter-sites/' . $safe_thumbnail );
				}
			}
		}

		// Fallback to placeholder
		return $this->get_placeholder_image();
	}

	/**
	 * Get placeholder image (SVG data URI)
	 *
	 * @return string Placeholder image data URI.
	 */
	private function get_placeholder_image() {
		// Base64 encoded SVG placeholder
		return 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjI1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjNmNGY2Ii8+PHRleHQgeD0iNTAlIiB5PSI0NSUiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzlDQTNBRiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPjQwMCB4IDI1MDwvdGV4dD48dGV4dCB4PSI1MCUiIHk9IjU1JSIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOUNBM0FGIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+RGVtbyBJbWFnZTwvdGV4dD48L3N2Zz4=';
	}

	/**
	 * Normalize site data to ensure all required fields exist
	 *
	 * @param array $data Raw site data.
	 * @return array Normalized site data.
	 */
	private function normalize_site_data( $data ) {
		$defaults = array(
			'name'        => '',
			'description' => '',
			'preview_url' => '#',
			'tags'        => array(),
			'thumbnail'   => '',
			'category'    => 'general',
			'popular'     => false,
		);

		$normalized = wp_parse_args( $data, $defaults );

		// Ensure tags is an array
		if ( ! is_array( $normalized['tags'] ) ) {
			$normalized['tags'] = array();
		}

		/**
		 * Filter normalized site data
		 *
		 * @param array  $normalized Normalized site data.
		 * @param array  $data       Raw site data.
		 * @param string $site_key   Site key.
		 */
		return apply_filters( 'saykoai_starter_site_card_data', $normalized, $data, $this->site_key );
	}

	/**
	 * Get site key
	 *
	 * @return string Site key.
	 */
	public function get_site_key() {
		return $this->site_key;
	}

	/**
	 * Get site data
	 *
	 * @return array Site data.
	 */
	public function get_site_data() {
		return $this->site_data;
	}

	/**
	 * Get required plugins
	 *
	 * @return array Required plugins.
	 */
	public function get_required_plugins() {
		return $this->required_plugins;
	}

	/**
	 * Set required plugins
	 *
	 * @param array $plugins Required plugins array.
	 */
	public function set_required_plugins( $plugins ) {
		$this->required_plugins = $plugins;
	}
}

