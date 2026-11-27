<?php
/**
 * Right-side device mockup for Text & Link tools.
 *
 * @package savestory
 *
 * @var array $args {
 *     @type string $kind dm|wa|msg|app|font|bold|break|caption|carousel
 * }
 */
$kind = isset( $args['kind'] ) ? $args['kind'] : 'dm';
$logo = get_template_directory_uri() . '/images/story-saver-logo.svg';
?>
<div class="ig-phone-wrap" aria-hidden="true">
<?php if ( 'dm' === $kind ) : ?>
	<div class="ig-phone ig-phone--dm">
		<div class="ig-phone-screen">
			<div class="ig-phone-top">
				<span class="ig-phone-avatar"><img src="<?php echo esc_url( $logo ); ?>" alt="" width="20" height="20"></span>
				<div>
					<strong data-phone-user>@your_username</strong>
					<span>Instagram Direct</span>
				</div>
			</div>
			<p class="ig-phone-bubble">Hi! I clicked your link 👋</p>
			<span class="ig-phone-chip" data-phone-chip>ig.me/m/your_username</span>
		</div>
	</div>
<?php elseif ( 'wa' === $kind ) : ?>
	<div class="ig-phone ig-phone--wa is-app-chat">
		<div class="ig-phone-screen">
			<div class="wa-chat-head">
				<svg class="wa-chat-back" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6 9 12l6 6"/></svg>
				<span class="ig-phone-avatar"></span>
				<div class="wa-chat-who">
					<strong>
						savestory official
						<svg class="wa-blue-tick" viewBox="0 0 16 16" width="12" height="12" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="#1d9bf0"/><path d="M4.6 8.2 6.8 10.4 11.4 5.6" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</strong>
					<span>online</span>
				</div>
				<div class="wa-chat-acts">
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round"><path d="M15 10.5V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h3"/><rect x="13" y="11" width="8" height="6" rx="1.4"/></svg>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16.5v2a1.8 1.8 0 0 1-2 1.8 17.8 17.8 0 0 1-7.8-2.8 17.5 17.5 0 0 1-5.4-5.4A17.8 17.8 0 0 1 2.9 5a1.8 1.8 0 0 1 1.8-2h2a1.8 1.8 0 0 1 1.8 1.5c.1.8.3 1.6.6 2.3a1.8 1.8 0 0 1-.4 1.9L7.5 10a14.6 14.6 0 0 0 6.5 6.5l1.3-1.2a1.8 1.8 0 0 1 1.9-.4c.7.3 1.5.5 2.3.6A1.8 1.8 0 0 1 21 16.5Z"/></svg>
					<svg viewBox="0 0 24 24" width="16" height="16" fill="#fff"><circle cx="12" cy="6" r="1.4"/><circle cx="12" cy="12" r="1.4"/><circle cx="12" cy="18" r="1.4"/></svg>
				</div>
			</div>
			<div class="wa-chat-thread">
				<div class="wa-in">Hey! Thanks for opening our WhatsApp link 👋<span>9:41</span></div>
				<div class="wa-in">How can we help you today?<span>9:41</span></div>
				<div class="wa-today">TODAY</div>
				<div class="wa-out"><span data-phone-msg>Hi! I'm interested in your services...</span><span>9:42</span></div>
			</div>
			<div class="wa-chat-bar">
				<div class="wa-composer">
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#6b7c85" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M8.5 14.5s1.4 2 3.5 2 3.5-2 3.5-2"/><circle cx="9" cy="10" r="1" fill="#6b7c85" stroke="none"/><circle cx="15" cy="10" r="1" fill="#6b7c85" stroke="none"/></svg>
					<span>Type a message</span>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#6b7c85" stroke-width="1.8" stroke-linecap="round"><path d="M21.4 11.1 12.2 2.9a2 2 0 0 0-2.8 0L3.6 8.7a2 2 0 0 0 0 2.8l9.2 9.2a2 2 0 0 0 2.8 0l5.8-5.8a2 2 0 0 0 0-2.8Z"/><path d="m9 15 6-6"/></svg>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#6b7c85" stroke-width="1.8"><path d="M4 8h3l2-3h6l2 3h3v11H4V8Z"/><circle cx="12" cy="13" r="3.2"/></svg>
				</div>
				<span class="wa-mic">
					<svg viewBox="0 0 24 24" width="14" height="14" fill="#fff"><rect x="9" y="3" width="6" height="10" rx="3"/><path d="M6 11a6 6 0 0 0 12 0" fill="none" stroke="#fff" stroke-width="2"/><path d="M12 17v3" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
				</span>
			</div>
		</div>
	</div>
