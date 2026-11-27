<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package savestory
 */

?>

		</div><!-- .site-layout-main -->
		<?php savestory_render_ad_rail( 'right' ); ?>
	</div><!-- .site-layout -->

	<footer id="colophon" class="site-footer mediaflow-footer">
		<div class="footer-container">
			<div class="footer-top-row">

				<div class="footer-brand-col">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-brand-logo" rel="home">
						<span class="footer-logo-wrapper" aria-hidden="true">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/images/story-saver-logo.svg' ); ?>" alt="save story" class="footer-logo-icon" />
						</span>
						<span class="footer-brand-name">
							<span style="font-weight: 800;">save</span><span style="font-weight: 300;">story</span>
						</span>
					</a>
					<p class="footer-tagline">
						A focused toolkit for saving and understanding the public web.
					</p>
					<div class="footer-social-links">
						<a href="#" class="footer-social-btn" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="#FFFFFF">
								<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
							</svg>
						</a>
						<a href="#" class="footer-social-btn" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
								<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
								<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
								<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
							</svg>
						</a>
						<a href="#" class="footer-social-btn" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="#FFFFFF">
								<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
								<rect x="2" y="9" width="4" height="12"/>
								<circle cx="4" cy="4" r="2"/>
							</svg>
						</a>
						<a href="#" class="footer-social-btn" aria-label="Twitter X" target="_blank" rel="noopener noreferrer">
							<svg width="13" height="13" viewBox="0 0 24 24" fill="#FFFFFF">
								<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
							</svg>
						</a>
					</div>
				</div>

				<div class="footer-nav-col">
					<h3 class="footer-col-title">Tools</h3>
					<ul class="footer-nav-list">
						<?php
						$tools_url = savestory_page_permalink( 'tools' );
						$tools_url = $tools_url ? $tools_url : home_url( '/tools/' );
						$footer_tool_cats = array(
							'downloaders'           => 'Downloaders',
							'calculators-analyzers' => 'Calculators & Analyzers',
							'generators-ideation'   => 'Generators & Ideation',
							'mockups-design'        => 'Mockups & Design',
							'reels-media-tools'     => 'Reels & Media Tools',
							'text-link-tools'       => 'Text & Link Tools',
						);
						foreach ( $footer_tool_cats as $cat_id => $cat_label ) :
							?>
							<li><a href="<?php echo esc_url( $tools_url . '#tools-hub-' . $cat_id ); ?>"><?php echo esc_html( $cat_label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="footer-nav-col">
					<h3 class="footer-col-title">Legal</h3>
					<ul class="footer-nav-list">
						<li><a href="<?php echo esc_url( function_exists( 'savestory_legal_page_url' ) ? savestory_legal_page_url( 'privacy-policy' ) : home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a></li>
						<li><a href="<?php echo esc_url( function_exists( 'savestory_legal_page_url' ) ? savestory_legal_page_url( 'terms-of-service' ) : home_url( '/terms-of-service/' ) ); ?>">Terms of Service</a></li>
					</ul>
				</div>

				<div class="footer-nav-col">
					<h3 class="footer-col-title">Support</h3>
					<ul class="footer-nav-list">
						<li><a href="<?php echo esc_url( savestory_page_permalink( 'blog' ) ? savestory_page_permalink( 'blog' ) : home_url( '/blog/' ) ); ?>">Blog</a></li>
						<li><a href="<?php echo esc_url( savestory_page_permalink( 'about' ) ? savestory_page_permalink( 'about' ) : home_url( '/about/' ) ); ?>">About</a></li>
						<li><a href="<?php echo esc_url( function_exists( 'savestory_contact_page_url' ) ? savestory_contact_page_url() : home_url( '/contact/' ) ); ?>">Contact</a></li>
					</ul>
				</div>

			</div><!-- .footer-top-row -->

			<div class="footer-newsletter-card">
				<div class="footer-newsletter-copy">
					<p class="explore-tools-kicker footer-newsletter-kicker"><span aria-hidden="true">✦</span> New from savestory</p>
					<h3 class="newsletter-title">
						Get the <span class="newsletter-title-highlight">latest updates</span>
					</h3>
					<p class="newsletter-subtitle">
						New tools, feature drops, and useful Instagram resources — straight to your inbox. No spam.
					</p>
				</div>
				<form class="newsletter-form" method="post">
					<div class="newsletter-honeypot" aria-hidden="true">
						<input type="text" name="website" tabindex="-1" autocomplete="off">
					</div>
					<div class="newsletter-input-wrap">
						<span class="newsletter-mail-icon" aria-hidden="true">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
								<polyline points="22,6 12,13 2,6"/>
							</svg>
						</span>
						<input
							type="email"
							name="newsletter_email"
							class="newsletter-input"
							placeholder="Enter your email"
							required
							aria-label="Enter your email"
						/>
						<button type="submit" class="newsletter-submit-btn">
							<span>Connect</span>
							<span class="btn-arrow" aria-hidden="true">&rarr;</span>
						</button>
					</div>
					<p class="newsletter-status" role="status" aria-live="polite"></p>
				</form>
			</div>

			<div class="footer-bottom-row">
				<p class="footer-copyright">
					&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> savestory. Made for the things worth keeping.
				</p>
			</div>

		</div><!-- .footer-container -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
