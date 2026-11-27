(function () {
	'use strict';

	const root = document.querySelector('[data-ig-feed]');
	if (!root) {
		return;
	}

	const MAX = 12;
	const STATE_KEY = 'ig_feed_planner_v2';
	const grid = root.querySelector('[data-grid]');
	const preview = root.querySelector('[data-preview]');
	const countEl = root.querySelector('[data-count]');
	const exportLabel = root.querySelector('[data-export-label]');
	const usernameInput = root.querySelector('[data-username]');
	const postsInput = root.querySelector('[data-posts]');
	const followersInput = root.querySelector('[data-followers]');
	const followingInput = root.querySelector('[data-following]');
	const bioInput = root.querySelector('[data-bio]');
	const avatarImg = root.querySelector('[data-avatar-img]');
	const avatarLetter = root.querySelector('[data-avatar-letter]');
	const avatarUpload = root.querySelector('[data-avatar-upload]');
	let items = [];
	let ratio = '1:1';
	let avatarUrl = '';
	let draggedIndex = null;
	let selectedForSwap = null;
	let exporting = false;

	function loadState() {
		try {
			const raw = localStorage.getItem(STATE_KEY);
			if (raw) {
				const state = JSON.parse(raw) || {};
				items = Array.isArray(state.items) ? state.items : [];
				ratio = state.ratio === '4:5' ? '4:5' : '1:1';
				avatarUrl = state.avatarUrl || '';
				if (state.username) {
					usernameInput.value = state.username;
				}
				if (state.posts) {
					postsInput.value = state.posts;
				}
				if (state.followers) {
					followersInput.value = state.followers;
				}
				if (state.following) {
					followingInput.value = state.following;
				}
				if (typeof state.bio === 'string') {
					bioInput.value = state.bio;
				}
				return;
			}
			const legacy = localStorage.getItem('ig_feed_planner_items');
			if (legacy) {
				items = JSON.parse(legacy) || [];
			}
		} catch (e) {
			items = [];
		}
	}

	function persist() {
		try {
			localStorage.setItem(STATE_KEY, JSON.stringify({
				items: items,
				ratio: ratio,
				avatarUrl: avatarUrl,
				username: usernameInput.value,
				posts: postsInput.value,
				followers: followersInput.value,
				following: followingInput.value,
				bio: bioInput.value
			}));
		} catch (e) {
			/* ignore quota */
		}
	}

	function resizeImage(file, maxWidth) {
		const cap = maxWidth || 400;
		return new Promise(function (resolve, reject) {
			if (!file || !file.type || file.type.indexOf('image/') !== 0) {
				reject(new Error('not-image'));
				return;
			}
			const reader = new FileReader();
			reader.onload = function () {
				const img = new Image();
				img.onload = function () {
					const canvas = document.createElement('canvas');
					let width = img.width;
					let height = img.height;
					if (width > cap) {
						height *= cap / width;
						width = cap;
					}
					canvas.width = Math.max(1, Math.round(width));
					canvas.height = Math.max(1, Math.round(height));
					canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
					resolve(canvas.toDataURL('image/jpeg', 0.85));
				};
				img.onerror = function () {
					reject(new Error('bad-image'));
				};
				img.src = reader.result;
			};
			reader.onerror = function () {
				reject(new Error('read'));
			};
			reader.readAsDataURL(file);
		});
	}

	function renderAvatar() {
		const letter = (usernameInput.value || 'Y').charAt(0).toUpperCase();
		avatarLetter.textContent = letter;
		if (avatarUrl) {
			avatarImg.src = avatarUrl;
			avatarImg.classList.remove('is-hidden');
			avatarLetter.classList.add('is-hidden');
		} else {
			avatarImg.removeAttribute('src');
			avatarImg.classList.add('is-hidden');
			avatarLetter.classList.remove('is-hidden');
		}
	}

	function render() {
		grid.classList.toggle('is-square', ratio === '1:1');
		grid.classList.toggle('is-portrait', ratio === '4:5');
		grid.innerHTML = '';
		countEl.textContent = String(items.length);
		root.querySelectorAll('[data-ratio]').forEach(function (el) {
			el.classList.toggle('is-on', el.getAttribute('data-ratio') === ratio);
		});
		renderAvatar();
		items.forEach(function (item, index) {
			const cell = document.createElement('div');
			cell.className = 'ig-feed-cell' + (selectedForSwap === index ? ' is-picked' : '');
			cell.draggable = true;
			cell.dataset.index = String(index);
			if (item.type === 'image' && item.dataUrl) {
				const img = document.createElement('img');
				img.src = item.dataUrl;
				img.alt = '';
				cell.appendChild(img);
			} else {
				cell.classList.add('is-placeholder');
			}
			const del = document.createElement('button');
			del.type = 'button';
			del.className = 'ig-feed-del';
			del.setAttribute('aria-label', 'Remove');
			del.textContent = '×';
			del.addEventListener('click', function (e) {
				e.stopPropagation();
				items.splice(index, 1);
				persist();
				render();
			});
			cell.appendChild(del);
			cell.addEventListener('dragstart', function (e) {
				draggedIndex = index;
				e.dataTransfer.effectAllowed = 'move';
			});
			cell.addEventListener('dragover', function (e) {
				e.preventDefault();
			});
			cell.addEventListener('drop', function (e) {
				e.preventDefault();
				if (draggedIndex === null || draggedIndex === index) {
					return;
				}
				const moved = items.splice(draggedIndex, 1)[0];
				items.splice(index, 0, moved);
				draggedIndex = null;
				persist();
				render();
			});
			cell.addEventListener('click', function () {
				if (selectedForSwap === null) {
					selectedForSwap = index;
					render();
					return;
				}
				if (selectedForSwap !== index) {
					const tmp = items[selectedForSwap];
					items[selectedForSwap] = items[index];
					items[index] = tmp;
				}
				selectedForSwap = null;
				persist();
				render();
			});
			grid.appendChild(cell);
		});
		const minSlots = 9;
		const filled = Math.max(minSlots, Math.ceil(items.length / 3) * 3);
		const empties = Math.min(MAX, filled) - items.length;
		for (let i = 0; i < empties; i++) {
			const empty = document.createElement('div');
			empty.className = 'ig-feed-cell is-empty';
			grid.appendChild(empty);
		}
	}

	root.querySelector('[data-add-images]').addEventListener('click', function () {
		root.querySelector('[data-upload]').click();
	});
	root.querySelector('[data-upload]').addEventListener('change', function (e) {
		const files = Array.prototype.slice.call(e.target.files || []);
		const slots = MAX - items.length;
		const batch = files.slice(0, slots);
		if (files.length > slots) {
			window.alert('You can only add up to ' + MAX + ' images. Only the first ' + slots + ' were added.');
		}
		Promise.all(batch.map(function (file) {
			return resizeImage(file, 400);
		})).then(function (urls) {
			const newItems = urls.map(function (dataUrl) {
				return { id: 'img-' + Date.now() + '-' + Math.random(), type: 'image', dataUrl: dataUrl };
			});
			items = newItems.concat(items).slice(0, MAX);
			persist();
			render();
			e.target.value = '';
		}).catch(function () {
			window.alert('Could not read one of those images.');
			e.target.value = '';
		});
	});
	root.querySelector('[data-avatar-btn]').addEventListener('click', function () {
		avatarUpload.click();
	});
	avatarUpload.addEventListener('change', function (e) {
		const file = e.target.files && e.target.files[0];
		if (!file) {
			return;
		}
		resizeImage(file, 400).then(function (dataUrl) {
			avatarUrl = dataUrl;
			persist();
			render();
			e.target.value = '';
		}).catch(function () {
			window.alert('Could not read that photo. Try JPG or PNG.');
			e.target.value = '';
		});
	});
	root.querySelector('[data-placeholder]').addEventListener('click', function () {
		if (items.length >= MAX) {
			window.alert('Limit reached: ' + MAX + ' images maximum.');
			return;
		}
		items.unshift({ id: 'ph-' + Date.now(), type: 'placeholder' });
		persist();
		render();
	});
	root.querySelector('[data-shuffle]').addEventListener('click', function () {
		for (let i = items.length - 1; i > 0; i--) {
			const j = Math.floor(Math.random() * (i + 1));
			const t = items[i];
			items[i] = items[j];
			items[j] = t;
		}
		persist();
		render();
	});
	root.querySelector('[data-clear]').addEventListener('click', function () {
		if (window.confirm('Clear all images?')) {
			items = [];
			persist();
			render();
		}
	});
	root.querySelectorAll('[data-ratio]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			ratio = btn.getAttribute('data-ratio');
			persist();
			render();
		});
	});
	function fitUsername() {
		const len = Math.max(4, (usernameInput.value || '').length + 1);
		usernameInput.style.width = Math.min(16, len) + 'ch';
	}

	function clampBio() {
		let text = String(bioInput.value || '').replace(/\r/g, '');
		const lines = text.split('\n');
		if (lines.length > 2) {
			text = lines.slice(0, 2).join('\n');
		}
		bioInput.value = text;
		while (bioInput.scrollHeight > bioInput.clientHeight + 1 && bioInput.value.length) {
			bioInput.value = bioInput.value.slice(0, -1);
		}
	}

	usernameInput.addEventListener('input', function () {
		fitUsername();
		persist();
		renderAvatar();
	});
	[postsInput, followersInput, followingInput].forEach(function (el) {
		el.addEventListener('input', persist);
	});
	bioInput.addEventListener('keydown', function (e) {
		if (e.key !== 'Enter') {
			return;
		}
		if (bioInput.value.replace(/\r/g, '').split('\n').length >= 2) {
			e.preventDefault();
		}
	});
	bioInput.addEventListener('input', function () {
		clampBio();
		persist();
	});
	root.querySelector('[data-export]').addEventListener('click', function () {
		if (exporting) {
			return;
		}
		if (typeof htmlToImage === 'undefined') {
			window.alert('Download library failed to load. Refresh and try again.');
			return;
		}
		exporting = true;
		exportLabel.textContent = 'Exporting...';
		htmlToImage.toPng(preview, {
			quality: 1,
			pixelRatio: 2,
			cacheBust: true,
			skipFonts: true,
			backgroundColor: '#ffffff',
			filter: function (node) {
				if (!node || !node.classList) {
					return true;
				}
				return !node.classList.contains('ig-feed-del') && !node.classList.contains('ig-feed-avatar-edit') && !node.classList.contains('ig-feed-foot');
			}
		}).then(function (dataUrl) {
			const a = document.createElement('a');
			a.download = 'feed-planner-' + Date.now() + '.png';
			a.href = dataUrl;
			a.click();
		}).catch(function () {
			window.alert('Could not export the feed image.');
		}).finally(function () {
			exporting = false;
			exportLabel.textContent = 'Export PNG';
		});
	});
	loadState();
	fitUsername();
	clampBio();
	render();
})();
