(function () {
	'use strict';

	const root = document.querySelector('[data-ig-looper]');
	if (!root) return;

	const drop = root.querySelector('[data-drop]');
	const pickBtn = root.querySelector('[data-pick]');
	const fileInput = root.querySelector('[data-upload]');
	const editor = root.querySelector('[data-editor]');
	const changeBtn = root.querySelector('[data-change]');
	const errorEl = root.querySelector('[data-error]');
	const editorErrorEl = root.querySelector('[data-error-editor]');
	const videoEl = root.querySelector('[data-video]');
	const countLbl = root.querySelector('[data-count-lbl]');
	const totalLbl = root.querySelector('[data-total-lbl]');
	const exportBtn = root.querySelector('[data-export]');
	const exportLbl = root.querySelector('[data-export-lbl]');
	const playBtn = root.querySelector('[data-play]');
	const iconPlay = root.querySelector('[data-icon-play]');
	const iconPause = root.querySelector('[data-icon-pause]');
	const progress = root.querySelector('[data-progress]');
	const progressFill = root.querySelector('[data-progress-fill]');
	const nowLbl = root.querySelector('[data-now]');
	const durLbl = root.querySelector('[data-dur]');
	const countBtns = root.querySelectorAll('[data-counts] button');
	const styleBtns = root.querySelectorAll('[data-styles] button');

	const FFMPEG_SCRIPT = 'https://unpkg.com/@ffmpeg/ffmpeg@0.11.6/dist/ffmpeg.min.js';
	const FFMPEG_CORE = 'https://unpkg.com/@ffmpeg/core@0.11.0/dist/ffmpeg-core.js';

	let objectUrl = '';
	let sourceFile = null;
	let videoDuration = 0;
	let loopCount = 2;
	let loopStyle = 'forward';
	let originalFileName = 'instagram-reel';
	let isExporting = false;
	let isPlaying = false;
	let bounceDir = 1;
	let bounceRaf = 0;
	let lastBounceTs = 0;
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

	function formatClock(sec) {
		const safe = Math.max(0, sec || 0);
		const m = Math.floor(safe / 60);
		const s = Math.floor(safe % 60);
		return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
	}

	function updateTotalTime() {
		const total = ((videoDuration || 0) * loopCount).toFixed(1);
		totalLbl.textContent = total + 's';
		countLbl.textContent = loopCount + '×';
	}

	function updatePlayUi() {
		if (iconPlay) iconPlay.classList.toggle('is-hidden', isPlaying);
		if (iconPause) iconPause.classList.toggle('is-hidden', !isPlaying);
		if (playBtn) playBtn.setAttribute('aria-label', isPlaying ? 'Pause' : 'Play');
	}

	function updateProgress() {
		const t = videoEl.currentTime || 0;
		const d = videoDuration || 0;
		const pct = d > 0 ? Math.max(0, Math.min(100, (t / d) * 100)) : 0;
		if (progressFill) progressFill.style.width = pct + '%';
		if (nowLbl) nowLbl.textContent = formatClock(t);
		if (durLbl) durLbl.textContent = formatClock(d);
	}

	function stopBounce() {
		if (bounceRaf) {
			cancelAnimationFrame(bounceRaf);
			bounceRaf = 0;
		}
	}

	function bounceReverseTick(ts) {
		if (!isPlaying || loopStyle !== 'bounce' || bounceDir !== -1) return;
		if (!lastBounceTs) lastBounceTs = ts;
		const dt = Math.min(0.05, (ts - lastBounceTs) / 1000);
		lastBounceTs = ts;
		const next = (videoEl.currentTime || 0) - dt;
		if (next <= 0.03) {
			bounceDir = 1;
			videoEl.currentTime = 0;
			videoEl.play().catch(function () {});
			return;
		}
		videoEl.currentTime = next;
		bounceRaf = requestAnimationFrame(bounceReverseTick);
	}

	function startBounceReverse() {
		stopBounce();
		videoEl.pause();
		bounceDir = -1;
		lastBounceTs = 0;
		bounceRaf = requestAnimationFrame(bounceReverseTick);
	}

	function playPreview() {
		isPlaying = true;
		updatePlayUi();
		if (loopStyle === 'bounce' && bounceDir === -1) {
			lastBounceTs = 0;
			bounceRaf = requestAnimationFrame(bounceReverseTick);
			return;
		}
		bounceDir = 1;
		videoEl.play().catch(function () {
			isPlaying = false;
			updatePlayUi();
		});
	}

	function pausePreview() {
		isPlaying = false;
		stopBounce();
		videoEl.pause();
		updatePlayUi();
	}

	function seekFromClientX(clientX) {
		if (!videoDuration) return;
		const rect = progress.getBoundingClientRect();
		const pct = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
		videoEl.currentTime = pct * videoDuration;
		updateProgress();
	}

	function loadScript(src) {
		return new Promise(function (resolve, reject) {
			if (window.FFmpeg) {
				resolve();
				return;
			}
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
		try { ff.FS('unlink', name); } catch (e) {}
	}

	function fileExt(file) {
		const name = ((file && file.name) || '').toLowerCase();
		const m = name.match(/\.(mp4|mov|webm|m4v|mkv)$/);
		if (m) return (m[1] === 'mov' || m[1] === 'm4v') ? 'mp4' : m[1];
		return 'mp4';
	}

	function strToBytes(str) {
		const out = new Uint8Array(str.length);
		for (let i = 0; i < str.length; i++) out[i] = str.charCodeAt(i) & 0xff;
		return out;
	}

	function loopWithFfmpeg(file, count, style) {
		return loadFfmpeg().then(function (ff) {
			const ext = fileExt(file);
			const inputName = 'input.' + ext;
			const revName = 'rev.mp4';
			const listName = 'list.txt';
			const outputName = 'output.mp4';
			[inputName, revName, listName, outputName].forEach(function (n) { unlinkSafe(ff, n); });

			return window.FFmpeg.fetchFile(file).then(function (data) {
				ff.FS('writeFile', inputName, data);
				const makeList = function () {
					let list = '';
					for (let i = 0; i < count; i++) {
						const name = (style === 'bounce' && i % 2 === 1) ? revName : inputName;
						list += "file '" + name + "'\n";
					}
					ff.FS('writeFile', listName, strToBytes(list));
					return ff.run('-f', 'concat', '-safe', '0', '-i', listName, '-c', 'copy', '-movflags', '+faststart', outputName);
				};

				if (style === 'bounce') {
					return ff.run('-i', inputName, '-vf', 'reverse', '-af', 'areverse', revName).then(makeList);
				}
				return makeList();
			}).then(function () {
				const out = ff.FS('readFile', outputName);
				[inputName, revName, listName, outputName].forEach(function (n) { unlinkSafe(ff, n); });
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

	function getCaptureStream() {
		if (typeof videoEl.captureStream === 'function') return videoEl.captureStream(30);
		if (typeof videoEl.mozCaptureStream === 'function') return videoEl.mozCaptureStream(30);
		return null;
	}

	function waitEndedOrTime(limit) {
		return new Promise(function (resolve) {
			const done = function () {
				videoEl.removeEventListener('ended', done);
				resolve();
			};
			videoEl.addEventListener('ended', done);
			window.setTimeout(function () {
				videoEl.removeEventListener('ended', done);
				resolve();
			}, limit);
		});
	}

	function recordLoopFallback() {
		const mime = pickMime();
		if (typeof MediaRecorder === 'undefined') return Promise.reject(new Error('no recorder'));
		const stream = getCaptureStream();
		if (!stream || !stream.getTracks().length) return Promise.reject(new Error('no stream'));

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

			const passMs = Math.ceil((videoDuration || 1) * 1000) + 400;
			let pass = 0;

			function playOneForward() {
				return new Promise(function (res) {
					videoEl.currentTime = 0;
					const start = function () {
						videoEl.play().then(function () {
							waitEndedOrTime(passMs).then(function () {
								videoEl.pause();
								res();
							});
						}).catch(res);
					};
					if (videoEl.readyState >= 1) start();
					else videoEl.addEventListener('seeked', start, { once: true });
				});
			}

			function playOneReverse() {
				return new Promise(function (res) {
					videoEl.pause();
					videoEl.currentTime = videoDuration;
					let last = 0;
					function tick(ts) {
						if (!isExporting) { res(); return; }
						if (!last) last = ts;
						const dt = Math.min(0.05, (ts - last) / 1000);
						last = ts;
						const next = videoEl.currentTime - dt;
						if (next <= 0.03) {
							videoEl.currentTime = 0;
							res();
							return;
						}
						videoEl.currentTime = next;
						requestAnimationFrame(tick);
					}
					requestAnimationFrame(tick);
				});
			}

			recorder.start(100);
			(function runPass() {
				if (!isExporting || pass >= loopCount) {
					try { recorder.requestData(); } catch (e) {}
					try { recorder.stop(); } catch (e) {}
					return;
				}
				const step = (loopStyle === 'bounce' && pass % 2 === 1) ? playOneReverse() : playOneForward();
				step.then(function () {
					pass++;
					runPass();
				});
			})();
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
		videoDuration = isFinite(videoEl.duration) && videoEl.duration > 0 ? videoEl.duration : 5;
		drop.classList.add('is-hidden');
		drop.hidden = true;
		editor.classList.remove('is-hidden');
		editor.hidden = false;
		updateTotalTime();
		updateProgress();
		bounceDir = 1;
		playPreview();
	});

	videoEl.addEventListener('error', function () {
		showError('Could not load this video. Try another MP4 or WebM file.');
	});

	videoEl.addEventListener('timeupdate', function () {
		if (isExporting) return;
		updateProgress();
		if (!isPlaying || loopStyle !== 'forward') return;
		if (videoEl.ended || videoEl.currentTime >= videoDuration - 0.04) {
			videoEl.currentTime = 0;
			videoEl.play().catch(function () {});
		}
	});

	videoEl.addEventListener('ended', function () {
		if (isExporting || !isPlaying) return;
		if (loopStyle === 'bounce') {
			startBounceReverse();
			return;
		}
		videoEl.currentTime = 0;
		videoEl.play().catch(function () {});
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
		updateProgress();
	});

	playBtn.addEventListener('click', function () {
		if (isExporting) return;
		if (isPlaying) pausePreview();
		else playPreview();
	});

	progress.addEventListener('pointerdown', function (e) {
		if (isExporting) return;
		seekFromClientX(e.clientX);
	});

	countBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			countBtns.forEach(function (b) { b.classList.remove('is-on'); });
			btn.classList.add('is-on');
			loopCount = parseInt(btn.dataset.count, 10);
			updateTotalTime();
		});
	});

	styleBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			styleBtns.forEach(function (b) { b.classList.remove('is-on'); });
			btn.classList.add('is-on');
			loopStyle = btn.dataset.style;
			bounceDir = 1;
			stopBounce();
			if (isPlaying) {
				videoEl.currentTime = 0;
				playPreview();
			}
		});
	});

	exportBtn.addEventListener('click', function () {
		if (isExporting || !sourceFile || videoDuration <= 0) return;
		isExporting = true;
		pausePreview();
		exportBtn.disabled = true;
		showError('', 'editor');
		exportLbl.textContent = 'Generating ' + loopCount + '× loop...';

		const useFfmpeg = sourceFile.size <= 80 * 1024 * 1024;
		const run = useFfmpeg
			? loopWithFfmpeg(sourceFile, loopCount, loopStyle).catch(function () {
				exportLbl.textContent = 'Finishing loop...';
				return recordLoopFallback();
			})
			: recordLoopFallback();

		run.then(function (blob) {
			const ext = blob.type.indexOf('mp4') !== -1 ? 'mp4' : 'webm';
			downloadBlob(blob, originalFileName + '-' + loopCount + 'x-loop.' + ext);
		}).catch(function () {
			showError('Could not build this loop. Try Chrome, a shorter clip, or fewer repeats.', 'editor');
		}).then(function () {
			isExporting = false;
			exportLbl.textContent = 'Download Looped Video';
			exportBtn.disabled = false;
		});
	});
})();
