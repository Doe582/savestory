<?php
/**
 * Template part for displaying "How to Save Instagram Profile Picture" steps container
 *
 * @package savestory
 */
?>

<section class="how-to-save-section" id="how-to-save">
	<div class="how-to-save-container">

		<!-- Section Header -->
		<div class="how-to-save-header">
			<span class="how-to-save-badge">HOW TO VIEW INSTAGRAM PROFILE PICTURE</span>
			<h2 class="how-to-save-heading">
				<span class="gradient-text-sky">View profile pictures</span> in just three simple<br class="why-heading-br">steps without any hassle.
			</h2>
		</div>

		<!-- 3 Steps Grid -->
		<div class="how-to-save-grid">

			<!-- Step 1 -->
			<div class="how-to-save-card">
				<div class="how-to-save-visual how-to-save-visual--profile" aria-hidden="true">
					<div class="how-to-save-profile-card">
						<div class="how-to-save-avatar how-to-save-avatar--large"><span></span></div>
						<div class="how-to-save-profile-lines"><strong>@travel.with.ana</strong><span>Instagram profile</span></div>
						<img src="<?php echo esc_url( get_template_directory_uri() . '/images/instagram.svg' ); ?>" alt="" width="20" height="20">
					</div>
				</div>
				<div class="how-to-save-number" aria-label="Step 1">
					<span>1</span>
				</div>
				<h3 class="how-to-save-card-title">Find The Profile</h3>
				<p class="how-to-save-card-desc">
					Copy the username or the URL of the Instagram profile you want to view.
				</p>
			</div>

			<!-- Step 2 -->
			<div class="how-to-save-card">
				<div class="how-to-save-visual how-to-save-visual--profile" aria-hidden="true">
					<div class="how-to-save-link-bar">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/images/instagram.svg' ); ?>" alt="" width="18" height="18">
						<span class="how-to-save-link-text">instagram.com/travel.with.ana</span>
						<span class="how-to-save-download">View</span>
					</div>
				</div>
				<div class="how-to-save-number" aria-label="Step 2">
					<span>2</span>
				</div>
				<h3 class="how-to-save-card-title">Add Profile Link</h3>
				<p class="how-to-save-card-desc">
					Paste the link or username into our Instagram profile viewer.
				</p>
			</div>

			<!-- Step 3 -->
			<div class="how-to-save-card">
				<div class="how-to-save-visual how-to-save-visual--profile" aria-hidden="true">
					<div class="how-to-save-profile-result">
						<div class="how-to-save-avatar how-to-save-avatar--result"><span></span></div>
						<div class="how-to-save-file-details"><strong>profile_picture.jpg</strong><span class="how-to-save-file-progress"></span><span class="how-to-save-file-saved">Full size · Saved</span></div>
					</div>
				</div>
				<div class="how-to-save-number" aria-label="Step 3">
					<span>3</span>
				</div>
				<h3 class="how-to-save-card-title">View Profile Picture</h3>
				<p class="how-to-save-card-desc">
					View the high-resolution profile picture and save it to your device instantly.
				</p>
			</div>

		</div><!-- .how-to-save-grid -->

	</div><!-- .how-to-save-container -->
</section><!-- .how-to-save-section -->
