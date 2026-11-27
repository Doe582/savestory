<?php
/**
 * Template Name: Tools
 *
 * @package savestory
 */
get_header();

$groups     = savestory_tools_hub_groups();
$reels_page = get_page_by_path( 'instagram-reel-downloader' );
$reels_url  = $reels_page ? get_permalink( $reels_page ) : home_url( '/instagram-reel-downloader/' );
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">
		<section class="tools-hub-hero" aria-labelledby="tools-hub-title">
			<div class="tools-hub-hero-inner">
				<div class="tools-hub-hero-copy">
					<p class="tools-hub-kicker"><span aria-hidden="true">✦</span> Free Tools</p>
					<h1 id="tools-hub-title">Download. Convert.<br>Save.<br><span>All in One Place.</span></h1>
					<p class="tools-hub-lead">Free tools to download Instagram Reels, videos, posts, and profile pictures, convert to MP3, and plan mockups. No login required.</p>
					<div class="tools-hub-actions">
						<a class="tools-hub-btn-primary" href="#tools-hub-list">Explore all Tools <span aria-hidden="true">→</span></a>
						<a class="tools-hub-btn-ghost" href="<?php echo esc_url( $reels_url ); ?>">Try Reels Downloader <span aria-hidden="true">→</span></a>
					</div>
					<p class="tools-hub-fine">100% free · No signup · Public links only</p>
				</div>
				<div class="tools-hub-art" aria-hidden="true">
					<?php get_template_part( 'template-parts/tools-hub-art' ); ?>
				</div>
			</div>
		</section>

		<section class="tools-hub-intro">
			<div class="tools-hub-intro-inner">
				<p class="tools-hub-intro-badge"><span aria-hidden="true">✦</span> All Free Tools</p>
				<h2>Pick a Tool and Start<br>
					<span class="tools-hub-intro-accent">Downloading in Seconds
						<svg class="tools-hub-intro-line" viewBox="0 0 340 16" fill="none" aria-hidden="true" preserveAspectRatio="none">
							<defs>
								<linearGradient id="tools-hub-uline" x1="0" y1="0" x2="340" y2="0" gradientUnits="userSpaceOnUse">
									<stop stop-color="#06B6D4"/>
									<stop offset="1" stop-color="#2563EB"/>
								</linearGradient>
							</defs>
							<path d="M3 10.5C54 4.2 108 13.8 168 8.4C228 3 286 5.2 337 11" stroke="url(#tools-hub-uline)" stroke-width="3.4" stroke-linecap="round"/>
						</svg>
					</span>
				</h2>
				<p class="tools-hub-intro-lead">Free Instagram and Threads downloaders for Reels, videos, posts, stories, profile pictures, MP3 conversion, calculators, generators, and mockups. No login required.</p>
				<ul class="tools-hub-trust">
					<li><span aria-hidden="true">✓</span> 100% free</li>
					<li><span aria-hidden="true">✓</span> No signup</li>
					<li><span aria-hidden="true">✓</span> Works on mobile</li>
				</ul>
			</div>
		</section>

		<div class="tools-hub-list" id="tools-hub-list">
			<?php foreach ( $groups as $group ) : ?>
				<section class="tools-hub-group" aria-labelledby="tools-hub-<?php echo esc_attr( $group['id'] ); ?>">
					<div class="tools-hub-group-head">
						<h2 id="tools-hub-<?php echo esc_attr( $group['id'] ); ?>">
							<?php echo esc_html( $group['label'] ); ?>
							<svg class="tools-hub-group-line" viewBox="0 0 220 14" fill="none" aria-hidden="true" preserveAspectRatio="none">
								<defs>
									<linearGradient id="tools-hub-gline-<?php echo esc_attr( $group['id'] ); ?>" x1="0" y1="0" x2="220" y2="0" gradientUnits="userSpaceOnUse">
										<stop stop-color="#06B6D4"/>
										<stop offset="1" stop-color="#2563EB"/>
									</linearGradient>
								</defs>
								<path d="M3 9.5C48 4 92 12 128 7.5C164 3 192 5 217 10" stroke="url(#tools-hub-gline-<?php echo esc_attr( $group['id'] ); ?>)" stroke-width="3.2" stroke-linecap="round"/>
							</svg>
						</h2>
					</div>
					<div class="tools-hub-grid">
						<?php foreach ( $group['tools'] as $index => $tool ) : ?>
							<?php
							$featured = ( 'downloaders' === $group['id'] && ( 0 === $index || 'threads-video-image-downloader' === $tool['slug'] ) );
							$icon_svg = savestory_explore_tools_icon_svg( $tool['icon'] );
							?>
							<a class="tools-hub-card<?php echo $featured ? ' is-featured' : ''; ?>" href="<?php echo esc_url( $tool['url'] ); ?>">
								<div class="tools-hub-card-top">
									<span class="tools-hub-card-icon"><?php echo $icon_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<?php if ( $featured && ! empty( $tool['badge'] ) ) : ?>
										<span class="tools-hub-card-badge"><?php echo esc_html( $tool['badge'] ); ?></span>
									<?php endif; ?>
								</div>
								<h3><?php echo esc_html( $tool['title'] ); ?></h3>
								<p><?php echo esc_html( $tool['description'] ); ?></p>
								<span class="tools-hub-open">Open tool <span aria-hidden="true">→</span></span>
								<span class="tools-hub-watermark" aria-hidden="true"><?php echo $icon_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endforeach; ?>
		</div>
		
		<div class="front-page-body-container">
			<?php get_template_part( 'template-parts/why-these-tools' ); ?>
			<?php get_template_part( 'template-parts/faq-tools' ); ?>
		</div>
	</main>
</div>
<?php
get_footer();