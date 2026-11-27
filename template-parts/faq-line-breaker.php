<?php
savestory_theme_faq_section(
	'faqAccordionLineBreak',
	'Line breaker',
	'FAQs',
	'Why Instagram eats empty lines, and how this tool keeps them.',
	array(
		array( 'q' => 'Why do my caption line breaks disappear?', 'a' => 'Instagram strips lines that are only spaces. This tool puts an invisible Braille blank on empty lines so the gap survives.' ),
		array( 'q' => 'Does it change my words?', 'a' => 'No. It only trims trailing spaces and fills blank lines. Your wording stays the same.' ),
		array( 'q' => 'Is there a character limit?', 'a' => 'Instagram captions allow up to 2,200 characters. The counter turns red if you go over, but you can still copy.' ),
		array( 'q' => 'Can I use this in a bio?', 'a' => 'Yes. Bios also collapse empty lines, so the same trick helps there.' ),
	)
);
