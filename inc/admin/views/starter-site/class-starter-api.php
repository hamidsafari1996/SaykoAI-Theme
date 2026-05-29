<?php
/**
 * Starter Sites API Wrapper
 *
 * API wrapper class for fetching starter sites list and demo metadata.
 * Handles API requests, caching, error handling, and data transformation.
 *
 * @package SaykoAI
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Starter Sites API Wrapper Class
 */
class SaykoAI_Starter_Sites_API {

	/**
	 * API base URL (protocol-relative for SSL-friendly loading).
	 *
	 * @var string
	 */
	private $api_base_url = 'http://saykoai-docs.local/wp-json/starter';

	/**
	 * API version
	 *
	 * @var string
	 */
	private $api_version = 'v1';

	/**
	 * Cache expiration time in seconds
	 *
	 * @var int
	 */
	private $cache_expiration = 300; // 5 minutes (reduced for easier testing/development)

	/**
	 * Cache group name
	 *
	 * @var string
	 */
	private $cache_group = 'saykoai_starter_sites';

	/**
	 * Request timeout in seconds
	 *
	 * @var int
	 */
	private $request_timeout = 30;

	/**
	 * API key (if required)
	 *
	 * @var string
	 */
	private $api_key = '';

	/**
	 * Constructor
	 */
	public function __construct() {
		/**
		 * Filter API base URL
		 *
		 * @param string $api_base_url Default API base URL.
		 */
		$this->api_base_url = apply_filters( 'saykoai_starter_sites_api_url', $this->api_base_url );

		/**
		 * Filter API version
		 *
		 * @param string $api_version API version.
		 */
		$this->api_version = apply_filters( 'saykoai_starter_sites_api_version', $this->api_version );

		/**
		 * Filter cache expiration time
		 *
		 * @param int $cache_expiration Cache expiration in seconds.
		 */
		$this->cache_expiration = apply_filters( 'saykoai_starter_sites_cache_expiration', $this->cache_expiration );

		/**
		 * Filter API key
		 *
		 * @param string $api_key API key for authentication.
		 */
		$this->api_key = apply_filters( 'saykoai_starter_sites_api_key', $this->api_key );
	}

	/**
	 * Get starter sites list
	 *
	 * @param array $args Optional. Query arguments.
	 * @param bool  $force_refresh Optional. Force refresh by bypassing cache.
	 * @return array|WP_Error Array of starter sites or WP_Error on failure.
	 */
	public function get_starter_sites( $args = array(), $force_refresh = false ) {
		$cache_key = 'sites_list_' . md5( wp_json_encode( $args ) );

		// Try to get from cache first (unless forcing refresh)
		if ( ! $force_refresh ) {
			$cached = wp_cache_get( $cache_key, $this->cache_group );
			if ( false !== $cached ) {
				return $cached;
			}
		}

		// If no API URL is configured, return empty array
		if ( empty( $this->api_base_url ) ) {
			return array();
		}

		// Build API endpoint - use /list for the demos list
		$endpoint = $this->build_endpoint( 'list', $args );

		// Make API request
		$response = $this->make_request( $endpoint );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		// Parse and normalize response
		$sites = $this->parse_sites_response( $response );

		// Cache the result
		wp_cache_set( $cache_key, $sites, $this->cache_group, $this->cache_expiration );

		return $sites;
	}

