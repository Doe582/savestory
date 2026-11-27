(function () {
	'use strict';

	const root = document.querySelector('[data-audit]');
	if (!root) {
		return;
	}

	const FREQ_POINTS = { daily: 50, '46': 46, '23': 38, weekly: 26, monthly: 12, rarely: 4 };
	const FREQ_OK = { daily: true, '46': true, '23': true, weekly: false, monthly: false, rarely: false };
	const resultsEl = root.querySelector('[data-results]');
	const calculateBtn = root.querySelector('[data-calculate]');

	function clamp(n, lo, hi) {
		return Math.min(hi, Math.max(lo, n));
	}

	function goodER(followers) {
		if (followers < 1000) {
			return 5;
		}
		if (followers < 10000) {
			return 3;
		}
		if (followers < 100000) {
			return 1.5;
		}
		if (followers < 1000000) {
			return 1;
		}
		return 0.5;
	}

	function runAudit(followers, following, postsCount, likes, comments, reelViews, freq, t) {
		followers = Math.max(1, followers || 0);
		following = Math.max(0, following || 0);
		postsCount = Math.max(0, postsCount || 0);
		likes = Math.max(0, likes || 0);
		comments = Math.max(0, comments || 0);
		reelViews = Math.max(0, reelViews || 0);
		const er = ((likes + comments) / followers) * 100;
		const target = goodER(followers);
		const ratio = er / target;
		let engScore = clamp(ratio, 0, 1) * 75;
		if (ratio > 1) {
			engScore += clamp((ratio - 1) * 20, 0, 10);
		}
		const totalInteractions = likes + comments;
		const commentShare = totalInteractions > 0 ? comments / totalInteractions : 0;
		let commentBonus = 0;
		if (commentShare >= 0.06) {
			commentBonus = 15;
		} else if (commentShare >= 0.03) {
			commentBonus = 10;
		} else if (commentShare >= 0.015) {
			commentBonus = 5;
		}
		engScore = Math.round(clamp(engScore + commentBonus, 0, 100));
		const fRatio = following > 0 ? followers / following : followers > 0 ? 99 : 0;
		let ratioPts;
		if (fRatio >= 3) {
			ratioPts = 50;
		} else if (fRatio >= 1.5) {
			ratioPts = 42;
		} else if (fRatio >= 1) {
			ratioPts = 33;
		} else if (fRatio >= 0.5) {
			ratioPts = 20;
		} else {
			ratioPts = 8;
		}
		const growthScore = Math.round(clamp(ratioPts + (FREQ_POINTS[freq] || 4), 0, 100));
		const profileScore = (t.bioCta ? 25 : 0) + (t.linkBio ? 25 : 0) + (t.keywordName ? 25 : 0) + (t.highlights ? 25 : 0);
		let contentScore = (t.reelsWeekly ? 20 : 0) + (t.storiesDaily ? 20 : 0) + (t.replies ? 20 : 0) + (t.visualStyle ? 20 : 0);
		const reelReach = reelViews / followers;
		let reelBonus = 0;
		if (reelReach >= 0.5) {
			reelBonus = 20;
		} else if (reelReach >= 0.25) {
			reelBonus = 14;
		} else if (reelReach >= 0.1) {
			reelBonus = 8;
		} else if (reelReach > 0) {
			reelBonus = 3;
		}
		contentScore = Math.round(clamp(contentScore + reelBonus, 0, 100));
		let overall = Math.round(0.35 * engScore + 0.2 * growthScore + 0.25 * profileScore + 0.2 * contentScore);
		overall = clamp(overall, 0, 100);
		let grade;
		let summary;
		if (overall >= 85) {
			grade = 'Excellent';
			summary = 'Your account is in great shape. Protect the habits that got you here and use the remaining items as fine-tuning.';
		} else if (overall >= 70) {
			grade = 'Strong';
			summary = 'Solid foundations with a few clear gaps. The high-priority items below are worth fixing this week.';
		} else if (overall >= 55) {
			grade = 'Developing';
			summary = 'You have momentum but you are leaving reach and conversions on the table. Work the action list top to bottom.';
		} else if (overall >= 40) {
			grade = 'Needs Work';
			summary = 'Several fundamentals are missing. Most of the fixes below are quick, and profile fixes take one sitting.';
		} else {
			grade = 'At Risk';
			summary = 'The account needs a reset on fundamentals. Start with the profile checklist, then rebuild posting consistency.';
		}
		const actions = [];
		if (ratio < 1) {
			actions.push({ priority: 1, area: 'Engagement', title: 'Raise your engagement rate (currently ' + er.toFixed(2) + '%)', tip: 'Typical “good” for your size is about ' + target.toFixed(1) + '%. Post when your audience is online, end captions with a question, and reply in the first hour.' });
		}
		if (commentShare < 0.03 && totalInteractions > 0) {
			actions.push({ priority: 2, area: 'Engagement', title: 'Spark more comments, not just likes', tip: 'Comments are under 3% of your interactions. Ask a specific question or use comment-to-DM mechanics.' });
		}
		if (!t.replies) {
			actions.push({ priority: 1, area: 'Engagement', title: 'Start replying to comments', tip: 'Unanswered comments tell the algorithm the conversation is dead. Reply within the first hour.' });
		}
		if (!FREQ_OK[freq]) {
			actions.push({ priority: freq === 'weekly' ? 2 : 1, area: 'Growth', title: 'Post more consistently', tip: 'Aim for at least 3 posts per week on a schedule you can sustain.' });
		}
		if (postsCount > 0 && postsCount < 12) {
			actions.push({ priority: 2, area: 'Growth', title: 'Build a deeper content library (only ' + postsCount + ' posts)', tip: 'Get to 12+ posts covering your core topics before pushing for growth.' });
		}
		if (fRatio < 1) {
			actions.push({ priority: 2, area: 'Growth', title: 'Rebalance your follower-to-following ratio', tip: 'Unfollow inactive accounts gradually and let the ratio recover as you grow.' });
		}
		if (!t.bioCta) {
			actions.push({ priority: 1, area: 'Profile', title: 'Add a clear call-to-action to your bio', tip: 'One CTA, one action — tell visitors exactly what to do next.' });
		}
		if (!t.linkBio) {
			actions.push({ priority: 2, area: 'Profile', title: 'Add a link in bio', tip: 'Point it at your best next step and reference it in captions and stories.' });
		}
		if (!t.keywordName) {
			actions.push({ priority: 1, area: 'Profile', title: 'Put keywords in your name field', tip: 'The name field is searchable. “Alex | Travel Tips” surfaces you for travel tips searches.' });
		}
		if (!t.highlights) {
			actions.push({ priority: 3, area: 'Profile', title: 'Set up story highlights', tip: 'Start with 3–5: Start Here, Results, FAQ, and your main topics.' });
		}
		if (!t.reelsWeekly) {
			actions.push({ priority: 1, area: 'Content', title: 'Publish at least one reel per week', tip: 'Reels are Instagram’s primary discovery surface.' });
		}
		if (!t.storiesDaily) {
			actions.push({ priority: 2, area: 'Content', title: 'Use stories daily', tip: 'Polls, questions, and sliders train your audience to engage.' });
		}
		if (!t.visualStyle) {
			actions.push({ priority: 3, area: 'Content', title: 'Tighten your visual consistency', tip: 'Pick 2–3 colors, one or two fonts, and a repeatable cover format.' });
		}
		if (reelReach < 0.25 && t.reelsWeekly) {
			actions.push({ priority: 2, area: 'Content', title: 'Improve reel hooks — views are low vs your followers', tip: 'Rework the first 2 seconds: state the payoff immediately and cut anything before the hook.' });
		}
		actions.sort(function (a, b) {
			return a.priority - b.priority;
		});
		return {
			overall: overall,
			grade: grade,
			summary: summary,
			engScore: engScore,
			growthScore: growthScore,
			profileScore: profileScore,
			contentScore: contentScore,
			actions: actions
		};
	}

	function checklist() {
		const t = {};
		root.querySelectorAll('[data-check]').forEach(function (btn) {
			t[btn.getAttribute('data-check')] = btn.classList.contains('is-on');
		});
		return t;
	}

	function handleCalculate(fromUserClick) {
		const res = runAudit(
			parseInt(root.querySelector('[data-field="followers"]').value, 10) || 0,
			parseInt(root.querySelector('[data-field="following"]').value, 10) || 0,
			parseInt(root.querySelector('[data-field="posts"]').value, 10) || 0,
			parseInt(root.querySelector('[data-field="likes"]').value, 10) || 0,
			parseInt(root.querySelector('[data-field="comments"]').value, 10) || 0,
			parseInt(root.querySelector('[data-field="views"]').value, 10) || 0,
			root.querySelector('[data-field="freq"]').value,
			checklist()
		);
		root.querySelector('[data-result="score"]').textContent = String(res.overall);
		root.querySelector('[data-result="grade"]').textContent = res.grade;
		root.querySelector('[data-result="summary"]').textContent = res.summary;
		root.querySelector('[data-result="eng"]').textContent = String(res.engScore);
		root.querySelector('[data-result="growth"]').textContent = String(res.growthScore);
		root.querySelector('[data-result="profile"]').textContent = String(res.profileScore);
		root.querySelector('[data-result="content"]').textContent = String(res.contentScore);
		root.querySelector('[data-actions]').innerHTML = res.actions.length ? res.actions.map(function (item) {
			const label = item.priority === 1 ? 'High priority' : item.priority === 2 ? 'Medium priority' : 'Lower priority';
			const level = item.priority === 1 ? 'high' : item.priority === 2 ? 'mid' : 'low';
			return '<article class="ig-audit-action is-' + level + '"><span class="ig-audit-action-meta">' + item.area + ' · ' + label + '</span><h3>' + item.title + '</h3><p>' + item.tip + '</p></article>';
		}).join('') : '<article class="ig-audit-action is-clear"><span class="ig-audit-action-meta">All clear</span><h3>No urgent gaps</h3><p>Keep the habits that earned this score. Re-run monthly to catch drift early.</p></article>';
		if (calculateBtn) {
			const label = calculateBtn.querySelector('[data-calculate-label]');
			if (label) {
				label.textContent = 'Re-run audit';
			}
		}
		if (fromUserClick && resultsEl) {
			resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
		if (fromUserClick && window.bfTrackSuccess) {
			window.bfTrackSuccess('instagram-account-audit', 'audit_' + followers + '_' + res.overall);
		}
	}

	root.querySelectorAll('[data-check]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			this.classList.toggle('is-on');
			this.setAttribute('aria-pressed', this.classList.contains('is-on') ? 'true' : 'false');
			handleCalculate(false);
		});
	});
	if (calculateBtn) {
		calculateBtn.addEventListener('click', function () {
			handleCalculate(true);
		});
	}
	root.querySelectorAll('input, select').forEach(function (field) {
		field.addEventListener('input', function () {
			handleCalculate(false);
		});
		field.addEventListener('change', function () {
			handleCalculate(false);
		});
	});
	handleCalculate(false);
})();
