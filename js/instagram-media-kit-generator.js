(function () {
	'use strict';

	const root = document.querySelector('[data-ig-kit]');
	if (!root) {
		return;
	}

	const preview = root.querySelector('[data-preview]');
	const servicesEl = root.querySelector('[data-services]');
	const engInput = root.querySelector('[data-field="engagement"]');
	let photoUrl = '';
	let manualEng = null;
	let services = [
		{ id: 1, name: 'Sponsored Feed Post', price: '250' },
		{ id: 2, name: 'Instagram Reel', price: '340' },
		{ id: 3, name: 'Story Set (3 frames)', price: '150' }
	];

	const CHAR_LIMITS = {
		fullName: 20,
		handle: 25,
		niche: 20,
		location: 20
	};
	const BIO_MAX_WORDS = 50;
	const bioField = root.querySelector('[data-field="bio"]');
	const bioCount = root.querySelector('[data-bio-count]');

	function val(name) {
		const el = root.querySelector('[data-field="' + name + '"]');
		return el ? el.value : '';
	}

	function wordList(text) {
		return String(text || '').trim().split(/\s+/).filter(Boolean);
	}

	function clampBio(el) {
		const words = wordList(el.value);
		if (words.length > BIO_MAX_WORDS) {
			el.value = words.slice(0, BIO_MAX_WORDS).join(' ');
		}
		if (bioCount) {
			bioCount.textContent = String(wordList(el.value).length);
		}
	}

	function clampChars(el, max) {
		if (el.value.length > max) {
			el.value = el.value.slice(0, max);
		}
	}

	function fmt(num) {
		const n = parseFloat(num);
		if (isNaN(n)) {
			return '0';
		}
		if (n >= 1000000) {
			return (n / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
		}
		if (n >= 1000) {
			return (n / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
		}
		return String(n);
	}

	function computedEng() {
		const f = parseFloat(val('followers')) || 0;
		const l = parseFloat(val('avgLikes')) || 0;
		const c = parseFloat(val('avgComments')) || 0;
		if (!f) {
			return '0.00';
		}
		return (((l + c) / f) * 100).toFixed(2);
	}

	function setOut(key, text) {
		root.querySelectorAll('[data-out="' + key + '"]').forEach(function (el) {
			el.textContent = text;
		});
	}

	function renderServices() {
		servicesEl.innerHTML = '';
		services.forEach(function (s) {
			const row = document.createElement('div');
			row.className = 'ig-kit-svc';
			row.innerHTML = '<input class="ig-fake-input" type="text" placeholder="Service name"><input class="ig-fake-input" type="text" placeholder="Rate ($)"><button class="ig-fake-ghost" type="button" aria-label="Remove">×</button>';
			const inputs = row.querySelectorAll('input');
			inputs[0].value = s.name;
			inputs[1].value = s.price;
			inputs[0].addEventListener('input', function () {
				s.name = inputs[0].value;
				paint();
			});
			inputs[1].addEventListener('input', function () {
				s.price = inputs[1].value;
				paint();
			});
			row.querySelector('button').addEventListener('click', function () {
				services = services.filter(function (x) {
					return x.id !== s.id;
				});
				renderServices();
				paint();
			});
			servicesEl.appendChild(row);
		});
	}

	function paint() {
		const accent = root.querySelector('[data-accent]').value;
		root.querySelector('[data-accent-hex]').textContent = accent;
		preview.style.setProperty('--kit-accent', accent);
		const f = parseInt(root.querySelector('[data-range="female"]').value, 10) || 0;
		const m = parseInt(root.querySelector('[data-range="male"]').value, 10) || 0;
		const o = parseInt(root.querySelector('[data-range="other"]').value, 10) || 0;
		root.querySelector('[data-val="female"]').textContent = f + '%';
		root.querySelector('[data-val="male"]').textContent = m + '%';
		root.querySelector('[data-val="other"]').textContent = o + '%';
		const total = f + m + o;
		const nF = total ? Math.round((f / total) * 100) : 0;
		const nM = total ? Math.round((m / total) * 100) : 0;
		const nO = total ? 100 - nF - nM : 0;
		const eng = manualEng !== null ? manualEng : computedEng();
		if (document.activeElement !== engInput) {
			engInput.value = eng;
		}
		['fullName', 'handle', 'niche', 'location', 'bio', 'email', 'ageRange'].forEach(function (k) {
			setOut(k, val(k));
		});
		setOut('followersFmt', fmt(val('followers')));
		setOut('likesFmt', fmt(val('avgLikes')));
		setOut('commentsFmt', fmt(val('avgComments')));
		setOut('viewsFmt', fmt(val('avgReelViews')));
		setOut('eng', eng + '%');
		setOut('nFemale', nF + '%');
		setOut('nMale', nM + '%');
		setOut('nOther', nO + '%');
		root.querySelector('[data-bar="female"]').style.width = nF + '%';
		root.querySelector('[data-bar="male"]').style.width = nM + '%';
		root.querySelector('[data-bar="other"]').style.width = nO + '%';
		const photo = root.querySelector('[data-photo]');
		const kitHeader = root.querySelector('[data-kit-header]');
		if (photoUrl) {
			photo.classList.remove('is-hidden');
			photo.hidden = false;
			photo.querySelector('img').src = photoUrl;
			if (kitHeader) {
				kitHeader.classList.add('has-photo');
			}
		} else {
			photo.classList.add('is-hidden');
			photo.hidden = true;
			if (kitHeader) {
				kitHeader.classList.remove('has-photo');
			}
		}
		const locWrap = root.querySelector('[data-locs]');
		locWrap.innerHTML = '';
		val('locations').split(',').forEach(function (loc) {
			const t = loc.trim();
			if (!t) {
				return;
			}
			const span = document.createElement('span');
			span.textContent = t;
			locWrap.appendChild(span);
		});
		const brandWrap = root.querySelector('[data-brands]');
		brandWrap.innerHTML = '';
		val('brands').split(',').forEach(function (b) {
			const t = b.trim();
			if (!t) {
				return;
			}
			const div = document.createElement('div');
			div.textContent = t;
			brandWrap.appendChild(div);
		});
		const svcOut = root.querySelector('[data-svc-out]');
		svcOut.innerHTML = '';
		services.forEach(function (s) {
			if (!s.name) {
				return;
			}
			const row = document.createElement('div');
			row.className = 'ig-kit-svc-out';
			row.innerHTML = '<span></span><strong></strong>';
			row.querySelector('span').textContent = s.name;
			row.querySelector('strong').textContent = '$' + s.price;
			svcOut.appendChild(row);
		});
	}

	root.querySelectorAll('[data-field]').forEach(function (el) {
		el.addEventListener('input', function () {
			const field = el.getAttribute('data-field');
			if (CHAR_LIMITS[field]) {
				clampChars(el, CHAR_LIMITS[field]);
			}
			if (field === 'bio') {
				clampBio(el);
			}
			if (field === 'engagement') {
				manualEng = el.value;
			}
			paint();
		});
		el.addEventListener('paste', function () {
			window.setTimeout(function () {
				const field = el.getAttribute('data-field');
				if (CHAR_LIMITS[field]) {
					clampChars(el, CHAR_LIMITS[field]);
				}
				if (field === 'bio') {
					clampBio(el);
				}
				paint();
			}, 0);
		});
	});
	if (bioField) {
		clampBio(bioField);
		bioField.addEventListener('keydown', function (e) {
			const pass = e.ctrlKey || e.metaKey || e.altKey || e.key === 'Backspace' || e.key === 'Delete' || e.key === 'Tab' || e.key.indexOf('Arrow') === 0 || e.key === 'Home' || e.key === 'End';
			if (pass) {
				return;
			}
			if (wordList(bioField.value).length < BIO_MAX_WORDS) {
				return;
			}
			if (bioField.selectionStart !== bioField.selectionEnd) {
				return;
			}
			if (e.key === ' ' || e.key === 'Enter') {
				e.preventDefault();
				return;
			}
			if (/\s$/.test(bioField.value) && bioField.selectionStart === bioField.value.length) {
				e.preventDefault();
			}
		});
	}
	root.querySelectorAll('[data-range]').forEach(function (el) {
		el.addEventListener('input', paint);
	});
	root.querySelector('[data-accent]').addEventListener('input', paint);
	root.querySelector('[data-reset-eng]').addEventListener('click', function () {
		manualEng = null;
		paint();
	});
	root.querySelector('[data-add-service]').addEventListener('click', function () {
		services.push({ id: Date.now(), name: '', price: '' });
		renderServices();
		paint();
	});
	root.querySelector('[data-pick]').addEventListener('click', function () {
		root.querySelector('[data-upload]').click();
	});
	root.querySelector('[data-upload]').addEventListener('change', function (e) {
		const file = e.target.files && e.target.files[0];
		if (!file) {
			return;
		}
		const reader = new FileReader();
		reader.onload = function () {
			photoUrl = reader.result;
			paint();
		};
		reader.readAsDataURL(file);
	});
	root.querySelector('[data-reset-photo]').addEventListener('click', function () {
		photoUrl = '';
		root.querySelector('[data-upload]').value = '';
		paint();
	});

	function captureKitPng() {
		return new Promise(function (resolve, reject) {
			if (typeof htmlToImage === 'undefined') {
				reject(new Error('missing-lib'));
				return;
			}
			const w = Math.max(preview.offsetWidth, 640);
			const clone = preview.cloneNode(true);
			clone.querySelectorAll('[hidden], .is-hidden').forEach(function (el) {
				el.remove();
			});
			clone.querySelectorAll('img').forEach(function (img) {
				const src = img.getAttribute('src') || '';
				if (!src || src === window.location.href) {
					img.remove();
				}
			});
			const host = document.createElement('div');
			host.setAttribute('aria-hidden', 'true');
			host.style.cssText = 'position:fixed;left:0;top:0;z-index:-1;opacity:0;pointer-events:none;width:' + w + 'px;';
			clone.style.width = w + 'px';
			clone.style.maxWidth = 'none';
			clone.style.margin = '0';
			clone.style.boxShadow = 'none';
			clone.style.setProperty('--kit-accent', preview.style.getPropertyValue('--kit-accent') || '#06b6d4');
			host.appendChild(clone);
			document.body.appendChild(host);
			const opts = {
				quality: 1,
				pixelRatio: 2,
				cacheBust: true,
				backgroundColor: '#ffffff',
				skipFonts: true
			};
			const cleanup = function () {
				if (host.parentNode) {
					host.parentNode.removeChild(host);
				}
			};
			const liveOpts = {
				quality: 1,
				pixelRatio: 2,
				cacheBust: true,
				backgroundColor: '#ffffff',
				skipFonts: true,
				filter: function (node) {
					if (!node || !node.classList) {
						return true;
					}
					if (node.classList.contains('is-hidden') || node.hidden) {
						return false;
					}
					return true;
				}
			};
			htmlToImage.toPng(clone, opts).then(function (dataUrl) {
				cleanup();
				resolve(dataUrl);
			}).catch(function () {
				htmlToImage.toPng(preview, liveOpts).then(function (dataUrl) {
					cleanup();
					resolve(dataUrl);
				}).catch(function () {
					htmlToImage.toJpeg(preview, liveOpts).then(function (dataUrl) {
						cleanup();
						resolve(dataUrl);
					}).catch(function (err) {
						cleanup();
						reject(err);
					});
				});
			});
		});
	}

	function withFonts(fn) {
		if (document.fonts && document.fonts.ready) {
			document.fonts.ready.then(fn).catch(fn);
		} else {
			fn();
		}
	}

	const printBtn = root.querySelector('[data-print]');
	const printLabel = root.querySelector('[data-print-label]');
	const downloadBtn = root.querySelector('[data-download]');
	const downloadLabel = root.querySelector('[data-download-label]');
	let printing = false;
	let downloading = false;
	printBtn.addEventListener('click', function () {
		if (printing || downloading) {
			return;
		}
		printing = true;
		printBtn.disabled = true;
		printLabel.textContent = 'Preparing...';
		withFonts(function () {
			captureKitPng().then(function (dataUrl) {
				const frame = document.createElement('iframe');
				frame.setAttribute('aria-hidden', 'true');
				frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
				document.body.appendChild(frame);
				const doc = frame.contentWindow.document;
				doc.open();
				doc.write('<!DOCTYPE html><html><head><title>Creator media kit</title><style>@page{size:A4;margin:12mm}html,body{margin:0;background:#fff}img{display:block;width:100%;height:auto}</style></head><body><img src="' + dataUrl + '" alt="Creator media kit"></body></html>');
				doc.close();
				const img = doc.querySelector('img');
				const goPrint = function () {
					frame.contentWindow.focus();
					frame.contentWindow.print();
					window.setTimeout(function () {
						if (frame.parentNode) {
							frame.parentNode.removeChild(frame);
						}
					}, 800);
				};
				if (img.complete) {
					goPrint();
				} else {
					img.onload = goPrint;
					img.onerror = goPrint;
				}
			}).catch(function () {
				document.body.classList.add('ig-kit-print-only');
				window.print();
				window.setTimeout(function () {
					document.body.classList.remove('ig-kit-print-only');
				}, 500);
			}).finally(function () {
				printing = false;
				printBtn.disabled = false;
				printLabel.textContent = 'Save as PDF';
			});
		});
	});
	downloadBtn.addEventListener('click', function () {
		if (downloading || printing) {
			return;
		}
		downloading = true;
		downloadBtn.disabled = true;
		downloadLabel.textContent = 'Generating...';
		withFonts(function () {
			captureKitPng().then(function (dataUrl) {
				const a = document.createElement('a');
				a.download = 'media-kit-' + Date.now() + '.png';
				a.href = dataUrl;
				a.click();
			}).catch(function () {
				window.alert('Could not generate the kit image.');
			}).finally(function () {
				downloading = false;
				downloadBtn.disabled = false;
				downloadLabel.textContent = 'Download kit PNG';
			});
		});
	});
	const copyBtn = root.querySelector('[data-copy]');
	let copyTimer = null;
	copyBtn.addEventListener('click', function () {
		const text = [
			'Media Kit for ' + val('fullName') + ' (' + val('handle') + ')',
			val('niche') + ' | ' + val('location'),
			'',
			'Bio:',
			val('bio'),
			'',
			'Stats:',
			'Followers: ' + val('followers'),
			'Engagement Rate: ' + (manualEng !== null ? manualEng : computedEng()) + '%',
			'Avg Likes: ' + val('avgLikes'),
			'Avg Comments: ' + val('avgComments'),
			'Avg Reel Views: ' + val('avgReelViews'),
			'',
			'Contact: ' + val('email')
		].join('\n');
		const markCopied = function () {
			copyBtn.classList.add('is-copied');
			copyBtn.textContent = 'Copied';
			if (copyTimer) {
				window.clearTimeout(copyTimer);
			}
			copyTimer = window.setTimeout(function () {
				copyBtn.classList.remove('is-copied');
				copyBtn.textContent = 'Copy text';
			}, 1600);
		};
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(text).then(markCopied).catch(function () {
				window.alert('Could not copy text.');
			});
		} else {
			const ta = document.createElement('textarea');
			ta.value = text;
			ta.setAttribute('readonly', '');
			ta.style.cssText = 'position:fixed;left:-9999px;top:0;';
			document.body.appendChild(ta);
			ta.select();
			try {
				document.execCommand('copy');
				markCopied();
			} catch (err) {
				window.alert('Could not copy text.');
			}
			document.body.removeChild(ta);
		}
	});
	root.querySelector('[data-reset]').addEventListener('click', function () {
		if (window.confirm('Reset everything?')) {
			window.location.reload();
		}
	});
	renderServices();
	paint();
})();