	/**
	 * Get single starter site metadata
	 *
	 * @param string $site_key Site key/slug.
	 * @param string $metadata_url Optional. Direct metadata URL to fetch from.
	 * @return array|WP_Error Site metadata or WP_Error on failure.
	 */
	public function get_site_metadata( $site_key, $metadata_url = '' ) {
		if ( empty( $site_key ) ) {
			return new WP_Error( 'invalid_site_key', __( 'Site key is required.', 'saykoai' ) );
		}

		if ( empty( $metadata_url ) ) {
			$metadata_url = $this->resolve_metadata_url( $site_key );
		}

		$cache_key = 'site_metadata_' . md5( $site_key . '|' . $metadata_url );

		// Try to get from cache first
		$cached = wp_cache_get( $cache_key, $this->cache_group );
		if ( false !== $cached ) {
			return $cached;
		}

		// If metadata URL is provided, fetch from that URL directly
		if ( ! empty( $metadata_url ) ) {
			$response = $this->make_request( $metadata_url );
		} else {
			// If no API URL is configured, return empty array
			if ( empty( $this->api_base_url ) ) {
				return array();
			}

			// Demo API route: /starter/v1/demo/{id}
			$endpoint = $this->build_endpoint( 'demo/' . $site_key );

			// Make API request
			$response = $this->make_request( $endpoint );
		}

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		// Parse and normalize response
		$metadata = $this->parse_site_metadata( $response );

		if ( ! empty( $metadata_url ) && ! isset( $metadata['metadata_url'] ) ) {
			$metadata['metadata_url'] = $metadata_url;
		}

		// When index.json points at static metadata.json, merge enriched REST fields (files.*Url, imagesBaseUrl).
		$metadata = $this->maybe_merge_demo_api_enrichment( $site_key, $metadata, $metadata_url );

		// Cache the result
		wp_cache_set( $cache_key, $metadata, $this->cache_group, $this->cache_expiration );

		return $metadata;
	}

	/**
	 * Merge Demo API REST enrichment when metadata was loaded from a static metadata.json URL.
	 *
	 * @param string $site_key     Site key.
	 * @param array  $metadata     Parsed metadata.
	 * @param string $metadata_url URL used for the initial metadata request.
	 * @return array Merged metadata.
	 */
	private function maybe_merge_demo_api_enrichment( $site_key, $metadata, $metadata_url ) {
		if ( empty( $site_key ) || empty( $this->api_base_url ) ) {
			return $metadata;
		}

		$rest_endpoint = $this->build_endpoint( 'demo/' . $site_key );

		// Already loaded from the REST demo endpoint.
		if ( ! empty( $metadata_url ) && untrailingslashit( $metadata_url ) === untrailingslashit( $rest_endpoint ) ) {
			return $metadata;
		}

		$enriched_response = $this->make_request( $rest_endpoint );
		if ( is_wp_error( $enriched_response ) ) {
			return $metadata;
		}

		$enriched = $this->parse_site_metadata( $enriched_response );
		if ( empty( $enriched ) ) {
			return $metadata;
		}

		$metadata = array_merge( $metadata, $enriched );

		if ( ! empty( $enriched['files'] ) && is_array( $enriched['files'] ) ) {
			$base_files = isset( $metadata['files'] ) && is_array( $metadata['files'] ) ? $metadata['files'] : array();
			$metadata['files'] = array_merge( $base_files, $enriched['files'] );
		}

		if ( ! empty( $metadata_url ) ) {
			$metadata['metadata_url'] = $metadata_url;
		}

		return $metadata;
	}

	/**
	 * Resolve metadata.json URL for a starter site from the demos list.
	 *
	 * @param string $site_key Site key/slug.
	 * @return string Metadata URL or empty string.
	 */
	public function resolve_metadata_url( $site_key ) {
		if ( empty( $site_key ) ) {
			return '';
		}

		$sites = $this->get_starter_sites();
		if ( is_wp_error( $sites ) || empty( $sites[ $site_key ] ) ) {
			return '';
		}

		$site = $sites[ $site_key ];

		if ( ! empty( $site['metadata_url'] ) ) {
			return $site['metadata_url'];
		}

		if ( isset( $site['metadata'] ) && is_string( $site['metadata'] ) ) {
			return $site['metadata'];
		}

		return '';
	}

	/**
	 * Get required plugins for a starter site
	 *
	 * @param string $site_key Site key/slug.
	 * @param string $metadata_url Optional. Direct metadata URL to fetch from.
	 * @return array|WP_Error Array of required plugins or WP_Error on failure.
	 */
	public function get_required_plugins( $site_key, $metadata_url = '' ) {
		$metadata = $this->get_site_metadata( $site_key, $metadata_url );

		if ( is_wp_error( $metadata ) ) {
			return $metadata;
		}

		return isset( $metadata['required_plugins'] ) ? $metadata['required_plugins'] : array();
	}

