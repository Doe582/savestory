(function () {
	const root = document.querySelector("[data-caption-formatter]");
	if (!root) {
		return;
	}
	const input = root.querySelector("[data-text]");
	const chars = root.querySelector("[data-chars]");
	const tags = root.querySelector("[data-tags]");
	const hook = root.querySelector("[data-hook]");
	const copyBtn = root.querySelector("[data-copy]");
	const clearBtn = root.querySelector("[data-clear]");
	const bullets = root.querySelector("[data-bullets]");
	const phoneCap = document.querySelector("[data-phone-caption]");
	const phoneMore = document.querySelector("[data-phone-more]");
	const EMOJI_STRIP = /[\u{1F600}-\u{1F64F}\u{1F300}-\u{1F5FF}\u{1F680}-\u{1F6FF}\u{1F700}-\u{1F77F}\u{1F780}-\u{1F7FF}\u{1F800}-\u{1F8FF}\u{1F900}-\u{1F9FF}\u{1FA00}-\u{1FA6F}\u{1FA70}-\u{1FAFF}\u{2600}-\u{26FF}\u{2700}-\u{27BF}\u{2300}-\u{23FF}]/gu;
	const LIMIT = 125;
	let expanded = false;

	function checked(name) {
		const el = root.querySelector('[data-opt="' + name + '"]');
		return el ? el.checked : false;
	}

	function bullet() {
		if (!bullets) {
			return "NONE";
		}
		const on = bullets.querySelector(".is-on");
		return on ? on.getAttribute("data-bullet") : "NONE";
	}

	function capLine(line) {
		return line.replace(/(^|[.!?]\s+)([a-z])/g, function (_, prefix, letter) {
			return prefix + letter.toUpperCase();
		});
	}

	function format(text) {
		let formatted = String(text || "");
		if (checked("spaces")) {
			formatted = formatted.replace(/[ \t]{2,}/g, " ");
			formatted = formatted.replace(/\n{3,}/g, "\n\n");
		}
		if (checked("emojis")) {
			formatted = formatted.replace(EMOJI_STRIP, "");
		}
		if (checked("punct")) {
			formatted = formatted.replace(/([,.!?])([A-Za-z])/g, "$1 $2");
		}
		const emojiBullet = bullet();
		return formatted.split("\n").map(function (line) {
			let l = line.replace(/[ \t]+$/g, "");
			if (emojiBullet !== "NONE") {
				l = l.replace(/^[-*•]\s+/, emojiBullet + " ");
			}
			if (checked("caps") && l.length > 0 && l.charAt(0) !== "#" && l.charAt(0) !== "@" && l.indexOf("http") !== 0) {
				if (emojiBullet !== "NONE" && l.indexOf(emojiBullet + " ") === 0) {
					const rest = l.slice(emojiBullet.length + 1);
					l = emojiBullet + " " + capLine(rest);
				} else {
					l = capLine(l);
				}
			}
			if (checked("breaks") && l.trim() === "") {
				l = "\u2800";
			}
			return l;
		}).join("\n");
	}

	function hookStatus(text) {
		if (!String(text || "").trim()) {
			return null;
		}
		const firstLine = text.trim().split("\n")[0];
		if (/\d/.test(firstLine)) {
			return { type: "success", title: "STRONG OPENING", desc: "Your opening uses a number — specificity earns the tap on “more”." };
		}
		if (firstLine.indexOf("?") !== -1) {
			return { type: "success", title: "STRONG OPENING", desc: "Your opening uses a question — great for sparking curiosity." };
		}
		if (firstLine.length < 10) {
			return { type: "warning", title: "SHORT OPENING", desc: "Your opening is very short. Consider adding a strong hook to stop the scroll." };
		}
		return { type: "neutral", title: "STANDARD OPENING", desc: "Add a number or question to your first line to increase engagement." };
	}

	function copyValue(value, button) {
		const label = button.querySelector("span") || button;
		const original = label.textContent;
		function done() {
			label.textContent = "Copied ✓";
			if (window.bfTrackSuccess) {
				window.bfTrackSuccess('instagram-caption-formatter', 'capfmt_' + value.slice(0, 30));
			}
			setTimeout(function () {
				label.textContent = original;
			}, 2000);
		}
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(value).then(done).catch(function () {
				window.prompt("Copy this caption", value);
			});
		} else {
			window.prompt("Copy this caption", value);
		}
	}

	function render() {
		const formatted = format(input ? input.value : "");
		root.dataset.formatted = formatted;
		if (chars) {
			chars.textContent = formatted.length.toLocaleString() + " / 2,200";
			chars.classList.toggle("is-over", formatted.length > 2200);
		}
		const hashtags = formatted.match(/#[a-zA-Z0-9_]+/g) || [];
		if (tags) {
			tags.textContent = hashtags.length + " / 30 hashtags";
			tags.classList.toggle("is-over", hashtags.length > 30);
		}
		if (hook) {
			const status = hookStatus(input ? input.value : "");
			if (!status) {
				hook.hidden = true;
			} else {
				hook.hidden = false;
				hook.className = "ig-tl-hook is-" + status.type;
				hook.innerHTML = "<strong>" + status.title + "</strong> " + status.desc;
			}
		}
		if (phoneCap) {
			if (formatted.length > LIMIT && !expanded) {
				phoneCap.textContent = formatted.slice(0, LIMIT);
			} else {
				phoneCap.textContent = formatted || "Your formatted caption";
			}
		}
		if (phoneMore) {
			phoneMore.hidden = formatted.length <= LIMIT;
			phoneMore.textContent = expanded ? "less" : "more";
		}
	}

	if (input) {
		input.addEventListener("input", function () {
			expanded = false;
			render();
		});
	}
	root.querySelectorAll("[data-opt]").forEach(function (el) {
		el.addEventListener("change", render);
	});
	if (bullets) {
		bullets.querySelectorAll("[data-bullet]").forEach(function (btn) {
			btn.addEventListener("click", function () {
				bullets.querySelectorAll("[data-bullet]").forEach(function (item) {
					item.classList.remove("is-on");
				});
				btn.classList.add("is-on");
				render();
			});
		});
	}
	if (phoneMore) {
		phoneMore.style.cursor = "pointer";
		phoneMore.addEventListener("click", function () {
			expanded = !expanded;
			render();
		});
	}
	if (copyBtn) {
		copyBtn.addEventListener("click", function () {
			copyValue(root.dataset.formatted || "", copyBtn);
		});
	}
	if (clearBtn && input) {
		clearBtn.addEventListener("click", function () {
			input.value = "";
			expanded = false;
			render();
			input.focus();
		});
	}
	render();
})();
