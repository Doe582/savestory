/**
 * Interactive dotted hero background (Reels downloader hero, no card border).
 */
(function () {
	'use strict';

	const hero = document.querySelector('.hero-live-section');
	const cv = hero ? hero.querySelector('.hero-live-canvas') : null;
	if (!hero || !cv) {
		return;
	}
	const ctx = cv.getContext('2d');
	if (!ctx) {
		return;
	}

	const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	let W = 0;
	let H = 0;
	let dpr = 1;
	let glyphs = [];
	const ripples = [];
	const ptr = { x: 0, y: 0, tx: 0, ty: 0, on: false, last: 0, boost: 0 };

	function resize() {
		const r = hero.getBoundingClientRect();
		W = r.width;
		H = r.height;
		dpr = Math.min(2, window.devicePixelRatio || 1);
		cv.width = W * dpr;
		cv.height = H * dpr;
		ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
		if (!ptr.on) {
			ptr.x = ptr.tx = W / 2;
			ptr.y = ptr.ty = H * 0.45;
		}
		makeGlyphs();
		if (reduce) {
			frame(0);
		}
	}

	function makeGlyphs() {
		const n = W < 600 ? 8 : 16;
		glyphs = [];
		let guard = 0;
		while (glyphs.length < n && guard++ < 400) {
			const x = Math.random() * W;
			const y = Math.random() * H;
			if (Math.abs(x - W / 2) < W * 0.3 && y > H * 0.2 && y < H * 0.88) {
				continue;
			}
			glyphs.push({
				x: x,
				y: y,
				type: glyphs.length % 5,
				s: 12 + Math.random() * 10,
				rot: Math.random() * 6.28,
				vr: (Math.random() - 0.5) * 0.006,
				vx: (Math.random() - 0.5) * 0.22,
				vy: (Math.random() - 0.5) * 0.22,
				ax: 0,
				ay: 0,
				hue: Math.random() < 0.5 ? 0 : 1,
				a: 0.16 + Math.random() * 0.12
			});
		}
	}

	function local(e) {
		const r = cv.getBoundingClientRect();
		return [e.clientX - r.left, e.clientY - r.top];
	}

	hero.addEventListener('pointermove', function (e) {
		const p = local(e);
		ptr.tx = p[0];
		ptr.ty = p[1];
		ptr.on = true;
		ptr.last = performance.now();
	});
	hero.addEventListener('pointerleave', function () {
		ptr.on = false;
	});
	hero.addEventListener('pointerdown', function (e) {
		const p = local(e);
		ripple(p[0], p[1]);
		ptr.tx = p[0];
		ptr.ty = p[1];
		ptr.on = true;
		ptr.last = performance.now();
	});

	function ripple(x, y, strong) {
		ripples.push({ x: x, y: y, r: 0, life: 1, k: strong ? 1.5 : 1 });
		if (ripples.length > 6) {
			ripples.shift();
		}
	}

	function rippleAt(el, strong) {
		if (!el) {
			return;
		}
		const a = cv.getBoundingClientRect();
		const b = el.getBoundingClientRect();
		ripple(b.left - a.left + b.width / 2, b.top - a.top + b.height / 2, strong);
	}

	const field = hero.querySelector('.hero-input-inner');
	const url = hero.querySelector('.hero-input-field');
	if (url) {
		url.addEventListener('focus', function () {
			rippleAt(field);
			ptr.boost = 1;
		});
		url.addEventListener('blur', function () {
			ptr.boost = 0;
		});
		url.addEventListener('paste', function () {
			setTimeout(function () {
				rippleAt(field, true);
			}, 0);
		});
	}

	function edgeFade(x, y) {
		if (W < 1 || H < 1) {
			return 0;
		}
		const padX = Math.max(160, W * 0.18);
		const padTop = Math.max(70, H * 0.12);
		const padBottom = Math.max(200, H * 0.38);
		const fx = Math.min(x / padX, (W - x) / padX, 1);
		const fy = Math.min(y / padTop, (H - y) / padBottom, 1);
		return Math.max(0, fx) * Math.max(0, fy);
	}

	function rr(x, y, w, h, r) {
		ctx.beginPath();
		if (ctx.roundRect) {
			ctx.roundRect(x, y, w, h, r);
		} else {
			ctx.rect(x, y, w, h);
		}
	}

	function drawGlyph(g) {
		const s = g.s;
		ctx.save();
		ctx.translate(g.x, g.y);
		ctx.rotate(g.rot);
		ctx.strokeStyle = g.hue ? '#2563eb' : '#06b6d4';
		ctx.globalAlpha = Math.min(0.5, g.a + ptr.boost * 0.06) * edgeFade(g.x, g.y);
		ctx.lineWidth = 1.7;
		ctx.lineCap = 'round';
		ctx.lineJoin = 'round';
		switch (g.type) {
			case 0:
				rr(-s * 0.6, -s * 0.85, s * 1.2, s * 1.7, s * 0.26);
				ctx.stroke();
				ctx.beginPath();
				ctx.moveTo(-s * 0.17, -s * 0.3);
				ctx.lineTo(s * 0.32, 0);
				ctx.lineTo(-s * 0.17, s * 0.3);
				ctx.closePath();
				ctx.stroke();
				break;
			case 1:
				ctx.beginPath();
				ctx.moveTo(0, s * 0.7);
				ctx.bezierCurveTo(-s * 1.2, -s * 0.1, -s * 0.55, -s * 0.95, 0, -s * 0.3);
				ctx.bezierCurveTo(s * 0.55, -s * 0.95, s * 1.2, -s * 0.1, 0, s * 0.7);
				ctx.stroke();
				break;
			case 2:
				ctx.beginPath();
				ctx.moveTo(0, -s * 0.7);
				ctx.lineTo(0, s * 0.25);
				ctx.moveTo(-s * 0.4, -s * 0.15);
				ctx.lineTo(0, s * 0.25);
				ctx.lineTo(s * 0.4, -s * 0.15);
				ctx.moveTo(-s * 0.7, s * 0.72);
				ctx.lineTo(s * 0.7, s * 0.72);
				ctx.stroke();
				break;
			case 3:
				ctx.beginPath();
				ctx.arc(0, 0, s * 0.75, 0, 6.283);
				ctx.stroke();
				ctx.beginPath();
				ctx.moveTo(-s * 0.2, -s * 0.32);
				ctx.lineTo(s * 0.38, 0);
				ctx.lineTo(-s * 0.2, s * 0.32);
				ctx.closePath();
				ctx.stroke();
				break;
			default:
				ctx.rotate(-0.78);
				rr(-s * 1, -s * 0.32, s * 1.1, s * 0.64, s * 0.32);
				ctx.stroke();
				rr(-s * 0.1, -s * 0.32, s * 1.1, s * 0.64, s * 0.32);
				ctx.stroke();
		}
		ctx.restore();
	}

	const lerp = function (a, b, t) {
		return a + (b - a) * t;
	};
	const GAP = 26;
	const REACH = 170;

	function frame(t) {
		ctx.clearRect(0, 0, W, H);
		if (!reduce && (!ptr.on || t - ptr.last > 2500)) {
			ptr.tx = W * (0.5 + 0.36 * Math.sin(t / 2600));
			ptr.ty = H * (0.5 + 0.3 * Math.cos(t / 3300));
		}
		ptr.x = lerp(ptr.x, ptr.tx, 0.09);
		ptr.y = lerp(ptr.y, ptr.ty, 0.09);

		const rad = 300 + ptr.boost * 70;
		const g = ctx.createRadialGradient(ptr.x, ptr.y, 0, ptr.x, ptr.y, rad);
		g.addColorStop(0, 'rgba(6,182,212,.16)');
		g.addColorStop(0.5, 'rgba(37,99,235,.06)');
		g.addColorStop(1, 'rgba(37,99,235,0)');
		ctx.fillStyle = g;
		ctx.beginPath();
		ctx.arc(ptr.x, ptr.y, rad, 0, Math.PI * 2);
		ctx.fill();

		const cols = Math.ceil(W / GAP) + 1;
		const rows = Math.ceil(H / GAP) + 1;
		const ox = (W - (cols - 1) * GAP) / 2;
		const oy = (H - (rows - 1) * GAP) / 2;
		for (let i = 0; i < cols; i += 1) {
			for (let j = 0; j < rows; j += 1) {
				const x = ox + i * GAP;
				const y = oy + j * GAP;
				const dx = x - ptr.x;
				const dy = y - ptr.y;
				const d = Math.sqrt(dx * dx + dy * dy);
				let k = Math.max(0, 1 - d / (REACH + ptr.boost * 40));
				k *= k;
				for (let n = 0; n < ripples.length; n += 1) {
					const rp = ripples[n];
					const dd = Math.abs(Math.hypot(x - rp.x, y - rp.y) - rp.r);
					if (dd < 46) {
						k += (1 - dd / 46) * rp.life * rp.k;
					}
				}
				k = Math.min(1, k);
				const fade = edgeFade(x, y);
				if (fade < 0.04) {
					continue;
				}
				let r;
				let gC;
				let b;
				if (k < 0.5) {
					const u = k * 2;
					r = lerp(203, 6, u);
					gC = lerp(213, 182, u);
					b = lerp(225, 212, u);
				} else {
					const u = (k - 0.5) * 2;
					r = lerp(6, 37, u);
					gC = lerp(182, 99, u);
					b = lerp(212, 235, u);
				}
				ctx.fillStyle = 'rgba(' + (r | 0) + ',' + (gC | 0) + ',' + (b | 0) + ',' + ((0.55 + k * 0.45) * fade) + ')';
				ctx.beginPath();
				ctx.arc(x, y, 1.15 + k * 2.6, 0, 6.283);
				ctx.fill();
			}
		}

		for (let i = ripples.length - 1; i >= 0; i -= 1) {
			ripples[i].r += 7;
			ripples[i].life -= 0.014;
			if (ripples[i].life <= 0) {
				ripples.splice(i, 1);
			}
		}

		for (let i = 0; i < glyphs.length; i += 1) {
			const gl = glyphs[i];
			const dx = gl.x - ptr.x;
			const dy = gl.y - ptr.y;
			const d = Math.hypot(dx, dy) || 1;
			if (d < 150) {
				const f = (1 - d / 150) * 0.9;
				gl.ax += (dx / d) * f;
				gl.ay += (dy / d) * f;
			}
			gl.ax *= 0.92;
			gl.ay *= 0.92;
			if (!reduce) {
				gl.x += gl.vx + gl.ax;
				gl.y += gl.vy + gl.ay;
				gl.rot += gl.vr + gl.ax * 0.01;
			}
			if (gl.x < -30) {
				gl.x = W + 30;
			}
			if (gl.x > W + 30) {
				gl.x = -30;
			}
			if (gl.y < -30) {
				gl.y = H + 30;
			}
			if (gl.y > H + 30) {
				gl.y = -30;
			}
			if (edgeFade(gl.x, gl.y) > 0.08) {
				drawGlyph(gl);
			}
		}

		ctx.globalCompositeOperation = 'destination-in';
		const rx = W * 0.55;
		const ry = H * 0.62;
		const veil = ctx.createRadialGradient(W * 0.5, H * 0.38, Math.min(rx, ry) * 0.18, W * 0.5, H * 0.38, Math.max(rx, ry));
		veil.addColorStop(0, 'rgba(0,0,0,1)');
		veil.addColorStop(0.42, 'rgba(0,0,0,.7)');
		veil.addColorStop(0.7, 'rgba(0,0,0,.22)');
		veil.addColorStop(1, 'rgba(0,0,0,0)');
		ctx.fillStyle = veil;
		ctx.fillRect(0, 0, W, H);
		const floor = ctx.createLinearGradient(0, H * 0.52, 0, H);
		floor.addColorStop(0, 'rgba(0,0,0,1)');
		floor.addColorStop(0.4, 'rgba(0,0,0,.45)');
		floor.addColorStop(1, 'rgba(0,0,0,0)');
		ctx.fillStyle = floor;
		ctx.fillRect(0, 0, W, H);
		ctx.globalCompositeOperation = 'source-over';
		ctx.globalAlpha = 1;
	}

	let running = false;
	let raf = 0;
	function loop(t) {
		frame(t);
		raf = requestAnimationFrame(loop);
	}
	function start() {
		if (!running && !reduce) {
			running = true;
			raf = requestAnimationFrame(loop);
		}
	}
	function stop() {
		running = false;
		cancelAnimationFrame(raf);
	}

	if (window.ResizeObserver) {
		new ResizeObserver(resize).observe(hero);
	} else {
		window.addEventListener('resize', resize);
	}
	if (window.IntersectionObserver) {
		new IntersectionObserver(function (es) {
			if (es[0] && es[0].isIntersecting) {
				start();
			} else {
				stop();
			}
		}, { threshold: 0 }).observe(hero);
	} else {
		start();
	}
	document.addEventListener('visibilitychange', function () {
		if (document.hidden) {
			stop();
		} else {
			start();
		}
	});
	resize();
})();
