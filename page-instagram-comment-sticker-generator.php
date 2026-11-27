<?php
/**
 * Template Name: Instagram Comment Sticker Generator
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
					<span class="hero-badge-text">Instagram Comment Sticker Generator</span>
				</div>
				<h1 class="hero-title">Instagram Comment Sticker Generator</h1>
				<p class="hero-subtitle">Pin a comment-style card onto a Reel or TikTok, then answer it on camera. This generator makes that bubble for you and exports it as a transparent PNG for any video editor.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-sticker-page">
					<div class="ig-fake-shell ig-sticker-shell" data-ig-sticker>
						<div class="ig-fake-editor">
							<header class="ig-fake-col-head">
								<h2>Customize sticker</h2>
								<p>Design your comment bubble</p>
							</header>
							<div class="ig-fake-card ig-sticker-card">
								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-st-user">Username</label>
									<input class="ig-fake-input" id="ig-st-user" type="text" data-field="username" value="sofia.creates" autocomplete="off" spellcheck="false">
								</div>
								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-st-text">Comment text</label>
									<textarea class="ig-fake-input ig-fake-textarea" id="ig-st-text" rows="2" data-field="comment">Can you do a tutorial on this? 🙏</textarea>
								</div>
								<div class="ig-fake-field">
									<span class="ig-fake-label">Avatar</span>
									<div class="ig-fake-file-row">
										<input class="ig-fake-file-input" type="file" accept="image/*" data-upload="avatar">
										<button class="ig-fake-file-btn" type="button" data-pick="avatar">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
											Upload
										</button>
										<button class="ig-fake-ghost" type="button" data-reset="avatar">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path></svg>
											Reset
										</button>
									</div>
								</div>

								<div class="ig-fake-toggles">
									<div class="ig-fake-toggle-item">
										<span class="ig-fake-label">Verified badge</span>
										<button class="ig-fake-switch is-on" type="button" data-toggle="verified" role="switch" aria-checked="true" aria-label="Verified badge"></button>
									</div>
									<div class="ig-fake-toggle-item">
										<span class="ig-fake-label">Dark bubble</span>
										<button class="ig-fake-switch is-on" type="button" data-toggle="dark" role="switch" aria-checked="true" aria-label="Dark bubble"></button>
									</div>
								</div>

								<div class="ig-st-sliders">
									<div class="ig-mk-slider">
										<div class="ig-mk-slider-head"><span class="ig-fake-label">Corner radius</span><span class="ig-mk-val" data-val="radius">26px</span></div>
										<input class="ig-st-range" type="range" min="0" max="40" value="26" data-range="radius">
									</div>
									<div class="ig-mk-slider">
										<div class="ig-mk-slider-head"><span class="ig-fake-label">Font size</span><span class="ig-mk-val" data-val="font">17px</span></div>
										<input class="ig-st-range" type="range" min="12" max="24" value="17" data-range="font">
									</div>
								</div>

								<hr class="ig-fake-rule">

								<div class="ig-st-row">
									<span class="ig-fake-label">Transparent PNG export</span>
									<button class="ig-fake-switch is-on" type="button" data-toggle="transparent" role="switch" aria-checked="true" aria-label="Transparent PNG export"></button>
								</div>
								<div class="ig-st-row ig-st-row-accent">
									<span class="ig-fake-label">Add reply thread</span>
									<button class="ig-fake-switch is-on" type="button" data-toggle="reply" role="switch" aria-checked="true" aria-label="Add reply thread"></button>
								</div>
								<div class="ig-mk-reply" data-reply-fields>
									<div class="ig-fake-field">
										<label class="ig-fake-label" for="ig-st-ruser">Reply username</label>
										<input class="ig-fake-input" id="ig-st-ruser" type="text" data-field="replyUser" value="yourbrand" autocomplete="off">
									</div>
									<div class="ig-fake-field ig-fake-field-last">
										<label class="ig-fake-label" for="ig-st-rtext">Reply text</label>
										<textarea class="ig-fake-input ig-fake-textarea" id="ig-st-rtext" rows="2" data-field="replyText">Yes! Dropping it this Friday 🎬</textarea>
									</div>
								</div>
							</div>
						</div>

						<div class="ig-fake-preview-col">
							<header class="ig-fake-col-head">
								<h2>Live preview</h2>
								<p>What you see is what you get</p>
							</header>
							<div class="ig-sticker-preview">
								<div class="ig-sticker-stage">
									<div class="ig-sticker-stage-bg" aria-hidden="true"></div>
									<div class="ig-st-export" data-preview>
										<div class="ig-st-bubble is-dark is-verified" data-main>
											<div class="ig-st-avatar">
												<img data-avatar-img alt="" hidden>
												<span data-initials>S</span>
											</div>
											<div class="ig-st-body">
												<div class="ig-st-meta">
													<span data-out-user>sofia.creates</span>
													<svg class="ig-st-verified" viewBox="0 0 40 40" width="12" height="12" aria-label="Verified"><path d="M19.998 3.094 14.638 0l-2.972 5.15H5.432v6.354L0 14.64 3.094 20 0 25.359l5.432 3.137v5.905h5.975L14.638 40l5.36-3.094L25.358 40l3.232-5.6h6.162v-6.01L40 25.359 36.905 20 40 14.641l-5.248-3.03v-6.46h-6.419L25.358 0l-5.36 3.094Zm7.415 11.225 2.254 2.287-11.43 11.5-6.835-6.93 2.244-2.258 4.587 4.581 9.18-9.18Z" fill-rule="evenodd"></path></svg>
												</div>
												<div class="ig-st-copy" data-out-comment>Can you do a tutorial on this? 🙏</div>
											</div>
										</div>
										<div class="ig-st-bubble is-dark ig-st-reply" data-reply>
											<div class="ig-st-avatar ig-st-avatar-sm"><span data-reply-initials>Y</span></div>
											<div class="ig-st-body">
												<div class="ig-st-meta"><span data-out-ruser>yourbrand</span></div>
												<div class="ig-st-copy" data-out-rtext>Yes! Dropping it this Friday 🎬</div>
											</div>
										</div>
									</div>
								</div>
								<p class="ig-sticker-hint">The gradient background is preview-only and will not be in the download.</p>
								<button class="ig-fake-download ig-sticker-download" type="button" data-download>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									<span data-download-label>Download sticker PNG</span>
								</button>
							</div>
						</div>
					</div>
					<p class="comment-dm-disclaimer">This sticker is built in your browser. It is not posted to Instagram and does not connect to any account.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'comment-sticker-generator' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
