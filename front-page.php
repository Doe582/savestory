<?php
/**
 * The template for displaying the front page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#front-page-display
 *
 * @package savestory
 */

get_header();
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">

		<?php get_template_part( 'template-parts/hero' ); ?>

		<div class="front-page-body-container">
			<?php get_template_part( 'template-parts/download-result' ); ?>
			<?php get_template_part( 'template-parts/how-to-save' ); ?>
			<?php get_template_part( 'template-parts/why-choose-us' ); ?>

			<?php
			while ( have_posts() ) :
				the_post();

				$savestory_content = get_the_content();
				if ( ! empty( $savestory_content ) ) :
					?>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
					<?php
				endif;

			endwhile;
			?>

			<?php get_template_part( 'template-parts/faq' ); ?>
		</div><!-- .front-page-body-container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
