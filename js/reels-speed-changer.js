(function () {
	'use strict';

	const root = document.querySelector('[data-ig-speed]');
	if (!root) return;

	const drop = root.querySelector('[data-drop]');
	const pickBtn = root.querySelector('[data-pick]');
	const fileInput = root.querySelector('[data-upload]');
	const editor = root.querySelector('[data-editor]');
	const changeBtn = root.querySelector('[data-change]');
	const errorEl = root.querySelector('[data-error]');
	const editorErrorEl = root.querySelector('[data-error-editor]');
	const videoEl = root.querySelector('[data-video]');
	const origDurLbl = root.querySelector('[data-orig-dur]');
	const curSpeedLbl = root.querySelector('[data-cur-speed]');
	const newDurLbl = root.querySelector('[data-new-dur]');
	const sliderVal = root.querySelector('[data-slider-val]');
	const speedRange = root.querySelector('[data-speed-range]');
	const playBtn = root.querySelector('[data-play]');
	const iconPlay = root.querySelector('[data-icon-play]');
	const iconPause = root.querySelector('[data-icon-pause]');
	const progress = root.querySelector('[data-progress]');
	const progressFill = root.querySelector('[data-progress-fill]');
	const nowLbl = root.querySelector('[data-now]');
	const durLbl = root.querySelector('[data-dur]');
	const presetBtns = root.querySelectorAll('[data-presets] button');
	const audioBtns = root.querySelectorAll('[data-audio-opts] button');
	const exportBtn = root.querySelector('[data-export]');
	const exportLbl = root.querySelector('[data-export-lbl]');

	const FFMPEG_SCRIPT = 'https://unpkg.com/@ffmpeg/ffmpeg@0.11.6/dist/ffmpeg.min.js';
	const FFMPEG_CORE = 'https://unpkg.com/@ffmpeg/core@0.11.0/dist/ffmpeg-core.js';

	let objectUrl = '';
	let sourceFile = null;
	let originalDuration = 0;
	let currentSpeed = 1;
	let isMuted = false;
	let originalFileName = 'instagram-reel';
	let isExporting = false;
	let isPlaying = false;
	let ffmpegInstance = null;
	let ffmpegLoading = null;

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

	function formatSpeed(speed) {
		const n = Math.round(speed * 100) / 100;
		return (Number.isInteger(n) ? String(n) : n.toFixed(2).replace(/0$/, '')) + '×';
	}

	function formatClock(sec) {
		const safe = Math.max(0, sec || 0);
		const m = Math.floor(safe / 60);
		const s = Math.floor(safe % 60);
		return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
	}

	function updatePlayUi() {
		if (iconPlay) iconPlay.classList.toggle('is-hidden', isPlaying);
		if (iconPause) iconPause.classList.toggle('is-hidden', !isPlaying);
		if (playBtn) playBtn.setAttribute('aria-label', isPlaying ? 'Pause' : 'Play');
	}

	function updateProgress() {
		const t = videoEl.currentTime || 0;
		const d = originalDuration || 0;
		const pct = d > 0 ? Math.max(0, Math.min(100, (t / d) * 100)) : 0;
		if (progressFill) progressFill.style.width = pct + '%';
		if (nowLbl) nowLbl.textContent = formatClock(t);
		if (durLbl) durLbl.textContent = formatClock(d);
	}

	function updateDurations() {
		origDurLbl.textContent = (originalDuration || 0).toFixed(1) + 's';
		curSpeedLbl.textContent = formatSpeed(currentSpeed);
		if (sliderVal) sliderVal.textContent = formatSpeed(currentSpeed);
		const next = originalDuration ? originalDuration / currentSpeed : 0;
		newDurLbl.textContent = next.toFixed(1) + 's';
		videoEl.playbackRate = currentSpeed;
		videoEl.muted = isMuted;
	}

	function setSpeed(speed, updateSlider) {
		currentSpeed = Math.max(0.2, Math.min(4, parseFloat(speed) || 1));
		if (updateSlider !== false && speedRange) speedRange.value = String(currentSpeed);
		presetBtns.forEach(function (btn) {
			const bSpeed = parseFloat(btn.dataset.speed);
			btn.classList.toggle('is-on', Math.abs(bSpeed - currentSpeed) < 0.04);
		});
		updateDurations();
	}

	function playPreview() {
		isPlaying = true;
		updatePlayUi();
		videoEl.playbackRate = currentSpeed;
		videoEl.play().catch(function () {
			isPlaying = false;
			updatePlayUi();
		});
	}

	function pausePreview() {
		isPlaying = false;
		videoEl.pause();
		updatePlayUi();
	}

	function loadScript(src) {
		return new Promise(function (resolve, reject) {
			if (window.FFmpeg) { resolve(); return; }
			const existing = document.querySelector('script[src="' + src + '"]');
			if (existing) {
				existing.addEventListener('load', resolve);
				existing.addEventListener('error', reject);
				return;
			}
			const s = document.createElement('script');
			s.src = src;
			s.async = true;
			s.onload = resolve;
			s.onerror = reject;
			document.head.appendChild(s);
		});
	}

	function loadFfmpeg() {
		if (ffmpegInstance && ffmpegInstance.isLoaded()) return Promise.resolve(ffmpegInstance);
		if (ffmpegLoading) return ffmpegLoading;
		ffmpegLoading = loadScript(FFMPEG_SCRIPT).then(function () {
			if (!window.FFmpeg || !window.FFmpeg.createFFmpeg) throw new Error('ffmpeg missing');
			ffmpegInstance = window.FFmpeg.createFFmpeg({ log: false, corePath: FFMPEG_CORE });
			return ffmpegInstance.load().then(function () { return ffmpegInstance; });
		}).catch(function (err) {
			ffmpegLoading = null;
			throw err;
		});
		return ffmpegLoading;
	}

	function unlinkSafe(ff, name) {
		try { ff.FS('unlink', name); } catch (e) { }
	}

	function fileExt(file) {
		const name = ((file && file.name) || '').toLowerCase();
		const m = name.match(/\.(mp4|mov|webm|m4v|mkv)$/);
		if (m) return (m[1] === 'mov' || m[1] === 'm4v') ? 'mp4' : m[1];
		return 'mp4';
	}

	function atempoChain(speed) {
		const filters = [];
		let remaining = speed;
		if (remaining > 1) {
			while (remaining > 2.001) {
				filters.push('atempo=2.0');
				remaining /= 2;
			}
			if (Math.abs(remaining - 1) > 0.01) filters.push('atempo=' + remaining.toFixed(3));
		} else if (remaining < 1) {
			while (remaining < 0.5) {
				filters.push('atempo=0.5');
				remaining *= 2;
			}
			if (Math.abs(remaining - 1) > 0.01) filters.push('atempo=' + remaining.toFixed(3));
		}
		return filters.join(',');
	}

	function speedWithFfmpeg(file, speed, mute) {
		return loadFfmpeg().then(function (ff) {
			const ext = fileExt(file);
			const inputName = 'input.' + ext;
			const outputName = 'output.mp4';
			unlinkSafe(ff, inputName);
			unlinkSafe(ff, outputName);
			const setpts = 'setpts=' + (1 / speed).toFixed(5) + '*PTS';
			return window.FFmpeg.fetchFile(file).then(function (data) {
				ff.FS('writeFile', inputName, data);
				if (mute) {
					return ff.run('-i', inputName, '-filter:v', setpts, '-an', '-movflags', '+faststart', outputName);
				}
				const audio = atempoChain(speed);
				if (!audio) {
					return ff.run('-i', inputName, '-c', 'copy', '-movflags', '+faststart', outputName);
				}
				const complex = '[0:v]' + setpts + '[v];[0:a]' + audio + '[a]';
				return ff.run('-i', inputName, '-filter_complex', complex, '-map', '[v]', '-map', '[a]', '-shortest', '-movflags', '+faststart', outputName);
			}).then(function () {
				const out = ff.FS('readFile', outputName);
				unlinkSafe(ff, inputName);
				unlinkSafe(ff, outputName);
				if (!out || !out.length) throw new Error('empty');
				return new Blob([out.buffer], { type: 'video/mp4' });
			});
		});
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

	function pickMime() {
		const types = ['video/webm;codecs=vp9,opus', 'video/webm;codecs=vp8,opus', 'video/webm;codecs=vp9', 'video/webm'];
		if (typeof MediaRecorder === 'undefined') return '';
		for (let i = 0; i < types.length; i++) {
			if (MediaRecorder.isTypeSupported(types[i])) return types[i];
		}
		return '';
	}

	function recordFallback() {
		const mime = pickMime();
		if (typeof MediaRecorder === 'undefined') return Promise.reject(new Error('no recorder'));
		let stream = null;
		if (typeof videoEl.captureStream === 'function') stream = videoEl.captureStream(30);
		else if (typeof videoEl.mozCaptureStream === 'function') stream = videoEl.mozCaptureStream(30);
		if (!stream) return Promise.reject(new Error('no stream'));
		if (isMuted) {
			stream.getAudioTracks().forEach(function (t) { t.enabled = false; });
		}

		return new Promise(function (resolve, reject) {
			let recorder;
			try {
				recorder = mime ? new MediaRecorder(stream, { mimeType: mime, videoBitsPerSecond: 6e6 }) : new MediaRecorder(stream);
			} catch (err) {
				try { recorder = new MediaRecorder(stream); } catch (err2) { reject(err2); return; }
			}
			const chunks = [];
			recorder.ondataavailable = function (e) { if (e.data && e.data.size) chunks.push(e.data); };
			recorder.onerror = function () { reject(new Error('recorder')); };
			recorder.onstop = function () {
				if (!chunks.length) { reject(new Error('empty')); return; }
				resolve(new Blob(chunks, { type: 'video/webm' }));
			};
			videoEl.loop = false;
			videoEl.muted = isMuted;
			videoEl.playbackRate = currentSpeed;
			const startRec = function () {
				recorder.start(100);
				videoEl.play().then(function () {
					const watch = function () {
						if (!isExporting) {
							try { recorder.stop(); } catch (e) { }
							return;
						}
						const pct = originalDuration ? Math.round((videoEl.currentTime / originalDuration) * 100) : 0;
						exportLbl.textContent = 'Rendering... ' + Math.max(0, Math.min(100, pct)) + '%';
						if (videoEl.ended || videoEl.currentTime >= originalDuration - 0.05) {
							videoEl.pause();
							try { recorder.requestData(); } catch (e) { }
							try { recorder.stop(); } catch (e) { }
							return;
						}
						requestAnimationFrame(watch);
					};
					requestAnimationFrame(watch);
				}).catch(reject);
			};
			const onSeeked = function () {
				videoEl.removeEventListener('seeked', onSeeked);
				startRec();
			};
			videoEl.addEventListener('seeked', onSeeked);
			videoEl.currentTime = 0;
		});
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
		sourceFile = file;
		originalFileName = file.name.replace(/\.[^/.]+$/, '') || 'instagram-reel';
		if (objectUrl) URL.revokeObjectURL(objectUrl);
		objectUrl = URL.createObjectURL(file);
		pausePreview();
		videoEl.src = objectUrl;
		videoEl.load();
	}

	videoEl.addEventListener('loadedmetadata', function () {
		originalDuration = isFinite(videoEl.duration) && videoEl.duration > 0 ? videoEl.duration : 5;
		drop.classList.add('is-hidden');
		drop.hidden = true;
		editor.classList.remove('is-hidden');
		editor.hidden = false;
		videoEl.loop = true;
		setSpeed(currentSpeed || 1);
		updateProgress();
		playPreview();
	});

	videoEl.addEventListener('error', function () {
		showError('Could not load this video. Try another MP4 or WebM file.');
	});

	videoEl.addEventListener('timeupdate', function () {
		if (!isExporting) updateProgress();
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
		videoEl.removeAttribute('src');
		videoEl.load();
		sourceFile = null;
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
		originalDuration = 0;
		updateProgress();
	});

	playBtn.addEventListener('click', function () {
		if (isExporting) return;
		if (isPlaying) pausePreview();
		else playPreview();
	});

	progress.addEventListener('pointerdown', function (e) {
		if (isExporting || !originalDuration) return;
		const rect = progress.getBoundingClientRect();
		const pct = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
		videoEl.currentTime = pct * originalDuration;
		updateProgress();
	});

	presetBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			setSpeed(btn.dataset.speed, true);
		});
	});

	speedRange.addEventListener('input', function (e) {
		setSpeed(e.target.value, false);
	});

	audioBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			audioBtns.forEach(function (b) { b.classList.remove('is-on'); });
			btn.classList.add('is-on');
			isMuted = btn.dataset.audio === 'mute';
			videoEl.muted = isMuted;
		});
	});

	exportBtn.addEventListener('click', function () {
		if (isExporting || !sourceFile || !originalDuration) return;
		isExporting = true;
		pausePreview();
		exportBtn.disabled = true;
		showError('', 'editor');
		exportLbl.textContent = 'Rendering ' + formatSpeed(currentSpeed) + ' video...';

		const useFfmpeg = sourceFile.size <= 80 * 1024 * 1024;
		const run = useFfmpeg
			? speedWithFfmpeg(sourceFile, currentSpeed, isMuted).catch(function () {
				exportLbl.textContent = 'Finishing render...';
				return recordFallback();
			})
			: recordFallback();

		run.then(function (blob) {
			const ext = blob.type.indexOf('mp4') !== -1 ? 'mp4' : 'webm';
			downloadBlob(blob, originalFileName + '-' + formatSpeed(currentSpeed).replace('×', 'x') + '.' + ext);
		}).catch(function () {
			showError('Could not render this speed. Try Chrome, mute audio, or a shorter clip.', 'editor');
		}).then(function () {
			isExporting = false;
			videoEl.loop = true;
			videoEl.playbackRate = currentSpeed;
			videoEl.muted = isMuted;
			exportLbl.textContent = 'Download Speed-Adjusted Video';
			exportBtn.disabled = false;
		});
	});
})();
