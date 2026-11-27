/**
 * SaveStory About Page Interactive Scripts
 * Handles smooth section scrolling, accessibility enhancements, and interactive effects.
 */

document.addEventListener('DOMContentLoaded', function () {
	'use strict';

	// Smooth scroll to internal section anchors taking sticky header into account
	var internalLinks = document.querySelectorAll('.about-page-wrap a[href^="#"]');
	var siteHeader = document.querySelector('.site-header');

	function getHeaderOffset() {
		if (siteHeader) {
			return siteHeader.offsetHeight + 18;
		}
		return window.innerWidth <= 900 ? 76 : 106;
	}

	internalLinks.forEach(function (link) {
		link.addEventListener('click', function (event) {
			var targetId = this.getAttribute('href');
			if (!targetId || targetId === '#' || targetId === '#top') {
				return;
			}

			var targetElem = document.querySelector(targetId);
			if (targetElem) {
				event.preventDefault();
				var elementPosition = targetElem.getBoundingClientRect().top + window.pageYOffset;
				var offsetPosition = elementPosition - getHeaderOffset();

				window.scrollTo({
					top: offsetPosition,
					behavior: 'smooth'
				});

				// Update URL hash without jump
				if (history.pushState) {
					history.pushState(null, null, targetId);
				}
			}
		});
	});
});
