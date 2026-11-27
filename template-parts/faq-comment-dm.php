<?php
/**
 * FAQ accordion for Comment-to-DM Calculator.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionCommentDm',
	'',
	'',
	'A quick guide to the estimates, conversion steps, and assumptions behind your projection.',
	array(
		array( 'q' => 'What does comment-to-DM automation do?', 'a' => 'It sends an automated Instagram direct message when someone comments with a keyword you specify, often to deliver a link, resource, or next step.' ),
		array( 'q' => 'How are the monthly results calculated?', 'a' => 'The calculator multiplies average comments by monthly posts, then applies the keyword trigger, DM open, link click, and lead conversion rates in sequence.' ),
		array( 'q' => 'What does estimated monthly value mean?', 'a' => 'It is the projected leads captured multiplied by the value you enter per lead. Use your own average lead value for a more useful estimate.' ),
		array( 'q' => 'Are these guaranteed results?', 'a' => 'No. This is a directional estimate based on the values you provide. Actual results vary with your audience, offer, content, and message.' ),
	)
);
