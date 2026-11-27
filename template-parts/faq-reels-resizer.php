<?php
/**
 * FAQ accordion for Reels Resizer.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionReelsResizer',
	'',
	'',
	'Everything you need to know about resizing videos for Instagram Reels, Stories, and Feeds.',
	array(
		array(
			'q' => 'What is the best aspect ratio for Instagram Reels?',
			'a' => 'The standard and optimal aspect ratio for Instagram Reels is <strong>9:16 vertical</strong> with a recommended resolution of <strong>1080 × 1920 pixels</strong>. This ensures full-screen immersion without unexpected cropping.',
		),
		array(
			'q' => 'How do I convert horizontal (16:9) video into a 9:16 vertical Reel?',
			'a' => 'Upload your horizontal video and select <strong>Blur Background</strong> mode. The tool places your video in the frame and fills the remaining space with a softened blur.',
		),
		array(
			'q' => 'What is the difference between “Crop to Fill” and “Fit with Blur”?',
			'a' => '<strong>Fit with Blur</strong> keeps 100% of your original video visible and fills empty margins with a blurred background. <strong>Crop to Fill</strong> zooms in until the frame is covered, cutting sides of horizontal videos.',
		),
		array(
			'q' => 'Can I resize videos for Instagram feed posts as 1:1 or 4:5?',
			'a' => 'Yes. In addition to 9:16 Reels, you can resize videos to <strong>1:1 Square (1080×1080)</strong> and <strong>4:5 Portrait (1080×1350)</strong> for feed posts.',
		),
		array(
			'q' => 'Is there any quality loss when resizing my video?',
			'a' => 'Videos are rendered at high-definition resolution (1080p), preserving sharp text, colors, and smooth playback.',
		),
		array(
			'q' => 'Is Reels Resizer completely free with no watermark?',
			'a' => 'Yes. SaveStory never adds watermarks, never requires an account, and processes files in your browser.',
		),
	)
);
