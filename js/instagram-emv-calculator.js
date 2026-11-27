(function () {
	'use strict';

	const root = document.querySelector('[data-emv-calculator]');
	if (!root) {
		return;
	}

	const resultsEl = root.querySelector('[data-results]');
	const calculateBtn = root.querySelector('[data-calculate]');
	const rates = {
		cpm: root.querySelector('[data-rate="cpm"]'),
		like: root.querySelector('[data-rate="like"]'),
		comment: root.querySelector('[data-rate="comment"]')
	};
	let hasCalculated = false;

	function currency(value) {
		return new Intl.NumberFormat('en-US', {
			style: 'currency',
			currency: 'USD',
			minimumFractionDigits: value % 1 === 0 ? 0 : 2,
			maximumFractionDigits: 2
		}).format(value);
	}

	function formatNumber(value) {
		return new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(value);
	}

	function display(selector, value) {
		const el = root.querySelector(selector);
		if (el) {
			el.textContent = value;
		}
	}

	function updateRateLabels() {
		display('[data-rate-value="cpm"]', currency(Number(rates.cpm.value)));
		display('[data-rate-value="like"]', currency(Number(rates.like.value)));
		display('[data-rate-value="comment"]', currency(Number(rates.comment.value)));
		Object.keys(rates).forEach(function (key) {
			const input = rates[key];
			const min = Number(input.min);
			const max = Number(input.max);
			const fill = ((Number(input.value) - min) / (max - min)) * 100;
			input.style.setProperty('--rate-fill', fill + '%');
			if (input.parentElement) {
				input.parentElement.style.setProperty('--rate-fill', fill + '%');
			}
		});
	}

	function calculateEmv(input) {
		const usingViews = input.avgReelViews !== null && input.avgReelViews > 0;
		const impressions = usingViews ? input.avgReelViews : input.followers * 0.3;
		const impressionsValue = (impressions / 1000) * input.cpm;
		const likesValue = input.avgLikes * input.valuePerLike;
		const commentsValue = input.avgComments * input.valuePerComment;
		const emvPerPost = impressionsValue + likesValue + commentsValue;
		const posts = input.postsInCampaign < 1 ? 1 : input.postsInCampaign;
		return {
			impressions: impressions,
			usingViews: usingViews,
			impressionsValue: impressionsValue,
			likesValue: likesValue,
			commentsValue: commentsValue,
			emvPerPost: emvPerPost,
			totalCampaignEmv: emvPerPost * posts,
			posts: posts
		};
	}

	function handleCalculate(fromUserClick) {
		const followers = parseInt(String(root.querySelector('[data-field="followers"]').value).replace(/,/g, ''), 10) || 0;
		const avgLikes = parseInt(String(root.querySelector('[data-field="likes"]').value).replace(/,/g, ''), 10) || 0;
		const avgComments = parseInt(String(root.querySelector('[data-field="comments"]').value).replace(/,/g, ''), 10) || 0;
		const viewsRaw = String(root.querySelector('[data-field="views"]').value).trim();
		const avgReelViews = viewsRaw === '' ? null : parseInt(viewsRaw.replace(/,/g, ''), 10) || 0;
		const posts = parseInt(String(root.querySelector('[data-field="posts"]').value).replace(/,/g, ''), 10) || 1;

		const result = calculateEmv({
			followers: followers,
			avgLikes: avgLikes,
			avgComments: avgComments,
			avgReelViews: avgReelViews,
			postsInCampaign: posts,
			cpm: Number(rates.cpm.value),
			valuePerLike: Number(rates.like.value),
			valuePerComment: Number(rates.comment.value)
		});

		display('[data-result="campaign"]', currency(result.totalCampaignEmv));
		display('[data-result="posts-label"]', 'across ' + result.posts + (result.posts === 1 ? ' post' : ' posts'));
		display('[data-result="per-post"]', currency(result.emvPerPost));
		display('[data-result="impressions-value"]', currency(result.impressionsValue));
		display('[data-result="likes-value"]', currency(result.likesValue));
		display('[data-result="comments-value"]', currency(result.commentsValue));
		display('[data-result="impressions"]', formatNumber(result.impressions));
		display('[data-result="impressions-note"]', result.usingViews ? 'Your avg Reel views' : 'Estimated at ~30% of followers');
		display('[data-result="likes-note"]', formatNumber(avgLikes) + ' × ' + currency(Number(rates.like.value)));
		display('[data-result="comments-note"]', formatNumber(avgComments) + ' × ' + currency(Number(rates.comment.value)));
		display('[data-result="likes-value-card"]', currency(result.likesValue));
		display('[data-result="comments-value-card"]', currency(result.commentsValue));

		hasCalculated = true;
		if (calculateBtn) {
			const label = calculateBtn.querySelector('[data-calculate-label]');
			if (label) {
				label.textContent = 'Recalculate EMV';
			} else {
				calculateBtn.textContent = 'Recalculate EMV';
			}
		}
		if (fromUserClick && resultsEl) {
			resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
		if (fromUserClick && window.bfTrackSuccess) {
			window.bfTrackSuccess('instagram-emv-calculator', 'emv_' + followers + '_' + posts);
		}
	}

	updateRateLabels();
	handleCalculate(false);

	if (calculateBtn) {
		calculateBtn.addEventListener('click', function () {
			handleCalculate(true);
		});
	}

	root.querySelectorAll('input').forEach(function (field) {
		field.addEventListener('input', function () {
			updateRateLabels();
			if (hasCalculated) {
				handleCalculate(false);
			}
		});
	});
})();
