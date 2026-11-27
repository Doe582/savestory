<?php
/**
 * Template Name: Instagram Font Generator
 *
 * @package savestory
 */
get_header();
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main ig-tl-page">
		<div data-font-tool="fancy">
			<section class="ig-tl-split-hero">
				<div class="ig-tl-split-hero-inner">
					<div class="ig-tl-split-hero-copy">
						<div class="ig-tl-hero-badge">FONT GENERATOR</div>
						<h1 class="ig-tl-hero-title">Instagram <em>Font Generator</em></h1>
						<p class="ig-tl-hero-sub">Stand out in the feed. Type your text, see Unicode fonts instantly, and copy cursive, gothic, bubbles, and more for bios and captions.</p>
						<div class="ig-tl-hero-fields">
							<label class="ig-tl-field">
								<span>Your text</span>
								<textarea data-text placeholder="Type your text here...">Type something...</textarea>
							</label>
						</div>
					</div>
					<?php get_template_part( 'template-parts/ig-tl-phone', null, array( 'kind' => 'font' ) ); ?>
				</div>
			</section>
			<div class="front-page-body-container">
				<section class="comment-dm-section">
					<div class="comment-dm-container">
						<div class="ig-tl-board">
							<span class="comment-dm-eyebrow">FONTS</span>
							<h2>Copy any font</h2>
							<p>Instagram has no font picker. These styles are Unicode characters you can paste anywhere. Tap a style to preview it on the profile.</p>
							<div class="ig-tl-fonts" data-fonts></div>
						</div>
					</div>
				</section>
				<?php get_template_part( 'template-parts/faq', 'font-generator' ); ?>
			</div>
		</div>
	</main>
</div>
<?php get_footer();
