<?php
/**
 * Left or right Google Ads rail. Space is always reserved on wide screens.
 *
 * @package savestory
 *
 * @var array $args {
 *     @type string $side left|right
 * }
 */

$side = ( isset( $args['side'] ) && 'right' === $args['side'] ) ? 'right' : 'left';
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
