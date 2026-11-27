<?php
/**
 * Template part for displaying the Hero Section for Instagram to MP3 Converter
 *
 * @package savestory
 */
?>

<section class="hero-section hero-live-section" id="hero-section">
	<canvas class="hero-live-canvas" aria-hidden="true"></canvas>
	<div class="hero-inner-container">
		<!-- Top Pill Badge -->
		<div class="hero-badge">
			<span class="hero-badge-ig" aria-hidden="true"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/instagram.svg' ); ?>" alt="" width="18" height="18" /></span>
			<span class="hero-badge-text">Instagram Audio Downloader</span>
		</div>

		<!-- Main Headline -->
		<h1 class="hero-title">
			Convert Instagram Videos<br>
			Into High-Quality MP3
		</h1>

		<p class="hero-subtitle">Paste a public Instagram video or reel URL to extract the audio as an MP3. Fast, private, and no sign-up.</p>

		<!-- Search / URL Input Box Form -->
		<form class="hero-input-form" id="video-downloader-form" action="<?php echo esc_url( get_permalink() ); ?>" method="get" onsubmit="event.preventDefault();">
			<input type="hidden" id="savestory-tool-type" value="audio">
			<div class="hero-input-inner">
				<span class="hero-input-icon" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/link.svg' ); ?>" alt="" width="18" height="18" />
				</span>
				<input 
					type="url" 
					id="reel-url-input" 
					class="hero-input-field" 
					placeholder="Paste a public Instagram video URL" 
					aria-label="Paste a public Instagram video URL" 
					required 
					autocomplete="off" 
					spellcheck="false"
				/>
				<button type="submit" class="hero-btn-submit" id="hero-download-btn">
					<span>Convert to MP3</span>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<line x1="5" y1="12" x2="19" y2="12"></line>
						<polyline points="12 5 19 12 12 19"></polyline>
					</svg>
				</button>
			</div>
			<p class="hero-form-message" id="hero-form-message" hidden role="status" aria-live="polite"></p>
		</form>

		<!-- Trust Badges & Features Row -->
		<div class="hero-features-list">
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/no-account-needed.svg' ); ?>" alt="" width="20" height="20" />
				</span>
				<span class="hero-feature-text">No account needed</span>
			</div>
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/hd.svg' ); ?>" alt="" width="20" height="20" />
				</span>
				<span class="hero-feature-text">HD quality downloads</span>
			</div>
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/reel.svg' ); ?>" alt="" width="20" height="20" />
				</span>
				<span class="hero-feature-text">Works with public reels</span>
			</div>
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/quick.svg' ); ?>" alt="" width="20" height="20" />
				</span>
				<span class="hero-feature-text">Quick &amp; simple</span>
			</div>
		</div>
	</div>
</section>
