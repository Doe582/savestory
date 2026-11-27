<?php
savestory_theme_faq_section(
	'faqAccordionCaption',
	'AI caption',
	'FAQs',
	'How captions are built, and whether this calls a live AI API.',
	array(
		array( 'q' => 'Does this use a live AI API?', 'a' => 'No. The public Autopublix caption tool fills proven templates with your topic, tone, length, emojis, hashtags, and CTA. Autopublix’s product API has a separate caption helper for in-app posts; this page uses the same public generator logic so it works without login.' ),
		array( 'q' => 'What does the optional image do?', 'a' => 'It is only a local preview. Captions are generated from the description you type, not from image recognition.' ),
		array( 'q' => 'How many captions do I get?', 'a' => 'Three options per generate, so you can pick the closest fit and edit before posting.' ),
		array( 'q' => 'Should I post the caption as-is?', 'a' => 'Treat it as a first draft. Add specifics only you know, and check hashtags for relevance.' ),
	)
);
