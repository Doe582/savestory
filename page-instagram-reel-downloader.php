<?php
/**
 * Template for displaying the Instagram Reel Downloader Page
 *
 * Auto-selected by WordPress for the page slug instagram-reel-downloader,
 * same pattern as the other tool pages (video, photo, etc.).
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
			<?php get_template_part( 'template-parts/faq' ); ?>
		</div><!-- .front-page-body-container -->
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
