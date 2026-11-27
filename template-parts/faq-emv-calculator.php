<?php
/**
 * FAQ accordion for Instagram EMV Calculator.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionEmv',
	'',
	'',
	'What earned media value means, how impressions are estimated, and which CPM and engagement values to use.',
	array(
		array( 'q' => 'What is Instagram EMV (Earned Media Value)?', 'a' => 'EMV estimates what your organic Instagram content would be worth if you paid for the same reach and engagement through ads. Brands and creators use it in media kits and campaign reports.' ),
		array( 'q' => 'How is EMV calculated?', 'a' => 'The standard formula is: EMV = (impressions ÷ 1,000 × CPM) + (likes × value per like) + (comments × value per comment). This calculator lets you edit every assumption so the math stays transparent.' ),
		array( 'q' => 'What CPM and engagement values should I use?', 'a' => 'Typical industry ranges are about $5–$10 CPM, $0.05–$0.20 per like, and around $0.50 per comment. Adjust the sliders if a brand uses different benchmarks.' ),
		array( 'q' => 'Should I use Reel views or follower-based impressions?', 'a' => 'If you know average Reel views from Insights, enter them for a more accurate impression estimate. If left empty, the calculator estimates impressions at roughly 30% of your followers.' ),
	)
);
