<?php
/**
 * Template part for displaying the Hero Section for Instagram Unfollowers Tracker
 *
 * @package savestory
 */
?>

<section class="hero-section hero-live-section" id="hero-section">
	<canvas class="hero-live-canvas" aria-hidden="true"></canvas>
	<div class="hero-inner-container">
		<!-- Top Pill Badge -->
		<div class="hero-badge">
			<span class="hero-badge-ig" aria-hidden="true"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/instagram.svg' ); ?>" alt="" width="18" height="18" /></span>
			<span class="hero-badge-text">Instagram Followers Insights</span>
		</div>

		<!-- Main Headline -->
		<h1 class="hero-title">
			Find Out Who Unfollowed You<br>
			On Instagram Easily
		</h1>

		<p class="hero-subtitle">Compare your follower data to see who is no longer following you. Simple, private, and no Instagram login.</p>

		<!-- Trust Badges & Features Row -->
		<div class="hero-features-list">
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/no-account-needed.svg' ); ?>" alt="" width="20" height="20" />
				</span>
				<span class="hero-feature-text">No account needed</span>
			</div>
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/hd.svg' ); ?>" alt="" width="20" height="20" />
				</span>
				<span class="hero-feature-text">HD quality downloads</span>
			</div>
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/reel.svg' ); ?>" alt="" width="20" height="20" />
				</span>
				<span class="hero-feature-text">Works with public reels</span>
			</div>
			<div class="hero-feature-item">
				<span class="hero-feature-icon" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/quick.svg' ); ?>" alt="" width="20" height="20" />
				</span>
				<span class="hero-feature-text">Quick &amp; simple</span>
			</div>
		</div>
	</div>
</section>
