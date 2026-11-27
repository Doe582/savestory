<?php
/**
 * Template Name: Instagram Line Breaker
 *
 * @package savestory
 */
get_header();
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main ig-tl-page">
		<div data-line-breaker>
			<section class="ig-tl-split-hero">
				<div class="ig-tl-split-hero-inner">
					<div class="ig-tl-split-hero-copy">
						<div class="ig-tl-hero-badge">LINE BREAKER</div>
						<h1 class="ig-tl-hero-title">Instagram <em>Line Breaker</em></h1>
						<p class="ig-tl-hero-sub">Add line breaks and spacing to captions and bios. Empty lines stay visible after you post instead of collapsing.</p>
						<div class="ig-tl-hero-fields">
							<label class="ig-tl-field">
								<span>Write your text</span>
								<textarea data-text placeholder="Type or paste your Instagram caption here...">Hook line

Blank line stays

Call to action</textarea>
								<small class="ig-tl-meta" data-count>0 / 2,200</small>
							</label>
							<div class="ig-tl-actions">
								<button class="ig-tl-ghost" type="button" data-clear>Clear</button>
								<button class="ig-calc-submit" type="button" data-copy><span>Copy</span></button>
							</div>
							<p class="ig-tl-hint">Ready to copy and paste to Instagram. Blank lines stay visible after you post.</p>
						</div>
					</div>
					<?php get_template_part( 'template-parts/ig-tl-phone', null, array( 'kind' => 'break' ) ); ?>
				</div>
			</section>
			<div class="front-page-body-container">
				<?php get_template_part( 'template-parts/faq', 'line-breaker' ); ?>
			</div>
		</div>
	</main>
</div>
<?php get_footer();
