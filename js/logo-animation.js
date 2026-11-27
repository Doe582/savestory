/**
 * Save Story Header Logo Animation.
 *
 * Requirements:
 * - Plays ONLY on first arrival in the session OR when the page is refreshed.
 * - Suppressed on subsequent internal page navigations.
 * - Runs once and rests cleanly in place (no infinite loops, no hover replay).
 * - Background 100% transparent.
 */
(function () {
	'use strict';

	function initLogoAnimation() {
		var logo = document.getElementById('ssLogo');
		if (!logo) {
			return;
		}

		var word = logo.querySelector('.ss-word');
		if (!word) {
			return;
		}

		// Check if this is a browser refresh / reload
		var isReload = false;
		try {
			var navEntries = window.performance && performance.getEntriesByType && performance.getEntriesByType('navigation');
			if (navEntries && navEntries.length > 0) {
				isReload = navEntries[0].type === 'reload';
			} else if (window.performance && window.performance.navigation) {
				isReload = window.performance.navigation.type === 1;
			}
		} catch (e) {}

		// Check if user already saw the animation in this browser session
		var hasSeen = false;
		try {
			hasSeen = sessionStorage.getItem('ss_logo_animated') === '1';
		} catch (e) {}

		var shouldAnimate = !hasSeen || isReload;

		// If user navigated between pages and did not refresh, keep it static
		if (!shouldAnimate || document.documentElement.classList.contains('ss-no-logo-anim')) {
			logo.classList.remove('ss-play');
			logo.classList.add('ss-static');
			return;
		}

		// Mark as animated for this session
		try {
			sessionStorage.setItem('ss_logo_animated', '1');
		} catch (e) {}

		// Dynamically build letters if word element is empty
		if (!word.children.length) {
			var i = 0;
			[['save', 'b'], ['story', 's']].forEach(function (part) {
				var w = document.createElement('span');
				w.className = 'ss-w ' + part[1];
				part[0].split('').forEach(function (c) {
					var s = document.createElement('span');
					s.className = 'ss-ch';
					s.style.setProperty('--i', i++);
					s.textContent = c;
					w.appendChild(s);
				});
				word.appendChild(w);
			});
		}

		function measure() {
			word.style.maxWidth = 'none';
			var w = word.scrollWidth;
			word.style.maxWidth = '';
			word.style.setProperty('--ss-w', (w + 4) + 'px');
		}

		function play() {
			logo.classList.remove('ss-static', 'ss-done');
			logo.classList.remove('ss-play');
			void logo.offsetWidth;
			logo.classList.add('ss-play');

			// Transition smoothly to clean static state once animation completes (~2.4s)
			clearTimeout(logo._ssDoneTimer);
			logo._ssDoneTimer = setTimeout(function () {
				logo.classList.remove('ss-play');
				logo.classList.add('ss-done');
			}, 2400);
		}

		measure();

		if (document.fonts && document.fonts.ready) {
			document.fonts.ready.then(function () {
				measure();
				play();
			});
		} else {
			play();
		}

		window.addEventListener('resize', measure, { passive: true });

		// Developer / test replay hook
		window.ssReplay = play;
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initLogoAnimation);
	} else {
		initLogoAnimation();
	}
})();
