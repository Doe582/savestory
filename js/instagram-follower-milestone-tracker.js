(function () {
	'use strict';

	const root = document.querySelector('[data-tracker]');
	if (!root) {
		return;
	}

	const STORAGE_KEY = 'savestory_follower_log_v1';
	const MILESTONES = [1000, 5000, 10000, 25000, 50000, 100000, 250000, 500000, 1000000];
	const MS_DAY = 86400000;
	let entries = [];
	let flashTimer = null;

	function isoToDate(iso) {
		const p = iso.split('-');
		return new Date(Number(p[0]), Number(p[1]) - 1, Number(p[2]));
	}

	function fmtDate(iso) {
		return isoToDate(iso).toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
	}

	function fmtNum(n) {
		return Math.round(n).toLocaleString();
	}

	function fmtCompact(n) {
		if (n >= 1000000) {
			return (n / 1000000).toFixed(n % 1000000 === 0 ? 0 : 1) + 'M';
		}
		if (n >= 1000) {
			return (n / 1000).toFixed(n % 1000 === 0 ? 0 : 1) + 'K';
		}
		return String(Math.round(n));
	}

	function linearSlope(recent) {
		const n = recent.length;
		if (n < 2) {
			return 0;
		}
		const t0 = isoToDate(recent[0].date).getTime();
		let sx = 0;
		let sy = 0;
		let sxy = 0;
		let sxx = 0;
		recent.forEach(function (e) {
			const x = Math.round((isoToDate(e.date).getTime() - t0) / MS_DAY);
			const y = e.count;
			sx += x;
			sy += y;
			sxy += x * y;
			sxx += x * x;
		});
		const denom = n * sxx - sx * sx;
		if (denom === 0) {
			return 0;
		}
		return (n * sxy - sx * sy) / denom;
	}

	function calculateTrackerStats(list) {
		if (!list.length) {
			return null;
		}
		const first = list[0];
		const last = list[list.length - 1];
		const current = last.count;
		const growth = current - first.count;
		const days = Math.max(1, Math.round((isoToDate(last.date).getTime() - isoToDate(first.date).getTime()) / MS_DAY));
		const perDay = list.length > 1 ? growth / days : 0;
		let next = null;
		let floor = 0;
		for (let i = 0; i < MILESTONES.length; i++) {
			if (MILESTONES[i] > current) {
				next = MILESTONES[i];
				break;
			}
			floor = MILESTONES[i];
		}
		return {
			current: current,
			growth: growth,
			perDay: perDay,
			perMonth: perDay * 30.44,
			daysTracked: list.length > 1 ? days : 1,
			nextMilestone: next,
			floorMilestone: floor,
			slope: linearSlope(list.slice(-6)),
			lastDateIso: last.date
		};
	}

	function todayIso() {
		const d = new Date();
		return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
	}

	function showMsg(text, isError) {
		const msgEl = root.querySelector('[data-msg]');
		if (!msgEl) {
			return;
		}
		msgEl.hidden = !text;
		msgEl.textContent = text || '';
		msgEl.classList.toggle('is-error', Boolean(isError));
		msgEl.classList.toggle('is-ok', Boolean(text) && !isError);
		if (flashTimer) {
			clearTimeout(flashTimer);
		}
		if (text) {
			flashTimer = setTimeout(function () {
				msgEl.hidden = true;
			}, 4000);
		}
	}

	function setButtonState(btn, labelEl, status, idleText) {
		if (!btn || !labelEl) {
			return;
		}
		btn.classList.remove('is-ok', 'is-bad');
		if (status === 'ok') {
			btn.classList.add('is-ok');
			labelEl.textContent = idleText === 'Copy as CSV' ? 'Copied!' : 'Imported!';
		} else if (status === 'bad') {
			btn.classList.add('is-bad');
			labelEl.textContent = idleText === 'Copy as CSV' ? 'Copy failed' : 'Import failed';
		} else {
			labelEl.textContent = idleText;
		}
		setTimeout(function () {
			btn.classList.remove('is-ok', 'is-bad');
			labelEl.textContent = idleText;
		}, 2200);
	}

	function niceCeiling(value) {
		if (value <= 0) {
			return 10;
		}
		const exp = Math.pow(10, Math.floor(Math.log10(value)));
		const f = value / exp;
		const nice = f <= 1 ? 1 : f <= 2 ? 2 : f <= 2.5 ? 2.5 : f <= 5 ? 5 : 10;
		return nice * exp;
	}

	let chartPts = [];
	const CHART = { W: 720, H: 260, padL: 52, padR: 18, padT: 18, padB: 42 };

	function renderChart(list) {
		const wrap = root.querySelector('[data-chart-wrap]');
		const svg = root.querySelector('[data-chart]');
		const tip = root.querySelector('[data-chart-tip]');
		if (!wrap || !svg) {
			return;
		}
		if (list.length < 2) {
			wrap.hidden = true;
			svg.innerHTML = '';
			chartPts = [];
			return;
		}
		wrap.hidden = false;
		const W = CHART.W;
		const H = CHART.H;
		const padL = CHART.padL;
		const padR = CHART.padR;
		const padT = CHART.padT;
		const padB = CHART.padB;
		const counts = list.map(function (e) {
			return e.count;
		});
		const maxVal = Math.max.apply(null, counts);
		const yMax = niceCeiling(maxVal * 1.08);
		const yMin = 0;
		const span = Math.max(1, yMax - yMin);
		const plotW = W - padL - padR;
		const plotH = H - padT - padB;
		chartPts = list.map(function (e, i) {
			const x = padL + (i / (list.length - 1)) * plotW;
			const y = padT + (1 - (e.count - yMin) / span) * plotH;
			return { x: x, y: y, e: e };
		});
		const line = chartPts.map(function (p, i) {
			return (i ? 'L' : 'M') + p.x.toFixed(1) + ' ' + p.y.toFixed(1);
		}).join(' ');
		const tickCount = 5;
		let yLabels = '';
		for (let i = 0; i < tickCount; i++) {
			const val = yMin + (span * i) / (tickCount - 1);
			const y = padT + (1 - (val - yMin) / span) * plotH;
			yLabels += '<line class="ig-tracker-grid" x1="' + padL + '" y1="' + y.toFixed(1) + '" x2="' + (W - padR) + '" y2="' + y.toFixed(1) + '" />';
			yLabels += '<text class="ig-tracker-axis" text-anchor="end" x="' + (padL - 8) + '" y="' + (y + 4).toFixed(1) + '">' + fmtCompact(val) + '</text>';
		}
		const xIndexes = [0, list.length - 1];
		const extra = Math.min(4, Math.max(0, list.length - 2));
		for (let i = 1; i <= extra; i++) {
			xIndexes.push(Math.round((i * (list.length - 1)) / (extra + 1)));
		}
		xIndexes.sort(function (a, b) {
			return a - b;
		});
		const xUsed = {};
		let xLabels = '';
		xIndexes.forEach(function (idx) {
			if (xUsed[idx]) {
				return;
			}
			xUsed[idx] = true;
			const p = chartPts[idx];
			const anchor = idx === 0 ? 'start' : (idx === list.length - 1 ? 'end' : 'middle');
			xLabels += '<text class="ig-tracker-axis" text-anchor="' + anchor + '" x="' + p.x.toFixed(1) + '" y="' + (H - 12) + '">' + fmtDate(p.e.date) + '</text>';
		});
		const dots = chartPts.map(function (p, i) {
			return '<circle class="ig-tracker-dot" data-pt="' + i + '" cx="' + p.x.toFixed(1) + '" cy="' + p.y.toFixed(1) + '" r="4.5"></circle>';
		}).join('');
		svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
		svg.innerHTML =
			'<line class="ig-tracker-cursor" data-chart-cursor x1="0" y1="' + padT + '" x2="0" y2="' + (H - padB) + '" hidden></line>' +
			yLabels + xLabels +
			'<path class="ig-tracker-line" d="' + line + '" />' +
			dots;
		if (tip) {
			tip.hidden = true;
		}
	}

	function bindChartHover() {
		const svg = root.querySelector('[data-chart]');
		const tip = root.querySelector('[data-chart-tip]');
		if (!svg || svg.dataset.bound === '1') {
			return;
		}
		svg.dataset.bound = '1';
		function hideTip() {
			if (tip) {
				tip.hidden = true;
			}
			const cursor = svg.querySelector('[data-chart-cursor]');
			if (cursor) {
				cursor.setAttribute('hidden', '');
			}
			svg.querySelectorAll('.ig-tracker-dot.is-active').forEach(function (dot) {
				dot.classList.remove('is-active');
				dot.setAttribute('r', '4.5');
			});
		}
		svg.addEventListener('mouseleave', hideTip);
		svg.addEventListener('mousemove', function (event) {
			if (!chartPts.length) {
				return;
			}
			const rect = svg.getBoundingClientRect();
			const x = ((event.clientX - rect.left) / rect.width) * CHART.W;
			let nearest = chartPts[0];
			let nearestIdx = 0;
			let best = Infinity;
			chartPts.forEach(function (p, i) {
				const d = Math.abs(p.x - x);
				if (d < best) {
					best = d;
					nearest = p;
					nearestIdx = i;
				}
			});
			const cursor = svg.querySelector('[data-chart-cursor]');
			if (cursor) {
				cursor.removeAttribute('hidden');
				cursor.setAttribute('x1', nearest.x.toFixed(1));
				cursor.setAttribute('x2', nearest.x.toFixed(1));
			}
			svg.querySelectorAll('.ig-tracker-dot').forEach(function (dot) {
				const on = dot.getAttribute('data-pt') === String(nearestIdx);
				dot.classList.toggle('is-active', on);
				dot.setAttribute('r', on ? '6' : '4.5');
			});
			const wrap = svg.parentElement.getBoundingClientRect();
			const pt = svg.createSVGPoint();
			pt.x = nearest.x;
			pt.y = nearest.y;
			const ctm = svg.getScreenCTM();
			if (!ctm) {
				return;
			}
			const screen = pt.matrixTransform(ctm);
			const localX = screen.x - wrap.left;
			const localY = screen.y - wrap.top;
			if (tip) {
				tip.hidden = false;
				tip.innerHTML = '<strong>' + fmtDate(nearest.e.date) + '</strong><span>followers : ' + fmtNum(nearest.e.count) + '</span>';
				const flip = localX > wrap.width * 0.62;
				tip.style.left = localX + 'px';
				tip.style.top = localY + 'px';
				tip.style.transform = flip ? 'translate(calc(-100% - 12px), -50%)' : 'translate(14px, -50%)';
			}
		});
	}

	function saveEntries(next) {
		entries = next;
		try {
			localStorage.setItem(STORAGE_KEY, JSON.stringify(entries));
		} catch (e) { /* ignore */ }
		render();
	}

	function render() {
		const stats = calculateTrackerStats(entries);
		const emptyEl = root.querySelector('[data-empty]');
		const insightsEl = root.querySelector('[data-insights]');
		const historyEl = root.querySelector('[data-history]');
		const ioEl = root.querySelector('[data-io]');
		const clearWrap = root.querySelector('[data-clear-wrap]');
		if (emptyEl) {
			emptyEl.hidden = Boolean(stats);
		}
		if (insightsEl) {
			insightsEl.hidden = !stats;
		}
		if (historyEl) {
			historyEl.hidden = !stats;
		}
		if (ioEl) {
			ioEl.hidden = !stats;
		}
		if (clearWrap) {
			clearWrap.hidden = !stats;
		}

		if (stats) {
			let progress = 0;
			let milestoneCaption = '';
			let projStr = '';
			let progressLabel = '—';
			if (stats.nextMilestone === null) {
				progress = 100;
				milestoneCaption = 'You are past every milestone on our list.';
				projStr = 'Done';
				progressLabel = '1M+ — all milestones reached';
			} else {
				progress = Math.min(100, Math.max(0, ((stats.current - stats.floorMilestone) / (stats.nextMilestone - stats.floorMilestone)) * 100));
				progressLabel = fmtNum(stats.current) + ' / ' + fmtCompact(stats.nextMilestone);
				if (entries.length < 2) {
					milestoneCaption = Math.round(progress) + '% of the way from ' + fmtCompact(stats.floorMilestone) + ' to ' + fmtCompact(stats.nextMilestone) + '. Add more entries to unlock a projection.';
					projStr = 'Need 2+ entries';
				} else if (stats.slope <= 0) {
					milestoneCaption = Math.round(progress) + '% of the way from ' + fmtCompact(stats.floorMilestone) + ' to ' + fmtCompact(stats.nextMilestone) + '. Recent trend is flat or negative.';
					projStr = 'No growth trend';
				} else {
					const daysToNext = (stats.nextMilestone - stats.current) / stats.slope;
					if (daysToNext > 3650) {
						milestoneCaption = Math.round(progress) + '% of the way from ' + fmtCompact(stats.floorMilestone) + ' to ' + fmtCompact(stats.nextMilestone) + '. At this pace it is over 10 years away.';
						projStr = '10+ years';
					} else {
						const eta = new Date(isoToDate(stats.lastDateIso).getTime() + daysToNext * MS_DAY);
						const etaStr = eta.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
						projStr = fmtCompact(stats.nextMilestone) + ' ≈ ' + etaStr;
						milestoneCaption = Math.round(progress) + '% of the way from ' + fmtCompact(stats.floorMilestone) + ' to ' + fmtCompact(stats.nextMilestone) + '. At your recent pace (+' + stats.slope.toFixed(1) + '/day) you reach ' + fmtCompact(stats.nextMilestone) + ' around ' + etaStr + '.';
					}
				}
			}
			root.querySelector('[data-result="caption"]').textContent = milestoneCaption;
			root.querySelector('[data-result="progress-label"]').textContent = progressLabel;
			root.querySelector('[data-progress]').style.width = progress + '%';
			root.querySelector('[data-result="current"]').textContent = fmtNum(stats.current);
			root.querySelector('[data-result="growth"]').textContent = (stats.growth >= 0 ? '+' : '') + fmtNum(stats.growth);
			root.querySelector('[data-result="per-day"]').textContent = entries.length > 1 ? ((stats.perDay >= 0 ? '+' : '') + stats.perDay.toFixed(1)) : '—';
			root.querySelector('[data-result="per-month"]').textContent = entries.length > 1 ? ((stats.perMonth >= 0 ? '+' : '') + fmtNum(stats.perMonth)) : '—';
			root.querySelector('[data-result="days"]').textContent = fmtNum(stats.daysTracked);
			root.querySelector('[data-result="proj"]').textContent = projStr;
		}

		renderChart(entries);

		const reversed = entries.slice().reverse();
		root.querySelector('[data-log]').innerHTML = reversed.map(function (entry, idx) {
			const prev = reversed[idx + 1];
			const diff = prev ? entry.count - prev.count : null;
			const diffStr = diff === null ? '—' : (diff >= 0 ? '+' : '') + fmtNum(diff);
			const diffClass = diff === null ? '' : (diff >= 0 ? ' is-up' : ' is-down');
			return '<div class="ig-tracker-row">' +
				'<span class="is-date">' + fmtDate(entry.date) + '</span>' +
				'<span class="is-num">' + fmtNum(entry.count) + '</span>' +
				'<span class="is-num is-change' + diffClass + '">' + diffStr + '</span>' +
				'<span class="is-actions">' +
				'<button type="button" class="ig-tracker-icon-btn" data-edit="' + entry.date + '" title="Edit" aria-label="Edit">' +
				'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>' +
				'</button>' +
				'<button type="button" class="ig-tracker-icon-btn is-danger" data-delete="' + entry.date + '" title="Delete" aria-label="Delete">' +
				'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>' +
				'</button>' +
				'</span></div>';
		}).join('');
	}

	try {
		const raw = localStorage.getItem(STORAGE_KEY);
		if (raw) {
			entries = JSON.parse(raw);
		}
	} catch (e) {
		entries = [];
	}

	root.querySelector('[data-field="date"]').value = todayIso();
	render();
	bindChartHover();

	function addEntry() {
		const date = root.querySelector('[data-field="date"]').value;
		const count = parseInt(String(root.querySelector('[data-field="count"]').value).replace(/,/g, ''), 10);
		if (!/^\d{4}-\d{2}-\d{2}$/.test(date)) {
			showMsg('Pick a date first.', true);
			return;
		}
		if (!isFinite(count) || count < 0) {
			showMsg('Enter a valid follower count.', true);
			return;
		}
		const next = entries.slice();
		const existingIdx = next.findIndex(function (e) {
			return e.date === date;
		});
		if (existingIdx >= 0) {
			next[existingIdx].count = count;
		} else {
			next.push({ date: date, count: count });
		}
		next.sort(function (a, b) {
			return a.date < b.date ? -1 : a.date > b.date ? 1 : 0;
		});
		saveEntries(next);
		if (window.bfTrackSuccess) {
			window.bfTrackSuccess('instagram-follower-milestone-tracker', 'milestone_' + date + '_' + count);
		}
		root.querySelector('[data-field="count"]').value = '';
		showMsg('Saved ' + fmtNum(count) + ' followers on ' + fmtDate(date) + '.', false);
	}

	root.querySelector('[data-add]').addEventListener('click', addEntry);
	root.querySelector('[data-field="count"]').addEventListener('keydown', function (event) {
		if (event.key === 'Enter') {
			event.preventDefault();
			addEntry();
		}
	});

	root.querySelector('[data-log]').addEventListener('click', function (event) {
		const del = event.target.closest('[data-delete]');
		const edit = event.target.closest('[data-edit]');
		if (del && window.confirm('Delete this entry?')) {
			saveEntries(entries.filter(function (e) {
				return e.date !== del.getAttribute('data-delete');
			}));
		}
		if (edit) {
			const found = entries.find(function (e) {
				return e.date === edit.getAttribute('data-edit');
			});
			if (found) {
				root.querySelector('[data-field="date"]').value = found.date;
				root.querySelector('[data-field="count"]').value = String(found.count);
				root.querySelector('[data-add-form]').scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		}
	});

	root.querySelector('[data-clear]').addEventListener('click', function () {
		if (window.confirm('Delete all logged entries? This cannot be undone.')) {
			saveEntries([]);
			showMsg('Log cleared.', false);
		}
	});

	root.querySelector('[data-sample]').addEventListener('click', function () {
		const sample = [[110, 4120], [100, 4260], [90, 4450], [80, 4610], [70, 4890], [60, 5240], [50, 5610], [40, 6080], [30, 6540], [20, 7160], [10, 7820], [0, 8460]];
		const now = new Date();
		const next = sample.map(function (s) {
			const d = new Date(now.getTime() - s[0] * MS_DAY);
			const iso = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
			return { date: iso, count: s[1] };
		}).sort(function (a, b) {
			return a.date < b.date ? -1 : a.date > b.date ? 1 : 0;
		});
		saveEntries(next);
		showMsg('Loaded 12 sample entries.', false);
	});

	const exportBtn = root.querySelector('[data-export]');
	const exportLabel = root.querySelector('[data-export-label]');
	exportBtn.addEventListener('click', function () {
		if (!entries.length) {
			setButtonState(exportBtn, exportLabel, 'bad', 'Copy as CSV');
			showMsg('Nothing to export yet.', true);
			return;
		}
		const csv = 'date,followers\n' + entries.map(function (e) {
			return e.date + ',' + e.count;
		}).join('\n');
		navigator.clipboard.writeText(csv).then(function () {
			setButtonState(exportBtn, exportLabel, 'ok', 'Copy as CSV');
			showMsg('Copied ' + entries.length + ' entries to clipboard.', false);
		}).catch(function () {
			setButtonState(exportBtn, exportLabel, 'bad', 'Copy as CSV');
			showMsg('Failed to copy. Try again.', true);
		});
	});

	const importBtn = root.querySelector('[data-import]');
	const importLabel = root.querySelector('[data-import-label]');
	importBtn.addEventListener('click', function () {
		const csvInput = root.querySelector('[data-field="csv"]').value;
		if (!csvInput.trim()) {
			setButtonState(importBtn, importLabel, 'bad', 'Import CSV');
			showMsg('Paste some CSV rows first.', true);
			return;
		}
		const lines = csvInput.split(/\r?\n/);
		let imported = 0;
		let skipped = 0;
		const next = entries.slice();
		lines.forEach(function (line) {
			const t = line.trim();
			if (!t || /^date[,;\t]/i.test(t)) {
				return;
			}
			const parts = t.split(/[,;\t]/);
			if (parts.length < 2) {
				skipped += 1;
				return;
			}
			const dateStr = parts[0].trim();
			const countStr = parts[1].trim().replace(/[",\s]/g, '');
			let iso = null;
			if (/^\d{4}-\d{2}-\d{2}$/.test(dateStr)) {
				iso = dateStr;
			} else {
				const parsedDate = new Date(dateStr);
				if (!isNaN(parsedDate.getTime())) {
					iso = parsedDate.getFullYear() + '-' + String(parsedDate.getMonth() + 1).padStart(2, '0') + '-' + String(parsedDate.getDate()).padStart(2, '0');
				}
			}
			const count = parseInt(countStr, 10);
			if (!iso || !isFinite(count) || count < 0) {
				skipped += 1;
				return;
			}
			const existingIdx = next.findIndex(function (e) {
				return e.date === iso;
			});
			if (existingIdx >= 0) {
				next[existingIdx].count = count;
			} else {
				next.push({ date: iso, count: count });
			}
			imported += 1;
		});
		if (imported > 0) {
			next.sort(function (a, b) {
				return a.date < b.date ? -1 : a.date > b.date ? 1 : 0;
			});
			saveEntries(next);
			root.querySelector('[data-field="csv"]').value = '';
			setButtonState(importBtn, importLabel, 'ok', 'Import CSV');
			showMsg('Imported ' + imported + ' entries (' + skipped + ' rows skipped).', false);
		} else {
			setButtonState(importBtn, importLabel, 'bad', 'Import CSV');
			showMsg('Imported 0 entries (' + skipped + ' rows skipped).', true);
		}
	});
})();