<?php elseif ( 'msg' === $kind ) : ?>
	<div class="ig-phone ig-phone--msg is-app-chat">
		<div class="ig-phone-screen">
			<div class="wa-chat-head">
				<svg class="wa-chat-back" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0084ff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6 9 12l6 6"/></svg>
				<span class="ig-phone-avatar"></span>
				<div class="wa-chat-who">
					<strong>
						savestory official
						<svg class="wa-blue-tick" viewBox="0 0 16 16" width="12" height="12" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="#1d9bf0"/><path d="M4.6 8.2 6.8 10.4 11.4 5.6" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</strong>
					<span>Active now</span>
				</div>
				<div class="wa-chat-acts">
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0084ff" stroke-width="1.8" stroke-linecap="round"><path d="M15 10.5V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h3"/><rect x="13" y="11" width="8" height="6" rx="1.4"/></svg>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0084ff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16.5v2a1.8 1.8 0 0 1-2 1.8 17.8 17.8 0 0 1-7.8-2.8 17.5 17.5 0 0 1-5.4-5.4A17.8 17.8 0 0 1 2.9 5a1.8 1.8 0 0 1 1.8-2h2a1.8 1.8 0 0 1 1.8 1.5c.1.8.3 1.6.6 2.3a1.8 1.8 0 0 1-.4 1.9L7.5 10a14.6 14.6 0 0 0 6.5 6.5l1.3-1.2a1.8 1.8 0 0 1 1.9-.4c.7.3 1.5.5 2.3.6A1.8 1.8 0 0 1 21 16.5Z"/></svg>
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0084ff" stroke-width="1.8"><circle cx="12" cy="12" r="8.2"/><path d="M12 11v4M12 8.2h.01" stroke-linecap="round"/></svg>
				</div>
			</div>
			<div class="wa-chat-thread">
				<div class="wa-in">Hey! Thanks for opening our Messenger link 👋<span>9:41</span></div>
				<div class="wa-in">How can we help you today?<span>9:41</span></div>
				<div class="wa-today">TODAY</div>
				<div class="wa-out"><span>Hey! Came from your m.me link</span><span>9:42</span></div>
			</div>
			<div class="wa-chat-bar">
				<div class="wa-composer">
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0084ff" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8" stroke-linecap="round"/></svg>
					<span>Aa</span>
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0084ff" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M8.5 14.5s1.4 2 3.5 2 3.5-2 3.5-2"/><circle cx="9" cy="10" r="1" fill="#0084ff" stroke="none"/><circle cx="15" cy="10" r="1" fill="#0084ff" stroke="none"/></svg>
				</div>
				<span class="wa-mic">
					<svg viewBox="0 0 24 24" width="15" height="15" fill="#fff"><path d="M12 21.2s-7.2-4.4-7.2-10.1A4.2 4.2 0 0 1 12 7.6a4.2 4.2 0 0 1 7.2 3.5c0 5.7-7.2 10.1-7.2 10.1Z"/></svg>
				</span>
			</div>
		</div>
	</div>
<?php elseif ( 'app' === $kind ) : ?>
	<div class="ig-phone ig-phone--app">
		<div class="ig-phone-screen">
			<div class="ig-app-nav">
				<strong>Instagram</strong>
				<div class="ig-app-nav-acts">
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				</div>
			</div>
			<div class="ig-app-hero">
				<span class="ig-phone-avatar"></span>
				<div class="ig-phone-stats">
					<span><b>128</b>posts</span>
					<span><b>24.5K</b>followers</span>
					<span><b>310</b>following</span>
				</div>
			</div>
			<div class="ig-app-id">
				<strong>
					savestory official
					<svg class="wa-blue-tick" viewBox="0 0 16 16" width="12" height="12" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="#1d9bf0"/><path d="M4.6 8.2 6.8 10.4 11.4 5.6" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</strong>
				<span data-phone-user>@your_username</span>
			</div>
			<p class="ig-app-bio">Save Stories, Reels &amp; photos in one tap.</p>
			<div class="ig-app-cta">
				<span class="ig-phone-open">Open in app</span>
				<span class="ig-app-share">Share profile</span>
			</div>
			<div class="ig-app-grid" aria-hidden="true">
				<i></i><i></i><i></i><i></i><i></i><i></i>
			</div>
			<div class="ig-app-tabs">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="M4 11 12 4l8 7v8H4v-8Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M12 8v8M8 12h8"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M8 16c2-3 6-3 8 0"/></svg>
				<span class="ig-phone-avatar ig-app-tab-avatar"></span>
			</div>
		</div>
	</div>
