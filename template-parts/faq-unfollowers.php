<?php
/**
 * FAQ accordion for Instagram Unfollowers Tracker.
 *
 * @package savestory
 */

savestory_theme_faq_section(
	'faqAccordionUnfollowers',
	'',
	'',
	'Clear answers about tracking unfollowers without sharing your password.',
	array(
		array( 'q' => 'Do I need to provide my Instagram password?', 'a' => 'No, we will never ask for your Instagram password. Our tool works by using your public username.' ),
		array( 'q' => 'Will the tool notify users that I am tracking them?', 'a' => 'No. Other users will not receive a notification that you are tracking their follow status.' ),
		array( 'q' => 'Is the unfollower list accurate?', 'a' => 'We provide up-to-date information on accounts that have recently unfollowed a public profile, based on publicly available data.' ),
		array( 'q' => 'Is savestory available on mobile?', 'a' => 'Yes, savestory works on iPhones, iPads, and Android phones. You can check unfollowers from your mobile browser.' ),
		array( 'q' => 'Does this work for private accounts?', 'a' => 'Currently, our tool works best for public Instagram accounts to accurately track follower changes.' ),
	)
);
