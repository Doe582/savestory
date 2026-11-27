(function () {
	'use strict';

	function setupContactButton(form) {
		if (!form) {
			return;
		}

		const btn = form.querySelector('.contact-submit-button');
		if (!btn || btn.dataset.contactBtnBound === 'true') {
			return;
		}
		btn.dataset.contactBtnBound = 'true';

		let labelEl = btn.querySelector('.contact-submit-label') || btn.querySelector('span:not(.contact-submit-arrow)');
		let arrowEl = btn.querySelector('.contact-submit-arrow');

		if (!labelEl) {
			return;
		}
		if (!labelEl.classList.contains('contact-submit-label')) {
			labelEl.classList.add('contact-submit-label');
		}

		const idleText = (labelEl.textContent || '').trim() || 'Send message';
		labelEl.dataset.defaultText = idleText;

		// Ensure all 3 SVG icons exist inside the white circle
		if (arrowEl) {
			let arrowSvg = arrowEl.querySelector('.contact-submit-icon-arrow');
			if (!arrowSvg) {
				const existingSvg = arrowEl.querySelector('svg');
				if (existingSvg) {
					existingSvg.classList.add('contact-submit-icon-arrow');
					arrowSvg = existingSvg;
				}
			}

			if (!arrowEl.querySelector('.contact-submit-icon-spinner')) {
				arrowEl.insertAdjacentHTML(
					'beforeend',
					'<svg class="contact-submit-icon-spinner" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="contact-spinner-track" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.4" opacity="0.22"/><path class="contact-spinner-head" d="M12 3a9 9 0 0 1 9 9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>'
				);
			}

			let checkSvg = arrowEl.querySelector('.contact-submit-icon-check');
			if (!checkSvg) {
				arrowEl.insertAdjacentHTML(
					'beforeend',
					'<svg class="contact-submit-icon-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4.5 12.5 5 5 10-10"/></svg>'
				);
			} else if (!checkSvg.querySelector('path')) {
				checkSvg.innerHTML = '<path d="m4.5 12.5 5 5 10-10"/>';
				checkSvg.setAttribute('stroke-width', '3');
			}
		}

		// Lock button min-width to avoid any dimensional jump or layout shift between states
		function preserveDimensions() {
			if (!btn.style.minWidth || btn.style.minWidth === 'auto') {
				const rect = btn.getBoundingClientRect();
				if (rect.width > 0) {
					btn.style.minWidth = Math.ceil(rect.width) + 'px';
				}
			}
		}

		if (document.readyState === 'complete') {
			preserveDimensions();
		} else {
			window.addEventListener('load', preserveDimensions, { once: true });
		}
		btn.addEventListener('mouseenter', preserveDimensions, { passive: true });
		btn.addEventListener('focus', preserveDimensions, { passive: true });

		let currentState = 'default';
		let revertTimer = null;

		function getIcons() {
			return {
				arrow: arrowEl ? arrowEl.querySelector('.contact-submit-icon-arrow') : null,
				spinner: arrowEl ? arrowEl.querySelector('.contact-submit-icon-spinner') : null,
				check: arrowEl ? arrowEl.querySelector('.contact-submit-icon-check') : null,
			};
		}

		function setButtonState(state) {
			preserveDimensions();
			if (revertTimer) {
				clearTimeout(revertTimer);
				revertTimer = null;
			}

			currentState = state;
			btn.classList.remove('is-loading', 'is-success');

			const icons = getIcons();

			if (state === 'loading') {
				btn.classList.add('is-loading');
				btn.setAttribute('aria-busy', 'true');
				labelEl.textContent = idleText;

				if (icons.arrow) icons.arrow.style.display = 'none';
				if (icons.spinner) icons.spinner.style.display = 'block';
				if (icons.check) icons.check.style.display = 'none';
			} else if (state === 'success') {
				btn.classList.add('is-success');
				btn.removeAttribute('aria-busy');
				// User requirement: "sent ni badle sent ... avi rite avvu joye please"
				labelEl.textContent = 'Sent ...';

				if (icons.arrow) icons.arrow.style.display = 'none';
				if (icons.spinner) icons.spinner.style.display = 'none';
				if (icons.check) {
					icons.check.style.display = 'block';
					icons.check.style.opacity = '1';
				}

				// User requirement: "je aa Thanks for reaching out. Your message has been sent. messge ave che success ma aa na avvo joye please"
				const respOut = form.querySelectorAll('.wpcf7-response-output');
				respOut.forEach(function (el) {
					el.style.display = 'none';
				});

				// User requirement: "sent karye pasi 5 second pasi jevu button hatu avu thay jay please"
				revertTimer = setTimeout(function () {
					setButtonState('default');
				}, 5000);
			} else {
				// Default state (or restored on failure or after 5s)
				btn.removeAttribute('aria-busy');
				labelEl.textContent = idleText;

				if (icons.arrow) icons.arrow.style.display = 'block';
				if (icons.spinner) icons.spinner.style.display = 'none';
				if (icons.check) icons.check.style.display = 'none';
			}
		}

		// Initial icon visibility
		const initIcons = getIcons();
		if (initIcons.arrow) initIcons.arrow.style.display = 'block';
		if (initIcons.spinner) initIcons.spinner.style.display = 'none';
		if (initIcons.check) initIcons.check.style.display = 'none';

		// 1. Immediately switch button into loading state on submission
		form.addEventListener('wpcf7beforesubmit', function () {
			setButtonState('loading');
		});

		form.addEventListener('submit', function () {
			if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
				return;
			}
			setButtonState('loading');
		});

		// 2. Animate into success state ONLY when submission succeeds
		form.addEventListener('wpcf7mailsent', function () {
			setButtonState('success');
		});

		// 3. Restore to default "Send message ->" state if submission fails
		['wpcf7mailfailed', 'wpcf7invalid', 'wpcf7spam', 'wpcf7unaccepted'].forEach(function (eventName) {
			form.addEventListener(eventName, function () {
				setButtonState('default');
			});
		});

		// Safety listener on general submit completion
		form.addEventListener('wpcf7submit', function (e) {
			const status = (e.detail && e.detail.status) || '';
			if (status === 'mail_sent') {
				setButtonState('success');
			} else if (status && status !== 'submitting') {
				setButtonState('default');
			}
		});

		// If user edits fields after success, allow re-submitting immediately
		form.addEventListener('input', function () {
			if (currentState === 'success') {
				setButtonState('default');
			}
		}, { passive: true });
	}

	function init() {
		const forms = document.querySelectorAll('form.wpcf7-form, .contact-page-form-wrap form');
		forms.forEach(setupContactButton);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
