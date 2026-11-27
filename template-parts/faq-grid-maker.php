<?php
savestory_theme_faq_section(
	'faqAccordionGridMaker',
	'Grid maker',
	'FAQs',
	'How this Instagram grid splitter works.',
	array(
		array( 'q' => 'When do grid settings appear?', 'a' => 'Upload an image first. The live preview and settings open only after a photo is chosen. Change image takes you back to the drop zone.' ),
		array( 'q' => 'What formats can I split into?', 'a' => '3×3, 2×2, 2×3, and 3×2. Pick a cell ratio (square, 4:5, 16:9, or 9:16) so each piece matches Instagram’s crop.' ),
		array( 'q' => 'How do I post so the grid lines up?', 'a' => 'The ZIP labels pieces 1…n in reading order. Instagram fills a profile from newest to oldest, so upload from the last piece first.' ),
		array( 'q' => 'What file do I get?', 'a' => 'A ZIP of JPEG pieces, split in your browser. Nothing is uploaded.' ),
		array( 'q' => 'Will the image be cropped?', 'a' => 'Yes. The source is centered and cropped to the total grid aspect ratio so every cell is even. The live preview uses the same crop.' ),
	)
);
