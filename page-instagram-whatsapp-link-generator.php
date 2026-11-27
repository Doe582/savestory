<?php
/**
 * Template Name: Instagram WhatsApp Link Generator
 *
 * @package savestory
 */
get_header();
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main ig-tl-page">
		<div class="ig-tl-shell" data-link-tool="whatsapp">
			<section class="ig-tl-split-hero">
				<div class="ig-tl-split-hero-inner">
					<div class="ig-tl-split-hero-copy">
						<div class="ig-tl-hero-badge">WHATSAPP LINK</div>
						<h1 class="ig-tl-hero-title">Instagram <em>WhatsApp Link Generator</em></h1>
						<p class="ig-tl-hero-sub">Create click-to-chat links for WhatsApp. Add a phone number and optional prefilled message — instantly.</p>
						<div class="ig-tl-hero-fields">
							<div class="ig-tl-phone">
								<label class="ig-tl-field">
									<span>Code</span>
									<input type="text" data-code value="+91" placeholder="+91" inputmode="tel" autocomplete="tel-country-code">
								</label>
								<label class="ig-tl-field">
									<span>Phone number</span>
									<input type="tel" data-phone placeholder="9876543210" inputmode="numeric" autocomplete="tel-national">
								</label>
							</div>
							<label class="ig-tl-field">
								<span>Prefilled message (optional)</span>
								<textarea data-message placeholder="Hi! I'm interested in your services..."></textarea>
								<small class="ig-tl-meta" data-count>0 characters</small>
							</label>
							<p class="ig-tl-error" data-error></p>
							<div class="ig-tl-actions">
								<button class="ig-calc-submit" type="button" data-generate>
									<svg class="ig-tl-btn-link" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
									<span>Generate WhatsApp link</span>
								</button>
							</div>
						</div>
					</div>
					<?php get_template_part( 'template-parts/ig-tl-phone', null, array( 'kind' => 'wa' ) ); ?>
				</div>
			</section>
			<div class="front-page-body-container">
				<section class="comment-dm-section">
					<div class="comment-dm-container ig-tl-narrow">
						<section class="ig-tl-board ig-tl-result" data-result>
							<span class="comment-dm-eyebrow">YOUR LINK</span>
							<code class="ig-tl-url" data-url></code>
							<div class="ig-tl-actions">
								<button class="ig-calc-submit" type="button" data-copy><span>Copy link</span></button>
								<button class="ig-tl-ghost" type="button" data-test>Open link</button>
							</div>
						</section>
					</div>
				</section>
				<?php get_template_part( 'template-parts/faq', 'whatsapp-link-generator' ); ?>
			</div>
		</div>
	</main>
</div>
<?php get_footer();
