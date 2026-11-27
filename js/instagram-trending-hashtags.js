(function () {
	'use strict';

	const root = document.querySelector('[data-trending]');
	if (!root || !window.TRENDING_DB) {
		return;
	}

	const nichesEl = root.querySelector('[data-niches]');
	const tagsEl = root.querySelector('[data-tags]');
	const selectedEl = root.querySelector('[data-selected]');
	const copyBtn = root.querySelector('[data-copy]');
	const copyLabel = root.querySelector('[data-copy-label]');
	let activeNicheId = window.TRENDING_DB[0].id;
	let activeTier = 'all';
	let selected = [];

	nichesEl.innerHTML = window.TRENDING_DB.map(function (niche, i) {
		return '<button class="ig-trend-niche' + (i === 0 ? ' is-on' : '') + '" type="button" data-niche="' + niche.id + '" aria-pressed="' + (i === 0 ? 'true' : 'false') + '">' + niche.label + '</button>';
	}).join('');

	function activeNiche() {
		return window.TRENDING_DB.find(function (n) { return n.id === activeNicheId; }) || window.TRENDING_DB[0];
	}

	function render() {
		const niche = activeNiche();
		const tags = [];
		if (activeTier === 'all' || activeTier === 'broad') {
			niche.broad.forEach(function (t) { tags.push({ text: t, tier: 'broad' }); });
		}
		if (activeTier === 'all' || activeTier === 'mid') {
			niche.mid.forEach(function (t) { tags.push({ text: t, tier: 'mid' }); });
		}
		if (activeTier === 'all' || activeTier === 'niche') {
			niche.niche.forEach(function (t) { tags.push({ text: t, tier: 'niche' }); });
		}
		tagsEl.innerHTML = tags.map(function (tag) {
			const on = selected.some(function (s) { return s.text === tag.text; });
			return '<button class="ig-trend-tag' + (on ? ' is-on' : '') + '" type="button" data-tag="' + tag.text + '" data-tier="' + tag.tier + '"><i class="is-' + tag.tier + '"></i>#' + tag.text + '</button>';
		}).join('');

		root.querySelector('[data-selected-count]').textContent = String(selected.length);
		root.querySelector('[data-count-broad]').textContent = selected.filter(function (t) { return t.tier === 'broad'; }).length + ' broad';
		root.querySelector('[data-count-mid]').textContent = selected.filter(function (t) { return t.tier === 'mid'; }).length + ' mid';
		root.querySelector('[data-count-niche]').textContent = selected.filter(function (t) { return t.tier === 'niche'; }).length + ' niche';

		if (!selected.length) {
			selectedEl.innerHTML = '<p class="ig-trend-empty">Click hashtags above to add them to your set.</p>';
		} else {
			selectedEl.innerHTML = selected.map(function (tag) {
				return '<button class="ig-trend-picked" type="button" data-tag="' + tag.text + '" data-tier="' + tag.tier + '">#' + tag.text + ' <span aria-hidden="true">×</span></button>';
			}).join('');
		}
		copyBtn.disabled = !selected.length;
		root.querySelector('[data-clear]').disabled = !selected.length;
	}

	function toggleTag(text, tier) {
		const idx = selected.findIndex(function (t) { return t.text === text; });
		if (idx >= 0) {
			selected.splice(idx, 1);
		} else if (selected.length < 30) {
			selected.push({ text: text, tier: tier });
		}
		render();
	}

	nichesEl.addEventListener('click', function (event) {
		const btn = event.target.closest('[data-niche]');
		if (!btn) {
			return;
		}
		activeNicheId = btn.getAttribute('data-niche');
		activeTier = 'all';
		nichesEl.querySelectorAll('[data-niche]').forEach(function (chip) {
			chip.classList.toggle('is-on', chip === btn);
			chip.setAttribute('aria-pressed', chip === btn ? 'true' : 'false');
		});
		root.querySelector('[data-tiers]').querySelectorAll('[data-tier]').forEach(function (chip) {
			const on = chip.getAttribute('data-tier') === 'all';
			chip.classList.toggle('is-on', on);
			chip.setAttribute('aria-pressed', on ? 'true' : 'false');
		});
		render();
	});

	root.querySelector('[data-tiers]').addEventListener('click', function (event) {
		const btn = event.target.closest('[data-tier]');
		if (!btn || !btn.closest('[data-tiers]')) {
			return;
		}
		activeTier = btn.getAttribute('data-tier');
		root.querySelector('[data-tiers]').querySelectorAll('[data-tier]').forEach(function (chip) {
			chip.classList.toggle('is-on', chip === btn);
			chip.setAttribute('aria-pressed', chip === btn ? 'true' : 'false');
		});
		render();
	});

	tagsEl.addEventListener('click', function (event) {
		const btn = event.target.closest('[data-tag]');
		if (!btn) {
			return;
		}
		toggleTag(btn.getAttribute('data-tag'), btn.getAttribute('data-tier'));
	});

	selectedEl.addEventListener('click', function (event) {
		const btn = event.target.closest('[data-tag]');
		if (!btn) {
			return;
		}
		toggleTag(btn.getAttribute('data-tag'), btn.getAttribute('data-tier'));
	});

	root.querySelector('[data-clear]').addEventListener('click', function () {
		selected = [];
		copyLabel.textContent = 'Copy all hashtags';
		render();
	});

	copyBtn.addEventListener('click', function () {
		if (!selected.length) {
			return;
		}
		navigator.clipboard.writeText(selected.map(function (t) { return '#' + t.text; }).join(' ')).then(function () {
			copyLabel.textContent = 'Copied';
			if (window.bfTrackSuccess && selected.length) {
				window.bfTrackSuccess('instagram-trending-hashtags', 'trend_' + selected.map(function(t){return t.text;}).join('_'));
			}
			setTimeout(function () {
				copyLabel.textContent = 'Copy all hashtags';
			}, 1600);
		});
	});

	render();
})();
