(function () {
	'use strict';

	const root = document.querySelector('[data-ig-cutter]');
	if (!root) return;

	const drop = root.querySelector('[data-drop]');
	const pickBtn = root.querySelector('[data-pick]');
	const fileInput = root.querySelector('[data-upload]');
	const editor = root.querySelector('[data-editor]');
	const changeBtn = root.querySelector('[data-change]');
	const errorEl = root.querySelector('[data-error]');
	const editorErrorEl = root.querySelector('[data-error-editor]');
	const videoEl = root.querySelector('[data-video]');
	const startLbl = root.querySelector('[data-start-lbl]');
	const endLbl = root.querySelector('[data-end-lbl]');
	const durLbl = root.querySelector('[data-dur-lbl]');
	const sliderStart = root.querySelector('[data-slider="start"]');
	const sliderEnd = root.querySelector('[data-slider="end"]');
	const highlightBar = root.querySelector('[data-highlight]');
	const track = root.querySelector('[data-track]');
	const inputStart = root.querySelector('[data-input="start"]');
	const inputEnd = root.querySelector('[data-input="end"]');
	const cutBtn = root.querySelector('[data-cut]');
	const cutLbl = root.querySelector('[data-cut-lbl]');
	const previewBtn = root.querySelector('[data-preview-loop]');
	const presetBtns = root.querySelectorAll('[data-preset]');

	const FFMPEG_SCRIPT = 'https://unpkg.com/@ffmpeg/ffmpeg@0.11.6/dist/ffmpeg.min.js';
	const FFMPEG_CORE = 'https://unpkg.com/@ffmpeg/core@0.11.0/dist/ffmpeg-core.js';

	let objectUrl = '';
	let sourceFile = null;
	let videoDuration = 0;
	let startTime = 0;
	let endTime = 15;
	let originalFileName = 'instagram-reel';
	let isRecording = false;
	let isPreviewing = false;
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

	function formatTime(sec) {
		const safe = Math.max(0, sec || 0);
		const m = Math.floor(safe / 60);
		const s = Math.floor(safe % 60);
		const ms = Math.floor((safe % 1) * 10);
		return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0') + '.' + ms;
	}

	function clampRange() {
		if (endTime - startTime < 0.2) {
			endTime = Math.min(videoDuration, startTime + 0.2);
		}
		startTime = Math.max(0, Math.min(startTime, videoDuration));
		endTime = Math.max(0, Math.min(endTime, videoDuration));
		if (startTime >= endTime) {
			startTime = Math.max(0, endTime - 0.2);
		}
	}

	function updateHighlight() {
		if (!highlightBar || videoDuration <= 0) return;
		const left = (startTime / videoDuration) * 100;
		const width = ((endTime - startTime) / videoDuration) * 100;
		highlightBar.style.left = left + '%';
		highlightBar.style.width = Math.max(0, width) + '%';
		highlightBar.style.right = 'auto';
	}

	function syncPresets() {
		presetBtns.forEach(function (btn) {
			const p = btn.dataset.preset;
			let on = false;
			if (p === 'all') {
				on = startTime <= 0.05 && Math.abs(endTime - videoDuration) < 0.15;
			} else {
				const dur = parseFloat(p);
				on = startTime <= 0.05 && Math.abs(endTime - Math.min(videoDuration, dur)) < 0.15;
			}
			btn.classList.toggle('is-on', on);
		});
	}

	function syncUI() {
		clampRange();
		if (startLbl) startLbl.textContent = formatTime(startTime);
		if (endLbl) endLbl.textContent = formatTime(endTime);
		if (durLbl) durLbl.textContent = formatTime(Math.max(0, endTime - startTime));
		if (inputStart) inputStart.value = startTime.toFixed(1);
		if (inputEnd) inputEnd.value = endTime.toFixed(1);
		if (videoDuration > 0) {
			sliderStart.value = String(Math.round((startTime / videoDuration) * 1000));
			sliderEnd.value = String(Math.round((endTime / videoDuration) * 1000));
		}
		updateHighlight();
		syncPresets();
	}

	function seekTo(time) {
		return new Promise(function (resolve) {
			if (Math.abs((videoEl.currentTime || 0) - time) < 0.04) {
				resolve();
				return;
			}
			const done = function () {
				videoEl.removeEventListener('seeked', done);
				resolve();
			};
			videoEl.addEventListener('seeked', done);
			try {
				videoEl.currentTime = time;
			} catch (err) {
				resolve();
			}
		});
	}

	function fileExt(file) {
		const name = (file && file.name) || '';
		const m = name.toLowerCase().match(/\.(mp4|mov|webm|m4v|mkv)$/);
		if (m) return m[1] === 'mov' || m[1] === 'm4v' ? 'mp4' : m[1];
		if (file && file.type === 'video/webm') return 'webm';
		return 'mp4';
	}

	function loadScript(src) {
		return new Promise(function (resolve, reject) {
			const existing = document.querySelector('script[src="' + src + '"]');
			if (window.FFmpeg) {
				resolve();
				return;
			}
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
		if (ffmpegInstance && ffmpegInstance.isLoaded()) {
			return Promise.resolve(ffmpegInstance);
		}
		if (ffmpegLoading) return ffmpegLoading;
		ffmpegLoading = loadScript(FFMPEG_SCRIPT).then(function () {
			if (!window.FFmpeg || !window.FFmpeg.createFFmpeg) {
				throw new Error('ffmpeg missing');
			}
			ffmpegInstance = window.FFmpeg.createFFmpeg({
				log: false,
				corePath: FFMPEG_CORE,
			});
			return ffmpegInstance.load().then(function () {
				return ffmpegInstance;
			});
		}).catch(function (err) {
			ffmpegLoading = null;
			throw err;
		});
		return ffmpegLoading;
	}

	function unlinkSafe(ff, name) {
		try { ff.FS('unlink', name); } catch (e) {}
	}

	function trimWithFfmpeg(file, start, end) {
		return loadFfmpeg().then(function (ff) {
			const ext = fileExt(file);
			const inputName = 'input.' + ext;
			const outputName = 'output.mp4';
			unlinkSafe(ff, inputName);
			unlinkSafe(ff, outputName);
			return window.FFmpeg.fetchFile(file).then(function (data) {
				ff.FS('writeFile', inputName, data);
				const ss = Math.max(0, start).toFixed(3);
				const to = Math.max(start + 0.2, end).toFixed(3);
				return ff.run(
					'-ss', ss,
					'-to', to,
					'-i', inputName,
					'-c', 'copy',
					'-avoid_negative_ts', 'make_zero',
					'-movflags', '+faststart',
					outputName
				).catch(function () {
					unlinkSafe(ff, outputName);
					const dur = Math.max(0.2, end - start).toFixed(3);
					return ff.run(
						'-ss', ss,
						'-i', inputName,
						'-t', dur,
						'-c:v', 'libx264',
						'-preset', 'ultrafast',
						'-crf', '23',
						'-c:a', 'aac',
						'-movflags', '+faststart',
						outputName
					);
				});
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
		const types = [
			'video/webm;codecs=vp9,opus',
			'video/webm;codecs=vp8,opus',
			'video/webm;codecs=vp9',
			'video/webm',
		];
		if (typeof MediaRecorder === 'undefined') return '';
		for (let i = 0; i < types.length; i++) {
			if (MediaRecorder.isTypeSupported(types[i])) return types[i];
		}
		return '';
	}

	function getCaptureStream() {
		if (typeof videoEl.captureStream === 'function') return videoEl.captureStream(30);
		if (typeof videoEl.mozCaptureStream === 'function') return videoEl.mozCaptureStream(30);
		return null;
	}

	function recordFromStream(stream, mime) {
		return new Promise(function (resolve, reject) {
			let recorder;
			try {
				recorder = mime ? new MediaRecorder(stream, { mimeType: mime, videoBitsPerSecond: 6e6 }) : new MediaRecorder(stream);
			} catch (err) {
				try {
					recorder = new MediaRecorder(stream);
				} catch (err2) {
					reject(err2);
					return;
				}
			}
			const chunks = [];
			recorder.ondataavailable = function (e) {
				if (e.data && e.data.size) chunks.push(e.data);
			};
			recorder.onerror = function () {
				reject(new Error('recorder'));
			};
			recorder.onstop = function () {
				if (!chunks.length) {
					reject(new Error('empty'));
					return;
				}
				resolve({ chunks: chunks, mime: recorder.mimeType || mime || 'video/webm' });
			};
			recorder.start(100);
			videoEl.play().then(function () {
				const watch = function () {
					if (!isRecording) {
						try { recorder.stop(); } catch (e) {}
						return;
					}
					if (videoEl.ended || videoEl.currentTime >= endTime - 0.03) {
						videoEl.pause();
						try { recorder.requestData(); } catch (e) {}
						try { recorder.stop(); } catch (e) {}
						return;
					}
					requestAnimationFrame(watch);
				};
				requestAnimationFrame(watch);
				window.setTimeout(function () {
					if (recorder.state === 'recording') {
						videoEl.pause();
						try { recorder.stop(); } catch (e) {}
					}
				}, Math.ceil((endTime - startTime) * 1000) + 1500);
			}).catch(reject);
		});
	}

	function recordFallback() {
		const mime = pickMime();
		if (typeof MediaRecorder === 'undefined') {
			return Promise.reject(new Error('no recorder'));
		}
		return seekTo(startTime).then(function () {
			const stream = getCaptureStream();
			if (stream && stream.getTracks().length) {
				return recordFromStream(stream, mime);
			}
			throw new Error('no stream');
		}).then(function (result) {
			return new Blob(result.chunks, { type: result.mime.indexOf('webm') !== -1 ? 'video/webm' : result.mime });
		});
	}

	function resetExportUi() {
		isRecording = false;
		cutLbl.textContent = 'Download Trimmed Clip';
		cutBtn.disabled = false;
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
		videoEl.src = objectUrl;
		videoEl.load();
	}

	videoEl.addEventListener('loadedmetadata', function () {
		videoDuration = isFinite(videoEl.duration) && videoEl.duration > 0 ? videoEl.duration : 10;
		startTime = 0;
		endTime = Math.min(videoDuration, 15);
		if (inputStart) inputStart.max = videoDuration.toFixed(1);
		if (inputEnd) inputEnd.max = videoDuration.toFixed(1);
		drop.classList.add('is-hidden');
		drop.hidden = true;
		editor.classList.remove('is-hidden');
		editor.hidden = false;
		syncUI();
		videoEl.currentTime = startTime;
	});

	videoEl.addEventListener('error', function () {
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
	drop.addEventListener('dragleave', function () {
		drop.classList.remove('is-dragover');
	});
	drop.addEventListener('drop', function (e) {
		e.preventDefault();
		drop.classList.remove('is-dragover');
		if (e.dataTransfer.files && e.dataTransfer.files[0]) handleFile(e.dataTransfer.files[0]);
	});

	changeBtn.addEventListener('click', function () {
		isPreviewing = false;
		isRecording = false;
		videoEl.pause();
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
		previewBtn.classList.remove('is-on');
		showError('', 'editor');
	});

	sliderStart.addEventListener('input', function (e) {
		startTime = (parseFloat(e.target.value) / 1000) * videoDuration;
		if (startTime > endTime - 0.2) startTime = Math.max(0, endTime - 0.2);
		isPreviewing = false;
		previewBtn.classList.remove('is-on');
		videoEl.currentTime = startTime;
		syncUI();
	});

	sliderEnd.addEventListener('input', function (e) {
		endTime = (parseFloat(e.target.value) / 1000) * videoDuration;
		if (endTime < startTime + 0.2) endTime = Math.min(videoDuration, startTime + 0.2);
		isPreviewing = false;
		previewBtn.classList.remove('is-on');
		videoEl.currentTime = endTime;
		syncUI();
	});

	if (track) {
		track.addEventListener('pointerdown', function (e) {
			if (e.target === sliderStart || e.target === sliderEnd) return;
			const rect = track.getBoundingClientRect();
			const pct = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
			const t = pct * videoDuration;
			if (Math.abs(t - startTime) <= Math.abs(t - endTime)) {
				startTime = Math.min(t, endTime - 0.2);
				sliderStart.focus();
			} else {
				endTime = Math.max(t, startTime + 0.2);
				sliderEnd.focus();
			}
			syncUI();
		});
	}

	function onNum(which) {
		return function (e) {
			let v = parseFloat(e.target.value);
			if (!isFinite(v)) v = which === 'start' ? 0 : videoDuration;
			if (which === 'start') {
				startTime = Math.max(0, Math.min(v, endTime - 0.2));
				videoEl.currentTime = startTime;
			} else {
				endTime = Math.min(videoDuration, Math.max(v, startTime + 0.2));
				videoEl.currentTime = endTime;
			}
			isPreviewing = false;
			previewBtn.classList.remove('is-on');
			syncUI();
		};
	}
	inputStart.addEventListener('change', onNum('start'));
	inputEnd.addEventListener('change', onNum('end'));

	presetBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			const p = btn.dataset.preset;
			startTime = 0;
			endTime = p === 'all' ? videoDuration : Math.min(videoDuration, parseFloat(p));
			isPreviewing = false;
			previewBtn.classList.remove('is-on');
			videoEl.currentTime = startTime;
			syncUI();
		});
	});

	previewBtn.addEventListener('click', function () {
		if (isRecording) return;
		isPreviewing = true;
		previewBtn.classList.add('is-on');
		seekTo(startTime).then(function () {
			return videoEl.play();
		}).catch(function () {
			isPreviewing = false;
			previewBtn.classList.remove('is-on');
		});
	});

	videoEl.addEventListener('timeupdate', function () {
		if (isRecording) return;
		if (!isPreviewing) return;
		if (videoEl.currentTime >= endTime - 0.04) {
			videoEl.pause();
			videoEl.currentTime = endTime;
			isPreviewing = false;
			previewBtn.classList.remove('is-on');
		}
	});

	cutBtn.addEventListener('click', function () {
		if (isRecording || videoDuration <= 0 || !sourceFile) return;
		isRecording = true;
		isPreviewing = false;
		previewBtn.classList.remove('is-on');
		videoEl.pause();
		cutBtn.disabled = true;
		showError('', 'editor');
		cutLbl.textContent = 'Cutting clip...';

		const start = startTime;
		const end = endTime;
		const useFfmpeg = sourceFile.size <= 120 * 1024 * 1024;

		const run = useFfmpeg
			? trimWithFfmpeg(sourceFile, start, end).catch(function () {
				cutLbl.textContent = 'Finishing trim...';
				return recordFallback();
			})
			: recordFallback();

		run.then(function (blob) {
			const isMp4 = blob.type.indexOf('mp4') !== -1;
			downloadBlob(blob, originalFileName + '-trimmed.' + (isMp4 ? 'mp4' : 'webm'));
			resetExportUi();
		}).catch(function () {
			resetExportUi();
			showError('Could not cut this clip. Try Chrome, a shorter range, or a smaller MP4.', 'editor');
		});
	});
})();
