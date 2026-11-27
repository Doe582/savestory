(function () {
	'use strict';

	const root = document.querySelector('[data-pricing-calculator]');
	if (!root) {
		return;
	}

	const NICHE_DATA = {
		'General / Lifestyle': 1.0,
		'Finance & Investing': 1.4,
		'Business & Entrepreneurship': 1.3,
		'Tech & Gadgets': 1.25,
		'Beauty & Skincare': 1.1,
		'Travel': 1.1,
		'Fitness & Health': 1.05,
		'Fashion': 1.05,
		'Food & Cooking': 1.0,
		'Gaming': 1.0,
		'Parenting & Family': 0.95
	};

	const DELIVERABLE_DATA = {
		feed: { label: 'Feed Post', mult: 1.0 },
		reel: { label: 'Reel', mult: 1.3 },
		story: { label: 'Story Set (3 frames)', mult: 0.65 },
		carousel: { label: 'Carousel', mult: 1.15 },
		giveaway: { label: 'Giveaway Collab', mult: 1.2 }
	};

	const resultsEl = root.querySelector('[data-results]');
	const errorEl = root.querySelector('[data-error]');
	const calculateBtn = root.querySelector('[data-calculate]');
	const deliverableResults = root.querySelector('[data-deliverable-results]');
	const knowBlock = root.querySelector('[data-er-know]');
	const calcBlock = root.querySelector('[data-er-calc]');
	let erMode = 'know';
	let hasCalculated = false;

	function getTypicalER(followers) {
		if (followers < 1000) {
			return 2.76;
		}
		if (followers < 10000) {
			return 1.65;
		}
		if (followers < 100000) {
			return 0.69;
		}
		if (followers < 1000000) {
			return 0.41;
		}
		return 0.17;
	}

	function roundTo5(n) {
		return Math.max(5, Math.round(n / 5) * 5);
	}

	function currency(value) {
		return new Intl.NumberFormat('en-US', {
			style: 'currency',
			currency: 'USD',
			maximumFractionDigits: 0
		}).format(value);
	}

	function showError(message) {
		if (!errorEl) {
			return;
		}
		errorEl.textContent = message;
		errorEl.classList.toggle('is-visible', Boolean(message));
	}

	function selectedDeliverables() {
		return Array.from(root.querySelectorAll('[data-deliverable].is-on')).map(function (btn) {
			return btn.getAttribute('data-deliverable');
		});
	}

	function calculateInfluencerPricing(input) {
		const base = Math.max(20, (input.followers / 1000) * 10);
		const typical = getTypicalER(input.followers);
		const ratio = typical > 0 ? input.er / typical : 1;
		let engMult = 1 + (ratio - 1) * 0.35;
		engMult = Math.min(1.5, Math.max(0.7, engMult));
		const addonPct = (input.usageRights ? 0.3 : 0) + (input.exclusivity ? 0.25 : 0);
		const addonMult = 1 + addonPct;
		const nicheMult = NICHE_DATA[input.niche] || 1.0;
		let totalLow = 0;
		let totalHigh = 0;
		const deliverables = [];

		input.selectedDeliverables.forEach(function (key) {
			const ct = DELIVERABLE_DATA[key];
			const mid = base * engMult * nicheMult * ct.mult * addonMult;
			const low = roundTo5(mid * 0.85);
			let high = roundTo5(mid * 1.25);
			if (high <= low) {
				high = low + 5;
			}
			totalLow += low;
			totalHigh += high;
			deliverables.push({
				key: key,
				label: ct.label,
				mult: ct.mult,
				low: low,
				high: high
			});
		});

		return {
			totalLow: totalLow,
			totalHigh: totalHigh,
			baseRate: base,
			typicalER: typical,
			engMult: engMult,
			engRatio: ratio,
			addonMult: addonMult,
			nicheMult: nicheMult,
			deliverables: deliverables
		};
	}

	function handleCalculate(fromUserClick) {
		showError('');
		const followers = parseInt(String(root.querySelector('[data-field="followers"]').value).replace(/,/g, ''), 10);
		if (Number.isNaN(followers) || followers < 1) {
			if (fromUserClick) {
				showError('Please enter a valid follower count.');
			}
			return;
		}

		const selected = selectedDeliverables();
		if (!selected.length) {
			if (fromUserClick) {
				showError('Please select at least one deliverable.');
			}
			return;
		}

		let er = 0;
		let erSource = '';
		if (erMode === 'know') {
			er = parseFloat(root.querySelector('[data-field="er"]').value);
			if (Number.isNaN(er) || er < 0) {
				if (fromUserClick) {
					showError('Please enter a valid engagement rate.');
				}
				return;
			}
			erSource = 'entered directly';
		} else {
			const likes = parseFloat(root.querySelector('[data-field="likes"]').value) || 0;
			const comments = parseFloat(root.querySelector('[data-field="comments"]').value) || 0;
			er = ((likes + comments) / followers) * 100;
			erSource = 'computed from ' + likes.toLocaleString() + ' avg likes + ' + comments.toLocaleString() + ' avg comments';
		}

		const niche = root.querySelector('[data-field="niche"]').value;
		const usageRights = root.querySelector('[data-extra="usage"]').classList.contains('is-on');
		const exclusivity = root.querySelector('[data-extra="exclusivity"]').classList.contains('is-on');

		const result = calculateInfluencerPricing({
			followers: followers,
			er: er,
			niche: niche,
			usageRights: usageRights,
			exclusivity: exclusivity,
			selectedDeliverables: selected
		});

		root.querySelector('[data-result="range"]').textContent = currency(result.totalLow) + ' – ' + currency(result.totalHigh);

		const badge = root.querySelector('[data-result="er-badge"]');
		badge.classList.remove('is-good', 'is-mid', 'is-low');
		if (result.engRatio >= 1.2) {
			badge.textContent = 'ER above typical — premium applied';
			badge.classList.add('is-good');
		} else if (result.engRatio >= 0.8) {
			badge.textContent = 'ER around typical for your size';
			badge.classList.add('is-mid');
		} else {
			badge.textContent = 'ER below typical — discount applied';
			badge.classList.add('is-low');
		}

		deliverableResults.innerHTML = result.deliverables.map(function (item) {
			return '<article class="ig-pricing-card"><span class="ig-pricing-card-label">' + item.label + '</span><strong>' + currency(item.low) + ' – ' + currency(item.high) + '</strong><span class="ig-pricing-card-meta">Format multiplier ' + item.mult.toFixed(2) + 'x</span></article>';
		}).join('');

		const engSign = result.engMult >= 1 ? '+' : '';
		const extrasText = (usageRights ? 'usage rights +30%' : 'no usage rights') + ', ' + (exclusivity ? 'exclusivity +25%' : 'no exclusivity');
		const steps = [
			'<strong>Baseline:</strong> industry rule of thumb of ~$10 per 1,000 followers for a feed post. ' + followers.toLocaleString() + ' followers = base rate of <strong>' + currency(Math.round(result.baseRate)) + '</strong> (minimum $20 for very small accounts).',
			'<strong>Engagement adjustment:</strong> your ER of <strong>' + er.toFixed(2) + '%</strong> (' + erSource + ') vs a typical <strong>' + result.typicalER.toFixed(2) + '%</strong> for accounts your size. Price shifts by 35% of the deviation, capped between −30% and +50% = multiplier <strong>' + result.engMult.toFixed(2) + 'x (' + engSign + ((result.engMult - 1) * 100).toFixed(0) + '%)</strong>.',
			'<strong>Niche:</strong> ' + niche + ' = multiplier <strong>' + result.nicheMult.toFixed(2) + 'x</strong>. Finance, business, and tech audiences carry higher purchase intent; general lifestyle is the 1.0x baseline.',
			'<strong>Extras:</strong> ' + extrasText + ' = add-on multiplier <strong>' + result.addonMult.toFixed(2) + 'x</strong>.',
			'<strong>Per-deliverable format multipliers</strong> are applied on top of all of the above.'
		];
		const breakdownEl = document.querySelector('[data-breakdown]');
		const stepsEl = document.querySelector('[data-breakdown-steps]');
		if (stepsEl) {
			stepsEl.innerHTML = steps.map(function (html) {
				return '<li>' + html + '</li>';
			}).join('');
		}
		if (breakdownEl) {
			breakdownEl.hidden = false;
		}

		hasCalculated = true;
		if (calculateBtn) {
			const label = calculateBtn.querySelector('[data-calculate-label]');
			if (label) {
				label.textContent = 'Recalculate rates';
			} else {
				calculateBtn.textContent = 'Recalculate rates';
			}
		}
		if (resultsEl) {
			resultsEl.hidden = false;
		}
		if (fromUserClick && resultsEl) {
			resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
		if (fromUserClick && window.bfTrackSuccess) {
			window.bfTrackSuccess('instagram-influencer-pricing-calculator', 'pricing_' + followers + '_' + niche);
		}
	}

	root.querySelectorAll('[data-er-mode]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			erMode = this.getAttribute('data-er-mode');
			root.querySelectorAll('[data-er-mode]').forEach(function (other) {
				other.classList.toggle('is-on', other === btn);
			});
			knowBlock.hidden = erMode !== 'know';
			calcBlock.hidden = erMode !== 'calc';
			if (hasCalculated) {
				handleCalculate(false);
			}
		});
	});

	root.querySelectorAll('[data-deliverable], [data-extra]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			this.classList.toggle('is-on');
			this.setAttribute('aria-pressed', this.classList.contains('is-on') ? 'true' : 'false');
			if (hasCalculated) {
				handleCalculate(false);
			}
		});
	});

	root.querySelectorAll('input, select').forEach(function (field) {
		field.addEventListener('input', function () {
			if (hasCalculated) {
				handleCalculate(false);
			}
		});
		field.addEventListener('change', function () {
			if (hasCalculated) {
				handleCalculate(false);
			}
		});
	});

	if (calculateBtn) {
		calculateBtn.addEventListener('click', function () {
			handleCalculate(true);
		});
	}
})();
