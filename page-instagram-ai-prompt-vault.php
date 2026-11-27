<?php
/**
 * Template Name: Instagram AI Prompt Vault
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
					<span class="hero-badge-text">Instagram AI Prompt Vault</span>
				</div>
				<h1 class="hero-title">Instagram AI Prompt Vault</h1>
				<p class="hero-subtitle">Copy-ready prompts for captions, hooks, Reels scripts, carousels, bios, DMs, and brand pitches. Replace the highlighted variables, then paste into ChatGPT or Claude. Star favorites — they stay in this browser.</p>
			</div>
		</section>
		<div class="front-page-body-container">
			<section class="comment-dm-section">
				<div class="comment-dm-container">
					<div class="ig-gen-board ig-gen-board-xl" data-vault>
						<header class="ig-gen-board-head">
							<span class="comment-dm-eyebrow">PROMPT VAULT</span>
							<h2>Browse the vault</h2>
							<p>Filter by category, search, then copy a prompt and swap the [BRACKETS] for your niche.</p>
						</header>

						<div class="ig-vault-cats" data-cats></div>

						<label class="ig-vault-search">
							<span class="screen-reader-text">Search prompts</span>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
							<input type="search" data-field="search" placeholder="Search prompts (e.g. hook, launch, carousel…)">
						</label>

						<p class="ig-vault-meta">Showing <strong data-count>0</strong> prompts</p>
						<div class="ig-vault-grid" data-output></div>
					</div>
					<p class="comment-dm-disclaimer">Prompts are a local library. Favorites are stored only in your browser (savestory_vault_favorites).</p>
				</div>
			</section>
			<?php get_template_part( 'template-parts/faq', 'ai-prompt-vault' ); ?>
		</div>
	</main>
</div>
<?php get_footer();
