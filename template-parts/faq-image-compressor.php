<?php
/**
 * FAQ accordion for Instagram Image Compressor.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionImageCompressor',
	'',
	'',
	'Answers about compressing Instagram photos, resolution limits, and image quality.',
	array(
		array(
			'q' => 'How does the Instagram Image Compressor work?',
			'a' => 'Our tool uses high-performance browser Canvas algorithms to compress your images locally. It reduces redundant metadata and optimizes pixel compression while preserving sharp details and vibrant colors.',
		),
		array(
			'q' => 'What is the optimal image size for Instagram posts?',
			'a' => 'Instagram recommends a width of 1080 pixels (1080×1080 for square, 1080×1350 for portrait, or 1080×566 for landscape). Compressing your image to under 1.5 MB with 1080px width prevents Instagram from applying harsh automatic compression.',
		),
		array(
			'q' => 'Will my photo lose clarity or look blurry?',
			'a' => 'No. By choosing the Instagram Recommended preset (75%–85% quality), you get up to 70–80% smaller file sizes with zero noticeable difference in visual sharpness on mobile and desktop screens.',
		),
		array(
			'q' => 'Are my images uploaded to any server?',
			'a' => 'Never. All compression takes place 100% locally inside your web browser. Your private photos never leave your device, ensuring complete privacy and immediate results.',
		),
	)
);
