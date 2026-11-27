<?php
/**
 * Template Name: Instagram Carousel Text Splitter
 *
 * @package savestory
 */
get_header();
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main ig-tl-page">
		<div data-carousel-splitter>
			<section class="ig-tl-split-hero">
				<div class="ig-tl-split-hero-inner">
					<div class="ig-tl-split-hero-copy">
						<div class="ig-tl-hero-badge">CAROUSEL SPLITTER</div>
						<h1 class="ig-tl-hero-title">Instagram <em>Carousel Text Splitter</em></h1>
						<p class="ig-tl-hero-sub">Paste your long text, pick a character limit, and get structured carousel slides. Sentences stay intact unless a line is too long.</p>
						<div class="ig-tl-hero-fields">
							<label class="ig-tl-field">
								<span>Your text</span>
								<textarea data-text placeholder="Paste your long text here...">Stop scrolling if your captions keep getting ignored.

Here is the hook that actually works. Then the proof. Then one example your audience can copy.

Save this post if you want the full carousel.</textarea>
								<small class="ig-tl-meta"><span data-chars>0 characters</span> · <span data-words>0 words</span></small>
							</label>
							<div class="ig-tl-actions">
								<button class="ig-calc-submit" type="button" data-generate>Split into slides</button>
								<button class="ig-tl-ghost" type="button" data-copy-all hidden><span>Copy all</span></button>
								<span class="ig-tl-meta" data-badge>0 slides</span>
							</div>
						</div>
					</div>
					<?php get_template_part( 'template-parts/ig-tl-phone', null, array( 'kind' => 'carousel' ) ); ?>
				</div>
			</section>
			<div class="front-page-body-container">
				<section class="comment-dm-section">
					<div class="comment-dm-container">
						<div class="ig-tl-board">
							<span class="comment-dm-eyebrow">SPLIT</span>
							<h2>Slide settings</h2>
							<p>Character limit per slide</p>
							<div class="ig-tl-chips">
								<button class="ig-tl-chip" type="button" data-preset="200">200</button>
								<button class="ig-tl-chip" type="button" data-preset="500">500</button>
								<button class="ig-tl-chip is-on" type="button" data-preset="1000">1000</button>
								<button class="ig-tl-chip" type="button" data-preset="1500">1500</button>
								<button class="ig-tl-chip" type="button" data-preset="2200">2200</button>
							</div>
							<label class="ig-tl-field">
								<span>Custom limit</span>
								<input type="number" data-limit min="50" max="2200" value="1000">
							</label>
							<div class="ig-tl-options">
								<label class="ig-tl-check"><input type="checkbox" data-opt="sentences" checked> Keep sentences together</label>
								<label class="ig-tl-check"><input type="checkbox" data-opt="numbers"> Add slide numbers</label>
								<label class="ig-tl-check"><input type="checkbox" data-opt="cta"> Add CTA on last slide</label>
							</div>
							<div class="ig-tl-slides" data-slides></div>
						</div>
						<section class="ig-tl-tips" aria-labelledby="carousel-tips-title">
							<span class="comment-dm-eyebrow">BEST PRACTICES</span>
							<h3 id="carousel-tips-title">Carousel tips</h3>
							<article><strong>Aim for 5–10 slides</strong><p>Carousels with 5–10 slides get the most saves and shares. Any more and drop-off kicks in.</p></article>
							<article><strong>Hook on slide 1</strong><p>Make the first slide a bold claim, question, or promise. If slide 1 does not stop the scroll, no one sees the rest.</p></article>
							<article><strong>CTAs on the last slide</strong><p>Save this post / Follow for more / Share with a friend. End with a single clear CTA — not all three.</p></article>
							<article><strong>Put details in the caption</strong><p>Use slides for key points. Put expanded details, links, and context in the caption.</p></article>
							<article><strong>Carousels drive saves</strong><p>Saves are a strong Instagram signal. Educational carousels often outperform single-image posts on save rate.</p></article>
						</section>
					</div>
				</section>
				<?php get_template_part( 'template-parts/faq', 'carousel-text-splitter' ); ?>
			</div>
		</div>
	</main>
</div>
<?php get_footer();
