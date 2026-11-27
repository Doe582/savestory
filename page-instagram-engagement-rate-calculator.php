<?php
/**
 * Template Name: Instagram Engagement Rate Calculator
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
					<span class="hero-badge-text">Instagram Engagement Rate Calculator</span>
				</div>
				<h1 class="hero-title">Instagram Engagement Rate Calculator</h1>
				<p class="hero-subtitle">Calculate your Instagram engagement rate in seconds. Compare it against industry benchmarks and learn what's holding you back.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="eng-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">LIVE ESTIMATE</span>
						<h2 id="eng-title">Your Instagram Engagement Stats</h2>
						<p>Enter your Instagram account numbers to calculate your engagement rate.</p>
					</header>

					<div class="comment-dm-calculator" data-eng-calculator>
						<section class="comment-dm-controls" aria-label="Calculator inputs">
							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Account numbers</h3>
								</div>
								<div class="comment-dm-baselines">
									<label class="comment-dm-number-field">
										<span>Total followers</span>
										<input type="number" min="1" step="1" value="500" inputmode="numeric" data-input="followers" aria-label="Total followers">
										<small>Your current follower count</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Posts per month</span>
										<input type="number" min="1" step="1" value="30" inputmode="numeric" data-input="posts" aria-label="Posts per month">
										<small>Posts you publish each month</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Avg likes per post</span>
										<input type="number" min="0" step="1" value="150" inputmode="numeric" data-input="likes" aria-label="Avg likes per post">
										<small>Average likes on recent posts</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Avg comments per post</span>
										<input type="number" min="0" step="1" value="120" inputmode="numeric" data-input="comments" aria-label="Avg comments per post">
										<small>Average comments on recent posts</small>
									</label>
								</div>
							</div>
							<p id="eng-error" style="color: #ef4444; font-size: 14px; margin-top: 15px; display: none;"></p>
						</section>

						<section class="comment-dm-results" aria-label="Engagement results" aria-live="polite">
							<div class="comment-dm-results-top" style="padding-bottom: 24px;">
								<span class="comment-dm-eyebrow">YOUR RESULT</span>
								<p>Engagement rate</p>
								<strong data-result="rate">0.00%</strong>
								<small>By followers</small>
								<div style="margin-top: 10px;">
									<span id="eng-status" style="display: inline-block; padding: 4px 12px; border-radius: 99px; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;"></span>
								</div>
							</div>
							<dl class="comment-dm-metrics" style="gap: 15px;">
								<div><dt>Total engagements</dt><dd data-result="avg-engagements">0</dd></div>
								<div><dt>Avg likes</dt><dd data-result="avg-likes">0</dd></div>
								<div><dt>Avg comments</dt><dd data-result="avg-comments">0</dd></div>
								<div><dt>Eng. per 1K fans</dt><dd data-result="eng-per-1000">0</dd></div>
							</dl>
							</dl>
						</section>
					</div>

					<!-- Moved Scale Section -->
					<div style="margin-top: 40px; max-width: 1024px; margin-left: auto; margin-right: auto; padding: 0 15px;">
						<div style="margin-bottom: 20px; text-align: left;">
							<span class="comment-dm-eyebrow" style="font-size: 11px;">SCALE</span>
							<h3 style="font-family: var(--wp--preset--font-family--manrope); font-size: 20px; font-weight: 700; color: #000; margin: 0;">Where you stand</h3>
						</div>
						<div style="position: relative; background: #ffffff; border: 1px solid var(--border-color, #e2e8f0); border-radius: 16px; padding: 32px 24px 20px 24px;">
							<div style="display: flex; justify-content: space-between; padding: 0 4px; margin-bottom: 8px; font-family: 'Public Sans', sans-serif; font-size: 11px; font-weight: 700; color: #94a3b8;">
								<span>0%</span>
								<span>1%</span>
								<span>3%</span>
								<span>6%</span>
								<span>10%+</span>
							</div>
							<div style="position: relative; display: flex; height: 36px; width: 100%; overflow: hidden; border-radius: 9999px; border: 1px solid #ede9fe; background: #fff;">
								<div style="display: flex; width: 20%; align-items: center; justify-content: center; background: #fce7f3; font-size: 10px; font-weight: 700; color: #be185d;">Poor</div>
								<div style="display: flex; width: 20%; align-items: center; justify-content: center; background: #fae8ff; font-size: 10px; font-weight: 700; color: #a21caf;">Below</div>
								<div style="display: flex; width: 20%; align-items: center; justify-content: center; background: #e9d5ff; font-size: 10px; font-weight: 700; color: #6b21a8;">Avg</div>
								<div style="display: flex; width: 20%; align-items: center; justify-content: center; background: #a78bfa; font-size: 10px; font-weight: 700; color: #fff;">Good</div>
								<div style="display: flex; width: 20%; align-items: center; justify-content: center; background: #7c3aed; font-size: 10px; font-weight: 700; color: #fff;">Great</div>
								<div id="scale-marker" style="position: absolute; top: 0; z-index: 10; margin-top: -30px; display: flex; flex-direction: column; align-items: center; transition: all 0.7s ease-out; left: calc(0% - 15px);">
									<span style="border-radius: 4px; background: #1e293b; padding: 3px 10px; font-size: 11px; font-weight: 700; color: #fff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">YOU</span>
									<span style="margin-top: -5px; font-size: 11px; color: #1e293b;">▼</span>
								</div>
							</div>
						</div>
					</div>

				</div>
			</section>

			<!-- Benchmarks Section -->
			<section class="compare-automation-section">
				<div class="compare-automation-container">
					<header class="compare-automation-header">
						<span class="compare-eyebrow">BENCHMARKS</span>
						<h2 class="compare-title">By account size</h2>
					</header>
					
					<div class="compare-table-wrapper">
						<table class="compare-table" id="benchmark-table">
							<thead>
								<tr>
									<th>SIZE</th>
									<th>AVG</th>
									<th>GOOD</th>
									<th class="highlight-col">BEST</th>
								</tr>
							</thead>
							<tbody>
								<tr data-size="under-1k">
									<td><strong>Under 1K</strong></td>
									<td>2.78%</td>
									<td>5%</td>
									<td class="highlight-col">8%</td>
								</tr>
								<tr data-size="1k-10k">
									<td><strong>1K - 10K</strong></td>
									<td>1.63%</td>
									<td>3%</td>
									<td class="highlight-col">6%</td>
								</tr>
								<tr data-size="10k-100k">
									<td><strong>10K - 100K</strong></td>
									<td>0.89%</td>
									<td>1.5%</td>
									<td class="highlight-col">3%</td>
								</tr>
								<tr data-size="100k-1m">
									<td><strong>100K - 1M</strong></td>
									<td>0.41%</td>
									<td>1%</td>
									<td class="highlight-col">2%</td>
								</tr>
								<tr data-size="1m-plus">
									<td><strong>1M+</strong></td>
									<td>0.17%</td>
									<td>0.5%</td>
									<td class="highlight-col">1%</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</section>

			<!-- Tips / Next Steps -->
			<section class="compare-automation-section" style="padding: 60px 0;">
				<div class="compare-automation-container">
					<header class="compare-automation-header" style="text-align: center; max-width: 100%;">
						<span class="compare-eyebrow">NEXT STEPS</span>
						<h2 class="compare-title">How to improve your engagement rate</h2>
					</header>
					
					<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; max-width: 1024px; margin: 40px auto 0;">
						<div style="background: #ffffff; border: 1px solid var(--border-color, #e2e8f0); border-radius: 16px; padding: 24px;">
							<svg style="margin-bottom: 12px; color: #7c3aed;" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path></svg>
							<h3 style="font-family: 'Public Sans', sans-serif; font-size: 16px; font-weight: 600; color: #1e293b; margin: 0 0 8px;">You're in the top tier</h3>
							<p style="font-family: 'Public Sans', sans-serif; font-size: 14px; color: #4B5162; line-height: 1.6; margin: 0;">Your engagement is excellent. Brands love accounts like yours for partnerships.</p>
						</div>
						<div style="background: #ffffff; border: 1px solid var(--border-color, #e2e8f0); border-radius: 16px; padding: 24px;">
							<svg style="margin-bottom: 12px; color: #7c3aed;" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
							<h3 style="font-family: 'Public Sans', sans-serif; font-size: 16px; font-weight: 600; color: #1e293b; margin: 0 0 8px;">Monetize engagement</h3>
							<p style="font-family: 'Public Sans', sans-serif; font-size: 14px; color: #4B5162; line-height: 1.6; margin: 0;">With this rate, you can attract premium brand deals. Consider using InstantDM to handle inquiries.</p>
						</div>
						<div style="background: #ffffff; border: 1px solid var(--border-color, #e2e8f0); border-radius: 16px; padding: 24px;">
							<svg style="margin-bottom: 12px; color: #7c3aed;" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
							<h3 style="font-family: 'Public Sans', sans-serif; font-size: 16px; font-weight: 600; color: #1e293b; margin: 0 0 8px;">Stay consistent</h3>
							<p style="font-family: 'Public Sans', sans-serif; font-size: 14px; color: #4B5162; line-height: 1.6; margin: 0;">Keep your posting schedule, content quality, and community interaction at the same level.</p>
						</div>
					</div>
				</div>
			</section>

			<!-- Educational Section -->
			<section class="compare-automation-section" style="padding: 60px 0;">
				<div class="compare-automation-container">
					<header class="compare-automation-header" style="text-align: center; max-width: 100%; margin-bottom: 40px;">
						<h2 class="compare-title">How to calculate Instagram engagement rate</h2>
					</header>
					
					<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; max-width: 900px; margin: 0 auto;">
						<div style="background: #ffffff; border: 1px solid var(--border-color, #e2e8f0); border-radius: 16px; padding: 24px;">
							<h3 style="font-family: 'Public Sans', sans-serif; font-size: 18px; font-weight: 600; color: #1e293b; margin: 0 0 16px;">The formula</h3>
							<p style="font-family: 'Public Sans', sans-serif; font-size: 14px; color: #4B5162; line-height: 1.6; margin: 0 0 24px;">
								Average Engagements = (Avg Likes + Avg Comments)<br><br>
								Engagement Rate = (Average Engagements ÷ Followers) × 100
							</p>
							<div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; font-family: monospace; font-size: 13px; color: #334155; line-height: 1.5;">
								Example: 150 likes + 120 comments = 270<br>
								270 ÷ 500 followers × 100 = 54%
							</div>
						</div>
						<div style="background: #ffffff; border: 1px solid var(--border-color, #e2e8f0); border-radius: 16px; padding: 24px;">
							<h3 style="font-family: 'Public Sans', sans-serif; font-size: 18px; font-weight: 600; color: #1e293b; margin: 0 0 12px;">What's a good ER?</h3>
							<p style="font-family: 'Public Sans', sans-serif; font-size: 14px; color: #4B5162; line-height: 1.6; margin: 0 0 24px;">
								Engagement rates vary wildly by audience size, niche, and content type. Micro-influencers usually have higher rates (3-6%) than massive accounts (1-2%).
							</p>
							<h3 style="font-family: 'Public Sans', sans-serif; font-size: 18px; font-weight: 600; color: #1e293b; margin: 0 0 12px;">Why it matters</h3>
							<p style="font-family: 'Public Sans', sans-serif; font-size: 14px; color: #4B5162; line-height: 1.6; margin: 0;">
								It proves to algorithms and brand partners that your audience actually cares about your content, rather than just scrolling past it.
							</p>
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq-engagement-rate' ); ?>
		</div>
	</main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calc = document.querySelector('[data-eng-calculator]');
    if (!calc) return;

    const inputs = {
        followers: calc.querySelector('[data-input="followers"]'),
        posts: calc.querySelector('[data-input="posts"]'),
        likes: calc.querySelector('[data-input="likes"]'),
        comments: calc.querySelector('[data-input="comments"]')
    };

    const results = {
        rate: calc.querySelector('[data-result="rate"]'),
        avgEngagements: calc.querySelector('[data-result="avg-engagements"]'),
        avgLikes: calc.querySelector('[data-result="avg-likes"]'),
        avgComments: calc.querySelector('[data-result="avg-comments"]'),
        engPer1000: calc.querySelector('[data-result="eng-per-1000"]'),
        statusBadge: document.getElementById('eng-status'),
        errorMsg: document.getElementById('eng-error')
    };

    const engagementScale = [
      { label: "POOR", min: 0, max: 1, color: "color: #db2777; background-color: #fdf2f8; border: 1px solid #fbcfe8;" },
      { label: "BELOW AVG", min: 1, max: 3, color: "color: #a21caf; background-color: #fae8ff; border: 1px solid #f5d0fe;" },
      { label: "AVERAGE", min: 3, max: 6, color: "color: #6b21a8; background-color: #e9d5ff; border: 1px solid #d8b4fe;" },
      { label: "GOOD", min: 6, max: 10, color: "color: #ffffff; background-color: #a78bfa; border: 1px solid #8b5cf6;" },
      { label: "GREAT", min: 10, max: 100, color: "color: #ffffff; background-color: #7c3aed; border: 1px solid #6d28d9;" }
    ];

    function getStatus(rate) {
      for (const range of engagementScale) {
        if (rate < range.max) return range;
      }
      return engagementScale[engagementScale.length - 1];
    }

    function formatNum(num) {
        return new Intl.NumberFormat("en-US", { maximumFractionDigits: 1 }).format(num);
    }

    function calculate() {
        const f = parseFloat(inputs.followers.value);
        const p = parseFloat(inputs.posts.value);
        const l = parseFloat(inputs.likes.value);
        const c = parseFloat(inputs.comments.value);

        results.errorMsg.style.display = 'none';

        if (isNaN(f) || isNaN(p) || isNaN(l) || isNaN(c) || f <= 0 || p <= 0 || l < 0 || c < 0) {
            results.errorMsg.textContent = "Please fill in all fields with valid numbers (followers & posts > 0).";
            results.errorMsg.style.display = 'block';
            return;
        }

        const averageEngagements = l + c;
        const rate = (averageEngagements / f) * 100;
        const engPer1000 = (averageEngagements / f) * 1000;

        results.rate.textContent = rate.toFixed(2) + '%';
        results.avgEngagements.textContent = formatNum(averageEngagements);
        results.avgLikes.textContent = formatNum(l);
        results.avgComments.textContent = formatNum(c);
        results.engPer1000.textContent = formatNum(engPer1000);

        const statusObj = getStatus(rate);
        results.statusBadge.textContent = statusObj.label;
        results.statusBadge.style.cssText = "display: inline-block; padding: 4px 12px; border-radius: 99px; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; " + statusObj.color;

        // Move scale marker
        const scaleMarker = document.getElementById('scale-marker');
        if (scaleMarker) {
            let pos = (rate / 15) * 100;
            if (pos > 95) pos = 95;
            scaleMarker.style.left = `calc(${pos}% - 15px)`;
        }

        // Highlight active benchmark row
        const rows = document.querySelectorAll('#benchmark-table tbody tr');
        rows.forEach(r => {
            r.style.backgroundColor = '';
            r.style.fontWeight = 'normal';
        });

        let activeRowIndex = -1;
        if (f < 1000) activeRowIndex = 0;
        else if (f >= 1000 && f < 10000) activeRowIndex = 1;
        else if (f >= 10000 && f < 100000) activeRowIndex = 2;
        else if (f >= 100000 && f < 1000000) activeRowIndex = 3;
        else if (f >= 1000000) activeRowIndex = 4;

        if (activeRowIndex >= 0) {
            const activeRow = rows[activeRowIndex];
            activeRow.style.backgroundColor = '#f1f5f9';
            activeRow.style.fontWeight = 'bold';
        }

        if (fromUser && rate > 0) {
            clearTimeout(engTrackTimer);
            engTrackTimer = setTimeout(function () {
                if (window.bfTrackSuccess) {
                    window.bfTrackSuccess('instagram-engagement-rate-calculator', 'eng_' + f + '_' + p + '_' + l + '_' + c);
                }
            }, 1000);
        }
    }

    let engTrackTimer = 0;

    Object.values(inputs).forEach(input => {
        if(input) input.addEventListener('input', function () { calculate(true); });
    });

    calculate(false);
});
</script>

<?php get_footer(); ?>
