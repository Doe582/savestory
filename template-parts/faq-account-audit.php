<?php
/**
 * FAQ for Instagram Account Audit.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionAudit',
	'Account audit',
	'FAQs.',
	'What the 0–100 score measures, how to use the action list, and how often to re-run it.',
	array(
		array(
			'q' => 'What does this Instagram audit measure?',
			'a' => 'It scores your account 0–100 using engagement, growth signals, profile optimization, and content mix — based on numbers you enter plus a short profile/content checklist. No login or scraping.',
		),
		array(
			'q' => 'How should I use the prioritized action list?',
			'a' => 'Start with high-priority items first. They’re ordered by impact so you can fix the biggest gaps before polishing lower-priority details.',
		),
		array(
			'q' => 'Is the score an official Instagram ranking?',
			'a' => 'No. It’s a heuristic based on your inputs and industry benchmarks. Treat it as a direction-finder to improve your profile and posting habits.',
		),
		array(
			'q' => 'How often should I re-run the audit?',
			'a' => 'Monthly is a good cadence — enough time for posting and profile changes to show up without obsessing over daily noise.',
		),
	)
);
