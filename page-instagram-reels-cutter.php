<?php
/**
 * Template Name: Instagram Reels Cutter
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
					<span class="hero-badge-text">Instagram Reels Cutter</span>
				</div>
				<h1 class="hero-title">Instagram Reels Cutter</h1>
				<p class="hero-subtitle">Trim and cut Instagram Reels and videos online with millisecond accuracy. Cut unwanted parts and export in full HD with zero watermarks.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-cutter-page">
					<div class="ig-fake-shell ig-cut-shell" data-ig-cutter>
						<div class="ig-mk-drop ig-cut-drop" data-drop>
							<div class="ig-mk-drop-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><line x1="20" y1="4" x2="8.12" y2="15.88"></line><line x1="14.47" y1="14.48" x2="20" y2="20"></line><line x1="8.12" y1="8.12" x2="12" y2="12"></line></svg>
							</div>
							<h3>Upload a Video to Cut</h3>
							<p>Drag &amp; drop MP4, MOV, or WebM · processed in your browser</p>
							<button class="ig-mk-btn-grad" type="button" data-pick>Choose Video</button>
							<p class="ig-cut-error is-hidden" data-error></p>
							<input class="ig-fake-file-input" type="file" accept="video/mp4,video/webm,video/quicktime,video/*" data-upload>
						</div>

						<div class="ig-cut-editor is-hidden" data-editor>
							<div class="ig-cut-preview-col">
								<div class="ig-cut-preview-head">
									<span class="ig-fake-label">Trimmed Video Preview</span>
									<button class="ig-cut-change" type="button" data-change>Change Video</button>
								</div>

								<div class="ig-cutter-video-box">
									<video data-video playsinline></video>
								</div>

								<div class="ig-cutter-timeline-box">
									<div class="ig-cutter-time-indicators">
										<span>Start: <strong data-start-lbl>00:00.0</strong></span>
										<span class="ig-cutter-dur-pill">Length: <strong data-dur-lbl>00:00.0</strong></span>
										<span>End: <strong data-end-lbl>00:00.0</strong></span>
									</div>
									<div class="ig-cutter-slider-track" data-track>
										<div class="ig-cutter-track-bg" aria-hidden="true"></div>
										<div class="ig-cutter-highlight-bar" data-highlight></div>
										<input type="range" min="0" max="1000" step="1" value="0" class="ig-cutter-slider is-start" data-slider="start" aria-label="Start time">
										<input type="range" min="0" max="1000" step="1" value="1000" class="ig-cutter-slider is-end" data-slider="end" aria-label="End time">
									</div>
								</div>

								<button class="ig-cut-download" type="button" data-cut>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									<span data-cut-lbl>Download Trimmed Clip</span>
								</button>
								<p class="ig-cut-error is-hidden" data-error-editor></p>
							</div>

							<div class="ig-cut-controls">
								<header class="ig-fake-col-head">
									<h2>Trimming Controls</h2>
									<p>Set exact cut timestamps</p>
								</header>

								<div class="ig-fake-card ig-cut-card">
									<div class="ig-cutter-inputs-grid">
										<div class="ig-cutter-field">
											<label class="ig-fake-label" for="cutter-start-input">Start Time (sec)</label>
											<input type="number" id="cutter-start-input" class="ig-cutter-num-input" min="0" step="0.1" value="0" data-input="start">
										</div>
										<div class="ig-cutter-field">
											<label class="ig-fake-label" for="cutter-end-input">End Time (sec)</label>
											<input type="number" id="cutter-end-input" class="ig-cutter-num-input" min="0" step="0.1" value="15" data-input="end">
										</div>
									</div>

									<span class="ig-fake-label">Quick Preset Cuts</span>
									<div class="ig-cut-presets">
										<button type="button" data-preset="15">First 15s</button>
										<button type="button" data-preset="30">First 30s</button>
										<button type="button" data-preset="60">First 60s</button>
										<button type="button" data-preset="all">Full Video</button>
									</div>

									<button type="button" class="ig-cut-play" data-preview-loop>
										<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"></path></svg>
										Play Trimmed Section
									</button>
									<p class="ig-cut-hint">Instant client-side processing. No software or registration required.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq', 'reels-cutter' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
