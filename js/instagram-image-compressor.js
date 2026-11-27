(function () {
	'use strict';

	const root = document.querySelector('[data-ig-compressor]');
	if (!root) {
		return;
	}

	const MAX_BYTES = 25 * 1024 * 1024;
	const drop = root.querySelector('[data-drop]');
	const pickBtn = root.querySelector('[data-pick]');
	const fileInput = root.querySelector('[data-upload]');
	const editor = root.querySelector('[data-editor]');
	const changeBtn = root.querySelector('[data-change]');
	const previewImg = root.querySelector('[data-preview-img]');
	const origSizeEl = root.querySelector('[data-orig-size]');
	const compSizeEl = root.querySelector('[data-comp-size]');
	const savingsEl = root.querySelector('[data-savings]');
	const qualityRange = root.querySelector('[data-range="quality"]');
	const qualityVal = root.querySelector('[data-val="quality"]');
	const downloadBtn = root.querySelector('[data-download]');
	const presetBtns = root.querySelectorAll('[data-preset]');
	const resizeBtns = root.querySelectorAll('[data-resize-opts] button');
	const formatBtns = root.querySelectorAll('[data-format-opts] button');
	const errorEl = root.querySelector('[data-error]');
	const busyEl = root.querySelector('[data-busy]');

	let originalImage = null;
	let originalFileSize = 0;
	let originalFileName = 'instagram-photo';
	let currentBlob = null;
	let previewUrl = '';
	let currentQuality = 0.75;
	let currentMaxWidth = 1080;
	let currentMimeType = 'image/jpeg';
	let compressTimer = 0;
	let runId = 0;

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

	function formatBytes(bytes) {
		if (!bytes || bytes < 0) {
			return '0 B';
		}
		const k = 1024;
		const sizes = ['B', 'KB', 'MB', 'GB'];
		const i = Math.min(sizes.length - 1, Math.floor(Math.log(bytes) / Math.log(k)));
		return (bytes / Math.pow(k, i)).toFixed(i === 0 ? 0 : 1) + ' ' + sizes[i];
	}

	function revokePreview() {
		if (previewUrl) {
			URL.revokeObjectURL(previewUrl);
			previewUrl = '';
		}
	}

	function setBusy(on) {
		hide(busyEl, !on);
		if (downloadBtn) {
			downloadBtn.disabled = on || !currentBlob;
		}
	}

	function syncPresets(val) {
		presetBtns.forEach(function (btn) {
			btn.classList.toggle('is-active', parseInt(btn.dataset.preset, 10) === val);
		});
	}

	function handleFile(file) {
		showError('');
		if (!file) {
			return;
		}
		if (!file.type || !file.type.match(/^image\/(jpeg|jpg|png|webp)$/i)) {
			showError('Please upload a JPG, PNG, or WebP image.');
			return;
		}
		if (file.size > MAX_BYTES) {
			showError('Image is larger than 25 MB. Please choose a smaller file.');
			return;
		}

		originalFileSize = file.size;
		originalFileName = file.name.replace(/\.[^/.]+$/, '') || 'instagram-photo';
		origSizeEl.textContent = formatBytes(originalFileSize);
		compSizeEl.textContent = '…';
		savingsEl.textContent = '—';
		savingsEl.classList.remove('is-worse');

		const reader = new FileReader();
		reader.onload = function (e) {
			const img = new Image();
			img.onload = function () {
				originalImage = img;
				hide(drop, true);
				hide(editor, false);
				previewImg.src = e.target.result;
				compress();
			};
			img.onerror = function () {
				showError('Could not read this image. Try another file.');
			};
			img.src = e.target.result;
		};
		reader.onerror = function () {
			showError('Could not read this image. Try another file.');
		};
		reader.readAsDataURL(file);
	}

	function compressSoon() {
		window.clearTimeout(compressTimer);
		compressTimer = window.setTimeout(compress, 160);
	}

	function compress() {
		if (!originalImage) {
			return;
		}

		let targetW = originalImage.naturalWidth || originalImage.width;
		let targetH = originalImage.naturalHeight || originalImage.height;

		if (currentMaxWidth !== 'original' && typeof currentMaxWidth === 'number' && targetW > currentMaxWidth) {
			const ratio = currentMaxWidth / targetW;
			targetW = currentMaxWidth;
			targetH = Math.max(1, Math.round(targetH * ratio));
		}

		const canvas = document.createElement('canvas');
		canvas.width = targetW;
		canvas.height = targetH;
		const ctx = canvas.getContext('2d');
		if (!ctx) {
			return;
		}

		ctx.imageSmoothingEnabled = true;
		ctx.imageSmoothingQuality = 'high';

		if (currentMimeType === 'image/jpeg') {
			ctx.fillStyle = '#ffffff';
			ctx.fillRect(0, 0, targetW, targetH);
		}

		ctx.drawImage(originalImage, 0, 0, targetW, targetH);

		const thisRun = ++runId;
		setBusy(true);

		const quality = currentMimeType === 'image/png' ? undefined : currentQuality;

		canvas.toBlob(function (blob) {
			if (thisRun !== runId) {
				return;
			}
			setBusy(false);
			if (!blob) {
				showError('Compression failed in this browser. Try JPEG instead.');
				return;
			}
			currentBlob = blob;
			revokePreview();
			previewUrl = URL.createObjectURL(blob);
			previewImg.src = previewUrl;
			compSizeEl.textContent = formatBytes(blob.size);

			const savedPct = originalFileSize > 0
				? Math.round(((originalFileSize - blob.size) / originalFileSize) * 100)
				: 0;

			savingsEl.classList.toggle('is-worse', savedPct < 0);
			if (savedPct > 0) {
				savingsEl.textContent = '-' + savedPct + '%';
			} else if (savedPct < 0) {
				savingsEl.textContent = '+' + Math.abs(savedPct) + '%';
			} else {
				savingsEl.textContent = '0%';
			}

			if (downloadBtn) {
				downloadBtn.disabled = false;
			}
		}, currentMimeType, quality);
	}

	function resetToDrop() {
		window.clearTimeout(compressTimer);
		runId += 1;
		originalImage = null;
		currentBlob = null;
		revokePreview();
		previewImg.removeAttribute('src');
		fileInput.value = '';
		hide(editor, true);
		hide(drop, false);
		setBusy(false);
		showError('');
	}

	pickBtn.addEventListener('click', function (e) {
		e.stopPropagation();
		fileInput.click();
	});

	drop.addEventListener('click', function (e) {
		if (e.target.closest('[data-pick]')) {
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

	qualityRange.addEventListener('input', function (e) {
		const val = parseInt(e.target.value, 10);
		currentQuality = val / 100;
		qualityVal.textContent = val + '%';
		syncPresets(val);
		compressSoon();
	});

	presetBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			const val = parseInt(btn.dataset.preset, 10);
			qualityRange.value = String(val);
			currentQuality = val / 100;
			qualityVal.textContent = val + '%';
			syncPresets(val);
			compress();
		});
	});

	resizeBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			resizeBtns.forEach(function (b) {
				b.classList.remove('is-on');
			});
			btn.classList.add('is-on');
			const w = btn.dataset.w;
			currentMaxWidth = w === 'original' ? 'original' : parseInt(w, 10);
			compress();
		});
	});

	formatBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			formatBtns.forEach(function (b) {
				b.classList.remove('is-on');
			});
			btn.classList.add('is-on');
			currentMimeType = btn.dataset.fmt;
			compress();
		});
	});

	downloadBtn.addEventListener('click', function () {
		if (!currentBlob) {
			return;
		}
		const ext = currentMimeType === 'image/webp' ? '.webp' : (currentMimeType === 'image/png' ? '.png' : '.jpg');
		const a = document.createElement('a');
		const url = URL.createObjectURL(currentBlob);
		a.href = url;
		a.download = originalFileName + '-compressed' + ext;
		document.body.appendChild(a);
		a.click();
		document.body.removeChild(a);
		window.setTimeout(function () {
			URL.revokeObjectURL(url);
		}, 1500);
	});
})();
