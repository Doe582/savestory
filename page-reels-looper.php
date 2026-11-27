<?php
/**
 * Template Name: Reels Looper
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
					<span class="hero-badge-text">Instagram Reels Looper</span>
				</div>
				<h1 class="hero-title">Instagram Reels Looper</h1>
				<p class="hero-subtitle">Create seamless repeating video loops for Instagram Reels and Stories. Repeat clips 2× to 10× with smooth boomerang transitions.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-looper-page">
					<div class="ig-fake-shell ig-loop-shell" data-ig-looper>
						<div class="ig-mk-drop ig-loop-drop" data-drop>
							<div class="ig-mk-drop-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="17 1 21 5 17 9"></polyline><path d="M3 11V9a4 4 0 0 1 4-4h14"></path><polyline points="7 23 3 19 7 15"></polyline><path d="M21 13v2a4 4 0 0 1-4 4H3"></path></svg>
							</div>
							<h3>Upload a Video to Loop</h3>
							<p>Drag &amp; drop MP4, MOV, or WebM · processed in your browser</p>
							<button class="ig-mk-btn-grad" type="button" data-pick>Choose Video</button>
							<p class="ig-loop-error is-hidden" data-error></p>
							<input class="ig-fake-file-input" type="file" accept="video/mp4,video/webm,video/quicktime,video/*" data-upload>
						</div>

						<div class="ig-loop-editor is-hidden" data-editor>
							<div class="ig-loop-preview-col">
								<div class="ig-loop-preview-head">
									<span class="ig-fake-label">Live Loop Preview</span>
									<button class="ig-loop-change" type="button" data-change>Change Video</button>
								</div>

								<div class="ig-loop-video-box">
									<video data-video playsinline></video>
								</div>

								<div class="ig-loop-player">
									<button class="ig-loop-play" type="button" data-play aria-label="Play">
										<svg data-icon-play viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"></path></svg>
										<svg class="is-hidden" data-icon-pause viewBox="0 0 24 24" fill="currentColor"><path d="M6 5h4v14H6zm8 0h4v14h-4z"></path></svg>
									</button>
									<div class="ig-loop-progress" data-progress role="slider" aria-label="Playback progress" tabindex="0">
										<div class="ig-loop-progress-track">
											<div class="ig-loop-progress-fill" data-progress-fill></div>
										</div>
									</div>
									<span class="ig-loop-time"><span data-now>00:00</span> / <span data-dur>00:00</span></span>
								</div>

								<div class="ig-looper-stat-card">
									<span>Loop Count: <strong data-count-lbl>2×</strong></span>
									<span class="ig-looper-dur-pill">Total Output: <strong data-total-lbl>0.0s</strong></span>
								</div>

								<button class="ig-loop-download" type="button" data-export>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									<span data-export-lbl>Download Looped Video</span>
								</button>
								<p class="ig-loop-error is-hidden" data-error-editor></p>
							</div>

							<div class="ig-loop-controls">
								<header class="ig-fake-col-head">
									<h2>Loop Settings</h2>
									<p>Select loop repetitions and style</p>
								</header>

								<div class="ig-fake-card ig-loop-card">
									<span class="ig-fake-label">Number of Repeats</span>
									<div class="ig-loop-counts" data-counts>
										<button type="button" class="is-on" data-count="2">2×</button>
										<button type="button" data-count="3">3×</button>
										<button type="button" data-count="5">5×</button>
										<button type="button" data-count="10">10×</button>
									</div>

									<span class="ig-fake-label">Loop Style</span>
									<div class="ig-loop-styles" data-styles>
										<button type="button" class="is-on" data-style="forward">Forward Repeat<br>(Default)</button>
										<button type="button" data-style="bounce">Boomerang<br>(Bounce)</button>
									</div>

									<p class="ig-loop-hint">Processes instantly in your browser with zero compression loss.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq', 'reels-looper' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
