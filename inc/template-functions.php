<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package savestory
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function savestory_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	if ( function_exists( 'savestory_is_tool_page' ) && savestory_is_tool_page() ) {
		$classes[] = 'has-tool-enter';
	}

	return $classes;
}
add_filter( 'body_class', 'savestory_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function savestory_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'savestory_pingback_header' );

/**
 * Render a reserved Google Ads rail.
 *
 * @param string $side left or right.
 */
function savestory_render_ad_rail( $side = 'left' ) {
	$side = ( 'right' === $side ) ? 'right' : 'left';
	$mod  = 'right' === $side ? 'savestory_ad_right' : 'savestory_ad_left';
	$html = (string) get_theme_mod( $mod, '' );
	$html = apply_filters( 'savestory_ad_slot_html', $html, $side );
	?>
	<aside class="site-ad-rail site-ad-rail--<?php echo esc_attr( $side ); ?>" aria-label="<?php esc_attr_e( 'Advertisement', 'savestory' ); ?>">
		<div class="site-ad-slot">
			<?php
			if ( '' !== trim( $html ) ) {
				echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- admin-provided AdSense markup.
			}
			?>
		</div>
	</aside>
	<?php
}
