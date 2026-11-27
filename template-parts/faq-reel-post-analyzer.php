<?php
/**
 * FAQ for Reel & Post Analyzer.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionAnalyzer',
	'Reel & post',
	'analyzer FAQs.',
	'How the virality score is weighted, and why Reels are scored differently from feed posts.',
	array(
		array(
			'q' => 'What is a Virality Score?',
			'a' => 'It’s a 0–100 score built from weighted signals — shares, saves, engagement, reach, and (for Reels) retention. Shares and saves carry the most weight because they best predict distribution beyond your followers.',
		),
		array(
			'q' => 'Should I analyze Reels differently from posts?',
			'a' => 'Yes. Reels include views and retention in the model. Single posts and carousels calculate rates against followers, since Instagram doesn’t expose the same view graph for those formats.',
		),
		array(
			'q' => 'What’s a good engagement, save, or share rate?',
			'a' => 'It depends on format and audience size, but high save and share rates are especially valuable — they tell the algorithm people want to keep or send your content, which often unlocks broader reach.',
		),
		array(
			'q' => 'How accurate is the retention dropdown?',
			'a' => 'It’s an honest approximation of your Insights retention graph: early drop-off, ~halfway, or mostly finished. Use it as a signal, not a lab measurement.',
		),
	)
);
