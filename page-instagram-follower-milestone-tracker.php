<?php
/**
 * Template Name: Instagram Follower Milestone Tracker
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
					<span class="hero-badge-text">Instagram Follower Milestone Tracker</span>
				</div>
				<h1 class="hero-title">Follower Milestone Tracker</h1>
				<p class="hero-subtitle">Log your follower count over time, watch the trend on a live chart, and see the projected date you’ll hit 1K, 10K, 100K and beyond. Everything stays in your browser.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="tracker-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">GROWTH LOG</span>
						<h2 id="tracker-title">Your growth log</h2>
						<p>Add an entry whenever you check your follower count. Weekly is plenty. Log on a consistent day — this tool does the math for you.</p>
					</header>

					<div class="ig-tracker" data-tracker>
						<div class="ig-tracker-form" data-add-form>
							<div class="ig-tracker-form-row">
								<label class="comment-dm-number-field">
									<span>Date</span>
									<input type="date" data-field="date" aria-label="Date">
								</label>
								<label class="comment-dm-number-field">
									<span>Follower count</span>
									<input type="number" min="0" data-field="count" placeholder="e.g. 8460" inputmode="numeric" aria-label="Follower count">
								</label>
								<button class="ig-calc-submit" type="button" data-add>
									<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<line x1="12" y1="5" x2="12" y2="19"></line>
										<line x1="5" y1="12" x2="19" y2="12"></line>
									</svg>
									<span>Add entry</span>
								</button>
							</div>
							<p class="ig-tracker-flash" data-msg hidden></p>
						</div>

						<div class="ig-tracker-empty" data-empty>
							<span class="comment-dm-eyebrow">NO ENTRIES YET</span>
							<p>Start tracking above, or load sample data to see the chart and projections.</p>
							<button class="ig-calc-secondary" type="button" data-sample>Load sample data</button>
						</div>

						<section class="ig-tracker-insights" data-insights hidden>
							<div class="ig-tracker-section-head">
								<span class="comment-dm-eyebrow">PROGRESS</span>
								<h3>Next milestone</h3>
							</div>
							<div class="ig-tracker-progress-card">
								<div class="ig-tracker-progress-meta">
									<span>Toward next goal</span>
									<strong data-result="progress-label">—</strong>
								</div>
								<div class="ig-calc-progress"><span data-progress style="width:0%"></span></div>
								<p data-result="caption"></p>
							</div>
							<div class="ig-tracker-stats">
								<article><span>Current followers</span><strong data-result="current">—</strong></article>
								<article><span>Total growth</span><strong data-result="growth">—</strong></article>
								<article><span>Avg / day</span><strong data-result="per-day">—</strong></article>
								<article><span>Avg / month</span><strong data-result="per-month">—</strong></article>
								<article><span>Days tracked</span><strong data-result="days">—</strong></article>
								<article class="is-accent"><span>Projected milestone</span><strong data-result="proj">—</strong></article>
							</div>
						</section>

						<section class="ig-tracker-chart-card" data-chart-wrap hidden>
							<h3>Growth chart</h3>
							<div class="ig-tracker-chart">
								<svg data-chart viewBox="0 0 720 260" preserveAspectRatio="none" role="img" aria-label="Follower growth chart"></svg>
								<div class="ig-tracker-tooltip" data-chart-tip hidden></div>
							</div>
						</section>

						<section class="ig-tracker-history" data-history hidden>
							<h3>Entry history</h3>
							<div class="ig-tracker-table-wrap">
								<div class="ig-tracker-table-head">
									<span class="is-date">Date</span>
									<span class="is-num">Followers</span>
									<span class="is-num is-change">Change</span>
									<span class="is-actions">Actions</span>
								</div>
								<div class="ig-tracker-table-body" data-log></div>
							</div>
						</section>

						<div class="ig-tracker-io" data-io hidden>
							<div class="ig-tracker-io-card">
								<h4>Export data</h4>
								<p>Copy your full log as CSV for a spreadsheet backup.</p>
								<button class="ig-calc-submit" type="button" data-export>
									<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
									<span data-export-label>Copy as CSV</span>
								</button>
							</div>
							<div class="ig-tracker-io-card">
								<h4>Import data</h4>
								<p>Paste CSV rows (one date,followers pair per line).</p>
								<textarea data-field="csv" rows="3" placeholder="date,followers&#10;2024-07-01,5200&#10;2024-07-08,5350"></textarea>
								<button class="ig-calc-submit" type="button" data-import>
									<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
									<span data-import-label>Import CSV</span>
								</button>
							</div>
						</div>
						<div class="ig-tracker-clear-wrap" data-clear-wrap hidden>
							<button class="ig-tracker-clear" type="button" data-clear>Clear all data</button>
						</div>
					</div>
					<p class="comment-dm-disclaimer">Entries are stored only in this browser’s local storage. Nothing is sent to our servers.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'follower-milestone-tracker' ); ?>
		</div>
	</main>
</div>

<?php
get_footer();
