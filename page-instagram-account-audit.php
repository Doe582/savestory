<?php
/**
 * Template Name: Instagram Account Audit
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
					<span class="hero-badge-text">Instagram Account Audit</span>
				</div>
				<h1 class="hero-title">Instagram Account Audit</h1>
				<p class="hero-subtitle">Score your account 0–100 using engagement, growth, profile optimization, and content mix — based on numbers you enter plus a short checklist. No login.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="audit-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">ACCOUNT HEALTH</span>
						<h2 id="audit-title">Stats &amp; checklist</h2>
						<p>Enter recent averages and tick what is already true for your profile. The action list is ordered by impact.</p>
					</header>

					<div class="comment-dm-calculator ig-emv-layout ig-audit-layout" data-audit>
						<section class="comment-dm-controls" aria-label="Audit inputs">
							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Account metrics</h3>
									<p>Use Insights averages where you can.</p>
								</div>
								<div class="comment-dm-baselines ig-calc-2col">
									<label class="comment-dm-number-field"><span>Followers</span><input type="number" min="0" value="8500" inputmode="numeric" data-field="followers" aria-label="Followers"></label>
									<label class="comment-dm-number-field"><span>Following</span><input type="number" min="0" value="300" inputmode="numeric" data-field="following" aria-label="Following"></label>
									<label class="comment-dm-number-field"><span>Posts</span><input type="number" min="0" value="240" inputmode="numeric" data-field="posts" aria-label="Posts"></label>
									<label class="comment-dm-number-field"><span>Avg likes</span><input type="number" min="0" value="210" inputmode="numeric" data-field="likes" aria-label="Average likes"></label>
									<label class="comment-dm-number-field"><span>Avg comments</span><input type="number" min="0" value="18" inputmode="numeric" data-field="comments" aria-label="Average comments"></label>
									<label class="comment-dm-number-field"><span>Avg Reel views</span><input type="number" min="0" value="3200" inputmode="numeric" data-field="views" aria-label="Average Reel views"></label>
									<label class="comment-dm-number-field ig-audit-freq">
										<span>Posting frequency</span>
										<select data-field="freq" aria-label="Posting frequency">
											<option value="daily">Daily</option>
											<option value="46" selected>4–6 times / week</option>
											<option value="23">2–3 times / week</option>
											<option value="weekly">Weekly</option>
											<option value="monthly">Monthly</option>
											<option value="rarely">Rarely</option>
										</select>
									</label>
								</div>
							</div>
							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Profile &amp; content checklist</h3>
									<p>Tick what is already true.</p>
								</div>
								<div class="ig-calc-choice-grid">
									<button class="ig-calc-choice is-on" type="button" data-check="bioCta" aria-pressed="true"><span class="ig-calc-check" aria-hidden="true"></span><span><strong>Bio has a clear call-to-action</strong></span></button>
									<button class="ig-calc-choice is-on" type="button" data-check="linkBio" aria-pressed="true"><span class="ig-calc-check" aria-hidden="true"></span><span><strong>Link in bio</strong></span></button>
									<button class="ig-calc-choice" type="button" data-check="keywordName" aria-pressed="false"><span class="ig-calc-check" aria-hidden="true"></span><span><strong>Keyword-rich name field</strong></span></button>
									<button class="ig-calc-choice is-on" type="button" data-check="highlights" aria-pressed="true"><span class="ig-calc-check" aria-hidden="true"></span><span><strong>Story highlights set up</strong></span></button>
									<button class="ig-calc-choice is-on" type="button" data-check="reelsWeekly" aria-pressed="true"><span class="ig-calc-check" aria-hidden="true"></span><span><strong>Posts reels at least weekly</strong></span></button>
									<button class="ig-calc-choice" type="button" data-check="storiesDaily" aria-pressed="false"><span class="ig-calc-check" aria-hidden="true"></span><span><strong>Uses stories daily</strong></span></button>
									<button class="ig-calc-choice is-on" type="button" data-check="replies" aria-pressed="true"><span class="ig-calc-check" aria-hidden="true"></span><span><strong>Replies to comments</strong></span></button>
									<button class="ig-calc-choice is-on" type="button" data-check="visualStyle" aria-pressed="true"><span class="ig-calc-check" aria-hidden="true"></span><span><strong>Consistent visual style</strong></span></button>
								</div>
							</div>
							<button class="ig-calc-submit" type="button" data-calculate>
								<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<circle cx="11" cy="11" r="8"></circle>
									<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
								</svg>
								<span data-calculate-label>Run audit</span>
								<svg class="ig-calc-submit-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M5 12h14"></path>
									<path d="M13 6l6 6-6 6"></path>
								</svg>
							</button>
						</section>

						<section class="comment-dm-results" data-results aria-live="polite">
							<div class="comment-dm-results-top">
								<span class="comment-dm-eyebrow">OVERALL SCORE</span>
								<p data-result="grade"></p>
								<strong data-result="score">0</strong>
								<small data-result="summary"></small>
							</div>
							<dl class="comment-dm-metrics">
								<div><dt>Engagement</dt><dd data-result="eng">0</dd></div>
								<div><dt>Growth</dt><dd data-result="growth">0</dd></div>
								<div><dt>Profile</dt><dd data-result="profile">0</dd></div>
								<div><dt>Content</dt><dd data-result="content">0</dd></div>
							</dl>
							<div class="ig-audit-actions" data-actions></div>
						</section>
					</div>
					<p class="comment-dm-disclaimer">This is a heuristic based on your inputs and industry benchmarks — not an official Instagram ranking. Re-run monthly.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'account-audit' ); ?>
		</div>
	</main>
</div>

<?php
get_footer();
