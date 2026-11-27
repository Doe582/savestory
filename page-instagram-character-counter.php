<?php
/**
 * Template Name: Instagram Character Counter
 *
 * @package savestory
 */
get_header();
?>
<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">
		<?php
		get_template_part(
			'template-parts/coming-soon-block',
			null,
			array(
				'kicker' => 'TEXT & LINK TOOLS',
				'title'  => 'Caption & Bio Counter',
				'text'   => 'Live character counts for captions, bios, and usernames are coming soon.',
			)
		);
		?>
	</main>
</div>
<?php
get_footer();
