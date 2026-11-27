(function () {
	'use strict';

	const root = document.querySelector('[data-ig-sticker]');
	if (!root) {
		return;
	}

	const preview = root.querySelector('[data-preview]');
	const main = root.querySelector('[data-main]');
	const replyEl = root.querySelector('[data-reply]');
	const replyFields = root.querySelector('[data-reply-fields]');
	const usernameInput = root.querySelector('[data-field="username"]');
	const commentInput = root.querySelector('[data-field="comment"]');
	const replyUserInput = root.querySelector('[data-field="replyUser"]');
	const replyTextInput = root.querySelector('[data-field="replyText"]');
	const verifiedBtn = root.querySelector('[data-toggle="verified"]');
	const darkBtn = root.querySelector('[data-toggle="dark"]');
	const transBtn = root.querySelector('[data-toggle="transparent"]');
	const replyBtn = root.querySelector('[data-toggle="reply"]');
	const radiusRange = root.querySelector('[data-range="radius"]');
	const fontRange = root.querySelector('[data-range="font"]');
	const avatarImg = root.querySelector('[data-avatar-img]');
	const initialsEl = root.querySelector('[data-initials]');
	const downloadBtn = root.querySelector('[data-download]');
	const downloadLabel = root.querySelector('[data-download-label]');
	const colors = ['#ff4d4d', '#ffc800', '#06b6d4', '#00d084', '#2563eb', '#ec4899'];
	let avatarUrl = '';
	let downloading = false;

	function initials(name) {
		return String(name || 'U').charAt(0).toUpperCase() || 'U';
	}

	function avatarColor(name) {
		let hash = 0;
		const str = String(name || '');
		for (let i = 0; i < str.length; i++) {
			hash = str.charCodeAt(i) + ((hash << 5) - hash);
		}
		return colors[Math.abs(hash) % colors.length];
	}

	function toggle(btn, on) {
		btn.classList.toggle('is-on', on);
		btn.setAttribute('aria-checked', on ? 'true' : 'false');
	}

	function isOn(btn) {
		return btn.classList.contains('is-on');
	}

	function render() {
		const user = (usernameInput.value || '').trim() || 'username';
		const ruser = (replyUserInput.value || '').trim() || 'username';
		const dark = isOn(darkBtn);
		const showReply = isOn(replyBtn);
		const radius = Number(radiusRange.value);
		const font = Number(fontRange.value);
		main.classList.toggle('is-dark', dark);
		main.classList.toggle('is-light', !dark);
		main.classList.toggle('is-verified', isOn(verifiedBtn));
		main.style.borderRadius = radius + 'px';
		replyEl.classList.toggle('is-dark', dark);
		replyEl.classList.toggle('is-light', !dark);
		replyEl.classList.toggle('is-hidden', !showReply);
		replyEl.style.borderRadius = radius + 'px';
		replyEl.hidden = !showReply;
		replyFields.hidden = !showReply;
		root.querySelector('[data-out-user]').textContent = user;
		root.querySelector('[data-out-comment]').textContent = commentInput.value;
		root.querySelector('[data-out-comment]').style.fontSize = font + 'px';
		root.querySelector('[data-out-ruser]').textContent = ruser;
		root.querySelector('[data-out-rtext]').textContent = replyTextInput.value;
		root.querySelector('[data-out-rtext]').style.fontSize = Math.max(12, font - 2) + 'px';
		root.querySelector('[data-val="radius"]').textContent = radius + 'px';
		root.querySelector('[data-val="font"]').textContent = font + 'px';
		if (avatarUrl) {
			avatarImg.src = avatarUrl;
			avatarImg.hidden = false;
			initialsEl.hidden = true;
		} else {
			avatarImg.hidden = true;
			initialsEl.hidden = false;
			initialsEl.textContent = initials(user);
			initialsEl.style.background = avatarColor(user);
		}
		root.querySelector('[data-reply-initials]').textContent = initials(ruser);
		root.querySelector('[data-reply-initials]').style.background = avatarColor(ruser);
	}

	[usernameInput, commentInput, replyUserInput, replyTextInput].forEach(function (el) {
		el.addEventListener('input', render);
	});
	[radiusRange, fontRange].forEach(function (el) {
		el.addEventListener('input', render);
	});
	[verifiedBtn, darkBtn, transBtn, replyBtn].forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.stopPropagation();
			toggle(btn, !isOn(btn));
			render();
		});
	});
	root.querySelectorAll('.ig-st-row').forEach(function (row) {
		row.addEventListener('click', function (e) {
			if (e.target.closest('.ig-fake-switch')) {
				return;
			}
			const btn = row.querySelector('.ig-fake-switch');
			if (!btn) {
				return;
			}
			toggle(btn, !isOn(btn));
			render();
		});
	});

	root.querySelector('[data-pick="avatar"]').addEventListener('click', function () {
		root.querySelector('[data-upload="avatar"]').click();
	});
	root.querySelector('[data-upload="avatar"]').addEventListener('change', function (e) {
		const file = e.target.files && e.target.files[0];
		if (!file) {
			return;
		}
		const reader = new FileReader();
		reader.onload = function () {
			avatarUrl = reader.result;
			render();
		};
		reader.readAsDataURL(file);
	});
	root.querySelector('[data-reset="avatar"]').addEventListener('click', function () {
		avatarUrl = '';
		root.querySelector('[data-upload="avatar"]').value = '';
		render();
	});

	downloadBtn.addEventListener('click', function () {
		if (downloading) {
			return;
		}
		if (typeof htmlToImage === 'undefined') {
			window.alert('Download library failed to load. Refresh and try again.');
			return;
		}
		downloading = true;
		downloadBtn.disabled = true;
		downloadLabel.textContent = 'Generating...';

		const transparent = isOn(transBtn);
		const clone = preview.cloneNode(true);
		clone.querySelectorAll('[hidden], .is-hidden').forEach(function (el) {
			el.remove();
		});
		clone.removeAttribute('data-preview');
		clone.setAttribute('data-sticker-export', '');
		const host = document.createElement('div');
		host.setAttribute('aria-hidden', 'true');
		host.style.cssText = 'position:fixed;left:-10000px;top:0;z-index:-1;';
		clone.style.cssText = [
			'display:inline-flex',
			'flex-direction:column',
			'align-items:flex-end',
			'justify-content:flex-start',
			'gap:12px',
			'width:max-content',
			'max-width:none',
			'padding:24px',
			'margin:0',
			'background:transparent',
			'border:0',
			'box-shadow:none'
		].join(';');
		clone.querySelectorAll('.ig-st-bubble').forEach(function (bubble) {
			bubble.style.width = 'max-content';
			bubble.style.maxWidth = bubble.classList.contains('ig-st-reply') ? '260px' : '320px';
			bubble.style.flex = '0 0 auto';
			bubble.style.alignSelf = 'flex-end';
		});
		clone.querySelectorAll('.ig-st-avatar img').forEach(function (img) {
			img.style.width = '100%';
			img.style.height = '100%';
			img.style.objectFit = 'cover';
			img.style.display = 'block';
		});
		host.appendChild(clone);
		document.body.appendChild(host);

		htmlToImage.toPng(clone, {
			quality: 1,
			pixelRatio: 2,
			cacheBust: true,
			backgroundColor: transparent ? 'rgba(0,0,0,0)' : '#ffffff'
		}).then(function (dataUrl) {
			const a = document.createElement('a');
			a.download = 'comment-sticker-' + Date.now() + '.png';
			a.href = dataUrl;
			a.click();
		}).catch(function () {
			window.alert('Could not generate the sticker. Try again.');
		}).finally(function () {
			if (host.parentNode) {
				host.parentNode.removeChild(host);
			}
			downloading = false;
			downloadBtn.disabled = false;
			downloadLabel.textContent = 'Download sticker PNG';
		});
	});

	render();
})();
