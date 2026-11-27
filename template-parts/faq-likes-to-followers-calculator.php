<?php
/**
 * FAQ for Likes-to-Followers Calculator.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionLikes',
	'Likes-to-followers',
	'calculator FAQs.',
	'How like rate is calculated, what “good” looks like by account size, and why one viral post can skew the average.',
	array(
		array(
			'q' => 'What is a good Instagram likes-to-followers ratio?',
			'a' => 'Most healthy accounts land between about 1% and 5%. Smaller accounts often run higher; rates stuck below 0.5% are commonly treated as a fake-follower warning sign.',
		),
		array(
			'q' => 'How do you calculate like rate?',
			'a' => 'Divide average likes by followers, then multiply by 100. Example: 150 average likes ÷ 5,000 followers × 100 = 3%.',
		),
		array(
			'q' => 'Should I use one average or multiple posts?',
			'a' => 'A single average is fine for a quick check. Entering likes from up to 5 recent posts gives a fairer average and helps spot whether one viral post is skewing the number.',
		),
		array(
			'q' => 'Does account size change what’s “good”?',
			'a' => 'Yes. Nano accounts often see 2–5%+, while mega accounts may sit closer to 0.3–1%. Compare your rate against the bracket for your follower size.',
		),
	)
);
