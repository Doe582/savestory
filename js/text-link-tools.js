(function () {
	function grow(el) {
		if (!el) {
			return;
		}
		el.style.height = "auto";
		el.style.height = el.scrollHeight + "px";
	}

	function bind(el) {
		function onGrow() {
			grow(el);
		}
		el.addEventListener("input", onGrow);
		el.addEventListener("change", onGrow);
		var desc = Object.getOwnPropertyDescriptor(HTMLTextAreaElement.prototype, "value");
		if (desc && desc.set) {
			Object.defineProperty(el, "value", {
				get: function () {
					return desc.get.call(this);
				},
				set: function (v) {
					desc.set.call(this, v);
					onGrow();
				}
			});
		}
		onGrow();
	}

	document.querySelectorAll(".ig-tl-hero-fields textarea, .ig-tl-page textarea[data-text], .ig-tl-page textarea[data-message]").forEach(bind);
})();
