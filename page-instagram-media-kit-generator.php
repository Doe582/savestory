<?php
/**
 * Template Name: Instagram Media Kit Generator
 *
 * @package savestory
 */
get_header();
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">
		<section class="hero-section hero-live-section ig-print-hide" id="hero-section">
			<canvas class="hero-live-canvas" aria-hidden="true"></canvas>
			<div class="hero-inner-container">
				<div class="hero-badge">
					<span class="hero-badge-ig" aria-hidden="true"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/instagram.svg' ); ?>" alt="" width="18" height="18" /></span>
					<span class="hero-badge-text">Instagram Media Kit Generator</span>
				</div>
				<h1 class="hero-title">Instagram Media Kit Generator</h1>
				<p class="hero-subtitle">Fill in your stats, audience, brands, and rates, and watch a premium one-page kit build itself as you type. Download a PNG or save a PDF. Everything stays in your browser.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container ig-fake-page ig-kit-page">
					<div class="ig-fake-shell" data-ig-kit>
						<div class="ig-fake-editor ig-print-hide">
							<header class="ig-fake-col-head">
								<h2>Your details</h2>
								<p>Build your portfolio</p>
							</header>
							<div class="ig-fake-card ig-kit-editor-card">
							<div class="ig-fake-card-scroll">
								<h3 class="ig-mk-sec">Profile</h3>
								<div class="ig-fake-stats">
									<div class="ig-fake-field"><label class="ig-fake-label" for="kit-name">Full name</label><input class="ig-fake-input" id="kit-name" data-field="fullName" maxlength="20" value="Alex Rivera"><p class="ig-mk-mini">Max 20 characters</p></div>
									<div class="ig-fake-field"><label class="ig-fake-label" for="kit-handle">Instagram handle</label><input class="ig-fake-input" id="kit-handle" data-field="handle" maxlength="25" value="@alex.creates"><p class="ig-mk-mini">Max 25 characters</p></div>
									<div class="ig-fake-field"><label class="ig-fake-label" for="kit-niche">Niche / title</label><input class="ig-fake-input" id="kit-niche" data-field="niche" maxlength="20" value="Travel Creator"><p class="ig-mk-mini">Max 20 characters</p></div>
									<div class="ig-fake-field"><label class="ig-fake-label" for="kit-loc">Location</label><input class="ig-fake-input" id="kit-loc" data-field="location" maxlength="20" value="Lisbon, Portugal"><p class="ig-mk-mini">Max 20 characters</p></div>
								</div>
								<div class="ig-fake-field"><label class="ig-fake-label" for="kit-bio">Bio / about</label><textarea class="ig-fake-input ig-fake-textarea" id="kit-bio" rows="3" data-field="bio" data-max-words="50">I help busy people travel better on a normal budget. Honest guides and real itineraries my audience actually books, plus a community that asks questions and buys what I recommend.</textarea><p class="ig-mk-mini"><span data-bio-count>0</span> / 50 words</p></div>
								<div class="ig-fake-field"><label class="ig-fake-label" for="kit-email">Contact email</label><input class="ig-fake-input" id="kit-email" data-field="email" value="hello@alexcreates.com"></div>
								<hr class="ig-fake-rule">
								<h3 class="ig-mk-sec">Stats</h3>
								<div class="ig-fake-stats">
									<div class="ig-fake-field"><label class="ig-fake-label" for="kit-fol">Followers</label><input class="ig-fake-input" id="kit-fol" data-field="followers" value="24500"></div>
									<div class="ig-fake-field"><label class="ig-fake-label" for="kit-likes">Avg likes</label><input class="ig-fake-input" id="kit-likes" data-field="avgLikes" value="610"></div>
									<div class="ig-fake-field"><label class="ig-fake-label" for="kit-com">Avg comments</label><input class="ig-fake-input" id="kit-com" data-field="avgComments" value="42"></div>
									<div class="ig-fake-field"><label class="ig-fake-label" for="kit-views">Avg reel views</label><input class="ig-fake-input" id="kit-views" data-field="avgReelViews" value="9800"></div>
								</div>
								<div class="ig-fake-field">
									<label class="ig-fake-label" for="kit-eng">Engagement rate (%)</label>
									<input class="ig-fake-input" id="kit-eng" data-field="engagement">
									<p class="ig-mk-mini">Auto-computed from likes + comments. Edit to override, or <button type="button" class="ig-mk-link" data-reset-eng>reset to auto</button>.</p>
								</div>
								<hr class="ig-fake-rule">
								<h3 class="ig-mk-sec">Audience</h3>
								<div class="ig-fake-stats">
									<div class="ig-fake-field"><label class="ig-fake-label" for="kit-age">Core age range</label><input class="ig-fake-input" id="kit-age" data-field="ageRange" value="25-34"></div>
									<div class="ig-fake-field"><label class="ig-fake-label" for="kit-locs">Top locations</label><input class="ig-fake-input" id="kit-locs" data-field="locations" value="United States, United Kingdom, Canada"></div>
								</div>
								<div class="ig-mk-slider"><div class="ig-mk-slider-head"><span class="ig-fake-label">Female</span><span class="ig-mk-val" data-val="female">64%</span></div><input class="ig-st-range" type="range" min="0" max="100" value="64" data-range="female"></div>
								<div class="ig-mk-slider"><div class="ig-mk-slider-head"><span class="ig-fake-label">Male</span><span class="ig-mk-val" data-val="male">27%</span></div><input class="ig-st-range" type="range" min="0" max="100" value="27" data-range="male"></div>
								<div class="ig-mk-slider"><div class="ig-mk-slider-head"><span class="ig-fake-label">Other / undisclosed</span><span class="ig-mk-val" data-val="other">9%</span></div><input class="ig-st-range" type="range" min="0" max="100" value="9" data-range="other"></div>
								<p class="ig-mk-mini">Sliders are normalized to 100% in the kit preview.</p>
								<hr class="ig-fake-rule">
								<h3 class="ig-mk-sec">Brands &amp; services</h3>
								<div class="ig-fake-field"><label class="ig-fake-label" for="kit-brands">Brands worked with (comma separated)</label><input class="ig-fake-input" id="kit-brands" data-field="brands" value="Glow Cosmetics, TrailRun Co, Nomad Gear"></div>
								<div class="ig-mk-svc-head"><span class="ig-fake-label">Services &amp; rates</span><button class="ig-fake-file-btn" type="button" data-add-service>+ Add</button></div>
								<div data-services></div>
								<hr class="ig-fake-rule">
								<h3 class="ig-mk-sec">Look</h3>
								<div class="ig-kit-look">
									<div class="ig-fake-field">
										<span class="ig-fake-label">Profile photo (optional)</span>
										<div class="ig-fake-file-row">
											<input class="ig-fake-file-input" type="file" accept="image/*" data-upload>
											<button class="ig-fake-file-btn" type="button" data-pick>Upload</button>
											<button class="ig-fake-ghost" type="button" data-reset-photo>Remove</button>
										</div>
									</div>
									<div class="ig-fake-field">
										<label class="ig-fake-label" for="kit-accent">Brand accent color</label>
										<div class="ig-kit-color-swatch">
											<input id="kit-accent" type="color" value="#06B6D4" data-accent>
											<span data-accent-hex>#06B6D4</span>
										</div>
									</div>
								</div>
							</div>
							<div class="ig-kit-card-foot">
								<div class="ig-kit-card-foot-main">
									<button class="ig-fake-ghost ig-kit-copy" type="button" data-copy>Copy text</button>
									<button class="ig-fake-ghost ig-kit-pdf" type="button" data-print><span data-print-label>Save as PDF</span></button>
								</div>
								<button class="ig-fake-ghost ig-mk-danger ig-kit-reset" type="button" data-reset>Reset</button>
							</div>
							</div>
						</div>
						<div class="ig-fake-preview-col">
							<header class="ig-fake-col-head ig-print-hide">
								<h2>Live preview</h2>
								<p>What you see is what you get</p>
							</header>
							<div class="ig-kit-stage">
								<div class="ig-kit-doc" id="media-kit-preview" data-preview>
									<div class="ig-kit-topbar" aria-hidden="true"></div>
									<div class="ig-kit-inner">
										<p class="ig-kit-kicker">Creator media kit</p>
										<div class="ig-kit-header" data-kit-header>
											<div class="ig-kit-photo is-hidden" data-photo><img alt=""></div>
											<div class="ig-kit-intro">
												<h1 data-out="fullName">Alex Rivera</h1>
												<h2 data-out="niche">Travel Creator</h2>
												<p class="ig-kit-meta"><span data-out="handle">@alex.creates</span> · <span data-out="location">Lisbon, Portugal</span></p>
												<p class="ig-kit-bio" data-out="bio"></p>
											</div>
										</div>
										<h3 class="ig-kit-h">Channel statistics</h3>
										<div class="ig-kit-stats">
											<div class="ig-kit-stat"><strong data-out="followersFmt">24.5K</strong><span>Followers</span></div>
											<div class="ig-kit-stat"><strong data-out="eng">2.66%</strong><span>Engagement</span></div>
											<div class="ig-kit-stat"><strong data-out="likesFmt">610</strong><span>Avg likes</span></div>
											<div class="ig-kit-stat"><strong data-out="commentsFmt">42</strong><span>Avg comments</span></div>
											<div class="ig-kit-stat"><strong data-out="viewsFmt">9.8K</strong><span>Avg reel views</span></div>
											<div class="ig-kit-stat"><strong data-out="ageRange">25-34</strong><span>Core age</span></div>
										</div>
										<div class="ig-kit-audience">
											<h3 class="ig-kit-h">Audience</h3>
											<div class="ig-kit-bar"><span>Female</span><div class="ig-kit-bar-track"><i data-bar="female"></i></div><b data-out="nFemale">64%</b></div>
											<div class="ig-kit-bar"><span>Male</span><div class="ig-kit-bar-track"><i data-bar="male"></i></div><b data-out="nMale">27%</b></div>
											<div class="ig-kit-bar"><span>Other</span><div class="ig-kit-bar-track"><i data-bar="other"></i></div><b data-out="nOther">9%</b></div>
											<p class="ig-kit-age">Top locations</p>
											<div class="ig-kit-pills" data-locs></div>
										</div>
										<div class="ig-kit-collabs">
											<h3 class="ig-kit-h">Selected collaborations</h3>
											<div class="ig-kit-brands" data-brands></div>
										</div>
										<h3 class="ig-kit-h">Services &amp; rates</h3>
										<div class="ig-kit-svc-list" data-svc-out></div>
										<div class="ig-kit-foot">
											<div>
												<span class="ig-kit-foot-label">Let’s work together</span>
												<strong data-out="email"></strong>
											</div>
											<span class="ig-kit-mark">savestory</span>
										</div>
									</div>
								</div>
							</div>
							<button class="ig-fake-download ig-kit-download ig-print-hide" type="button" data-download>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
								<span data-download-label>Download kit PNG</span>
							</button>
							<p class="ig-mk-hint ig-print-hide">The PNG matches this preview. Use Save as PDF if you need a print file.</p>
						</div>
					</div>
					<p class="comment-dm-disclaimer ig-print-hide">This media kit is a local document for pitches. It is not connected to Instagram Insights.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'media-kit-generator' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