	/**
	 * Get demo download URL
	 *
	 * @param string $site_key     Site key/slug.
	 * @param string $type         File type (xml, json, zip, etc.).
	 * @param string $metadata_url Optional. Direct metadata URL to fetch from.
	 * @return string|WP_Error Download URL or WP_Error on failure.
	 */
	public function get_demo_download_url( $site_key, $type = 'xml', $metadata_url = '' ) {
		if ( empty( $metadata_url ) ) {
			$metadata_url = $this->resolve_metadata_url( $site_key );
		}

		$metadata = $this->get_site_metadata( $site_key, $metadata_url );

		if ( is_wp_error( $metadata ) ) {
			return $metadata;
		}

		if ( empty( $metadata_url ) && ! empty( $metadata['metadata_url'] ) ) {
			$metadata_url = $metadata['metadata_url'];
		}

		// First, check for download_urls (full URLs)
		$download_urls = isset( $metadata['download_urls'] ) ? $metadata['download_urls'] : array();
		if ( isset( $download_urls[ $type ] ) ) {
			return $download_urls[ $type ];
		}

		// Second, Demo API enriched URLs (files.contentUrl, files.optionsUrl, …).
		$files = isset( $metadata['files'] ) ? $metadata['files'] : array();
		$file_url_map  = array(
			'xml'      => 'contentUrl',
			'json'     => 'optionsUrl',
			'manifest' => 'manifestUrl',
		);
		$file_url_key  = isset( $file_url_map[ $type ] ) ? $file_url_map[ $type ] : $type . 'Url';
		if ( ! empty( $files[ $file_url_key ] ) && is_string( $files[ $file_url_key ] ) ) {
			return $files[ $file_url_key ];
		}

		// Third, filenames relative to metadata.json (static metadata path).
		if ( ! empty( $files ) && ! empty( $metadata_url ) ) {
			$filename = '';
			if ( 'xml' === $type && isset( $files['content'] ) ) {
				$filename = $files['content'];
			} elseif ( 'json' === $type && isset( $files['options'] ) ) {
				$filename = $files['options'];
			} elseif ( isset( $files[ $type ] ) ) {
				$filename = $files[ $type ];
			}

			if ( ! empty( $filename ) && is_string( $filename ) ) {
				$base_url        = untrailingslashit( dirname( $metadata_url ) );
				$constructed_url = $base_url . '/' . ltrim( $filename, '/' );
				return $constructed_url;
			}
		}
		// Fourth, try to construct URL from metadata URL using site_key
		if ( ! empty( $metadata_url ) ) {
			$base_url = dirname( $metadata_url );
			$filename = $site_key . '.' . $type;
			$constructed_url = trailingslashit( $base_url ) . $filename;
			
			// Verify URL exists by making a HEAD request
			$response = wp_remote_head( $constructed_url, array( 'timeout' => 5 ) );
			if ( ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) === 200 ) {
				return $constructed_url;
			}
		}

