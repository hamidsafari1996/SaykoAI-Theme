<?php
/**
 * Import demo WXR content via SSE.
 *
 * @package SaykoAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SaykoAI_Starter_Content_Installer {

	private $content_started_at = 0;

	public static function handle_import() {
		$installer = new self();
		$installer->import();
	}

	public function import() {
		try {
			$this->run_import();
		} catch ( Throwable $exception ) {
			if ( ! headers_sent() ) {
				$this->setup_sse_headers();
			}
			$this->send_sse_error( $exception->getMessage() );
		}
	}

	private function run_import() {
		$accept_header = isset( $_SERVER['HTTP_ACCEPT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT'] ) ) : '';

		if ( strpos( $accept_header, 'text/event-stream' ) === false ) {
			wp_send_json_error( array( 'message' => __( 'Invalid request. SSE Accept header required.', 'saykoai' ) ) );
		}

		$this->setup_sse_headers();

		add_filter( 'option_uploads_use_yearmonth_folders', '__return_true', 100 );

		$this->remove_conflicting_import_filters();
		$this->register_import_tracking_filters();
		$this->register_media_download_filters();

		$demo = SaykoAI_Starter_Demo_Session::get_installing_demo();

		if ( empty( $demo['demo']['content'] ) ) {
			$this->send_sse_error( __( 'No demo content found. Try installing the package again.', 'saykoai' ) );
		}

		$demo_content = $demo['demo']['content'];

		require_once get_parent_theme_file_path( '/inc/admin/starter-sites/import/class-wp-importer.php' );

		$wp_import              = new SaykoAI_WP_Import();
		$wp_import->silent_mode = true;

		if ( ! empty( $demo['site_url'] ) ) {
			$wp_import->source_site_url = $demo['site_url'];
		} elseif ( ! empty( $demo['demo']['site_url'] ) ) {
			$wp_import->source_site_url = $demo['demo']['site_url'];
		}

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
		$GLOBALS['wp_import'] = $wp_import;

		$import_data = $wp_import->parse( $demo_content );

		if ( is_wp_error( $import_data ) ) {
			$this->send_sse_error( $import_data->get_error_message() );
		}

		$wp_import->get_authors_from_import( $import_data );
		unset( $import_data );

		$author_in = array();

		foreach ( $wp_import->authors as $wxr_author ) {
			$author_in[] = $wxr_author['author_login'];
		}

		wp_cache_flush();
		wp_suspend_cache_invalidation( true );

		$wp_import->fetch_attachments = true;

		$_GET['import']             = 'wordpress';
		$_GET['step']               = 2;
		$_POST['imported_authors']  = $author_in;
		$_POST['user_map']          = array_fill( 0, count( $author_in ), get_current_user_id() );
		$_POST['fetch_attachments'] = $wp_import->fetch_attachments;

		$is_first_import_request = true;
		$body                  = json_decode( file_get_contents( 'php://input' ), true );

		if ( isset( $body['importer_data'] ) ) {
			$is_first_import_request = false;
			$importer_data           = $body['importer_data'];

			$wp_import->processed_authors    = $importer_data['processed_authors'];
			$wp_import->author_mapping       = $importer_data['author_mapping'];
			$wp_import->processed_terms      = $importer_data['processed_terms'];
			$wp_import->processed_posts      = $importer_data['processed_posts'];
			$wp_import->post_orphans         = $importer_data['post_orphans'];
			$wp_import->processed_menu_items = $importer_data['processed_menu_items'];
			$wp_import->menu_item_orphans    = $importer_data['menu_item_orphans'];
			$wp_import->missing_menu_items   = $importer_data['missing_menu_items'];
			$wp_import->url_remap            = $importer_data['url_remap'];
			$wp_import->featured_images      = $importer_data['featured_images'];
		}

		$this->content_started_at = microtime( true );
		$content_import_timeout   = 600;

		if ( isset( $body['duration'] ) && intval( $body['duration'] ) !== 0 ) {
			$content_import_timeout = intval( $body['duration'] );
		}

		add_filter(
			'wp_import_post_data_raw',
			function ( $post ) use ( $wp_import, $content_import_timeout ) {
				$time = microtime( true ) - $this->content_started_at;

				$this->send_sse_status(
					sprintf(
						/* translators: 1: post type, 2: post title */
						__( 'Importing %1$s: %2$s', 'saykoai' ),
						$post['post_type'],
						$post['post_title']
					)
				);

				if ( $time > $content_import_timeout ) {
					wp_suspend_cache_invalidation( false );

					$this->send_sse_complete(
						array(
							'status'        => 'content_import_timeout_reached',
							'importer_data' => $this->get_importer_state( $wp_import ),
						)
					);
				}

				return $post;
			}
		);

		ob_start();

		try {
			if ( $is_first_import_request ) {
				$wp_import->import( $demo_content );
			} else {
				$wp_import->import_partial( $demo_content );
			}
		} catch ( Throwable $exception ) {
			ob_end_clean();
			wp_suspend_cache_invalidation( false );
			$this->send_sse_error( $exception->getMessage() );
		}

		ob_end_clean();
		wp_suspend_cache_invalidation( false );

		update_option(
			SaykoAI_Starter_Demo_Session::OPTION_LAST,
			array(
				'processed_posts' => $wp_import->processed_posts,
				'processed_terms' => $wp_import->processed_terms,
				'site_url'        => isset( $demo['site_url'] ) ? $demo['site_url'] : '',
			)
		);

		$this->send_sse_complete(
			array(
				'status'          => 'complete',
				'processed_posts' => $wp_import->processed_posts,
				'processed_terms' => $wp_import->processed_terms,
			)
		);
	}

	private function remove_conflicting_import_filters() {
		if ( class_exists( 'Astra_Sites' ) ) {
			$astra_sites_instance = Astra_Sites::get_instance();
			remove_filter( 'wp_import_post_data_processed', array( $astra_sites_instance, 'wp_slash_after_xml_import' ), 99 );
		}

		if ( class_exists( 'Elementor\Compatibility' ) ) {
			remove_filter( 'wp_import_post_meta', array( 'Elementor\Compatibility', 'on_wp_import_post_meta' ) );
		}
	}

	private function register_import_tracking_filters() {
		add_filter(
			'wp_import_post_meta',
			function ( $meta ) {
				foreach ( $meta as &$m ) {
					if ( '_elementor_data' === $m['key'] ) {
						$m['value'] = wp_slash( $m['value'] );
						break;
					}
				}
				return $meta;
			},
			10,
			1
		);

		add_action(
			'saykoai_starter_wp_import_insert_term',
			function ( $term_id ) {
				update_term_meta( $term_id, 'saykoai_starter_imported_term', true );
			}
		);

		add_action(
			'wp_import_insert_term',
			function ( $t ) {
				update_term_meta( $t['term_id'], 'saykoai_starter_imported_term', true );
			}
		);

		add_filter(
			'wp_import_post_meta',
			function ( $meta, $post_id ) {
				update_post_meta( $post_id, 'saykoai_starter_imported_post', true );
				return $meta;
			},
			10,
			2
		);

		add_action(
			'saykoai_starter_attachment_downloaded',
			function ( $filename ) {
				$this->send_sse_status(
					sprintf(
						/* translators: %s: file name */
						__( 'Downloaded image: %s', 'saykoai' ),
						$filename
					)
				);
			}
		);

		add_action(
			'saykoai_starter_attachment_failed',
			function ( $filename, $error_message ) {
				$this->send_sse_status(
					sprintf(
						/* translators: 1: file name, 2: error message */
						__( 'Failed: %1$s (%2$s)', 'saykoai' ),
						$filename,
						$error_message
					)
				);
			},
			10,
			2
		);
	}

	private function register_media_download_filters() {
		add_filter( 'http_request_host_is_external', '__return_true', 999 );
		add_filter( 'http_request_reject_unsafe_urls', '__return_false', 999 );
		add_filter( 'https_ssl_verify', '__return_false', 999 );
		add_filter(
			'http_request_timeout',
			function () {
				return 300;
			},
			999
		);
	}

	private function get_importer_state( $wp_import ) {
		return array(
			'processed_authors'    => $wp_import->processed_authors,
			'author_mapping'       => $wp_import->author_mapping,
			'processed_terms'      => $wp_import->processed_terms,
			'processed_posts'      => $wp_import->processed_posts,
			'post_orphans'         => $wp_import->post_orphans,
			'processed_menu_items' => $wp_import->processed_menu_items,
			'menu_item_orphans'    => $wp_import->menu_item_orphans,
			'missing_menu_items'   => $wp_import->missing_menu_items,
			'url_remap'            => $wp_import->url_remap,
			'featured_images'      => $wp_import->featured_images,
		);
	}

	private function setup_sse_headers() {
		while ( ob_get_level() ) {
			ob_end_clean();
		}

		header( 'Content-Type: text/event-stream' );
		header( 'Cache-Control: no-cache' );
		header( 'Connection: keep-alive' );
		header( 'X-Accel-Buffering: no' );

		// phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged
		set_time_limit( 0 );

		$this->send_sse_event( 'connected', array( 'message' => 'SSE connection established' ) );
	}

	private function send_sse_event( $event, $data ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo "event: {$event}\n";
		echo 'data: ' . wp_json_encode( $data ) . "\n\n";

		if ( ob_get_level() ) {
			ob_flush();
		}
		flush();
	}

	private function send_sse_status( $message ) {
		$this->send_sse_event( 'status', array( 'message' => $message ) );
	}

	private function send_sse_complete( $data ) {
		$this->send_sse_event( 'complete', $data );
		exit;
	}

	private function send_sse_error( $message ) {
		$this->send_sse_event( 'error', array( 'message' => $message ) );
		exit;
	}
}
