<?php
/**
 * Template Name: Instagram Likes-to-Followers Calculator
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
					<span class="hero-badge-text">Instagram Likes-to-Followers Calculator</span>
				</div>
				<h1 class="hero-title">Likes-to-Followers Calculator</h1>
				<p class="hero-subtitle">Find your like rate in seconds, see how it compares to typical accounts your size, and check for the red flags that expose bought followers.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="likes-calc-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">LIKE RATE</span>
						<h2 id="likes-calc-title">Your like rate</h2>
						<p>Enter one average, or likes from up to 5 recent posts, to see how you compare.</p>
					</header>

					<p class="ig-calc-note ig-emv-formula">
						<strong>The formula is simple:</strong>
						<span>Average likes ÷ followers × 100. 150 likes with 5,000 followers is 3%. Healthy accounts usually sit between 1% and 5%; below 0.5% is the classic fake-follower flag.</span>
					</p>

					<div class="comment-dm-calculator ig-emv-layout" data-likes-calculator>
						<section class="comment-dm-controls" aria-label="Calculator inputs">
							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Account numbers</h3>
									<p>Use one average, or likes from up to 5 recent posts.</p>
								</div>
								<div class="ig-calc-toggle-row" role="group" aria-label="Likes input mode">
									<button class="ig-calc-toggle is-on" type="button" data-mode="single" aria-pressed="true">One average</button>
									<button class="ig-calc-toggle" type="button" data-mode="multi" aria-pressed="false">Up to 5 posts</button>
								</div>
								<div class="comment-dm-baselines ig-calc-2col">
									<label class="comment-dm-number-field">
										<span>Followers</span>
										<input type="number" min="0" step="1" value="5000" inputmode="numeric" data-field="followers" aria-label="Followers">
									</label>
									<label class="comment-dm-number-field" data-single-likes>
										<span>Avg likes / post</span>
										<input type="number" min="0" step="1" value="150" inputmode="numeric" data-field="likes" aria-label="Average likes">
									</label>
								</div>
								<div class="comment-dm-baselines ig-calc-2col ig-likes-multi" data-multi-likes hidden>
									<label class="comment-dm-number-field"><span>Post 1 likes</span><input type="number" min="0" step="1" value="3" inputmode="numeric" data-multi="0" aria-label="Post 1 likes"></label>
									<label class="comment-dm-number-field"><span>Post 2 likes</span><input type="number" min="0" step="1" value="2" inputmode="numeric" data-multi="1" aria-label="Post 2 likes"></label>
									<label class="comment-dm-number-field"><span>Post 3 likes</span><input type="number" min="0" step="1" value="2" inputmode="numeric" data-multi="2" aria-label="Post 3 likes"></label>
									<label class="comment-dm-number-field"><span>Post 4 likes</span><input type="number" min="0" step="1" value="3" inputmode="numeric" data-multi="3" aria-label="Post 4 likes"></label>
									<label class="comment-dm-number-field"><span>Post 5 likes</span><input type="number" min="0" step="1" value="2" inputmode="numeric" data-multi="4" aria-label="Post 5 likes"></label>
								</div>
							</div>
							<button class="ig-calc-submit" type="button" data-calculate>
								<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"></path>
								</svg>
								<span data-calculate-label>Calculate like rate</span>
								<svg class="ig-calc-submit-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M5 12h14"></path>
									<path d="M13 6l6 6-6 6"></path>
								</svg>
							</button>
						</section>

						<section class="comment-dm-results" data-results aria-live="polite">
							<div class="comment-dm-results-top">
								<span class="comment-dm-eyebrow">LIKE RATE</span>
								<p>Compared with typical accounts your size</p>
								<strong data-result="rate">0%</strong>
								<small data-result="tier"></small>
							</div>
							<dl class="comment-dm-metrics">
								<div><dt>Size bracket</dt><dd data-result="bracket">Nano</dd></div>
								<div><dt>Likes per 1K</dt><dd data-result="per1k">0</dd></div>
								<div><dt>Likes used</dt><dd data-result="likes-used">0</dd></div>
							</dl>
							<p class="comment-dm-time-saved" data-result="verdict"></p>
						</section>
					</div>

					<div class="comment-dm-funnel">
						<div class="comment-dm-funnel-heading"><span class="comment-dm-eyebrow">BENCHMARKS</span><h3>Typical like rates by size</h3></div>
						<div class="ig-calc-tier-grid">
							<article><h3>Nano · 1K–10K</h3><p>2%–5%+ · tight-knit audiences engage most</p></article>
							<article><h3>Micro · 10K–50K</h3><p>1.5%–3% · sweet spot for brand collabs</p></article>
							<article><h3>Mid-tier · 50K–500K</h3><p>1%–2% · casual followers dilute the rate</p></article>
							<article><h3>Macro / Mega</h3><p>0.3%–1.5% · reach spreads beyond core fans</p></article>
						</div>
					</div>
					<p class="comment-dm-disclaimer">A single viral post can skew one average. Use 5-post mode if you want a fairer read.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'likes-to-followers-calculator' ); ?>
		</div>
	</main>
</div>

<?php
get_footer();
