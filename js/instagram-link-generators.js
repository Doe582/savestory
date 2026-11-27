(function () {
	function qrSrc(value) {
		return "https://api.qrserver.com/v1/create-qr-code/?size=220x220&ecc=H&margin=8&data=" + encodeURIComponent(value);
	}

	function copyText(value, button) {
		if (!button || !value) {
			return;
		}
		const label = button.querySelector("span") || button;
		const original = label.textContent;
		function done() {
			label.textContent = "Copied ✓";
			setTimeout(function () {
				label.textContent = original;
			}, 2000);
		}
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(value).then(done).catch(function () {
				window.prompt("Copy this link", value);
			});
		} else {
			window.prompt("Copy this link", value);
		}
	}

	function showError(el, msg) {
		if (!el) {
			return;
		}
		el.textContent = msg || "";
		el.classList.toggle("is-on", Boolean(msg));
	}

	function stripUser(value) {
		return String(value || "").trim().replace(/^@+/, "");
	}

	function parseInstagramUser(value) {
		let raw = String(value || "").trim();
		if (!raw) {
			return "";
		}
		raw = raw.replace(/^@+/, "");
		try {
			if (/^https?:\/\//i.test(raw) || /^ig\.me\//i.test(raw) || /^(www\.)?(instagram|instagr)\.am?\//i.test(raw)) {
				const url = new URL(/^https?:\/\//i.test(raw) ? raw : "https://" + raw);
				const host = url.hostname.replace(/^www\./i, "").toLowerCase();
				const parts = url.pathname.replace(/^\/+|\/+$/g, "").split("/").filter(Boolean);
				if (host === "ig.me" || host === "instagram.com" || host === "instagr.am") {
					if (parts[0] && parts[0].toLowerCase() === "m" && parts[1]) {
						return decodeURIComponent(parts[1]).replace(/^@+/, "");
					}
					if (parts[0] && !/^(p|reel|reels|stories|explore|accounts)$/i.test(parts[0])) {
						return decodeURIComponent(parts[0]).replace(/^@+/, "");
					}
				}
			}
		} catch (e) {
			/* fall through */
		}
		return raw.split(/[/?#\s]/)[0].replace(/^@+/, "");
	}

	function afterHost(value, host) {
		const raw = stripUser(value);
		const needle = host + "/";
		const idx = raw.toLowerCase().lastIndexOf(needle);
		if (idx === -1) {
			return raw.replace(/\/+$/, "").split("?")[0];
		}
		return raw.slice(idx + needle.length).split("?")[0].replace(/\/+$/, "");
	}

	function isValidIgUser(user) {
		if (!user || user.length < 1 || user.length > 30) {
			return false;
		}
		if (/\s/.test(user)) {
			return false;
		}
		if (!/^[a-zA-Z0-9._]+$/.test(user)) {
			return false;
		}
		if (/^[.]+$/.test(user) || user.charAt(0) === "." || user.charAt(user.length - 1) === ".") {
			return false;
		}
		if (user.indexOf("..") !== -1) {
			return false;
		}
		return true;
	}

	function userError(user) {
		if (!user) {
			return "Username is required.";
		}
		if (/\s/.test(user)) {
			return "Username cannot contain spaces.";
		}
		if (user.length > 30) {
			return "Instagram usernames are 30 characters or fewer.";
		}
		if (!/^[a-zA-Z0-9._]+$/.test(user)) {
			return "Use only letters, numbers, periods, and underscores.";
		}
		if (user.charAt(0) === "." || user.charAt(user.length - 1) === "." || user.indexOf("..") !== -1) {
			return "Username cannot start or end with a period, or use two periods in a row.";
		}
		return "Enter a valid Instagram username.";
	}

	const root = document.querySelector("[data-link-tool]");
	if (!root) {
		return;
	}
	const kind = root.getAttribute("data-link-tool");
	const generateBtn = root.querySelector("[data-generate]");
	const generateLabel = root.querySelector("[data-generate-label]");
	const copyBtn = root.querySelector("[data-copy]");
	const copyMainBtn = root.querySelector("[data-copy-main]");
	const testBtn = root.querySelector("[data-test]");
	const qrBtn = root.querySelector("[data-qr]");
	const result = root.querySelector("[data-result]");
	const urlEl = root.querySelector("[data-url]");
	const qrImg = root.querySelector("[data-qr-img]");
	const qrStage = root.querySelector("[data-qr-stage]");
	const errorEl = root.querySelector("[data-error]");
	const input = root.querySelector("[data-input]");
	const phone = root.querySelector("[data-phone]");
	const code = root.querySelector("[data-code]");
	const message = root.querySelector("[data-message]");
	const countEl = root.querySelector("[data-count]");
	const liveWrap = root.querySelector("[data-live]");
	const liveUrl = root.querySelector("[data-live-url]");
	const userLabel = root.querySelector("[data-user-label]");
	const generateIdle = generateLabel ? generateLabel.textContent : "";

	if (message && countEl) {
		message.addEventListener("input", function () {
			countEl.textContent = String(message.value.length) + " characters";
			hideResult();
			updatePhonePreview();
		});
	}
	if (phone) {
		phone.addEventListener("input", function () {
			hideResult();
			updatePhonePreview();
		});
	}
	if (code) {
		code.addEventListener("input", function () {
			hideResult();
			updatePhonePreview();
		});
	}

	function hideResult() {
		if (!result) {
			return;
		}
		result.classList.remove("is-on");
		result.hidden = true;
		if (qrStage) {
			qrStage.classList.remove("is-loading", "is-ready");
		}
		const sec = result.closest(".comment-dm-section");
		if (sec) {
			sec.hidden = true;
		}
		const wrap = result.closest("[data-result-wrapper]");
		if (wrap) {
			wrap.hidden = true;
		}
	}

	function showResult() {
		if (!result) {
			return;
		}
		result.hidden = false;
		result.classList.add("is-on");
		const sec = result.closest(".comment-dm-section");
		if (sec) {
			sec.hidden = false;
		}
		const wrap = result.closest("[data-result-wrapper]");
		if (wrap) {
			wrap.hidden = false;
		}
	}

	function updatePhonePreview() {
		const userNodes = document.querySelectorAll("[data-phone-user]");
		const chipNodes = document.querySelectorAll("[data-phone-chip]");
		const msgNodes = document.querySelectorAll("[data-phone-msg]");
		const subNodes = document.querySelectorAll("[data-phone-sub]");
		if (kind === "whatsapp") {
			const msg = String((message && message.value) || "").trim() || "Hi! I'm interested in your services...";
			msgNodes.forEach(function (el) {
				el.textContent = msg;
			});
			return;
		}
		if (kind === "messenger") {
			return;
		}
		const parsed = kind === "messenger"
			? afterHost(input ? input.value : "", "facebook.com")
			: parseInstagramUser(input ? input.value : "");
		const handle = parsed || (kind === "messenger" ? "page" : "your_username");
		userNodes.forEach(function (el) {
			el.textContent = "@" + handle;
		});
		chipNodes.forEach(function (el) {
			el.textContent = kind === "messenger" ? "m.me/" + handle : "ig.me/m/" + handle;
		});
	}

	function updateLive() {
		updatePhonePreview();
		if (!liveWrap || !liveUrl || !input || kind === "whatsapp") {
			return;
		}
		const user = kind === "messenger" ? afterHost(input.value, "facebook.com") : parseInstagramUser(input.value);
		if (isValidIgUser(user) || (kind === "messenger" && user && /^[a-zA-Z0-9._-]+$/.test(user))) {
			liveWrap.hidden = false;
			if (kind === "messenger") {
				liveUrl.textContent = "https://m.me/" + user;
			} else if (kind === "open-app") {
				liveUrl.textContent = "instagram://user?username=" + user;
			} else {
				liveUrl.textContent = "https://ig.me/m/" + user;
			}
		} else {
			liveWrap.hidden = true;
			liveUrl.textContent = "";
		}
	}

	function build() {
		showError(errorEl, "");
		if (kind === "whatsapp") {
			const cleanCode = String((code && code.value) || "").replace(/[\s+\-()]/g, "");
			let cleanPhone = String((phone && phone.value) || "").replace(/[\s+\-()]/g, "");
			if (!cleanPhone || !/^\d+$/.test(cleanPhone)) {
				showError(errorEl, "Please enter a valid phone number. Only digits are allowed.");
				return null;
			}
			if (cleanPhone.indexOf(cleanCode) === 0) {
				cleanPhone = cleanPhone;
			} else if (cleanPhone.indexOf("00" + cleanCode) === 0) {
				cleanPhone = cleanPhone.slice(2);
			} else {
				cleanPhone = cleanCode + cleanPhone;
			}
			let url = "https://wa.me/" + cleanPhone;
			const msg = String((message && message.value) || "").trim();
			if (msg) {
				url += "?text=" + encodeURIComponent(msg);
			}
			return { url: url, file: "whatsapp-" + cleanPhone + ".png", qr: false };
		}

		if (kind === "messenger") {
			const user = afterHost(input.value, "facebook.com");
			if (!user) {
				showError(errorEl, "Username/Page ID is required.");
				return null;
			}
			if (/\s/.test(user)) {
				showError(errorEl, "Cannot contain spaces.");
				return null;
			}
			if (!/^[a-zA-Z0-9._-]+$/.test(user)) {
				showError(errorEl, "Invalid characters. Use only letters, numbers, periods, dashes, and underscores.");
				return null;
			}
			return { url: "https://m.me/" + user, file: "messenger-" + user + ".png", qr: true, user: user };
		}

		if (kind === "open-app") {
			const user = parseInstagramUser(input.value);
			if (!isValidIgUser(user)) {
				showError(errorEl, userError(user));
				return null;
			}
			return { url: "instagram://user?username=" + user, file: "ig-app-link-" + user + ".png", qr: true, user: user, self: true };
		}

		const user = parseInstagramUser(input ? input.value : "");
		if (!isValidIgUser(user)) {
			showError(errorEl, userError(user));
			return null;
		}
		return { url: "https://ig.me/m/" + user, file: "instagram-dm-" + user + ".png", qr: true, user: user };
	}

	function setGenerating(on) {
		if (!generateBtn) {
			return;
		}
		generateBtn.classList.toggle("is-loading", on);
		generateBtn.disabled = on;
		generateBtn.setAttribute("aria-busy", on ? "true" : "false");
		if (generateLabel) {
			generateLabel.textContent = on ? "Generating..." : generateIdle;
		}
	}

	function waitForQr(img) {
		return new Promise(function (resolve) {
			if (!img) {
				resolve();
				return;
			}
			if (img.complete && img.naturalWidth) {
				resolve();
				return;
			}
			var done = false;
			function finish() {
				if (done) {
					return;
				}
				done = true;
				img.removeEventListener("load", finish);
				img.removeEventListener("error", finish);
				resolve();
			}
			img.addEventListener("load", finish);
			img.addEventListener("error", finish);
			setTimeout(finish, 8000);
		});
	}

	function render(data) {
		if (!data || !urlEl) {
			hideResult();
			return Promise.resolve();
		}
		urlEl.textContent = data.url;
		showResult();
		result.dataset.url = data.url;
		result.dataset.file = data.file;
		result.dataset.self = data.self ? "1" : "";
		if (userLabel && data.user) {
			userLabel.textContent = "@" + data.user;
		}
		if (window.bfTrackSuccess && data.url) {
			const toolMap = {
				'dm': 'instagram-dm-link-generator',
				'whatsapp': 'instagram-whatsapp-link-generator',
				'messenger': 'instagram-fb-messenger-link',
				'open-app': 'instagram-open-in-app-link'
			};
			const toolSlug = toolMap[kind] || 'instagram-dm-link-generator';
			window.bfTrackSuccess(toolSlug, 'link_' + data.url);
		}
		var qrReady = Promise.resolve();
		if (qrImg) {
			if (data.qr) {
				if (qrStage) {
					qrStage.classList.add("is-loading");
					qrStage.classList.remove("is-ready");
				}
				qrImg.hidden = false;
				qrImg.alt = "QR code for " + data.url;
				qrImg.src = qrSrc(data.url);
				qrReady = waitForQr(qrImg).then(function () {
					if (qrStage) {
						qrStage.classList.remove("is-loading");
						qrStage.classList.add("is-ready");
					}
				});
			} else {
				if (qrStage) {
					qrStage.classList.remove("is-loading", "is-ready");
				}
				qrImg.hidden = true;
				qrImg.removeAttribute("src");
			}
		}
		result.scrollIntoView({ behavior: "smooth", block: "nearest" });
		return qrReady;
	}

	function onGenerate(event) {
		if (event) {
			event.preventDefault();
		}
		if (generateBtn && generateBtn.disabled) {
			return;
		}
		const data = build();
		if (!data) {
			hideResult();
			setGenerating(false);
			return;
		}
		setGenerating(true);
		render(data).then(function () {
			setGenerating(false);
		});
	}

	if (root.tagName === "FORM") {
		root.addEventListener("submit", onGenerate);
	} else if (generateBtn) {
		generateBtn.addEventListener("click", onGenerate);
	}

	if (input) {
		input.addEventListener("input", function () {
			hideResult();
			showError(errorEl, "");
			updateLive();
		});
		input.addEventListener("keydown", function (event) {
			if (event.key === "Enter" && root.tagName !== "FORM") {
				event.preventDefault();
				onGenerate(event);
			}
		});
		updateLive();
	}

	if (kind === "whatsapp") {
		updatePhonePreview();
	}

	function copyCurrent(button) {
		const url = result && result.dataset.url;
		copyText(url, button);
	}

	if (copyBtn) {
		copyBtn.addEventListener("click", function () {
			copyCurrent(copyBtn);
		});
	}
	if (copyMainBtn) {
		copyMainBtn.addEventListener("click", function () {
			copyCurrent(copyMainBtn);
		});
	}

	if (testBtn) {
		testBtn.addEventListener("click", function () {
			const url = result && result.dataset.url;
			if (!url) {
				return;
			}
			window.open(url, result.dataset.self ? "_self" : "_blank", "noopener,noreferrer");
		});
	}

	if (qrBtn) {
		qrBtn.addEventListener("click", function () {
			const url = result && result.dataset.url;
			const file = (result && result.dataset.file) || "qr.png";
			if (!url) {
				return;
			}
			const src = qrSrc(url);
			fetch(src, { mode: "cors" }).then(function (res) {
				if (!res.ok) {
					throw new Error("qr");
				}
				return res.blob();
			}).then(function (blob) {
				const objectUrl = URL.createObjectURL(blob);
				const a = document.createElement("a");
				a.href = objectUrl;
				a.download = file;
				document.body.appendChild(a);
				a.click();
				a.remove();
				setTimeout(function () {
					URL.revokeObjectURL(objectUrl);
				}, 1000);
			}).catch(function () {
				window.open(src, "_blank", "noopener,noreferrer");
			});
		});
	}
})();
