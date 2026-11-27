<?php
/**
 * Template Name: Tool Coming Soon Page
 *
 * @package savestory
 */

get_header();

$tool_name = get_the_title();
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">

		<!-- Coming Soon Hero Section -->
		<section class="hero-section coming-soon-hero-section" id="hero-section">

			<div class="hero-content-wrapper">
				<!-- Tool Category Badge -->
				<div class="hero-badge">
					<span class="badge-dot" aria-hidden="true"></span>
					<span class="badge-text">INSTAGRAM TOOL</span>
				</div>

				<!-- Main Tool Title -->
				<h1 class="hero-title">
					<?php echo esc_html( $tool_name ); ?>
				</h1>

				<!-- Coming Soon Card Box -->
				<div class="coming-soon-card">
					<div class="coming-soon-pill">
						<span class="coming-soon-pulse-dot" aria-hidden="true"></span>
						<span>In Active Development</span>
					</div>

					<h2 class="coming-soon-headline">Coming Soon!</h2>

					<p class="coming-soon-text">
						We are actively building the <strong><?php echo esc_html( $tool_name ); ?></strong> to bring you the fastest, highest-quality experience. Stay tuned, it will be launching very soon!
					</p>

					<div class="coming-soon-cta">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="coming-soon-button">
							<span>Use Instagram Reel Downloader</span>
							<span class="btn-arrow" aria-hidden="true">&rarr;</span>
						</a>
					</div>
				</div>
			</div>
		</section>

		<?php get_template_part( 'template-parts/faq' ); ?>

	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
