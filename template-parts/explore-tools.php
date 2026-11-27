<?php
/**
 * Explore other tools — 3 random cards, never the current page’s tool.
 *
 * @package savestory
 */

$current = get_queried_object();
$current_slug = ( $current && ! empty( $current->post_name ) ) ? $current->post_name : '';
if ( is_front_page() ) {
	$front_id = (int) get_option( 'page_on_front' );
	if ( $front_id ) {
		$front = get_post( $front_id );
		if ( $front ) {
			$current_slug = $front->post_name;
		}
	}
}

$pool = array();
foreach ( savestory_explore_tools_catalog() as $tool ) {
	if ( $tool['slug'] === $current_slug ) {
		continue;
	}
	$page = get_page_by_path( $tool['slug'] );
	if ( ! $page ) {
		continue;
	}
	$tool['url'] = get_permalink( $page );
	$pool[]     = $tool;
}

if ( count( $pool ) < 1 ) {
	return;
}

shuffle( $pool );
$cards = array_slice( $pool, 0, 3 );

$tools_page = get_page_by_path( 'tools' );
$view_all   = $tools_page ? get_permalink( $tools_page ) : home_url( '/tools/' );
?>
<section class="explore-tools" aria-labelledby="explore-tools-title">
	<div class="explore-tools-inner">
		<h2 id="explore-tools-title">Explore our <span class="explore-tools-accent"><span>other tools</span></span></h2>
		<p class="explore-tools-lead">More free Instagram downloaders, calculators, and generators with the same simple flow. No login required.</p>

		<div class="explore-tools-grid">
			<?php foreach ( $cards as $tool ) : ?>
				<?php
				$badge_class = 'is-' . sanitize_html_class( strtolower( $tool['badge'] ) );
				$icon_svg    = savestory_explore_tools_icon_svg( $tool['icon'] );
				?>
				<a class="explore-tools-card" href="<?php echo esc_url( $tool['url'] ); ?>">
					<div class="explore-tools-card-top">
						<span class="explore-tools-icon"><?php echo $icon_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="explore-tools-badge <?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $tool['badge'] ); ?></span>
					</div>
					<h3><?php echo esc_html( $tool['title'] ); ?></h3>
					<p><?php echo esc_html( $tool['description'] ); ?></p>
					<div class="explore-tools-card-foot">
						<span class="explore-tools-open">Open tool <span class="explore-tools-arrow" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="M13 6l6 6-6 6"></path></svg>
						</span></span>
						<span class="explore-tools-mark" aria-hidden="true"><?php echo $icon_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="explore-tools-cta">
			<a class="explore-tools-all" href="<?php echo esc_url( $view_all ); ?>">
				<span class="explore-tools-all-dot explore-tools-all-dot-left" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="M13 6l6 6-6 6"></path></svg>
				</span>
				<span class="explore-tools-all-label">View all tools</span>
				<span class="explore-tools-all-dot explore-tools-all-dot-right" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="M13 6l6 6-6 6"></path></svg>
				</span>
			</a>
		</div>
	</div>
</section>
