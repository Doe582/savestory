(function () {
	var root = document.getElementById('ss-ww-banner');
	if (!root) {
		return;
	}
	var cfg;
	try {
		cfg = JSON.parse(root.getAttribute('data-ss-ww') || '{}');
	} catch (e) {
		return;
	}
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (reduce) {
		root.querySelectorAll('animateMotion').forEach(function (n) {
			n.remove();
		});
	}

	var avs = document.getElementById('ss-ww-avs');
	var tip = document.getElementById('ss-ww-tip');
	var bub = document.getElementById('ss-ww-bub');
	var pins = document.getElementById('ss-ww-pins');
	var tt = document.getElementById('ss-ww-tt');
	var cntEl = document.getElementById('ss-ww-cnt');
	var vis = document.getElementById('ss-ww-vis');
	var META = cfg.meta || [];
	var PEOPLE = cfg.people || [];
	var POOL = (cfg.pool && cfg.pool.length) ? cfg.pool : (cfg.people || []);
	var TOOLS = cfg.tools || [];
	var IMGS = cfg.avatars || [];
	var PINS = cfg.pins || [];
	var start = parseInt(cfg.start, 10);
	if (isNaN(start) || start < 0) {
		start = 0;
	}

	function rnd(a) {
		return a[Math.floor(Math.random() * a.length)];
	}

	var btns = META.map(function (m, i) {
		var b = document.createElement('button');
		b.className = 'ss-ww-av';
		b.type = 'button';
		b.style.cssText = 'left:' + m.x + '%;top:' + m.y + '%;width:' + m.w + '%';
		if (PEOPLE[i]) {
			b.setAttribute('aria-label', PEOPLE[i][0] + ' from ' + PEOPLE[i][1]);
		}
		var img = document.createElement('img');
		img.alt = '';
		img.src = IMGS[i] || '';
		b.appendChild(img);
		avs.appendChild(b);
		return b;
	});

	var pinEls = PINS.map(function (p) {
		var c = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
		c.setAttribute('cx', p[0]);
		c.setAttribute('cy', p[1] + 14);
		c.setAttribute('r', '4');
		c.setAttribute('class', 'ss-ww-pin');
		pins.appendChild(c);
		return c;
	});

	function place(el, i, html) {
		var m = META[i];
		var below = m.cy < 150;
		el.className = (el.id === 'ss-ww-tip' ? 'ss-ww-tip' : 'ss-ww-bub') + (below ? ' is-dn' : ' is-up');
		el.innerHTML = html;
		el.style.left = (m.cx / 641 * 100) + '%';
		el.style.top = below
			? ((m.cy + m.w * 641 / 200 + 8) / 492 * 100) + '%'
			: ((m.cy - m.w * 641 / 200 - 8) / 492 * 100) + '%';
		el.style.marginTop = below ? '0' : '-46px';
		void el.offsetWidth;
		el.classList.add('is-show');
	}

	btns.forEach(function (b, i) {
		function on() {
			bub.classList.remove('is-show');
			place(tip, i, PEOPLE[i][0] + ' · ' + PEOPLE[i][1] + '<small>Using free tools right now</small>');
		}
		function off() {
			tip.classList.remove('is-show');
		}
		b.addEventListener('pointerenter', on);
		b.addEventListener('pointerleave', off);
		b.addEventListener('focus', on);
		b.addEventListener('blur', off);
	});

	var cur = start;
	var val = start;
	var spanEl = document.getElementById('bf-successful-tool-count');
	var raf = null;

	function setDisplay(v) {
		var text = v.toLocaleString('en-US');
		if (spanEl) {
			spanEl.textContent = text;
		} else if (cntEl) {
			cntEl.textContent = text;
		}
	}

	function to(v, d) {
		val = v;
		cancelAnimationFrame(raf);
		if (reduce) {
			cur = v;
			setDisplay(v);
			return;
		}
		var from = cur;
		var t0 = performance.now();
		(function f(t) {
			var p = Math.min(1, (t - t0) / d);
			cur = Math.round(from + (v - from) * (1 - Math.pow(1 - p, 3)));
			setDisplay(cur);
			if (p < 1) {
				raf = requestAnimationFrame(f);
			}
		})(t0);
	}

	// Listen for verified tool success events
	window.addEventListener('bf:tool-success', function (e) {
		if (e.detail && typeof e.detail.count !== 'undefined') {
			var n = parseInt(e.detail.count, 10);
			if (!isNaN(n) && n >= 0 && n !== val) {
				to(n, 500);
			}
		}
	});

	var lastI = -1;
	var hideT;
	function tick() {
		var i;
		do {
			i = Math.floor(Math.random() * btns.length);
		} while (i === lastI && btns.length > 1);
		lastI = i;

		var p = PEOPLE[i] || ['Visitor', 'Worldwide'];
		var tool = rnd(TOOLS);

		// Random person from the 1,000+ pool for the live activity ticker
		var activePerson = POOL.length ? rnd(POOL) : null;
		var tickerName = activePerson ? (activePerson.name || activePerson[0]) : p[0];
		var tickerCity = activePerson ? (activePerson.city || activePerson[1]) : p[1];

		if (tt) {
			tt.classList.add('is-out');
			setTimeout(function () {
				tt.innerHTML = '<b>' + tickerName + '</b> in ' + tickerCity + ' just used <b>' + tool + '</b>';
				tt.classList.remove('is-out');
			}, 260);
		}
		btns.forEach(function (b) {
			b.classList.remove('is-live');
		});
		void btns[i].offsetWidth;
		btns[i].classList.add('is-live');
		if (tip && bub && !tip.classList.contains('is-show')) {
			place(bub, i, '<b>' + p[0] + '</b> used ' + tool + '<small>just now</small>');
			clearTimeout(hideT);
			hideT = setTimeout(function () {
				bub.classList.remove('is-show');
				btns[i].classList.remove('is-live');
			}, 2600);
		}
		var pe = pinEls[Math.floor(Math.random() * pinEls.length)];
		if (pe) {
			pe.classList.remove('is-go');
			void pe.getBoundingClientRect();
			pe.classList.add('is-go');
		}
	}

	if (tt) {
		var initialPerson = POOL.length ? rnd(POOL) : null;
		var initialName = initialPerson ? (initialPerson.name || initialPerson[0]) : (PEOPLE[0] ? PEOPLE[0][0] : 'Alia Naik');
		var initialCity = initialPerson ? (initialPerson.city || initialPerson[1]) : (PEOPLE[0] ? PEOPLE[0][1] : 'Mumbai');
		tt.innerHTML = '<b>' + initialName + '</b> in ' + initialCity + ' just used <b>' + rnd(TOOLS) + '</b>';
	}

	function startAnim() {
		var v = val;
		cur = 0;
		setDisplay(0);
		to(v, 1400);
		(function go() {
			setTimeout(function () {
				if (!document.hidden) {
					tick();
				}
				go();
			}, 3000 + Math.random() * 1800);
		})();
	}

	if ('IntersectionObserver' in window && vis) {
		var io = new IntersectionObserver(function (es) {
			es.forEach(function (e) {
				if (e.isIntersecting) {
					io.disconnect();
					startAnim();
				}
			});
		}, { threshold: 0.35 });
		io.observe(vis);
	} else {
		startAnim();
	}
})();
