(function () {
	'use strict';

	const root = document.querySelector('[data-ig-preview]');
	if (!root) {
		return;
	}

	const caption = root.querySelector('[data-caption]');
	const thumbs = root.querySelector('[data-thumbs]');
	const filesBox = root.querySelector('[data-files]');
	const drop = root.querySelector('[data-drop]');
	const upload = root.querySelector('[data-upload]');
	let contentType = 'Post';
	let viewMode = 'Mobile';
	let postSize = '4:5';
	let media = [];
	let carouselIndex = 0;

	function aspect() {
		return { '4:5': '4 / 5', '1:1': '1 / 1', '1.91:1': '1.91 / 1', '9:16': '9 / 16' }[postSize] || '4 / 5';
	}

	function current() {
		return media[carouselIndex] || media[0] || null;
	}

	function fillMedia(el, item) {
		el.innerHTML = '';
		if (!item) {
			el.innerHTML = '<span class="ig-prev-empty">' + (el.hasAttribute('data-grid-main') ? 'No media' : 'No media uploaded') + '</span>';
			return;
		}
		if (item.type === 'video') {
			const v = document.createElement('video');
			v.src = item.dataUrl;
			v.autoplay = true;
			v.loop = true;
			v.muted = true;
			v.playsInline = true;
			el.appendChild(v);
		} else {
			const img = document.createElement('img');
			img.src = item.dataUrl;
			img.alt = '';
			el.appendChild(img);
		}
		if (contentType === 'Carousel' && media.length > 1 && el === root.querySelector('[data-feed-media]')) {
			const badge = document.createElement('div');
			badge.className = 'ig-prev-cbadge';
			badge.textContent = (carouselIndex + 1) + '/' + media.length;
			el.appendChild(badge);
			if (carouselIndex > 0) {
				const prev = document.createElement('button');
				prev.type = 'button';
				prev.className = 'ig-prev-nav is-left';
				prev.setAttribute('aria-label', 'Previous slide');
				prev.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 18 9 12 15 6"></polyline></svg>';
				prev.addEventListener('click', function () {
					carouselIndex -= 1;
					paint();
				});
				el.appendChild(prev);
			}
			if (carouselIndex < media.length - 1) {
				const next = document.createElement('button');
				next.type = 'button';
				next.className = 'ig-prev-nav is-right';
				next.setAttribute('aria-label', 'Next slide');
				next.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 18 15 12 9 6"></polyline></svg>';
				next.addEventListener('click', function () {
					carouselIndex += 1;
					paint();
				});
				el.appendChild(next);
			}
		}
	}

	function paintThumbs() {
		filesBox.hidden = media.length === 0;
		thumbs.innerHTML = '';
		media.forEach(function (item, index) {
			const card = document.createElement('div');
			card.className = 'ig-prev-thumb';
			const mediaEl = document.createElement(item.type === 'video' ? 'video' : 'img');
			mediaEl.src = item.dataUrl;
			card.appendChild(mediaEl);
			const name = document.createElement('div');
			name.className = 'ig-prev-thumb-name';
			name.textContent = item.name;
			card.appendChild(name);
			const meta = document.createElement('div');
			meta.className = 'ig-prev-thumb-meta';
			meta.textContent = item.type + ' · ' + item.sizeStr;
			card.appendChild(meta);
			const row = document.createElement('div');
			row.className = 'ig-prev-thumb-row';
			if (contentType === 'Carousel') {
				const left = document.createElement('button');
				left.type = 'button';
				left.textContent = '‹';
				left.disabled = index === 0;
				left.addEventListener('click', function () {
					if (index === 0) {
						return;
					}
					const t = media[index - 1];
					media[index - 1] = media[index];
					media[index] = t;
					paint();
				});
				const right = document.createElement('button');
				right.type = 'button';
				right.textContent = '›';
				right.disabled = index === media.length - 1;
				right.addEventListener('click', function () {
					if (index === media.length - 1) {
						return;
					}
					const t = media[index + 1];
					media[index + 1] = media[index];
					media[index] = t;
					paint();
				});
				row.appendChild(left);
				row.appendChild(right);
			}
			const del = document.createElement('button');
			del.type = 'button';
			del.className = 'is-danger';
			del.textContent = '×';
			del.addEventListener('click', function () {
				media.splice(index, 1);
				if (carouselIndex >= media.length) {
					carouselIndex = Math.max(0, media.length - 1);
				}
				paint();
			});
			row.appendChild(del);
			card.appendChild(row);
			thumbs.appendChild(card);
		});
	}

	function paint() {
		const cap = caption.value || 'Add a caption to see how it looks here.';
		root.querySelector('[data-cap-count]').textContent = caption.value.length + ' / 2,200';
		root.querySelector('[data-drop-title]').textContent = contentType === 'Carousel' ? 'Drop up to 10 images or videos' : 'Drop an image or video here';
		upload.multiple = contentType === 'Carousel';
		root.dataset.focus = viewMode.toLowerCase();
		root.querySelectorAll('[data-type]').forEach(function (btn) {
			btn.classList.toggle('is-on', btn.getAttribute('data-type') === contentType);
		});
		root.querySelectorAll('[data-view]').forEach(function (btn) {
			btn.classList.toggle('is-on', btn.getAttribute('data-view') === viewMode);
		});
		root.querySelectorAll('[data-size]').forEach(function (btn) {
			const size = btn.getAttribute('data-size');
			btn.classList.toggle('is-on', size === postSize);
			btn.disabled = contentType === 'Reel' && size !== '9:16';
		});
		const viewLabel = viewMode === 'Mobile'
			? 'Mobile ' + contentType.toLowerCase() + ' · ' + postSize
			: (viewMode === 'Desktop' ? 'Desktop ' + contentType.toLowerCase() : 'Profile grid');
		root.querySelector('[data-view-label]').textContent = viewLabel;
		root.querySelector('[data-mobile]').classList.toggle('is-hidden', viewMode !== 'Mobile');
		root.querySelector('[data-desktop]').classList.toggle('is-hidden', viewMode !== 'Desktop');
		root.querySelector('[data-grid]').classList.toggle('is-hidden', viewMode !== 'Grid');
		root.querySelector('[data-reel]').hidden = contentType !== 'Reel';
		root.querySelector('[data-feed]').hidden = contentType === 'Reel';
		root.querySelector('[data-feed-media]').style.aspectRatio = aspect();
		root.querySelector('[data-feed-cap]').textContent = cap;
		root.querySelector('[data-reel-cap]').textContent = cap;
		root.querySelector('[data-desk-cap]').textContent = cap;
		fillMedia(root.querySelector('[data-feed-media]'), current());
		fillMedia(root.querySelector('[data-reel-media]'), media[0]);
		fillMedia(root.querySelector('[data-desk-media]'), current());
		fillMedia(root.querySelector('[data-grid-main]'), media[0]);
		const dots = root.querySelector('[data-dots]');
		dots.innerHTML = '';
		if (contentType === 'Carousel' && media.length > 1) {
			media.forEach(function (_, i) {
				const d = document.createElement('i');
				if (i === carouselIndex) {
					d.className = 'is-on';
				}
				dots.appendChild(d);
			});
		}
		const hint = contentType === 'Carousel' && media.length
			? 'Carousel · item ' + (carouselIndex + 1) + ' of ' + media.length
			: (media.length ? contentType + ' · item 1 of 1' : '');
		root.querySelector('[data-item-label]').textContent = hint;
		paintThumbs();
	}

	function addFiles(fileList) {
		let files = Array.prototype.slice.call(fileList || []);
		const max = contentType === 'Carousel' ? 10 : 1;
		if (contentType !== 'Carousel') {
			media = [];
			files = files.slice(0, 1);
		} else {
			files = files.slice(0, max - media.length);
		}
		files.forEach(function (file) {
			const reader = new FileReader();
			reader.onload = function () {
				media.push({
					id: 'm-' + Date.now() + Math.random(),
					type: file.type.startsWith('video/') ? 'video' : 'image',
					dataUrl: reader.result,
					name: file.name,
					sizeStr: (file.size / (1024 * 1024)).toFixed(1) + ' MB'
				});
				paint();
				if (window.bfTrackSuccess) {
					window.bfTrackSuccess('instagram-post-preview', 'prev_' + file.name + '_' + file.size);
				}
			};
			reader.readAsDataURL(file);
		});
		upload.value = '';
	}

	root.querySelectorAll('[data-type]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			contentType = btn.getAttribute('data-type');
			if (contentType === 'Reel') {
				postSize = '9:16';
			} else if (postSize === '9:16') {
				postSize = '4:5';
			}
			if (contentType !== 'Carousel' && media.length > 1) {
				media = [media[0]];
				carouselIndex = 0;
			}
			paint();
		});
	});
	root.querySelectorAll('[data-view]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			viewMode = btn.getAttribute('data-view');
			paint();
		});
	});
	root.querySelectorAll('[data-size]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			if (btn.disabled) {
				return;
			}
			postSize = btn.getAttribute('data-size');
			paint();
		});
	});
	caption.addEventListener('input', paint);
	root.querySelector('[data-pick]').addEventListener('click', function () {
		upload.click();
	});
	upload.addEventListener('change', function () {
		addFiles(upload.files);
	});
	['dragover', 'dragleave', 'drop'].forEach(function (ev) {
		drop.addEventListener(ev, function (e) {
			e.preventDefault();
			drop.classList.toggle('is-drag', ev !== 'dragleave' && ev !== 'drop');
			if (ev === 'drop') {
				addFiles(e.dataTransfer.files);
			}
		});
	});
	root.querySelector('[data-clear]').addEventListener('click', function () {
		media = [];
		carouselIndex = 0;
		paint();
	});
	paint();
})();
