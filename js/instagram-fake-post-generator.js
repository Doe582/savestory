(function () {
	'use strict';

	const root = document.querySelector('[data-ig-fake-post]');
	if (!root) {
		return;
	}

	const preview = root.querySelector('[data-preview]');
	const usernameInput = root.querySelector('[data-field="username"]');
	const locationInput = root.querySelector('[data-field="location"]');
	const likesInput = root.querySelector('[data-field="likes"]');
	const commentsInput = root.querySelector('[data-field="comments"]');
	const captionInput = root.querySelector('[data-field="caption"]');
	const timeInput = root.querySelector('[data-field="timestamp"]');
	const verifiedBtn = root.querySelector('[data-toggle="verified"]');
	const darkBtn = root.querySelector('[data-toggle="dark"]');
	const profileImg = root.querySelector('[data-profile-img]');
	const postImg = root.querySelector('[data-post-img]');
	const initialsEl = root.querySelector('[data-initials]');
	const verifiedEl = root.querySelector('[data-verified]');
	const media = root.querySelector('[data-media]');
	const mediaEmpty = root.querySelector('[data-media-empty]');
	const outUser = root.querySelector('[data-out-username]');
	const outLoc = root.querySelector('[data-out-location]');
	const outLikes = root.querySelector('[data-out-likes]');
	const outCaption = root.querySelector('[data-out-caption]');
	const outComments = root.querySelector('[data-out-comments]');
	const outTime = root.querySelector('[data-out-time]');
	const downloadBtn = root.querySelector('[data-download]');
	const downloadLabel = root.querySelector('[data-download-label]');

	let profileUrl = '';
	let postUrl = '';
	let ratio = '4:5';
	let downloading = false;

	function username() {
		return (usernameInput.value || '').trim() || 'username';
	}

	function iconDataUri(inner) {
		const svg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">' + inner + '</svg>';
		return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
	}

	function paintActionIcons() {
		const color = preview.classList.contains('is-dark') ? '#ffffff' : '#000000';
		const s = 'fill="none" stroke="' + color + '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
		const icons = {
			like: '<path ' + s + ' d="M16.792 3.904A4.989 4.989 0 0 1 21.5 9.122c0 3.072-2.652 4.959-5.197 7.222-2.512 2.243-3.865 3.469-4.303 3.885-.437-.416-1.791-1.642-4.303-3.885C5.152 14.081 2.5 12.194 2.5 9.122a4.989 4.989 0 0 1 4.708-5.218 4.21 4.21 0 0 1 3.675 1.941c.84 1.175.98 1.763 1.12 1.763s.278-.588 1.12-1.763a4.21 4.21 0 0 1 3.675-1.941z"></path>',
			comment: '<path ' + s + ' d="M20.656 17.008a9.993 9.993 0 1 0-3.59 3.615L22 22Z"></path>',
			share: '<path ' + s + ' d="M22 3 9.218 10.083"></path><path ' + s + ' d="m11.698 20.334 10.302-17.333L2 8.667l7.218 1.417 2.48 10.25z"></path>',
			save: '<polygon ' + s + ' points="20 21 12 13.44 4 21 4 3 20 3 20 21"></polygon>'
		};
		root.querySelectorAll('[data-ico]').forEach(function (img) {
			const key = img.getAttribute('data-ico');
			if (icons[key]) {
				img.src = iconDataUri(icons[key]);
			}
		});
	}

	function truncateCaption(text) {
		if (text.length > 125) {
			return { body: text.substring(0, 125), more: true };
		}
		return { body: text, more: false };
	}

	function render() {
		const name = username();
		outUser.textContent = name;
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

		const loc = (locationInput.value || '').trim();
		outLoc.textContent = loc;
		outLoc.hidden = !loc;

		preview.classList.toggle('is-verified', verifiedBtn.classList.contains('is-on'));
		preview.classList.toggle('is-dark', darkBtn.classList.contains('is-on'));
		preview.classList.toggle('is-light', !darkBtn.classList.contains('is-on'));
		paintActionIcons();

		media.classList.toggle('is-square', ratio === '1:1');
		media.classList.toggle('is-portrait', ratio === '4:5');

		if (postUrl) {
			postImg.src = postUrl;
			postImg.hidden = false;
			mediaEmpty.hidden = true;
		} else {
			postImg.removeAttribute('src');
			postImg.hidden = true;
			mediaEmpty.hidden = false;
		}

		const likes = (likesInput.value || '').trim();
		outLikes.textContent = likes ? likes + ' likes' : '';
		outLikes.hidden = !likes;

		const cap = (captionInput.value || '').trim();
		outCaption.replaceChildren();
		if (cap) {
			const shown = truncateCaption(cap);
			const strong = document.createElement('span');
			strong.className = 'ig-fake-caption-user';
			strong.textContent = name + ' ';
			outCaption.appendChild(strong);
			outCaption.appendChild(document.createTextNode(shown.body));
			if (shown.more) {
				outCaption.appendChild(document.createTextNode('… '));
				const more = document.createElement('span');
				more.className = 'ig-fake-more-link';
				more.textContent = 'more';
				outCaption.appendChild(more);
			}
			outCaption.hidden = false;
		} else {
			outCaption.hidden = true;
		}

		const comments = (commentsInput.value || '').trim();
		outComments.textContent = comments ? 'View all ' + comments + ' comments' : '';
		outComments.hidden = !comments;

		const time = (timeInput.value || '').trim();
		outTime.textContent = time;
		outTime.hidden = !time;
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

	function loadImage(src) {
		return new Promise(function (resolve, reject) {
			const img = new Image();
			img.onload = function () {
				resolve(img);
			};
			img.onerror = reject;
			img.src = src;
		});
	}

	function wrapLines(ctx, text, maxWidth) {
		const words = String(text).split(/\s+/);
		const lines = [];
		let line = '';
		words.forEach(function (word) {
			const test = line ? line + ' ' + word : word;
			if (ctx.measureText(test).width > maxWidth && line) {
				lines.push(line);
				line = word;
			} else {
				line = test;
			}
		});
		if (line) {
			lines.push(line);
		}
		return lines;
	}

	function roundRect(ctx, x, y, w, h, r) {
		const radius = Math.min(r, w / 2, h / 2);
		ctx.beginPath();
		ctx.moveTo(x + radius, y);
		ctx.arcTo(x + w, y, x + w, y + h, radius);
		ctx.arcTo(x + w, y + h, x, y + h, radius);
		ctx.arcTo(x, y + h, x, y, radius);
		ctx.arcTo(x, y, x + w, y, radius);
		ctx.closePath();
	}

	function strokeHeart(ctx, x, y, size, color) {
		ctx.save();
		ctx.translate(x, y);
		ctx.scale(size / 24, size / 24);
		ctx.strokeStyle = color;
		ctx.lineWidth = 2;
		ctx.lineJoin = 'round';
		ctx.lineCap = 'round';
		ctx.beginPath();
		ctx.moveTo(12, 21.23);
		ctx.lineTo(4.22, 13.45);
		ctx.bezierCurveTo(-0.7, 8.53, 2.3, 1.5, 8.22, 4.61);
		ctx.lineTo(12, 8.39);
		ctx.lineTo(15.78, 4.61);
		ctx.bezierCurveTo(21.7, 1.5, 24.7, 8.53, 19.78, 13.45);
		ctx.closePath();
		ctx.stroke();
		ctx.restore();
	}

	function exportCanvas() {
		const dark = preview.classList.contains('is-dark');
		const width = 400;
		const mediaH = ratio === '1:1' ? 400 : 500;
		const headerH = 56;
		const pad = 12;
		const name = username();
		const loc = (locationInput.value || '').trim();
		const likes = (likesInput.value || '').trim();
		const comments = (commentsInput.value || '').trim();
		const cap = (captionInput.value || '').trim();
		const time = (timeInput.value || '').trim();
		const verified = verifiedBtn.classList.contains('is-on');
		const muted = dark ? '#A8A8A8' : '#737373';
		const fg = dark ? '#FFFFFF' : '#000000';
		const bg = dark ? '#000000' : '#FFFFFF';
		const mediaBg = dark ? '#121212' : '#F3F4F6';

		const canvasProbe = document.createElement('canvas');
		const probe = canvasProbe.getContext('2d');
		probe.font = '600 14px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
		let captionLines = [];
		if (cap) {
			const shown = truncateCaption(cap);
			const prefix = name + ' ';
			const full = shown.more ? shown.body + '… more' : shown.body;
			captionLines = wrapLines(probe, prefix + full, width - pad * 2);
		}

		let footerH = 16 + 28;
		if (likes) {
			footerH += 20;
		}
		if (captionLines.length) {
			footerH += captionLines.length * 18 + 4;
		}
		if (comments) {
			footerH += 20;
		}
		if (time) {
			footerH += 16;
		}

		const height = headerH + mediaH + footerH;
		const scale = 2;
		const canvas = document.createElement('canvas');
		canvas.width = width * scale;
		canvas.height = height * scale;
		const ctx = canvas.getContext('2d');
		ctx.scale(scale, scale);
		ctx.fillStyle = bg;
		ctx.fillRect(0, 0, width, height);

		function drawHeader(profileImage) {
			const ax = pad;
			const ay = 12;
			const as = 32;
			const g = ctx.createLinearGradient(ax, ay, ax + as, ay + as);
			g.addColorStop(0, '#facc15');
			g.addColorStop(0.5, '#ef4444');
			g.addColorStop(1, '#ec4899');
			ctx.beginPath();
			ctx.arc(ax + as / 2, ay + as / 2, as / 2, 0, Math.PI * 2);
			ctx.fillStyle = g;
			ctx.fill();
			ctx.beginPath();
			ctx.arc(ax + as / 2, ay + as / 2, as / 2 - 2, 0, Math.PI * 2);
			ctx.fillStyle = '#06b6d4';
			ctx.fill();
			if (profileImage) {
				ctx.save();
				ctx.beginPath();
				ctx.arc(ax + as / 2, ay + as / 2, as / 2 - 2, 0, Math.PI * 2);
				ctx.clip();
				ctx.drawImage(profileImage, ax + 2, ay + 2, as - 4, as - 4);
				ctx.restore();
			} else {
				ctx.fillStyle = '#fff';
				ctx.font = '700 13px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
				ctx.textAlign = 'center';
				ctx.textBaseline = 'middle';
				ctx.fillText(name.charAt(0).toUpperCase() || 'U', ax + as / 2, ay + as / 2 + 0.5);
			}

			ctx.textAlign = 'left';
			ctx.textBaseline = 'alphabetic';
			ctx.fillStyle = fg;
			ctx.font = '600 14px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
			const textX = ax + as + 12;
			ctx.fillText(name, textX, loc ? 24 : 32);
			if (verified) {
				const nw = ctx.measureText(name).width;
				ctx.beginPath();
				ctx.arc(textX + nw + 10, loc ? 19 : 27, 6, 0, Math.PI * 2);
				ctx.fillStyle = 'rgb(0, 149, 246)';
				ctx.fill();
				ctx.strokeStyle = '#fff';
				ctx.lineWidth = 1.4;
				ctx.beginPath();
				ctx.moveTo(textX + nw + 7, loc ? 19 : 27);
				ctx.lineTo(textX + nw + 9.2, (loc ? 19 : 27) + 2.4);
				ctx.lineTo(textX + nw + 13.4, (loc ? 19 : 27) - 2.2);
				ctx.stroke();
			}
			if (loc) {
				ctx.fillStyle = muted;
				ctx.font = '400 11px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
				ctx.fillText(loc, textX, 38);
			}

			ctx.fillStyle = fg;
			const dotY = 28;
			const dotStart = width - pad - 18;
			[0, 6, 12].forEach(function (offset) {
				ctx.beginPath();
				ctx.arc(dotStart + offset, dotY, 1.5, 0, Math.PI * 2);
				ctx.fill();
			});
		}

		function drawFooter() {
			const y0 = headerH + mediaH;
			ctx.strokeStyle = fg;
			ctx.lineWidth = 1.8;
			ctx.lineCap = 'round';
			ctx.lineJoin = 'round';
			strokeHeart(ctx, pad, y0 + 10, 24, fg);

			ctx.save();
			ctx.translate(pad + 40, y0 + 10);
			ctx.scale(-1, 1);
			ctx.translate(-24, 0);
			ctx.beginPath();
			ctx.moveTo(21, 11.5);
			ctx.bezierCurveTo(21, 13.8, 20.7, 15.9, 20.1, 17.8);
			ctx.bezierCurveTo(19.3, 20.7, 16.4, 23, 13, 23);
			ctx.bezierCurveTo(11.7, 23, 10.4, 22.7, 9.2, 22.1);
			ctx.lineTo(3, 21);
			ctx.lineTo(4.9, 15.3);
			ctx.bezierCurveTo(4.3, 14.1, 4, 12.8, 4, 11.5);
			ctx.bezierCurveTo(4, 7.4, 7.4, 4, 11.5, 4);
			ctx.bezierCurveTo(16.1, 4, 21, 7.4, 21, 11.5);
			ctx.closePath();
			ctx.stroke();
			ctx.restore();

			ctx.save();
			ctx.translate(pad + 64, y0 + 10);
			ctx.scale(24 / 24, 24 / 24);
			ctx.beginPath();
			ctx.moveTo(22, 3);
			ctx.lineTo(9.218, 10.083);
			ctx.stroke();
			ctx.beginPath();
			ctx.moveTo(11.698, 20.334);
			ctx.lineTo(22, 3.001);
			ctx.lineTo(2, 8.667);
			ctx.lineTo(9.218, 10.084);
			ctx.lineTo(11.698, 20.334);
			ctx.stroke();
			ctx.restore();

			ctx.beginPath();
			ctx.moveTo(width - pad - 18, y0 + 32);
			ctx.lineTo(width - pad - 18, y0 + 12);
			ctx.quadraticCurveTo(width - pad - 18, y0 + 10, width - pad - 16, y0 + 10);
			ctx.lineTo(width - pad - 4, y0 + 10);
			ctx.quadraticCurveTo(width - pad - 2, y0 + 10, width - pad - 2, y0 + 12);
			ctx.lineTo(width - pad - 2, y0 + 32);
			ctx.lineTo(width - pad - 10, y0 + 26);
			ctx.closePath();
			ctx.stroke();

			let y = y0 + 44;
			ctx.textAlign = 'left';
			ctx.textBaseline = 'alphabetic';
			if (likes) {
				ctx.fillStyle = fg;
				ctx.font = '600 14px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
				ctx.fillText(likes + ' likes', pad, y);
				y += 20;
			}
			if (captionLines.length) {
				ctx.font = '400 14px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
				captionLines.forEach(function (line, i) {
					if (i === 0) {
						ctx.font = '600 14px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
						const userW = ctx.measureText(name + ' ').width;
						ctx.fillStyle = fg;
						ctx.fillText(name + ' ', pad, y);
						ctx.font = '400 14px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
						ctx.fillText(line.slice((name + ' ').length), pad + userW, y);
					} else {
						ctx.fillStyle = fg;
						ctx.fillText(line, pad, y);
					}
					y += 18;
				});
				y += 2;
			}
			if (comments) {
				ctx.fillStyle = muted;
				ctx.font = '400 14px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
				ctx.fillText('View all ' + comments + ' comments', pad, y);
				y += 20;
			}
			if (time) {
				ctx.fillStyle = muted;
				ctx.font = '400 10px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
				ctx.fillText(String(time).toUpperCase(), pad, y);
			}
		}

		const jobs = [];
		if (profileUrl) {
			jobs.push(loadImage(profileUrl).catch(function () {
				return null;
			}));
		} else {
			jobs.push(Promise.resolve(null));
		}
		if (postUrl) {
			jobs.push(loadImage(postUrl).catch(function () {
				return null;
			}));
		} else {
			jobs.push(Promise.resolve(null));
		}

		return Promise.all(jobs).then(function (images) {
			drawHeader(images[0]);
			ctx.fillStyle = mediaBg;
			ctx.fillRect(0, headerH, width, mediaH);
			if (images[1]) {
				const img = images[1];
				const iw = img.naturalWidth || img.width;
				const ih = img.naturalHeight || img.height;
				const scaleCover = Math.max(width / iw, mediaH / ih);
				const dw = iw * scaleCover;
				const dh = ih * scaleCover;
				ctx.drawImage(img, (width - dw) / 2, headerH + (mediaH - dh) / 2, dw, dh);
			} else {
				ctx.fillStyle = muted;
				ctx.font = '500 12px -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
				ctx.textAlign = 'center';
				ctx.textBaseline = 'middle';
				ctx.fillText('Upload your post image', width / 2, headerH + mediaH / 2);
			}
			drawFooter();
			return canvas.toDataURL('image/png');
		});
	}

	[usernameInput, locationInput, likesInput, commentsInput, captionInput, timeInput].forEach(function (el) {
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

	root.querySelectorAll('[data-ratio]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			ratio = btn.getAttribute('data-ratio') || '4:5';
			root.querySelectorAll('[data-ratio]').forEach(function (other) {
				const active = other === btn;
				other.classList.toggle('is-on', active);
				other.setAttribute('aria-pressed', String(active));
			});
			render();
		});
	});

	root.querySelectorAll('[data-pick]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			const key = btn.getAttribute('data-pick');
			const input = root.querySelector('[data-upload="' + key + '"]');
			if (input) {
				input.click();
			}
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

		function freezePreviewSvgs() {
			preview.querySelectorAll('svg').forEach(function (svg) {
				const cs = window.getComputedStyle(svg);
				const w = Math.max(1, Math.round(parseFloat(cs.width) || Number(svg.getAttribute('width')) || 24));
				const h = Math.max(1, Math.round(parseFloat(cs.height) || Number(svg.getAttribute('height')) || 24));
				svg.setAttribute('width', String(w));
				svg.setAttribute('height', String(h));
				svg.style.width = w + 'px';
				svg.style.height = h + 'px';
				svg.style.maxWidth = w + 'px';
				svg.style.flexShrink = '0';
				const color = cs.color;
				if (String(svg.getAttribute('fill') || '').toLowerCase() === 'currentcolor') {
					svg.setAttribute('fill', color);
				}
				svg.querySelectorAll('*').forEach(function (el) {
					if (el.getAttribute('stroke') === 'currentColor') {
						el.setAttribute('stroke', color);
					}
					if (el.getAttribute('fill') === 'currentColor') {
						el.setAttribute('fill', color);
					}
				});
			});
		}

		function waitPreviewImages() {
			const imgs = Array.prototype.slice.call(preview.querySelectorAll('img')).filter(function (img) {
				return img.src && !img.hidden;
			});
			return Promise.all(imgs.map(function (img) {
				if (img.complete) {
					return Promise.resolve();
				}
				return new Promise(function (resolve) {
					img.onload = resolve;
					img.onerror = resolve;
				});
			}));
		}

		function capturePreview() {
			freezePreviewSvgs();
			const lib = window.htmlToImage;
			return waitPreviewImages().then(function () {
				if (lib && typeof lib.toPng === 'function') {
					return lib.toPng(preview, {
						pixelRatio: 2,
						skipFonts: true,
						cacheBust: true,
						backgroundColor: preview.classList.contains('is-dark') ? '#000000' : '#ffffff'
					});
				}
				return exportCanvas();
			});
		}

		capturePreview().then(function (dataUrl) {
			const link = document.createElement('a');
			link.download = 'fake-ig-post-' + Date.now() + '.png';
			link.href = dataUrl;
			link.click();
			finish(true);
		}).catch(function () {
			finish(false);
		});
	});

	render();
})();
