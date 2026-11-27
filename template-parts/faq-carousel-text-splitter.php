<?php
savestory_theme_faq_section(
	'faqAccordionCarouselSplit',
	'Carousel splitter',
	'FAQs',
	'How long text is split into carousel slides.',
	array(
		array( 'q' => 'How are slides split?', 'a' => 'With Keep sentences on, text splits on punctuation and line breaks, then by words if a sentence is still too long. Turn it off to pack by words only.' ),
		array( 'q' => 'What do slide numbers and CTA do?', 'a' => 'Slide numbers add “Slide 1/N” on each card. CTA appends “Save this post & Follow for more!” on the last slide. Limits shrink so those extras still fit.' ),
		array( 'q' => 'How many slides should I use?', 'a' => 'Five to ten slides usually hold attention. Longer carousels drop off faster.' ),
		array( 'q' => 'Can I copy everything at once?', 'a' => 'Yes. Copy all joins slides with a --- separator so you can paste them one by one.' ),
	)
);
