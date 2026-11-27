(function () {
	var toc = document.querySelector('.ss-legal-toc');
	if (!toc) {
		return;
	}

	var links = Array.prototype.slice.call(toc.querySelectorAll('a[href^="#"]'));
	var sections = links
		.map(function (link) {
			return document.getElementById(link.getAttribute('href').slice(1));
		})
		.filter(Boolean);

	if (!links.length || !sections.length) {
		return;
	}

	function setActive(id) {
		links.forEach(function (link) {
			var on = link.getAttribute('href') === '#' + id;
			link.classList.toggle('is-active', on);
			if (on) {
				link.setAttribute('aria-current', 'true');
			} else {
				link.removeAttribute('aria-current');
			}
		});
	}

	links.forEach(function (link) {
		link.addEventListener('click', function (event) {
			var id = link.getAttribute('href').slice(1);
			var target = document.getElementById(id);
			if (!target) {
				return;
			}
			event.preventDefault();
			setActive(id);
			target.scrollIntoView({ behavior: 'smooth', block: 'start' });
			if (history.replaceState) {
				history.replaceState(null, '', '#' + id);
			}
		});
	});

	var current = '';
	function syncFromScroll() {
		var marker = window.scrollY + 140;
		var id = sections[0].id;
		sections.forEach(function (section) {
			if (section.offsetTop <= marker) {
				id = section.id;
			}
		});
		if (id !== current) {
			current = id;
			setActive(id);
		}
	}

	window.addEventListener('scroll', syncFromScroll, { passive: true });
	window.addEventListener('resize', syncFromScroll);

	var hash = window.location.hash.replace('#', '');
	if (hash && document.getElementById(hash)) {
		setActive(hash);
		current = hash;
	} else {
		syncFromScroll();
	}
})();
