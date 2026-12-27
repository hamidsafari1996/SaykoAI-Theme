<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SaykoAI
 */

get_header();

// Use Author settings on author archives; otherwise use Categories
if ( is_author() ) {
	$saykoai_layout_classes = saykoai_get_author_classes();
	$saykoai_show_title     = get_theme_mod( 'author_show_title', true );
	$saykoai_layout         = saykoai_get_author_layout();
} else {
	$saykoai_layout_classes = saykoai_get_categories_classes();
	$saykoai_show_title     = saykoai_categories_show_title();
	$saykoai_layout         = saykoai_get_categories_layout();
}
?>

	<main id="sa-main-content" class="site-main sa-site-main content-area archive-page" tabindex="-1">
	<div class="sa-container">
		<?php
		$saykoai_categories_gutenberg_done = false;
		if ( function_exists( 'saykoai_render_categories_gutenberg_archive' ) ) {
			$saykoai_categories_gutenberg_done = saykoai_render_categories_gutenberg_archive( $saykoai_show_title );
		}
		?>
		<?php if ( $saykoai_categories_gutenberg_done ) : ?>

		<?php elseif ( have_posts() ) : ?>

			<?php if ( $saykoai_show_title ) : ?>
				<?php
				if ( is_author() ) {
					echo '<h1 class="page-title author-title">' . esc_html( get_the_author() ) . '</h1>';
					$saykoai_desc = get_the_author_meta( 'description' );
					if ( $saykoai_desc ) {
						echo '<p class="archive-description author-description">' . esc_html( $saykoai_desc ) . '</p>';
					}
				} else {
					if ( is_category() ) {
						echo '<h1 class="page-title category-title">' . esc_html( single_cat_title( '', false ) ) . '</h1>';
					} else {
						the_archive_title( '<h1 class="page-title category-title">', '</h1>' );
					}
					the_archive_description( '<p class="archive-description">', '</p>' );
				}
				?>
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
get_footer();