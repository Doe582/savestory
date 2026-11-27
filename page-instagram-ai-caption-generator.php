<?php
/**
 * Template Name: Instagram AI Caption Generator
 *
 * @package savestory
 */
get_header();
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">
		<section class="hero-section hero-live-section" id="hero-section">
			<canvas class="hero-live-canvas" aria-hidden="true"></canvas>
			<div class="hero-inner-container">
				<div class="hero-badge">
					<span class="hero-badge-ig" aria-hidden="true"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/instagram.svg' ); ?>" alt="" width="18" height="18" /></span>
					<span class="hero-badge-text">Instagram AI Caption Generator</span>
				</div>
				<h1 class="hero-title">Instagram Caption Generator</h1>
				<p class="hero-subtitle">Describe your post and get three caption drafts with tone, length, emojis, hashtags, and a call to action. Optional image is only a preview — captions come from what you type.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="caption-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading ig-caption-intro">
						<span class="comment-dm-eyebrow">CAPTIONS</span>
						<h2 id="caption-title">Generate caption options</h2>
						<p>Pick a tone and extras, then generate. Use <strong>AI generated</strong> to match your text, image, tone, length, hashtags, and extras.</p>
					</header>

					<div class="ig-caption-workspace" data-caption-gen>
						<div class="ig-caption-inner-grid">
							<!-- LEFT COLUMN -->
							<div class="ig-caption-col ig-caption-col-left">
								<!-- Upload Image -->
								<div class="ig-caption-block">
									<div class="ig-caption-block-head">
										<span class="ig-caption-label">Upload image</span>
										<span class="ig-caption-sublabel">Optional, preview only</span>
									</div>
									<button class="ig-caption-drop" type="button" data-pick-image>
										<input type="file" accept="image/*" data-field="image" hidden>
										<span class="ig-caption-drop-icon" aria-hidden="true">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
										</span>
										<strong>Click or drag to upload</strong>
										<span>Preview only — it does not change the captions.</span>
									</button>
									<div class="ig-caption-preview" data-image-preview hidden>
										<img alt="Post preview" data-preview-img>
										<button class="ig-caption-remove" type="button" data-remove-image aria-label="Remove image">×</button>
									</div>
								</div>

								<!-- Describe Your Post -->
								<div class="ig-caption-block ig-caption-describe-block">
									<div class="ig-caption-block-head">
										<span class="ig-caption-label">Describe your post</span>
										<span class="ig-caption-sublabel">The more detail, the better</span>
									</div>
									<div class="ig-caption-textarea-wrap">
										<textarea data-field="topic" rows="5" maxlength="500" placeholder="What’s your post about? Example: Sunday morning pour-over coffee on the balcony"></textarea>
										<div class="ig-caption-char-count"><span data-char-count>0</span>/500</div>
									</div>
									<div class="ig-caption-chips" aria-label="Example suggestions">
										<button class="ig-caption-chip" type="button" data-chip="Sunday morning coffee on the balcony">Sunday morning coffee on the balcony</button>
										<button class="ig-caption-chip" type="button" data-chip="New eco-friendly bottle launch">New eco-friendly bottle launch</button>
										<button class="ig-caption-chip" type="button" data-chip="Behind the scenes of a photoshoot">Behind the scenes of a photoshoot</button>
									</div>
								</div>
							</div>

							<!-- RIGHT COLUMN -->
							<div class="ig-caption-col ig-caption-col-right">

								<!-- TONE -->
								<div class="ig-caption-group">
									<span class="ig-caption-group-label" id="label-tone">Tone</span>
									<input type="hidden" data-field="tone" value="Casual">
									<div class="ig-caption-pills" role="radiogroup" aria-labelledby="label-tone">
										<button class="ig-caption-pill is-active" type="button" data-tone="Casual" role="radio" aria-checked="true">Casual</button>
										<button class="ig-caption-pill" type="button" data-tone="Professional" role="radio" aria-checked="false">Professional</button>
										<button class="ig-caption-pill" type="button" data-tone="Funny" role="radio" aria-checked="false">Funny</button>
										<button class="ig-caption-pill" type="button" data-tone="Inspiring" role="radio" aria-checked="false">Inspiring</button>
										<button class="ig-caption-pill" type="button" data-tone="Luxury" role="radio" aria-checked="false">Luxury</button>
										<button class="ig-caption-pill" type="button" data-tone="Witty" role="radio" aria-checked="false">Witty</button>
										<button class="ig-caption-pill" type="button" data-tone="Emotional" role="radio" aria-checked="false">Emotional</button>
									</div>
								</div>

								<!-- LANGUAGE -->
								<div class="ig-caption-group">
									<span class="ig-caption-group-label" id="label-language">Language</span>
									<input type="hidden" data-field="language" value="English">
									<div class="ig-caption-segmented ig-caption-seg-4" role="radiogroup" aria-labelledby="label-language">
										<button class="ig-caption-seg-btn is-active" type="button" data-lang="English" role="radio" aria-checked="true">English</button>
										<button class="ig-caption-seg-btn" type="button" data-lang="Hinglish" role="radio" aria-checked="false">Hinglish</button>
										<button class="ig-caption-seg-btn" type="button" data-lang="Hindi" role="radio" aria-checked="false">हिन्दी</button>
										<button class="ig-caption-seg-btn" type="button" data-lang="Gujarati" role="radio" aria-checked="false">ગુજરાતી</button>
									</div>
								</div>

								<!-- LENGTH -->
								<div class="ig-caption-group">
									<span class="ig-caption-group-label" id="label-length">Length</span>
									<input type="hidden" data-field="length" value="Short">
									<div class="ig-caption-segmented ig-caption-seg-3" role="radiogroup" aria-labelledby="label-length">
										<button class="ig-caption-seg-btn is-active" type="button" data-length="Short" role="radio" aria-checked="true">Short</button>
										<button class="ig-caption-seg-btn" type="button" data-length="Medium" role="radio" aria-checked="false">Medium</button>
										<button class="ig-caption-seg-btn" type="button" data-length="Long" role="radio" aria-checked="false">Long</button>
									</div>
								</div>

								<!-- HASHTAGS -->
								<div class="ig-caption-group">
									<span class="ig-caption-group-label" id="label-hashtags">Hashtags</span>
									<input type="hidden" data-field="hashtags" value="2">
									<div class="ig-caption-segmented ig-caption-seg-4" role="radiogroup" aria-labelledby="label-hashtags">
										<button class="ig-caption-seg-btn" type="button" data-hashtags="0" role="radio" aria-checked="false">None</button>
										<button class="ig-caption-seg-btn is-active" type="button" data-hashtags="2" role="radio" aria-checked="true">2</button>
										<button class="ig-caption-seg-btn" type="button" data-hashtags="5" role="radio" aria-checked="false">5</button>
										<button class="ig-caption-seg-btn" type="button" data-hashtags="10" role="radio" aria-checked="false">10</button>
									</div>
								</div>

								<!-- EXTRAS -->
								<div class="ig-caption-group">
									<span class="ig-caption-group-label">Extras</span>
									<div class="ig-caption-extras-box">
										<div class="ig-caption-toggle-row">
											<span class="ig-caption-toggle-text">Include emojis</span>
											<button class="ig-caption-switch is-on" type="button" data-toggle="emojis" role="switch" aria-checked="true" aria-label="Include emojis">
												<span class="ig-caption-switch-thumb"></span>
											</button>
										</div>
										<div class="ig-caption-toggle-row">
											<span class="ig-caption-toggle-text">Include call-to-action</span>
											<button class="ig-caption-switch is-on" type="button" data-toggle="cta" role="switch" aria-checked="true" aria-label="Include call-to-action">
												<span class="ig-caption-switch-thumb"></span>
											</button>
										</div>
									</div>
								</div>
							</div>

							<!-- GENERATE BUTTON (Full Width) -->
							<div class="ig-caption-action-wrap">
								<p class="ig-calc-error" data-error role="alert"></p>
								<button class="ig-caption-main-btn" type="button" data-generate>
									<svg class="ig-caption-btn-sparkle" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
										<path d="M12 2l2.4 6.8L21 12l-6.6 2.8L12 22l-2.4-7.2L3 12l6.6-3.2L12 2z"></path>
									</svg>
									<span class="ig-caption-submit-spin" aria-hidden="true"></span>
									<span data-generate-label>GENERATE CAPTIONS</span>
								</button>
							</div>
						</div>

						<!-- RESULTS SECTION -->
						<section class="ig-caption-results" data-results hidden>
							<header class="ig-caption-results-head">
								<span class="comment-dm-eyebrow">3 OPTIONS</span>
								<h3>Your generated captions</h3>
							</header>
							<div class="ig-caption-list" data-output></div>
						</section>
					</div>

					<p class="comment-dm-disclaimer">Captions are template-based starting points, not live model output. Edit before you post.</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'ai-caption-generator' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
