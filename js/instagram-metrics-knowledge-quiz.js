(function () {
	'use strict';

	const root = document.querySelector('[data-quiz]');
	if (!root) {
		return;
	}

	const QUIZ_QUESTIONS = [
		{ q: 'What is the difference between reach and impressions on Instagram?', options: ['Reach counts unique accounts that saw your content; impressions count total views, including repeats', 'They are the same metric under two different names', 'Impressions count unique accounts; reach counts total views', 'Reach only counts your followers; impressions count everyone'], correct: 0, explain: 'Reach = unique accounts, impressions (now shown as “views”) = total displays. If one person sees your post three times, that is 1 reach and 3 impressions.' },
		{ q: 'What is the most common formula for Instagram engagement rate?', options: ['Followers ÷ Likes × 100', 'Likes ÷ Story views × 100', '(Likes + Comments) ÷ Followers × 100', '(Shares − Saves) ÷ Reach × 10'], correct: 2, explain: 'The industry-standard formula divides total interactions by followers and multiplies by 100.' },
		{ q: 'When someone saves your post, what does that signal?', options: ['Nothing — saves are not used in ranking at all', 'The content was valuable enough to come back to — a strong quality signal', 'The person wants to report your post', 'The person has muted your account'], correct: 1, explain: 'A save is a deliberate, high-intent action. Content that earns saves tends to be favored in distribution.' },
		{ q: 'A typical average engagement rate across Instagram accounts is roughly:', options: ['15–20% for everyone', 'Exactly 5%, fixed by Instagram', 'Below 0.01%', 'Around 1–3%, higher for small accounts and lower for very large ones'], correct: 3, explain: 'Industry studies consistently land in the 1–3% range by followers. Compare within a size bracket.' },
		{ q: 'What does the term “shadowban” refer to?', options: ['Reduced visibility — your content stops being recommended in places like hashtags and Explore, without any notification', 'An official suspension email from Meta', 'Losing your verified badge', 'Your app switching to dark mode'], correct: 0, explain: 'Shadowban is informal language for reduced distribution. Instagram’s Account Status screen lets you check if content is limited.' },
		{ q: 'In Story insights, what does the “Exited” metric mean?', options: ['Viewers replied to your story', 'Viewers tapped back to rewatch the previous slide', 'Viewers closed the Stories viewer while on your story', 'Viewers took a screenshot'], correct: 2, explain: 'Exits count people who left Stories entirely from that slide. Forward taps and next-story swipes are tracked separately.' },
		{ q: 'Which factor matters most for how widely a reel gets distributed?', options: ['The number of hashtags in the caption', 'How long people actually watch it — retention and rewatches', 'How many accounts you follow', 'Uploading at exactly midnight'], correct: 1, explain: 'Reels people watch through (or rewatch) get pushed to more viewers. Watch time is a heavily weighted signal.' },
		{ q: 'Which behavior has Instagram’s head Adam Mosseri publicly named among the most important ranking signals for reels?', options: ['Using all 30 hashtags on every post', 'Posting from a desktop computer', 'Following more accounts in your niche', 'Sends per reach — how often viewers share the reel with friends'], correct: 3, explain: 'Mosseri has said “sends per reach” is one of the top signals: content people share via DM gets amplified.' },
		{ q: 'What typically happens to your engagement rate after buying followers?', options: ['It drops — purchased followers do not like, comment, or buy anything', 'It rises in proportion to the new followers', 'It stays exactly the same', 'Instagram recalculates it upward as a reward'], correct: 0, explain: 'Bought followers are mostly bots or inactive. Interaction counts stay flat while the follower denominator grows.' },
		{ q: 'What matters most about posting cadence on Instagram?', options: ['Posting 10+ times a day, no matter the quality', 'Only posting once a month to build suspense', 'A consistent schedule you can actually sustain', 'Always posting at exactly 9:00 AM'], correct: 2, explain: 'Consistency beats bursts. A sustainable rhythm outperforms a week of daily posts followed by silence.' },
		{ q: 'What do UTM parameters on a link actually do?', options: ['Make the link load faster', 'Tag the link so analytics tools can attribute traffic to a specific source and campaign', 'Encrypt the link against hackers', 'Automatically shorten the link'], correct: 1, explain: 'UTM parameters like utm_source and utm_campaign are tags read by analytics tools so you can see which campaign drove each visit.' },
		{ q: 'Under Meta’s messaging policy, what is the standard window for a business (or its automation tool) to message a person after that person’s last message?', options: ['There is no time limit', '7 days', '1 hour', '24 hours'], correct: 3, explain: 'Meta’s standard messaging window is 24 hours from the person’s last message.' }
	];
	const LETTERS = ['A', 'B', 'C', 'D'];

	function getTierForScore(s) {
		if (s === 12) {
			return { name: 'Expert', text: 'A perfect score. You understand Instagram analytics better than most social media managers — reach, ranking signals, and the compliance rules included.' };
		}
		if (s >= 9) {
			return { name: 'Advanced', text: 'You read insights like a pro. Only edge cases got past you — check the review below for the last few details.' };
		}
		if (s >= 5) {
			return { name: 'Intermediate', text: 'You have the fundamentals, but some algorithm mechanics and policy details are still fuzzy. The review below shows which concepts to brush up on.' };
		}
		return { name: 'Beginner', text: 'You are mostly going by feel right now — which is normal, and fixable. Start with reach vs impressions and the engagement rate formula, then retake in a week.' };
	}

	const card = root.querySelector('[data-quiz-card]');
	const resultsEl = root.querySelector('[data-quiz-results]');
	const reviewEl = root.querySelector('[data-quiz-review]');
	const reviewList = root.querySelector('[data-review-list]');
	const optionsEl = root.querySelector('[data-q-options]');
	const explainEl = root.querySelector('[data-q-explain]');
	const verdictEl = root.querySelector('[data-q-verdict]');
	const explainText = root.querySelector('[data-q-explain-text]');
	const nextBtn = root.querySelector('[data-q-next]');
	const nextLabel = root.querySelector('[data-q-next-label]');
	let idx = 0;
	let score = 0;
	let answers = [];
	let answered = false;

	function renderQuestion() {
		const currentQ = QUIZ_QUESTIONS[idx];
		root.querySelector('[data-q-meta]').textContent = 'Question ' + (idx + 1) + ' of ' + QUIZ_QUESTIONS.length;
		root.querySelector('[data-q-score]').textContent = 'Score: ' + score;
		root.querySelector('[data-q-progress]').style.width = ((idx / QUIZ_QUESTIONS.length) * 100).toFixed(1) + '%';
		root.querySelector('[data-q-text]').textContent = currentQ.q;
		explainEl.hidden = true;
		explainEl.classList.remove('is-ok', 'is-bad');
		nextBtn.hidden = true;
		nextLabel.textContent = idx === QUIZ_QUESTIONS.length - 1 ? 'See your results' : 'Next question';
		optionsEl.innerHTML = currentQ.options.map(function (opt, i) {
			return '<button class="ig-quiz-option" type="button" data-opt="' + i + '"><span class="ig-quiz-letter">' + LETTERS[i] + '</span><span class="ig-quiz-option-text">' + opt + '</span></button>';
		}).join('');
	}

	function renderReview() {
		reviewList.innerHTML = QUIZ_QUESTIONS.map(function (item, i) {
			const chosen = answers[i];
			const isOk = chosen === item.correct;
			let body = '';
			if (isOk) {
				body = '<p class="ig-quiz-review-ok"><strong>Your answer:</strong> ' + item.options[item.correct] + '</p>';
			} else {
				body = '<p class="ig-quiz-review-bad"><strong>Your answer:</strong> ' + (item.options[chosen] || '—') + '</p>' +
					'<p class="ig-quiz-review-ok"><strong>Correct:</strong> ' + item.options[item.correct] + '</p>';
			}
			return '<article class="ig-quiz-review-item' + (isOk ? ' is-ok' : ' is-bad') + '"><p class="ig-quiz-review-q">' + (i + 1) + '. ' + item.q + '</p>' + body + '<p class="ig-quiz-review-explain">' + item.explain + '</p></article>';
		}).join('');
	}

	function showResults() {
		const tier = getTierForScore(score);
		card.hidden = true;
		resultsEl.hidden = false;
		reviewEl.hidden = false;
		root.querySelector('[data-r-score]').textContent = String(score);
		root.querySelector('[data-r-tier]').textContent = tier.name;
		root.querySelector('[data-r-text]').textContent = tier.text;
		root.querySelector('[data-q-progress]').style.width = '100%';
		renderReview();
		resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		if (window.bfTrackSuccess) {
			window.bfTrackSuccess('instagram-metrics-knowledge-quiz', 'quiz_' + score + '_' + tier.name);
		}
	}

	optionsEl.addEventListener('click', function (event) {
		const btn = event.target.closest('[data-opt]');
		if (!btn || answered) {
			return;
		}
		answered = true;
		const chosen = Number(btn.getAttribute('data-opt'));
		answers[idx] = chosen;
		const currentQ = QUIZ_QUESTIONS[idx];
		const ok = chosen === currentQ.correct;
		if (ok) {
			score += 1;
		}
		optionsEl.querySelectorAll('[data-opt]').forEach(function (option) {
			const i = Number(option.getAttribute('data-opt'));
			option.disabled = true;
			if (i === currentQ.correct) {
				option.classList.add('is-correct');
			} else if (i === chosen) {
				option.classList.add('is-wrong');
			} else {
				option.classList.add('is-muted');
			}
		});
		explainEl.hidden = false;
		explainEl.classList.toggle('is-ok', ok);
		explainEl.classList.toggle('is-bad', !ok);
		verdictEl.textContent = ok ? 'Correct' : 'Not quite';
		explainText.textContent = currentQ.explain;
		nextBtn.hidden = false;
		root.querySelector('[data-q-score]').textContent = 'Score: ' + score;
	});

	nextBtn.addEventListener('click', function () {
		if (idx < QUIZ_QUESTIONS.length - 1) {
			idx += 1;
			answered = false;
			renderQuestion();
			card.scrollIntoView({ behavior: 'smooth', block: 'start' });
		} else {
			showResults();
		}
	});

	root.querySelector('[data-retake]').addEventListener('click', function () {
		idx = 0;
		score = 0;
		answers = [];
		answered = false;
		resultsEl.hidden = true;
		reviewEl.hidden = true;
		card.hidden = false;
		root.querySelector('[data-share-status]').hidden = true;
		renderQuestion();
		card.scrollIntoView({ behavior: 'smooth', block: 'start' });
	});

	root.querySelector('[data-share]').addEventListener('click', function () {
		const tier = getTierForScore(score).name;
		const text = 'I scored ' + score + '/12 (' + tier + ') on the free Instagram Metrics Knowledge Quiz. ' + window.location.href;
		const status = root.querySelector('[data-share-status]');
		navigator.clipboard.writeText(text).then(function () {
			status.hidden = false;
			status.textContent = 'Copied — paste it in your Story, bio, or group chat.';
		}).catch(function () {
			status.hidden = false;
			status.textContent = 'Could not copy. Copy the URL manually.';
		});
	});

	renderQuestion();
})();
