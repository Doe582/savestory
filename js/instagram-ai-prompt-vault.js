(function () {
	'use strict';

	const root = document.querySelector('[data-vault]');
	if (!root || !window.VAULT_PROMPTS || !window.VAULT_CATEGORIES) {
		return;
	}

	const STORAGE_KEY = 'savestory_vault_favorites';
	const catsEl = root.querySelector('[data-cats]');
	const searchEl = root.querySelector('[data-field="search"]');
	const outputEl = root.querySelector('[data-output]');
	let activeCategory = 'all';
	let favorites = [];
	try {
		favorites = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
	} catch (e) {
		favorites = [];
	}

	function catLabel(id) {
		const found = window.VAULT_CATEGORIES.find(function (c) { return c.id === id; });
		return found ? found.label : id;
	}

	function catCount(id) {
		return window.VAULT_PROMPTS.filter(function (p) { return p.c === id; }).length;
	}

	function renderCats() {
		let html = '<button class="ig-trend-niche' + (activeCategory === 'all' ? ' is-on' : '') + '" type="button" data-cat="all">All (' + window.VAULT_PROMPTS.length + ')</button>';
		window.VAULT_CATEGORIES.forEach(function (cat) {
			html += '<button class="ig-trend-niche' + (activeCategory === cat.id ? ' is-on' : '') + '" type="button" data-cat="' + cat.id + '">' + cat.label + ' (' + catCount(cat.id) + ')</button>';
		});
		html += '<button class="ig-vault-fav-chip' + (activeCategory === 'favorites' ? ' is-on' : '') + '" type="button" data-cat="favorites">★ Favorites (' + favorites.length + ')</button>';
		catsEl.innerHTML = html;
	}

	function highlight(text) {
		return text.split(/(\[[^\]]+\])/g).map(function (part) {
			if (part.charAt(0) === '[' && part.charAt(part.length - 1) === ']') {
				return '<span class="ig-vault-var">' + part.replace(/</g, '') + '</span>';
			}
			const el = document.createElement('span');
			el.textContent = part;
			return el.outerHTML;
		}).join('');
	}

	function render() {
		renderCats();
		const query = searchEl.value.trim().toLowerCase();
		const items = window.VAULT_PROMPTS.filter(function (p) {
			const catMatch = activeCategory === 'all' || (activeCategory === 'favorites' ? favorites.indexOf(p.t) !== -1 : p.c === activeCategory);
			const textMatch = !query || p.t.toLowerCase().indexOf(query) !== -1 || p.p.toLowerCase().indexOf(query) !== -1;
			return catMatch && textMatch;
		});
		root.querySelector('[data-count]').textContent = String(items.length);
		if (!items.length) {
			outputEl.innerHTML = '<div class="ig-vault-empty"><h3>No prompts found</h3><p>Try another search or category.</p></div>';
			return;
		}
		outputEl.innerHTML = items.map(function (p, index) {
			const starred = favorites.indexOf(p.t) !== -1;
			return '<article class="ig-vault-card">' +
				'<div class="ig-vault-card-top"><span class="ig-gen-badge">' + catLabel(p.c) + '</span>' +
				'<button class="ig-vault-star' + (starred ? ' is-on' : '') + '" type="button" data-star="' + index + '" aria-label="' + (starred ? 'Remove favorite' : 'Add favorite') + '">★</button></div>' +
				'<h3></h3><div class="ig-vault-body">' + highlight(p.p) + '</div>' +
				'<button class="ig-calc-submit ig-vault-copy" type="button" data-copy="' + index + '"><span>Copy prompt</span></button></article>';
		}).join('');
		outputEl.querySelectorAll('.ig-vault-card').forEach(function (card, i) {
			card.querySelector('h3').textContent = items[i].t;
			card.querySelector('[data-copy]').addEventListener('click', function () {
				const btn = this;
				navigator.clipboard.writeText(items[i].p).then(function () {
					btn.querySelector('span').textContent = 'Copied';
					btn.classList.add('is-ok');
					if (window.bfTrackSuccess) {
						window.bfTrackSuccess('instagram-ai-prompt-vault', 'prompt_' + items[i].t.slice(0, 30));
					}
					setTimeout(function () {
						btn.querySelector('span').textContent = 'Copy prompt';
						btn.classList.remove('is-ok');
					}, 1600);
				});
			});
			card.querySelector('[data-star]').addEventListener('click', function () {
				if (favorites.indexOf(items[i].t) !== -1) {
					favorites = favorites.filter(function (t) { return t !== items[i].t; });
				} else {
					favorites.push(items[i].t);
				}
				try {
					localStorage.setItem(STORAGE_KEY, JSON.stringify(favorites));
				} catch (err) { /* ignore */ }
				render();
			});
		});
	}

	catsEl.addEventListener('click', function (event) {
		const btn = event.target.closest('[data-cat]');
		if (!btn) {
			return;
		}
		activeCategory = btn.getAttribute('data-cat');
		render();
	});
	searchEl.addEventListener('input', render);
	render();
})();
