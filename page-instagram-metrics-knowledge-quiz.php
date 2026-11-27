<?php
/**
 * Template Name: Instagram Metrics Knowledge Quiz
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
					<span class="hero-badge-text">Instagram Metrics Knowledge Quiz</span>
				</div>
				<h1 class="hero-title">Instagram Metrics Quiz</h1>
				<p class="hero-subtitle">12 questions, instant explanations, and an honest verdict at the end. Most creators guess their way through analytics. Find out if you actually know what the numbers mean.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="quiz-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading ig-quiz-intro">
						<span class="comment-dm-eyebrow">ANALYTICS QUIZ</span>
						<h2 id="quiz-title">Reach vs impressions is the most missed concept</h2>
						<p>Reach counts unique accounts; impressions count every display (including repeats). Eleven more questions like that below.</p>
					</header>

					<div class="ig-quiz-workspace" data-quiz>
						<article class="ig-quiz-card" data-quiz-card>
							<div class="ig-quiz-meta">
								<span data-q-meta>Question 1 of 12</span>
								<span data-q-score>Score: 0</span>
							</div>
							<div class="ig-calc-progress" aria-hidden="true"><span data-q-progress style="width:0%"></span></div>
							<h3 class="ig-quiz-question" data-q-text></h3>
							<div class="ig-quiz-options" data-q-options></div>
							<div class="ig-quiz-explain" data-q-explain hidden>
								<p class="ig-quiz-verdict" data-q-verdict></p>
								<p data-q-explain-text></p>
							</div>
							<button class="ig-calc-submit" type="button" data-q-next hidden>
								<span data-q-next-label>Next question</span>
								<svg class="ig-calc-submit-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M5 12h14"></path>
									<path d="M13 6l6 6-6 6"></path>
								</svg>
							</button>
						</article>

						<article class="ig-quiz-results" data-quiz-results hidden>
							<span class="comment-dm-eyebrow">FINAL SCORE</span>
							<p class="ig-quiz-scoreline"><strong data-r-score>0</strong><span> / 12</span></p>
							<h3 data-r-tier></h3>
							<p data-r-text></p>
							<div class="ig-quiz-actions">
								<button class="ig-calc-secondary" type="button" data-retake>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
									Retake quiz
								</button>
								<button class="ig-calc-submit" type="button" data-share>
									<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
									Share score
								</button>
							</div>
							<p class="ig-quiz-share-status" data-share-status hidden></p>
						</article>

						<section class="ig-quiz-review" data-quiz-review hidden>
							<header class="ig-quiz-review-heading">
								<span class="comment-dm-eyebrow">REVIEW</span>
								<h3>Your answers</h3>
							</header>
							<div class="ig-quiz-review-list" data-review-list></div>
						</section>
					</div>

					<section class="ig-quiz-learn" aria-labelledby="quiz-learn-title">
						<span class="comment-dm-eyebrow">WHY IT MATTERS</span>
						<h3 id="quiz-learn-title">Why take an Instagram analytics quiz?</h3>
						<p>Instagram gives every professional account a wall of numbers — they only help if you know which ones predict growth and which ones just flatter you.</p>
						<div class="ig-quiz-learn-grid">
							<article>
								<h4>Vanity vs signal</h4>
								<p>Follower count and total likes are the least predictive. Reach quality, saves, shares, and retention tell you whether distribution will continue.</p>
							</article>
							<article>
								<h4>The algorithm is knowable</h4>
								<p>Instagram publishes real ranking info — multiple systems, not one algorithm — and signals like watch time and sends per reach carry serious weight.</p>
							</article>
							<article>
								<h4>Compliance is a metric too</h4>
								<p>Meta’s messaging policy defines a 24-hour standard window after a user’s last message. Tools that respect it keep accounts safer.</p>
							</article>
							<article>
								<h4>Learn from every answer</h4>
								<p>Each question includes a short explanation. Retake after a month of studying your Insights and watch the score climb.</p>
							</article>
						</div>
					</section>

					<section class="ig-quiz-tiers" aria-labelledby="quiz-tiers-title">
						<span class="comment-dm-eyebrow">SCORE TIERS</span>
						<h3 id="quiz-tiers-title">The same bands the quiz uses for your final verdict</h3>
						<div class="ig-calc-tier-grid ig-quiz-tier-grid">
							<article>
								<span>0–4</span>
								<h3>Beginner</h3>
								<p>You’re going by feel. Learning 3–4 core concepts will change how you read Insights.</p>
							</article>
							<article>
								<span>5–8</span>
								<h3>Intermediate</h3>
								<p>You know the basics, but some algorithm and policy details are still fuzzy.</p>
							</article>
							<article>
								<span>9–11</span>
								<h3>Advanced</h3>
								<p>You read Insights like a pro; only edge cases are getting past you.</p>
							</article>
							<article>
								<span>12</span>
								<h3>Expert</h3>
								<p>A perfect score. You understand Instagram analytics better than most social media managers.</p>
							</article>
						</div>
					</section>

					<p class="comment-dm-disclaimer">Retake anytime — especially after a few weeks of studying your own Insights.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'metrics-knowledge-quiz' ); ?>
		</div>
	</main>
</div>

<?php
get_footer();
