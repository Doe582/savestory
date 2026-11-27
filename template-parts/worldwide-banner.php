<?php
/**
 * Live worldwide tool-uses banner.
 *
 * @package savestory
 */

$img_base = get_template_directory_uri() . '/images/worldwide-banner';
$avatars  = array();
$meta     = array(
	array( 'x' => 27.301, 'y' => -0.407, 'w' => 16.225, 'cx' => 227, 'cy' => 50 ),
	array( 'x' => 55.538, 'y' => 0.203, 'w' => 17.161, 'cx' => 411, 'cy' => 56 ),
	array( 'x' => 10.14, 'y' => 13.821, 'w' => 15.601, 'cx' => 115, 'cy' => 118 ),
	array( 'x' => 78.003, 'y' => 17.886, 'w' => 14.977, 'cx' => 548, 'cy' => 136 ),
	array( 'x' => 1.56, 'y' => 36.179, 'w' => 15.289, 'cx' => 59, 'cy' => 227 ),
	array( 'x' => 81.903, 'y' => 39.431, 'w' => 15.289, 'cx' => 574, 'cy' => 243 ),
	array( 'x' => 11.856, 'y' => 56.504, 'w' => 16.537, 'cx' => 129, 'cy' => 331 ),
	array( 'x' => 76.287, 'y' => 58.537, 'w' => 15.601, 'cx' => 539, 'cy' => 338 ),
	array( 'x' => 27.769, 'y' => 73.374, 'w' => 16.225, 'cx' => 230, 'cy' => 413 ),
	array( 'x' => 55.382, 'y' => 75.813, 'w' => 15.289, 'cx' => 404, 'cy' => 422 ),
);
$people_file = get_template_directory() . '/data/worldwide-banner-people.json';
$all_people  = array();
if ( file_exists( $people_file ) ) {
	$json_raw = file_get_contents( $people_file );
	$decoded  = json_decode( $json_raw, true );
	if ( is_array( $decoded ) && ! empty( $decoded ) ) {
		$all_people = $decoded;
	}
}

// Select today's 10 people for the 10 globe avatar slots (rotates daily at midnight)
$today_people = array();
if ( ! empty( $all_people ) ) {
	$total_people = count( $all_people );
	$day_seed     = (int) current_time( 'z' ); // 0 to 365, advances daily
	$offset       = ( $day_seed * 10 ) % $total_people;
	for ( $i = 0; $i < 10; $i++ ) {
		$p              = $all_people[ ( $offset + $i ) % $total_people ];
		$today_people[] = array( $p['name'], $p['city'] );
	}
} else {
	$today_people = array(
		array( 'Alia Naik', 'Mumbai' ),
		array( 'Hemant Rajput', 'Pune' ),
		array( 'Darshan Shah', 'Nagpur' ),
		array( 'Pankhuri Gowda', 'Nashik' ),
		array( 'Tanu Sen', 'Aurangabad' ),
		array( 'Harshad Iyengar', 'Thane' ),
		array( 'Jayanti Chaturvedi', 'Navi Mumbai' ),
		array( 'Saanvi Bansal', 'Kolhapur' ),
		array( 'Hiral Bansal', 'Solapur' ),
		array( 'Vaishali Gupta', 'Amravati' ),
	);
}

for ( $i = 1; $i <= 10; $i++ ) {
	$avatars[] = $img_base . '/avatar-' . $i . '.webp';
}

$config = array(
	'avatars' => $avatars,
	'meta'    => $meta,
	'people'  => $today_people,
	'pool'    => $all_people,
	'pins'    => array( array( 314, 93 ), array( 226, 133 ), array( 193, 186 ), array( 429, 143 ), array( 476, 199 ), array( 377, 236 ), array( 245, 253 ), array( 273, 284 ), array( 411, 268 ), array( 426, 337 ) ),
	'tools'   => array(
		'Reel Downloader',
		'MP3 Converter',
		'Video Downloader',
		'Photo Downloader',
		'Threads Downloader',
		'Profile Picture Viewer',
		'AI Caption Generator',
		'Engagement Rate Calculator',
		'Instagram Money Calculator',
		'Account Audit',
		'Hashtag Generator'
	),
	'start'   => function_exists( 'bf_get_total_successful_uses' ) ? bf_get_total_successful_uses() : 0,
);
?>
<section class="ss-ww-banner" id="ss-ww-banner" aria-label="Free tools usage counter" data-ss-ww="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
	<div class="ss-ww-vis" id="ss-ww-vis">
		<svg class="ss-ww-orb" viewBox="0 0 641 492" aria-hidden="true">
			<defs>
				<linearGradient id="ss-ww-og" x1="0" x2="1">
					<stop offset="0" stop-color="#fde68a" stop-opacity=".25"/>
					<stop offset=".5" stop-color="#fff" stop-opacity=".85"/>
					<stop offset="1" stop-color="#fde68a" stop-opacity=".25"/>
				</linearGradient>
			</defs>
			<g fill="none" stroke="url(#ss-ww-og)" stroke-width="2.2">
				<path id="ss-ww-o1" d="M54 244a268 176 0 1 0 536 0a268 176 0 1 0-536 0" transform="rotate(-9 322 244)"/>
				<path id="ss-ww-o2" d="M40 244a282 138 0 1 0 564 0a282 138 0 1 0-564 0" transform="rotate(11 322 244)"/>
			</g>
			<g transform="rotate(-9 322 244)"><g><circle r="9" fill="#fde68a" fill-opacity=".4"/><circle r="3.6" fill="#fff"/><animateMotion dur="16s" repeatCount="indefinite" path="M54 244a268 176 0 1 0 536 0a268 176 0 1 0-536 0"/></g></g>
			<g transform="rotate(11 322 244)"><g><circle r="9" fill="#fde68a" fill-opacity=".4"/><circle r="3.6" fill="#fff"/><animateMotion dur="21s" repeatCount="indefinite" path="M40 244a282 138 0 1 0 564 0a282 138 0 1 0-564 0"/></g></g>
		</svg>
		<img class="ss-ww-globe" src="<?php echo esc_url( $img_base . '/globe.webp' ); ?>" alt="" width="332" height="332">
		<svg class="ss-ww-pins" id="ss-ww-pins" viewBox="0 0 641 492" aria-hidden="true"></svg>
		<div class="ss-ww-avs" id="ss-ww-avs"></div>
		<div class="ss-ww-tip" id="ss-ww-tip"></div>
		<div class="ss-ww-bub" id="ss-ww-bub"></div>
	</div>
	<div class="ss-ww-txt">
		<span class="ss-ww-pill"><i class="ss-ww-dot" aria-hidden="true"></i> Updated live</span>
		<h2>Free Tools Used Worldwide</h2>
		<p class="ss-ww-desc">Every successful download from our free Instagram and Threads tools adds to this live counter. No signup required.</p>
		<div class="ss-ww-num"><b id="ss-ww-cnt"><span id="bf-successful-tool-count"><?php echo esc_html( number_format_i18n( function_exists( 'bf_get_total_successful_uses' ) ? bf_get_total_successful_uses() : 0 ) ); ?></span></b><span class="ss-ww-label">Successful Tool Uses</span></div>
	</div>
</section>
