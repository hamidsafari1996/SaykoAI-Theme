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
	<?php if ( ! apply_filters( 'saykoai_render_custom_404', false ) ) : ?>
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