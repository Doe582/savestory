<?php
/**
 * Template Name: Instagram Reel & Post Analyzer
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
					<span class="hero-badge-text">Instagram Reel & Post Analyzer</span>
				</div>
				<h1 class="hero-title">Reel &amp; Post Analyzer</h1>
				<p class="hero-subtitle">Paste in the numbers from any reel, post, or carousel and get a Virality Score out of 100, plus the exact signals holding it back.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="analyzer-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">VIRALITY SCORE</span>
						<h2 id="analyzer-title">Analyze your content</h2>
						<p>Enter the metrics from Insights to get a virality score and see which signals are carrying — or holding back — this piece of content.</p>
					</header>

					<div class="ig-analyzer-workspace" data-analyzer>
						<section class="comment-dm-controls ig-analyzer-form" aria-label="Analyzer inputs">
							<p class="ig-analyzer-kicker">Content type</p>
							<div class="ig-calc-toggle-row" role="group" aria-label="Content type">
								<button class="ig-calc-toggle is-on" type="button" data-type="reel" aria-pressed="true">Reel</button>
								<button class="ig-calc-toggle" type="button" data-type="post" aria-pressed="false">Single post</button>
								<button class="ig-calc-toggle" type="button" data-type="carousel" aria-pressed="false">Carousel</button>
							</div>
							<div class="comment-dm-baselines ig-calc-2col">
								<label class="comment-dm-number-field">
									<span>Your followers</span>
									<input type="number" min="0" value="10000" inputmode="numeric" data-field="followers" aria-label="Followers">
								</label>
								<label class="comment-dm-number-field" data-views-field>
									<span>Views</span>
									<input type="number" min="0" value="25000" inputmode="numeric" data-field="views" aria-label="Views">
									<small>Total plays / views</small>
								</label>
								<label class="comment-dm-number-field">
									<span>Likes</span>
									<input type="number" min="0" value="1200" inputmode="numeric" data-field="likes" aria-label="Likes">
								</label>
								<label class="comment-dm-number-field">
									<span>Comments</span>
									<input type="number" min="0" value="85" inputmode="numeric" data-field="comments" aria-label="Comments">
								</label>
								<label class="comment-dm-number-field">
									<span>Shares (sends)</span>
									<input type="number" min="0" value="140" inputmode="numeric" data-field="shares" aria-label="Shares">
									<small>The paper-plane number</small>
								</label>
								<label class="comment-dm-number-field">
									<span>Saves</span>
									<input type="number" min="0" value="310" inputmode="numeric" data-field="saves" aria-label="Saves">
									<small>The bookmark number</small>
								</label>
								<label class="comment-dm-number-field ig-analyzer-retention" data-retention-field>
									<span>How do people watch it?</span>
									<select data-field="retention" aria-label="Retention">
										<option value="early">Most drop off early</option>
										<option value="half" selected>Most watch about half</option>
										<option value="finish">Most finish it</option>
									</select>
									<small>Your honest read of the retention graph</small>
								</label>
							</div>
							<button class="ig-calc-submit" type="button" data-calculate>
								<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
								</svg>
								<span data-calculate-label>Analyze content</span>
								<svg class="ig-calc-submit-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M5 12h14"></path>
									<path d="M13 6l6 6-6 6"></path>
								</svg>
							</button>
						</section>
					</div>

					<section class="ig-analyzer-outcome ig-calc-panel" data-results hidden>
						<div class="ig-analyzer-outcome-head">
							<div>
								<span class="comment-dm-eyebrow">YOUR RESULT</span>
								<h3>Virality score</h3>
							</div>
							<span class="ig-calc-badge" data-result="badge"></span>
						</div>
						<div class="ig-analyzer-score-card">
							<div class="ig-analyzer-ring">
								<svg viewBox="0 0 200 200" aria-hidden="true">
									<defs>
										<linearGradient id="igAnalyzerGrad" x1="0%" y1="0%" x2="100%" y2="100%">
											<stop offset="0%" stop-color="#06B6D4"></stop>
											<stop offset="100%" stop-color="#2563EB"></stop>
										</linearGradient>
									</defs>
									<circle class="ig-analyzer-ring-track" cx="100" cy="100" r="84"></circle>
									<circle class="ig-analyzer-ring-fill" data-ring-fill cx="100" cy="100" r="84"></circle>
								</svg>
								<div class="ig-analyzer-ring-value">
									<strong data-result="score">0</strong>
									<span>/ 100</span>
								</div>
							</div>
							<div class="ig-analyzer-verdict">
								<h4 data-result="title"></h4>
								<p data-result="verdict"></p>
							</div>
						</div>
						<div class="ig-analyzer-rates" data-rates></div>
						<p class="ig-analyzer-rates-note" data-rates-note></p>
					</section>

					<section class="ig-analyzer-breakdown-wrap ig-calc-panel" data-breakdown hidden>
						<div class="ig-analyzer-outcome-head">
							<div>
								<span class="comment-dm-eyebrow">BREAKDOWN</span>
								<h3>Score components</h3>
								<p>Shares and saves are weighted heaviest — they’re the signals that most reliably push content to new audiences.</p>
							</div>
						</div>
						<div class="ig-analyzer-comps" data-comps></div>
					</section>

					<section class="ig-analyzer-tips-wrap ig-calc-panel" data-tips-wrap hidden>
						<div class="ig-analyzer-outcome-head">
							<div>
								<span class="comment-dm-eyebrow">NEXT STEPS</span>
								<h3>What to fix first</h3>
							</div>
						</div>
						<div class="ig-calc-stream-grid" data-tips></div>
					</section>

					<p class="comment-dm-disclaimer">Shares and saves carry the most weight because they best predict distribution beyond your followers. Retention is an approximation of your Insights graph, not a lab measurement.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'reel-post-analyzer' ); ?>
		</div>
	</main>
</div>

<?php
get_footer();
