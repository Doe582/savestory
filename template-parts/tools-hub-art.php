<?php
/**
 * SaveStory tools hero orbit — chips rotate around the cloud.
 *
 * @package savestory
 */
$chips = array(
	array( 'title' => 'Reels', 'sub' => 'Downloader', 'icon' => 'reel' ),
	array( 'title' => 'Threads', 'sub' => 'Downloader', 'icon' => 'message' ),
	array( 'title' => 'AI Caption', 'sub' => 'Generator', 'icon' => 'type' ),
	array( 'title' => 'Prompt Vault', 'sub' => 'AI Prompts', 'icon' => 'terminal' ),
	array( 'title' => 'Media Kit', 'sub' => 'Generator', 'icon' => 'clipboard' ),
	array( 'title' => 'Screenshot', 'sub' => 'Background', 'icon' => 'image' ),
	array( 'title' => 'Reel Analyzer', 'sub' => 'Post Score', 'icon' => 'activity' ),
	array( 'title' => 'AI Agent ROI', 'sub' => 'Calculator', 'icon' => 'sparkles' ),
);
?>
<div class="tools-hub-orbit">
	<span class="tools-hub-sparkle is-a"></span>
	<span class="tools-hub-sparkle is-b"></span>
	<span class="tools-hub-sparkle is-c"></span>
	<div class="tools-hub-orbit-glow"></div>
	<div class="tools-hub-orbit-ring"></div>
	<div class="tools-hub-orbit-core">
		<svg viewBox="0 0 64 64" fill="none" aria-hidden="true">
			<path d="M18.8 31.2c-4 .1-7.4-2.9-7.8-6.9-.4-4 2.2-7.6 6.1-8.5C16 10.4 21.3 5 27.8 3.6c6.6-1.4 13.1 2.8 14.5 9.3h.4c5.9 0 10.8 4.5 11.4 10.3.6 5.8-3.4 11.1-9.1 12.3" stroke="#fff" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>
			<path d="M32 33.5v16" stroke="#fff" stroke-width="4.2" stroke-linecap="round"/>
			<path d="M40 43.5 32 51.5 24 43.5" stroke="#fff" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
	</div>
	<div class="tools-hub-orbit-track">
		<?php foreach ( $chips as $i => $chip ) : ?>
			<div class="tools-hub-arm" style="--i: <?php echo (int) $i; ?>">
				<div class="tools-hub-chip">
					<span class="tools-hub-chip-icon"><?php echo savestory_explore_tools_icon_svg( $chip['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="tools-hub-chip-copy">
						<strong><?php echo esc_html( $chip['title'] ); ?></strong>
						<small><?php echo esc_html( $chip['sub'] ); ?></small>
					</span>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
