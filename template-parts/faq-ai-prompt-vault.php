<?php
savestory_theme_faq_section(
	'faqAccordionVault',
	'AI prompt vault',
	'FAQs',
	'How to use the prompts with ChatGPT or Claude, and where favorites are stored.',
	array(
		array( 'q' => 'Do these prompts run on your server?', 'a' => 'No. Copy a prompt, replace the [BRACKETS], and paste into your own AI chat. Nothing is sent to Autopublix’s API from this page.' ),
		array( 'q' => 'What are the bracketed words?', 'a' => 'Placeholders such as [YOUR NICHE] and [DESCRIBE YOUR PHOTO]. Swap them for real details so the model has something specific to write.' ),
		array( 'q' => 'Where are favorites saved?', 'a' => 'Only in this browser under savestory_vault_favorites. Clearing site data removes them.' ),
		array( 'q' => 'Can I use prompts for Reels and carousels too?', 'a' => 'Yes. Filter by category — Reels scripts, carousels, bios, DMs, growth, and brand pitches are all included.' ),
	)
);
