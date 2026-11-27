<?php
/**
 * Template for displaying the Instagram Video Downloader Page
 *
 * @package savestory
 */

get_header();
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">

		<!-- Video Downloader Hero Section (Matches Image 2) -->
		<?php get_template_part( 'template-parts/hero-video' ); ?>

		<div class="front-page-body-container">
			<!-- Video Downloader Result Workspace Container & Card -->
			<?php get_template_part( 'template-parts/download-result' ); ?>

			<!-- How to Save Instagram Video Steps (Matches Image 3) -->
			<?php get_template_part( 'template-parts/how-to-save-video' ); ?>

			<!-- Why Use Our Instagram Video Downloader (Matches Image 3) -->
			<?php get_template_part( 'template-parts/why-choose-us-video' ); ?>

			<?php get_template_part( 'template-parts/faq-video' ); ?>
		</div><!-- .front-page-body-container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
