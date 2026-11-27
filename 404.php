<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package savestory
 */

get_header();

$tools_url = savestory_page_permalink( 'tools' );
$tools_url = $tools_url ? $tools_url : home_url( '/tools/' );
?>

<div id="primary" class="content-area ss-404-content-area">
	<main id="main" class="site-main ss-404-main">
		<section class="ss-404-section" aria-labelledby="ss-404-title">
			<div class="ss-404-container">

				<div class="ss-404-number-wrap" aria-hidden="true">
					<span class="ss-404-number">404</span>
				</div>

				<h1 id="ss-404-title" class="ss-404-title">
					Page Not <span class="ss-404-accent">Found
						<svg class="ss-404-title-line" viewBox="0 0 340 16" fill="none" aria-hidden="true" preserveAspectRatio="none">
							<defs>
								<linearGradient id="ss-404-uline" x1="0" y1="0" x2="340" y2="0" gradientUnits="userSpaceOnUse">
									<stop stop-color="#06B6D4"/>
									<stop offset="1" stop-color="#2563EB"/>
								</linearGradient>
							</defs>
							<path d="M3 10.5C54 4.2 108 13.8 168 8.4C228 3 286 5.2 337 11" stroke="url(#ss-404-uline)" stroke-width="3.4" stroke-linecap="round"/>
						</svg>
					</span>
				</h1>

				<p class="ss-404-lead">
					The page you are looking for doesn’t exist, has been moved, or is not published yet. You can return to our homepage or explore our free online tools.
				</p>

				<div class="ss-404-actions">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ss-404-btn ss-404-btn-primary">
						<span>Back to Homepage</span>
						<span aria-hidden="true">&rarr;</span>
					</a>
					<a href="<?php echo esc_url( $tools_url ); ?>" class="ss-404-btn ss-404-btn-secondary">
						<span>Explore 50+ Tools</span>
					</a>
				</div>

			</div>
		</section>
	</main>
</div>

<?php
get_footer();
