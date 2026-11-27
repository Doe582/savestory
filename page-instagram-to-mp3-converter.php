<?php
/**
 * Template for displaying the Instagram to MP3 Converter Page
 *
 * @package savestory
 */

get_header();
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">

		<!-- MP3 Downloader Hero Section (Matches Figma Design) -->
		<?php get_template_part( 'template-parts/hero-mp3' ); ?>

		<div class="front-page-body-container">
			<!-- Video Downloader Result Workspace Container & Card -->
			<?php get_template_part( 'template-parts/download-result' ); ?>

			<!-- How to Download Instagram Audio Steps (Matches Figma Design) -->
			<?php get_template_part( 'template-parts/how-to-save-mp3' ); ?>

			<!-- Why Use Our Instagram MP3 Downloader (Matches Figma Design) -->
			<?php get_template_part( 'template-parts/why-choose-us-mp3' ); ?>

			<?php get_template_part( 'template-parts/faq-mp3' ); ?>
		</div><!-- .front-page-body-container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
