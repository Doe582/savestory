(function () {
	'use strict';

	const root = document.querySelector('[data-hashtag-gen]');
	if (!root || !window.HASHTAG_DB) {
		return;
	}

	const nicheChips = root.querySelector('[data-niche-chips]');
	const countChips = root.querySelector('[data-count-chips]');

	function selectedNiche() {
		const on = nicheChips.querySelector('.is-on');
		return on ? on.getAttribute('data-niche') : 'fitness';
	}

	function selectedCount() {
		const on = countChips.querySelector('.is-on');
		return on ? parseInt(on.getAttribute('data-count'), 10) : 15;
	}

	function bindChips(wrap, attr) {
		wrap.addEventListener('click', function (event) {
			const btn = event.target.closest('[' + attr + ']');
			if (!btn) {
				return;
			}
			wrap.querySelectorAll('[' + attr + ']').forEach(function (chip) {
				chip.classList.toggle('is-on', chip === btn);
				chip.setAttribute('aria-pressed', chip === btn ? 'true' : 'false');
			});
		});
	}
	bindChips(nicheChips, 'data-niche');
	bindChips(countChips, 'data-count');

	function shuffleArray(array) {
		const newArr = array.slice();
		for (let i = newArr.length - 1; i > 0; i--) {
			const j = Math.floor(Math.random() * (i + 1));
			const tmp = newArr[i];
			newArr[i] = newArr[j];
			newArr[j] = tmp;
		}
		return newArr;
	}

	function generateHashtags(niche, count) {
		const data = window.HASHTAG_DB[niche] || window.HASHTAG_DB.fitness;
		const massiveCount = Math.round(count * 0.3);
		const mediumCount = Math.round(count * 0.4);
		let nicheCount = Math.round(count * 0.2);
		let microCount = count - (massiveCount + mediumCount + nicheCount);
		if (microCount <= 0 && count >= 10) {
			microCount = 1;
		}
		if (nicheCount <= 0 && count >= 10) {
			nicheCount = 1;
		}
		const massiveTags = shuffleArray(data.massive || []).slice(0, massiveCount);
		const mediumTags = shuffleArray(data.medium || []).slice(0, mediumCount);
		const nicheTags = shuffleArray(data.niche || []).slice(0, nicheCount);
		const microTags = shuffleArray(data.micro || []).slice(0, microCount);
		const tiers = [];
		if (massiveTags.length) {
			tiers.push({ name: 'Massive reach', desc: '5M+', tags: massiveTags });
		}
		if (mediumTags.length) {
			tiers.push({ name: 'Popular', desc: '500K–5M', tags: mediumTags });
		}
		if (nicheTags.length) {
			tiers.push({ name: 'Niche specific', desc: '50K–500K', tags: nicheTags });
		}
		if (microTags.length) {
			tiers.push({ name: 'Micro community', desc: 'Under 50K', tags: microTags });
		}
		const allTags = massiveTags.concat(mediumTags, nicheTags, microTags);
		return { allTagsString: allTags.join(' '), tiers: tiers };
	}

	let lastResult = null;

	root.querySelector('[data-generate]').addEventListener('click', function () {
		lastResult = generateHashtags(selectedNiche(), selectedCount());
		const tagCount = lastResult.allTagsString.split(' ').filter(Boolean).length;
		root.querySelector('[data-count-label]').textContent = tagCount + ' tags';
		root.querySelector('[data-all-tags]').textContent = lastResult.allTagsString;
		root.querySelector('[data-output]').innerHTML = lastResult.tiers.map(function (tier) {
			return '<article class="ig-hash-tier"><header><span>' + tier.name + ' <small>(' + tier.desc + ')</small></span><em>' + tier.tags.length + ' tags</em></header><p>' + tier.tags.join(' ') + '</p></article>';
		}).join('');
		const copyBtn = root.querySelector('[data-copy]');
		copyBtn.classList.remove('is-copied');
		copyBtn.querySelector('span').textContent = 'Copy all';
		const resultsEl = root.querySelector('[data-results]');
		resultsEl.hidden = false;
		resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		if (window.bfTrackSuccess && lastResult) {
			window.bfTrackSuccess('instagram-hashtag-generator', 'hash_' + selectedNiche() + '_' + selectedCount());
		}
	});

	root.querySelector('[data-copy]').addEventListener('click', function () {
		if (!lastResult) {
			return;
		}
		const btn = this;
		navigator.clipboard.writeText(lastResult.allTagsString).then(function () {
			btn.classList.add('is-copied');
			btn.querySelector('span').textContent = 'Copied';
			setTimeout(function () {
				btn.classList.remove('is-copied');
				btn.querySelector('span').textContent = 'Copy all';
			}, 1600);
		});
	});
})();
