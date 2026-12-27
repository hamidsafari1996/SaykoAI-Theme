<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches the query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SaykoAI
 */

get_header();

if ( is_home() ) {
	$saykoai_layout_classes = saykoai_get_blog_classes();
	$saykoai_show_title     = saykoai_blog_show_title();
	$saykoai_layout         = saykoai_get_blog_layout();
	?>
	<main id="sa-main-content" class="site-main sa-site-main content-area archive-page" tabindex="-1">
	<div class="sa-container">
		<?php
		$saykoai_blog_gutenberg_done = false;
		if ( function_exists( 'saykoai_render_categories_gutenberg_archive' ) ) {
			$saykoai_blog_gutenberg_done = saykoai_render_categories_gutenberg_archive( $saykoai_show_title );
		}
		?>
		<?php if ( $saykoai_blog_gutenberg_done ) : ?>

		<?php elseif ( have_posts() ) : ?>

			<?php if ( $saykoai_show_title ) : ?>
				<?php saykoai_render_blog_archive_header(); ?>
			<?php endif; ?>

			<div class="<?php echo esc_attr( implode( ' ', $saykoai_layout_classes ) ); ?>" data-layout="<?php echo esc_attr( $saykoai_layout ); ?>">
				<?php
				while ( have_posts() ) :
					the_post();
					saykoai_render_archive_post_card( $saykoai_layout );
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

		<?php else : ?>

			<?php get_template_part( 'template-parts/content', 'none' ); ?>

		<?php endif; ?>
	</div>
	</main><!-- #main -->
	<?php
} else {
	?>
	<main id="sa-main-content" class="site-main sa-site-main content-area" tabindex="-1">
	<div class="sa-container">
		<?php
		if ( have_posts() ) :

			/* Start the Loop */
			while ( have_posts() ) :
				the_post();

				/*
				 * Include the Post-Type-specific template for the content.
				 * If you want to override this in a child theme, then include a file
				 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
				 */
				get_template_part( 'template-parts/content', get_post_type() );

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>
	</div>
	</main><!-- #main -->
	<?php
}

get_footer();