<?php elseif ( 'font' === $kind ) : ?>
	<div class="ig-phone ig-phone--app ig-phone--font">
		<div class="ig-phone-screen">
			<div class="ig-app-nav">
				<strong>Instagram</strong>
				<div class="ig-app-nav-acts">
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				</div>
			</div>
			<div class="ig-app-id">
				<strong>
					savestory official
					<svg class="wa-blue-tick" viewBox="0 0 16 16" width="12" height="12" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="#1d9bf0"/><path d="M4.6 8.2 6.8 10.4 11.4 5.6" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</strong>
				<span>@savestory</span>
			</div>
			<div class="ig-app-hero">
				<span class="ig-phone-avatar"></span>
				<div class="ig-phone-stats">
					<span><b>2,750</b>posts</span>
					<span><b>45.2K</b>followers</span>
					<span><b>120</b>following</span>
				</div>
			</div>
			<p class="ig-app-bio" data-phone-bio>Type something...</p>
			<div class="ig-app-cta">
				<span class="ig-phone-open">Follow</span>
				<span class="ig-app-share">Message</span>
			</div>
			<div class="ig-app-grid" aria-hidden="true">
				<i></i><i></i><i></i><i></i><i></i><i></i>
			</div>
			<div class="ig-app-tabs">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="M4 11 12 4l8 7v8H4v-8Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M12 8v8M8 12h8"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M8 16c2-3 6-3 8 0"/></svg>
				<span class="ig-phone-avatar ig-app-tab-avatar"></span>
			</div>
		</div>
	</div>
<?php elseif ( 'bold' === $kind ) : ?>
	<div class="ig-phone ig-phone--app ig-phone--font ig-phone--bold">
		<div class="ig-phone-screen">
			<div class="ig-app-nav">
				<strong>Instagram</strong>
				<div class="ig-app-nav-acts">
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				</div>
			</div>
			<div class="ig-app-id">
				<strong>
					savestory official
					<svg class="wa-blue-tick" viewBox="0 0 16 16" width="12" height="12" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="#1d9bf0"/><path d="M4.6 8.2 6.8 10.4 11.4 5.6" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</strong>
				<span>@savestory</span>
			</div>
			<div class="ig-app-hero">
				<span class="ig-phone-avatar"></span>
				<div class="ig-phone-stats">
					<span><b>128</b>posts</span>
					<span><b>24.5K</b>followers</span>
					<span><b>310</b>following</span>
				</div>
			</div>
			<p class="ig-app-bio" data-phone-bio>Turn followers into customers</p>
			<div class="ig-app-cta">
				<span class="ig-phone-open">Follow</span>
				<span class="ig-app-share">Message</span>
			</div>
			<div class="ig-app-grid" aria-hidden="true">
				<i></i><i></i><i></i><i></i><i></i><i></i>
			</div>
			<div class="ig-app-tabs">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="M4 11 12 4l8 7v8H4v-8Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M12 8v8M8 12h8"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M8 16c2-3 6-3 8 0"/></svg>
				<span class="ig-phone-avatar ig-app-tab-avatar"></span>
			</div>
		</div>
	</div>
<?php elseif ( 'break' === $kind ) : ?>
	<div class="ig-phone ig-phone--break">
		<div class="ig-phone-screen">
			<div class="ig-app-nav">
				<strong>Instagram</strong>
				<div class="ig-app-nav-acts">
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				</div>
			</div>
			<div class="ig-break-head">
				<span class="ig-phone-avatar"></span>
				<div>
					<strong>
						savestory official
						<svg class="wa-blue-tick" viewBox="0 0 16 16" width="11" height="11" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="#1d9bf0"/><path d="M4.6 8.2 6.8 10.4 11.4 5.6" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</strong>
					<span>@savestory</span>
				</div>
			</div>
			<div class="ig-break-media" aria-hidden="true"></div>
			<div class="ig-break-acts">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.6-7 10-7 10Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="M21 12a8.5 8.5 0 0 1-12.7 7.4L4 20l.8-4.2A8.5 8.5 0 1 1 21 12Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="m4 11 16-7-7 16-2-7-7-2Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2" style="margin-left:auto"><path d="M6 4h12v16l-6-3-6 3V4Z"/></svg>
			</div>
			<p class="ig-break-likes">1,284 likes</p>
			<div class="ig-break-cap">
				<strong>savestory official</strong>
				<p data-phone-caption>Hook line

