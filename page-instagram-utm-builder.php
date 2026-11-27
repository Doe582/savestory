<?php
/**
 * Template Name: Instagram UTM Link Builder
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
				'title'  => 'UTM Link Builder',
				'text'   => 'Tracked Instagram links with UTM tags are coming soon.',
			)
		);
		?>
	</main>
</div>
<?php
get_footer();
