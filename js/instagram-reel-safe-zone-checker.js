(function () {
	'use strict';

	const root = document.querySelector('[data-ig-safezone]');
	if (!root) {
		return;
	}

	const drop = root.querySelector('[data-drop]');
	const pickBtn = root.querySelector('[data-pick]');
	const sampleBtn = root.querySelector('[data-sample]');
	const fileInput = root.querySelector('[data-upload]');
	const editor = root.querySelector('[data-editor]');
	const changeBtn = root.querySelector('[data-change]');
	const videoEl = root.querySelector('[data-video]');
	const imgEl = root.querySelector('[data-img]');
	const stage = root.querySelector('[data-stage]');
	const guidesEl = root.querySelector('[data-guides]');
	const uiEl = root.querySelector('[data-ui]');
	const gridBox = root.querySelector('[data-grid-box]');
	const toggleUI = root.querySelector('[data-toggle="ui"]');
	const toggleGuides = root.querySelector('[data-toggle="guides"]');
	const toggleGrid = root.querySelector('[data-toggle="grid"]');
	const downloadBtn = root.querySelector('[data-download]');
	const downloadLabel = root.querySelector('[data-download-label]');
	const playBtn = root.querySelector('[data-play]');
	const errorEl = root.querySelector('[data-error]');

	let mediaUrl = '';
	let downloading = false;
	let isVideo = false;

	function hide(el, on) {
		if (!el) {
			return;
		}
		el.classList.toggle('is-hidden', on);
		el.hidden = on;
	}

	function showError(msg) {
		if (!errorEl) {
			return;
		}
		errorEl.textContent = msg || '';
		hide(errorEl, !msg);
	}

	function revokeUrl() {
		if (mediaUrl) {
			URL.revokeObjectURL(mediaUrl);
			mediaUrl = '';
		}
	}

	function lib() {
		return window.htmlToImage || window.htmltoimage || null;
	}

	function showEditor() {
		hide(drop, true);
		hide(editor, false);
		showError('');
	}

	function setVideoPlaying(on) {
		if (!playBtn) {
			return;
		}
		playBtn.classList.toggle('is-on', isVideo);
		playBtn.setAttribute('aria-label', on ? 'Pause video' : 'Play video');
		playBtn.innerHTML = on
			? '<svg viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"></rect><rect x="14" y="5" width="4" height="14" rx="1"></rect></svg>'
			: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"></path></svg>';
	}

	function handleFile(file) {
		if (!file) {
			return;
		}
		const video = file.type.indexOf('video/') === 0;
		const image = file.type.indexOf('image/') === 0;
		if (!video && !image) {
			showError('Please upload an MP4, MOV, WebM, PNG, JPG, or WebP file.');
			return;
		}

		revokeUrl();
		mediaUrl = URL.createObjectURL(file);
		isVideo = video;

		if (video) {
			hide(imgEl, true);
			hide(videoEl, false);
			imgEl.removeAttribute('src');
			videoEl.src = mediaUrl;
			videoEl.muted = true;
			videoEl.loop = true;
			videoEl.playsInline = true;
			videoEl.play().then(function () {
				setVideoPlaying(true);
			}).catch(function () {
				setVideoPlaying(false);
			});
		} else {
			videoEl.pause();
			videoEl.removeAttribute('src');
			hide(videoEl, true);
			hide(imgEl, false);
			imgEl.src = mediaUrl;
			setVideoPlaying(false);
			if (playBtn) {
				playBtn.classList.remove('is-on');
			}
		}
		showEditor();
	}

	function loadSample() {
		const sampleCanvas = document.createElement('canvas');
		sampleCanvas.width = 1080;
		sampleCanvas.height = 1920;
		const ctx = sampleCanvas.getContext('2d');
		const grad = ctx.createLinearGradient(0, 0, 1080, 1920);
		grad.addColorStop(0, '#0e7490');
		grad.addColorStop(0.55, '#2563eb');
		grad.addColorStop(1, '#06b6d4');
		ctx.fillStyle = grad;
		ctx.fillRect(0, 0, 1080, 1920);

		ctx.fillStyle = '#ffffff';
		ctx.font = 'bold 64px Manrope, sans-serif';
		ctx.textAlign = 'center';
		ctx.fillText('3 Secrets to 10x Your Reels', 540, 850);

		ctx.fillStyle = '#ecfeff';
		ctx.font = '500 42px Public Sans, sans-serif';
		ctx.fillText('Keep text inside the safe zone', 540, 960);

		sampleCanvas.toBlob(function (blob) {
			if (!blob) {
				return;
			}
			revokeUrl();
			isVideo = false;
			mediaUrl = URL.createObjectURL(blob);
			videoEl.pause();
			videoEl.removeAttribute('src');
			hide(videoEl, true);
			hide(imgEl, false);
			imgEl.src = mediaUrl;
			if (playBtn) {
				playBtn.classList.remove('is-on');
			}
			showEditor();
		}, 'image/png');
	}

	function resetToDrop() {
		hide(editor, true);
		hide(drop, false);
		videoEl.pause();
		videoEl.removeAttribute('src');
		imgEl.removeAttribute('src');
		revokeUrl();
		fileInput.value = '';
		isVideo = false;
		if (playBtn) {
			playBtn.classList.remove('is-on');
		}
		showError('');
	}

	function applyToggles() {
		if (uiEl) {
			uiEl.style.display = toggleUI && toggleUI.checked ? 'flex' : 'none';
		}
		if (guidesEl) {
			guidesEl.style.display = toggleGuides && toggleGuides.checked ? 'block' : 'none';
		}
		if (gridBox) {
			gridBox.style.display = toggleGrid && toggleGrid.checked ? 'flex' : 'none';
		}
	}

	function drawCover(ctx, media, w, h) {
		const mw = media.videoWidth || media.naturalWidth || w;
		const mh = media.videoHeight || media.naturalHeight || h;
		if (!mw || !mh) {
			return;
		}
		const scale = Math.max(w / mw, h / mh);
		const dw = mw * scale;
		const dh = mh * scale;
		ctx.drawImage(media, (w - dw) / 2, (h - dh) / 2, dw, dh);
	}

	function canvasFallback() {
		const w = stage.offsetWidth;
		const h = stage.offsetHeight;
		const scale = 2;
		const canvas = document.createElement('canvas');
		canvas.width = w * scale;
		canvas.height = h * scale;
		const ctx = canvas.getContext('2d');
		ctx.scale(scale, scale);
		ctx.fillStyle = '#000000';
		ctx.fillRect(0, 0, w, h);
		const media = isVideo ? videoEl : imgEl;
		if (media && !media.classList.contains('is-hidden')) {
			drawCover(ctx, media, w, h);
		}
		return canvas.toDataURL('image/png');
	}

	function captureStage() {
		const api = lib();
		if (!api || typeof api.toPng !== 'function') {
			return Promise.resolve(canvasFallback());
		}
		return api.toPng(stage, {
			pixelRatio: 2,
			cacheBust: true,
			skipFonts: true,
			backgroundColor: '#000000'
		}).catch(function () {
			return canvasFallback();
		});
	}

	function triggerDownload(dataUrl) {
		const a = document.createElement('a');
		a.href = dataUrl;
		a.download = 'instagram-reel-safezone-check.png';
		document.body.appendChild(a);
		a.click();
		document.body.removeChild(a);
	}

	pickBtn.addEventListener('click', function (e) {
		e.stopPropagation();
		fileInput.click();
	});
	if (sampleBtn) {
		sampleBtn.addEventListener('click', function (e) {
			e.stopPropagation();
			loadSample();
		});
	}
	drop.addEventListener('click', function (e) {
		if (e.target.closest('[data-pick], [data-sample]')) {
			return;
		}
		fileInput.click();
	});
	fileInput.addEventListener('change', function (e) {
		if (e.target.files && e.target.files[0]) {
			handleFile(e.target.files[0]);
		}
	});

	drop.addEventListener('dragover', function (e) {
		e.preventDefault();
		drop.classList.add('is-drag');
	});
	drop.addEventListener('dragleave', function () {
		drop.classList.remove('is-drag');
	});
	drop.addEventListener('drop', function (e) {
		e.preventDefault();
		drop.classList.remove('is-drag');
		if (e.dataTransfer.files && e.dataTransfer.files[0]) {
			handleFile(e.dataTransfer.files[0]);
		}
	});

	changeBtn.addEventListener('click', resetToDrop);

	if (toggleUI) {
		toggleUI.addEventListener('change', applyToggles);
	}
	if (toggleGuides) {
		toggleGuides.addEventListener('change', applyToggles);
	}
	if (toggleGrid) {
		toggleGrid.addEventListener('change', applyToggles);
	}

	if (playBtn) {
		playBtn.addEventListener('click', function (e) {
			e.stopPropagation();
			if (!isVideo) {
				return;
			}
			if (videoEl.paused) {
				videoEl.play().then(function () {
					setVideoPlaying(true);
				}).catch(function () {});
			} else {
				videoEl.pause();
				setVideoPlaying(false);
			}
		});
	}

	downloadBtn.addEventListener('click', function () {
		if (downloading) {
			return;
		}
		downloading = true;
		downloadBtn.disabled = true;
		if (downloadLabel) {
			downloadLabel.textContent = 'Generating…';
		}
		stage.classList.add('is-capturing');
		const wasPlaying = isVideo && !videoEl.paused;
		if (wasPlaying) {
			videoEl.pause();
		}

		captureStage().then(function (dataUrl) {
			if (!dataUrl) {
				throw new Error('empty');
			}
			triggerDownload(dataUrl);
		}).catch(function () {
			showError('Could not generate the snapshot. Try an image file instead.');
		}).finally(function () {
			stage.classList.remove('is-capturing');
			if (wasPlaying) {
				videoEl.play().catch(function () {});
				setVideoPlaying(true);
			}
			downloading = false;
			downloadBtn.disabled = false;
			if (downloadLabel) {
				downloadLabel.textContent = 'Download Safe Zone Snapshot';
			}
		});
	});
})();
