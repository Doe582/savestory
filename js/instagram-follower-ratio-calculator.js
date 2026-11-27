(function () {
	'use strict';

	const root = document.querySelector('[data-ratio-calculator]');
	if (!root) {
		return;
	}

	const RATIO_TIERS = [
		{ max: 0.5, name: 'Growth', verdict: 'You follow considerably more accounts than follow you back. For a new or young account this is completely normal — every big account started here. It only becomes a problem if the account is years old and the ratio never moves.' },
		{ max: 1, name: 'Balanced', verdict: 'You follow about as many people as follow you. Typical for personal accounts. If you are building a creator or business presence, this is the stage where you stop following back by default.' },
		{ max: 2, name: 'Healthy', verdict: 'More people follow you than you follow — the classic sign of an account people find on merit. This is a solid, credible profile for a creator or business.' },
		{ max: 10, name: 'Influencer', verdict: 'You have several times more followers than following — the profile shape of an established creator. People follow you for what you make, not because you followed first.' },
		{ max: Infinity, name: 'Authority', verdict: 'Ten times more followers than following — the shape of a brand, public figure, or category leader. Your following list is small and intentional.' }
	];

	const resultsEl = root.querySelector('[data-results]');
	const calculateBtn = root.querySelector('[data-calculate]');

	function calculateFollowerRatio(followers, following) {
		if (following === 0) {
			const isZero = followers === 0;
			return {
				ratio: isZero ? 0 : Infinity,
				tier: isZero ? RATIO_TIERS[0] : RATIO_TIERS[RATIO_TIERS.length - 1],
				isInfinity: !isZero,
				isZero: isZero
			};
		}
		const ratio = followers / following;
		let tier = RATIO_TIERS[0];
		for (let i = 0; i < RATIO_TIERS.length; i++) {
			if (ratio <= RATIO_TIERS[i].max || i === RATIO_TIERS.length - 1) {
				tier = RATIO_TIERS[i];
				break;
			}
		}
		return { ratio: ratio, tier: tier, isInfinity: false, isZero: false };
	}

	function getMeterPosition(ratio) {
		if (ratio <= 0) {
			return 2;
		}
		let pos = 2;
		if (ratio <= 0.5) {
			pos = (ratio / 0.5) * 20;
		} else if (ratio <= 1) {
			pos = 20 + ((ratio - 0.5) / 0.5) * 20;
		} else if (ratio <= 2) {
			pos = 40 + ((ratio - 1) / 1) * 20;
		} else if (ratio <= 10) {
			pos = 60 + ((ratio - 2) / 8) * 20;
		} else {
			pos = 80 + Math.min((ratio - 10) / 10, 1) * 20;
		}
		return Math.min(Math.max(pos, 2), 97);
	}

	function handleCalculate(fromUserClick) {
		const followers = parseInt(String(root.querySelector('[data-field="followers"]').value).replace(/,/g, ''), 10) || 0;
		const following = parseInt(String(root.querySelector('[data-field="following"]').value).replace(/,/g, ''), 10) || 0;
		const res = calculateFollowerRatio(followers, following);
		let display = '—';
		if (res.isInfinity) {
			display = '∞';
		} else if (!res.isZero) {
			display = res.ratio >= 100 ? Math.round(res.ratio).toLocaleString() : res.ratio.toFixed(2);
		}
		root.querySelector('[data-result="ratio"]').textContent = display;
		root.querySelector('[data-result="tier"]').textContent = res.tier.name;
		root.querySelector('[data-result="verdict"]').textContent = res.tier.verdict;
		const meterPos = getMeterPosition(res.isInfinity ? 99 : res.ratio) + '%';
		const youEl = document.querySelector('[data-scale-you]');
		const pinEl = document.querySelector('[data-scale-pin]');
		if (youEl) {
			youEl.style.left = meterPos;
		}
		if (pinEl) {
			pinEl.style.left = meterPos;
		}
		document.querySelectorAll('[data-tier]').forEach(function (seg) {
			seg.classList.toggle('is-active', seg.getAttribute('data-tier') === res.tier.name);
		});
		if (calculateBtn) {
			const label = calculateBtn.querySelector('[data-calculate-label]');
			if (label) {
				label.textContent = 'Recalculate ratio';
			}
		}
		if (fromUserClick && resultsEl) {
			resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
		if (fromUserClick && window.bfTrackSuccess) {
			window.bfTrackSuccess('instagram-follower-ratio-calculator', 'ratio_' + followers + '_' + following);
		}
	}

	if (calculateBtn) {
		calculateBtn.addEventListener('click', function () {
			handleCalculate(true);
		});
	}
	root.querySelectorAll('input').forEach(function (field) {
		field.addEventListener('input', function () {
			handleCalculate(false);
		});
		field.addEventListener('change', function () {
			handleCalculate(false);
		});
	});
	handleCalculate(false);
})();
