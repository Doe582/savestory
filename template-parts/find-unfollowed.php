<?php
/**
 * Template part for displaying the "find-unfollowed" cards container
 *
 * @package savestory
 */
?>

<section class="find-unfollowed" id="find-unfollowed">
	<div class="find-unfollowed-container">

		<!-- Compare Instagram Data Cards Row -->
		<div class="unfollowers-cards-row">

			<!-- 1. Previous Instagram Data Card -->
			<div class="unfollowers-card">
				<span class="unfollowers-card-step">1. PREVIOUS INSTAGRAM DATA</span>
				<div class="unfollowers-upload-icon-box" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
						<polyline points="17 8 12 3 7 8"/>
						<line x1="12" y1="3" x2="12" y2="15"/>
					</svg>
				</div>
				<h3 class="unfollowers-card-title">Upload your older ZIP export</h3>
				<p class="unfollowers-card-desc">
					Add your earlier Instagram data snapshot to compare follower changes over time
				</p>
				<input type="file" id="prev-export-file" class="unfollowers-file-input" accept=".zip" hidden />
				<label for="prev-export-file" class="unfollowers-choose-btn" id="prev-export-label">
					<span>Choose File</span>
				</label>
			</div>

			<!-- Center Swap / Exchange Icon Box -->
			<div class="unfollowers-swap-icon-box" aria-hidden="true">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
					<line x1="20" y1="8" x2="5" y2="8"></line>
					<polyline points="9 4 5 8 9 12"></polyline>
					<line x1="4" y1="16" x2="19" y2="16"></line>
					<polyline points="15 12 19 16 15 20"></polyline>
				</svg>
			</div>

			<!-- 2. Current Instagram Data Card -->
			<div class="unfollowers-card">
				<span class="unfollowers-card-step">2. CURRENT INSTAGRAM DATA</span>
				<div class="unfollowers-upload-icon-box" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
						<polyline points="17 8 12 3 7 8"/>
						<line x1="12" y1="3" x2="12" y2="15"/>
					</svg>
				</div>
				<h3 class="unfollowers-card-title">Upload your latest ZIP export</h3>
				<p class="unfollowers-card-desc">
					Add your recent Instagram export to identify new follower updates and unfollowers.
				</p>
				<input type="file" id="current-export-file" class="unfollowers-file-input" accept=".zip" hidden />
				<label for="current-export-file" class="unfollowers-choose-btn" id="current-export-label">
					<span>Choose File</span>
				</label>
			</div>

		</div><!-- .unfollowers-cards-row -->

		<!-- Compare Exports Button -->
		<div class="unfollowers-action-row">
			<button type="button" class="btn-compare-exports" id="btn-compare-exports">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="m15 4-1.5 3.5a1.5 1.5 0 0 1-1 1L9 10l3.5 1.5a1.5 1.5 0 0 1 1 1L15 16l1.5-3.5a1.5 1.5 0 0 1 1-1L21 10l-3.5-1.5a1.5 1.5 0 0 1-1-1Z"/>
					<path d="m6 15-.8 1.8a1 1 0 0 1-.6.6L3 18l1.6.6a1 1 0 0 1 .6.6l.8 1.8.8-1.8a1 1 0 0 1 .6-.6L9 18l-1.6-.6a1 1 0 0 1-.6-.6Z"/>
				</svg>
				<span>Compare Exports</span>
			</button>
			<button type="button" class="btn-download-unfollowers" id="btn-download-unfollowers" hidden>
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
					<polyline points="7 10 12 15 17 10"/>
					<line x1="12" y1="15" x2="12" y2="3"/>
				</svg>
				<span>Download File</span>
			</button>
		</div>

		<p class="unfollowers-form-message" id="unfollowers-form-message" hidden role="status" aria-live="polite"></p>

		<div class="unfollowers-results" id="unfollowers-results" hidden>
			<h2 class="unfollowers-results-heading" id="unfollowers-results-heading">Who unfollowed you</h2>
			<p class="unfollowers-results-sub" id="unfollowers-results-sub"></p>
			<div class="unfollowers-stats" id="unfollowers-stats"></div>
			<div class="unfollowers-result-tabs" id="unfollowers-result-tabs"></div>
			<ul class="unfollowers-list" id="unfollowers-list"></ul>
		</div>

	</div><!-- .find-unfollowed-container -->
</section><!-- .find-unfollowed -->
