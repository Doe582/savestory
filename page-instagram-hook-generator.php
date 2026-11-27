<?php
/**
 * Template Name: Instagram Hook Generator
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
					<span class="hero-badge-text">Instagram Hook Generator</span>
				</div>
				<h1 class="hero-title">Instagram Hook Generator</h1>
				<p class="hero-subtitle">A hook is the first line of a reel or caption — its only job is to stop the scroll. Generate 10 ready-to-use first lines below.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container">
					<div class="ig-gen-board" data-hook-gen>
						<header class="ig-gen-board-head">
							<span class="comment-dm-eyebrow">HOOKS</span>
							<h2>Generate your hooks</h2>
							<p>Enter a topic, pick a niche and a hook style, and get 10 ready-to-use first lines.</p>
						</header>

						<div class="ig-gen-fields ig-gen-fields-2">
							<label class="ig-gen-field">
								<span>Your topic</span>
								<input type="text" data-field="topic" placeholder="e.g. morning workouts">
								<small>What the post is about, in a short phrase. Leave blank to use the niche default.</small>
							</label>
							<label class="ig-gen-field">
								<span>Your niche</span>
								<select data-field="niche"></select>
								<small>Used to personalize audience and outcome wording</small>
							</label>
						</div>

						<p class="ig-gen-chip-label">Hook style</p>
						<div class="ig-gen-chips" data-style-chips>
							<button class="ig-gen-chip is-on" type="button" data-style="all" aria-pressed="true">Mix of all</button>
						</div>

						<button class="ig-calc-submit ig-gen-submit" type="button" data-generate>
							<svg class="ig-calc-submit-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.5 4.5L18 9l-4.5 1.5L12 15l-1.5-4.5L6 9l4.5-1.5L12 3z"></path></svg>
							<span>Generate 10 hooks</span>
						</button>

						<section class="ig-gen-results" data-results hidden>
							<div class="ig-gen-toolbar">
								<h3>Your hooks</h3>
								<div class="ig-gen-toolbar-actions">
									<button class="ig-gen-ghost" type="button" data-generate-again>Regenerate</button>
									<button class="ig-gen-ghost" type="button" data-copy-all>Copy all</button>
								</div>
							</div>
							<div class="ig-gen-list" data-output></div>
						</section>
					</div>
					<p class="comment-dm-disclaimer">Hooks are generated from a template library. Swap in your specifics before publishing.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'hook-generator' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
