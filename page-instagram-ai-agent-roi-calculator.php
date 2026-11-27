<?php
/**
 * Template Name: Instagram AI Agent ROI Calculator
 *
 * @package savestory
 */

get_header();
?>

<div id="primary" class="content-area front-page-content-area">
	<main id="main" class="site-main front-page-main">
		<section class="hero-section hero-live-section" id="hero-section">
			<canvas class="hero-live-canvas" aria-hidden="true"></canvas>
			<div class="hero-inner-container">
				<div class="hero-badge">
					<span class="hero-badge-ig" aria-hidden="true"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/instagram.svg' ); ?>" alt="" width="18" height="18" /></span>
					<span class="hero-badge-text">Instagram AI Agent ROI Calculator</span>
				</div>
				<h1 class="hero-title">Instagram AI Agent ROI Calculator</h1>
				<p class="hero-subtitle">See how much revenue and time you could gain by automating your Instagram DMs with an AI agent.</p>
			</div>
		</section>

		<div class="front-page-body-container">
			<section class="comment-dm-section" aria-labelledby="roi-title">
				<div class="comment-dm-container">
					<header class="comment-dm-heading">
						<span class="comment-dm-eyebrow">LIVE ESTIMATE</span>
						<h2 id="roi-title">Your AI Agent ROI Funnel</h2>
						<p>Enter your current DM workflow - then calculate revenue, time, and cost impact.</p>
					</header>

					<div class="comment-dm-calculator" data-ai-roi-calculator>
						<section class="comment-dm-controls" aria-label="Calculator inputs">
							<div class="comment-dm-control-group">
								<div class="comment-dm-group-heading">
									<h3>Current workflow</h3>
									<p>Your current baseline numbers.</p>
								</div>
								<div class="comment-dm-baselines">
									<label class="comment-dm-number-field">
										<span>Daily Instagram DMs</span>
										<input type="number" min="0" step="1" value="30" inputmode="numeric" data-input="daily-dms" aria-label="Daily Instagram DMs">
										<small>Average DMs you get per day</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Avg response time (min)</span>
										<input type="number" min="0" step="1" value="90" inputmode="numeric" data-input="response-time" aria-label="Avg response time">
										<small>How long it takes to reply</small>
									</label>
									<label class="comment-dm-number-field">
										<span>DM conversion rate (%)</span>
										<input type="number" min="0" step="0.1" value="2" inputmode="decimal" data-input="conversion-rate" aria-label="DM conversion rate">
										<small>% that convert</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Avg order / deal value</span>
										<span class="comment-dm-currency-input"><span aria-hidden="true">$</span><input type="number" min="0" step="1" value="50" inputmode="decimal" data-input="deal-value" aria-label="Avg order / deal value"></span>
										<small>Revenue per conversion</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Hours on DMs / day</span>
										<input type="number" min="0" step="0.1" value="2" inputmode="decimal" data-input="daily-hours" aria-label="Hours on DMs / day">
										<small>Time spent messaging manually</small>
									</label>
									<label class="comment-dm-number-field">
										<span>Your hourly rate</span>
										<span class="comment-dm-currency-input"><span aria-hidden="true">$</span><input type="number" min="0" step="1" value="25" inputmode="decimal" data-input="hourly-rate" aria-label="Your hourly rate"></span>
										<small>Value of your time</small>
									</label>
								</div>
							</div>
							<button class="comment-dm-reset" type="button" data-reset-calculator>Reset to defaults</button>
						</section>

						<section class="comment-dm-results" aria-label="Estimated monthly results" aria-live="polite">
							<div class="comment-dm-results-top" style="padding-bottom: 24px;">
								<span class="comment-dm-eyebrow">YOUR AI AGENT ROI</span>
								<p>ROI on InstantDM</p>
								<strong data-result="roi">0%</strong>
								<small>Based on $9.99/mo plan</small>
							</div>
							<dl class="comment-dm-metrics" style="gap: 20px;">
								<div><dt>Monthly revenue increase</dt><dd data-result="revenue-increase">$0</dd></div>
								<div><dt>Monthly time saved</dt><dd data-result="time-saved">0 hrs</dd></div>
								<div><dt>Monthly cost savings</dt><dd data-result="cost-savings">$0</dd></div>
							</dl>
						</section>
					</div>
				</div>
			</section>

			<!-- Comparison Table -->
			<section class="compare-automation-section">
				<div class="compare-automation-container">
					<header class="compare-automation-header">
						<span class="compare-eyebrow">COMPARE</span>
						<h2 class="compare-title">Before vs after AI agent</h2>
					</header>
					
					<div class="compare-table-wrapper">
						<table class="compare-table">
							<thead>
								<tr>
									<th>FACTOR</th>
									<th>NOW (MANUAL)</th>
									<th class="highlight-col">WITH AI AGENT</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td><strong>Response time</strong></td>
									<td id="t-response-time-manual">90 min</td>
									<td class="highlight-col">&lt;10 seconds</td>
								</tr>
								<tr>
									<td><strong>DMs answered</strong></td>
									<td>Delayed</td>
									<td class="highlight-col">100%</td>
								</tr>
								<tr>
									<td><strong>Conversion rate</strong></td>
									<td id="t-conversion-rate-manual">2%</td>
									<td class="highlight-col">7.0%</td>
								</tr>
								<tr>
									<td><strong>Monthly conversions</strong></td>
									<td id="t-monthly-conversions-manual">18</td>
									<td id="t-monthly-conversions-ai" class="highlight-col">63</td>
								</tr>
								<tr>
									<td><strong>Monthly revenue from DMs</strong></td>
									<td id="t-monthly-revenue-manual">$900</td>
									<td id="t-monthly-revenue-ai" class="highlight-col">$3,150</td>
								</tr>
								<tr>
									<td><strong>Hours on DMs / month</strong></td>
									<td id="t-hours-manual">60 hrs</td>
									<td class="highlight-col">~2 hrs (review only)</td>
								</tr>
								<tr>
									<td><strong>Monthly cost</strong></td>
									<td id="t-cost-manual">$1,500</td>
									<td class="highlight-col">$9.99</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</section>

			<?php get_template_part( 'template-parts/faq-ai-agent-roi' ); ?>
		</div>
	</main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calc = document.querySelector('[data-ai-roi-calculator]');
    if (!calc) return;

    const inputs = {
        dailyDms: calc.querySelector('[data-input="daily-dms"]'),
        responseTime: calc.querySelector('[data-input="response-time"]'),
        conversionRate: calc.querySelector('[data-input="conversion-rate"]'),
        dealValue: calc.querySelector('[data-input="deal-value"]'),
        dailyHours: calc.querySelector('[data-input="daily-hours"]'),
        hourlyRate: calc.querySelector('[data-input="hourly-rate"]')
    };

    const initialValues = {
        dailyDms: "30",
        responseTime: "90",
        conversionRate: "2",
        dealValue: "50",
        dailyHours: "2",
        hourlyRate: "25"
    };

    const results = {
        roi: calc.querySelector('[data-result="roi"]'),
        revenueIncrease: calc.querySelector('[data-result="revenue-increase"]'),
        timeSaved: calc.querySelector('[data-result="time-saved"]'),
        costSavings: calc.querySelector('[data-result="cost-savings"]'),
        tResponseTimeManual: document.getElementById('t-response-time-manual'),
        tConversionRateManual: document.getElementById('t-conversion-rate-manual'),
        tMonthlyConversionsManual: document.getElementById('t-monthly-conversions-manual'),
        tMonthlyConversionsAi: document.getElementById('t-monthly-conversions-ai'),
        tMonthlyRevenueManual: document.getElementById('t-monthly-revenue-manual'),
        tMonthlyRevenueAi: document.getElementById('t-monthly-revenue-ai'),
        tHoursManual: document.getElementById('t-hours-manual'),
        tCostManual: document.getElementById('t-cost-manual')
    };

    const AI_AGENT_ASSUMPTIONS = {
        conversionRate: 7,
        responseTimeSeconds: 10,
        monthlyHours: 2,
        monthlyCost: 9.99
    };
    const DAYS_PER_MONTH = 30;

    function formatNum(num) {
        return new Intl.NumberFormat("en-US", { maximumFractionDigits: 0 }).format(num);
    }
    function formatCurrency(num) {
        return new Intl.NumberFormat("en-US", { style: "currency", currency: "USD", maximumFractionDigits: 0 }).format(num);
    }

    function calculate() {
        const dailyDms = Number(inputs.dailyDms.value) || 0;
        const responseTime = Number(inputs.responseTime.value) || 0;
        const conversionRate = Number(inputs.conversionRate.value) || 0;
        const dealValue = Number(inputs.dealValue.value) || 0;
        const dailyHours = Number(inputs.dailyHours.value) || 0;
        const hourlyRate = Number(inputs.hourlyRate.value) || 0;

        const monthlyDMs = dailyDms * DAYS_PER_MONTH;

        // Manual Workflow
        const currentMonthlyConversions = monthlyDMs * (conversionRate / 100);
        const currentMonthlyRevenue = currentMonthlyConversions * dealValue;
        const currentMonthlyHours = dailyHours * DAYS_PER_MONTH;
        const currentMonthlyLaborCost = currentMonthlyHours * hourlyRate;

        // AI Workflow
        const aiMonthlyConversions = monthlyDMs * (AI_AGENT_ASSUMPTIONS.conversionRate / 100);
        const aiMonthlyRevenue = aiMonthlyConversions * dealValue;

        // Deltas & Savings
        const monthlyRevenueIncrease = aiMonthlyRevenue - currentMonthlyRevenue;
        const monthlyTimeSaved = Math.max(0, currentMonthlyHours - AI_AGENT_ASSUMPTIONS.monthlyHours);
        const monthlyCostSavings = currentMonthlyLaborCost - AI_AGENT_ASSUMPTIONS.monthlyCost;

        // ROI
        const totalBenefit = monthlyRevenueIncrease + monthlyCostSavings;
        const roi = AI_AGENT_ASSUMPTIONS.monthlyCost > 0 ? (totalBenefit / AI_AGENT_ASSUMPTIONS.monthlyCost) * 100 : 0;

        // Update UI
        if(results.roi) results.roi.textContent = formatNum(roi) + '%';
        if(results.revenueIncrease) results.revenueIncrease.textContent = formatCurrency(monthlyRevenueIncrease);
        if(results.timeSaved) results.timeSaved.textContent = formatNum(monthlyTimeSaved) + ' hrs';
        if(results.costSavings) results.costSavings.textContent = formatCurrency(monthlyCostSavings);

        // Update Compare Table
        if(results.tResponseTimeManual) results.tResponseTimeManual.textContent = responseTime + ' min';
        if(results.tConversionRateManual) results.tConversionRateManual.textContent = conversionRate + '%';
        if(results.tMonthlyConversionsManual) results.tMonthlyConversionsManual.textContent = formatNum(currentMonthlyConversions);
        if(results.tMonthlyConversionsAi) results.tMonthlyConversionsAi.textContent = formatNum(aiMonthlyConversions);
        if(results.tMonthlyRevenueManual) results.tMonthlyRevenueManual.textContent = formatCurrency(currentMonthlyRevenue);
        if(results.tHoursManual) results.tHoursManual.textContent = formatNum(currentMonthlyHours) + ' hrs';
        if(results.tCostManual) results.tCostManual.textContent = formatCurrency(currentMonthlyLaborCost);

        if (fromUser && roi > 0) {
            clearTimeout(roiTrackTimer);
            roiTrackTimer = setTimeout(function () {
                if (window.bfTrackSuccess) {
                    window.bfTrackSuccess('instagram-ai-agent-roi-calculator', 'roi_' + dailyDms + '_' + dealValue);
                }
            }, 1000);
        }
    }

    let roiTrackTimer = 0;

    Object.values(inputs).forEach(input => {
        if(input) input.addEventListener('input', function () { calculate(true); });
    });

    const resetButton = calc.querySelector('[data-reset-calculator]');
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            for (const key in inputs) {
                if (inputs[key] && initialValues[key]) {
                    inputs[key].value = initialValues[key];
                }
            }
            calculate(false);
        });
    }

    calculate(false);
});
</script>

<?php get_footer(); ?>
