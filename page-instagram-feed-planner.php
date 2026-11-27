<?php
/**
 * Template Name: Instagram Feed Planner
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
					<span class="hero-badge-text">Instagram Feed Planner</span>
				</div>
				<h1 class="hero-title">Instagram Feed Planner</h1>
				<p class="hero-subtitle">See your grid before the world does. Upload photos, drag them into the right order, and preview your feed the way profile visitors will see it. Everything stays in your browser.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-feed-page">
					<div class="ig-fake-shell ig-fake-shell-stack" data-ig-feed>
						<div class="ig-feed-toolbar">
							<div class="ig-feed-toolbar-row ig-feed-toolbar-main">
								<button class="ig-feed-btn ig-feed-btn-primary" type="button" data-add-images>+ Add images</button>
								<input class="ig-fake-file-input" type="file" accept="image/*" multiple data-upload>
								<button class="ig-feed-btn" type="button" data-placeholder>Add placeholder</button>
								<button class="ig-feed-btn" type="button" data-shuffle>Shuffle</button>
								<button class="ig-feed-btn ig-feed-btn-danger" type="button" data-clear>Clear all</button>
								<button class="ig-feed-btn ig-feed-btn-export" type="button" data-export>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
									<span data-export-label>Export PNG</span>
								</button>
							</div>
							<div class="ig-feed-toolbar-row ig-feed-toolbar-split">
								<div class="ig-mk-chips">
									<button type="button" class="is-on" data-ratio="1:1">1:1 Square</button>
									<button type="button" data-ratio="4:5">4:5 Portrait</button>
								</div>
								<div class="ig-feed-count"><strong data-count>0</strong> / 12 images</div>
							</div>
							<p class="ig-mk-hint">Up to 12 images. Photos stay in this browser. Click the profile photo to upload a logo or avatar.</p>
						</div>
						<div class="ig-feed-phone" data-preview>
							<div class="ig-feed-profile">
								<div class="ig-feed-topbar">
									<div class="ig-feed-namewrap">
										<input class="ig-feed-handle" type="text" data-username value="yourbrand" maxlength="24" aria-label="Name">
										<svg class="ig-feed-verified" viewBox="0 0 40 40" width="16" height="16" aria-label="Verified"><path fill="#0095f6" d="M19.998 3.094 14.638 0l-2.972 5.15H5.432v6.354L0 14.64 3.094 20 0 25.359l5.432 3.137v5.905h5.975L14.638 40l5.36-3.094L25.358 40l3.232-5.6h6.162v-6.01L40 25.359 36.905 20 40 14.641l-5.248-3.03v-6.46h-6.419L25.358 0l-5.36 3.094Zm7.415 11.225 2.254 2.287-11.43 11.5-6.835-6.93 2.244-2.258 4.587 4.581 9.18-9.18Z" fill-rule="evenodd"></path></svg>
									</div>
								</div>
								<div class="ig-feed-row">
									<button class="ig-feed-avatar" type="button" data-avatar-btn title="Upload profile photo">
										<img class="is-hidden" alt="" data-avatar-img>
										<span data-avatar-letter>Y</span>
										<span class="ig-feed-avatar-edit" aria-hidden="true">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
										</span>
									</button>
									<input class="ig-fake-file-input" type="file" accept="image/*" data-avatar-upload>
									<div class="ig-feed-stats">
										<label><input type="text" data-posts value="212" maxlength="8" aria-label="Posts"><span>Posts</span></label>
										<label><input type="text" data-followers value="14.2K" maxlength="8" aria-label="Followers"><span>Followers</span></label>
										<label><input type="text" data-following value="88" maxlength="8" aria-label="Following"><span>Following</span></label>
									</div>
								</div>
								<textarea class="ig-feed-bio" data-bio rows="2" maxlength="90" aria-label="Short bio">A short bio to describe your brand</textarea>
								<div class="ig-feed-actions" aria-hidden="true">
									<span class="ig-feed-follow">Follow</span>
									<span class="ig-feed-msg">Message</span>
									<span class="ig-feed-adduser">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" y1="8" x2="19" y2="14"></line><line x1="16" y1="11" x2="22" y2="11"></line></svg>
									</span>
								</div>
							</div>
							<div class="ig-feed-grid is-square" data-grid></div>
							<p class="ig-feed-foot">Drag tiles to reorder · on touch, tap a tile then tap another to swap</p>
						</div>
					</div>
					<p class="comment-dm-disclaimer">This planner never uploads your photos. Clear all if you want to remove them from this browser.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'feed-planner' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
