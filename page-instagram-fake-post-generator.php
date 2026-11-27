<?php
/**
 * Template Name: Fake Instagram Post Generator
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
					<span class="hero-badge-text">Fake Instagram Post Generator</span>
				</div>
				<h1 class="hero-title">Fake Instagram Post Generator</h1>
				<p class="hero-subtitle">Create a realistic mockup of an Instagram feed post. Customize the username, photo, likes, caption, and timestamp. Perfect for marketing previews, client decks, and teaching examples. Everything renders locally and downloads as a PNG.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page">
					<div class="ig-fake-shell" data-ig-fake-post>
						<div class="ig-fake-editor">
							<header class="ig-fake-col-head">
								<h2>Customize post</h2>
								<p>Build your mockup</p>
							</header>
							<div class="ig-fake-card">
								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-fake-username">Username</label>
									<input class="ig-fake-input" id="ig-fake-username" type="text" data-field="username" value="yourbrand" autocomplete="off" spellcheck="false">
								</div>

								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-fake-location">Location <em>(optional)</em></label>
									<input class="ig-fake-input" id="ig-fake-location" type="text" data-field="location" value="Los Angeles, California" autocomplete="off">
								</div>

								<div class="ig-fake-toggles">
									<div class="ig-fake-toggle-item">
										<span class="ig-fake-label">Verified badge</span>
										<button class="ig-fake-switch is-on" type="button" data-toggle="verified" role="switch" aria-checked="true" aria-label="Verified badge"></button>
									</div>
									<div class="ig-fake-toggle-item">
										<span class="ig-fake-label">Dark mode</span>
										<button class="ig-fake-switch is-on" type="button" data-toggle="dark" role="switch" aria-checked="true" aria-label="Dark mode"></button>
									</div>
								</div>

								<div class="ig-fake-field">
									<span class="ig-fake-label">Profile photo</span>
									<div class="ig-fake-file-row">
										<input class="ig-fake-file-input" type="file" accept="image/*" data-upload="profile">
										<button class="ig-fake-file-btn" type="button" data-pick="profile">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
											Upload
										</button>
										<button class="ig-fake-ghost" type="button" data-reset="profile">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path></svg>
											Reset
										</button>
									</div>
								</div>

								<div class="ig-fake-field">
									<span class="ig-fake-label">Post image</span>
									<div class="ig-fake-file-row">
										<input class="ig-fake-file-input" type="file" accept="image/*" data-upload="post">
										<button class="ig-fake-file-btn is-accent" type="button" data-pick="post">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
											Upload
										</button>
										<button class="ig-fake-ghost" type="button" data-reset="post">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path></svg>
											Remove
										</button>
									</div>
								</div>

								<div class="ig-fake-field">
									<span class="ig-fake-label">Image ratio</span>
									<div class="ig-fake-ratio" role="group" aria-label="Image ratio">
										<button class="ig-fake-ratio-btn" type="button" data-ratio="1:1" aria-pressed="false">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"></rect></svg>
											1:1 Square
										</button>
										<button class="ig-fake-ratio-btn is-on" type="button" data-ratio="4:5" aria-pressed="true">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"></rect></svg>
											4:5 Portrait
										</button>
									</div>
								</div>

								<div class="ig-fake-stats">
									<div class="ig-fake-field">
										<label class="ig-fake-label" for="ig-fake-likes">Likes</label>
										<input class="ig-fake-input" id="ig-fake-likes" type="text" data-field="likes" value="12,438" inputmode="numeric">
									</div>
									<div class="ig-fake-field">
										<label class="ig-fake-label" for="ig-fake-comments">Comments</label>
										<input class="ig-fake-input" id="ig-fake-comments" type="text" data-field="comments" value="128" inputmode="numeric">
									</div>
								</div>

								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-fake-caption">Caption</label>
									<textarea class="ig-fake-input ig-fake-textarea" id="ig-fake-caption" rows="3" data-field="caption">Golden hour never misses. New drops land Friday — comment WANT and I'll DM you the early-access link 🔥 #goldenhour #newdrop #streetwear</textarea>
								</div>

								<div class="ig-fake-field ig-fake-field-last">
									<label class="ig-fake-label" for="ig-fake-time">Timestamp</label>
									<input class="ig-fake-input" id="ig-fake-time" type="text" data-field="timestamp" value="2 hours ago">
								</div>
							</div>
						</div>

						<div class="ig-fake-preview-col">
							<header class="ig-fake-col-head">
								<h2>Live preview</h2>
								<p>See exactly what downloads</p>
							</header>
							<div class="ig-fake-preview-wrap">
								<div class="ig-fake-stage">
									<div class="ig-fake-post is-dark is-verified" data-preview id="ig-fake-post-preview">
										<div class="ig-fake-post-bar">
											<div class="ig-fake-post-user">
												<div class="ig-fake-avatar-ring">
													<div class="ig-fake-avatar" data-avatar>
														<img data-profile-img alt="" hidden>
														<span data-initials>Y</span>
													</div>
												</div>
												<div class="ig-fake-post-meta">
													<div class="ig-fake-name-row">
														<span class="ig-fake-uname" data-out-username>yourbrand</span>
														<svg class="ig-fake-verified" data-verified aria-hidden="true" fill="rgb(0, 149, 246)" height="12" width="12" viewBox="0 0 40 40"><path d="M19.998 3.094 14.638 0l-2.972 5.15H5.432v6.354L0 14.64 3.094 20 0 25.359l5.432 3.137v5.905h5.975L14.638 40l5.36-3.094L25.358 40l3.232-5.6h6.162v-6.01L40 25.359 36.905 20 40 14.641l-5.248-3.03v-6.46h-6.419L25.358 0l-5.36 3.094Zm7.415 11.225 2.254 2.287-11.43 11.5-6.835-6.93 2.244-2.258 4.587 4.581 9.18-9.18Z" fill-rule="evenodd"></path></svg>
													</div>
													<span class="ig-fake-loc" data-out-location>Los Angeles, California</span>
												</div>
											</div>
											<span class="ig-fake-more" aria-hidden="true">
												<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><circle cx="5" cy="12" r="1.7"></circle><circle cx="12" cy="12" r="1.7"></circle><circle cx="19" cy="12" r="1.7"></circle></svg>
											</span>
										</div>
										<div class="ig-fake-media is-portrait" data-media>
											<img data-post-img alt="" hidden>
											<div class="ig-fake-media-empty" data-media-empty>
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><path d="M21 15l-5-5L5 21"></path></svg>
												<span>Upload your post image</span>
											</div>
										</div>
										<div class="ig-fake-post-foot">
											<div class="ig-fake-actions">
												<div class="ig-fake-actions-left">
													<img class="ig-fake-ico" data-ico="like" width="24" height="24" alt="">
													<img class="ig-fake-ico" data-ico="comment" width="24" height="24" alt="">
													<img class="ig-fake-ico" data-ico="share" width="24" height="24" alt="">
												</div>
												<img class="ig-fake-ico" data-ico="save" width="24" height="24" alt="">
											</div>
											<div class="ig-fake-likes" data-out-likes>12,438 likes</div>
											<div class="ig-fake-caption" data-out-caption></div>
											<div class="ig-fake-view-comments" data-out-comments>View all 128 comments</div>
											<div class="ig-fake-time" data-out-time>2 hours ago</div>
										</div>
									</div>
								</div>
								<button class="ig-fake-download" type="button" data-download>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									<span data-download-label>Download mockup</span>
								</button>
							</div>
						</div>
					</div>
					<p class="comment-dm-disclaimer">This is a local mockup for previews and decks. It is not posted to Instagram and does not connect to any Instagram account.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'fake-post-generator' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
