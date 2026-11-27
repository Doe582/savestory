(function () {
	'use strict';

	const root = document.querySelector('[data-analyzer]');
	if (!root) {
		return;
	}

	const RETENTION_SCORES = { early: 25, half: 60, finish: 95 };
	const TIP_LIBRARY = {
		shares: { icon: '🚀', title: 'Make it send-worthy', desc: 'Shares are the single strongest distribution signal. Create content people want to forward: relatable tag-a-friend moments, hot takes, or useful resources.' },
		saves: { icon: '📌', title: 'Add save-worthy value', desc: 'Low saves mean people consume and move on. Pack in checklists, tutorials, templates, and a “save this for later” CTA.' },
		comments: { icon: '💬', title: 'Start a conversation', desc: 'End with one specific question, run a this-or-that, then reply fast — reply chains multiply comments.' },
		likes: { icon: '❤️', title: 'Fix the hook', desc: 'When even likes are low, the first impression is failing. Sharpen the first frame and lead with the payoff.' },
		reach: { icon: '📈', title: 'Break out of your bubble', desc: 'Views are mostly from existing followers. Hook in 1–2 seconds, use rising audio, and post when your audience is active.' },
		retention: { icon: '⏱️', title: 'Win the retention graph', desc: 'Cut the intro, add a visual change every few seconds, and consider shorter reels until watch-through improves.' }
	};
	const KEEP_TIPS = [
		{ icon: '🎯', title: 'This is working — systematize it', desc: 'Reverse-engineer the hook, format, topic, and length. Turn it into a repeatable series.' },
		{ icon: '🔥', title: 'Double down on distribution', desc: 'Reply in the first hour, share to Stories with a sticker, and consider a follow-up answering comment questions.' },
		{ icon: '💰', title: 'Convert the attention', desc: 'Set up a keyword auto-DM so the spike converts into subscribers and sales.' }
	];

	const RING = 2 * Math.PI * 84;
	const resultsEl = document.querySelector('[data-results]');
	const breakdownEl = document.querySelector('[data-breakdown]');
	const tipsWrap = document.querySelector('[data-tips-wrap]');
	const calculateBtn = root.querySelector('[data-calculate]');
	const viewsField = root.querySelector('[data-views-field]');
	const retentionField = root.querySelector('[data-retention-field]');
	const ringFill = document.querySelector('[data-ring-fill]');
	let contentType = 'reel';
	let hasCalculated = false;

	function scoreColor(score) {
		if (score >= 80) {
			return '#10b981';
		}
		if (score >= 60) {
			return '#34d399';
		}
		if (score >= 40) {
			return '#f59e0b';
		}
		if (score >= 20) {
			return '#f97316';
		}
		return '#f43f5e';
	}

	function scaleScore(value, good, excellent) {
		if (!isFinite(value) || value <= 0) {
			return 0;
		}
		if (value >= excellent) {
			return 100;
		}
		if (value >= good) {
			return 70 + ((value - good) / (excellent - good)) * 30;
		}
		return (value / good) * 70;
	}

	function analyzeContent(type, followers, views, likes, comments, shares, saves, retention) {
		const isReel = type === 'reel';
		followers = Math.max(1, followers);
		views = Math.max(1, views);
		const interactions = likes + comments + shares + saves;
		const er = interactions / followers;
		const denom = isReel ? views : followers;
		const saveRate = saves / denom;
		const shareRate = shares / denom;
		const commentRate = comments / denom;
		const likeRate = likes / denom;
		const vfRatio = views / followers;
		const pct = function (val) {
			return (val * 100).toFixed(2) + '%';
		};
		const retentionLabels = {
			early: 'Most drop off early',
			half: 'Most watch about half',
			finish: 'Most finish it'
		};
		let comps;
		if (isReel) {
			comps = [
				{ key: 'shares', name: 'Shares', weight: 30, score: scaleScore(shareRate, 0.005, 0.015), display: pct(shareRate) + ' of views' },
				{ key: 'saves', name: 'Saves', weight: 25, score: scaleScore(saveRate, 0.015, 0.04), display: pct(saveRate) + ' of views' },
				{ key: 'comments', name: 'Comments', weight: 15, score: scaleScore(commentRate, 0.003, 0.01), display: pct(commentRate) + ' of views' },
				{ key: 'likes', name: 'Likes', weight: 10, score: scaleScore(likeRate, 0.04, 0.1), display: pct(likeRate) + ' of views' },
				{ key: 'reach', name: 'Reach Beyond Followers', weight: 10, score: scaleScore(vfRatio, 1, 4), display: vfRatio.toFixed(1) + 'x followers' },
				{ key: 'retention', name: 'Watch-Through', weight: 10, score: RETENTION_SCORES[retention], display: retentionLabels[retention] }
			];
		} else {
			comps = [
				{ key: 'shares', name: 'Shares', weight: 30, score: scaleScore(shareRate, 0.003, 0.01), display: pct(shareRate) + ' of followers' },
				{ key: 'saves', name: 'Saves', weight: 30, score: scaleScore(saveRate, 0.01, 0.03), display: pct(saveRate) + ' of followers' },
				{ key: 'comments', name: 'Comments', weight: 20, score: scaleScore(commentRate, 0.005, 0.015), display: pct(commentRate) + ' of followers' },
				{ key: 'likes', name: 'Likes', weight: 20, score: scaleScore(likeRate, 0.02, 0.06), display: pct(likeRate) + ' of followers' }
			];
		}
		let total = 0;
		let weightSum = 0;
		comps.forEach(function (c) {
			total += c.score * c.weight;
			weightSum += c.weight;
		});
		const virality = Math.round(total / weightSum);
		let verdictTitle;
		let verdictText;
		let badgeText;
		if (virality >= 80) {
			verdictTitle = 'Viral-Ready';
			badgeText = 'Excellent';
			verdictText = 'This content has the profile Instagram amplifies: people are sharing it and saving it' + (isReel ? ', and watching it through' : ', and engaging deeply') + '. Study what made this one work.';
		} else if (virality >= 60) {
			verdictTitle = 'Strong Performer';
			badgeText = 'Strong';
			verdictText = 'Solid distribution signals. You are one or two component improvements away from breakout territory.';
		} else if (virality >= 40) {
			verdictTitle = 'Solid, But Not Spreading';
			badgeText = 'Average';
			verdictText = 'Your audience engages, but the content is not generating the shares and saves that push it to new people.';
		} else if (virality >= 20) {
			verdictTitle = 'Underperforming';
			badgeText = 'Weak';
			verdictText = 'Most distribution signals are below typical levels. Start with the lowest bar below.';
		} else {
			verdictTitle = 'Needs a Rethink';
			badgeText = 'Critical';
			verdictText = 'These numbers suggest the content is not landing. Revisit topic, hook, and who this is actually for.';
		}
		const weakComps = comps.filter(function (c) {
			return c.score < 60;
		}).sort(function (a, b) {
			return a.score * a.weight - b.score * b.weight;
		}).slice(0, 3);
		const tips = weakComps.length > 0 ? weakComps.map(function (c) {
			return TIP_LIBRARY[c.key];
		}) : KEEP_TIPS;
		return {
			virality: virality,
			verdictTitle: verdictTitle,
			verdictText: verdictText,
			badgeText: badgeText,
			comps: comps,
			tips: tips,
			rates: {
				er: er,
				saveRate: saveRate,
				shareRate: shareRate,
				vfRatio: vfRatio,
				isReel: isReel
			}
		};
	}

	function pct(val) {
		return (val * 100).toFixed(2) + '%';
	}

	function handleCalculate(fromUserClick) {
		const res = analyzeContent(
			contentType,
			parseInt(root.querySelector('[data-field="followers"]').value, 10) || 0,
			parseInt(root.querySelector('[data-field="views"]').value, 10) || 0,
			parseInt(root.querySelector('[data-field="likes"]').value, 10) || 0,
			parseInt(root.querySelector('[data-field="comments"]').value, 10) || 0,
			parseInt(root.querySelector('[data-field="shares"]').value, 10) || 0,
			parseInt(root.querySelector('[data-field="saves"]').value, 10) || 0,
			root.querySelector('[data-field="retention"]').value
		);
		const color = scoreColor(res.virality);
		root.ownerDocument.querySelector('[data-result="score"]').textContent = String(res.virality);
		const badge = root.ownerDocument.querySelector('[data-result="badge"]');
		badge.textContent = res.badgeText;
		badge.style.color = color;
		badge.style.borderColor = color + '55';
		badge.style.background = color + '18';
		const title = root.ownerDocument.querySelector('[data-result="title"]');
		title.textContent = res.verdictTitle;
		title.style.color = color;
		root.ownerDocument.querySelector('[data-result="verdict"]').textContent = res.verdictText;
		if (ringFill) {
			ringFill.style.strokeDasharray = String(RING);
			ringFill.style.strokeDashoffset = String(RING - (res.virality / 100) * RING);
		}
		const rates = [
			{ label: 'Engagement rate', value: pct(res.rates.er) },
			{ label: 'Save rate', value: pct(res.rates.saveRate) },
			{ label: 'Share rate', value: pct(res.rates.shareRate) }
		];
		if (res.rates.isReel) {
			rates.push({ label: 'Views ÷ followers', value: res.rates.vfRatio.toFixed(1) + 'x', accent: true });
		}
		root.ownerDocument.querySelector('[data-rates]').innerHTML = rates.map(function (item) {
			return '<article class="ig-analyzer-rate' + (item.accent ? ' is-accent' : '') + '"><span>' + item.label + '</span><strong>' + item.value + '</strong></article>';
		}).join('');
		const ratesEl = root.ownerDocument.querySelector('[data-rates]');
		if (ratesEl) {
			ratesEl.classList.toggle('is-reel', res.rates.isReel);
		}
		root.ownerDocument.querySelector('[data-rates-note]').textContent = res.rates.isReel
			? 'Engagement rate vs followers; save and share rates vs views.'
			: 'All rates measured against followers (reach isn’t available for this calc).';
		root.ownerDocument.querySelector('[data-comps]').innerHTML = res.comps.map(function (c) {
			const barColor = scoreColor(c.score);
			return '<div class="ig-analyzer-comp"><div class="ig-analyzer-comp-top"><span class="ig-analyzer-comp-name">' + c.name + '</span><span class="ig-analyzer-comp-weight">weight ' + c.weight + '%</span><span class="ig-analyzer-comp-display">' + c.display + '</span></div><div class="ig-calc-progress"><span style="width:' + Math.max(1, Math.min(100, c.score)) + '%;background:' + barColor + '"></span></div></div>';
		}).join('');
		root.ownerDocument.querySelector('[data-tips]').innerHTML = res.tips.map(function (t) {
			return '<article><h3>' + t.icon + ' ' + t.title + '</h3><p>' + t.desc + '</p></article>';
		}).join('');
		hasCalculated = true;
		if (calculateBtn) {
			const label = calculateBtn.querySelector('[data-calculate-label]');
			if (label) {
				label.textContent = 'Re-analyze content';
			}
		}
		if (resultsEl) {
			resultsEl.hidden = false;
		}
		if (breakdownEl) {
			breakdownEl.hidden = false;
		}
		if (tipsWrap) {
			tipsWrap.hidden = false;
		}
		if (fromUserClick && resultsEl) {
			resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
		if (fromUserClick && window.bfTrackSuccess) {
			window.bfTrackSuccess('instagram-reel-post-analyzer', 'analyzer_' + contentType + '_' + res.virality);
		}
	}

	function syncTypeUi() {
		const isReel = contentType === 'reel';
		if (viewsField) {
			viewsField.hidden = !isReel;
		}
		if (retentionField) {
			retentionField.hidden = !isReel;
		}
	}

	root.querySelectorAll('[data-type]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			contentType = this.getAttribute('data-type');
			root.querySelectorAll('[data-type]').forEach(function (other) {
				const on = other === btn;
				other.classList.toggle('is-on', on);
				other.setAttribute('aria-pressed', on ? 'true' : 'false');
			});
			syncTypeUi();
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
	if (ringFill) {
		ringFill.style.strokeDasharray = String(RING);
		ringFill.style.strokeDashoffset = String(RING);
	}
	syncTypeUi();
})();
