<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SaykoAI
 */

get_header(); ?>

	<?php 
	$layout_classes = saykoai_get_pages_classes();
	$has_sidebar = saykoai_pages_has_sidebar();
	$layout = saykoai_get_pages_layout();
	$page_id_layout = get_queried_object_id();
	if ( $page_id_layout ) {
		$layout = saykoai_normalize_layout_when_sidebar_disabled( $layout, $page_id_layout );
	}
	?>
	
	<div class="page-wrapper <?php echo esc_attr(implode(' ', $layout_classes)); ?>" data-layout="<?php echo esc_attr($layout); ?>">
		
		
		<main id="primary" class="site-main sa-site-main content-area <?php echo esc_attr( $has_sidebar ? 'has-sidebar' : 'no-sidebar' ); ?>">
			<div class="sa-container page-spacing">
			<?php if ($has_sidebar && $layout === 'left-sidebar') : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
				<?php
				while ( have_posts() ) :
					the_post();

					get_template_part( 'template-parts/content', 'page' );

					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;

				endwhile; // End of the loop.
				?>
				<?php if ($has_sidebar && $layout === 'right-sidebar') : ?>
					<?php get_sidebar(); ?>
				<?php endif; ?>
			</div>
		</main><!-- #main -->
	</div>

<?php

	get_footer();
