(function () {
	const root = document.querySelector("[data-carousel-splitter]");
	if (!root) {
		return;
	}
	const input = root.querySelector("[data-text]");
	const limitEl = root.querySelector("[data-limit]");
	const wordsEl = root.querySelector("[data-words]");
	const charsEl = root.querySelector("[data-chars]");
	const slidesEl = root.querySelector("[data-slides]");
	const badge = root.querySelector("[data-badge]");
	const copyAll = root.querySelector("[data-copy-all]");
	const generate = root.querySelector("[data-generate]");
	const phoneBody = document.querySelector("[data-phone-slide-body]");
	const phoneN = document.querySelector("[data-phone-slide-n]");
	const phoneDots = document.querySelector("[data-phone-dots]");
	const prevBtn = document.querySelector("[data-phone-prev]");
	const nextBtn = document.querySelector("[data-phone-next]");
	const FALLBACK = [
		"Hook: stop the scroll",
		"Point, proof, example",
		"CTA: save this post"
	];
	let slides = FALLBACK.slice();
	let current = 0;

	function opt(name) {
		const el = root.querySelector('[data-opt="' + name + '"]');
		return el ? el.checked : false;
	}

	function limitValue() {
		const n = Number(limitEl && limitEl.value);
		if (!n || n < 50) {
			return 50;
		}
		return Math.min(2200, Math.floor(n));
	}

	function packWords(text, effectiveLimit) {
		const words = String(text || "").split(/(\s+)/);
		const chunks = [];
		let currentChunk = "";
		words.forEach(function (word) {
			if ((currentChunk + word).length > effectiveLimit && currentChunk.trim().length > 0) {
				chunks.push(currentChunk.trim());
				currentChunk = /^\s+$/.test(word) ? "" : word;
			} else {
				currentChunk += word;
			}
		});
		if (currentChunk.trim().length > 0) {
			chunks.push(currentChunk.trim());
		}
		return chunks;
	}

	function splitSentences(text) {
		const parts = [];
		let buf = "";
		const src = String(text || "");
		for (let i = 0; i < src.length; i += 1) {
			const ch = src.charAt(i);
			buf += ch;
			if (ch === "\n" || /[.!?]/.test(ch)) {
				const next = src.charAt(i + 1);
				if (!next || /\s/.test(next)) {
					parts.push(buf);
					buf = "";
					while (i + 1 < src.length && /\s/.test(src.charAt(i + 1))) {
						i += 1;
					}
				}
			}
		}
		if (buf.trim()) {
			parts.push(buf);
		}
		return parts;
	}

	function splitText(text, limit, keepSentences, addSlideNumbers, addCta) {
		const clean = String(text || "").trim();
		if (!clean) {
			return [];
		}
		const overheadNumbers = addSlideNumbers ? 18 : 0;
		const overheadCta = addCta ? 42 : 0;
		const effectiveLimit = Math.max(50, limit - overheadNumbers - overheadCta);
		let chunks = [];
		if (!keepSentences) {
			chunks = packWords(clean, effectiveLimit);
		} else {
			const rawSentences = splitSentences(clean);
			let currentChunk = "";
			rawSentences.forEach(function (s) {
				const piece = s.trim();
				if (!piece) {
					return;
				}
				if (piece.length > effectiveLimit) {
					if (currentChunk.trim()) {
						chunks.push(currentChunk.trim());
						currentChunk = "";
					}
					packWords(piece, effectiveLimit).forEach(function (part, index, arr) {
						if (index === arr.length - 1) {
							currentChunk = part;
						} else {
							chunks.push(part);
						}
					});
				} else if ((currentChunk + " " + piece).trim().length > effectiveLimit && currentChunk.trim()) {
					chunks.push(currentChunk.trim());
					currentChunk = piece;
				} else {
					currentChunk = currentChunk ? currentChunk + " " + piece : piece;
				}
			});
			if (currentChunk.trim()) {
				chunks.push(currentChunk.trim());
			}
		}
		if (!chunks.length) {
			return [];
		}
		return chunks.map(function (chunk, i) {
			let slide = chunk;
			if (addSlideNumbers) {
				slide = "Slide " + (i + 1) + "/" + chunks.length + "\n\n" + slide;
			}
			if (addCta && i === chunks.length - 1) {
				slide += "\n\nSave this post & Follow for more!";
			}
			return slide;
		});
	}

	function copyValue(value, button) {
		if (!button || !value) {
			return;
		}
		const label = button.querySelector("span") || button;
		const original = label.textContent;
		function done() {
			label.textContent = "Copied ✓";
			if (window.bfTrackSuccess) {
				window.bfTrackSuccess('instagram-carousel-text-splitter', 'split_' + value.slice(0, 30));
			}
			setTimeout(function () {
				label.textContent = original;
			}, 2000);
		}
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(value).then(done).catch(function () {
				window.prompt("Copy slides", value);
			});
		} else {
			window.prompt("Copy slides", value);
		}
	}

	function stats() {
		if (!input) {
			return;
		}
		const text = input.value;
		const words = text.trim().split(/\s+/).filter(Boolean).length;
		if (charsEl) {
			charsEl.textContent = text.length.toLocaleString() + " characters";
		}
		if (wordsEl) {
			wordsEl.textContent = words.toLocaleString() + " words";
		}
	}

	function updatePhone() {
		const list = slides.length ? slides : FALLBACK;
		if (current < 0) {
			current = 0;
		}
		if (current >= list.length) {
			current = list.length - 1;
		}
		const slide = list[current] || "";
		if (phoneBody) {
			phoneBody.textContent = slide;
		}
		if (phoneN) {
			phoneN.textContent = (current + 1) + " / " + list.length;
		}
		if (phoneDots) {
			phoneDots.innerHTML = "";
			list.forEach(function (_, i) {
				const dot = document.createElement("i");
				if (i === current) {
					dot.className = "is-on";
				}
				phoneDots.appendChild(dot);
			});
		}
		if (prevBtn) {
			prevBtn.disabled = current <= 0;
		}
		if (nextBtn) {
			nextBtn.disabled = current >= list.length - 1;
		}
	}

	function renderSlides(list) {
		if (!slidesEl) {
			return;
		}
		slidesEl.innerHTML = "";
		list.forEach(function (slide, index) {
			const wrap = document.createElement("article");
			wrap.className = "ig-tl-slide";
			wrap.innerHTML = '<div class="ig-tl-slide-bar"><span>Slide ' + (index + 1) + " · " + slide.length + " chars</span></div>";
			const ta = document.createElement("textarea");
			ta.readOnly = true;
			ta.value = slide;
			const btn = document.createElement("button");
			btn.type = "button";
			btn.className = "ig-tl-ghost";
			btn.innerHTML = "<span>Copy</span>";
			btn.addEventListener("click", function () {
				copyValue(slide, btn);
			});
			wrap.querySelector(".ig-tl-slide-bar").appendChild(btn);
			wrap.appendChild(ta);
			wrap.addEventListener("click", function () {
				current = index;
				updatePhone();
			});
			slidesEl.appendChild(wrap);
		});
	}

	function runSplit() {
		stats();
		const text = input ? input.value : "";
		const list = splitText(text, limitValue(), opt("sentences"), opt("numbers"), opt("cta"));
		slides = list.length ? list : FALLBACK.slice();
		if (current >= slides.length) {
			current = 0;
		}
		if (badge) {
			badge.textContent = list.length + " slides";
		}
		if (copyAll) {
			copyAll.hidden = list.length === 0;
			copyAll.dataset.payload = list.join("\n\n---\n\n");
		}
		renderSlides(list);
		updatePhone();
	}

	function syncPreset() {
		const v = String(limitValue());
		root.querySelectorAll("[data-preset]").forEach(function (item) {
			item.classList.toggle("is-on", item.getAttribute("data-preset") === v);
		});
	}

	root.querySelectorAll("[data-preset]").forEach(function (btn) {
		btn.addEventListener("click", function () {
			if (limitEl) {
				limitEl.value = btn.getAttribute("data-preset");
			}
			syncPreset();
			runSplit();
		});
	});
	if (limitEl) {
		limitEl.addEventListener("input", function () {
			syncPreset();
			runSplit();
		});
	}
	if (input) {
		input.addEventListener("input", runSplit);
	}
	root.querySelectorAll("[data-opt]").forEach(function (el) {
		el.addEventListener("change", runSplit);
	});
	if (generate) {
		generate.addEventListener("click", runSplit);
	}
	if (copyAll) {
		copyAll.addEventListener("click", function () {
			copyValue(copyAll.dataset.payload || "", copyAll);
		});
	}
	if (prevBtn) {
		prevBtn.addEventListener("click", function () {
			current -= 1;
			updatePhone();
		});
	}
	if (nextBtn) {
		nextBtn.addEventListener("click", function () {
			current += 1;
			updatePhone();
		});
	}
	runSplit();
})();
