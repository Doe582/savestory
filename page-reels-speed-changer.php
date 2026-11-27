<?php
/**
 * Template Name: Reels Speed Changer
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
					<span class="hero-badge-text">Instagram Reels Speed Changer</span>
				</div>
				<h1 class="hero-title">Instagram Reels Speed Changer</h1>
				<p class="hero-subtitle">Speed up or slow down videos with smooth playback rates. Create slow motion effects or quick timelapses for Instagram Reels and Stories.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-speed-page">
					<div class="ig-fake-shell ig-spd-shell" data-ig-speed>
						<div class="ig-mk-drop ig-spd-drop" data-drop>
							<div class="ig-mk-drop-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
							</div>
							<h3>Upload a Video to Change Speed</h3>
							<p>Drag &amp; drop MP4, MOV, or WebM · processed in your browser</p>
							<button class="ig-mk-btn-grad" type="button" data-pick>Choose Video</button>
							<p class="ig-spd-error is-hidden" data-error></p>
							<input class="ig-fake-file-input" type="file" accept="video/mp4,video/webm,video/quicktime,video/*" data-upload>
						</div>

						<div class="ig-spd-editor is-hidden" data-editor>
							<div class="ig-spd-preview-col">
								<div class="ig-spd-preview-head">
									<span class="ig-fake-label">Live Speed Preview</span>
									<button class="ig-spd-change" type="button" data-change>Change Video</button>
								</div>

								<div class="ig-spd-video-box">
									<video data-video playsinline loop></video>
								</div>

								<div class="ig-spd-player">
									<button class="ig-spd-play" type="button" data-play aria-label="Play">
										<svg data-icon-play viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"></path></svg>
										<svg class="is-hidden" data-icon-pause viewBox="0 0 24 24" fill="currentColor"><path d="M6 5h4v14H6zm8 0h4v14h-4z"></path></svg>
									</button>
									<div class="ig-spd-progress" data-progress>
										<div class="ig-spd-progress-track">
											<div class="ig-spd-progress-fill" data-progress-fill></div>
										</div>
									</div>
									<span class="ig-spd-time"><span data-now>00:00</span> / <span data-dur>00:00</span></span>
								</div>

								<div class="ig-speed-stats-bar">
									<div class="ig-speed-stat-item">
										<span class="ig-speed-stat-sub">Original Length</span>
										<strong data-orig-dur>0.0s</strong>
									</div>
									<div class="ig-speed-stat-divider" aria-hidden="true">→</div>
									<div class="ig-speed-stat-item">
										<span class="ig-speed-stat-sub">Selected Speed</span>
										<strong class="ig-speed-accent" data-cur-speed>1×</strong>
									</div>
									<div class="ig-speed-stat-divider" aria-hidden="true">→</div>
									<div class="ig-speed-stat-item">
										<span class="ig-speed-stat-sub">New Duration</span>
										<strong class="ig-speed-highlight" data-new-dur>0.0s</strong>
									</div>
								</div>

								<button class="ig-spd-download" type="button" data-export>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									<span data-export-lbl>Download Speed-Adjusted Video</span>
								</button>
								<p class="ig-spd-error is-hidden" data-error-editor></p>
							</div>

							<div class="ig-spd-controls">
								<header class="ig-fake-col-head">
									<h2>Speed Controls</h2>
									<p>Choose a preset or fine-tune with the speed slider</p>
								</header>

								<div class="ig-fake-card ig-spd-card">
									<span class="ig-fake-label">Speed Presets</span>
									<div class="ig-spd-presets" data-presets>
										<button type="button" data-speed="0.25">0.25×</button>
										<button type="button" data-speed="0.5">0.5×</button>
										<button type="button" data-speed="0.75">0.75×</button>
										<button type="button" class="is-on" data-speed="1">1.0× (Normal)</button>
										<button type="button" data-speed="1.25">1.25×</button>
										<button type="button" data-speed="1.5">1.5×</button>
										<button type="button" data-speed="2">2.0×</button>
										<button type="button" data-speed="3">3.0×</button>
										<button type="button" data-speed="4">4.0×</button>
									</div>

									<div class="ig-spd-slider-wrap">
										<div class="ig-spd-slider-head">
											<label for="speed-slider" class="ig-fake-label">Custom Speed Multiplier</label>
											<span class="ig-spd-slider-value" data-slider-val>1×</span>
										</div>
										<input type="range" id="speed-slider" min="0.2" max="4" step="0.05" value="1" class="ig-spd-range" data-speed-range>
										<div class="ig-spd-slider-marks">
											<span>0.2× (Slower)</span>
											<span>1.0×</span>
											<span>4.0× (Faster)</span>
										</div>
									</div>

									<span class="ig-fake-label">Audio Settings</span>
									<div class="ig-spd-audio" data-audio-opts>
										<button type="button" class="is-on" data-audio="keep">Preserve Audio</button>
										<button type="button" data-audio="mute">Mute Audio<br>(Recommended for &gt;2×)</button>
									</div>

									<p class="ig-spd-hint">Zero compression loss · Rendered directly in your browser with private client-side processing.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq', 'reels-speed-changer' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
