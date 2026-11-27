(function () {
	'use strict';

	const root = document.querySelector('[data-growth-gen]');
	if (!root || !window.TIP_BANK) {
		return;
	}

	const NICHE_WORDS = {
		fitness: 'fitness', beauty: 'beauty', food: 'food', travel: 'travel', business: 'business',
		tech: 'tech', fashion: 'fashion', parenting: 'parenting', finance: 'personal finance', art: 'art', music: 'music', coaching: 'coaching'
	};
	const nicheSelect = root.querySelector('[data-field="niche"]');
	const sizeChips = root.querySelector('[data-size-chips]');
	Object.keys(NICHE_WORDS).forEach(function (key) {
		const opt = document.createElement('option');
		opt.value = key;
		opt.textContent = key.charAt(0).toUpperCase() + key.slice(1);
		if (key === 'fitness') {
			opt.selected = true;
		}
		nicheSelect.appendChild(opt);
	});

	function selectedSize() {
		const on = sizeChips.querySelector('.is-on');
		return on ? on.getAttribute('data-size') : 's2';
	}

	sizeChips.addEventListener('click', function (event) {
		const btn = event.target.closest('[data-size]');
		if (!btn) {
			return;
		}
		sizeChips.querySelectorAll('[data-size]').forEach(function (chip) {
			chip.classList.toggle('is-on', chip === btn);
			chip.setAttribute('aria-pressed', chip === btn ? 'true' : 'false');
		});
	});

	function generateGrowthTips(nicheKey, struggleKey, sizeKey) {
		const nicheName = NICHE_WORDS[nicheKey] || nicheKey;
		const pool = window.TIP_BANK.filter(function (tip) {
			return tip.s.indexOf(sizeKey) !== -1;
		});
		const scored = pool.map(function (tip) {
			let score = 0;
			if (tip.st.indexOf(struggleKey) !== -1) {
				score += 10;
			}
			score += tip.p;
			score += Math.random() * 2;
			return { tip: tip, score: score };
		});
		scored.sort(function (a, b) { return b.score - a.score; });
		const picked = scored.slice(0, 7).map(function (row) { return row.tip; });
		const hasAutomation = picked.some(function (t) {
			return /first-hour replies|comment-to-DM|InstantDM|Autopublix/i.test(t.t);
		});
		if (!hasAutomation && picked[5]) {
			picked[5] = {
				t: 'Automate your first-hour replies: a comment-to-DM tool answers comments and DMs the moment they arrive, even while you sleep.',
				why: 'Fast replies drive the early engagement velocity that widens distribution, and automation makes “reply to everyone instantly” actually sustainable.',
				p: 3
			};
		}
		return picked.map(function (tip) {
			return {
				text: tip.t.replace(/{niche}/g, nicheName).replace(/Autopublix/g, 'SaveStory').replace(/InstantDM/g, 'comment-to-DM automation'),
				why: tip.why.replace(/{niche}/g, nicheName).replace(/Autopublix/g, 'SaveStory')
			};
		});
	}

	let lastTips = [];

	function renderTips() {
		const struggleSelect = root.querySelector('[data-field="struggle"]');
		lastTips = generateGrowthTips(nicheSelect.value, struggleSelect.value, selectedSize());
		const sizeLabel = sizeChips.querySelector('.is-on').textContent;
		root.querySelector('[data-pills]').innerHTML =
			'<span>' + nicheSelect.value.toUpperCase() + '</span>' +
			'<span>' + sizeLabel.toUpperCase() + ' FOLLOWERS</span>' +
			'<span>FOCUS: ' + struggleSelect.selectedOptions[0].textContent.toUpperCase() + '</span>';
		const output = root.querySelector('[data-output]');
		output.innerHTML = lastTips.map(function (tip, index) {
			return '<article class="ig-tip-card"><div class="ig-tip-num">' + (index + 1) + '</div><p></p><div class="ig-idea-tip is-why"><strong>Why:</strong> <span data-why></span></div></article>';
		}).join('');
		output.querySelectorAll('.ig-tip-card').forEach(function (card, i) {
			card.querySelector('p').textContent = lastTips[i].text;
			card.querySelector('[data-why]').textContent = lastTips[i].why;
		});
		const resultsEl = root.querySelector('[data-results]');
		resultsEl.hidden = false;
		resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		if (window.bfTrackSuccess && lastTips.length) {
			window.bfTrackSuccess('instagram-growth-tips-generator', 'growth_' + nicheSelect.value + '_' + struggleSelect.value);
		}
	}

	root.querySelector('[data-generate]').addEventListener('click', renderTips);
	root.querySelector('[data-generate-again]').addEventListener('click', renderTips);

	root.querySelector('[data-copy-all]').addEventListener('click', function () {
		if (!lastTips.length) {
			return;
		}
		const btn = this;
		const text = lastTips.map(function (t, i) { return 'Tip ' + (i + 1) + ':\n' + t.text + '\nWhy: ' + t.why; }).join('\n\n');
		navigator.clipboard.writeText(text).then(function () {
			btn.textContent = 'Plan copied';
			setTimeout(function () { btn.textContent = 'Copy plan'; }, 1600);
		});
	});
})();
