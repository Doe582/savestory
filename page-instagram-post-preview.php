<?php
/**
 * Template Name: Instagram Post Preview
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
					<span class="hero-badge-text">Instagram Post Preview</span>
				</div>
				<h1 class="hero-title">Instagram <span>Post Preview</span></h1>
				<p class="hero-subtitle">Upload once. See exactly how your content looks on mobile, desktop, and your profile grid before you post.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-prev-page">
					<div class="ig-fake-shell ig-prev-shell" data-ig-preview data-focus="mobile">
						<div class="ig-prev-editor">
							<div class="ig-prev-step">
								<span>01</span>
								<div>
									<h2>Add your content</h2>
									<p>Photo, video, or carousel</p>
								</div>
							</div>
							<span class="ig-fake-label">Content type</span>
							<div class="ig-prev-types" data-types>
								<button type="button" class="is-on" data-type="Post">Post</button>
								<button type="button" data-type="Carousel">Carousel</button>
								<button type="button" data-type="Reel">Reel</button>
							</div>
							<div class="ig-fake-field">
								<div class="ig-mk-slider-head">
									<label class="ig-fake-label" for="prev-cap">Caption</label>
									<span class="ig-mk-val" data-cap-count>0 / 2,200</span>
								</div>
								<textarea class="ig-fake-input ig-fake-textarea" id="prev-cap" rows="5" maxlength="2200" data-caption placeholder="Paste your Instagram caption here..."></textarea>
								<p class="ig-mk-mini">Your caption is previewed locally and is never uploaded.</p>
							</div>
							<div class="ig-mk-drop ig-mk-drop-sm" data-drop>
								<h3 data-drop-title>Drop an image or video here</h3>
								<p>JPG, PNG,<br>WebP, GIF,<br>MP4</p>
								<button class="ig-mk-btn-grad ig-mk-btn-sm" type="button" data-pick>Choose file</button>
								<input class="ig-fake-file-input" type="file" accept="image/*,video/mp4" data-upload>
							</div>
							<div class="ig-prev-files" data-files hidden>
								<div class="ig-mk-slider-head"><span class="ig-fake-label">Selected media</span><button class="ig-fake-ghost ig-mk-danger" type="button" data-clear>Clear all</button></div>
								<div class="ig-prev-thumbs" data-thumbs></div>
							</div>
						</div>
						<div class="ig-prev-right">
							<div class="ig-prev-right-head">
								<div class="ig-prev-step">
									<span class="is-dark">02</span>
									<div>
										<h2>Preview</h2>
										<p data-view-label>Mobile post · 4:5</p>
									</div>
								</div>
								<div class="ig-prev-switch" data-views>
									<button type="button" class="is-on" data-view="Mobile">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="7" y="2" width="10" height="20" rx="2"></rect><line x1="11" y1="18" x2="13" y2="18"></line></svg>
										Mobile
									</button>
									<button type="button" data-view="Desktop">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
										Desktop
									</button>
									<button type="button" data-view="Grid">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect></svg>
										Grid
									</button>
								</div>
							</div>
							<div class="ig-prev-stage">
								<div class="ig-prev-compose">
									<div class="ig-phone" data-mobile>
										<div class="ig-phone-status"><span>9:41</span></div>
										<div class="ig-phone-reel" data-reel hidden>
											<div class="ig-phone-reel-top">Reels</div>
											<div class="ig-phone-media" data-reel-media></div>
											<div class="ig-phone-reel-side">
												<span>♥</span><small>1,234</small>
												<span>💬</span>
												<span>↗</span>
											</div>
											<div class="ig-phone-reel-bot">
												<strong>yourbrand</strong>
												<p data-reel-cap>Add a caption to see how it looks here...</p>
											</div>
										</div>
										<div class="ig-phone-feed" data-feed>
											<div class="ig-phone-ig">Instagram</div>
											<div class="ig-phone-user"><b>yourbrand</b></div>
											<div class="ig-phone-media" data-feed-media></div>
											<div class="ig-phone-acts" aria-hidden="true">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 1 0-0-7.8z"></path></svg>
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
											</div>
											<div class="ig-phone-dots" data-dots></div>
											<div class="ig-phone-likes">1,234 likes</div>
											<p class="ig-phone-cap"><b>yourbrand</b> <span data-feed-cap>Add a caption to see how it looks here.</span></p>
										</div>
									</div>
									<div class="ig-desk is-hidden" data-desktop>
										<div class="ig-desk-media" data-desk-media></div>
										<div class="ig-desk-side">
											<div class="ig-desk-user"><b>yourbrand</b></div>
											<p data-desk-cap>Add a caption to see how it looks here.</p>
										</div>
									</div>
									<div class="ig-grid-prev is-hidden" data-grid>
										<div class="ig-grid-prev-cell"></div>
										<div class="ig-grid-prev-cell"></div>
										<div class="ig-grid-prev-cell"></div>
										<div class="ig-grid-prev-cell"></div>
										<div class="ig-grid-prev-cell is-main" data-grid-main></div>
										<div class="ig-grid-prev-cell"></div>
										<div class="ig-grid-prev-cell"></div>
										<div class="ig-grid-prev-cell"></div>
										<div class="ig-grid-prev-cell"></div>
									</div>
								</div>
							</div>
							<div class="ig-prev-sizes">
								<div>
									<span class="ig-fake-label">Choose a post size</span>
									<p class="ig-mk-mini">Click a format to update the preview.</p>
								</div>
								<div class="ig-prev-size-btns" data-sizes>
									<button type="button" class="is-on" data-size="4:5"><strong>Portrait</strong><span>1080 × 1350</span></button>
									<button type="button" data-size="1:1"><strong>Square</strong><span>1080 × 1080</span></button>
									<button type="button" data-size="1.91:1"><strong>Landscape</strong><span>1080 × 566</span></button>
									<button type="button" data-size="9:16"><strong>Story-style</strong><span>1080 × 1920</span></button>
								</div>
							</div>
							<p class="ig-mk-hint" data-item-label></p>
						</div>
					</div>
					<p class="comment-dm-disclaimer">This is a local preview. It is not posted to Instagram.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'post-preview' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