Blank line stays

Call to action</p>
			</div>
			<div class="ig-app-tabs">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="M4 11 12 4l8 7v8H4v-8Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M12 8v8M8 12h8"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M8 16c2-3 6-3 8 0"/></svg>
				<span class="ig-phone-avatar ig-app-tab-avatar"></span>
			</div>
		</div>
	</div>
<?php elseif ( 'caption' === $kind ) : ?>
	<div class="ig-phone ig-phone--break ig-phone--caption">
		<div class="ig-phone-screen">
			<div class="ig-app-nav">
				<strong>Instagram</strong>
				<div class="ig-app-nav-acts">
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				</div>
			</div>
			<div class="ig-break-head">
				<span class="ig-phone-avatar"></span>
				<div>
					<strong>
						savestory official
						<svg class="wa-blue-tick" viewBox="0 0 16 16" width="11" height="11" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="#1d9bf0"/><path d="M4.6 8.2 6.8 10.4 11.4 5.6" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</strong>
					<span>@savestory</span>
				</div>
			</div>
			<div class="ig-break-media" aria-hidden="true"></div>
			<div class="ig-break-acts">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.6-7 10-7 10Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="M21 12a8.5 8.5 0 0 1-12.7 7.4L4 20l.8-4.2A8.5 8.5 0 1 1 21 12Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="m4 11 16-7-7 16-2-7-7-2Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2" style="margin-left:auto"><path d="M6 4h12v16l-6-3-6 3V4Z"/></svg>
			</div>
			<p class="ig-break-likes">1,284 likes</p>
			<div class="ig-break-cap">
				<strong>savestory official</strong>
				<p><span data-phone-caption>My 3 favorite hooks for Reels</span> <span class="ig-phone-more" data-phone-more hidden>more</span></p>
			</div>
			<div class="ig-app-tabs">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="M4 11 12 4l8 7v8H4v-8Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M12 8v8M8 12h8"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M8 16c2-3 6-3 8 0"/></svg>
				<span class="ig-phone-avatar ig-app-tab-avatar"></span>
			</div>
		</div>
	</div>
<?php else : ?>
	<div class="ig-phone ig-phone--carousel">
		<div class="ig-phone-screen">
			<div class="ig-app-nav">
				<strong>Instagram</strong>
				<div class="ig-app-nav-acts">
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#0f172a" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
				</div>
			</div>
			<div class="ig-break-head">
				<span class="ig-phone-avatar"></span>
				<div>
					<strong>
						savestory official
						<svg class="wa-blue-tick" viewBox="0 0 16 16" width="11" height="11" aria-hidden="true"><circle cx="8" cy="8" r="8" fill="#1d9bf0"/><path d="M4.6 8.2 6.8 10.4 11.4 5.6" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</strong>
					<span>@savestory</span>
				</div>
			</div>
			<div class="ig-car-stage">
				<button class="ig-car-nav" type="button" data-phone-prev aria-label="Previous slide">‹</button>
				<div class="ig-car-card">
					<small data-phone-slide-n>1 / 3</small>
					<p data-phone-slide-body>Hook: stop the scroll</p>
				</div>
				<button class="ig-car-nav" type="button" data-phone-next aria-label="Next slide">›</button>
			</div>
			<div class="ig-car-dots" data-phone-dots></div>
			<p class="ig-break-likes">Swipe for the full carousel</p>
			<div class="ig-app-tabs">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><path d="M4 11 12 4l8 7v8H4v-8Z"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M12 8v8M8 12h8"/></svg>
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0f172a" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="4"/><path d="M8 16c2-3 6-3 8 0"/></svg>
				<span class="ig-phone-avatar ig-app-tab-avatar"></span>
			</div>
		</div>
	</div>
<?php endif; ?>
</div>
