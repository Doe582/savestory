<?php
/**
 * Template Name: Instagram Growth Tips Generator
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
					<span class="hero-badge-text">Instagram Growth Tips Generator</span>
				</div>
				<h1 class="hero-title">Instagram Growth Tips Generator</h1>
				<p class="hero-subtitle">Tell us your niche, account size, and the thing that’s stuck. Get seven ranked tips with the reason each one matters.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container">
					<div class="ig-gen-board ig-gen-board-wide" data-growth-gen>
						<header class="ig-gen-board-head">
							<span class="comment-dm-eyebrow">GROWTH</span>
							<h2>Build your growth plan</h2>
							<p>Answer three questions, get a prioritized 7-tip plan with the reasoning behind each tip.</p>
						</header>

						<div class="ig-gen-fields ig-gen-fields-2">
							<label class="ig-gen-field">
								<span>Your niche</span>
								<select data-field="niche"></select>
							</label>
							<label class="ig-gen-field">
								<span>Your biggest struggle</span>
								<select data-field="struggle">
									<option value="reach">Low reach</option>
									<option value="engagement">Low engagement</option>
									<option value="converting" selected>Followers don’t convert to customers</option>
									<option value="time">No time for content</option>
									<option value="consistency">Inconsistency</option>
									<option value="stories">Low story views</option>
								</select>
							</label>
						</div>

						<p class="ig-gen-chip-label">Account size</p>
						<div class="ig-gen-chips ig-gen-chips-4" data-size-chips>
							<button class="ig-gen-chip" type="button" data-size="s0" aria-pressed="false">0 – 1K</button>
							<button class="ig-gen-chip" type="button" data-size="s1" aria-pressed="false">1K – 10K</button>
							<button class="ig-gen-chip is-on" type="button" data-size="s2" aria-pressed="true">10K – 100K</button>
							<button class="ig-gen-chip" type="button" data-size="s3" aria-pressed="false">100K+</button>
						</div>

						<button class="ig-calc-submit ig-gen-submit" type="button" data-generate>
							<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
							<span>Generate my 7-tip plan</span>
						</button>

						<section class="ig-gen-results" data-results hidden>
							<div class="ig-gen-toolbar">
								<h3>Your action plan</h3>
								<div class="ig-gen-toolbar-actions">
									<button class="ig-gen-ghost" type="button" data-generate-again>Regenerate</button>
									<button class="ig-gen-ghost" type="button" data-copy-all>Copy plan</button>
								</div>
							</div>
							<div class="ig-gen-pills" data-pills></div>
							<div class="ig-tip-list" data-output></div>
						</section>
					</div>
					<p class="comment-dm-disclaimer">These are strategy prompts, not guaranteed growth. Apply one or two this week instead of all seven.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'growth-tips-generator' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
