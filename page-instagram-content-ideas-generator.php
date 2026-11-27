<?php
/**
 * Template Name: Instagram Content Ideas Generator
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
					<span class="hero-badge-text">Instagram Content Ideas Generator</span>
				</div>
				<h1 class="hero-title">Instagram Content Ideas Generator</h1>
				<p class="hero-subtitle">Pick a niche, format, and goal. Get eight concrete post ideas with a filming or writing tip for each.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container">
					<div class="ig-gen-board ig-gen-board-wide" data-ideas-gen>
						<header class="ig-gen-board-head">
							<span class="comment-dm-eyebrow">IDEAS</span>
							<h2>Generate content ideas</h2>
							<p>Pick your niche, choose a format and goal, and get 8 idea cards at a time.</p>
						</header>

						<div class="ig-gen-fields ig-gen-fields-3">
							<label class="ig-gen-field">
								<span>Your niche</span>
								<select data-field="niche"></select>
							</label>
							<label class="ig-gen-field">
								<span>Format</span>
								<select data-field="format">
									<option value="any">Any format</option>
									<option value="reel">Reel</option>
									<option value="carousel">Carousel</option>
									<option value="post">Single post</option>
									<option value="story">Story</option>
									<option value="live">Live</option>
								</select>
							</label>
							<label class="ig-gen-field">
								<span>Goal</span>
								<select data-field="goal">
									<option value="any">Any goal</option>
									<option value="reach">Grow reach</option>
									<option value="trust">Build trust</option>
									<option value="community">Engage community</option>
									<option value="sales">Drive sales</option>
								</select>
							</label>
						</div>

						<button class="ig-calc-submit ig-gen-submit" type="button" data-generate>
							<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6"></path><path d="M10 22h4"></path><path d="M12 2a7 7 0 0 1 7 7c0 2.38-1.19 4.47-3 5.74V17H8v-2.26C6.19 13.47 5 11.38 5 9a7 7 0 0 1 7-7z"></path></svg>
							<span>Generate 8 ideas</span>
						</button>

						<section class="ig-gen-results" data-results hidden>
							<div class="ig-gen-toolbar">
								<h3>Your content ideas</h3>
								<button class="ig-gen-ghost" type="button" data-generate-again>Regenerate</button>
							</div>
							<div class="ig-idea-grid" data-output></div>
						</section>
					</div>
					<p class="comment-dm-disclaimer">Treat these as starting points. Match the idea to what your audience already saves and comments on.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'content-ideas-generator' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
