(function () {
	'use strict';

	const root = document.querySelector('[data-ig-ssbg]');
	if (!root) {
		return;
	}

	const GRADIENTS = [
		'linear-gradient(135deg, #FF9A9E 0%, #FECFEF 100%)',
		'linear-gradient(120deg, #84fab0 0%, #8fd3f4 100%)',
		'linear-gradient(to right, #fa709a 0%, #fee140 100%)',
		'linear-gradient(to top, #4481eb 0%, #04befe 100%)',
		'linear-gradient(to right, #ffecd2 0%, #fcb69f 100%)',
		'linear-gradient(to top, #0fd850 0%, #f9f047 100%)',
		'linear-gradient(135deg, #06b6d4 0%, #2563eb 100%)',
		'linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%)',
		'linear-gradient(to right, #4facfe 0%, #00f2fe 100%)',
		'linear-gradient(to right, #43e97b 0%, #38f9d7 100%)',
		'#0f172a',
		'#ffffff',
		'transparent'
	];

	const drop = root.querySelector('[data-drop]');
	const editor = root.querySelector('[data-editor]');
	const preview = root.querySelector('[data-preview]');
	const shot = root.querySelector('[data-shot]');
	const img = root.querySelector('[data-ss-img]');
	const mac = root.querySelector('[data-mac]');
	const macBtn = root.querySelector('[data-toggle="mac"]');
	const swatches = root.querySelector('[data-swatches]');
	const downloadBtn = root.querySelector('[data-download]');
	const downloadLabel = root.querySelector('[data-download-label]');
	let background = GRADIENTS[0];
	let outputSize = 'Auto';
	let downloading = false;

	function hide(el, on) {
		if (!el) {
			return;
		}
		el.classList.toggle('is-hidden', on);
		el.hidden = on;
	}

	function isOn(btn) {
		return btn && btn.classList.contains('is-on');
	}

	GRADIENTS.forEach(function (grad, i) {
		const btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'ig-mk-swatch' + (i === 0 ? ' is-on' : '');
		if (grad === 'transparent') {
			btn.classList.add('is-checker');
			btn.textContent = '+';
		} else {
			btn.style.background = grad;
		}
		btn.addEventListener('click', function () {
			background = grad;
			swatches.querySelectorAll('.ig-mk-swatch').forEach(function (el) {
				el.classList.remove('is-on');
			});
			btn.classList.add('is-on');
			paint();
		});
		swatches.appendChild(btn);
	});

	function readRange(name) {
		return parseInt(root.querySelector('[data-range="' + name + '"]').value, 10) || 0;
	}

	function canvasBackground() {
		if (background === 'transparent') {
			return 'repeating-conic-gradient(#f0f0f0 0% 25%, #ffffff 0% 50%) 50% / 20px 20px';
		}
		return background;
	}

	function paint() {
		const pad = readRange('pad');
		const radius = readRange('radius');
		const shadow = readRange('shadow');
		const showMac = isOn(macBtn);
		root.querySelector('[data-val="pad"]').textContent = pad + '%';
		root.querySelector('[data-val="radius"]').textContent = radius + 'px';
		root.querySelector('[data-val="shadow"]').textContent = String(shadow);
		preview.style.padding = pad + '%';
		preview.style.background = canvasBackground();
		preview.style.width = outputSize !== 'Auto' ? '100%' : 'auto';
		preview.style.aspectRatio = ({ '1:1': '1 / 1', '4:5': '4 / 5', '16:9': '16 / 9', '9:16': '9 / 16' })[outputSize] || '';
		shot.classList.toggle('has-mac', showMac);
		shot.style.borderRadius = radius + 'px';
		shot.style.boxShadow = shadow > 0 ? '0 ' + (shadow / 2) + 'px ' + shadow + 'px rgba(0,0,0,0.22)' : 'none';
		hide(mac, !showMac);
	}

	function showEditor() {
		hide(drop, true);
		hide(editor, false);
		root.classList.add('is-editing');
		paint();
	}

	function showDrop() {
		hide(drop, false);
		hide(editor, true);
		root.classList.remove('is-editing');
		img.removeAttribute('src');
		root.querySelector('[data-upload]').value = '';
	}

	function handleFile(file) {
		if (!file || !String(file.type || '').startsWith('image/')) {
			return;
		}
		const reader = new FileReader();
		reader.onload = function () {
			img.src = reader.result;
			showEditor();
		};
		reader.readAsDataURL(file);
	}

	root.querySelector('[data-pick]').addEventListener('click', function () {
		root.querySelector('[data-upload]').click();
	});
	root.querySelector('[data-upload]').addEventListener('change', function (e) {
		handleFile(e.target.files && e.target.files[0]);
	});
	['dragover', 'dragleave', 'drop'].forEach(function (ev) {
		drop.addEventListener(ev, function (e) {
			e.preventDefault();
			drop.classList.toggle('is-drag', ev === 'dragover');
			if (ev === 'drop' && e.dataTransfer.files[0]) {
				handleFile(e.dataTransfer.files[0]);
			}
		});
	});
	window.addEventListener('paste', function (e) {
		if (!root.isConnected) {
			return;
		}
		const files = e.clipboardData && e.clipboardData.files;
		if (files && files[0]) {
			handleFile(files[0]);
		}
	});
	root.querySelector('[data-change]').addEventListener('click', showDrop);
	root.querySelectorAll('[data-range]').forEach(function (el) {
		el.addEventListener('input', paint);
	});

	function toggleMac() {
		macBtn.classList.toggle('is-on');
		macBtn.setAttribute('aria-checked', isOn(macBtn) ? 'true' : 'false');
		paint();
	}
	macBtn.addEventListener('click', function (e) {
		e.stopPropagation();
		toggleMac();
	});
	root.querySelector('.ig-ss-mac-row').addEventListener('click', function (e) {
		if (e.target.closest('.ig-fake-switch')) {
			return;
		}
		toggleMac();
	});

	root.querySelector('[data-sizes]').addEventListener('click', function (e) {
		const btn = e.target.closest('[data-size]');
		if (!btn) {
			return;
		}
		outputSize = btn.getAttribute('data-size');
		root.querySelectorAll('[data-size]').forEach(function (el) {
			el.classList.toggle('is-on', el === btn);
		});
		paint();
	});

	downloadBtn.addEventListener('click', function () {
		if (downloading) {
			return;
		}
		if (typeof htmlToImage === 'undefined') {
			window.alert('Download library failed to load. Refresh and try again.');
			return;
		}
		downloading = true;
		downloadBtn.disabled = true;
		downloadLabel.textContent = 'Generating...';
		const prevBg = preview.style.background;
		if (background === 'transparent') {
			preview.style.background = 'transparent';
		}
		htmlToImage.toPng(preview, {
			quality: 1,
			pixelRatio: 2,
			cacheBust: true,
			skipFonts: true,
			backgroundColor: background === 'transparent' ? 'rgba(0,0,0,0)' : undefined
		}).then(function (dataUrl) {
			const a = document.createElement('a');
			a.download = 'screenshot-bg-' + Date.now() + '.png';
			a.href = dataUrl;
			a.click();
		}).catch(function () {
			window.alert('Could not generate the graphic.');
		}).finally(function () {
			preview.style.background = prevBg;
			downloading = false;
			downloadBtn.disabled = false;
			downloadLabel.textContent = 'Download HD graphic';
		});
	});
})();
