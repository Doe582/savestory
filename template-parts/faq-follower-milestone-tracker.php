<?php
/**
 * FAQ for Follower Milestone Tracker.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionTracker',
	'Milestone tracker',
	'FAQs.',
	'How follower growth is logged, where the data lives, and how projections work.',
	array(
		array(
			'q' => 'How do you track Instagram follower growth?',
			'a' => 'Log your follower count on a consistent cadence (weekly works well), chart the entries so the trend is visible, and use recent gains ÷ days elapsed to project your next milestone.',
		),
		array(
			'q' => 'Is my data uploaded anywhere?',
			'a' => 'No. Entries are stored only in your browser’s local storage. Nothing is sent to our servers.',
		),
		array(
			'q' => 'Why does the projection say I need more entries?',
			'a' => 'You need at least two dated entries to estimate daily growth. Flat or negative recent trends also block a reliable ETA.',
		),
		array(
			'q' => 'Can I back up or restore my log?',
			'a' => 'Yes — export as CSV to the clipboard, or paste CSV rows (date,followers) to import. Matching dates update existing entries.',
		),
	)
);
