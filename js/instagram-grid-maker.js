(function () {
	'use strict';

	const root = document.querySelector('[data-ig-grid]');
	if (!root) {
		return;
	}

	const drop = root.querySelector('[data-drop]');
	const editor = root.querySelector('[data-editor]');
	const vis = root.querySelector('[data-grid-vis]');
	const ratioEl = root.querySelector('[data-ratio]');
	const upload = root.querySelector('[data-upload]');
	const downloadBtn = root.querySelector('[data-download]');
	const downloadLabel = root.querySelector('[data-download-label]');
	let imageUrl = '';
	let originalImage = null;
	let format = '3x3';
	let processing = false;

	function hide(el, on) {
		if (!el) {
			return;
		}
		el.classList.toggle('is-hidden', on);
		el.hidden = on;
	}

	function dims(fmt) {
		const map = { '3x3': [3, 3], '2x2': [2, 2], '2x3': [2, 3], '3x2': [3, 2] };
		return map[fmt] || [3, 3];
	}

	function paintGrid() {
		const d = dims(format);
		const cols = d[0];
		const rows = d[1];
		const cellRatio = parseFloat(ratioEl.value) || 1;
		vis.style.gridTemplateColumns = 'repeat(' + cols + ', 1fr)';
		vis.style.gridTemplateRows = 'repeat(' + rows + ', 1fr)';
		vis.style.aspectRatio = String((cols * cellRatio) / rows);
		vis.innerHTML = '';
		if (imageUrl) {
			const bg = document.createElement('img');
			bg.src = imageUrl;
			bg.alt = '';
			vis.appendChild(bg);
		}
		const total = cols * rows;
		for (let i = 0; i < total; i++) {
			const cell = document.createElement('div');
			cell.className = 'ig-mk-grid-cell';
			cell.innerHTML = '<span>' + (i + 1) + '</span>';
			vis.appendChild(cell);
		}
	}

	function showEditor() {
		hide(drop, true);
		hide(editor, false);
		paintGrid();
	}

	function showDrop() {
		hide(editor, true);
		hide(drop, false);
		imageUrl = '';
		originalImage = null;
		if (upload) {
			upload.value = '';
		}
		vis.innerHTML = '';
	}

	function handleFile(file) {
		if (!file || !file.type || file.type.indexOf('image/') !== 0) {
			return;
		}
		const reader = new FileReader();
		reader.onload = function () {
			imageUrl = reader.result;
			const img = new Image();
			img.onload = function () {
				originalImage = img;
				showEditor();
			};
			img.onerror = function () {
				window.alert('Could not read that image. Try JPG or PNG.');
			};
			img.src = imageUrl;
		};
		reader.readAsDataURL(file);
	}

	root.querySelector('[data-pick]').addEventListener('click', function (e) {
		e.stopPropagation();
		upload.click();
	});
	drop.addEventListener('click', function (e) {
		if (e.target.closest('[data-pick]') || e.target.closest('input')) {
			return;
		}
		upload.click();
	});
	upload.addEventListener('change', function (e) {
		handleFile(e.target.files && e.target.files[0]);
	});
	['dragover', 'dragleave', 'drop'].forEach(function (ev) {
		drop.addEventListener(ev, function (e) {
			e.preventDefault();
			drop.classList.toggle('is-drag', ev !== 'dragleave' && ev !== 'drop');
			if (ev === 'drop' && e.dataTransfer.files[0]) {
				handleFile(e.dataTransfer.files[0]);
			}
		});
	});
	window.addEventListener('paste', function (e) {
		if (!root.offsetParent) {
			return;
		}
		const files = e.clipboardData && e.clipboardData.files;
		if (files && files[0]) {
			handleFile(files[0]);
		}
	});
	root.querySelector('[data-change]').addEventListener('click', showDrop);
	ratioEl.addEventListener('change', paintGrid);
	(function setupRatioSelect() {
		const wrap = root.querySelector('[data-ratio-wrap]');
		const btn = root.querySelector('[data-ratio-btn]');
		const menu = root.querySelector('[data-ratio-menu]');
		const label = root.querySelector('[data-ratio-label]');
		if (!wrap || !btn || !menu || !label) {
			return;
		}
		function setOpen(on) {
			hide(menu, !on);
			wrap.classList.toggle('is-open', on);
			btn.setAttribute('aria-expanded', on ? 'true' : 'false');
		}
		function setRatio(value) {
			ratioEl.value = value;
			menu.querySelectorAll('[data-ratio-opt]').forEach(function (opt) {
				const on = opt.getAttribute('data-ratio-opt') === value;
				opt.classList.toggle('is-on', on);
				if (on) {
					label.textContent = opt.querySelector('strong').textContent;
				}
			});
			setOpen(false);
			paintGrid();
		}
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			setOpen(menu.classList.contains('is-hidden'));
		});
		menu.addEventListener('click', function (e) {
			const opt = e.target.closest('[data-ratio-opt]');
			if (!opt) {
				return;
			}
			setRatio(opt.getAttribute('data-ratio-opt'));
		});
		document.addEventListener('click', function (e) {
			if (!wrap.contains(e.target)) {
				setOpen(false);
			}
		});
	})();
	root.querySelector('[data-formats]').addEventListener('click', function (e) {
		const btn = e.target.closest('[data-fmt]');
		if (!btn) {
			return;
		}
		format = btn.getAttribute('data-fmt');
		root.querySelectorAll('[data-fmt]').forEach(function (el) {
			el.classList.toggle('is-on', el === btn);
		});
		paintGrid();
	});

	downloadBtn.addEventListener('click', function () {
		if (!originalImage || processing) {
			return;
		}
		if (typeof JSZip === 'undefined') {
			window.alert('ZIP library failed to load. Refresh and try again.');
			return;
		}
		processing = true;
		downloadBtn.disabled = true;
		downloadLabel.textContent = 'Processing...';
		const d = dims(format);
		const cols = d[0];
		const rows = d[1];
		const cellRatio = parseFloat(ratioEl.value) || 1;
		const targetRatio = (cols / rows) * cellRatio;
		const imgRatio = originalImage.width / originalImage.height;
		let cropW = originalImage.width;
		let cropH = originalImage.height;
		let offsetX = 0;
		let offsetY = 0;
		if (imgRatio > targetRatio) {
			cropW = originalImage.height * targetRatio;
			offsetX = (originalImage.width - cropW) / 2;
		} else if (imgRatio < targetRatio) {
			cropH = originalImage.width / targetRatio;
			offsetY = (originalImage.height - cropH) / 2;
		}
		const srcCellW = cropW / cols;
		const srcCellH = cropH / rows;
		let outW = Math.max(1, Math.round(srcCellW));
		let outH = Math.max(1, Math.round(srcCellH));
		const maxSide = 1080;
		if (outW > maxSide || outH > maxSide) {
			const scale = maxSide / Math.max(outW, outH);
			outW = Math.max(1, Math.round(outW * scale));
			outH = Math.max(1, Math.round(outH * scale));
		}
		const canvas = document.createElement('canvas');
		canvas.width = outW;
		canvas.height = outH;
		const ctx = canvas.getContext('2d');
		const zip = new JSZip();
		let counter = 1;
		for (let r = 0; r < rows; r++) {
			for (let c = 0; c < cols; c++) {
				ctx.clearRect(0, 0, outW, outH);
				ctx.drawImage(
					originalImage,
					offsetX + c * srcCellW,
					offsetY + r * srcCellH,
					srcCellW,
					srcCellH,
					0,
					0,
					outW,
					outH
				);
				const dataUrl = canvas.toDataURL('image/jpeg', 0.95);
				zip.file('grid_piece_' + counter + '.jpg', dataUrl.replace(/^data:image\/(png|jpeg|jpg);base64,/, ''), { base64: true });
				counter += 1;
			}
		}
		zip.generateAsync({ type: 'blob' }).then(function (blob) {
			const a = document.createElement('a');
			a.href = URL.createObjectURL(blob);
			a.download = 'instagram_grid_' + format + '.zip';
			a.click();
			URL.revokeObjectURL(a.href);
		}).catch(function () {
			window.alert('Something went wrong while generating the grid.');
		}).finally(function () {
			processing = false;
			downloadBtn.disabled = false;
			downloadLabel.textContent = 'Download ZIP archive';
		});
	});

	hide(editor, true);
	hide(drop, false);
	root.querySelectorAll('.ig-grid-mini').forEach(function (el) {
		const c = parseInt(getComputedStyle(el).getPropertyValue('--c'), 10) || 3;
		const r = parseInt(getComputedStyle(el).getPropertyValue('--r'), 10) || 3;
		el.innerHTML = '';
		let i = 0;
		const total = c * r;
		for (i = 0; i < total; i++) {
			el.appendChild(document.createElement('b'));
		}
	});
})();
