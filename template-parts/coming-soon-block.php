<?php
/**
 * Shared Coming Soon card.
 *
 * @package savestory
 *
 * @var array $args {
 *   @type string $kicker Badge text.
 *   @type string $title  Page heading.
 *   @type string $text   Supporting copy.
 * }
 */

$kicker = ! empty( $args['kicker'] ) ? $args['kicker'] : 'SAVESTORY';
$title  = ! empty( $args['title'] ) ? $args['title'] : get_the_title();
$text   = ! empty( $args['text'] ) ? $args['text'] : 'This page is in active development and will be live soon.';
$tools  = savestory_page_permalink( 'tools' );
$tools  = $tools ? $tools : home_url( '/tools/' );
?>
<section class="hero-section coming-soon-hero-section" id="hero-section">
	<div class="hero-content-wrapper">
		<div class="hero-badge">
			<span class="badge-dot" aria-hidden="true"></span>
			<span class="badge-text"><?php echo esc_html( $kicker ); ?></span>
		</div>
		<h1 class="hero-title"><?php echo esc_html( $title ); ?></h1>
		<div class="coming-soon-card">
			<div class="coming-soon-pill">
				<span class="coming-soon-pulse-dot" aria-hidden="true"></span>
				<span>In Active Development</span>
			</div>
			<h2 class="coming-soon-headline">Coming Soon</h2>
			<p class="coming-soon-text"><?php echo wp_kses_post( $text ); ?></p>
			<div class="coming-soon-cta">
				<a href="<?php echo esc_url( $tools ); ?>" class="coming-soon-button">
					<span>Explore all Tools</span>
					<span class="btn-arrow" aria-hidden="true">&rarr;</span>
				</a>
			</div>
		</div>
	</div>
</section>
