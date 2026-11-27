<?php
/**
 * Template Name: Instagram Grid Maker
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
					<span class="hero-badge-text">Instagram Grid Maker</span>
				</div>
				<h1 class="hero-title">Instagram Grid Maker</h1>
				<p class="hero-subtitle">Split an image into a 3×3, 2×2, 2×3, or 3×2 grid and download the pieces as a ZIP for your profile.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-grid-page">
					<div class="ig-fake-shell ig-fake-shell-stack" data-ig-grid>
						<div class="ig-mk-drop" data-drop>
							<div class="ig-mk-drop-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect></svg>
							</div>
							<h3>Upload an image</h3>
							<p>Drag &amp; drop or click to upload · JPG, PNG, GIF, WebP</p>
							<button class="ig-mk-btn-grad" type="button" data-pick>Choose image</button>
							<input class="ig-fake-file-input" type="file" accept="image/jpeg,image/png,image/gif,image/webp" data-upload>
						</div>
						<div class="ig-mk-ss-editor ig-grid-editor is-hidden" data-editor hidden>
							<div class="ig-fake-preview-col">
								<div class="ig-mk-grid-bar">
									<span class="ig-fake-label">Live grid preview</span>
									<button class="ig-fake-ghost" type="button" data-change>Change image</button>
								</div>
								<div class="ig-mk-grid-stage">
									<div class="ig-mk-grid-vis" data-grid-vis></div>
								</div>
								<p class="ig-mk-hint">Cell numbers are posting order. Crop matches the ZIP pieces.</p>
							</div>
							<div class="ig-fake-editor">
								<header class="ig-fake-col-head">
									<h2>Grid settings</h2>
									<p>Customize your cuts</p>
								</header>
								<div class="ig-fake-card">
									<label class="ig-fake-label" for="ig-grid-ratio">Cell aspect ratio</label>
									<div class="ig-grid-select" data-ratio-wrap>
										<select class="ig-grid-native-select" id="ig-grid-ratio" data-ratio>
											<option value="1">Square 1:1</option>
											<option value="1.777">Landscape 16:9</option>
											<option value="0.8">Portrait 4:5</option>
											<option value="0.5625">Story 9:16</option>
										</select>
										<button class="ig-grid-select-btn" type="button" data-ratio-btn aria-haspopup="listbox" aria-expanded="false">
											<span data-ratio-label>Square 1:1</span>
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
										</button>
										<div class="ig-grid-select-menu is-hidden" data-ratio-menu hidden role="listbox">
											<button type="button" class="is-on" data-ratio-opt="1"><strong>Square 1:1</strong><span>Feed posts</span></button>
											<button type="button" data-ratio-opt="1.777"><strong>Landscape 16:9</strong><span>Wide / cover</span></button>
											<button type="button" data-ratio-opt="0.8"><strong>Portrait 4:5</strong><span>Feed portrait</span></button>
											<button type="button" data-ratio-opt="0.5625"><strong>Story 9:16</strong><span>Stories &amp; Reels</span></button>
										</div>
									</div>
									<hr class="ig-fake-rule">
									<span class="ig-fake-label">Grid format</span>
									<div class="ig-mk-formats" data-formats>
										<button type="button" class="is-on" data-fmt="3x3"><span class="ig-grid-mini" style="--c:3;--r:3"></span>3×3</button>
										<button type="button" data-fmt="2x2"><span class="ig-grid-mini" style="--c:2;--r:2"></span>2×2</button>
										<button type="button" data-fmt="2x3"><span class="ig-grid-mini" style="--c:2;--r:3"></span>2×3</button>
										<button type="button" data-fmt="3x2"><span class="ig-grid-mini" style="--c:3;--r:2"></span>3×2</button>
									</div>
									<button class="ig-fake-download ig-mk-btn-round" type="button" data-download>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
										<span data-download-label>Download ZIP archive</span>
									</button>
									<p class="ig-mk-hint">Images are split locally in your browser.</p>
								</div>
							</div>
						</div>
					</div>
					<p class="comment-dm-disclaimer">Pieces are labeled in reading order (left to right, top to bottom). Upload them to Instagram in reverse order so the grid lines up on your profile.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'grid-maker' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
