<?php
/**
 * Template Name: Instagram Bio Generator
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
				'title'  => 'Instagram Bio Generator',
				'text'   => 'Ready-to-paste bios within the 150-character limit are coming soon.',
			)
		);
		?>
	</main>
</div>
<?php
get_footer();
