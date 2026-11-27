<?php
/**
 * Template Name: Instagram DM Link Generator
 *
 * @package savestory
 */
get_header();
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main ig-tl-page">
		<form class="ig-tl-shell" data-link-tool="dm" action="#" method="post">
			<section class="ig-tl-split-hero">
				<div class="ig-tl-split-hero-inner">
					<div class="ig-tl-split-hero-copy">
						<div class="ig-tl-hero-badge">DM LINK</div>
						<h1 class="ig-tl-hero-title">Instagram <em>DM Link Generator</em></h1>
						<p class="ig-tl-hero-sub">Create a direct one-click ig.me link for your Instagram followers to send you a Direct Message. Perfect for link-in-bio, websites, or newsletters.</p>
						<div class="ig-tl-hero-fields">
							<label class="ig-tl-field" for="ig-dm-username">
								<span>Instagram username (without @)</span>
								<span class="ig-tl-prefix">
									<em aria-hidden="true">ig.me/m/</em>
									<input id="ig-dm-username" type="text" name="username" data-input placeholder="your_username" autocomplete="username" spellcheck="false" maxlength="30">
								</span>
							</label>
							<p class="ig-tl-error" data-error role="alert"></p>
							<div class="ig-tl-actions">
								<button class="ig-calc-submit ig-dm-generate" type="submit" data-generate>
									<span class="ig-tl-btn-spin" aria-hidden="true"></span>
									<svg class="ig-tl-btn-link" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
									<span data-generate-label>Generate DM link</span>
								</button>
							</div>
						</div>
					</div>
					<?php get_template_part( 'template-parts/ig-tl-phone', null, array( 'kind' => 'dm' ) ); ?>
				</div>
			</section>
			<div class="front-page-body-container" data-result-wrapper hidden>
				<section class="comment-dm-section" hidden>
					<div class="comment-dm-container ig-tl-narrow">
						<section class="ig-tl-board ig-tl-result ig-dm-result" data-result hidden>
							<span class="comment-dm-eyebrow">YOUR LINK</span>
							<h3 class="ig-dm-result-title">Click-to-DM URL</h3>
							<div class="ig-tl-url-row">
								<code class="ig-tl-url" data-url></code>
								<button class="ig-tl-icon-copy" type="button" data-copy aria-label="Copy link">
									<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
									<span>Copy</span>
								</button>
								<button class="ig-tl-icon-open" type="button" data-test>
									<span>Open link</span>
									<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
								</button>
							</div>
							<div class="ig-dm-qr-stage" data-qr-stage>
								<div class="ig-tl-qr-loader" data-qr-loader>
									<span class="ig-tl-qr-spin" aria-hidden="true"></span>
									<span>Loading QR…</span>
								</div>
								<div class="ig-tl-qr">
									<img data-qr-img alt="QR code for your Instagram DM link" width="220" height="220">
									<p class="ig-tl-hint">Scan to open a chat with <span data-user-label>this account</span>.</p>
								</div>
								<button class="ig-dm-qr-download" type="button" data-qr>
									<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12"/><path d="m7 11 5 5 5-5"/><path d="M5 21h14"/></svg>
									<span>Download QR</span>
								</button>
							</div>
						</section>
					</div>
				</section>
			</div>
		</form>
		<div class="front-page-body-container">
			<?php get_template_part( 'template-parts/how-to-save-dm-link' ); ?>
			<?php get_template_part( 'template-parts/why-choose-us-dm-link' ); ?>
			<?php get_template_part( 'template-parts/faq', 'dm-link-generator' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
