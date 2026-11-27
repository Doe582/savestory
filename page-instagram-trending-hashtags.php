<?php
/**
 * Template Name: Instagram Trending Hashtags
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
					<span class="hero-badge-text">Trending Instagram Hashtags</span>
				</div>
				<h1 class="hero-title">Trending Instagram Hashtags by Niche</h1>
				<p class="hero-subtitle">A curated library by niche and reach tier. Click tags to build a set of up to 30, then copy it in one click. This is not a live Instagram ranking API.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container">
					<div class="ig-gen-board ig-gen-board-xl" data-trending>
						<header class="ig-gen-board-head">
							<span class="comment-dm-eyebrow">LIBRARY</span>
							<h2>Build your hashtag set</h2>
							<p>Pick a niche, filter by tier, and click tags to add them below.</p>
						</header>

						<div class="ig-trend-niches" data-niches></div>

						<div class="ig-trend-tiers" data-tiers>
							<button class="ig-trend-tier is-on" type="button" data-tier="all" aria-pressed="true">All tiers</button>
							<button class="ig-trend-tier" type="button" data-tier="broad" aria-pressed="false"><i class="is-broad"></i> Broad <span>— 1M+ posts</span></button>
							<button class="ig-trend-tier" type="button" data-tier="mid" aria-pressed="false"><i class="is-mid"></i> Mid <span>— 100K–1M</span></button>
							<button class="ig-trend-tier" type="button" data-tier="niche" aria-pressed="false"><i class="is-niche"></i> Niche <span>— under 100K</span></button>
						</div>

						<div class="ig-trend-cloud" data-tags></div>

						<section class="ig-trend-set">
							<div class="ig-trend-set-head">
								<h3>Your hashtag set</h3>
								<span><strong data-selected-count>0</strong> / 30 tags</span>
							</div>
							<p class="ig-trend-mix">
								Your mix:
								<strong class="is-broad" data-count-broad>0 broad</strong> ·
								<strong class="is-mid" data-count-mid>0 mid</strong> ·
								<strong class="is-niche" data-count-niche>0 niche</strong>
								<small>(recommended: 3–5 broad, 10–15 mid, 10–15 niche)</small>
							</p>
							<div class="ig-trend-selected" data-selected>
								<p class="ig-trend-empty">Click hashtags above to add them to your set.</p>
							</div>
							<div class="ig-trend-actions">
								<button class="ig-calc-submit ig-gen-submit" type="button" data-copy>
									<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
									<span data-copy-label>Copy all hashtags</span>
								</button>
								<button class="ig-calc-secondary" type="button" data-clear>Clear set</button>
							</div>
						</section>
					</div>
					<p class="comment-dm-disclaimer">These lists are curated starting points. Instagram does not publish an official “trending hashtags” API for this tool.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'trending-hashtags' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
