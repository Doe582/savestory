(function () {
	const root = document.querySelector("[data-line-breaker]");
	if (!root) {
		return;
	}
	const input = root.querySelector("[data-text]");
	const out = root.querySelector("[data-ready]");
	const count = root.querySelector("[data-count]");
	const copyBtn = root.querySelector("[data-copy]");
	const clearBtn = root.querySelector("[data-clear]");
	const BLANK = "\u2800";

	function format(value) {
		if (!value) {
			return "";
		}
		return value.split("\n").map(function (line) {
			const trimmed = line.replace(/[ \t]+$/g, "");
			return trimmed === "" ? BLANK : trimmed;
		}).join("\n");
	}

	function render() {
		const formatted = format(input.value);
		const fallback = "Hook line\n\nBlank line stays\n\nCall to action";
		if (out) {
			out.textContent = formatted || fallback;
		}
		if (count) {
			const len = input.value.length;
			count.textContent = len.toLocaleString() + " / 2,200";
			count.classList.toggle("is-over", len > 2200);
		}
		root.dataset.formatted = formatted;
		const phoneCap = document.querySelector("[data-phone-caption]");
		if (phoneCap) {
			phoneCap.textContent = formatted || fallback;
		}
	}

	input.addEventListener("input", render);
	clearBtn.addEventListener("click", function () {
		input.value = "";
		render();
		input.focus();
	});
	copyBtn.addEventListener("click", function () {
		const value = root.dataset.formatted || "";
		if (!value) {
			return;
		}
		const label = copyBtn.querySelector("span") || copyBtn;
		const original = label.textContent;
		navigator.clipboard.writeText(value).then(function () {
			label.textContent = "Copied ✓";
			if (window.bfTrackSuccess) {
				window.bfTrackSuccess('instagram-line-breaker', 'lb_' + value.slice(0, 30));
			}
			setTimeout(function () {
				label.textContent = original;
			}, 2000);
		});
	});
	render();
})();
