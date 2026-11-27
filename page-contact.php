<?php
/**
 * Template for the SaveStory contact page.
 *
 * @package savestory
 */

get_header();

$contact_email  = sanitize_email( get_option( 'admin_email' ) );
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">
		<div class="front-page-body-container">
		<section class="contact-page-section" aria-labelledby="contact-page-title">
			<div class="contact-page-container">
				<header class="contact-page-heading">
					<p class="contact-page-eyebrow"><span>savestory Support</span></p>
					<h1 id="contact-page-title">We'd love to <em>hear</em> from you.</h1>
					<p>Found a bug, need help with a tool, or have an idea for a new one?<br>Send us a short note and we will reply within a day.</p>
				</header>

				<div class="contact-page-layout">
					<div class="contact-page-form-wrap">
						<h2>Send a message</h2>
						<p class="contact-form-lead">Tell us which tool you were using so we can help faster.</p>

						<?php
						if ( shortcode_exists( 'contact-form-7' ) ) {
							echo do_shortcode( '[contact-form-7 id="bcf60c1" title="SaveStory" html_id="contact-form" html_class="contact-form"]' );
						} else {
							echo '<div class="contact-form-notice is-error" role="alert">Activate the Contact Form 7 plugin to show this form.</div>';
						}
						?>
					</div>

					<aside class="contact-page-aside" aria-label="Contact information">
						<div class="contact-quick-card">
							<span class="contact-quick-badge"><i></i> Quick replies</span>
							<h2>Within a day</h2>
							<p>Every message is read by a real person.</p>
						</div>

						<a class="contact-side-card" href="mailto:<?php echo esc_attr( $contact_email ); ?>">
							<small>Email us</small>
							<strong><?php echo esc_html( $contact_email ); ?></strong>
						</a>

						<div class="contact-side-card">
							<small>Your privacy</small>
							<strong>We never ask for your password</strong>
						</div>
					</aside>
				</div>
			</div>
		</section>
		<?php get_template_part( 'template-parts/faq', 'contact' ); ?>
		</div>
	</main>
</div>

<?php get_footer(); ?>
