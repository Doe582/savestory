(function () {
	'use strict';

	const root = document.querySelector('[data-hook-gen]');
	if (!root || !window.HOOK_DB || !window.HOOK_NICHE_DB) {
		return;
	}

	const nicheSelect = root.querySelector('[data-field="niche"]');
	const topicInput = root.querySelector('[data-field="topic"]');
	const chipsWrap = root.querySelector('[data-style-chips]');

	Object.keys(window.HOOK_NICHE_DB).forEach(function (key) {
		const opt = document.createElement('option');
		opt.value = key;
		opt.textContent = key.charAt(0).toUpperCase() + key.slice(1);
		nicheSelect.appendChild(opt);
	});
	Object.keys(window.HOOK_DB).forEach(function (key) {
		const btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'ig-gen-chip';
		btn.setAttribute('data-style', key);
		btn.setAttribute('aria-pressed', 'false');
		btn.textContent = (window.HOOK_DB[key].icon ? window.HOOK_DB[key].icon + ' ' : '') + window.HOOK_DB[key].label;
		chipsWrap.appendChild(btn);
	});

	function selectedStyle() {
		const on = chipsWrap.querySelector('.is-on');
		return on ? on.getAttribute('data-style') : 'all';
	}

	function updatePlaceholder() {
		const niche = window.HOOK_NICHE_DB[nicheSelect.value];
		topicInput.placeholder = niche && niche.topic ? 'e.g. ' + niche.topic : 'What the post is about, in a short phrase';
	}
	nicheSelect.addEventListener('change', updatePlaceholder);
	updatePlaceholder();

	chipsWrap.addEventListener('click', function (event) {
		const btn = event.target.closest('[data-style]');
		if (!btn) {
			return;
		}
		chipsWrap.querySelectorAll('[data-style]').forEach(function (chip) {
			chip.classList.toggle('is-on', chip === btn);
			chip.setAttribute('aria-pressed', chip === btn ? 'true' : 'false');
		});
	});

	function generateHooks(topicInputValue, nicheKey, styleKey) {
		const niche = window.HOOK_NICHE_DB[nicheKey] || window.HOOK_NICHE_DB.fitness;
		const topic = topicInputValue.trim() || niche.topic;
		const pool = [];
		if (styleKey === 'all') {
			Object.keys(window.HOOK_DB).forEach(function (key) {
				window.HOOK_DB[key].templates.forEach(function (t) {
					pool.push({ template: t, styleLabel: window.HOOK_DB[key].label });
				});
			});
		} else if (window.HOOK_DB[styleKey]) {
			window.HOOK_DB[styleKey].templates.forEach(function (t) {
				pool.push({ template: t, styleLabel: window.HOOK_DB[styleKey].label });
			});
		}
		for (let i = pool.length - 1; i > 0; i--) {
			const j = Math.floor(Math.random() * (i + 1));
			const tmp = pool[i];
			pool[i] = pool[j];
			pool[j] = tmp;
		}
		return pool.slice(0, 10).map(function (p) {
			let text = p.template.replace(/{topic}/g, topic).replace(/{audience}/g, niche.audience).replace(/{result}/g, niche.result);
			text = text.charAt(0).toUpperCase() + text.slice(1);
			return { text: text, styleLabel: p.styleLabel };
		});
	}

	let lastHooks = [];

	function renderHooks() {
		lastHooks = generateHooks(topicInput.value, nicheSelect.value, selectedStyle());
		const output = root.querySelector('[data-output]');
		output.innerHTML = lastHooks.map(function (hook, index) {
			return '<article class="ig-hook-item"><div><span class="ig-gen-badge">' + hook.styleLabel + '</span><p></p></div><button class="ig-gen-icon-copy" type="button" data-copy="' + index + '" aria-label="Copy hook"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg></button></article>';
		}).join('');
		output.querySelectorAll('.ig-hook-item p').forEach(function (p, i) {
			p.textContent = lastHooks[i].text;
		});
		output.querySelectorAll('[data-copy]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const i = Number(this.getAttribute('data-copy'));
				navigator.clipboard.writeText(lastHooks[i].text).then(function () {
					btn.classList.add('is-copied');
					setTimeout(function () { btn.classList.remove('is-copied'); }, 1600);
				});
			});
		});
		const resultsEl = root.querySelector('[data-results]');
		resultsEl.hidden = false;
		resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		if (window.bfTrackSuccess && lastHooks.length) {
			window.bfTrackSuccess('instagram-hook-generator', 'hook_' + (topicInput.value || nicheSelect.value) + '_' + selectedStyle());
		}
	}

	root.querySelector('[data-generate]').addEventListener('click', renderHooks);
	root.querySelector('[data-generate-again]').addEventListener('click', renderHooks);

	root.querySelector('[data-copy-all]').addEventListener('click', function () {
		if (!lastHooks.length) {
			return;
		}
		const btn = this;
		const text = lastHooks.map(function (h, i) { return (i + 1) + '. ' + h.text; }).join('\n');
		navigator.clipboard.writeText(text).then(function () {
			btn.textContent = 'Copied all';
			setTimeout(function () { btn.textContent = 'Copy all'; }, 1600);
		});
	});
})();
