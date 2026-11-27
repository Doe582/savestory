<?php
savestory_theme_faq_section(
	'faqAccordionCaptionFmt',
	'Caption formatter',
	'FAQs',
	'Spacing, bullets, and the feed “more” cutoff.',
	array(
		array( 'q' => 'What does the formatter change?', 'a' => 'It can clean extra spaces, capitalize sentences, add space after punctuation, swap dash bullets for emojis, strip emojis, and preserve blank lines for Instagram.' ),
		array( 'q' => 'What is the 125-character cut?', 'a' => 'The feed hides the rest of a caption behind “more” after about 125 characters. The preview marks that point.' ),
		array( 'q' => 'How many hashtags can I use?', 'a' => 'Instagram allows up to 30. The counter flags anything above that.' ),
		array( 'q' => 'What is the hook check?', 'a' => 'It looks at your first line. A number or a question is treated as a stronger opening than a very short or generic line.' ),
	)
);
