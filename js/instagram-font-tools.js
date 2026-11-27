(function () {
	const fonts = window.savestoryUnicodeFonts;
	const root = document.querySelector("[data-font-tool]");
	if (!root || !fonts) {
		return;
	}
	const mode = root.getAttribute("data-font-tool");
	const input = root.querySelector("[data-text]");
	const list = root.querySelector("[data-fonts]");
	const preview = root.querySelector("[data-preview]");
	const copyGlobal = root.querySelector("[data-copy-global]");
	const clearBtn = root.querySelector("[data-clear]");
	const fallback = mode === "bold" ? "Turn followers into customers" : "Type something...";
	const fancyList = [
		{ id: "sans", name: "SANS SERIF" },
		{ id: "sans_bold", name: "SANS SERIF BOLD" },
		{ id: "sans_italic", name: "SANS SERIF ITALIC" },
		{ id: "sans_bold_italic", name: "SANS SERIF BOLD ITALIC" },
		{ id: "serif_bold", name: "SERIF BOLD" },
		{ id: "serif_italic", name: "SERIF ITALIC" },
		{ id: "script", name: "SCRIPT" },
		{ id: "script_bold", name: "SCRIPT BOLD" },
		{ id: "fraktur", name: "FRAKTUR" },
		{ id: "monospace", name: "MONOSPACE" },
		{ id: "double_struck", name: "DOUBLE STRUCK" },
		{ id: "small_caps", name: "SMALL CAPS" },
		{ id: "bubbles", name: "BUBBLES" },
		{ id: "inverted_squares", name: "SQUARES" }
	];
	const boldList = [
		{ id: "sans_bold", name: "BOLD", desc: "Sans-serif bold" },
		{ id: "sans_italic", name: "ITALIC", desc: "No italic digits in Unicode" },
		{ id: "sans_bold_italic", name: "BOLD ITALIC", desc: "Sans-serif" },
		{ id: "serif_bold", name: "SERIF BOLD", desc: "Editorial look" },
		{ id: "serif_italic", name: "SERIF ITALIC", desc: "h uses the Planck constant character" },
		{ id: "serif_bold_italic", name: "SERIF BOLD ITALIC", desc: "Classic bold italic" },
		{ id: "script", name: "SCRIPT", desc: "Cursive style" },
		{ id: "monospace", name: "MONOSPACE", desc: "Typewriter look" },
		{ id: "double_struck", name: "DOUBLE STRUCK", desc: "Blackboard bold" },
		{ id: "small_caps", name: "SMALL CAPS", desc: "Uppercase letters in lowercase size" }
	];
	const styles = mode === "bold" ? boldList : fancyList;
	let selected = "sans_bold";

	function displayText() {
		const value = input.value;
		return value.trim() === "" ? fallback : value;
	}

	function copyValue(value, button) {
		const label = button.querySelector("span") || button;
		const original = label.textContent;
		navigator.clipboard.writeText(value).then(function () {
			label.textContent = "Copied ✓";
			if (window.bfTrackSuccess) {
				const toolSlug = mode === "bold" ? "instagram-bold-italic-text" : "instagram-font-generator";
				window.bfTrackSuccess(toolSlug, "font_" + value.slice(0, 30));
			}
			setTimeout(function () {
				label.textContent = original;
			}, 2000);
		});
	}

	function render() {
		const text = displayText();
		list.innerHTML = "";
		styles.forEach(function (style) {
			const converted = fonts.convert(text, style.id);
			const row = document.createElement("div");
			row.className = "ig-tl-font" + (style.id === selected ? " is-on" : "");
			row.innerHTML = "<div><small>" + style.name + (style.desc ? " · " + style.desc : "") + "</small><p></p></div>";
			row.querySelector("p").textContent = converted;
			const btn = document.createElement("button");
			btn.type = "button";
			btn.className = "ig-tl-ghost";
			btn.innerHTML = "<span>Copy</span>";
			btn.addEventListener("click", function (event) {
				event.stopPropagation();
				selected = style.id;
				copyValue(converted, btn);
				render();
			});
			row.appendChild(btn);
			row.addEventListener("click", function () {
				selected = style.id;
				render();
			});
			list.appendChild(row);
		});
		if (preview) {
			preview.textContent = fonts.convert(text, selected);
		}
		const phoneBio = document.querySelector("[data-phone-bio]");
		if (phoneBio) {
			phoneBio.textContent = fonts.convert(text, selected);
		}
	}

	input.addEventListener("input", render);
	if (clearBtn) {
		clearBtn.addEventListener("click", function () {
			input.value = "";
			render();
			input.focus();
		});
	}
	if (copyGlobal) {
		copyGlobal.addEventListener("click", function () {
			copyValue(fonts.convert(displayText(), selected), copyGlobal);
		});
	}
	render();
})();
