(function () {
	'use strict';

	const root = document.querySelector('[data-ig-resizer]');
	if (!root) return;

	const drop = root.querySelector('[data-drop]');
	const pickBtn = root.querySelector('[data-pick]');
	const fileInput = root.querySelector('[data-upload]');
	const editor = root.querySelector('[data-editor]');
	const changeBtn = root.querySelector('[data-change]');
	const errorEl = root.querySelector('[data-error]');
	const editorErrorEl = root.querySelector('[data-error-editor]');
	const srcVideo = root.querySelector('[data-src-video]');
	const canvas = root.querySelector('[data-canvas]');
	const ctx = canvas.getContext('2d', { alpha: false });
	const canvasBox = root.querySelector('[data-canvas-box]');
	const ratioLbl = root.querySelector('[data-ratio-lbl]');
	const dimLbl = root.querySelector('[data-dim-lbl]');
	const ratioBtns = root.querySelectorAll('[data-ratios] button');
	const modeBtns = root.querySelectorAll('[data-modes] button');
	const colorRow = root.querySelector('[data-color-row]');
	const colorBtns = root.querySelectorAll('[data-bg]');
	const playToggle = root.querySelector('[data-play-toggle]');
	const iconPlay = root.querySelector('[data-icon-play]');
	const iconPause = root.querySelector('[data-icon-pause]');
	const progress = root.querySelector('[data-progress]');
	const progressFill = root.querySelector('[data-progress-fill]');
	const timeLbl = root.querySelector('[data-time-lbl]');
	const exportBtn = root.querySelector('[data-export]');
	const exportLbl = root.querySelector('[data-export-lbl]');

	let objectUrl = '';
	let targetWidth = 1080;
	let targetHeight = 1920;
	let currentRatio = '9:16';
	let currentMode = 'blur';
	let bgColor = '#000000';
	let originalFileName = 'instagram-reel';
	let isExporting = false;
	let isPlaying = false;
	let animationFrameId = 0;
	let duration = 0;

	function showError(msg, where) {
		const el = where === 'editor' ? editorErrorEl : errorEl;
		const other = where === 'editor' ? errorEl : editorErrorEl;
		if (other) {
			other.textContent = '';
			other.classList.add('is-hidden');
		}
		if (!el) return;
		if (!msg) {
			el.textContent = '';
			el.classList.add('is-hidden');
			return;
		}
		el.textContent = msg;
		el.classList.remove('is-hidden');
	}

	function formatTime(sec) {
		const safe = Math.max(0, sec || 0);
		const m = Math.floor(safe / 60);
		const s = Math.floor(safe % 60);
		return m + ':' + String(s).padStart(2, '0');
	}

	function updatePlayUi() {
		if (iconPlay) iconPlay.classList.toggle('is-hidden', isPlaying);
		if (iconPause) iconPause.classList.toggle('is-hidden', !isPlaying);
		if (playToggle) playToggle.setAttribute('aria-label', isPlaying ? 'Pause' : 'Play');
	}

	function updateProgress() {
		const cur = srcVideo.currentTime || 0;
		const dur = duration || srcVideo.duration || 0;
		const pct = dur > 0 ? Math.max(0, Math.min(100, (cur / dur) * 100)) : 0;
		if (progressFill) progressFill.style.width = pct + '%';
		if (timeLbl) timeLbl.textContent = formatTime(cur) + ' / ' + formatTime(dur);
	}

	function sizeCanvasDisplay() {
		const maxH = 380;
		const maxW = (canvasBox && canvasBox.clientWidth ? canvasBox.clientWidth : 480) - 36;
		const scale = Math.min(maxW / targetWidth, maxH / targetHeight, 1);
		canvas.style.width = Math.round(targetWidth * scale) + 'px';
		canvas.style.height = Math.round(targetHeight * scale) + 'px';
	}

	function updateCanvasDimensions() {
		canvas.width = targetWidth;
		canvas.height = targetHeight;
		sizeCanvasDisplay();
	}

	function drawFrame() {
		if (!srcVideo.videoWidth) return;
		const vw = srcVideo.videoWidth;
		const vh = srcVideo.videoHeight;
		const cw = canvas.width;
		const ch = canvas.height;
		ctx.clearRect(0, 0, cw, ch);

		if (currentMode === 'blur') {
			ctx.save();
			ctx.filter = 'blur(28px) brightness(0.72)';
			const bgScale = Math.max(cw / vw, ch / vh) * 1.15;
			const bgW = vw * bgScale;
			const bgH = vh * bgScale;
			ctx.drawImage(srcVideo, (cw - bgW) / 2, (ch - bgH) / 2, bgW, bgH);
			ctx.restore();
			const fgScale = Math.min(cw / vw, ch / vh);
			const fgW = vw * fgScale;
			const fgH = vh * fgScale;
			ctx.drawImage(srcVideo, (cw - fgW) / 2, (ch - fgH) / 2, fgW, fgH);
			return;
		}

		if (currentMode === 'crop') {
			const scale = Math.max(cw / vw, ch / vh);
			const w = vw * scale;
			const h = vh * scale;
			ctx.drawImage(srcVideo, (cw - w) / 2, (ch - h) / 2, w, h);
			return;
		}

		ctx.fillStyle = bgColor;
		ctx.fillRect(0, 0, cw, ch);
		const scale = Math.min(cw / vw, ch / vh);
		const w = vw * scale;
		const h = vh * scale;
		ctx.drawImage(srcVideo, (cw - w) / 2, (ch - h) / 2, w, h);
	}

	function renderLoop() {
		drawFrame();
		if (!isExporting) updateProgress();
		if (!isExporting) animationFrameId = requestAnimationFrame(renderLoop);
	}

	function stopLoop() {
		if (animationFrameId) {
			cancelAnimationFrame(animationFrameId);
			animationFrameId = 0;
		}
	}

	function playPreview() {
		srcVideo.muted = true;
		srcVideo.loop = true;
		srcVideo.play().then(function () {
			isPlaying = true;
			updatePlayUi();
		}).catch(function () {
			isPlaying = false;
			updatePlayUi();
		});
	}

	function pausePreview() {
		srcVideo.pause();
		isPlaying = false;
		updatePlayUi();
	}

	function pickMime() {
		const types = ['video/webm;codecs=vp9,opus', 'video/webm;codecs=vp8,opus', 'video/webm;codecs=vp9', 'video/webm'];
		if (typeof MediaRecorder === 'undefined') return '';
		for (let i = 0; i < types.length; i++) {
			if (MediaRecorder.isTypeSupported(types[i])) return types[i];
		}
		return '';
	}

	function downloadBlob(blob, filename) {
		const a = document.createElement('a');
		a.href = URL.createObjectURL(blob);
		a.download = filename;
		document.body.appendChild(a);
		a.click();
		document.body.removeChild(a);
		setTimeout(function () { URL.revokeObjectURL(a.href); }, 2000);
	}

	function handleFile(file) {
		if (!file) return;
		if (!file.type || file.type.indexOf('video') !== 0) {
			showError('Please choose a video file (MP4, MOV, or WebM).');
			return;
		}
		if (file.size > 250 * 1024 * 1024) {
			showError('Please choose a video under 250 MB.');
			return;
		}
		showError('');
		showError('', 'editor');
		originalFileName = file.name.replace(/\.[^/.]+$/, '') || 'instagram-reel';
		if (objectUrl) URL.revokeObjectURL(objectUrl);
		objectUrl = URL.createObjectURL(file);
		pausePreview();
		srcVideo.src = objectUrl;
		srcVideo.load();
	}

	srcVideo.addEventListener('loadedmetadata', function () {
		duration = isFinite(srcVideo.duration) && srcVideo.duration > 0 ? srcVideo.duration : 1;
		drop.classList.add('is-hidden');
		drop.hidden = true;
		editor.classList.remove('is-hidden');
		editor.hidden = false;
		updateCanvasDimensions();
		updateProgress();
		stopLoop();
		renderLoop();
		playPreview();
	});

	srcVideo.addEventListener('error', function () {
		showError('Could not load this video. Try another MP4 or WebM file.');
	});

	if (pickBtn) pickBtn.addEventListener('click', function () { fileInput.click(); });
	if (drop) {
		drop.addEventListener('click', function (e) {
			if (e.target.closest('button') || e.target.closest('input')) return;
			fileInput.click();
		});
	}
	fileInput.addEventListener('change', function (e) {
		if (e.target.files && e.target.files[0]) handleFile(e.target.files[0]);
	});
	drop.addEventListener('dragover', function (e) {
		e.preventDefault();
		drop.classList.add('is-dragover');
	});
	drop.addEventListener('dragleave', function () { drop.classList.remove('is-dragover'); });
	drop.addEventListener('drop', function (e) {
		e.preventDefault();
		drop.classList.remove('is-dragover');
		if (e.dataTransfer.files && e.dataTransfer.files[0]) handleFile(e.dataTransfer.files[0]);
	});

	changeBtn.addEventListener('click', function () {
		pausePreview();
		isExporting = false;
		stopLoop();
		srcVideo.removeAttribute('src');
		srcVideo.load();
		if (objectUrl) {
			URL.revokeObjectURL(objectUrl);
			objectUrl = '';
		}
		editor.classList.add('is-hidden');
		editor.hidden = true;
		drop.classList.remove('is-hidden');
		drop.hidden = false;
		fileInput.value = '';
		showError('', 'editor');
	});

	playToggle.addEventListener('click', function () {
		if (isExporting) return;
		if (isPlaying) pausePreview();
		else playPreview();
	});

	progress.addEventListener('pointerdown', function (e) {
		if (isExporting || !duration) return;
		const rect = progress.getBoundingClientRect();
		const pct = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
		srcVideo.currentTime = pct * duration;
		drawFrame();
		updateProgress();
	});

	ratioBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			ratioBtns.forEach(function (b) { b.classList.remove('is-on'); });
			btn.classList.add('is-on');
			currentRatio = btn.dataset.ratio;
			targetWidth = parseInt(btn.dataset.width, 10);
			targetHeight = parseInt(btn.dataset.height, 10);
			ratioLbl.textContent = currentRatio;
			dimLbl.textContent = targetWidth + ' × ' + targetHeight + ' px';
			updateCanvasDimensions();
			drawFrame();
		});
	});

	modeBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			modeBtns.forEach(function (b) { b.classList.remove('is-on'); });
			btn.classList.add('is-on');
			currentMode = btn.dataset.mode;
			if (currentMode === 'fit-color') colorRow.classList.remove('is-hidden');
			else colorRow.classList.add('is-hidden');
			drawFrame();
		});
	});

	colorBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			colorBtns.forEach(function (b) { b.classList.remove('is-on'); });
			btn.classList.add('is-on');
			bgColor = btn.dataset.bg;
			drawFrame();
		});
	});

	window.addEventListener('resize', function () {
		if (!editor.classList.contains('is-hidden')) sizeCanvasDisplay();
	});

	exportBtn.addEventListener('click', function () {
		if (isExporting || !srcVideo.videoWidth) return;
		if (typeof MediaRecorder === 'undefined') {
			showError('This browser cannot export video. Try Chrome or Edge.', 'editor');
			return;
		}
		isExporting = true;
		exportBtn.disabled = true;
		showError('', 'editor');
		exportLbl.textContent = 'Rendering resized video...';
		stopLoop();
		srcVideo.loop = false;
		srcVideo.pause();
		isPlaying = false;
		updatePlayUi();

		const mime = pickMime();
		const stream = canvas.captureStream(30);
		srcVideo.muted = false;
		if (typeof srcVideo.captureStream === 'function') {
			try {
				const audioTracks = srcVideo.captureStream().getAudioTracks();
				audioTracks.forEach(function (track) { stream.addTrack(track); });
			} catch (e) {}
		}

		let recorder;
		try {
			recorder = mime ? new MediaRecorder(stream, { mimeType: mime, videoBitsPerSecond: 8e6 }) : new MediaRecorder(stream);
		} catch (err) {
			recorder = new MediaRecorder(stream);
		}

		const chunks = [];
		recorder.ondataavailable = function (e) {
			if (e.data && e.data.size) chunks.push(e.data);
		};
		recorder.onerror = function () {
			isExporting = false;
			exportBtn.disabled = false;
			exportLbl.textContent = 'Download Resized Video';
			srcVideo.muted = true;
			srcVideo.loop = true;
			showError('Could not export this video. Try Chrome or a shorter clip.', 'editor');
			renderLoop();
		};
		recorder.onstop = function () {
			srcVideo.muted = true;
			srcVideo.loop = true;
			if (chunks.length) {
				downloadBlob(new Blob(chunks, { type: 'video/webm' }), originalFileName + '-resized-' + currentRatio.replace(':', 'x') + '.webm');
			} else {
				showError('Export produced an empty file. Try another clip.', 'editor');
			}
			isExporting = false;
			exportLbl.textContent = 'Download Resized Video';
			exportBtn.disabled = false;
			renderLoop();
		};

		const startRec = function () {
			recorder.start(100);
			srcVideo.play().then(function () {
				const watch = function () {
					if (!isExporting) return;
					drawFrame();
					const dur = duration || 1;
					const pct = Math.round((srcVideo.currentTime / dur) * 100);
					exportLbl.textContent = 'Rendering... ' + Math.max(0, Math.min(100, pct)) + '%';
					if (srcVideo.ended || srcVideo.currentTime >= dur - 0.05) {
						srcVideo.pause();
						try { recorder.requestData(); } catch (e) {}
						try { recorder.stop(); } catch (e) {}
						return;
					}
					requestAnimationFrame(watch);
				};
				requestAnimationFrame(watch);
			}).catch(function () {
				isExporting = false;
				exportBtn.disabled = false;
				exportLbl.textContent = 'Download Resized Video';
				srcVideo.muted = true;
				srcVideo.loop = true;
				showError('Could not play the video for export.', 'editor');
				renderLoop();
			});
		};

		const onSeeked = function () {
			srcVideo.removeEventListener('seeked', onSeeked);
			startRec();
		};
		srcVideo.addEventListener('seeked', onSeeked);
		srcVideo.currentTime = 0;
	});
})();
