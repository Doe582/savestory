<?php
/**
 * Template part for displaying the Hero Section
 *
 * @package savestory
 */
?>

<section class="hero-section hero-live-section" id="hero-section">
	<canvas class="hero-live-canvas" aria-hidden="true"></canvas>
	<div class="hero-inner-container">
		<div class="hero-badge">
			<span class="hero-badge-ig" aria-hidden="true"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/instagram.svg' ); ?>" alt="" width="18" height="18" /></span>
			<span class="hero-badge-text">Instagram Reels Downloader</span>
		</div>

		<h1 class="hero-title">
			Download Instagram Reels<br>
			Instantly in High Quality
		</h1>

		<p class="hero-subtitle">Save public Instagram reels in the clearest available quality. Paste a link and download in a few seconds.</p>

		<form class="hero-input-form" id="reel-downloader-form" action="<?php echo esc_url( get_permalink() ); ?>" method="get" onsubmit="event.preventDefault();">
			<div class="hero-input-inner">
				<span class="hero-input-icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>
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
					<span>Download Reel</span>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M5 12h14m-6-6 6 6-6 6"/>
					</svg>
				</button>
			</div>
			<p class="hero-form-message" id="hero-form-message" hidden role="status" aria-live="polite"></p>
		</form>

		<div class="hero-features-list">
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M3 20c0-3.3 2.7-6 6-6 1.3 0 2.5.4 3.4 1.1"/><circle cx="17" cy="17" r="3.5"/><path d="m15.4 17 1.2 1.2 2-2.2"/></svg>
				</span>
				<span class="hero-feature-text">No account needed</span>
			</div>
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4M8 8v5m0-2.5h3m0-2.5v5"/></svg>
				</span>
				<span class="hero-feature-text">HD quality downloads</span>
			</div>
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="4"/><path d="M4 8h16M9 3l3 5M14 3l3 5M10.5 12.5v4l3.5-2z"/></svg>
				</span>
				<span class="hero-feature-text">Works with public reels</span>
			</div>
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="14" cy="12" r="6.5"/><path d="M14 8.5V12l2.2 1.5M2 9h4M1 12h3M2 15h4"/></svg>
				</span>
				<span class="hero-feature-text">Quick &amp; simple</span>
			</div>
		</div>
	</div>
</section>
