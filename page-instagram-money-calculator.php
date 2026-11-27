<?php
/**
 * Template Name: Instagram Money Calculator
 * Template for the Instagram Money Calculator.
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
					<span class="hero-badge-text">Instagram Money Calculator</span>
				</div>
				<h1 class="hero-title">Instagram Money Calculator</h1>
				<p class="hero-subtitle">Estimate what an account your size can earn from sponsored posts and affiliate income, based on followers, engagement, and niche.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="money-calc-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">EARNINGS ESTIMATE</span>
						<h2 id="money-calc-title">Your account stats</h2>
						<p>Enter followers, engagement, niche, and how many sponsored posts you run. Then calculate your projected monthly income.</p>
					</header>

					<div class="comment-dm-calculator" data-money-calculator>
						<section class="comment-dm-controls" aria-label="Calculator inputs">
							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Account numbers</h3>
									<p>Start with your current Instagram stats.</p>
								</div>
								<div class="comment-dm-baselines ig-calc-2col">
									<label class="comment-dm-number-field">
										<span>Followers</span>
										<input type="number" min="1" step="1" value="5000" inputmode="numeric" data-field="followers" aria-label="Follower count">
										<small>Your current follower count</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Engagement rate (%)</span>
										<input type="number" min="0" max="100" step="0.1" value="20" inputmode="decimal" data-field="engagement" aria-label="Engagement rate percent">
										<small>Likes + comments ÷ followers × 100</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Your niche</span>
										<select data-field="niche" aria-label="Content niche">
											<option value="Lifestyle / General" selected>Lifestyle / General</option>
											<option value="Fashion / Beauty">Fashion / Beauty</option>
											<option value="Fitness / Health">Fitness / Health</option>
											<option value="Finance / Business">Finance / Business</option>
											<option value="Technology">Technology</option>
											<option value="Food / Cooking">Food / Cooking</option>
											<option value="Travel">Travel</option>
											<option value="Parenting / Family">Parenting / Family</option>
											<option value="Art / Design">Art / Design</option>
											<option value="Gaming">Gaming</option>
										</select>
										<small>Niches with higher purchase intent pay more</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Sponsored posts / month</span>
										<input type="number" min="0" max="30" step="1" value="4" inputmode="numeric" data-field="posts" aria-label="Sponsored posts per month">
										<small>Between 0 and 30</small>
									</label>
								</div>
							</div>
							<p class="ig-calc-error" data-error role="alert"></p>
							<button class="ig-calc-submit" type="button" data-calculate>Calculate earnings</button>
						</section>

						<section class="comment-dm-results ig-calc-panel" data-results hidden aria-label="Estimated earnings" aria-live="polite">
							<div class="comment-dm-results-top">
								<span class="comment-dm-eyebrow">MONTHLY TOTAL</span>
								<p>Estimated monthly earnings</p>
								<strong data-result="monthly">$0</strong>
								<small data-result="tier">Nano influencer</small>
							</div>
							<dl class="comment-dm-metrics">
								<div><dt>Per sponsored post</dt><dd data-result="per-post">$0</dd></div>
								<div><dt>Sponsorships</dt><dd data-result="sponsorships">$0</dd></div>
								<div><dt>Affiliate</dt><dd data-result="affiliate">$0</dd></div>
								<div><dt>Annual estimate</dt><dd data-result="annual">$0</dd></div>
							</dl>
							<p class="comment-dm-time-saved">Base rate <strong data-result="base">$0</strong> × engagement <strong data-result="eng-mult">0x</strong> × niche <strong data-result="niche-mult">0x</strong></p>
						</section>
					</div>

					<div class="comment-dm-funnel" aria-label="Influencer tier benchmarks">
						<div class="comment-dm-funnel-heading">
							<span class="comment-dm-eyebrow">BENCHMARKS</span>
							<h3>Typical rates by follower tier</h3>
						</div>
						<div class="ig-calc-tier-grid">
							<article>
								<h3>Nano · 1K–10K</h3>
								<p>Per post $10–$100 · Monthly $40–$400</p>
							</article>
							<article>
								<h3>Micro · 10K–50K</h3>
								<p>Per post $100–$500 · Monthly $400–$2K</p>
							</article>
							<article>
								<h3>Mid-tier · 50K–500K</h3>
								<p>Per post $500–$5K · Monthly $2K–$20K</p>
							</article>
							<article>
								<h3>Macro · 500K+</h3>
								<p>Per post $5,000+ · Monthly $20,000+</p>
							</article>
						</div>
					</div>

					<div class="comment-dm-funnel" aria-label="Income streams">
						<div class="comment-dm-funnel-heading">
							<span class="comment-dm-eyebrow">INCOME STREAMS</span>
							<h3>How Instagram creators typically earn</h3>
						</div>
						<div class="ig-calc-stream-grid">
							<article>
								<h3>Sponsored posts</h3>
								<p>Brands pay creators for promotional feed posts, Reels, and Stories. This is usually the largest line item in the estimate above.</p>
							</article>
							<article>
								<h3>Affiliate marketing</h3>
								<p>Earn commissions through tracked links, promo codes, or storefronts. The calculator includes a typical affiliate range for your size.</p>
							</article>
							<article>
								<h3>Your own products</h3>
								<p>Sell physical products, consulting, courses, or digital products directly to your audience. Not included in the dollar estimate.</p>
							</article>
							<article>
								<h3>DM monetization</h3>
								<p>Use automated DMs to move engaged followers into paid funnels, webinars, and premium content.</p>
							</article>
						</div>
					</div>
					<p class="comment-dm-disclaimer">Estimates are directional, not guaranteed income. Actual deals depend on content quality, audience trust, brand budget, and negotiation.</p>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq', 'money-calculator' ); ?>
		</div>
	</main>
</div>

<?php
get_footer();
