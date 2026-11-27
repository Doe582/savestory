(function () {
	'use strict';

	const root = document.querySelector('[data-likes-calculator]');
	if (!root) {
		return;
	}

	const LIKE_RATE_TIERS = [
		{ max: 0.5, name: 'Red flag zone', verdict: 'Below 0.5% is the range brands treat as a fake-follower warning sign. If your followers are real, it means almost none of them see or react to your posts.' },
		{ max: 1, name: 'Low', verdict: 'Under 1% is low for most account sizes (though close to normal for 500K+). If you are smaller than that, posts likely are not reaching or resonating.' },
		{ max: 3, name: 'Typical', verdict: 'You are in the typical 1–3% range where most healthy, active accounts live. Solid foundation.' },
		{ max: 6, name: 'Strong', verdict: 'A 3–6% like rate is above typical for nearly every bracket — your audience genuinely responds to your content.' },
		{ max: Infinity, name: 'Exceptional', verdict: 'Above 6% is exceptional at any size. Make sure a single viral post is not skewing the average (use 5-post mode to check).' }
	];

	const resultsEl = root.querySelector('[data-results]');
	const calculateBtn = root.querySelector('[data-calculate]');
	const singleBlock = root.querySelector('[data-single-likes]');
	const multiBlock = root.querySelector('[data-multi-likes]');
	let multiMode = false;

	function getBracketFor(followers) {
		if (followers >= 1000000) {
			return 'Mega';
		}
		if (followers >= 500000) {
			return 'Macro';
		}
		if (followers >= 50000) {
			return 'Mid-tier';
		}
		if (followers >= 10000) {
			return 'Micro';
		}
		return 'Nano';
	}

	function calculateLikesToFollowers(followers, avgLikes) {
		if (followers <= 0) {
			return { rate: 0, tier: LIKE_RATE_TIERS[0], bracket: 'Nano', likesPer1k: 0 };
		}
		const rate = (avgLikes / followers) * 100;
		let tier = LIKE_RATE_TIERS[LIKE_RATE_TIERS.length - 1];
		for (let i = 0; i < LIKE_RATE_TIERS.length; i++) {
			if (rate < LIKE_RATE_TIERS[i].max) {
				tier = LIKE_RATE_TIERS[i];
				break;
			}
		}
		return {
			rate: rate,
			tier: tier,
			bracket: getBracketFor(followers),
			likesPer1k: Math.round((avgLikes / followers) * 1000)
		};
	}

	function getAvgLikesUsed() {
		if (!multiMode) {
			return parseInt(String(root.querySelector('[data-field="likes"]').value).replace(/,/g, ''), 10) || 0;
		}
		const vals = Array.from(root.querySelectorAll('[data-multi]')).map(function (input) {
			return parseInt(String(input.value).replace(/,/g, ''), 10);
		}).filter(function (n) {
			return !Number.isNaN(n) && n >= 0;
		});
		if (!vals.length) {
			return 0;
		}
		return vals.reduce(function (a, b) {
			return a + b;
		}, 0) / vals.length;
	}

	function handleCalculate(fromUserClick) {
		const followers = parseInt(String(root.querySelector('[data-field="followers"]').value).replace(/,/g, ''), 10) || 0;
		const likesUsed = getAvgLikesUsed();
		const res = calculateLikesToFollowers(followers, likesUsed);
		root.querySelector('[data-result="rate"]').textContent = res.rate.toFixed(2) + '%';
		root.querySelector('[data-result="tier"]').textContent = res.tier.name;
		root.querySelector('[data-result="bracket"]').textContent = res.bracket;
		root.querySelector('[data-result="per1k"]').textContent = String(res.likesPer1k);
		root.querySelector('[data-result="likes-used"]').textContent = Math.round(likesUsed).toLocaleString();
		root.querySelector('[data-result="verdict"]').textContent = res.tier.verdict;
		if (calculateBtn) {
			const label = calculateBtn.querySelector('[data-calculate-label]');
			if (label) {
				label.textContent = 'Recalculate like rate';
			}
		}
		if (fromUserClick && resultsEl) {
			resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
		if (fromUserClick && window.bfTrackSuccess) {
			window.bfTrackSuccess('instagram-likes-to-followers-calculator', 'likes_' + followers + '_' + Math.round(likesUsed));
		}
	}

	function setMode(isMulti) {
		multiMode = isMulti;
		root.querySelectorAll('[data-mode]').forEach(function (other) {
			const on = other.getAttribute('data-mode') === (isMulti ? 'multi' : 'single');
			other.classList.toggle('is-on', on);
			other.setAttribute('aria-pressed', on ? 'true' : 'false');
		});
		if (singleBlock) {
			singleBlock.hidden = isMulti;
		}
		if (multiBlock) {
			multiBlock.hidden = !isMulti;
		}
		handleCalculate(false);
	}

	root.querySelectorAll('[data-mode]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			setMode(this.getAttribute('data-mode') === 'multi');
		});
	});

	if (calculateBtn) {
		calculateBtn.addEventListener('click', function () {
			handleCalculate(true);
		});
	}
	root.querySelectorAll('input').forEach(function (field) {
		field.addEventListener('input', function () {
			handleCalculate(false);
		});
	});
	handleCalculate(false);
})();
