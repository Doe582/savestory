<?php
/**
 * Template Name: About
 *
 * @package savestory
 */

get_header();

// Fetch real permalinks from the SaveStory project
$tools_url   = savestory_page_permalink( 'tools' );
$tools_url   = $tools_url ? $tools_url : home_url( '/tools/' );

$reels_url   = savestory_page_permalink( 'instagram-reel-downloader' );
$reels_url   = $reels_url ? $reels_url : home_url( '/instagram-reel-downloader/' );

$threads_url = savestory_page_permalink( 'threads-video-image-downloader' );
$threads_url = $threads_url ? $threads_url : home_url( '/threads-video-image-downloader/' );

$contact_url = function_exists( 'savestory_contact_page_url' ) ? savestory_contact_page_url() : home_url( '/contact/' );

// Load the 6 tool groups from the site's tool registry
$tool_groups = function_exists( 'savestory_tools_hub_groups' ) ? savestory_tools_hub_groups() : array();
?>

<div id="primary" class="content-area about-page-content-area">
	<main id="main" class="site-main about-page-main">
		<div class="about-page-wrap">

			<section class="about-hero-section hero" aria-labelledby="about-hero-title">
				<div class="blob b1"></div>
				<div class="blob b2"></div>
				<div class="blob b3"></div>
				<div class="grid"></div>

				<div class="about-container wrap">
					<div>
						<span class="badge in" style="--i:0"><span>About SaveStory</span></span>
						<h1 id="about-hero-title" class="in" style="--i:1">Making digital content easier to <span class="g">save &amp; explore.</span></h1>
						<p class="lead in" style="--i:2">SaveStory brings 50+ free online tools together in one convenient place — helping you download, analyze, generate, and work with digital content with less hassle.</p>
						<div class="cta in" style="--i:3">
							<a class="btn pri" href="<?php echo esc_url( $tools_url ); ?>">
								<span>Explore our tools</span>
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
							</a>
							<a class="btn sec" href="#who-we-are">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 4l13 8-13 8z"/></svg>
								<span>Get to know us</span>
							</a>
						</div>
						<div class="trust in" style="--i:4" role="list">
							<span role="listitem"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg>Free to use</span>
							<span role="listitem"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L4 14h7l-1 8 9-12h-7z"/></svg>No account needed</span>
									<span role="listitem"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Fast &amp; easy</span>
						</div>
					</div>

					<div class="stage" id="stage" aria-hidden="true">
						<div class="ring"></div>
						<div class="ring r2"></div>
						<svg class="spark" style="top:70px;right:90px" width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0l2.6 9.4L24 12l-9.4 2.6L12 24l-2.6-9.4L0 12l9.4-2.6z"/></svg>
						<svg class="spark" style="bottom:80px;right:30px;animation-delay:-1s" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0l2.6 9.4L24 12l-9.4 2.6L12 24l-2.6-9.4L0 12l9.4-2.6z"/></svg>

						<div class="tilt" id="tilt">
							<div class="phone">
								<div class="notch"></div>
								<div class="screen">
									<div class="bar"><span>SaveStory tools</span><span>•••</span></div>
									<div class="thumb">
										<svg viewBox="0 0 240 90" preserveAspectRatio="none" height="90"><path d="M0 90V50l50-35 40 30 30-20 60 50 60-30v45z" fill="#3b82f6"/><path d="M0 90V70l60-30 50 35 50-20 80 35z" fill="#1d4ed8" opacity=".85"/></svg>
										<div class="play"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5l12 7-12 7z"/></svg></div>
									</div>
									<div class="ttl">Download Reels<br>in high quality</div>
									<div class="url"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M10 14a5 5 0 007 0l3-3a5 5 0 00-7-7l-1 1M14 10a5 5 0 00-7 0l-3 3a5 5 0 007 7l1-1"/></svg><span class="typed">instagram.com/reel/C9xKq2</span></div>
									<div class="dl hide"><span>Download</span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v12M6 11l6 6 6-6M5 20h14"/></svg><i></i></div>
									<div class="done"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg>Saved to your device</div>
									<div class="foot">QUICK · SIMPLE · CONVENIENT</div>
								</div>
							</div>
						</div>

						<div class="hero-orbit-container" aria-hidden="true">
							<div class="float f-ig"><div class="float-inner"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="5.5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.3" cy="6.7" r="1.1" fill="#fff" stroke="none"/></svg></div></div>
							<div class="float f-th"><div class="float-inner"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="3.6"/><path d="M15.6 12v1.4a2.4 2.4 0 004.8 0V12a8.4 8.4 0 10-3.4 6.7"/></svg></div></div>
							<div class="float f-pl"><div class="float-inner"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M7 4l13 8-13 8z"/></svg></div></div>
							<div class="float f-dl"><div class="float-inner"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11M7 11l5 5 5-5M5 20h14"/></svg></div></div>
						</div>

						<div class="stat"><span class="chk"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span><span><b>50+ useful tools</b><small>One convenient destination</small></span></div>
					</div>
				</div>
			</section>

			<section class="about-who-section" id="who-we-are" aria-labelledby="about-who-title">
				<div class="about-container about-who-grid">
					
					<div class="about-who-copy">
						<div class="about-eyebrow">
							<span>Who We Are</span>
						</div>

						<h2 id="about-who-title">
							A simple idea to create <span class="about-title-accent">useful tools</span> for everyone.
						</h2>

						<p>
							SaveStory was created with a simple goal — to make useful online tools easy to find and easy to use. We focus on building free, fast, and reliable tools that solve everyday digital needs for creators, students, professionals, and everyone who works with online content.
						</p>

						<p>
							From social media downloaders to handy calculators and generators, SaveStory brings 50+ tools together in one convenient platform. We focus on clear interfaces and straightforward workflows, so you can spend less time figuring out a tool and more time getting things done.
						</p>

						<a class="about-who-link" href="<?php echo esc_url( $tools_url ); ?>">
							<span>Discover our tools</span>
							<span class="about-link-arrow" aria-hidden="true">&nearr;</span>
						</a>
					</div>

					<!-- Visual 3D Globe with Continent Shapes & Orbiting Satellites -->
					<div class="about-globe-wrap" aria-label="Global community illustration">
						<div class="about-globe-glow" aria-hidden="true"></div>

						<div class="about-globe" aria-hidden="true">
							<span class="about-globe-line about-globe-line-lat"></span>
							<span class="about-globe-line about-globe-line-long"></span>
							<span class="about-continent about-continent-1"></span>
							<span class="about-continent about-continent-2"></span>
							<span class="about-continent about-continent-3"></span>
						</div>

						<div class="about-orbit-bubble about-bubble-download" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
								<line x1="12" y1="5" x2="12" y2="19"/>
								<polyline points="19 12 12 19 5 12"/>
							</svg>
						</div>

						<div class="about-orbit-bubble about-bubble-play" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="currentColor">
								<path d="M8 5v14l11-7z"/>
							</svg>
						</div>

						<div class="about-globe-count-badge">
							<strong>50+</strong>
							<span>Tools to explore</span>
						</div>

						<div class="about-orbit-sparkle sparkle-purple" aria-hidden="true">✦</div>
						<div class="about-orbit-sparkle sparkle-orange" aria-hidden="true">✦</div>
						<div class="about-orbit-dot" aria-hidden="true"><span class="inner-dot"></span></div>
					</div>

					<!-- Benefits Cards Column -->
					<div class="about-benefits-list">
						<article class="about-benefit-card">
							<div class="about-benefit-icon blue" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
									<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
									<circle cx="9" cy="7" r="4"/>
									<path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
									<path d="M16 3.13a4 4 0 0 1 0 7.75"/>
								</svg>
							</div>
							<div class="about-benefit-body">
								<h3>For Everyone</h3>
								<p>Useful tools for creators, students, professionals, and everyday users across the globe.</p>
							</div>
						</article>

						<article class="about-benefit-card">
							<div class="about-benefit-icon teal" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
									<rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
									<line x1="8" y1="21" x2="16" y2="21"/>
									<line x1="12" y1="17" x2="12" y2="21"/>
								</svg>
							</div>
							<div class="about-benefit-body">
								<h3>One Place</h3>
								<p>Find all kinds of online utilities in a single, fast, easy-to-use platform without switching sites.</p>
							</div>
						</article>

						<article class="about-benefit-card">
							<div class="about-benefit-icon purple" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
									<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
								</svg>
							</div>
							<div class="about-benefit-body">
								<h3>Always Improving</h3>
								<p>We regularly refine existing utilities and build new tools to make your digital life easier.</p>
							</div>
						</article>
					</div>

				</div>
			</section>

			<section class="about-featured-section" id="featured-tools" aria-labelledby="about-featured-title">
				<div class="about-container">
					
					<div class="about-featured-heading">
						<div class="about-eyebrow">
							<span>Our Featured Tools</span>
						</div>
						<h2 id="about-featured-title">
							Popular tools <span class="about-title-accent">you’ll love.</span>
						</h2>
						<p>
							Explore two of SaveStory’s featured social media tools. Save your favorite public videos, reels, photos, and posts in high quality with just a link.
						</p>
					</div>

					<div class="about-tools-grid">

						<!-- Card 1: Instagram Reels Downloader -->
						<article class="about-tool-card">
							<div class="about-tool-info">
								<div class="about-tool-platform-icon instagram" aria-hidden="true">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
										<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
										<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
										<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
									</svg>
								</div>
								<h3>Instagram Reels &amp;<br>Video Downloader</h3>
								<p>Download Instagram reels, videos, photos, and stories in the best available quality. Just paste the link and save instantly.</p>
								<div>
									<a class="about-btn about-btn-primary about-btn-sm" href="<?php echo esc_url( $reels_url ); ?>">
										<span>Explore tool</span>
										<span class="btn-arrow" aria-hidden="true">&rarr;</span>
									</a>
								</div>
							</div>

							<div class="about-tool-art" aria-hidden="true">
								<div class="about-mock-device">
									<video class="about-mock-video" src="<?php echo esc_url( get_template_directory_uri() . '/images/featured-instagram-reel.mp4' ); ?>" autoplay loop muted playsinline preload="auto"></video>
									<div class="about-mock-play">
										<svg viewBox="0 0 24 24" fill="currentColor">
											<path d="M8 5v14l11-7z"/>
										</svg>
									</div>
								</div>

								<div class="about-format-chip about-chip-1"><span class="chip-dot">■</span> Reels</div>
								<div class="about-format-chip about-chip-2"><span class="chip-dot">■</span> Videos</div>
								<div class="about-format-chip about-chip-3"><span class="chip-dot">■</span> Photos</div>
								<div class="about-format-chip about-chip-4"><span class="chip-dot">■</span> Stories</div>

								<div class="about-card-download-badge">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
										<line x1="12" y1="5" x2="12" y2="19"/>
										<polyline points="19 12 12 19 5 12"/>
									</svg>
								</div>
							</div>
						</article>

						<!-- Card 2: Threads Downloader -->
						<article class="about-tool-card">
							<div class="about-tool-info">
								<div class="about-tool-platform-icon threads" aria-hidden="true">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
										<circle cx="12" cy="12" r="4"/>
										<path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/>
									</svg>
								</div>
								<h3>Threads Video &amp;<br>Reels Downloader</h3>
								<p>Save Threads videos, reels, and photos directly to your device. Quick, simple, and works smoothly with public content.</p>
								<div>
									<a class="about-btn about-btn-primary about-btn-sm" href="<?php echo esc_url( $threads_url ); ?>">
										<span>Explore tool</span>
										<span class="btn-arrow" aria-hidden="true">&rarr;</span>
									</a>
								</div>
							</div>

							<div class="about-tool-art" aria-hidden="true">
								<div class="about-mock-device">
									<video class="about-mock-video" src="<?php echo esc_url( get_template_directory_uri() . '/images/featured-threads-reel.mp4' ); ?>" autoplay loop muted playsinline preload="auto"></video>
									<div class="about-mock-play">
										<svg viewBox="0 0 24 24" fill="currentColor">
											<path d="M8 5v14l11-7z"/>
										</svg>
									</div>
								</div>

								<div class="about-format-chip about-chip-1"><span class="chip-dot">■</span> Videos</div>
								<div class="about-format-chip about-chip-2"><span class="chip-dot">■</span> Reels</div>
								<div class="about-format-chip about-chip-3"><span class="chip-dot">■</span> Photos</div>
								<div class="about-format-chip about-chip-4"><span class="chip-dot">■</span> Posts</div>

								<div class="about-card-download-badge">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
										<line x1="12" y1="5" x2="12" y2="19"/>
										<polyline points="19 12 12 19 5 12"/>
									</svg>
								</div>
							</div>
						</article>

					</div>

					<p class="about-tools-disclaimer">
						Availability and supported content may vary. SaveStory is an independent utility and is not affiliated with, endorsed, or sponsored by Instagram, Threads, or Meta Platforms, Inc.
					</p>

				</div>
			</section>

			<section class="about-why-section" id="why-savestory" aria-labelledby="about-why-title">
				<div class="about-container">
					
					<div class="about-why-header-row">
						<div class="about-why-heading">
							<div class="about-eyebrow">
								<span>Why Choose SaveStory</span>
							</div>
							<h2 id="about-why-title">
								More than 50 tools,<br>built for <span class="about-title-accent">everyday needs.</span>
							</h2>
							<p>
								From downloaders to calculators, analyzers, and generators — SaveStory gives you powerful tools in one simple platform. No registration, no complicated steps.
							</p>
						</div>

						<a class="about-btn about-btn-primary" href="<?php echo esc_url( $tools_url ); ?>">
							<span>Explore all tools</span>
							<span class="btn-arrow" aria-hidden="true">&rarr;</span>
						</a>
					</div>

					<!-- 4 Core Pillars Grid -->
					<div class="about-why-features-grid">
						<article class="about-feature-card">
							<div class="about-benefit-icon blue" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
									<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
								</svg>
							</div>
							<h3>Wide Range of Tools</h3>
							<p>50+ tools including downloaders, ROI calculators, profile analyzers, design mockups, and AI generators.</p>
						</article>

						<article class="about-feature-card">
							<div class="about-benefit-icon teal" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
									<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
									<polyline points="9 12 12 15 16 10"/>
								</svg>
							</div>
							<h3>Simple &amp; Easy to Use</h3>
							<p>Clean and straightforward layouts that work with just a few clicks — zero complicated software setups.</p>
						</article>

						<article class="about-feature-card">
							<div class="about-benefit-icon purple" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
									<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
									<path d="M7 11V7a5 5 0 0 1 10 0v4"/>
								</svg>
							</div>
							<h3>No Account Required</h3>
							<p>Use our online tools directly in your browser without mandatory passwords, signup forms, or tracking.</p>
						</article>

						<article class="about-feature-card">
							<div class="about-benefit-icon coral" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
									<rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
									<line x1="8" y1="21" x2="16" y2="21"/>
									<line x1="12" y1="17" x2="12" y2="21"/>
								</svg>
							</div>
							<h3>Works on All Devices</h3>
							<p>Optimized for fast performance across desktop browsers, iPads, tablets, iPhones, and Android devices.</p>
						</article>
					</div>

					<!-- 50+ Tools Complete Suites Showcase -->
					<div class="about-suites-showcase">
						<div class="about-suites-top">
							<div class="about-suites-title-group">
								<h3>Explore Our 50+ Online Tools By Category</h3>
								<p>Everything you need for media saving, profile audits, content strategy, and creative workflow.</p>
							</div>
							<div class="about-suites-badge">
								<span aria-hidden="true">✓</span>
								<span>50+ Online Utilities Available</span>
							</div>
						</div>

						<div class="about-suites-grid">
							
							<!-- Suite 1 -->
							<a class="about-suite-card" href="<?php echo esc_url( $tools_url . '#tools-hub-downloaders' ); ?>">
								<div class="about-suite-header">
									<div class="about-benefit-icon blue" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
											<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
											<polyline points="7 10 12 15 17 10"/>
											<line x1="12" y1="15" x2="12" y2="3"/>
										</svg>
									</div>
									<span class="about-suite-count">7 Tools</span>
								</div>
								<h4>Photos, Reels &amp; Video</h4>
								<p>High-resolution downloaders for Instagram reels, full-size photos, MP3 audio extraction, profile pictures, and Threads media.</p>
								<div class="about-suite-tags">
									<span class="about-suite-tag">Reels</span>
									<span class="about-suite-tag">Threads</span>
									<span class="about-suite-tag">MP3 Audio</span>
									<span class="about-suite-tag">DP Viewer</span>
								</div>
							</a>

							<!-- Suite 2 -->
							<a class="about-suite-card" href="<?php echo esc_url( $tools_url . '#tools-hub-calculators-analyzers' ); ?>">
								<div class="about-suite-header">
									<div class="about-benefit-icon teal" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
											<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
										</svg>
									</div>
									<span class="about-suite-count">12 Tools</span>
								</div>
								<h4>Calculators &amp; Analyzers</h4>
								<p>Calculate engagement rates, influencer pricing quotes, earned media value (EMV), account audits, and follower milestones.</p>
								<div class="about-suite-tags">
									<span class="about-suite-tag">Engagement Rate</span>
									<span class="about-suite-tag">EMV</span>
									<span class="about-suite-tag">Pricing</span>
									<span class="about-suite-tag">Audit</span>
								</div>
							</a>

							<!-- Suite 3 -->
							<a class="about-suite-card" href="<?php echo esc_url( $tools_url . '#tools-hub-generators-ideation' ); ?>">
								<div class="about-suite-header">
									<div class="about-benefit-icon purple" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
											<path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/>
										</svg>
									</div>
									<span class="about-suite-count">7 Tools</span>
								</div>
								<h4>Generators &amp; Ideation</h4>
								<p>Generate high-converting AI captions, viral hook openers, content ideas, niche hashtag vaults, and copy-ready AI prompts.</p>
								<div class="about-suite-tags">
									<span class="about-suite-tag">AI Captions</span>
									<span class="about-suite-tag">Hooks</span>
									<span class="about-suite-tag">Hashtags</span>
									<span class="about-suite-tag">Prompts</span>
								</div>
							</a>

							<!-- Suite 4 -->
							<a class="about-suite-card" href="<?php echo esc_url( $tools_url . '#tools-hub-mockups-design' ); ?>">
								<div class="about-suite-header">
									<div class="about-benefit-icon coral" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
											<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
											<line x1="3" y1="9" x2="21" y2="9"/>
											<line x1="9" y1="21" x2="9" y2="9"/>
										</svg>
									</div>
									<span class="about-suite-count">10 Tools</span>
								</div>
								<h4>Mockups &amp; Design</h4>
								<p>Generate realistic Instagram post mockups, fake profiles, comment stickers, media kits, 3x3 grids, and carousel slides.</p>
								<div class="about-suite-tags">
									<span class="about-suite-tag">Post Mockup</span>
									<span class="about-suite-tag">Grid Maker</span>
									<span class="about-suite-tag">Carousel</span>
									<span class="about-suite-tag">Media Kit</span>
								</div>
							</a>

							<!-- Suite 5 -->
							<a class="about-suite-card" href="<?php echo esc_url( $tools_url . '#tools-hub-reels-media-tools' ); ?>">
								<div class="about-suite-header">
									<div class="about-benefit-icon blue" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
											<polygon points="23 7 16 12 23 17 23 7"/>
											<rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
										</svg>
									</div>
									<span class="about-suite-count">6 Tools</span>
								</div>
								<h4>Reels &amp; Media Tools</h4>
								<p>Optimize video content with Reels safe zone overlays, cutter, video looper, playback speed changer, and image compressor.</p>
								<div class="about-suite-tags">
									<span class="about-suite-tag">Safe Zone</span>
									<span class="about-suite-tag">Reels Cutter</span>
									<span class="about-suite-tag">Looper</span>
									<span class="about-suite-tag">Resizer</span>
								</div>
							</a>

							<!-- Suite 6 -->
							<a class="about-suite-card" href="<?php echo esc_url( $tools_url . '#tools-hub-text-link-tools' ); ?>">
								<div class="about-suite-header">
									<div class="about-benefit-icon teal" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
											<polyline points="4 7 4 4 20 4 20 7"/>
											<line x1="9" y1="20" x2="15" y2="20"/>
											<line x1="12" y1="4" x2="12" y2="20"/>
										</svg>
									</div>
									<span class="about-suite-count">8 Tools</span>
								</div>
								<h4>Text &amp; Link Tools</h4>
								<p>Create click-to-DM links, WhatsApp prefilled chats, bold/italic text, bio fonts, line breaks, and caption formatters.</p>
								<div class="about-suite-tags">
									<span class="about-suite-tag">DM Link</span>
									<span class="about-suite-tag">Bio Fonts</span>
									<span class="about-suite-tag">Line Breaker</span>
									<span class="about-suite-tag">WhatsApp</span>
								</div>
							</a>

						</div>
					</div>

				</div>
			</section>

		</div><!-- .about-page-wrap -->

		<div class="front-page-body-container">
			<?php get_template_part( 'template-parts/faq', 'about' ); ?>
		</div>
	</main><!-- #main -->
</div><!-- #primary -->

<?php
get_footer();
