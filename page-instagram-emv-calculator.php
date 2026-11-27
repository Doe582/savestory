<?php
/**
 * Template Name: Instagram EMV Calculator
 * ENV / Engagement (Earned Media Value) Calculator.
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
					<span class="hero-badge-text">Instagram EMV Calculator</span>
				</div>
				<h1 class="hero-title">EMV / Engagement Calculator</h1>
				<p class="hero-subtitle">Estimate the earned media value of your Instagram content — what the same reach and engagement would cost if you paid for ads.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="emv-calc-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">EARNED MEDIA VALUE</span>
						<h2 id="emv-calc-title">Campaign metrics &amp; assumptions</h2>
						<p>Pull averages from Instagram Insights for best accuracy. Then adjust CPM and engagement values to match the brand’s model.</p>
					</header>

					<p class="ig-calc-note ig-emv-formula">
						<strong>The standard formula:</strong>
						<span>EMV = (impressions ÷ 1,000 × CPM) + (likes × value per like) + (comments × value per comment). Typical assumptions are a $5–10 CPM, $0.05–0.20 per like, and about $0.50 per comment.</span>
					</p>

					<div class="comment-dm-calculator ig-emv-layout" data-emv-calculator>
						<section class="comment-dm-controls" aria-label="Calculator inputs">
							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Campaign metrics</h3>
									<p>Averages from Insights work best.</p>
								</div>
								<div class="comment-dm-baselines ig-calc-2col">
									<label class="comment-dm-number-field">
										<span>Followers</span>
										<input type="number" min="1" step="1" value="25000" inputmode="numeric" data-field="followers" aria-label="Followers">
										<small>Your current follower count</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Posts in campaign</span>
										<input type="number" min="1" step="1" value="3" inputmode="numeric" data-field="posts" aria-label="Posts in campaign">
										<small>How many posts the campaign includes</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Avg likes / post</span>
										<input type="number" min="0" step="1" value="800" inputmode="numeric" data-field="likes" aria-label="Average likes per post">
									</label>
									<label class="comment-dm-number-field">
										<span>Avg comments / post</span>
										<input type="number" min="0" step="1" value="45" inputmode="numeric" data-field="comments" aria-label="Average comments per post">
									</label>
									<label class="comment-dm-number-field">
										<span>Avg Reel views (optional)</span>
										<input type="number" min="0" step="1" value="" placeholder="Leave empty to estimate" inputmode="numeric" data-field="views" aria-label="Average Reel views">
										<small>If set, used as impressions per post</small>
									</label>
								</div>
							</div>

							<div class="comment-dm-control-group comment-dm-rate-group">
								<div class="comment-dm-group-heading">
									<h3>EMV assumptions</h3>
									<p>Editable industry defaults — adjust to match your negotiation.</p>
								</div>
								<div class="comment-dm-rates">
									<label class="comment-dm-rate-field">
										<span class="comment-dm-rate-label">CPM (per 1,000 views) <output data-rate-value="cpm">$7.00</output></span>
										<span class="comment-dm-range-control"><input type="range" min="5" max="10" step="0.5" value="7" data-rate="cpm" aria-label="CPM"></span>
										<small>Industry EMV models typically use $5–10</small>
									</label>
									<label class="comment-dm-rate-field">
										<span class="comment-dm-rate-label">Value per like <output data-rate-value="like">$0.10</output></span>
										<span class="comment-dm-range-control"><input type="range" min="0.05" max="0.2" step="0.01" value="0.1" data-rate="like" aria-label="Value per like"></span>
										<small>Common range: $0.05–0.20</small>
									</label>
									<label class="comment-dm-rate-field">
										<span class="comment-dm-rate-label">Value per comment <output data-rate-value="comment">$0.50</output></span>
										<span class="comment-dm-range-control"><input type="range" min="0.1" max="1" step="0.05" value="0.5" data-rate="comment" aria-label="Value per comment"></span>
										<small>Comments signal deeper engagement</small>
									</label>
								</div>
							</div>
							<button class="ig-calc-submit" type="button" data-calculate>
								<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<line x1="12" x2="12" y1="2" y2="22"></line>
									<path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
								</svg>
								<span data-calculate-label>Calculate EMV</span>
								<svg class="ig-calc-submit-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M5 12h14"></path>
									<path d="M13 6l6 6-6 6"></path>
								</svg>
							</button>
						</section>

						<section class="comment-dm-results" data-results aria-label="EMV estimate" aria-live="polite">
							<div class="comment-dm-results-top">
								<span class="comment-dm-eyebrow">YOUR ESTIMATE</span>
								<p>Total campaign EMV</p>
								<strong data-result="campaign">$0</strong>
								<small data-result="posts-label">across 3 posts</small>
							</div>
							<dl class="comment-dm-metrics">
								<div><dt>EMV per post</dt><dd data-result="per-post">$0</dd></div>
								<div><dt>Impressions value</dt><dd data-result="impressions-value">$0</dd></div>
								<div><dt>Likes value</dt><dd data-result="likes-value">$0</dd></div>
								<div><dt>Comments value</dt><dd data-result="comments-value">$0</dd></div>
							</dl>
							<div class="ig-emv-cards">
								<article class="ig-emv-card">
									<span class="ig-emv-card-label">Impressions</span>
									<p data-result="impressions-note">Estimated at ~30% of followers</p>
									<strong data-result="impressions">0</strong>
								</article>
								<article class="ig-emv-card">
									<span class="ig-emv-card-label">Likes</span>
									<p data-result="likes-note"></p>
									<strong data-result="likes-value-card">$0</strong>
								</article>
								<article class="ig-emv-card">
									<span class="ig-emv-card-label">Comments</span>
									<p data-result="comments-note"></p>
									<strong data-result="comments-value-card">$0</strong>
								</article>
							</div>
						</section>
					</div>
					<p class="comment-dm-disclaimer">EMV is a planning estimate, not a guaranteed ad equivalent. Brands may use different CPM and engagement values.</p>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq', 'emv-calculator' ); ?>
		</div>
	</main>
</div>

<?php
get_footer();
