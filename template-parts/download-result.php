<?php
/**
 * Template part for displaying the Video Downloader Result / Workspace Card
 *
 * Hidden until a public Instagram URL is processed.
 *
 * @package savestory
 */
?>

<div class="download-workspace-container is-hidden" id="download-workspace-container" hidden>
	<div class="download-workspace-card">

		<!-- Top Header: Title and Download Another Button -->
		<div class="workspace-header">
			<div class="workspace-title-group">
				<div class="workspace-icon-badge" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/videoplayer.svg' ); ?>" alt="" width="24" height="24" />
				</div>
				<div class="workspace-title-text">
					<h2 class="workspace-heading">Video downloader</h2>
					<p class="workspace-subheading">Public capture workspace</p>
				</div>
			</div>

			<button type="button" class="btn-download-another" id="btn-download-another">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/images/refresh.svg' ); ?>" alt="" width="16" height="16" aria-hidden="true" />
				<span>Download Another</span>
			</button>
		</div>

		<!-- Video Player Section -->
		<div class="workspace-video-wrapper" id="workspace-video-wrapper">
			<video
				id="workspace-video"
				class="workspace-video-media"
				playsinline
				preload="metadata"
				poster="<?php echo esc_url( get_template_directory_uri() . '/images/preview-sample.jpg' ); ?>"
			></video>



			<!-- Video Custom Controls Bar Overlay -->
			<div class="workspace-video-controls">
				<div class="video-controls-top">
					<div class="video-controls-left">
						<button type="button" class="video-ctrl-btn" id="video-play-btn" aria-label="Play">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="#ffffff" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<polygon points="5 3 19 12 5 21 5 3"></polygon>
							</svg>
						</button>
						<span class="video-time-display" id="video-time-display">00:00 / 00:00</span>
					</div>

					<div class="video-controls-right">
						<button type="button" class="video-ctrl-btn" id="video-mute-btn" aria-label="Mute">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
								<path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
							</svg>
						</button>
						<button type="button" class="video-ctrl-btn" id="video-fullscreen-btn" aria-label="Fullscreen">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path>
							</svg>
						</button>
						<div class="video-more-wrap">
							<button type="button" class="video-ctrl-btn" id="video-more-btn" aria-label="More options" aria-expanded="false" aria-haspopup="true">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
									<circle cx="12" cy="5" r="1.5"></circle>
									<circle cx="12" cy="12" r="1.5"></circle>
									<circle cx="12" cy="19" r="1.5"></circle>
								</svg>
							</button>
							<div class="video-more-menu" id="video-more-menu" role="menu">
								<button type="button" class="video-more-item" id="video-menu-download" role="menuitem">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
										<polyline points="7 10 12 15 17 10"></polyline>
										<line x1="12" y1="15" x2="12" y2="3"></line>
									</svg>
									<span>Download (Video+Audio)</span>
								</button>
							</div>
						</div>
					</div>
				</div>

				<!-- Progress bar scrubber -->
				<div class="video-progressbar-track" id="video-progressbar-track">
					<div class="video-progressbar-fill" id="video-progressbar-fill" style="width: 0%;"></div>
				</div>
			</div>
		</div>

		<!-- Photo Grid Section (Hidden by default, populated via JS) -->
		<div class="workspace-photo-wrapper" id="workspace-photo-wrapper" hidden></div>

		<!-- Audio Converter Section (Hidden by default, populated via JS) -->
		<div class="workspace-audio-wrapper" id="workspace-audio-wrapper" hidden></div>

		<!-- Account & Caption Information Box -->
		<div class="workspace-caption-card">
			<div class="caption-card-header">
				<div class="caption-author-group">
					<div class="caption-author-avatar" aria-hidden="true">
						<?php
						$is_threads_card = is_page( 'threads-video-image-downloader' ) || ( get_post() && false !== strpos( (string) get_post()->post_name, 'threads' ) );
						$caption_logo    = $is_threads_card ? '/images/threads.svg' : '/images/instagram.svg';
						?>
						<img src="<?php echo esc_url( get_template_directory_uri() . $caption_logo ); ?>" alt="" width="22" height="22" />
					</div>
					<div class="caption-author-details">
						<span class="caption-author-handle" id="caption-author-handle"><?php echo $is_threads_card ? '@threads' : '@instagram'; ?></span>
						<span class="caption-audio-title" id="caption-audio-title">Original Audio</span>
					</div>
				</div>

				<button type="button" class="btn-copy-caption" id="btn-copy-caption">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
						<path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
					</svg>
					<span class="copy-btn-text">Copy Caption</span>
				</button>
			</div>

			<!-- Caption text area -->
			<div class="caption-content-box">
				<p class="caption-text-body" id="caption-text-body"></p>
			</div>
		</div>

		<!-- Segmented Filter Tabs (Both / Only Video / Only Audio) -->
		<div class="workspace-tabs-switcher" role="tablist">
			<button type="button" class="tab-btn active" role="tab" aria-selected="true" data-tab="both">
				<span class="tab-btn-icon" aria-hidden="true">
					<?php echo file_get_contents( get_template_directory() . '/images/both.svg' ); ?>
				</span>
				<span>Both (Video+Audio)</span>
			</button>

			<button type="button" class="tab-btn" role="tab" aria-selected="false" data-tab="video">
				<span class="tab-btn-icon" aria-hidden="true">
					<?php echo file_get_contents( get_template_directory() . '/images/only-video.svg' ); ?>
				</span>
				<span>Only Video</span>
			</button>

			<button type="button" class="tab-btn" role="tab" aria-selected="false" data-tab="audio">
				<span class="tab-btn-icon" aria-hidden="true">
					<?php echo file_get_contents( get_template_directory() . '/images/audio.svg' ); ?>
				</span>
				<span>Only Audio</span>
			</button>
		</div>

		<!-- Quality Options Header -->
		<div class="quality-list-header">
			<span class="quality-list-title" id="quality-list-title">Video + Audio Qualities</span>
			<span class="quality-list-badge" id="quality-list-badge">Complete (.mp4)</span>
		</div>

		<!-- Quality Options List (filled after extract) -->
		<div class="quality-items-container" id="quality-items-container"></div>

		<!-- Footer Guarantee Note -->
		<p class="workspace-guarantee-note" id="workspace-guarantee-note">
			Downloaded file is full video with sound without watermarks.
		</p>

	</div><!-- .download-workspace-card -->
</div><!-- .download-workspace-container -->
