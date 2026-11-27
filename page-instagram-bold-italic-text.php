<?php
/**
 * Template Name: Instagram Bold & Italic Text
 *
 * @package savestory
 */
get_header();
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main ig-tl-page">
		<div data-font-tool="bold">
			<section class="ig-tl-split-hero">
				<div class="ig-tl-split-hero-inner">
					<div class="ig-tl-split-hero-copy">
						<div class="ig-tl-hero-badge">BOLD &amp; ITALIC</div>
						<h1 class="ig-tl-hero-title">Instagram <em>Bold &amp; Italic Text</em></h1>
						<p class="ig-tl-hero-sub">Type once, get copy-ready Unicode styles: bold, italic, bold italic, monospace, small caps, and more. Preview in a bio before you paste.</p>
						<div class="ig-tl-hero-fields">
							<label class="ig-tl-field">
								<span>Your text</span>
								<textarea data-text placeholder="Turn followers into customers">Turn followers into customers</textarea>
							</label>
							<div class="ig-tl-actions">
								<button class="ig-tl-ghost" type="button" data-clear>Clear</button>
								<button class="ig-calc-submit" type="button" data-copy-global><span>Copy this style</span></button>
							</div>
						</div>
					</div>
					<?php get_template_part( 'template-parts/ig-tl-phone', null, array( 'kind' => 'bold' ) ); ?>
				</div>
			</section>
			<div class="front-page-body-container">
				<section class="comment-dm-section">
					<div class="comment-dm-container">
						<div class="ig-tl-board">
							<span class="comment-dm-eyebrow">FORMAT</span>
							<h2>Bold text for Instagram</h2>
							<p>Instagram has no formatting button, so you paste Unicode characters that look bold instead. Pick a style to preview it on the profile, then copy it into your bio, caption, or comments.</p>
							<div class="ig-tl-fonts" data-fonts></div>
							<p class="ig-tl-access">Screen readers often announce these characters one by one, or skip them. Use fancy Unicode sparingly — bold a few key words, keep the rest regular.</p>
						</div>
					</div>
				</section>
				<?php get_template_part( 'template-parts/faq', 'bold-italic-text' ); ?>
			</div>
		</div>
	</main>
</div>
<?php get_footer();
