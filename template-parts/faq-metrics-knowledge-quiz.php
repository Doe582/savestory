<?php
/**
 * FAQ for Metrics Knowledge Quiz.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionQuiz',
	'Metrics quiz',
	'FAQs',
	'What the quiz covers, how scoring works, and the reach vs impressions distinction.',
	array(
		array(
			'q' => 'What does this Instagram metrics quiz cover?',
			'a' => 'Core analytics concepts creators use daily — reach vs impressions, engagement signals, algorithm basics, and messaging policy windows — with instant explanations after each answer.',
		),
		array(
			'q' => 'How is the final score calculated?',
			'a' => 'You get one point per correct answer out of 12. Your tier (Beginner through Expert) is based on that total.',
		),
		array(
			'q' => 'Can I retake the quiz?',
			'a' => 'Yes. Retake anytime — especially after a few weeks of studying your own Insights — and compare scores.',
		),
		array(
			'q' => 'What’s the difference between reach and impressions?',
			'a' => 'Reach counts unique accounts that saw your content. Impressions count every display, including repeats by the same person — so impressions always equal or exceed reach (Instagram now often labels them “views”).',
		),
	)
);
