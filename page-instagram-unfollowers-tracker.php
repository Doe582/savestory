<?php
/**
 * Template for displaying the Instagram Unfollowers Tracker Page
 *
 * @package savestory
 */

get_header();
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">

		<!-- Unfollowers Tracker Hero Section -->
		<?php get_template_part( 'template-parts/hero-unfollowers' ); ?>

		<!-- Find Unfollowed Cards Section -->
		<?php get_template_part( 'template-parts/find-unfollowed' ); ?>

		<div class="front-page-body-container">
			<!-- Video / Photo Downloader Result Workspace Container & Card -->
			<?php get_template_part( 'template-parts/download-result' ); ?>

			<!-- How to Track Steps -->
			<?php get_template_part( 'template-parts/how-to-save-unfollowers' ); ?>

			<!-- Why Use Our Tracker -->
			<?php get_template_part( 'template-parts/why-choose-us-unfollowers' ); ?>

			<?php get_template_part( 'template-parts/faq-unfollowers' ); ?>
		</div><!-- .front-page-body-container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
