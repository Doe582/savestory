<?php
/**
 * Template for displaying the Instagram Photo Downloader Page
 *
 * @package savestory
 */

get_header();
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">

		<!-- Photo Downloader Hero Section -->
		<?php get_template_part( 'template-parts/hero-photo' ); ?>

		<div class="front-page-body-container">
			<!-- Video / Photo Downloader Result Workspace Container & Card -->
			<?php get_template_part( 'template-parts/download-result' ); ?>

			<!-- How to Save Instagram Photo Steps -->
			<?php get_template_part( 'template-parts/how-to-save-photo' ); ?>

			<!-- Why Use Our Instagram Photo Downloader -->
			<?php get_template_part( 'template-parts/why-choose-us-photo' ); ?>

			<?php get_template_part( 'template-parts/faq-photo' ); ?>
		</div><!-- .front-page-body-container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
