<?php
savestory_theme_faq_section(
	'faqAccordionBoldItalic',
	'Bold italic',
	'FAQs',
	'How to fake bold and italic on Instagram.',
	array(
		array( 'q' => 'How do you bold text on Instagram?', 'a' => 'You cannot natively. Paste Unicode characters that look bold instead of using a formatting button.' ),
		array( 'q' => 'Do italic digits exist?', 'a' => 'Unicode has no italic digits for the sans-italic set, so numbers stay regular in that style.' ),
		array( 'q' => 'Can I mix styles?', 'a' => 'Yes. Copy bold for a headline word and keep the rest of the caption in normal text.' ),
		array( 'q' => 'Why might a screen reader struggle?', 'a' => 'Many announce each letter as a mathematical symbol. Use fancy styles sparingly.' ),
	)
);
