<?php
/**
 * Template Name: Instagram Post Mockup for Desktop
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
					<span class="hero-badge-text">Instagram Post Mockup for Desktop</span>
				</div>
				<h1 class="hero-title">Instagram Post Mockup for Desktop</h1>
				<p class="hero-subtitle">Build a realistic desktop lightbox mockup of an Instagram post. Customize the image, caption, and comment thread, then download the entire modal as a PNG. Perfect for presentations and portfolio displays.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-modal-page">
					<div class="ig-fake-shell ig-fake-shell-stack" data-ig-post-modal>
						<div class="ig-fake-editor">
							<header class="ig-fake-col-head">
								<h2>Customize modal</h2>
								<p>Build your desktop mockup</p>
							</header>
							<div class="ig-fake-card">
								<div class="ig-fake-stats ig-fake-stats-3">
									<div class="ig-fake-field">
										<label class="ig-fake-label" for="ig-mod-user">Username</label>
										<input class="ig-fake-input" id="ig-mod-user" type="text" data-field="username" value="yourbrand" autocomplete="off" spellcheck="false">
									</div>
									<div class="ig-fake-field">
										<label class="ig-fake-label" for="ig-mod-likes">Likes</label>
										<input class="ig-fake-input" id="ig-mod-likes" type="text" data-field="likes" value="8,742">
									</div>
									<div class="ig-fake-field">
										<label class="ig-fake-label" for="ig-mod-time">Timestamp</label>
										<input class="ig-fake-input" id="ig-mod-time" type="text" data-field="timestamp" value="March 14">
									</div>
								</div>
								<div class="ig-mod-row">
									<div class="ig-fake-toggles ig-mod-toggle-card">
										<div class="ig-fake-toggle-item">
											<span class="ig-fake-label">Verified badge</span>
											<button class="ig-fake-switch is-on" type="button" data-toggle="verified" role="switch" aria-checked="true" aria-label="Verified badge"></button>
										</div>
									</div>
									<div class="ig-fake-toggles ig-mod-toggle-card">
										<div class="ig-fake-toggle-item">
											<span class="ig-fake-label">Dark mode</span>
											<button class="ig-fake-switch" type="button" data-toggle="dark" role="switch" aria-checked="false" aria-label="Dark mode"></button>
										</div>
									</div>
									<div class="ig-fake-field">
										<span class="ig-fake-label">Profile photo</span>
										<div class="ig-fake-file-row">
											<input class="ig-fake-file-input" type="file" accept="image/*" data-upload="profile">
											<button class="ig-fake-file-btn" type="button" data-pick="profile">Upload</button>
											<button class="ig-fake-ghost" type="button" data-reset="profile">Reset</button>
										</div>
									</div>
									<div class="ig-fake-field">
										<span class="ig-fake-label">Post image</span>
										<div class="ig-fake-file-row">
											<input class="ig-fake-file-input" type="file" accept="image/*" data-upload="post">
											<button class="ig-fake-file-btn is-accent" type="button" data-pick="post">Upload</button>
											<button class="ig-fake-ghost" type="button" data-reset="post">Remove</button>
										</div>
									</div>
								</div>
								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-mod-caption">Caption</label>
									<textarea class="ig-fake-input ig-fake-textarea" id="ig-mod-caption" rows="2" data-field="caption">Behind the scenes from yesterday's shoot 📸 Full story in the newsletter — link in bio.</textarea>
								</div>
								<hr class="ig-fake-rule">
								<h3 class="ig-mod-comments-title">Add comments</h3>
								<div class="ig-mod-add">
									<div>
										<label class="ig-fake-label" for="ig-mod-cuser">Username</label>
										<input class="ig-fake-input" id="ig-mod-cuser" type="text" data-new="user" placeholder="username">
									</div>
									<div class="ig-mod-add-text">
										<label class="ig-fake-label" for="ig-mod-ctext">Comment text</label>
										<input class="ig-fake-input" id="ig-mod-ctext" type="text" data-new="text" placeholder="comment text...">
									</div>
									<div>
										<label class="ig-fake-label" for="ig-mod-clikes">Likes</label>
										<input class="ig-fake-input" id="ig-mod-clikes" type="text" data-new="likes" placeholder="0">
									</div>
									<div>
										<label class="ig-fake-label" for="ig-mod-ctime">Time</label>
										<input class="ig-fake-input" id="ig-mod-ctime" type="text" data-new="time" placeholder="1m">
									</div>
									<button class="ig-mod-add-btn" type="button" data-add-comment aria-label="Add comment">+</button>
								</div>
								<div class="ig-mod-list" data-comment-list></div>
							</div>
						</div>

						<div class="ig-fake-preview-col">
							<header class="ig-fake-col-head">
								<h2>Live preview</h2>
								<p>See exactly what downloads</p>
							</header>
							<div class="ig-fake-preview-wrap">
								<div class="ig-fake-stage ig-mod-stage">
									<div class="ig-mod-frame" data-preview id="ig-post-modal-preview">
										<img class="ig-mod-close" data-ico="close" width="24" height="24" alt="">
										<div class="ig-mod-box is-light is-verified">
											<div class="ig-mod-media" data-media>
												<img data-post-img alt="" hidden>
												<div class="ig-mod-media-empty" data-media-empty>Upload an image</div>
											</div>
											<div class="ig-mod-side">
												<div class="ig-mod-head">
													<div class="ig-mod-head-user">
														<div class="ig-mod-avatar">
															<img data-profile-img alt="" hidden>
															<span data-initials>Y</span>
														</div>
														<span class="ig-mod-uname" data-out-username>yourbrand</span>
														<svg class="ig-mod-verified" data-verified aria-hidden="true" fill="rgb(0, 149, 246)" height="12" width="12" viewBox="0 0 40 40"><path d="M19.998 3.094 14.638 0l-2.972 5.15H5.432v6.354L0 14.64 3.094 20 0 25.359l5.432 3.137v5.905h5.975L14.638 40l5.36-3.094L25.358 40l3.232-5.6h6.162v-6.01L40 25.359 36.905 20 40 14.641l-5.248-3.03v-6.46h-6.419L25.358 0l-5.36 3.094Zm7.415 11.225 2.254 2.287-11.43 11.5-6.835-6.93 2.244-2.258 4.587 4.581 9.18-9.18Z" fill-rule="evenodd"></path></svg>
													</div>
													<img class="ig-mod-ico" data-ico="more" width="20" height="20" alt="">
												</div>
												<div class="ig-mod-thread" data-thread></div>
												<div class="ig-mod-actions">
													<div class="ig-mod-actions-row">
														<div class="ig-mod-actions-left">
															<img class="ig-mod-ico" data-ico="like" width="24" height="24" alt="">
															<img class="ig-mod-ico" data-ico="comment" width="24" height="24" alt="">
															<img class="ig-mod-ico" data-ico="share" width="24" height="24" alt="">
														</div>
														<img class="ig-mod-ico" data-ico="save" width="24" height="24" alt="">
													</div>
													<div class="ig-mod-likes" data-out-likes>8,742 likes</div>
													<div class="ig-mod-stamp" data-out-stamp>March 14</div>
												</div>
												<div class="ig-mod-compose">
													<img class="ig-mod-ico" data-ico="smile" width="24" height="24" alt="">
													<span class="ig-mod-placeholder">Add a comment...</span>
													<span class="ig-mod-post">Post</span>
												</div>
											</div>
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
					<p class="comment-dm-disclaimer">This is a local mockup for presentations. It is not posted to Instagram and does not connect to any Instagram account.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'post-mockup-desktop' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
