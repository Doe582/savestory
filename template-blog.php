<?php
/**
 * Template Name: Blog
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
				'kicker' => 'BLOG',
				'title'  => 'Blog',
				'text'   => 'The Blog is coming soon. Guides, product updates, and Instagram growth notes will live here.',
			)
		);
		?>
	</main>
</div>
<?php
get_footer();
