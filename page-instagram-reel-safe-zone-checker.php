<?php
/**
 * Template Name: Instagram Reel Safe Zone Checker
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
					<span class="hero-badge-text">Instagram Reel Safe Zone Checker</span>
				</div>
				<h1 class="hero-title">Instagram Reel Safe Zone Checker</h1>
				<p class="hero-subtitle">Test your 9:16 vertical Reels and Stories against real Instagram UI buttons, captions, and profile grid crops so text never gets hidden.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-safezone-page">
					<div class="ig-fake-shell ig-sz-shell" data-ig-safezone>
						<div class="ig-mk-drop ig-sz-drop" data-drop>
							<div class="ig-mk-drop-icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
							</div>
							<h3>Upload a Reel Video or Graphic</h3>
							<p>Drag &amp; drop MP4, MOV, WebM, PNG, or JPG · 9:16 recommended</p>
							<div class="ig-safezone-drop-actions">
								<button class="ig-mk-btn-grad" type="button" data-pick>Choose File</button>
								<button class="ig-fake-ghost" type="button" data-sample>Try Sample Template</button>
							</div>
							<p class="ig-sz-error is-hidden" data-error></p>
							<input class="ig-fake-file-input" type="file" accept="video/mp4,video/webm,video/quicktime,image/jpeg,image/png,image/webp" data-upload>
						</div>

						<div class="ig-sz-editor is-hidden" data-editor>
							<div class="ig-sz-preview-col">
								<div class="ig-sz-preview-head">
									<span class="ig-fake-label">Interactive 9:16 Stage</span>
									<button class="ig-sz-change" type="button" data-change>Change Media</button>
								</div>

								<!-- 9:16 Phone Mockup Stage -->
								<div class="ig-safezone-stage-wrap">
									<div class="ig-safezone-stage" data-stage>
										<!-- Video or Image Layer -->
										<video class="ig-safezone-media is-hidden" data-video playsinline loop muted></video>
										<img class="ig-safezone-media is-hidden" data-img alt="Reel Media">

										<!-- Safe Zone Grid Guidelines (Green/Red Lines) -->
										<div class="ig-safezone-guides" data-guides>
											<div class="ig-safe-top-bar"><span class="ig-guide-tag">Top Header Zone (220px)</span></div>
											<div class="ig-safe-bottom-bar"><span class="ig-guide-tag">Bottom Caption &amp; Audio (420px)</span></div>
											<div class="ig-safe-right-bar"><span class="ig-guide-tag">Right Buttons (120px)</span></div>
											<div class="ig-safe-grid-crop" data-grid-box><span class="ig-guide-tag is-center">1:1 Profile Feed Crop</span></div>
										</div>

										<!-- Instagram UI Mockup Overlay -->
										<div class="ig-reels-ui-overlay" data-ui>
											<!-- Top Bar -->
											<div class="ig-reels-top">
												<span class="ig-reels-heading">Reels</span>
												<div class="ig-reels-top-icons">
													<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#fff" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
												</div>
											</div>

											<!-- Right Side Action Buttons -->
											<div class="ig-reels-right-col">
												<div class="ig-reels-btn">
													<svg viewBox="0 0 24 24" width="28" height="28" fill="#fff"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
													<span>84.2K</span>
												</div>
												<div class="ig-reels-btn">
													<svg viewBox="0 0 24 24" width="28" height="28" fill="#fff"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
													<span>1.2K</span>
												</div>
												<div class="ig-reels-btn">
													<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#fff" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
													<span>Share</span>
												</div>
												<div class="ig-reels-btn">
													<svg viewBox="0 0 24 24" width="24" height="24" fill="#fff"><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/><circle cx="5" cy="12" r="2"/></svg>
												</div>
												<div class="ig-reels-audio-disc">
													<span>🎵</span>
												</div>
											</div>

											<div class="ig-reels-bottom-col">
												<div class="ig-reels-user-row">
													<div class="ig-reels-avatar"></div>
													<strong class="ig-reels-user">@yourbrand</strong>
													<button type="button" class="ig-reels-follow-btn">Follow</button>
												</div>
												<p class="ig-reels-caption">Add your captivating Reel caption here! #reels #viral #growth</p>
												<div class="ig-reels-audio-track">
													<span class="ig-reels-music-note">♫</span>
													<span class="ig-reels-audio-name">Original Audio · Trending Sound</span>
												</div>
											</div>
										</div>
										<button class="ig-sz-play" type="button" data-play aria-label="Play video"></button>
									</div>
								</div>

								<button class="ig-sz-download" type="button" data-download>
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									<span data-download-label>Download Safe Zone Snapshot</span>
								</button>
							</div>

							<div class="ig-sz-settings">
								<header class="ig-fake-col-head">
									<h2>Safe Zone Settings</h2>
									<p>Toggle guides and simulated interface</p>
								</header>

								<div class="ig-fake-card">
									<div class="ig-safezone-toggle-group">
										<label class="ig-safezone-switch">
											<input type="checkbox" checked data-toggle="ui">
											<span class="ig-switch-slider"></span>
											<span class="ig-switch-label">Instagram UI Overlay</span>
										</label>

										<label class="ig-safezone-switch">
											<input type="checkbox" checked data-toggle="guides">
											<span class="ig-switch-slider"></span>
											<span class="ig-switch-label">Safe Zone Boundary Boxes</span>
										</label>

										<label class="ig-safezone-switch">
											<input type="checkbox" checked data-toggle="grid">
											<span class="ig-switch-slider"></span>
											<span class="ig-switch-label">1:1 Profile Grid Crop Guide</span>
										</label>
									</div>

									<hr class="ig-sz-rule">

									<div class="ig-safezone-tips">
										<h4 class="ig-tips-title">Safe Zone Rule of Thumb:</h4>
										<ul class="ig-tips-list">
											<li><strong>Top 15% (220px):</strong> Keep clear for search &amp; header.</li>
											<li><strong>Bottom 20% (420px):</strong> Account username, caption, and audio bar.</li>
											<li><strong>Right 12% (120px):</strong> Like, comment, share, and audio disc icons.</li>
											<li><strong>Center 1080×1080:</strong> Appears in profile feed crop.</li>
										</ul>
									</div>

									<p class="ig-mk-hint" style="margin-top: 16px;">Runs 100% locally in your browser without uploading to any server.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq', 'reel-safe-zone-checker' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
