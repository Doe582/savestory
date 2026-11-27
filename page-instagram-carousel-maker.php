<?php
/**
 * Template Name: Instagram Carousel Maker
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
					<span class="hero-badge-text">Instagram Carousel Maker</span>
				</div>
				<h1 class="hero-title">Instagram Carousel Maker</h1>
				<p class="hero-subtitle">Build the swipe-post format in minutes: write your slides, pick a template, and export every slide as a ready-to-post PNG. Runs in your browser and auto-saves as you type.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-car-page">
					<div class="ig-fake-shell ig-car-shell" data-ig-carousel>
						<div class="ig-car-list">
							<div class="ig-mk-slider-head"><span class="ig-fake-label">Slides</span><span class="ig-mk-val" data-slide-count>2/10</span></div>
							<div class="ig-car-items" data-slides></div>
							<button class="ig-car-add" type="button" data-add>+ Add slide</button>
							<button class="ig-car-reset" type="button" data-start-over>Start over</button>
						</div>
						<div class="ig-car-mid">
							<div class="ig-car-stage">
								<div class="ig-car-slide" data-slide>
									<h2 data-out-h></h2>
									<p data-out-b></p>
									<div class="ig-car-badge" data-badge></div>
									<div class="ig-car-arrow" data-arrow>→</div>
								</div>
							</div>
							<div class="ig-car-pager">
								<button class="ig-car-nav" type="button" data-prev aria-label="Previous">‹</button>
								<span data-pager>Slide 1 of 2</span>
								<button class="ig-car-nav" type="button" data-next aria-label="Next">›</button>
							</div>
							<div class="ig-fake-field"><label class="ig-fake-label" for="car-h">Headline</label><textarea class="ig-fake-input ig-fake-textarea ig-car-h" id="car-h" rows="2" data-headline></textarea></div>
							<div class="ig-fake-field"><label class="ig-fake-label" for="car-b">Body text</label><textarea class="ig-fake-input ig-fake-textarea ig-car-b" id="car-b" rows="3" data-body></textarea></div>
							<div class="ig-car-dl">
								<button class="ig-car-dl-one" type="button" data-dl-one>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									Download slide
								</button>
								<button class="ig-car-dl-all" type="button" data-dl-all>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									<span data-zip-label>Download all</span>
								</button>
							</div>
							<p class="ig-mk-hint">Download all creates a ZIP of high-res PNGs.</p>
						</div>
						<div class="ig-car-settings">
							<div class="ig-fake-card">
								<span class="ig-fake-label">Template style</span>
								<div class="ig-car-temps" data-templates></div>
							</div>
							<div class="ig-fake-card">
								<span class="ig-fake-label">Background color</span>
								<div class="ig-car-color"><input type="color" data-bg><button class="ig-car-color-reset" type="button" data-bg-reset>Use template color</button></div>
								<span class="ig-fake-label">Text color</span>
								<div class="ig-car-color"><input type="color" data-fg><button class="ig-car-color-reset" type="button" data-fg-reset>Use template color</button></div>
							</div>
							<div class="ig-fake-card">
								<div class="ig-mk-slider"><div class="ig-mk-slider-head"><span class="ig-fake-label">Headline size</span><span class="ig-mk-val" data-val="hs">54px</span></div><input class="ig-st-range" type="range" min="30" max="100" value="54" data-hs></div>
								<div class="ig-mk-slider"><div class="ig-mk-slider-head"><span class="ig-fake-label">Body size</span><span class="ig-mk-val" data-val="bs">28px</span></div><input class="ig-st-range" type="range" min="16" max="60" value="28" data-bs></div>
							</div>
							<div class="ig-fake-card">
								<span class="ig-fake-label">Alignment</span>
								<div class="ig-mk-chips"><button type="button" data-align="left">Left</button><button type="button" class="is-on" data-align="center">Center</button></div>
							</div>
							<div class="ig-fake-card">
								<span class="ig-fake-label">Page size</span>
								<div class="ig-mk-chips"><button type="button" data-size="1080x1080">1080×1080</button><button type="button" class="is-on" data-size="1080x1350">1080×1350</button></div>
							</div>
							<div class="ig-fake-card">
								<div class="ig-fake-toggles">
									<div class="ig-fake-toggle-item"><span class="ig-fake-label">Slide number badge</span><button class="ig-fake-switch is-on" type="button" data-toggle="badge" role="switch" aria-checked="true"></button></div>
									<div class="ig-fake-toggle-item"><span class="ig-fake-label">Swipe arrow</span><button class="ig-fake-switch is-on" type="button" data-toggle="arrow" role="switch" aria-checked="true"></button></div>
								</div>
							</div>
						</div>
					</div>
					<p class="comment-dm-disclaimer">Drafts auto-save in this browser. They are not posted to Instagram.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'carousel-maker' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
