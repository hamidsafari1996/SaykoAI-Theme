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
	$saykoai_layout_classes = saykoai_get_pages_classes();
	$saykoai_has_sidebar    = saykoai_pages_has_sidebar();
	$saykoai_layout         = saykoai_get_pages_layout();
	$saykoai_page_id_layout = get_queried_object_id();
	if ( $saykoai_page_id_layout ) {
		$saykoai_layout = saykoai_normalize_layout_when_sidebar_disabled( $saykoai_layout, $saykoai_page_id_layout );
	}
	?>

	<div class="page-wrapper <?php echo esc_attr( implode( ' ', $saykoai_layout_classes ) ); ?>" data-layout="<?php echo esc_attr( $saykoai_layout ); ?>">
		<main id="sa-main-content" class="site-main sa-site-main content-area <?php echo esc_attr( $saykoai_has_sidebar ? 'has-sidebar' : 'no-sidebar' ); ?>" tabindex="-1">
			<?php if ( $saykoai_has_sidebar ) : ?>
				<div class="sa-page-row">
					<?php if ( 'left-sidebar' === $saykoai_layout ) : ?>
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
					<?php if ( 'right-sidebar' === $saykoai_layout ) : ?>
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
