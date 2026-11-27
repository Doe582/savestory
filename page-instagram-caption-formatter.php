<?php
/**
 * Template Name: Instagram Caption Formatter
 *
 * @package savestory
 */
get_header();
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main ig-tl-page">
		<div data-caption-formatter>
			<section class="ig-tl-split-hero">
				<div class="ig-tl-split-hero-inner">
					<div class="ig-tl-split-hero-copy">
						<div class="ig-tl-hero-badge">CAPTION FORMATTER</div>
						<h1 class="ig-tl-hero-title">Instagram <em>Caption Formatter</em></h1>
						<p class="ig-tl-hero-sub">Polish your caption before you post: spacing that survives publishing, emoji bullets, sentence cleanup, a first-line hook check, and live counters.</p>
						<div class="ig-tl-hero-fields">
							<label class="ig-tl-field">
								<span>Caption</span>
								<textarea data-text placeholder="Paste your caption here...">my 3 favorite hooks for reels

- start with a question
- show the result first
- call out your audience

follow for more creator tips
#reels #instagramtips #creatortips</textarea>
							</label>
							<div class="ig-tl-counts">
								<span data-chars></span>
								<span data-tags></span>
							</div>
							<div class="ig-tl-actions">
								<button class="ig-tl-ghost" type="button" data-clear>Clear</button>
								<button class="ig-calc-submit" type="button" data-copy><span>Copy formatted caption</span></button>
							</div>
						</div>
					</div>
					<?php get_template_part( 'template-parts/ig-tl-phone', null, array( 'kind' => 'caption' ) ); ?>
				</div>
			</section>
			<div class="front-page-body-container">
				<section class="comment-dm-section">
					<div class="comment-dm-container">
						<div class="ig-tl-board">
							<span class="comment-dm-eyebrow">POLISH</span>
							<h2>Format options</h2>
							<p>Toggle cleanup, pick emoji bullets, and check your hook. The iPhone preview updates live — including Instagram’s 125-character “more” cut.</p>
							<div class="ig-tl-options">
								<label class="ig-tl-check"><input type="checkbox" data-opt="breaks" checked> Preserve line breaks for Instagram</label>
								<label class="ig-tl-check"><input type="checkbox" data-opt="spaces" checked> Clean up extra spaces</label>
								<label class="ig-tl-check"><input type="checkbox" data-opt="caps" checked> Capitalize sentences</label>
								<label class="ig-tl-check"><input type="checkbox" data-opt="punct" checked> Add spacing after punctuation</label>
								<label class="ig-tl-check"><input type="checkbox" data-opt="emojis"> Strip emojis</label>
							</div>
							<p class="ig-tl-label">Emoji bullets</p>
							<div class="ig-tl-chips" data-bullets>
								<button class="ig-tl-chip" type="button" data-bullet="NONE">None</button>
								<button class="ig-tl-chip" type="button" data-bullet="👉">👉</button>
								<button class="ig-tl-chip" type="button" data-bullet="✅">✅</button>
								<button class="ig-tl-chip" type="button" data-bullet="🔥">🔥</button>
								<button class="ig-tl-chip" type="button" data-bullet="⭐">⭐</button>
								<button class="ig-tl-chip" type="button" data-bullet="💡">💡</button>
								<button class="ig-tl-chip" type="button" data-bullet="📌">📌</button>
								<button class="ig-tl-chip is-on" type="button" data-bullet="✨">✨</button>
							</div>
							<p class="ig-tl-hook" data-hook></p>
							<p class="ig-tl-hint">Paste straight into Instagram. The formatting travels with the text.</p>
						</div>
					</div>
				</section>
				<?php get_template_part( 'template-parts/faq', 'caption-formatter' ); ?>
			</div>
		</div>
	</main>
</div>
<?php get_footer();
