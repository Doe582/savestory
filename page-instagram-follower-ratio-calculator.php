<?php
/**
 * Template Name: Instagram Follower Ratio Calculator
 *
 * @package savestory
 */

get_header();
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">
		<section class="hero-section hero-live-section" id="hero-section">
			<canvas class="hero-live-canvas" aria-hidden="true"></canvas>
			<div class="hero-inner-container">
				<div class="hero-badge">
					<span class="hero-badge-ig" aria-hidden="true"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/instagram.svg' ); ?>" alt="" width="18" height="18" /></span>
					<span class="hero-badge-text">Instagram Follower Ratio Calculator</span>
				</div>
				<h1 class="hero-title">Follower Ratio Calculator</h1>
				<p class="hero-subtitle">Type in your followers and following count. You’ll get your ratio, your tier, and an honest read on what that number signals to brands.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="ratio-calc-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">CREDIBILITY CHECK</span>
						<h2 id="ratio-calc-title">Your follower ratio</h2>
						<p>Enter your followers and following count to calculate your Instagram follower-to-following ratio.</p>
					</header>

					<p class="ig-calc-note ig-emv-formula">
						<strong>The formula is simple:</strong>
						<span>Followers ÷ following = your ratio. 5,000 followers and 800 following gives 6.25. Above 1 is healthy, 2–10 is influencer territory, and above 10 reads as an authority account.</span>
					</p>

					<div class="comment-dm-calculator ig-emv-layout ig-ratio-layout" data-ratio-calculator>
						<section class="comment-dm-controls" aria-label="Calculator inputs">
							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Account counts</h3>
									<p>People who follow you, and accounts you follow.</p>
								</div>
								<div class="comment-dm-baselines ig-calc-2col">
									<label class="comment-dm-number-field">
										<span>Followers</span>
										<input type="number" min="0" step="1" value="1000" inputmode="numeric" data-field="followers" aria-label="Followers">
										<small>People who follow you</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Following</span>
										<input type="number" min="0" step="1" value="800" inputmode="numeric" data-field="following" aria-label="Following">
										<small>Accounts you follow</small>
									</label>
								</div>
							</div>
							<button class="ig-calc-submit" type="button" data-calculate>
								<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
									<circle cx="9" cy="7" r="4"></circle>
									<path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
									<path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
								</svg>
								<span data-calculate-label>Calculate ratio</span>
								<svg class="ig-calc-submit-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M5 12h14"></path>
									<path d="M13 6l6 6-6 6"></path>
								</svg>
							</button>
						</section>

						<section class="comment-dm-results" data-results aria-live="polite">
							<div class="comment-dm-results-top">
								<span class="comment-dm-eyebrow">YOUR RATIO</span>
								<p>Followers ÷ following</p>
								<strong data-result="ratio">—</strong>
								<small data-result="tier">—</small>
							</div>
							<div class="ig-ratio-result-body">
								<p class="comment-dm-time-saved" data-result="verdict"></p>
							</div>
						</section>
					</div>

					<section class="ig-ratio-scale" data-scale aria-label="Ratio scale">
						<header class="ig-ratio-scale-heading">
							<span class="comment-dm-eyebrow">SCALE</span>
							<h3>Where you land</h3>
						</header>
						<div class="ig-ratio-scale-wrap">
							<div class="ig-ratio-you-row">
								<span class="ig-ratio-you" data-scale-you>You</span>
							</div>
							<div class="ig-ratio-scale-bar">
								<span class="ig-ratio-pin" data-scale-pin aria-hidden="true"></span>
								<span class="ig-ratio-seg is-growth" data-tier="Growth">Growth</span>
								<span class="ig-ratio-seg is-balanced" data-tier="Balanced">Balanced</span>
								<span class="ig-ratio-seg is-healthy" data-tier="Healthy">Healthy</span>
								<span class="ig-ratio-seg is-influencer" data-tier="Influencer">Influencer</span>
								<span class="ig-ratio-seg is-authority" data-tier="Authority">Authority</span>
							</div>
							<div class="ig-ratio-scale-ticks">
								<span>0</span>
								<span>0.5</span>
								<span>1</span>
								<span>2</span>
								<span>10</span>
								<span>10+</span>
							</div>
						</div>
					</section>

					<p class="comment-dm-disclaimer">The ratio itself isn’t a ranking factor. Brands also look at engagement quality and content — a strong ratio works best when paired with real comments and saves.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'follower-ratio-calculator' ); ?>
		</div>
	</main>
</div>

<?php
get_footer();
