(function () {
	'use strict';

	const root = document.querySelector('[data-ig-carousel]');
	if (!root) {
		return;
	}

	const MAX = 10;
	const TEMPLATES = {
		BOLD: { bg: '#ffffff', text: '#000000', font: 'sans-serif' },
		CYAN: { bg: '#06b6d4', text: '#ffffff', font: 'sans-serif' },
		SERIF: { bg: '#fdfbf7', text: '#1f2937', font: 'serif' },
		DARK: { bg: '#0f172a', text: '#ffffff', font: 'sans-serif' },
		BRUTALIST: { bg: '#facc15', text: '#000000', font: 'sans-serif', border: '4px solid #000', shadow: '8px 8px 0px #000' },
		PASTEL: { bg: '#ecfeff', text: '#0e7490', font: 'sans-serif' },
		OCEAN: { bg: '#0d9488', text: '#ffffff', font: 'sans-serif' }
	};

	const slideEl = root.querySelector('[data-slide]');
	const listEl = root.querySelector('[data-slides]');
	const hInput = root.querySelector('[data-headline]');
	const bInput = root.querySelector('[data-body]');
	let slides = [
		{ id: 's1', headline: '5 Hooks That Stop the Scroll', body: 'Swipe for the exact opening lines top creators use to triple their reach.' },
		{ id: 's2', headline: 'Save this for your next post', body: 'Hook 1: "I tried [Trend] so you don\'t have to."' }
	];
	let active = 0;
	let template = 'SERIF';
	let bgColor = 'default';
	let textColor = 'default';
	let align = 'center';
	let pageSize = '1080x1350';
	let exporting = false;

	try {
		const saved = JSON.parse(localStorage.getItem('ig_carousel_maker_data') || 'null');
		if (saved && saved.slides) {
			slides = saved.slides;
			template = saved.template || template;
			bgColor = saved.bgColor || bgColor;
			textColor = saved.textColor || textColor;
			if (saved.headlineSize) {
				root.querySelector('[data-hs]').value = saved.headlineSize;
			}
			if (saved.bodySize) {
				root.querySelector('[data-bs]').value = saved.bodySize;
			}
			align = saved.align || align;
			pageSize = saved.pageSize || pageSize;
			if (saved.showBadge === false) {
				root.querySelector('[data-toggle="badge"]').classList.remove('is-on');
			}
			if (saved.showArrow === false) {
				root.querySelector('[data-toggle="arrow"]').classList.remove('is-on');
			}
		}
	} catch (e) {
		/* ignore */
	}

	function hide(el, on) {
		if (!el) {
			return;
		}
		el.classList.toggle('is-hidden', on);
		el.hidden = on;
	}

	function colors() {
		const t = TEMPLATES[template];
		return {
			bg: bgColor === 'default' ? t.bg : bgColor,
			text: textColor === 'default' ? t.text : textColor,
			font: t.font,
			border: t.border || '',
			shadow: t.shadow || 'none'
		};
	}

	function persist() {
		try {
			localStorage.setItem('ig_carousel_maker_data', JSON.stringify({
				slides: slides,
				template: template,
				bgColor: bgColor,
				textColor: textColor,
				headlineSize: parseInt(root.querySelector('[data-hs]').value, 10),
				bodySize: parseInt(root.querySelector('[data-bs]').value, 10),
				align: align,
				pageSize: pageSize,
				showBadge: root.querySelector('[data-toggle="badge"]').classList.contains('is-on'),
				showArrow: root.querySelector('[data-toggle="arrow"]').classList.contains('is-on')
			}));
		} catch (e) {
			/* ignore */
		}
	}

	function renderList() {
		listEl.innerHTML = '';
		slides.forEach(function (s, i) {
			const item = document.createElement('div');
			item.className = 'ig-car-item' + (i === active ? ' is-on' : '');
			item.innerHTML = '<div class="ig-car-item-top"><span>' + (i + 1) + '</span><strong></strong></div><div class="ig-car-item-btns">' +
				'<button type="button" data-up aria-label="Move up"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 19V5"></path><polyline points="5 12 12 5 19 12"></polyline></svg></button>' +
				'<button type="button" data-down aria-label="Move down"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14"></path><polyline points="19 12 12 19 5 12"></polyline></svg></button>' +
				'<button type="button" data-dup aria-label="Duplicate"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button>' +
				'<button type="button" class="is-del" data-del aria-label="Delete"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>' +
				'</div>';
			item.querySelector('strong').textContent = s.headline || 'Empty slide';
			if (i === 0) {
				item.querySelector('[data-up]').disabled = true;
			}
			if (i === slides.length - 1) {
				item.querySelector('[data-down]').disabled = true;
			}
			if (slides.length <= 1) {
				item.querySelector('[data-del]').disabled = true;
			}
			item.addEventListener('click', function () {
				active = i;
				paint();
			});
			item.querySelector('[data-up]').addEventListener('click', function (e) {
				e.stopPropagation();
				move(i, -1);
			});
			item.querySelector('[data-down]').addEventListener('click', function (e) {
				e.stopPropagation();
				move(i, 1);
			});
			item.querySelector('[data-dup]').addEventListener('click', function (e) {
				e.stopPropagation();
				if (slides.length >= MAX) {
					return;
				}
				slides.splice(i + 1, 0, { id: 's' + Date.now(), headline: s.headline, body: s.body });
				active = i + 1;
				paint();
			});
			item.querySelector('[data-del]').addEventListener('click', function (e) {
				e.stopPropagation();
				if (slides.length <= 1) {
					return;
				}
				slides.splice(i, 1);
				if (active >= slides.length) {
					active = slides.length - 1;
				}
				paint();
			});
			listEl.appendChild(item);
		});
	}

	function move(i, dir) {
		const j = i + dir;
		if (j < 0 || j >= slides.length) {
			return;
		}
		const t = slides[i];
		slides[i] = slides[j];
		slides[j] = t;
		if (active === i) {
			active = j;
		} else if (active === j) {
			active = i;
		}
		paint();
	}

	function paint(opts) {
		opts = opts || {};
		const s = slides[active];
		const c = colors();
		const hs = parseInt(root.querySelector('[data-hs]').value, 10);
		const bs = parseInt(root.querySelector('[data-bs]').value, 10);
		const showBadge = root.querySelector('[data-toggle="badge"]').classList.contains('is-on');
		const showArrow = root.querySelector('[data-toggle="arrow"]').classList.contains('is-on');
		if (document.activeElement !== hInput) {
			hInput.value = s.headline;
		}
		if (document.activeElement !== bInput) {
			bInput.value = s.body;
		}
		root.querySelector('[data-slide-count]').textContent = slides.length + '/' + MAX;
		root.querySelector('[data-pager]').textContent = 'Slide ' + (active + 1) + ' of ' + slides.length;
		root.querySelector('[data-val="hs"]').textContent = hs + 'px';
		root.querySelector('[data-val="bs"]').textContent = bs + 'px';
		slideEl.style.backgroundColor = c.bg;
		slideEl.style.color = c.text;
		slideEl.style.fontFamily = c.font === 'serif' ? 'Georgia, serif' : 'Manrope, sans-serif';
		slideEl.style.border = c.border || 'none';
		slideEl.style.boxShadow = c.shadow;
		slideEl.style.aspectRatio = pageSize === '1080x1350' ? '4 / 5' : '1 / 1';
		slideEl.style.alignItems = align === 'left' ? 'flex-start' : 'center';
		slideEl.style.textAlign = align;
		root.querySelector('[data-out-h]').textContent = s.headline;
		root.querySelector('[data-out-h]').style.fontSize = (hs * 0.4) + 'px';
		root.querySelector('[data-out-b]').textContent = s.body;
		root.querySelector('[data-out-b]').style.fontSize = (bs * 0.4) + 'px';
		const badge = root.querySelector('[data-badge]');
		hide(badge, !showBadge);
		badge.textContent = (active + 1) + '/' + slides.length;
		badge.style.left = align === 'left' ? '24px' : '50%';
		badge.style.transform = align === 'center' ? 'translateX(-50%)' : 'none';
		hide(root.querySelector('[data-arrow]'), !(showArrow && active < slides.length - 1));
		if (document.activeElement !== root.querySelector('[data-bg]')) {
			root.querySelector('[data-bg]').value = c.bg;
		}
		if (document.activeElement !== root.querySelector('[data-fg]')) {
			root.querySelector('[data-fg]').value = c.text;
		}
		root.querySelectorAll('[data-align]').forEach(function (btn) {
			btn.classList.toggle('is-on', btn.getAttribute('data-align') === align);
		});
		root.querySelectorAll('[data-size]').forEach(function (btn) {
			btn.classList.toggle('is-on', btn.getAttribute('data-size') === pageSize);
		});
		root.querySelectorAll('[data-temp]').forEach(function (btn) {
			btn.classList.toggle('is-on', btn.getAttribute('data-temp') === template);
		});
		if (!opts.skipList) {
			renderList();
		}
		persist();
	}

	const tempWrap = root.querySelector('[data-templates]');
	Object.keys(TEMPLATES).forEach(function (key) {
		const def = TEMPLATES[key];
		const btn = document.createElement('button');
		btn.type = 'button';
		btn.setAttribute('data-temp', key);
		btn.textContent = key;
		btn.style.background = def.bg;
		btn.style.color = def.text;
		btn.addEventListener('click', function () {
			template = key;
			bgColor = 'default';
			textColor = 'default';
			paint();
		});
		tempWrap.appendChild(btn);
	});

	hInput.addEventListener('input', function () {
		slides[active].headline = hInput.value;
		paint({ skipList: true });
		const titles = listEl.querySelectorAll('.ig-car-item-top strong');
		if (titles[active]) {
			titles[active].textContent = hInput.value || 'Empty slide';
		}
	});
	bInput.addEventListener('input', function () {
		slides[active].body = bInput.value;
		paint({ skipList: true });
	});
	root.querySelector('[data-add]').addEventListener('click', function () {
		if (slides.length >= MAX) {
			return;
		}
		slides.push({ id: 's' + Date.now(), headline: 'New slide', body: 'Your text here' });
		active = slides.length - 1;
		paint();
	});
	root.querySelector('[data-start-over]').addEventListener('click', function () {
		if (window.confirm('Clear everything and start over?')) {
			slides = [{ id: 's' + Date.now(), headline: 'Headline', body: 'Body text' }];
			active = 0;
			paint();
		}
	});
	root.querySelector('[data-prev]').addEventListener('click', function () {
		active = Math.max(0, active - 1);
		paint();
	});
	root.querySelector('[data-next]').addEventListener('click', function () {
		active = Math.min(slides.length - 1, active + 1);
		paint();
	});
	root.querySelector('[data-hs]').addEventListener('input', paint);
	root.querySelector('[data-bs]').addEventListener('input', paint);
	root.querySelectorAll('[data-align]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			align = btn.getAttribute('data-align');
			paint();
		});
	});
	root.querySelectorAll('[data-size]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			pageSize = btn.getAttribute('data-size');
			paint();
		});
	});
	root.querySelectorAll('[data-toggle]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			btn.classList.toggle('is-on');
			btn.setAttribute('aria-checked', btn.classList.contains('is-on') ? 'true' : 'false');
			paint();
		});
	});
	root.querySelector('[data-bg]').addEventListener('input', function () {
		bgColor = this.value;
		paint();
	});
	root.querySelector('[data-fg]').addEventListener('input', function () {
		textColor = this.value;
		paint();
	});
	root.querySelector('[data-bg-reset]').addEventListener('click', function () {
		bgColor = 'default';
		paint();
	});
	root.querySelector('[data-fg-reset]').addEventListener('click', function () {
		textColor = 'default';
		paint();
	});

	root.querySelector('[data-dl-one]').addEventListener('click', function () {
		if (exporting) {
			return;
		}
		if (typeof htmlToImage === 'undefined') {
			window.alert('Download library failed to load. Refresh and try again.');
			return;
		}
		exporting = true;
		const rect = slideEl.getBoundingClientRect();
		const ratio = Math.max(1, 1080 / Math.max(rect.width, 1));
		htmlToImage.toPng(slideEl, {
			pixelRatio: ratio,
			quality: 1,
			cacheBust: true,
			skipFonts: true
		}).then(function (dataUrl) {
			const a = document.createElement('a');
			a.download = 'slide_' + (active + 1) + '.png';
			a.href = dataUrl;
			a.click();
		}).catch(function () {
			window.alert('Could not export this slide.');
		}).finally(function () {
			exporting = false;
		});
	});

	root.querySelector('[data-dl-all]').addEventListener('click', async function () {
		if (exporting || typeof htmlToImage === 'undefined' || typeof JSZip === 'undefined') {
			window.alert('Export libraries failed to load. Refresh and try again.');
			return;
		}
		exporting = true;
		const zipLabel = root.querySelector('[data-zip-label]');
		zipLabel.textContent = 'Zipping...';
		try {
			const zip = new JSZip();
			const container = document.createElement('div');
			container.style.cssText = 'position:absolute;left:-9999px;top:0;';
			document.body.appendChild(container);
			const c = colors();
			const ratio = pageSize === '1080x1350' ? 4 / 5 : 1;
			const renderWidth = 500;
			const renderHeight = renderWidth / ratio;
			const hs = parseInt(root.querySelector('[data-hs]').value, 10);
			const bs = parseInt(root.querySelector('[data-bs]').value, 10);
			const showBadge = root.querySelector('[data-toggle="badge"]').classList.contains('is-on');
			const showArrow = root.querySelector('[data-toggle="arrow"]').classList.contains('is-on');
			for (let i = 0; i < slides.length; i++) {
				const s = slides[i];
				const div = document.createElement('div');
				div.style.cssText = 'width:' + renderWidth + 'px;height:' + renderHeight + 'px;background:' + c.bg + ';color:' + c.text + ';font-family:' + (c.font === 'serif' ? 'Georgia,serif' : 'sans-serif') + ';display:flex;flex-direction:column;justify-content:center;align-items:' + (align === 'left' ? 'flex-start' : 'center') + ';padding:40px;box-sizing:border-box;position:relative;text-align:' + align + ';' + (c.border ? 'border:' + c.border + ';box-shadow:' + c.shadow + ';' : '');
				const h1 = document.createElement('h1');
				h1.textContent = s.headline;
				h1.style.cssText = 'font-size:' + ((hs / 1080) * renderWidth) + 'px;font-weight:900;margin:0 0 20px;line-height:1.2;word-break:break-word;';
				const p = document.createElement('p');
				p.textContent = s.body;
				p.style.cssText = 'font-size:' + ((bs / 1080) * renderWidth) + 'px;margin:0;line-height:1.5;white-space:pre-wrap;word-break:break-word;';
				div.appendChild(h1);
				div.appendChild(p);
				if (showBadge) {
					const badge = document.createElement('div');
					badge.textContent = (i + 1) + '/' + slides.length;
					badge.style.cssText = 'position:absolute;bottom:30px;left:' + (align === 'left' ? '40px' : '50%') + ';' + (align === 'center' ? 'transform:translateX(-50%);' : '') + 'background:rgba(0,0,0,0.1);padding:4px 12px;border-radius:20px;font-size:8px;font-weight:700;';
					div.appendChild(badge);
				}
				if (showArrow && i < slides.length - 1) {
					const arrow = document.createElement('div');
					arrow.textContent = '→';
					arrow.style.cssText = 'position:absolute;bottom:30px;right:40px;font-size:16px;font-weight:700;';
					div.appendChild(arrow);
				}
				container.appendChild(div);
				const dataUrl = await htmlToImage.toPng(div, {
					pixelRatio: 1080 / renderWidth,
					quality: 1,
					cacheBust: true,
					skipFonts: true
				});
				zip.file('slide_' + (i + 1) + '.png', dataUrl.replace(/^data:image\/(png|jpeg|jpg);base64,/, ''), { base64: true });
			}
			document.body.removeChild(container);
			const blob = await zip.generateAsync({ type: 'blob' });
			const a = document.createElement('a');
			a.href = URL.createObjectURL(blob);
			a.download = 'instagram_carousel_' + Date.now() + '.zip';
			a.click();
			URL.revokeObjectURL(a.href);
		} catch (err) {
			window.alert('Error generating slides.');
		} finally {
			exporting = false;
			zipLabel.textContent = 'Download all';
		}
	});

	paint();
})();
