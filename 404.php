<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package SaykoAI
 */

get_header(); ?>

<main id="sa-main-content" class="site-main sa-site-main content-area" tabindex="-1">
	<?php
	// If a 404 template is selected in Customizer, render it
	$template_id = absint( get_theme_mod( 'error_404_template_id', 0 ) );
	if ( $template_id ) {
		$post = get_post( $template_id );
		if ( $post ) {
			$post_type = $post->post_type;
			// Verify this is a valid 404 template
			$is_valid_404 = false;
			if ( $post_type === 'sayko_template' ) {
				// Legacy support
				$is_valid_404 = true;
			} elseif ( $post_type === 'saykoai_template' ) {
				$driver_type = get_post_meta( $template_id, 'saykoai_template_driver_type', true );
				if ( $driver_type === 'layout' ) {
					$is_valid_404 = true;
				}
			}
			
			if ( $is_valid_404 ) {
				$can_view = ( 'publish' === $post->post_status ) || current_user_can( 'edit_post', $template_id );
				if ( $can_view ) {
					$content = $post->post_content;
					if ( ! empty( $content ) ) {
						$content = function_exists( 'do_blocks' ) ? do_blocks( $content ) : apply_filters( 'the_content', $content );
						echo '<div class="sa-container">' . $content . '</div>';
					} else {
						$__fallback = true;
					}
				} else {
					$__fallback = true;
				}
			} else {
				$__fallback = true;
			}
		} else {
			$__fallback = true;
		}
	} else {
		$__fallback = true;
	}
	?>

	<?php if ( ! empty( $__fallback ) ) : ?>
	<div class="sa-container">
		<section class="error-404 not-found">
			<h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'saykoai' ); ?></h1>
			<div class="page-content">
				<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'saykoai' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		</section>
	</div>
	<?php endif; ?>
</main>

<?php
get_footer();