(function () {
	'use strict';

	const root = document.querySelector('[data-ig-post-modal]');
	if (!root) {
		return;
	}

	const preview = root.querySelector('[data-preview]');
	const box = root.querySelector('.ig-mod-box');
	const usernameInput = root.querySelector('[data-field="username"]');
	const likesInput = root.querySelector('[data-field="likes"]');
	const timeInput = root.querySelector('[data-field="timestamp"]');
	const captionInput = root.querySelector('[data-field="caption"]');
	const verifiedBtn = root.querySelector('[data-toggle="verified"]');
	const darkBtn = root.querySelector('[data-toggle="dark"]');
	const profileImg = root.querySelector('[data-profile-img]');
	const postImg = root.querySelector('[data-post-img]');
	const initialsEl = root.querySelector('[data-initials]');
	const mediaEmpty = root.querySelector('[data-media-empty]');
	const thread = root.querySelector('[data-thread]');
	const listEl = root.querySelector('[data-comment-list]');
	const downloadBtn = root.querySelector('[data-download]');
	const downloadLabel = root.querySelector('[data-download-label]');

	let profileUrl = '';
	let postUrl = '';
	let downloading = false;
	let comments = [
		{ id: 1, username: 'martina.styles', text: 'This is stunning 😻 where was this taken?', likes: '241', time: '3h' },
		{ id: 2, username: 'jverse', text: 'Ok this edit is insane 🔥🔥', likes: '98', time: '2h' },
		{ id: 3, username: 'curious.carla', text: 'This is amazing, congrats! 👏', likes: '12', time: '1h' }
	];
	const avatarColors = ['#ff4d4d', '#ffc800', '#06b6d4', '#00d084', '#2563eb', '#ec4899'];

	function username() {
		return (usernameInput.value || '').trim() || 'username';
	}

	function getInitials(name) {
		return String(name || 'U').charAt(0).toUpperCase() || 'U';
	}

	function avatarColor(name) {
		let hash = 0;
		const str = String(name || '');
		for (let i = 0; i < str.length; i++) {
			hash = str.charCodeAt(i) + ((hash << 5) - hash);
		}
		return avatarColors[Math.abs(hash) % avatarColors.length];
	}

	function iconDataUri(inner, color) {
		const svg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">' + inner + '</svg>';
		return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg.replace(/\{\{c\}\}/g, color));
	}

	function paintIcons() {
		const color = box.classList.contains('is-dark') ? '#ffffff' : '#000000';
		const muted = '#9ca3af';
		const s = 'fill="none" stroke="{{c}}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
		const map = {
			like: '<path ' + s + ' d="M16.792 3.904A4.989 4.989 0 0 1 21.5 9.122c0 3.072-2.652 4.959-5.197 7.222-2.512 2.243-3.865 3.469-4.303 3.885-.437-.416-1.791-1.642-4.303-3.885C5.152 14.081 2.5 12.194 2.5 9.122a4.989 4.989 0 0 1 4.708-5.218 4.21 4.21 0 0 1 3.675 1.941c.84 1.175.98 1.763 1.12 1.763s.278-.588 1.12-1.763a4.21 4.21 0 0 1 3.675-1.941z"></path>',
			comment: '<path ' + s + ' d="M20.656 17.008a9.993 9.993 0 1 0-3.59 3.615L22 22Z"></path>',
			share: '<path ' + s + ' d="M22 3 9.218 10.083"></path><path ' + s + ' d="m11.698 20.334 10.302-17.333L2 8.667l7.218 1.417 2.48 10.25z"></path>',
			save: '<polygon ' + s + ' points="20 21 12 13.44 4 21 4 3 20 3 20 21"></polygon>',
			smile: '<circle ' + s + ' cx="12" cy="12" r="10"></circle><path ' + s + ' d="M8 14s1.5 2 4 2 4-2 4-2"></path><line ' + s + ' x1="9" y1="9" x2="9.01" y2="9"></line><line ' + s + ' x1="15" y1="9" x2="15.01" y2="9"></line>',
			more: '<circle fill="{{c}}" cx="5" cy="12" r="1.7"></circle><circle fill="{{c}}" cx="12" cy="12" r="1.7"></circle><circle fill="{{c}}" cx="19" cy="12" r="1.7"></circle>',
			close: '<line ' + s + ' x1="18" y1="6" x2="6" y2="18"></line><line ' + s + ' x1="6" y1="6" x2="18" y2="18"></line>',
			heartsm: '<path ' + s + ' d="M16.792 3.904A4.989 4.989 0 0 1 21.5 9.122c0 3.072-2.652 4.959-5.197 7.222-2.512 2.243-3.865 3.469-4.303 3.885-.437-.416-1.791-1.642-4.303-3.885C5.152 14.081 2.5 12.194 2.5 9.122a4.989 4.989 0 0 1 4.708-5.218 4.21 4.21 0 0 1 3.675 1.941c.84 1.175.98 1.763 1.12 1.763s.278-.588 1.12-1.763a4.21 4.21 0 0 1 3.675-1.941z"></path>'
		};
		root.querySelectorAll('[data-ico]').forEach(function (img) {
			const key = img.getAttribute('data-ico');
			if (!map[key]) {
				return;
			}
			const c = key === 'close' ? '#ffffff' : (key === 'smile' || key === 'heartsm' ? muted : color);
			img.src = iconDataUri(map[key], c);
		});
	}

	function readFile(input, onUrl) {
		const file = input.files && input.files[0];
		if (!file || file.type.indexOf('image/') !== 0) {
			return;
		}
		const reader = new FileReader();
		reader.onload = function (event) {
			onUrl(String(event.target.result || ''));
			render();
		};
		reader.readAsDataURL(file);
		input.value = '';
	}

	function renderList() {
		listEl.replaceChildren();
		comments.forEach(function (c) {
			const row = document.createElement('div');
			row.className = 'ig-mod-list-item';
			row.innerHTML = '<div><strong>@' + escapeHtml(c.username) + '</strong> ' + escapeHtml(c.text) + '<span>' + escapeHtml(c.time) + ' • ' + escapeHtml(c.likes) + ' likes</span></div>';
			const btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'ig-mod-list-remove';
			btn.setAttribute('aria-label', 'Remove comment');
			btn.textContent = '×';
			btn.addEventListener('click', function () {
				comments = comments.filter(function (item) {
					return item.id !== c.id;
				});
				render();
			});
			row.appendChild(btn);
			listEl.appendChild(row);
		});
	}

	function escapeHtml(value) {
		return String(value).replace(/[&<>"']/g, function (ch) {
			return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
		});
	}

	function avatarNode(name, photo) {
		const wrap = document.createElement('div');
		wrap.className = 'ig-mod-cavatar';
		if (photo) {
			const img = document.createElement('img');
			img.src = photo;
			img.alt = '';
			wrap.appendChild(img);
		} else {
			wrap.style.background = name === username() ? '#1f2937' : avatarColor(name);
			wrap.textContent = getInitials(name);
		}
		return wrap;
	}

	function renderThread() {
		thread.replaceChildren();
		const cap = document.createElement('div');
		cap.className = 'ig-mod-caption-row';
		cap.appendChild(avatarNode(username(), profileUrl));
		const body = document.createElement('div');
		body.className = 'ig-mod-caption-body';
		const strong = document.createElement('strong');
		strong.textContent = username() + ' ';
		body.appendChild(strong);
		body.appendChild(document.createTextNode(captionInput.value || ''));
		const stamp = document.createElement('div');
		stamp.className = 'ig-mod-caption-time';
		stamp.textContent = timeInput.value || '';
		body.appendChild(stamp);
		cap.appendChild(body);
		thread.appendChild(cap);

		comments.forEach(function (c) {
			const row = document.createElement('div');
			row.className = 'ig-mod-comment';
			const left = document.createElement('div');
			left.className = 'ig-mod-comment-main';
			left.appendChild(avatarNode(c.username, null));
			const txt = document.createElement('div');
			const un = document.createElement('strong');
			un.textContent = c.username + ' ';
			txt.appendChild(un);
			txt.appendChild(document.createTextNode(c.text));
			const meta = document.createElement('div');
			meta.className = 'ig-mod-comment-meta';
			meta.innerHTML = '<span>' + escapeHtml(c.time) + '</span>' + (c.likes && c.likes !== '0' ? '<span>' + escapeHtml(c.likes) + ' likes</span>' : '') + '<span>Reply</span>';
			txt.appendChild(meta);
			left.appendChild(txt);
			row.appendChild(left);
			const heart = document.createElement('img');
			heart.className = 'ig-mod-ico ig-mod-heart-sm';
			heart.setAttribute('data-ico', 'heartsm');
			heart.width = 12;
			heart.height = 12;
			heart.alt = '';
			row.appendChild(heart);
			thread.appendChild(row);
		});
	}

	function render() {
		const name = username();
		root.querySelector('[data-out-username]').textContent = name;
		initialsEl.textContent = getInitials(name);

		if (profileUrl) {
			profileImg.src = profileUrl;
			profileImg.hidden = false;
			initialsEl.hidden = true;
		} else {
			profileImg.removeAttribute('src');
			profileImg.hidden = true;
			initialsEl.hidden = false;
		}

		if (postUrl) {
			postImg.src = postUrl;
			postImg.hidden = false;
			mediaEmpty.hidden = true;
		} else {
			postImg.removeAttribute('src');
			postImg.hidden = true;
			mediaEmpty.hidden = false;
		}

		box.classList.toggle('is-verified', verifiedBtn.classList.contains('is-on'));
		box.classList.toggle('is-dark', darkBtn.classList.contains('is-on'));
		box.classList.toggle('is-light', !darkBtn.classList.contains('is-on'));

		const likes = (likesInput.value || '').trim();
		root.querySelector('[data-out-likes]').textContent = likes ? likes + ' likes' : '';
		root.querySelector('[data-out-stamp]').textContent = timeInput.value || '';

		renderList();
		renderThread();
		paintIcons();
	}

	[usernameInput, likesInput, timeInput, captionInput].forEach(function (el) {
		el.addEventListener('input', render);
	});
	[verifiedBtn, darkBtn].forEach(function (btn) {
		btn.addEventListener('click', function () {
			const on = !btn.classList.contains('is-on');
			btn.classList.toggle('is-on', on);
			btn.setAttribute('aria-checked', String(on));
			render();
		});
	});
	root.querySelectorAll('[data-pick]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			root.querySelector('[data-upload="' + btn.getAttribute('data-pick') + '"]').click();
		});
	});
	root.querySelector('[data-upload="profile"]').addEventListener('change', function () {
		readFile(this, function (url) {
			profileUrl = url;
		});
	});
	root.querySelector('[data-upload="post"]').addEventListener('change', function () {
		readFile(this, function (url) {
			postUrl = url;
		});
	});
	root.querySelector('[data-reset="profile"]').addEventListener('click', function () {
		profileUrl = '';
		render();
	});
	root.querySelector('[data-reset="post"]').addEventListener('click', function () {
		postUrl = '';
		render();
	});
	root.querySelector('[data-add-comment]').addEventListener('click', function () {
		const user = (root.querySelector('[data-new="user"]').value || '').trim();
		const text = (root.querySelector('[data-new="text"]').value || '').trim();
		if (!user || !text) {
			return;
		}
		comments.push({
			id: Date.now(),
			username: user,
			text: text,
			likes: (root.querySelector('[data-new="likes"]').value || '').trim() || '0',
			time: (root.querySelector('[data-new="time"]').value || '').trim() || '1m'
		});
		root.querySelector('[data-new="user"]').value = '';
		root.querySelector('[data-new="text"]').value = '';
		root.querySelector('[data-new="likes"]').value = '';
		root.querySelector('[data-new="time"]').value = '';
		render();
	});

	downloadBtn.addEventListener('click', function () {
		if (downloading) {
			return;
		}
		downloading = true;
		downloadBtn.disabled = true;
		downloadLabel.textContent = 'Generating…';
		function finish(ok) {
			downloading = false;
			downloadBtn.disabled = false;
			downloadLabel.textContent = 'Download mockup';
			if (!ok) {
				window.alert('Could not generate the PNG. Try again with a smaller image.');
			}
		}
		const imgs = Array.prototype.slice.call(preview.querySelectorAll('img')).filter(function (img) {
			return img.src && !img.hidden;
		});
		Promise.all(imgs.map(function (img) {
			if (img.complete) {
				return Promise.resolve();
			}
			return new Promise(function (resolve) {
				img.onload = resolve;
				img.onerror = resolve;
			});
		})).then(function () {
			const lib = window.htmlToImage;
			if (!lib || typeof lib.toPng !== 'function') {
				throw new Error('missing lib');
			}
			return lib.toPng(preview, {
				pixelRatio: 2,
				skipFonts: true,
				cacheBust: true,
				backgroundColor: '#000000'
			});
		}).then(function (dataUrl) {
			const a = document.createElement('a');
			a.download = 'fake-ig-modal-' + Date.now() + '.png';
			a.href = dataUrl;
			a.click();
			finish(true);
		}).catch(function () {
			finish(false);
		});
	});

	render();
})();
