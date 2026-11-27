<?php
/**
 * Template Name: Instagram Influencer Pricing Calculator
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
					<span class="hero-badge-text">Instagram Influencer Pricing Calculator</span>
				</div>
				<h1 class="hero-title">Influencer Pricing Calculator</h1>
				<p class="hero-subtitle">Find out what to charge for sponsored posts, Reels, Stories, and carousels — with every assumption shown so you can defend the number.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="pricing-calc-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">RATE CARD</span>
						<h2 id="pricing-calc-title">Your account &amp; deliverables</h2>
						<p>Enter your stats, pick deliverables, and add usage rights or exclusivity to calculate a suggested price range.</p>
					</header>

					<div class="comment-dm-calculator ig-pricing-layout" data-pricing-calculator>
						<section class="comment-dm-controls" aria-label="Calculator inputs">
							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Account stats</h3>
									<p>Followers, niche, and engagement.</p>
								</div>
								<div class="comment-dm-baselines ig-calc-2col">
									<label class="comment-dm-number-field">
										<span>Total followers</span>
										<input type="number" min="1" step="1" value="25000" inputmode="numeric" data-field="followers" aria-label="Total followers">
										<small>Your current follower count</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Your niche</span>
										<select data-field="niche" aria-label="Content niche">
											<option value="General / Lifestyle" selected>General / Lifestyle (baseline)</option>
											<option value="Finance &amp; Investing">Finance &amp; Investing</option>
											<option value="Business &amp; Entrepreneurship">Business &amp; Entrepreneurship</option>
											<option value="Tech &amp; Gadgets">Tech &amp; Gadgets</option>
											<option value="Beauty &amp; Skincare">Beauty &amp; Skincare</option>
											<option value="Travel">Travel</option>
											<option value="Fitness &amp; Health">Fitness &amp; Health</option>
											<option value="Fashion">Fashion</option>
											<option value="Food &amp; Cooking">Food &amp; Cooking</option>
											<option value="Gaming">Gaming</option>
											<option value="Parenting &amp; Family">Parenting &amp; Family</option>
										</select>
										<small>High purchase-intent niches price higher</small>
									</label>
								</div>
								<div class="comment-dm-group-heading" style="margin-top:18px;">
									<h3>Engagement rate</h3>
									<p>Enter it directly or calculate from likes and comments.</p>
								</div>
								<div class="ig-calc-toggle-row" role="group" aria-label="Engagement rate source">
									<button class="ig-calc-toggle is-on" type="button" data-er-mode="know">I know my ER %</button>
									<button class="ig-calc-toggle" type="button" data-er-mode="calc">Calculate from likes &amp; comments</button>
								</div>
								<div class="comment-dm-baselines ig-calc-2col" data-er-know>
									<label class="comment-dm-number-field">
										<span>Engagement rate (%)</span>
										<input type="number" min="0" step="0.1" value="2.5" inputmode="decimal" data-field="er" aria-label="Engagement rate percent">
									</label>
								</div>
								<div class="comment-dm-baselines ig-calc-2col" data-er-calc hidden>
									<label class="comment-dm-number-field">
										<span>Avg likes / post</span>
										<input type="number" min="0" step="1" value="500" inputmode="numeric" data-field="likes" aria-label="Average likes per post">
									</label>
									<label class="comment-dm-number-field">
										<span>Avg comments / post</span>
										<input type="number" min="0" step="1" value="50" inputmode="numeric" data-field="comments" aria-label="Average comments per post">
									</label>
								</div>
							</div>

							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Deliverables to price</h3>
									<p>Select every format in the quote.</p>
								</div>
								<div class="ig-calc-choice-grid">
									<button class="ig-calc-choice is-on" type="button" data-deliverable="feed" aria-pressed="true">
										<span class="ig-calc-check" aria-hidden="true"></span>
										<span><strong>Feed Post</strong><small>Multiplier (1x)</small></span>
									</button>
									<button class="ig-calc-choice is-on" type="button" data-deliverable="reel" aria-pressed="true">
										<span class="ig-calc-check" aria-hidden="true"></span>
										<span><strong>Reel</strong><small>Multiplier (1.3x)</small></span>
									</button>
									<button class="ig-calc-choice" type="button" data-deliverable="story" aria-pressed="false">
										<span class="ig-calc-check" aria-hidden="true"></span>
										<span><strong>Story Set (3 frames)</strong><small>Multiplier (0.65x)</small></span>
									</button>
									<button class="ig-calc-choice" type="button" data-deliverable="carousel" aria-pressed="false">
										<span class="ig-calc-check" aria-hidden="true"></span>
										<span><strong>Carousel</strong><small>Multiplier (1.15x)</small></span>
									</button>
									<button class="ig-calc-choice" type="button" data-deliverable="giveaway" aria-pressed="false">
										<span class="ig-calc-check" aria-hidden="true"></span>
										<span><strong>Giveaway Collab</strong><small>Multiplier (1.2x)</small></span>
									</button>
								</div>
								<div class="comment-dm-group-heading" style="margin-top:18px;">
									<h3>Extras the brand is asking for</h3>
									<p>Optional add-ons on top of the base quote.</p>
								</div>
								<div class="ig-calc-choice-grid">
									<button class="ig-calc-choice" type="button" data-extra="usage" aria-pressed="false">
										<span class="ig-calc-check" aria-hidden="true"></span>
										<span><strong>Usage rights</strong><small>Brand reuses your content in ads (+30%)</small></span>
									</button>
									<button class="ig-calc-choice" type="button" data-extra="exclusivity" aria-pressed="false">
										<span class="ig-calc-check" aria-hidden="true"></span>
										<span><strong>Exclusivity</strong><small>No competitor deals for a period (+25%)</small></span>
									</button>
								</div>
							</div>
							<div class="ig-pricing-footer">
								<p class="ig-calc-error" data-error role="alert"></p>
								<button class="ig-calc-submit" type="button" data-calculate>
									<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<line x1="12" x2="12" y1="2" y2="22"></line>
										<path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
									</svg>
									<span data-calculate-label>Calculate my rates</span>
									<svg class="ig-calc-submit-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<path d="M5 12h14"></path>
										<path d="M13 6l6 6-6 6"></path>
									</svg>
								</button>
							</div>
						</section>

						<section class="comment-dm-results ig-calc-panel" data-results hidden aria-label="Suggested price range" aria-live="polite">
							<div class="comment-dm-results-top">
								<span class="comment-dm-eyebrow">YOUR QUOTE</span>
								<p>Suggested price range</p>
								<strong data-result="range">$0 – $0</strong>
								<small>Total for all selected deliverables</small>
								<span class="ig-calc-badge" data-result="er-badge"></span>
							</div>
							<div class="ig-pricing-deliverables" data-deliverable-results></div>
						</section>
					</div>

					<div class="ig-pricing-breakdown ig-calc-panel" data-breakdown hidden>
						<div class="comment-dm-funnel-heading">
							<span class="comment-dm-eyebrow">TRANSPARENCY</span>
							<h3>Every assumption, step by step</h3>
						</div>
						<ol class="ig-calc-steps" data-breakdown-steps></ol>
						<p class="comment-dm-disclaimer" style="margin-top:16px;padding:0;">The range is −15% to +25% around the computed rate, because real deals move with content quality, audience trust, and negotiation. These are industry rules of thumb, not a guaranteed market price.</p>
					</div>

					<p class="comment-dm-disclaimer">This is an industry rule-of-thumb estimate with a suggested range. Real deals still move with content quality, audience trust, brand budget, and negotiation.</p>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq', 'influencer-pricing-calculator' ); ?>
		</div>
	</main>
</div>

<?php
get_footer();