		return new WP_Error( 'download_url_not_found', __( 'Download URL not found for this file type.', 'saykoai' ) );
	}

	/**
	 * Fetch the full demo manifest blob (Blocksy-style get_single).
	 *
	 * @param string               $site_key Site key/slug.
	 * @param array<string, mixed> $metadata Optional pre-loaded metadata.
	 * @return array<string, mixed>|WP_Error Manifest array or error.
	 */
	public function get_demo_manifest( $site_key, $metadata = null ) {
		if ( null === $metadata ) {
			$metadata = $this->get_site_metadata( $site_key );
		}

		if ( is_wp_error( $metadata ) ) {
			return $metadata;
		}

		$manifest_url = '';

		if ( ! empty( $metadata['files']['manifestUrl'] ) ) {
			$manifest_url = $metadata['files']['manifestUrl'];
		} elseif ( ! empty( $metadata['metadata_url'] ) ) {
			$manifest_url = trailingslashit( dirname( $metadata['metadata_url'] ) ) . 'demo.manifest.json';
		}

		if ( empty( $manifest_url ) ) {
			return new WP_Error( 'manifest_not_found', __( 'Demo manifest URL not found.', 'saykoai' ) );
		}

		$response = wp_remote_get(
			$manifest_url,
			array(
				'timeout'   => 300,
				'sslverify' => false,
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = wp_remote_retrieve_response_code( $response );
		if ( $code < 200 || $code >= 300 ) {
			return new WP_Error(
				'manifest_http_error',
				sprintf(
					/* translators: %d: HTTP status code */
					__( 'Manifest request failed with status %d.', 'saykoai' ),
					$code
				)
			);
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( ! is_array( $data ) || empty( $data['content'] ) ) {
			return new WP_Error( 'invalid_manifest', __( 'Invalid demo manifest payload.', 'saykoai' ) );
		}

		if ( empty( $data['id'] ) ) {
			$data['id'] = $site_key;
		}

		$data['metadata']     = $metadata;
		$data['manifest_url'] = $manifest_url;

		return $data;
	}

	/**
	 * Search starter sites
	 *
	 * @param string $query Search query.
	 * @param array  $args  Optional. Additional query arguments.
	 * @return array|WP_Error Array of matching sites or WP_Error on failure.
	 */
	public function search_sites( $query, $args = array() ) {
		if ( empty( $query ) ) {
			return array();
		}

		$args['search'] = $query;
		return $this->get_starter_sites( $args );
	}

	/**
	 * Filter starter sites by category
	 *
	 * @param string $category Category slug.
	 * @param array  $args     Optional. Additional query arguments.
	 * @return array|WP_Error Array of sites in category or WP_Error on failure.
	 */
	public function get_sites_by_category( $category, $args = array() ) {
		if ( empty( $category ) ) {
			return array();
		}

		$args['category'] = $category;
		return $this->get_starter_sites( $args );
	}

	/**
	 * Build API endpoint URL
	 *
	 * @param string $path Endpoint path.
	 * @param array  $args Query arguments.
	 * @return string Full endpoint URL.
	 */
	private function build_endpoint( $path, $args = array() ) {
		$base_url = trailingslashit( $this->api_base_url );
		$version = ! empty( $this->api_version ) ? trailingslashit( $this->api_version ) : '';
		$endpoint = $base_url . $version . ltrim( $path, '/' );

		// Add query parameters
		if ( ! empty( $args ) ) {
			$endpoint = add_query_arg( $args, $endpoint );
		}

		// Add API key if provided
		if ( ! empty( $this->api_key ) ) {
			$endpoint = add_query_arg( 'api_key', $this->api_key, $endpoint );
		}

		return $endpoint;
	}

	/**
	 * Make API request
	 *
	 * @param string $endpoint API endpoint URL.
	 * @return array|WP_Error Response data or WP_Error on failure.
	 */
	private function make_request( $endpoint ) {
		$args = array(
			'timeout' => $this->request_timeout,
			'headers' => array(
				'Accept'       => 'application/json',
				'Content-Type' => 'application/json',
			),
		);

		// Add API key to headers if provided
		if ( ! empty( $this->api_key ) ) {
			$args['headers']['Authorization'] = 'Bearer ' . $this->api_key;
		}

		/**
		 * Filter request arguments
		 *
		 * @param array  $args     Request arguments.
		 * @param string $endpoint API endpoint URL.
		 */
		$args = apply_filters( 'saykoai_starter_sites_api_request_args', $args, $endpoint );

		$response = wp_remote_get( $endpoint, $args );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$status_code = wp_remote_retrieve_response_code( $response );
		$body = wp_remote_retrieve_body( $response );

		// Check for HTTP errors
		if ( $status_code < 200 || $status_code >= 300 ) {
			return new WP_Error(
				'api_error',
				sprintf(
					/* translators: %d: HTTP status code */
					__( 'API request failed with status code %d.', 'saykoai' ),
					$status_code
				),
				array( 'status' => $status_code, 'body' => $body )
			);
		}

		// Decode JSON response
		$data = json_decode( $body, true );

		if ( json_last_error() !== JSON_ERROR_NONE ) {
			return new WP_Error(
				'json_decode_error',
				__( 'Failed to decode API response.', 'saykoai' ) . ' ' . json_last_error_msg(),
				array( 'body' => $body )
			);
		}

		return $data;
	}

	/**
	 * Parse sites list response
	 *
	 * @param array $response API response data.
	 * @return array Normalized sites array.
	 */
	private function parse_sites_response( $response ) {
		$sites = array();

		// Handle different response formats
		if ( isset( $response['demos'] ) && is_array( $response['demos'] ) ) {
			// New API format with 'demos' array
			$items = $response['demos'];
		} elseif ( isset( $response['data'] ) && is_array( $response['data'] ) ) {
			$items = $response['data'];
		} elseif ( isset( $response['sites'] ) && is_array( $response['sites'] ) ) {
			$items = $response['sites'];
		} elseif ( is_array( $response ) && isset( $response[0] ) ) {
			$items = $response;
		} else {
			return array();
		}

		foreach ( $items as $item ) {
			// Use 'id' as the primary key, fallback to 'slug'
			$site_key = isset( $item['id'] ) ? $item['id'] : ( isset( $item['slug'] ) ? $item['slug'] : '' );
			if ( empty( $site_key ) ) {
				continue;
			}

			$sites[ $site_key ] = $this->normalize_site_data( $item );
		}

		return $sites;
	}

	/**
	 * Parse single site metadata response
	 *
	 * @param array $response API response data.
	 * @return array Normalized site metadata.
	 */
	private function parse_site_metadata( $response ) {
		// Handle different response formats
		if ( isset( $response['data'] ) && is_array( $response['data'] ) ) {
			$data = $response['data'];
		} elseif ( is_array( $response ) ) {
			$data = $response;
		} else {
			return array();
		}

		return $this->normalize_site_data( $data );
	}

	/**
	 * Normalize site data to standard format
	 *
	 * @param array $data Raw site data from API.
	 * @return array Normalized site data.
	 */
	private function normalize_site_data( $data ) {
		// Map 'title' to 'name' and 'id' to 'slug' for compatibility
		$normalized = array(
			'name'        => isset( $data['title'] ) ? $data['title'] : ( isset( $data['name'] ) ? $data['name'] : '' ),
			'description' => isset( $data['description'] ) ? $data['description'] : '',
			'preview_url' => isset( $data['preview_url'] ) ? $data['preview_url'] : ( isset( $data['demo_url'] ) ? $data['demo_url'] : '#' ),
			'tags'        => isset( $data['tags'] ) && is_array( $data['tags'] ) ? $data['tags'] : array(),
			'thumbnail'   => isset( $data['thumbnail'] ) ? $data['thumbnail'] : ( isset( $data['image'] ) ? $data['image'] : '' ),
			'category'    => isset( $data['category'] ) ? $data['category'] : ( isset( $data['category_slug'] ) ? $data['category_slug'] : 'general' ),
			'popular'     => isset( $data['popular'] ) ? (bool) $data['popular'] : false,
			'id'          => isset( $data['id'] ) ? $data['id'] : '',
			'slug'        => isset( $data['id'] ) ? $data['id'] : ( isset( $data['slug'] ) ? $data['slug'] : '' ),
		);

		// Store metadata URL if provided (for fetching full metadata later)
		if ( isset( $data['metadata'] ) && is_string( $data['metadata'] ) ) {
			$normalized['metadata_url'] = $data['metadata'];
		} elseif ( isset( $data['metadata'] ) && is_array( $data['metadata'] ) ) {
			$normalized['metadata'] = $data['metadata'];
		}

		// Add required plugins if available (check both 'required_plugins' and 'plugins')
		if ( isset( $data['required_plugins'] ) && is_array( $data['required_plugins'] ) ) {
			$normalized['required_plugins'] = $this->normalize_plugins_data( $data['required_plugins'] );
		} elseif ( isset( $data['plugins'] ) && is_array( $data['plugins'] ) ) {
			$normalized['required_plugins'] = $this->normalize_plugins_data( $data['plugins'] );
		}

		// Add download URLs if available
		if ( isset( $data['download_urls'] ) && is_array( $data['download_urls'] ) ) {
			$normalized['download_urls'] = $data['download_urls'];
		}

		// Add files object if available (for filename-based downloads)
		if ( isset( $data['files'] ) && is_array( $data['files'] ) ) {
			$normalized['files'] = $data['files'];
		}

		// Demo API enrichment (imagesBaseUrl, install-images endpoint, etc.).
		foreach ( array( 'imagesBaseUrl', 'imagesInstall' ) as $passthrough_key ) {
			if ( ! empty( $data[ $passthrough_key ] ) && is_string( $data[ $passthrough_key ] ) ) {
				$normalized[ $passthrough_key ] = $data[ $passthrough_key ];
			}
		}

		/**
		 * Filter normalized site data
		 *
		 * @param array $normalized Normalized site data.
		 * @param array $data        Raw site data from API.
		 */
		return apply_filters( 'saykoai_starter_sites_normalize_data', $normalized, $data );
	}

	/**
	 * Normalize plugins data
	 *
	 * @param array $plugins Raw plugins data.
	 * @return array Normalized plugins array.
	 */
	private function normalize_plugins_data( $plugins ) {
		$normalized = array();

		foreach ( $plugins as $plugin ) {
			if ( is_string( $plugin ) ) {
				// Simple slug format
				$normalized[] = array(
					'slug'    => $plugin,
					'name'    => ucwords( str_replace( array( '-', '_' ), ' ', $plugin ) ),
					'checked' => true,
				);
			} elseif ( is_array( $plugin ) ) {
				// Full plugin data
				$normalized[] = array(
					'slug'    => isset( $plugin['slug'] ) ? $plugin['slug'] : '',
					'name'    => isset( $plugin['name'] ) ? $plugin['name'] : '',
					'checked' => isset( $plugin['checked'] ) ? (bool) $plugin['checked'] : true,
					'required' => isset( $plugin['required'] ) ? (bool) $plugin['required'] : false,
				);
			}
		}

		return $normalized;
	}

	/**
	 * Clear cache
	 *
	 * @param string $site_key Optional. Specific site key to clear, or all if empty.
	 * @return bool True on success, false on failure.
	 */
	public function clear_cache( $site_key = '' ) {
		if ( ! empty( $site_key ) ) {
			// Clear specific site cache (legacy key and resolved metadata URL variant).
			wp_cache_delete( 'site_metadata_' . $site_key, $this->cache_group );
			$metadata_url = $this->resolve_metadata_url( $site_key );
			wp_cache_delete( 'site_metadata_' . md5( $site_key . '|' . $metadata_url ), $this->cache_group );
			return true;
		}

		// Clear all cache - use wp_cache_flush_group if available, otherwise flush all
		if ( function_exists( 'wp_cache_flush_group' ) ) {
			wp_cache_flush_group( $this->cache_group );
		} else {
			// Fallback: clear known cache keys including sites list
			global $wpdb;
			
			// Clear sites list cache (pattern: sites_list_*)
			$cache_keys = $wpdb->get_col(
				$wpdb->prepare(
					"SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
					$wpdb->esc_like( '_transient_timeout_sites_list_' ) . '%',
					$wpdb->esc_like( '_transient_sites_list_' ) . '%'
				)
			);
			foreach ( $cache_keys as $cache_key ) {
				$transient_name = str_replace( array( '_transient_timeout_', '_transient_' ), '', $cache_key );
				delete_transient( $transient_name );
			}
			
			// Also clear metadata cache
			$transient_keys = $wpdb->get_col(
				$wpdb->prepare(
					"SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s",
					$wpdb->esc_like( '_transient_' . $this->cache_group . '_' ) . '%'
				)
			);
			foreach ( $transient_keys as $transient_key ) {
				$transient_name = str_replace( '_transient_', '', $transient_key );
				delete_transient( $transient_name );
			}
		}
		
		// Also clear object cache for sites list
		wp_cache_flush();
		
		return true;
	}

	/**
	 * Check if API is available
	 *
	 * @return bool True if API URL is configured, false otherwise.
	 */
	public function is_available() {
		return ! empty( $this->api_base_url );
	}

	/**
	 * Get API base URL
	 *
	 * @return string API base URL.
	 */
	public function get_api_url() {
		return $this->api_base_url;
	}
}