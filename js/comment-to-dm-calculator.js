(function () {
	'use strict';

	const root = document.querySelector('[data-comment-dm-calculator]');
	if (!root) {
		return;
	}

	const baselineInputs = {
		comments: root.querySelector('[data-baseline="comments"]'),
		posts: root.querySelector('[data-baseline="posts"]'),
		leadValue: root.querySelector('[data-baseline="lead-value"]')
	};
	const rateInputs = {
		trigger: root.querySelector('[data-rate="trigger"]'),
		open: root.querySelector('[data-rate="open"]'),
		click: root.querySelector('[data-rate="click"]'),
		conversion: root.querySelector('[data-rate="conversion"]')
	};

	function calculate(values) {
		const monthlyComments = values.comments * values.posts;
		const dmsSent = monthlyComments * values.trigger / 100;
		const dmsOpened = dmsSent * values.open / 100;
		const linkClicks = dmsOpened * values.click / 100;
		const leads = linkClicks * values.conversion / 100;

		return {
			monthlyComments: monthlyComments,
			dmsSent: dmsSent,
			dmsOpened: dmsOpened,
			linkClicks: linkClicks,
			leads: leads,
			monthlyValue: leads * values.leadValue,
			manualHours: dmsSent * 1.5 / 60
		};
	}

	function compactNumber(value) {
		return new Intl.NumberFormat('en-US', {
			notation: 'compact',
			maximumFractionDigits: 1
		}).format(Math.round(value));
	}

	function currency(value) {
		if (value >= 1000000) {
			return '$' + compactNumber(value);
		}
		return new Intl.NumberFormat('en-US', {
			style: 'currency',
			currency: 'USD',
			minimumFractionDigits: value % 1 !== 0 ? 2 : 0,
			maximumFractionDigits: 2
		}).format(value);
	}

	function display(selector, value) {
		const element = root.querySelector(selector);
		if (element) {
			element.textContent = value;
		}
	}

	function update() {
		const values = {
			comments: Math.max(0, Number(baselineInputs.comments.value) || 0),
			posts: Math.max(0, Number(baselineInputs.posts.value) || 0),
			leadValue: Math.max(0, Number(baselineInputs.leadValue.value) || 0),
			trigger: Number(rateInputs.trigger.value),
			open: Number(rateInputs.open.value),
			click: Number(rateInputs.click.value),
			conversion: Number(rateInputs.conversion.value)
		};
		const result = calculate(values);

		Object.keys(rateInputs).forEach(function (key) {
			display('[data-rate-value="' + key + '"]', rateInputs[key].value + '%');
			rateInputs[key].style.setProperty('--rate-fill', rateInputs[key].value + '%');
			rateInputs[key].parentElement.style.setProperty('--rate-fill', rateInputs[key].value + '%');
		} );

		display('[data-result="value"]', currency(result.monthlyValue));
		display('[data-result="comments"]', compactNumber(result.monthlyComments));
		display('[data-result="dms"]', compactNumber(result.dmsSent));
		display('[data-result="opened"]', compactNumber(result.dmsOpened));
		display('[data-result="clicks"]', compactNumber(result.linkClicks));
		display('[data-result="leads"]', compactNumber(result.leads));
		display('[data-result="hours"]', compactNumber(result.manualHours) + (result.manualHours === 1 ? ' hour' : ' hours'));
		display('[data-funnel="comments"]', compactNumber(result.monthlyComments));
		display('[data-funnel="dms"]', compactNumber(result.dmsSent));
		display('[data-funnel="opened"]', compactNumber(result.dmsOpened));
		display('[data-funnel="clicks"]', compactNumber(result.linkClicks));
		display('[data-funnel="leads"]', compactNumber(result.leads));

		if (fromUser && result.monthlyValue > 0) {
			clearTimeout(trackTimeout);
			trackTimeout = setTimeout(function () {
				if (window.bfTrackSuccess) {
					window.bfTrackSuccess('instagram-comment-to-dm-calculator', 'cdm_' + values.comments + '_' + values.posts + '_' + values.leadValue);
				}
			}, 1000);
		}
	}

	let trackTimeout = 0;

	Object.values(baselineInputs).forEach(function (input) {
		input.addEventListener('input', function () { update(true); });
	} );
	Object.values(rateInputs).forEach(function (input) {
		input.addEventListener('input', function () { update(true); });
	} );

	const resetButton = root.querySelector('[data-reset-calculator]');
	if (resetButton) {
		resetButton.addEventListener('click', function () {
			baselineInputs.comments.value = '50';
			baselineInputs.posts.value = '12';
			baselineInputs.leadValue.value = '5';
			rateInputs.trigger.value = '60';
			rateInputs.open.value = '80';
			rateInputs.click.value = '35';
			rateInputs.conversion.value = '20';
			update();
		} );
	}

	update();

	const faq = document.getElementById('comment-dm-faq-accordion');
	if (faq) {
		faq.querySelectorAll('.faq-header').forEach(function (button) {
			button.addEventListener('click', function () {
				const item = button.closest('.faq-item');
				const isOpen = item.classList.toggle('active');
				button.setAttribute('aria-expanded', String(isOpen));
			} );
		} );
	}
}());
