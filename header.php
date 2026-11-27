<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package savestory
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<!-- Favicon & App Icons -->
	<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_template_directory_uri() . '/images/favicon.svg' ); ?>">
	<link rel="alternate icon" type="image/png" sizes="32x32" href="<?php echo esc_url( get_template_directory_uri() . '/images/favicon-32x32.png' ); ?>">
	<link rel="alternate icon" type="image/png" sizes="16x16" href="<?php echo esc_url( get_template_directory_uri() . '/images/favicon-16x16.png' ); ?>">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( get_template_directory_uri() . '/images/apple-touch-icon.png' ); ?>">
	<link rel="manifest" href="<?php echo esc_url( get_template_directory_uri() . '/images/site.webmanifest' ); ?>">
	<meta name="theme-color" content="#0EA5E9">

	<!-- Preconnect Google Fonts to prevent font swap jumps -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

	<?php wp_head(); ?>
	<script>
	(function(){
		try {
			if ((window.scrollY||document.documentElement.scrollTop||0)>60){
				document.documentElement.classList.add('header-is-scrolled');
			}
			var isReload = false;
			if (window.performance) {
				var nav = performance.getEntriesByType && performance.getEntriesByType('navigation');
				if (nav && nav.length > 0) { isReload = nav[0].type === 'reload'; }
				else if (performance.navigation) { isReload = performance.navigation.type === 1; }
			}
			if (!isReload && sessionStorage.getItem('ss_logo_animated') === '1') {
				document.documentElement.classList.add('ss-no-logo-anim');
			}
		} catch(e) {}
	})();
	</script>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'savestory' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="header-inner">
			<div class="site-branding">
				<?php
				the_custom_logo();
				if ( is_front_page() && is_home() ) :
					?>
					<h1 class="site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="premium-logo ss-logo" id="ssLogo" aria-label="Save Story">
							<span class="ss-tile" aria-hidden="true">
								<svg class="ss-icon logo-icon" viewBox="-1 -2 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
									<circle class="ss-ring" cx="10.5" cy="8.5" r="7"/>
									<path class="ss-fill" d="M6.14586 13.5465C4.44624 13.5484 3.01737 12.2713 2.82928 10.5821C2.64119 8.8929 3.75412 7.33271 5.41252 6.96069C4.93029 4.71164 6.36472 2.49418 8.61377 2.01194C10.8628 1.52971 13.0803 2.96414 13.5625 5.21319H13.6459C15.7865 5.21104 17.5805 6.83131 17.7956 8.96111C18.0107 11.0909 16.577 13.0372 14.4792 13.4632Z"/>
									<path class="ss-cloud" pathLength="1" d="M6.14586 13.5465C4.44624 13.5484 3.01737 12.2713 2.82928 10.5821C2.64119 8.8929 3.75412 7.33271 5.41252 6.96069C4.93029 4.71164 6.36472 2.49418 8.61377 2.01194C10.8628 1.52971 13.0803 2.96414 13.5625 5.21319H13.6459C15.7865 5.21104 17.5805 6.83131 17.7956 8.96111C18.0107 11.0909 16.577 13.0372 14.4792 13.4632" stroke-width="2.0625" stroke-linecap="round" stroke-linejoin="round"/>
									<g class="ss-arrow">
										<path d="M10.9375 9.5V16.3" stroke-width="2.0625" stroke-linecap="round" stroke-linejoin="round"/>
										<path d="M13.4375 14.0625L10.9375 16.5625L8.4375 14.0625" stroke-width="2.0625" stroke-linecap="round" stroke-linejoin="round"/>
									</g>
								</svg>
							</span>
							<span class="ss-word" aria-hidden="true">
								<span class="ss-w b">
									<span class="ss-ch" style="--i:0">s</span>
									<span class="ss-ch" style="--i:1">a</span>
									<span class="ss-ch" style="--i:2">v</span>
									<span class="ss-ch" style="--i:3">e</span>
								</span>
								<span class="ss-w s">
									<span class="ss-ch" style="--i:4">s</span>
									<span class="ss-ch" style="--i:5">t</span>
									<span class="ss-ch" style="--i:6">o</span>
									<span class="ss-ch" style="--i:7">r</span>
									<span class="ss-ch" style="--i:8">y</span>
								</span>
							</span>
						</a>
					</h1>
					<?php
				else :
					?>
					<p class="site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="premium-logo ss-logo" id="ssLogo" aria-label="Save Story">
							<span class="ss-tile" aria-hidden="true">
								<svg class="ss-icon logo-icon" viewBox="-1 -2 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
									<circle class="ss-ring" cx="10.5" cy="8.5" r="7"/>
									<path class="ss-fill" d="M6.14586 13.5465C4.44624 13.5484 3.01737 12.2713 2.82928 10.5821C2.64119 8.8929 3.75412 7.33271 5.41252 6.96069C4.93029 4.71164 6.36472 2.49418 8.61377 2.01194C10.8628 1.52971 13.0803 2.96414 13.5625 5.21319H13.6459C15.7865 5.21104 17.5805 6.83131 17.7956 8.96111C18.0107 11.0909 16.577 13.0372 14.4792 13.4632Z"/>
									<path class="ss-cloud" pathLength="1" d="M6.14586 13.5465C4.44624 13.5484 3.01737 12.2713 2.82928 10.5821C2.64119 8.8929 3.75412 7.33271 5.41252 6.96069C4.93029 4.71164 6.36472 2.49418 8.61377 2.01194C10.8628 1.52971 13.0803 2.96414 13.5625 5.21319H13.6459C15.7865 5.21104 17.5805 6.83131 17.7956 8.96111C18.0107 11.0909 16.577 13.0372 14.4792 13.4632" stroke-width="2.0625" stroke-linecap="round" stroke-linejoin="round"/>
									<g class="ss-arrow">
										<path d="M10.9375 9.5V16.3" stroke-width="2.0625" stroke-linecap="round" stroke-linejoin="round"/>
										<path d="M13.4375 14.0625L10.9375 16.5625L8.4375 14.0625" stroke-width="2.0625" stroke-linecap="round" stroke-linejoin="round"/>
									</g>
								</svg>
							</span>
							<span class="ss-word" aria-hidden="true">
								<span class="ss-w b">
									<span class="ss-ch" style="--i:0">s</span>
									<span class="ss-ch" style="--i:1">a</span>
									<span class="ss-ch" style="--i:2">v</span>
									<span class="ss-ch" style="--i:3">e</span>
								</span>
								<span class="ss-w s">
									<span class="ss-ch" style="--i:4">s</span>
									<span class="ss-ch" style="--i:5">t</span>
									<span class="ss-ch" style="--i:6">o</span>
									<span class="ss-ch" style="--i:7">r</span>
									<span class="ss-ch" style="--i:8">y</span>
								</span>
							</span>
						</a>
					</p>
					<?php
				endif;
				$savestory_description = get_bloginfo( 'description', 'display' );
				if ( $savestory_description || is_customize_preview() ) :
					?>
					<p class="site-description"><?php echo $savestory_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
			</div><!-- .site-branding -->

			<nav id="site-navigation" class="main-navigation">
				<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'savestory' ); ?>">
					<span class="menu-toggle-icon" aria-hidden="true">
						<svg class="icon-hamburger" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="3" y1="6" x2="21" y2="6"></line>
							<line x1="3" y1="12" x2="21" y2="12"></line>
							<line x1="3" y1="18" x2="21" y2="18"></line>
						</svg>
						<svg class="icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="18" y1="6" x2="6" y2="18"></line>
							<line x1="6" y1="6" x2="18" y2="18"></line>
						</svg>
					</span>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'savestory' ); ?></span>
				</button>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu',
					)
				);
				?>
			</nav><!-- #site-navigation -->
		</div><!-- .header-inner -->
	</header><!-- #masthead -->

	<div class="site-layout">
		<?php savestory_render_ad_rail( 'left' ); ?>
		<div class="site-layout-main">
