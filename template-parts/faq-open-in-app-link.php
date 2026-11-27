<?php
savestory_theme_faq_section(
	'faqAccordionOpenApp',
	'Open in app',
	'FAQs',
	'How Instagram deep links open the native app.',
	array(
		array( 'q' => 'What is an Instagram deep link?', 'a' => 'A deep link such as instagram://user?username=… tells a phone to open the native Instagram app instead of the mobile website.' ),
		array( 'q' => 'What does Open in App do?', 'a' => 'It turns your username or profile URL into an app-opening link. On mobile, it tries to launch Instagram directly to your profile.' ),
		array( 'q' => 'Can I enter a username instead of a URL?', 'a' => 'Yes. A username or a full instagram.com profile URL both work.' ),
		array( 'q' => 'Does the link work on desktop?', 'a' => 'Deep links are built for iOS and Android. On desktop, the link may do nothing unless something is installed to handle it.' ),
		array( 'q' => 'Where can I share it?', 'a' => 'Emails, SMS, QR codes, and landing pages — anywhere you want mobile users sent into the app.' ),
	)
);
