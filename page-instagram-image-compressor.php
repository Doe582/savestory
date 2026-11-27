<?php
/**
 * Template Name: Instagram Image Compressor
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
					<span class="hero-badge-text">Instagram Image Compressor</span>
				</div>
				<h1 class="hero-title">Instagram Image Compressor</h1>
				<p class="hero-subtitle">Compress Instagram photos, carousels, and graphics without losing sharpness. Reduce file sizes up to 85% directly in your browser.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-compressor-page">
					<div class="ig-fake-shell ig-comp-shell" data-ig-compressor>
						<div class="ig-mk-drop ig-comp-drop" data-drop>
							<div class="ig-mk-drop-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
							</div>
							<h3>Upload an Image to Compress</h3>
							<p>Drag &amp; drop or click to upload · JPG, PNG, WebP up to 25 MB</p>
							<button class="ig-mk-btn-grad" type="button" data-pick>Choose Image</button>
							<p class="ig-comp-error is-hidden" data-error></p>
							<input class="ig-fake-file-input" type="file" accept="image/jpeg,image/png,image/webp,image/jpg" data-upload>
						</div>

						<div class="ig-comp-editor is-hidden" data-editor>
							<div class="ig-comp-preview-col">
								<div class="ig-comp-preview-head">
									<span class="ig-fake-label">Compression Preview</span>
									<button class="ig-comp-change" type="button" data-change>Change Image</button>
								</div>

								<div class="ig-compressor-preview-box">
									<div class="ig-compressor-stat-bar">
										<div class="ig-compressor-stat">
											<span class="ig-stat-lbl">Original</span>
											<strong data-orig-size>0 KB</strong>
										</div>
										<div class="ig-compressor-arrow" aria-hidden="true">
											<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"></path><path d="M13 6l6 6-6 6"></path></svg>
										</div>
										<div class="ig-compressor-stat is-highlight">
											<span class="ig-stat-lbl">Compressed</span>
											<strong data-comp-size>0 KB</strong>
										</div>
										<div class="ig-compressor-savings" data-savings>-0%</div>
									</div>

									<div class="ig-compressor-stage" data-stage>
										<img data-preview-img alt="Compressed preview" class="ig-compressor-img">
										<div class="ig-comp-busy is-hidden" data-busy>Compressing…</div>
									</div>
								</div>

								<button class="ig-comp-download" type="button" data-download>
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									<span>Download Compressed Image</span>
								</button>
							</div>

							<div class="ig-comp-settings">
								<header class="ig-fake-col-head">
									<h2>Compression Settings</h2>
									<p>Fine-tune quality and output resolution</p>
								</header>

								<div class="ig-fake-card ig-comp-card">
									<div class="ig-mk-slider">
										<div class="ig-mk-slider-head">
											<span class="ig-fake-label">Image Quality</span>
											<span class="ig-mk-val" data-val="quality">75%</span>
										</div>
										<input class="ig-st-range ig-comp-range" type="range" min="10" max="95" value="75" data-range="quality">
									</div>

									<div class="ig-compressor-presets" data-presets>
										<button type="button" class="ig-preset-pill" data-preset="85">High (85%)</button>
										<button type="button" class="ig-preset-pill is-active" data-preset="75">Optimal (75%)</button>
										<button type="button" class="ig-preset-pill" data-preset="55">Small (55%)</button>
									</div>

									<hr class="ig-comp-rule">

									<span class="ig-fake-label">Instagram Width Resize</span>
									<div class="ig-comp-tiles" data-resize-opts>
										<button type="button" class="is-on" data-w="1080">1080px (Optimal)</button>
										<button type="button" data-w="720">720px</button>
										<button type="button" data-w="original">Keep Original</button>
									</div>

									<hr class="ig-comp-rule">

									<span class="ig-fake-label">Format</span>
									<div class="ig-comp-tiles" data-format-opts>
										<button type="button" class="is-on" data-fmt="image/jpeg">JPEG (Standard)</button>
										<button type="button" data-fmt="image/webp">WebP (Smallest)</button>
										<button type="button" data-fmt="image/png">PNG</button>
									</div>

									<p class="ig-mk-hint">100% private. Processing runs client-side in your browser.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq', 'image-compressor' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
