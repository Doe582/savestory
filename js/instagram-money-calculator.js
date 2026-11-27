(function () {
	'use strict';

	const root = document.querySelector('[data-money-calculator]');
	if (!root) {
		return;
	}

	const NICHE_MULTIPLIERS = {
		'Lifestyle / General': 1.0,
		'Fashion / Beauty': 1.3,
		'Fitness / Health': 1.2,
		'Finance / Business': 2.0,
		'Technology': 1.8,
		'Food / Cooking': 1.1,
		'Travel': 1.2,
		'Parenting / Family': 1.0,
		'Art / Design': 1.1,
		'Gaming': 1.3
	};

	const fields = {
		followers: root.querySelector('[data-field="followers"]'),
		engagement: root.querySelector('[data-field="engagement"]'),
		niche: root.querySelector('[data-field="niche"]'),
		posts: root.querySelector('[data-field="posts"]')
	};
	const resultsEl = root.querySelector('[data-results]');
	const errorEl = root.querySelector('[data-error]');
	const calculateBtn = root.querySelector('[data-calculate]');
	let hasCalculated = false;

	function getFollowerTier(followers) {
		if (followers < 10000) {
			return 'NANO INFLUENCER';
		}
		if (followers < 50000) {
			return 'MICRO INFLUENCER';
		}
		if (followers < 500000) {
			return 'MID-TIER INFLUENCER';
		}
		return 'MACRO INFLUENCER';
	}

	function calculateInstagramEarnings(input) {
		const u = (input.followers / 1000) * 10;
		const a = Math.max(0.5, input.engagementRate / 3);
		const m = NICHE_MULTIPLIERS[input.niche] || 1.0;
		const c = Math.round(u * a * m);
		const g = c * input.sponsoredPostsPerMonth;
		const b = Math.round((input.followers / 1000) * 0.5 * a);
		const I = Math.round((input.followers / 1000) * 2 * a);
		const p = Math.round((b + I) / 2);
		const f = g + p;
		return {
			tier: getFollowerTier(input.followers),
			baseRate: u,
			engagementMultiplier: a,
			nicheMultiplier: m,
			perSponsoredPost: c,
			monthlySponsorshipIncome: g,
			affiliateIncome: p,
			monthlyEarnings: f,
			annualEstimate: f * 12
		};
	}

	function currency(value) {
		return new Intl.NumberFormat('en-US', {
			style: 'currency',
			currency: 'USD',
			maximumFractionDigits: 0
		}).format(value);
	}

	function display(selector, value) {
		const el = root.querySelector(selector);
		if (el) {
			el.textContent = value;
		}
	}

	function showError(message) {
		if (!errorEl) {
			return;
		}
		errorEl.textContent = message;
		errorEl.classList.toggle('is-visible', Boolean(message));
	}

	function handleCalculate(fromUserClick) {
		showError('');
		const followers = parseInt(String(fields.followers.value).replace(/,/g, ''), 10);
		const engagementRate = parseFloat(fields.engagement.value);
		const sponsoredPosts = parseInt(fields.posts.value, 10);
		const niche = fields.niche.value;

		if (Number.isNaN(followers) || Number.isNaN(engagementRate) || Number.isNaN(sponsoredPosts)) {
			if (fromUserClick) {
				showError('Please enter valid numbers in all fields.');
			}
			return;
		}
		if (followers < 1) {
			if (fromUserClick) {
				showError('Follower count must be greater than 0.');
			}
			return;
		}
		if (engagementRate < 0 || engagementRate > 100) {
			if (fromUserClick) {
				showError('Engagement rate must be between 0% and 100%.');
			}
			return;
		}
		if (sponsoredPosts < 0 || sponsoredPosts > 30) {
			if (fromUserClick) {
				showError('Sponsored posts must be between 0 and 30.');
			}
			return;
		}

		const result = calculateInstagramEarnings({
			followers: followers,
			engagementRate: engagementRate,
			niche: niche,
			sponsoredPostsPerMonth: sponsoredPosts
		});

		display('[data-result="monthly"]', currency(result.monthlyEarnings));
		display('[data-result="tier"]', result.tier);
		display('[data-result="per-post"]', currency(result.perSponsoredPost));
		display('[data-result="sponsorships"]', currency(result.monthlySponsorshipIncome));
		display('[data-result="affiliate"]', currency(result.affiliateIncome));
		display('[data-result="annual"]', currency(result.annualEstimate));
		display('[data-result="base"]', currency(Math.round(result.baseRate)));
		display('[data-result="eng-mult"]', result.engagementMultiplier.toFixed(2) + 'x');
		display('[data-result="niche-mult"]', result.nicheMultiplier.toFixed(2) + 'x');

		hasCalculated = true;
		if (calculateBtn) {
			calculateBtn.textContent = 'Recalculate earnings';
		}
		if (resultsEl) {
			resultsEl.hidden = false;
		}
		if (fromUserClick && resultsEl) {
			resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
		if (fromUserClick && window.bfTrackSuccess) {
			window.bfTrackSuccess('instagram-money-calculator', 'calc_' + followers + '_' + engagementRate + '_' + niche);
		}
	}

	if (calculateBtn) {
		calculateBtn.addEventListener('click', function () {
			handleCalculate(true);
		});
	}

	Object.keys(fields).forEach(function (key) {
		fields[key].addEventListener('input', function () {
			if (hasCalculated) {
				handleCalculate(false);
			}
		});
		fields[key].addEventListener('change', function () {
			if (hasCalculated) {
				handleCalculate(false);
			}
		});
	});
})();
