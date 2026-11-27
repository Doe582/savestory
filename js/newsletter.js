(function () {
	document.querySelectorAll('.newsletter-form').forEach(function (form) {
		form.addEventListener('submit', function (event) {
			event.preventDefault();
			var cfg = window.savestoryNewsletter || {};
			var input = form.querySelector('.newsletter-input');
			var status = form.querySelector('.newsletter-status');
			var btn = form.querySelector('.newsletter-submit-btn');
			var email = input ? input.value.trim() : '';
			if (!email) {
				return;
			}
			form.classList.add('is-loading');
			if (btn) {
				btn.disabled = true;
			}
			if (status) {
				status.textContent = '';
				status.className = 'newsletter-status';
			}
			var body = new FormData();
			body.append('action', 'savestory_newsletter');
			body.append('nonce', cfg.nonce || '');
			body.append('email', email);
			body.append('page', window.location.href);
			var honey = form.querySelector('[name="website"]');
			if (honey) {
				body.append('website', honey.value);
			}
			fetch(cfg.ajaxUrl || '/wp-admin/admin-ajax.php', {
				method: 'POST',
				credentials: 'same-origin',
				body: body
			})
				.then(function (res) {
					return res.json();
				})
				.then(function (data) {
					var ok = data && data.success;
					var message = data && data.data && data.data.message ? data.data.message : (ok ? 'Thanks — you are on the list.' : 'Please try again.');
					if (status) {
						status.textContent = message;
						status.className = 'newsletter-status ' + (ok ? 'is-success' : 'is-error');
					}
					if (ok && input) {
						input.value = '';
					}
				})
				.catch(function () {
					if (status) {
						status.textContent = 'Please try again.';
						status.className = 'newsletter-status is-error';
					}
				})
				.finally(function () {
					form.classList.remove('is-loading');
					if (btn) {
						btn.disabled = false;
					}
				});
		});
	});
})();
