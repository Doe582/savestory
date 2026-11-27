<?php
/**
 * Template Name: Instagram Line Break Tool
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
				'title'  => 'Caption Line Break Tool',
				'text'   => 'Clean line breaks and spacing for Instagram captions are coming soon.',
			)
		);
		?>
	</main>
</div>
<?php
get_footer();
