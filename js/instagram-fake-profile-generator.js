(function () {
	'use strict';

	const root = document.querySelector('[data-ig-fake-profile]');
	if (!root) {
		return;
	}

	const preview = root.querySelector('[data-preview]');
	const usernameInput = root.querySelector('[data-field="username"]');
	const postsInput = root.querySelector('[data-field="posts"]');
	const followersInput = root.querySelector('[data-field="followers"]');
	const followingInput = root.querySelector('[data-field="following"]');
	const nameInput = root.querySelector('[data-field="displayName"]');
	const catInput = root.querySelector('[data-field="category"]');
	const bioInput = root.querySelector('[data-field="bio"]');
	const linkInput = root.querySelector('[data-field="link"]');
	const verifiedBtn = root.querySelector('[data-toggle="verified"]');
	const darkBtn = root.querySelector('[data-toggle="dark"]');
	const profileImg = root.querySelector('[data-profile-img]');
	const initialsEl = root.querySelector('[data-initials]');
	const hlPreview = root.querySelector('[data-hl-preview]');
	const feed = root.querySelector('[data-feed]');
	const downloadBtn = root.querySelector('[data-download]');
	const downloadLabel = root.querySelector('[data-download-label]');

	let profileUrl = '';
	const highlightCovers = [null, null, null, null, null];
	const gridImages = [null, null, null, null, null, null, null, null, null];
	let downloading = false;
	const hlColors = ['#ff4d4d', '#ffc800', '#06b6d4', '#00d084', '#9ca3af'];

	function username() {
		return (usernameInput.value || '').trim() || 'username';
	}

	function iconDataUri(inner, color) {
		const svg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="' + color + '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + inner + '</svg>';
		return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
	}

	function paintChromeIcons() {
		const color = preview.classList.contains('is-dark') ? '#ffffff' : '#000000';
		const muted = preview.classList.contains('is-dark') ? '#A8A8A8' : '#8e8e8e';
		const map = {
			chevron: '<polyline points="6 9 12 15 18 9"></polyline>',
			plus: '<rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line>',
			menu: '<line x1="4" y1="6" x2="20" y2="6"></line><line x1="4" y1="12" x2="20" y2="12"></line><line x1="4" y1="18" x2="20" y2="18"></line>',
			link: '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>',
			userplus: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" y1="8" x2="19" y2="14"></line><line x1="16" y1="11" x2="22" y2="11"></line>',
			grid: '<rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect>',
			reels: '<rect x="2" y="2" width="20" height="20" rx="2.18"></rect><line x1="7" y1="2" x2="7" y2="22"></line><line x1="17" y1="2" x2="17" y2="22"></line><line x1="2" y1="12" x2="22" y2="12"></line><line x1="2" y1="7" x2="7" y2="7"></line><line x1="2" y1="17" x2="7" y2="17"></line><line x1="17" y1="7" x2="22" y2="7"></line><line x1="17" y1="17" x2="22" y2="17"></line>',
			tagged: '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>'
		};
		root.querySelectorAll('[data-ico]').forEach(function (img) {
			const key = img.getAttribute('data-ico');
			if (!map[key]) {
				return;
			}
			let c = color;
			if (key === 'reels' || key === 'tagged') {
				c = muted;
			}
			if (key === 'link') {
				c = preview.classList.contains('is-dark') ? '#e0f1ff' : '#00376b';
			}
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

	function renderHighlights() {
		hlPreview.replaceChildren();
		root.querySelectorAll('[data-hl]').forEach(function (row, i) {
			const title = (row.querySelector('[data-hl-title]').value || '').trim();
			const cover = highlightCovers[i];
			if (title === 'Highlight title' && !cover) {
				return;
			}
			const item = document.createElement('div');
			item.className = 'ig-prof-hl';
			const ring = document.createElement('div');
			ring.className = 'ig-prof-hl-ring';
			const inner = document.createElement('div');
			inner.className = 'ig-prof-hl-inner';
			inner.style.background = hlColors[i % hlColors.length];
			if (cover) {
				const img = document.createElement('img');
				img.src = cover;
				img.alt = '';
				inner.appendChild(img);
			} else {
				inner.textContent = (title || 'H').charAt(0).toUpperCase();
			}
			ring.appendChild(inner);
			const cap = document.createElement('span');
			cap.textContent = title || 'Highlight';
			item.appendChild(ring);
			item.appendChild(cap);
			hlPreview.appendChild(item);
		});
		hlPreview.hidden = hlPreview.childElementCount === 0;
	}

	function renderFeed() {
		feed.replaceChildren();
		gridImages.forEach(function (src) {
			const cell = document.createElement('div');
			cell.className = 'ig-prof-feed-cell';
			if (src) {
				const img = document.createElement('img');
				img.src = src;
				img.alt = '';
				cell.appendChild(img);
			}
			feed.appendChild(cell);
		});
	}

	function render() {
		const name = username();
		root.querySelector('[data-out-username]').textContent = name;
		initialsEl.textContent = name.charAt(0).toUpperCase() || 'U';

		if (profileUrl) {
			profileImg.src = profileUrl;
			profileImg.hidden = false;
			initialsEl.hidden = true;
		} else {
			profileImg.removeAttribute('src');
			profileImg.hidden = true;
			initialsEl.hidden = false;
		}

		preview.classList.toggle('is-verified', verifiedBtn.classList.contains('is-on'));
		preview.classList.toggle('is-dark', darkBtn.classList.contains('is-on'));
		preview.classList.toggle('is-light', !darkBtn.classList.contains('is-on'));

		root.querySelector('[data-out-posts]').textContent = postsInput.value || '0';
		root.querySelector('[data-out-followers]').textContent = followersInput.value || '0';
		root.querySelector('[data-out-following]').textContent = followingInput.value || '0';

		const dname = (nameInput.value || '').trim();
		const dnameEl = root.querySelector('[data-out-name]');
		dnameEl.textContent = dname;
		dnameEl.hidden = !dname;

		const cat = (catInput.value || '').trim();
		const catEl = root.querySelector('[data-out-category]');
		catEl.textContent = cat;
		catEl.hidden = !cat;

		const bio = bioInput.value || '';
		const bioEl = root.querySelector('[data-out-bio]');
		bioEl.textContent = bio;
		bioEl.hidden = !bio.trim();

		const link = (linkInput.value || '').trim();
		const linkWrap = root.querySelector('[data-out-link]');
		root.querySelector('[data-out-link-text]').textContent = link;
		linkWrap.hidden = !link;

		renderHighlights();
		renderFeed();
		paintChromeIcons();
	}

	[usernameInput, postsInput, followersInput, followingInput, nameInput, catInput, bioInput, linkInput].forEach(function (el) {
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

	root.querySelector('[data-pick="profile"]').addEventListener('click', function () {
		root.querySelector('[data-upload="profile"]').click();
	});
	root.querySelector('[data-upload="profile"]').addEventListener('change', function () {
		readFile(this, function (url) {
			profileUrl = url;
		});
	});
	root.querySelector('[data-reset="profile"]').addEventListener('click', function () {
		profileUrl = '';
		render();
	});

	root.querySelectorAll('[data-hl]').forEach(function (row, i) {
		row.querySelector('[data-hl-title]').addEventListener('input', render);
		row.querySelector('[data-hl-pick]').addEventListener('click', function () {
			row.querySelector('[data-hl-cover]').click();
		});
		row.querySelector('[data-hl-cover]').addEventListener('change', function () {
			readFile(this, function (url) {
				highlightCovers[i] = url;
			});
		});
		row.querySelector('[data-hl-clear]').addEventListener('click', function () {
			highlightCovers[i] = null;
			row.querySelector('[data-hl-title]').value = 'Highlight title';
			render();
		});
	});

	root.querySelectorAll('[data-grid]').forEach(function (input) {
		const index = Number(input.getAttribute('data-grid'));
		input.addEventListener('change', function () {
			readFile(this, function (url) {
				gridImages[index] = url;
				const img = root.querySelector('[data-grid-img="' + index + '"]');
				if (img) {
					img.src = url;
					img.hidden = false;
					img.parentElement.classList.add('is-filled');
				}
			});
		});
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
				backgroundColor: preview.classList.contains('is-dark') ? '#000000' : '#ffffff'
			});
		}).then(function (dataUrl) {
			const link = document.createElement('a');
			link.download = 'fake-ig-profile-' + Date.now() + '.png';
			link.href = dataUrl;
			link.click();
			finish(true);
		}).catch(function () {
			finish(false);
		});
	});

	render();
})();
