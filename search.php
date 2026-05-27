<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package SaykoAI
 */


get_header(); ?>


	<main id="sa-primary" class="site-main sa-site-main content-area archive-page">
		<div class="sa-container">
		<?php if ( have_posts() ) : ?>

				<?php
				$layout_classes = saykoai_get_search_classes();
				$show_title = get_theme_mod('search_show_title', true);
				$layout = saykoai_get_search_layout();
				$search_gutenberg_done = function_exists( 'saykoai_render_categories_gutenberg_archive' ) ? saykoai_render_categories_gutenberg_archive( $show_title ) : false;
				if ( ! $search_gutenberg_done ) :
				if ( $show_title ) : ?>
					<h1 class="page-title search-title"><?php printf( esc_html__( '%s', 'saykoai' ), '' . esc_html( get_search_query() ) . '' ); ?></h1>
				<?php endif; ?>

			<div class="<?php echo esc_attr(implode(' ', $layout_classes)); ?>" data-layout="<?php echo esc_attr($layout); ?>">
			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();

				// Reuse archive card renderer based on layout
				saykoai_render_archive_post_card( $layout );

			endwhile;
			?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'next_text' => '<span class="nav-next-icon" aria-hidden="true">&rarr;</span>',
					'prev_text' => '<span class="nav-prev-icon" aria-hidden="true">&larr;</span>',
				)
			);
			?>
			<?php endif; ?>
			
		<?php else : ?>

			<?php get_template_part( 'template-parts/content', 'none' ); ?>
			
		<?php endif; ?>
		
	</div>
	</main><!-- #main -->

<?php
get_footer();