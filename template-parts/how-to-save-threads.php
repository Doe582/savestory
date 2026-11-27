<?php
/**
 * Template part for displaying "How to Save Threads" steps container
 *
 * @package savestory
 */
?>

<section class="how-to-save-section" id="how-to-save">
	<div class="how-to-save-container">

		<!-- Section Header -->
		<div class="how-to-save-header">
			<span class="how-to-save-badge">HOW TO SAVE THREADS MEDIA</span>
			<h2 class="how-to-save-heading">
				<span class="gradient-text-sky">Download your favorite Threads</span> in just three simple<br class="why-heading-br">steps without any hassle.
			</h2>
		</div>

		<!-- 3 Steps Grid -->
		<div class="how-to-save-grid">

			<!-- Step 1 -->
			<div class="how-to-save-card">
				<div class="how-to-save-visual how-to-save-visual--threads" aria-hidden="true">
					<div class="how-to-save-demo-post">
						<div class="how-to-save-demo-post-head">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/images/threads.svg' ); ?>" alt="" width="22" height="22">
							<strong>@daily.frames</strong><span>...</span>
						</div>
						<div class="how-to-save-demo-copy">A little inspiration for today</div>
						<div class="how-to-save-demo-media"><span></span><span></span><span></span></div>
					</div>
				</div>
				<div class="how-to-save-number" aria-label="Step 1">
					<span>1</span>
				</div>
				<h3 class="how-to-save-card-title">Find Your Post</h3>
				<p class="how-to-save-card-desc">
					Copy the URL of the Threads video or image post you want to download.
				</p>
			</div>

			<!-- Step 2 -->
			<div class="how-to-save-card">
				<div class="how-to-save-visual how-to-save-visual--threads" aria-hidden="true">
					<div class="how-to-save-link-bar">
						<span class="how-to-save-link-icon"></span>
						<span class="how-to-save-link-text">threads.net/@daily.frames/post/...</span>
						<span class="how-to-save-download">Download</span>
					</div>
				</div>
				<div class="how-to-save-number" aria-label="Step 2">
					<span>2</span>
				</div>
				<h3 class="how-to-save-card-title">Add Threads Link</h3>
				<p class="how-to-save-card-desc">
					Paste the link into our Threads media downloader.
				</p>
			</div>

			<!-- Step 3 -->
			<div class="how-to-save-card">
				<div class="how-to-save-visual how-to-save-visual--threads" aria-hidden="true">
					<div class="how-to-save-file-preview">
						<div class="how-to-save-video-thumb how-to-save-threads-thumb"><span></span><small>MEDIA</small></div>
						<div class="how-to-save-file-details"><strong>threads_media.mp4</strong><span class="how-to-save-file-progress"></span><span class="how-to-save-file-saved">Saved to device</span></div>
					</div>
				</div>
				<div class="how-to-save-number" aria-label="Step 3">
					<span>3</span>
				</div>
				<h3 class="how-to-save-card-title">Save Media</h3>
				<p class="how-to-save-card-desc">
					Generate your download file and save the high-resolution media to your device.
				</p>
			</div>

		</div><!-- .how-to-save-grid -->

	</div><!-- .how-to-save-container -->
</section><!-- .how-to-save-section -->
