<?php
/**
 * Template for the Instagram Comment-to-DM Calculator.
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
					<span class="hero-badge-text">Instagram Comment-to-DM Calculator</span>
				</div>
				<h1 class="hero-title">Comment-to-DM Calculator</h1>
				<p class="hero-subtitle">Estimate the DMs, clicks, leads, and time your Instagram comment automation could generate each month.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="comment-dm-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">LIVE ESTIMATE</span>
						<h2 id="comment-dm-title">Map your comment-to-DM funnel</h2>
						<p>Adjust your baseline and conversion rates. Your monthly projection updates as you go.</p>
					</header>

					<div class="comment-dm-calculator" data-comment-dm-calculator>
						<section class="comment-dm-controls" aria-label="Calculator inputs">
							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Baseline numbers</h3>
									<p>Start with a typical month.</p>
								</div>
								<div class="comment-dm-baselines">
									<label class="comment-dm-number-field">
										<span>Avg. comments per post</span>
										<input type="number" min="0" step="1" value="50" inputmode="decimal" data-baseline="comments" aria-label="Average comments per post">
										<small>On posts with a keyword call to action</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Posts per month</span>
										<input type="number" min="0" step="1" value="12" inputmode="decimal" data-baseline="posts" aria-label="Posts per month">
										<small>Posts that promote a keyword</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Value per lead</span>
										<span class="comment-dm-currency-input"><span aria-hidden="true">$</span><input type="number" min="0" step="0.01" value="5" inputmode="decimal" data-baseline="lead-value" aria-label="Value per lead in US dollars"></span>
										<small>Estimated value of one lead</small>
									</label>
								</div>
							</div>

							<div class="comment-dm-control-group comment-dm-rate-group">
								<div class="comment-dm-group-heading">
									<h3>Conversion rates</h3>
									<p>Use your own data or start with these estimates.</p>
								</div>
								<div class="comment-dm-rates">
									<label class="comment-dm-rate-field">
										<span class="comment-dm-rate-label">Keyword trigger rate <output data-rate-value="trigger">60%</output></span>
										<span class="comment-dm-range-control"><input type="range" min="0" max="100" step="1" value="60" data-rate="trigger" aria-label="Keyword trigger rate"></span>
										<small>Comments that include the keyword</small>
									</label>
									<label class="comment-dm-rate-field">
										<span class="comment-dm-rate-label">DM open rate <output data-rate-value="open">80%</output></span>
										<span class="comment-dm-range-control"><input type="range" min="0" max="100" step="1" value="80" data-rate="open" aria-label="DM open rate"></span>
										<small>Recipients who open the message</small>
									</label>
									<label class="comment-dm-rate-field">
										<span class="comment-dm-rate-label">Link click rate <output data-rate-value="click">35%</output></span>
										<span class="comment-dm-range-control"><input type="range" min="0" max="100" step="1" value="35" data-rate="click" aria-label="Link click rate"></span>
										<small>Opened DMs that click the link</small>
									</label>
									<label class="comment-dm-rate-field">
										<span class="comment-dm-rate-label">Lead conversion <output data-rate-value="conversion">20%</output></span>
										<span class="comment-dm-range-control"><input type="range" min="0" max="100" step="1" value="20" data-rate="conversion" aria-label="Lead conversion rate"></span>
										<small>Clicks that become leads</small>
									</label>
								</div>
							</div>
							<button class="comment-dm-reset" type="button" data-reset-calculator>Reset to defaults</button>
						</section>

						<section class="comment-dm-results" aria-label="Estimated monthly results" aria-live="polite">
							<div class="comment-dm-results-top">
								<span class="comment-dm-eyebrow">MONTHLY PROJECTION</span>
								<p>Estimated value</p>
								<strong data-result="value">$100.80</strong>
								<small>Based on leads captured × value per lead</small>
							</div>
							<dl class="comment-dm-metrics">
								<div><dt>Total comments</dt><dd data-result="comments">600</dd></div>
								<div><dt>DMs sent</dt><dd data-result="dms">360</dd></div>
								<div><dt>DMs opened</dt><dd data-result="opened">288</dd></div>
								<div><dt>Links clicked</dt><dd data-result="clicks">101</dd></div>
								<div><dt>Leads captured</dt><dd data-result="leads">20</dd></div>
							</dl>
							<p class="comment-dm-time-saved">Manual replies would take about <strong data-result="hours">9 hours</strong> monthly <span>(1.5 minutes per triggered DM).</span></p>
						</section>
					</div>

					<div class="comment-dm-funnel" aria-label="Projected monthly funnel">
						<div class="comment-dm-funnel-heading"><span class="comment-dm-eyebrow">THE FUNNEL</span><h3>From comment to customer</h3></div>
						<ol>
							<li><span data-funnel="comments">600</span><small>Comments</small></li>
							<li><span data-funnel="dms">360</span><small>DMs sent</small></li>
							<li><span data-funnel="opened">288</span><small>Opened</small></li>
							<li><span data-funnel="clicks">101</span><small>Clicks</small></li>
							<li><span data-funnel="leads">20</span><small>Leads</small></li>
						</ol>
					</div>
					<p class="comment-dm-disclaimer">Estimates are directional, not guaranteed results. Actual performance depends on your audience, offer, and message.</p>
				</div>
		</section>

			<?php get_template_part( 'template-parts/compare-manual-vs-automation' ); ?>

			<?php get_template_part( 'template-parts/faq-comment-dm' ); ?>
		</div>
	</main>
</div>

<?php get_footer(); ?>
