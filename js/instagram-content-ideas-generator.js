(function () {
	'use strict';

	const root = document.querySelector('[data-ideas-gen]');
	if (!root || !window.NICHE_DB_IDEAS) {
		return;
	}

	const nicheSelect = root.querySelector('[data-field="niche"]');
	Object.keys(window.NICHE_DB_IDEAS).forEach(function (key) {
		const opt = document.createElement('option');
		opt.value = key;
		opt.textContent = window.NICHE_DB_IDEAS[key].label || key;
		nicheSelect.appendChild(opt);
	});

	function generateContentIdeas(nicheKey, format, goal) {
		const niche = window.NICHE_DB_IDEAS[nicheKey] || window.NICHE_DB_IDEAS.fitness;
		let pool = (window.UNIVERSAL_IDEAS || []).concat(niche.ideas || []);
		if (format !== 'any') {
			pool = pool.filter(function (item) { return item.f === format; });
		}
		if (goal !== 'any') {
			pool = pool.filter(function (item) { return item.g === goal; });
		}
		const processed = pool.map(function (item) {
			let t = item.t.replace(/{topic}/g, niche.topic).replace(/{persona}/g, niche.persona).replace(/{painpoint}/g, niche.painpoint);
			let tip = item.tip.replace(/{topic}/g, niche.topic).replace(/{persona}/g, niche.persona).replace(/{painpoint}/g, niche.painpoint);
			return { format: item.f, goal: item.g, text: t, tip: tip };
		});
		for (let i = processed.length - 1; i > 0; i--) {
			const j = Math.floor(Math.random() * (i + 1));
			const tmp = processed[i];
			processed[i] = processed[j];
			processed[j] = tmp;
		}
		return processed.slice(0, 8);
	}

	function renderIdeas() {
		const ideas = generateContentIdeas(nicheSelect.value, root.querySelector('[data-field="format"]').value, root.querySelector('[data-field="goal"]').value);
		const output = root.querySelector('[data-output]');
		output.innerHTML = ideas.map(function (idea, index) {
			return '<article class="ig-idea-card"><div class="ig-idea-tags"><span class="ig-gen-badge is-' + idea.format + '">' + idea.format + '</span><span class="ig-gen-badge is-goal-' + idea.goal + '">' + idea.goal + '</span></div><p></p><div class="ig-idea-tip"><strong>Tip:</strong> <span data-tip></span></div><button class="ig-caption-copy" type="button" data-copy="' + index + '"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg><span>Copy idea</span></button></article>';
		}).join('');
		output.querySelectorAll('.ig-idea-card').forEach(function (card, i) {
			card.querySelector('p').textContent = ideas[i].text;
			card.querySelector('[data-tip]').textContent = ideas[i].tip;
			card.querySelector('[data-copy]').addEventListener('click', function () {
				const btn = this;
				navigator.clipboard.writeText(ideas[i].text + '\n\nTip: ' + ideas[i].tip).then(function () {
					btn.classList.add('is-copied');
					btn.querySelector('span').textContent = 'Copied';
					setTimeout(function () {
						btn.classList.remove('is-copied');
						btn.querySelector('span').textContent = 'Copy idea';
					}, 1600);
				});
			});
		});
		const resultsEl = root.querySelector('[data-results]');
		resultsEl.hidden = false;
		resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		if (window.bfTrackSuccess && ideas.length) {
			window.bfTrackSuccess('instagram-content-ideas-generator', 'ideas_' + nicheSelect.value + '_' + root.querySelector('[data-field="format"]').value);
		}
	}

	root.querySelector('[data-generate]').addEventListener('click', renderIdeas);
	root.querySelector('[data-generate-again]').addEventListener('click', renderIdeas);
})();
