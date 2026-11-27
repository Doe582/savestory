<?php
/**
 * Template for displaying the Instagram Profile Picture Viewer Page
 *
 * @package savestory
 */

get_header();
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">

		<!-- Profile Picture Viewer Hero Section -->
		<?php get_template_part( 'template-parts/hero-profile' ); ?>

		<div class="front-page-body-container">
			<!-- Video / Photo Downloader Result Workspace Container & Card -->
			<?php get_template_part( 'template-parts/download-result' ); ?>

			<!-- How to Save Instagram Profile Steps -->
			<?php get_template_part( 'template-parts/how-to-save-profile' ); ?>

			<!-- Why Use Our Instagram Profile Viewer -->
			<?php get_template_part( 'template-parts/why-choose-us-profile' ); ?>

			<?php get_template_part( 'template-parts/faq-profile' ); ?>
		</div><!-- .front-page-body-container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
