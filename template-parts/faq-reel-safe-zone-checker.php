<?php
/**
 * FAQ accordion for Instagram Reel Safe Zone Checker.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionSafeZone',
	'',
	'',
	'Learn about Instagram Reel dimensions, safe margins, and UI overlay areas.',
	array(
		array(
			'q' => 'What is the Instagram Reel Safe Zone?',
			'a' => 'The Reel Safe Zone is the central area of a 9:16 vertical video (1080×1920 px) where subtitles, text, and key visuals remain visible without being covered by Instagram\'s interface (like buttons, audio title, profile name, and search bar).',
		),
		array(
			'q' => 'What are the dimensions to keep text safe?',
			'a' => 'Keep critical text, stickers, and faces at least 220 pixels from the top, 420 pixels from the bottom, and 120 pixels from the right edge. Also keep important content within the center 1080×1080 area so it looks great on the profile grid.',
		),
		array(
			'q' => 'Can I test both videos and images?',
			'a' => 'Yes. You can upload an MP4/WebM video or a PNG/JPG graphic, or use our sample Reel template to test your creative against real Instagram UI buttons before posting.',
		),
		array(
			'q' => 'Can I download the preview with the safe zone overlay?',
			'a' => 'Yes. You can export a high-resolution snapshot with or without the UI guides to share with clients, editors, or team members for feedback.',
		),
	)
);
