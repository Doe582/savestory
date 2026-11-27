<?php
/**
 * Template for displaying the Threads Video & Image Downloader Page
 *
 * @package savestory
 */

get_header();
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">

		<!-- Threads Downloader Hero Section -->
		<?php get_template_part( 'template-parts/hero-threads' ); ?>

		<div class="front-page-body-container">
			<!-- Video / Photo Downloader Result Workspace Container & Card -->
			<?php get_template_part( 'template-parts/download-result' ); ?>

			<!-- How to Save Threads Steps -->
			<?php get_template_part( 'template-parts/how-to-save-threads' ); ?>

			<!-- Why Use Our Threads Downloader -->
			<?php get_template_part( 'template-parts/why-choose-us-threads' ); ?>

			<?php get_template_part( 'template-parts/faq-threads' ); ?>
		</div><!-- .front-page-body-container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
