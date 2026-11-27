<?php
/**
 * Template Name: Reels Resizer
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
					<span class="hero-badge-text">Instagram Reels Resizer</span>
				</div>
				<h1 class="hero-title">Instagram Reels Resizer</h1>
				<p class="hero-subtitle">Resize and reformat videos for Instagram Reels, Stories, and Feed posts. Convert horizontal clips into vertical 9:16 with blur backgrounds or crop to fill.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-resizer-page">
					<div class="ig-fake-shell ig-rsz-shell" data-ig-resizer>
						<div class="ig-mk-drop ig-rsz-drop" data-drop>
							<div class="ig-mk-drop-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="9" y1="3" x2="9" y2="21"></line></svg>
							</div>
							<h3>Upload a Video to Resize</h3>
							<p>Drag &amp; drop MP4, MOV, or WebM · processed in your browser</p>
							<button class="ig-mk-btn-grad" type="button" data-pick>Choose Video</button>
							<p class="ig-rsz-error is-hidden" data-error></p>
							<input class="ig-fake-file-input" type="file" accept="video/mp4,video/webm,video/quicktime,video/*" data-upload>
						</div>

						<div class="ig-rsz-editor is-hidden" data-editor>
							<div class="ig-rsz-preview-col">
								<div class="ig-rsz-preview-head">
									<span class="ig-fake-label">Resized Live Canvas</span>
									<button class="ig-rsz-change" type="button" data-change>Change Video</button>
								</div>

								<div class="ig-rsz-canvas-box" data-canvas-box>
									<canvas data-canvas></canvas>
									<video data-src-video playsinline loop muted hidden></video>
								</div>

								<div class="ig-rsz-stat-card">
									<span>Output Ratio: <strong data-ratio-lbl>9:16</strong></span>
									<span class="ig-rsz-dim-pill" data-dim-lbl>1080 × 1920 px</span>
								</div>

								<div class="ig-rsz-player">
									<button class="ig-rsz-play" type="button" data-play-toggle aria-label="Play">
										<svg data-icon-play viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"></path></svg>
										<svg class="is-hidden" data-icon-pause viewBox="0 0 24 24" fill="currentColor"><path d="M6 5h4v14H6zm8 0h4v14h-4z"></path></svg>
									</button>
									<div class="ig-rsz-progress" data-progress>
										<div class="ig-rsz-progress-track">
											<div class="ig-rsz-progress-fill" data-progress-fill></div>
										</div>
									</div>
									<span class="ig-rsz-time" data-time-lbl>0:00 / 0:00</span>
								</div>

								<button class="ig-rsz-download" type="button" data-export>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									<span data-export-lbl>Download Resized Video</span>
								</button>
								<p class="ig-rsz-error is-hidden" data-error-editor></p>
							</div>

							<div class="ig-rsz-controls">
								<header class="ig-fake-col-head">
									<h2>Resize Settings</h2>
									<p>Select target dimension &amp; border styling</p>
								</header>

								<div class="ig-fake-card ig-rsz-card">
									<span class="ig-fake-label">Target Aspect Ratio</span>
									<div class="ig-rsz-ratios" data-ratios>
										<button type="button" class="is-on" data-ratio="9:16" data-width="1080" data-height="1920">
											<span class="ig-rsz-ratio-icon is-9-16" aria-hidden="true"></span>
											<span class="ig-rsz-ratio-text"><strong>9:16</strong><em>Reels / Story</em></span>
										</button>
										<button type="button" data-ratio="1:1" data-width="1080" data-height="1080">
											<span class="ig-rsz-ratio-icon is-1-1" aria-hidden="true"></span>
											<span class="ig-rsz-ratio-text"><strong>1:1</strong><em>Square Feed</em></span>
										</button>
										<button type="button" data-ratio="4:5" data-width="1080" data-height="1350">
											<span class="ig-rsz-ratio-icon is-4-5" aria-hidden="true"></span>
											<span class="ig-rsz-ratio-text"><strong>4:5</strong><em>Portrait Feed</em></span>
										</button>
										<button type="button" data-ratio="16:9" data-width="1920" data-height="1080">
											<span class="ig-rsz-ratio-icon is-16-9" aria-hidden="true"></span>
											<span class="ig-rsz-ratio-text"><strong>16:9</strong><em>Landscape</em></span>
										</button>
									</div>

									<span class="ig-fake-label">Fill &amp; Background Style</span>
									<div class="ig-rsz-modes" data-modes>
										<button type="button" class="is-on" data-mode="blur">Blur Background<br>(Recommended)</button>
										<button type="button" data-mode="crop">Crop to Fill<br>(Cover)</button>
										<button type="button" data-mode="fit-color">Fit with Color</button>
									</div>

									<div class="ig-rsz-color-row is-hidden" data-color-row>
										<span class="ig-fake-label">Background Color</span>
										<div class="ig-rsz-color-pickers">
											<button type="button" class="ig-rsz-color is-on" data-bg="#000000" style="background:#000000;" aria-label="Black"></button>
											<button type="button" class="ig-rsz-color" data-bg="#ffffff" style="background:#ffffff;" aria-label="White"></button>
											<button type="button" class="ig-rsz-color" data-bg="#0f172a" style="background:#0f172a;" aria-label="Navy"></button>
											<button type="button" class="ig-rsz-color" data-bg="#f1f5f9" style="background:#f1f5f9;" aria-label="Gray"></button>
										</div>
									</div>

									<p class="ig-rsz-hint">Zero compression loss · Rendered directly in your browser with private client-side processing.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq', 'reels-resizer' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
