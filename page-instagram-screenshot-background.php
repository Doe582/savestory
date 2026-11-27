<?php
/**
 * Template Name: Screenshot Background Generator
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
					<span class="hero-badge-text">Screenshot Background Generator</span>
				</div>
				<h1 class="hero-title">Screenshot Background Generator</h1>
				<p class="hero-subtitle">Drop in a plain screenshot and get a share-ready image with a gradient background, padding, rounded corners, and a soft drop shadow.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-ss-page">
					<div class="ig-fake-shell ig-ss-shell" data-ig-ssbg>
						<div class="ig-mk-drop ig-ss-drop" data-drop>
							<div class="ig-mk-drop-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
							</div>
							<h3>Upload a screenshot</h3>
							<p>Drag &amp; drop, click to browse, or paste with Ctrl+V · PNG, JPG, WebP</p>
							<button class="ig-mk-btn-grad" type="button" data-pick>Choose image</button>
							<input class="ig-fake-file-input" type="file" accept="image/*" data-upload>
						</div>

						<div class="ig-ss-editor is-hidden" data-editor>
							<div class="ig-ss-preview-col">
								<div class="ig-mk-ss-stage">
									<div class="ig-mk-ss-canvas" data-preview>
										<div class="ig-mk-ss-shot" data-shot>
											<div class="ig-mk-mac is-hidden" data-mac>
												<span></span><span></span><span></span>
											</div>
											<img data-ss-img alt="Screenshot">
										</div>
									</div>
								</div>
								<div class="ig-ss-actions">
									<button class="ig-fake-download ig-ss-download" type="button" data-download>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
										<span data-download-label>Download HD graphic</span>
									</button>
									<button class="ig-fake-ghost ig-ss-change" type="button" data-change>Change image</button>
								</div>
							</div>
							<div class="ig-ss-settings">
								<header class="ig-fake-col-head">
									<h2>Canvas styling</h2>
									<p>Customize your background</p>
								</header>
								<div class="ig-fake-card">
									<span class="ig-fake-label">Background colors</span>
									<div class="ig-mk-swatches" data-swatches></div>
									<hr class="ig-fake-rule">
									<div class="ig-mk-slider">
										<div class="ig-mk-slider-head"><span class="ig-fake-label">Padding</span><span class="ig-mk-val" data-val="pad">10%</span></div>
										<input class="ig-st-range" type="range" min="0" max="30" value="10" data-range="pad">
									</div>
									<div class="ig-mk-slider">
										<div class="ig-mk-slider-head"><span class="ig-fake-label">Corner radius</span><span class="ig-mk-val" data-val="radius">16px</span></div>
										<input class="ig-st-range" type="range" min="0" max="100" value="16" data-range="radius">
									</div>
									<div class="ig-mk-slider">
										<div class="ig-mk-slider-head"><span class="ig-fake-label">Drop shadow</span><span class="ig-mk-val" data-val="shadow">50</span></div>
										<input class="ig-st-range" type="range" min="0" max="150" value="50" data-range="shadow">
									</div>
									<hr class="ig-fake-rule">
									<span class="ig-fake-label">Output size</span>
									<div class="ig-mk-chips ig-ss-sizes" data-sizes>
										<button type="button" class="is-on" data-size="Auto">Auto</button>
										<button type="button" data-size="1:1">1:1</button>
										<button type="button" data-size="4:5">4:5</button>
										<button type="button" data-size="16:9">16:9</button>
										<button type="button" data-size="9:16">9:16</button>
									</div>
									<div class="ig-st-row ig-st-row-accent ig-ss-mac-row">
										<div>
											<span class="ig-fake-label">Mac window frame</span>
											<p class="ig-mk-mini">Adds a macOS-style title bar.</p>
										</div>
										<button class="ig-fake-switch" type="button" data-toggle="mac" role="switch" aria-checked="false" aria-label="Mac window frame"></button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<p class="comment-dm-disclaimer">Your screenshot stays in this browser. Nothing is uploaded to Instagram or a server.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'screenshot-background' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
