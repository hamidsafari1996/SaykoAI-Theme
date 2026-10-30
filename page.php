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
	$has_sidebar    = saykoai_pages_has_sidebar();
	$layout         = saykoai_get_pages_layout();
	$page_id_layout = get_queried_object_id();
	if ( $page_id_layout ) {
		$layout = saykoai_normalize_layout_when_sidebar_disabled( $layout, $page_id_layout );
	}
	?>

	<div class="page-wrapper <?php echo esc_attr( implode( ' ', $layout_classes ) ); ?>" data-layout="<?php echo esc_attr( $layout ); ?>">
		<main id="sa-main-content" class="site-main sa-site-main content-area <?php echo esc_attr( $has_sidebar ? 'has-sidebar' : 'no-sidebar' ); ?>" tabindex="-1">
			<?php if ( $has_sidebar ) : ?>
				<div class="sa-page-row">
					<?php if ( 'left-sidebar' === $layout ) : ?>
						<?php saykoai_sidebar(); ?>
					<?php endif; ?>
					<div class="sa-page-main">
						<?php
						while ( have_posts() ) :
							the_post();

							get_template_part( 'template-parts/content', 'page' );

							if ( comments_open() || get_comments_number() ) :
								comments_template();
							endif;

						endwhile;
						?>
					</div>
					<?php if ( 'right-sidebar' === $layout ) : ?>
						<?php saykoai_sidebar(); ?>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<?php
				while ( have_posts() ) :
					the_post();

					get_template_part( 'template-parts/content', 'page' );

					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;

				endwhile;
				?>
			<?php endif; ?>
		</main><!-- #main -->
	</div>

<?php
get_footer();
