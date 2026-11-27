<?php
/**
 * Template Name: Fake Instagram Profile Generator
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
					<span class="hero-badge-text">Fake Instagram Profile Generator</span>
				</div>
				<h1 class="hero-title">Fake Instagram Profile Generator</h1>
				<p class="hero-subtitle">This generator builds the whole profile page: username, verified badge, follower counts, bio, story highlights, and a 3×3 grid. Perfect for app demos, client work, and media-literacy lessons. Exports as a PNG.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page">
					<div class="ig-fake-shell" data-ig-fake-profile>
						<div class="ig-fake-editor">
							<header class="ig-fake-col-head">
								<h2>Customize profile</h2>
								<p>Build your mockup</p>
							</header>
							<div class="ig-fake-card ig-fake-card-scroll">
								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-prof-username">Username</label>
									<input class="ig-fake-input" id="ig-prof-username" type="text" data-field="username" value="yourbrand" autocomplete="off" spellcheck="false">
								</div>
								<div class="ig-fake-toggles">
									<div class="ig-fake-toggle-item">
										<span class="ig-fake-label">Verified badge</span>
										<button class="ig-fake-switch is-on" type="button" data-toggle="verified" role="switch" aria-checked="true" aria-label="Verified badge"></button>
									</div>
									<div class="ig-fake-toggle-item">
										<span class="ig-fake-label">Dark mode</span>
										<button class="ig-fake-switch" type="button" data-toggle="dark" role="switch" aria-checked="false" aria-label="Dark mode"></button>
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
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path></svg>
											Reset
										</button>
									</div>
								</div>
								<div class="ig-fake-stats ig-fake-stats-3">
									<div class="ig-fake-field">
										<label class="ig-fake-label" for="ig-prof-posts">Posts</label>
										<input class="ig-fake-input ig-fake-input-center" id="ig-prof-posts" type="text" data-field="posts" value="127">
									</div>
									<div class="ig-fake-field">
										<label class="ig-fake-label" for="ig-prof-followers">Followers</label>
										<input class="ig-fake-input ig-fake-input-center" id="ig-prof-followers" type="text" data-field="followers" value="24.5K">
									</div>
									<div class="ig-fake-field">
										<label class="ig-fake-label" for="ig-prof-following">Following</label>
										<input class="ig-fake-input ig-fake-input-center" id="ig-prof-following" type="text" data-field="following" value="812">
									</div>
								</div>
								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-prof-name">Display name</label>
									<input class="ig-fake-input" id="ig-prof-name" type="text" data-field="displayName" value="Your Brand">
								</div>
								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-prof-cat">Category label <em>(optional)</em></label>
									<input class="ig-fake-input" id="ig-prof-cat" type="text" data-field="category" value="Digital creator">
								</div>
								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-prof-bio">Bio</label>
									<textarea class="ig-fake-input ig-fake-textarea" id="ig-prof-bio" rows="3" data-field="bio">Helping creators grow on Instagram 🚀
DM "START" for a free audit</textarea>
								</div>
								<div class="ig-fake-field">
									<label class="ig-fake-label" for="ig-prof-link">Link <em>(optional)</em></label>
									<input class="ig-fake-input" id="ig-prof-link" type="text" data-field="link" value="instantdm.com">
								</div>
								<div class="ig-fake-field">
									<span class="ig-fake-label">Story highlights (up to 5)</span>
									<div class="ig-prof-hl-list" data-highlights>
										<?php
										$hl_titles = array( 'Travel', 'Food', 'BTS', 'Highlight title', 'Highlight title' );
										foreach ( $hl_titles as $i => $title ) :
											?>
										<div class="ig-prof-hl-row" data-hl="<?php echo (int) $i; ?>">
											<input class="ig-fake-input ig-prof-hl-title" type="text" value="<?php echo esc_attr( $title ); ?>" data-hl-title>
											<input class="ig-fake-file-input" type="file" accept="image/*" data-hl-cover>
											<button class="ig-fake-file-btn" type="button" data-hl-pick>Cover</button>
											<button class="ig-prof-hl-clear" type="button" data-hl-clear aria-label="Clear highlight">&times;</button>
										</div>
										<?php endforeach; ?>
									</div>
								</div>
								<div class="ig-fake-field ig-fake-field-last">
									<span class="ig-fake-label">Post grid <em>(click a square to upload)</em></span>
									<div class="ig-prof-grid-edit">
										<?php for ( $g = 0; $g < 9; $g++ ) : ?>
										<label class="ig-prof-grid-cell">
											<input type="file" accept="image/*" data-grid="<?php echo (int) $g; ?>" hidden>
											<img data-grid-img="<?php echo (int) $g; ?>" alt="" hidden>
											<span class="ig-prof-grid-plus" aria-hidden="true">+</span>
										</label>
										<?php endfor; ?>
									</div>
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
									<div class="ig-prof-post is-light is-verified" data-preview id="ig-fake-profile-preview">
										<div class="ig-prof-top">
											<div class="ig-prof-top-user">
												<span class="ig-prof-uname" data-out-username>yourbrand</span>
												<svg class="ig-prof-verified" data-verified aria-hidden="true" fill="rgb(0, 149, 246)" height="14" width="14" viewBox="0 0 40 40"><path d="M19.998 3.094 14.638 0l-2.972 5.15H5.432v6.354L0 14.64 3.094 20 0 25.359l5.432 3.137v5.905h5.975L14.638 40l5.36-3.094L25.358 40l3.232-5.6h6.162v-6.01L40 25.359 36.905 20 40 14.641l-5.248-3.03v-6.46h-6.419L25.358 0l-5.36 3.094Zm7.415 11.225 2.254 2.287-11.43 11.5-6.835-6.93 2.244-2.258 4.587 4.581 9.18-9.18Z" fill-rule="evenodd"></path></svg>
												<img class="ig-prof-ico" data-ico="chevron" width="16" height="16" alt="">
											</div>
											<div class="ig-prof-top-actions">
												<img class="ig-prof-ico" data-ico="plus" width="24" height="24" alt="">
												<img class="ig-prof-ico" data-ico="menu" width="24" height="24" alt="">
											</div>
										</div>
										<div class="ig-prof-stats-row">
											<div class="ig-prof-avatar-ring">
												<div class="ig-prof-avatar" data-avatar>
													<img data-profile-img alt="" hidden>
													<span data-initials>Y</span>
												</div>
											</div>
											<div class="ig-prof-counts">
												<div><strong data-out-posts>127</strong><span>Posts</span></div>
												<div><strong data-out-followers>24.5K</strong><span>Followers</span></div>
												<div><strong data-out-following>812</strong><span>Following</span></div>
											</div>
										</div>
										<div class="ig-prof-bio">
											<div class="ig-prof-dname" data-out-name>Your Brand</div>
											<div class="ig-prof-cat" data-out-category>Digital creator</div>
											<div class="ig-prof-biotxt" data-out-bio></div>
											<div class="ig-prof-link" data-out-link hidden>
												<img class="ig-prof-ico ig-prof-ico-sm" data-ico="link" width="14" height="14" alt="">
												<span data-out-link-text>instantdm.com</span>
											</div>
										</div>
										<div class="ig-prof-btns">
											<button class="ig-prof-follow" type="button">Follow</button>
											<button class="ig-prof-msg" type="button">Message</button>
											<button class="ig-prof-add" type="button"><img class="ig-prof-ico" data-ico="userplus" width="16" height="16" alt=""></button>
										</div>
										<div class="ig-prof-hls" data-hl-preview></div>
										<div class="ig-prof-tabs">
											<span class="is-on"><img class="ig-prof-ico" data-ico="grid" width="24" height="24" alt=""></span>
											<span><img class="ig-prof-ico" data-ico="reels" width="24" height="24" alt=""></span>
											<span><img class="ig-prof-ico" data-ico="tagged" width="24" height="24" alt=""></span>
										</div>
										<div class="ig-prof-feed" data-feed></div>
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
			<?php get_template_part( 'template-parts/faq', 'fake-profile-generator' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
