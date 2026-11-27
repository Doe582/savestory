<?php
/**
 * Template Name: Instagram Hashtag Generator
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
					<span class="hero-badge-text">Instagram Hashtag Generator</span>
				</div>
				<h1 class="hero-title">Instagram Hashtag Generator</h1>
				<p class="hero-subtitle">Generate optimized hashtag sets for every post — curated by popularity tier: massive, popular, niche, and micro.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container">
					<div class="ig-gen-board ig-gen-board-wide" data-hashtag-gen>
						<header class="ig-gen-board-head">
							<span class="comment-dm-eyebrow">HASHTAGS</span>
							<h2>Generate your hashtags</h2>
							<p>Select your niche and how many tags you want. About 30% massive, 40% popular, 20% niche, 10% micro.</p>
						</header>

						<p class="ig-gen-chip-label">Choose your niche</p>
						<div class="ig-gen-chips ig-gen-chips-4" data-niche-chips>
							<button class="ig-gen-chip is-on" type="button" data-niche="fitness" aria-pressed="true">🏋️ Fitness</button>
							<button class="ig-gen-chip" type="button" data-niche="food" aria-pressed="false">🍕 Food</button>
							<button class="ig-gen-chip" type="button" data-niche="travel" aria-pressed="false">✈️ Travel</button>
							<button class="ig-gen-chip" type="button" data-niche="fashion" aria-pressed="false">👗 Fashion</button>
							<button class="ig-gen-chip" type="button" data-niche="photography" aria-pressed="false">📷 Photography</button>
							<button class="ig-gen-chip" type="button" data-niche="beauty" aria-pressed="false">💄 Beauty</button>
							<button class="ig-gen-chip" type="button" data-niche="business" aria-pressed="false">💼 Business</button>
							<button class="ig-gen-chip" type="button" data-niche="art" aria-pressed="false">🎨 Art &amp; design</button>
							<button class="ig-gen-chip" type="button" data-niche="music" aria-pressed="false">🎵 Music</button>
							<button class="ig-gen-chip" type="button" data-niche="tech" aria-pressed="false">💻 Technology</button>
							<button class="ig-gen-chip" type="button" data-niche="pets" aria-pressed="false">🐕 Pets</button>
							<button class="ig-gen-chip" type="button" data-niche="wellness" aria-pressed="false">🧘 Wellness</button>
						</div>

						<p class="ig-gen-chip-label">Number of hashtags</p>
						<div class="ig-hash-counts" data-count-chips>
							<button class="ig-hash-count" type="button" data-count="10" aria-pressed="false">10</button>
							<button class="ig-hash-count is-on" type="button" data-count="15" aria-pressed="true">15</button>
							<button class="ig-hash-count" type="button" data-count="20" aria-pressed="false">20</button>
							<button class="ig-hash-count" type="button" data-count="30" aria-pressed="false">30</button>
						</div>
						<p class="ig-hash-note">Instagram allows up to 30 per post</p>

						<button class="ig-calc-submit ig-gen-submit" type="button" data-generate>
							<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="9" x2="20" y2="9"></line><line x1="4" y1="15" x2="20" y2="15"></line><line x1="10" y1="3" x2="8" y2="21"></line><line x1="16" y1="3" x2="14" y2="21"></line></svg>
							<span>Generate hashtags</span>
						</button>

						<section class="ig-gen-results" data-results hidden>
							<div class="ig-gen-toolbar">
								<h3>Your hashtag set</h3>
								<span class="ig-gen-pills"><span data-count-label>0 tags</span></span>
							</div>
							<div class="ig-hash-all">
								<p data-all-tags></p>
								<button class="ig-caption-copy" type="button" data-copy>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
									<span>Copy all</span>
								</button>
							</div>
							<div class="ig-hash-tiers" data-output></div>
						</section>
					</div>

					<section class="ig-hash-strategy" aria-labelledby="hash-strategy-title">
						<span class="comment-dm-eyebrow">STRATEGY</span>
						<h3 id="hash-strategy-title">Hashtag strategy tips</h3>
						<div class="ig-hash-strategy-list">
							<article>
								<strong>Use all tiers</strong>
								<p>Mix massive (5M+), popular (500K–5M), niche (50K–500K), and micro (under 50K) so you can rank in both huge and specific searches.</p>
							</article>
							<article>
								<strong>Rotate your hashtags</strong>
								<p>Don’t paste the same 30 every time. Change most of the set between posts and keep only a few core niche tags.</p>
							</article>
							<article>
								<strong>Be specific first</strong>
								<p>Start with tags that match this post, then your niche, then a couple of high-volume tags.</p>
							</article>
							<article>
								<strong>Add location tags</strong>
								<p>Include 2–3 place tags on top of the generated set. Local tags are underused and help discovery nearby.</p>
							</article>
							<article>
								<strong>Track what works</strong>
								<p>Check Insights weekly. Keep sets that bring non-follower reach and drop tags that never deliver.</p>
							</article>
						</div>
					</section>

					<p class="comment-dm-disclaimer">Hashtag reach changes over time. Skip banned or spammy tags, and don’t paste the same 30 on every post.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'hashtag-generator' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
