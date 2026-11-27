(function () {
	'use strict';

	var prevInput = document.getElementById('prev-export-file');
	var prevLabel = document.getElementById('prev-export-label');
	var currentInput = document.getElementById('current-export-file');
	var currentLabel = document.getElementById('current-export-label');
	var compareBtn = document.getElementById('btn-compare-exports');
	var downloadBtn = document.getElementById('btn-download-unfollowers');
	var messageEl = document.getElementById('unfollowers-form-message');
	var resultsEl = document.getElementById('unfollowers-results');
	var listEl = document.getElementById('unfollowers-list');
	var headingEl = document.getElementById('unfollowers-results-heading');
	var subEl = document.getElementById('unfollowers-results-sub');
	var statsEl = document.getElementById('unfollowers-stats');
	var tabsEl = document.getElementById('unfollowers-result-tabs');
	var cards = document.querySelectorAll('.find-unfollowed .unfollowers-card');
	var swapBox = document.querySelector('.find-unfollowed .unfollowers-swap-icon-box');

	if (!prevInput || !currentInput || !compareBtn) {
		return;
	}

	var originalBtnHtml = compareBtn.innerHTML;
	var results = null;
	var activeTab = 'unfollowers';

	function truncateFilename(name, maxLen) {
		maxLen = maxLen || 22;
		if (name.length <= maxLen) {
			return name;
		}
		var ext = name.split('.').pop();
		var base = name.substring(0, name.lastIndexOf('.'));
		var avail = maxLen - ext.length - 4;
		return base.substring(0, Math.max(6, avail)) + '....' + ext;
	}

	function handleFileSelect(input, label) {
		if (input.files && input.files[0]) {
			var file = input.files[0];
			label.classList.add('has-file');
			label.innerHTML =
				'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><polyline points="20 6 9 17 4 12"></polyline></svg> <span style="overflow:hidden; text-overflow:ellipsis;">' +
				escapeHtml(truncateFilename(file.name)) +
				'</span>';
			if (messageEl) {
				messageEl.hidden = true;
			}
		} else {
			label.classList.remove('has-file');
			label.innerHTML = '<span>Choose File</span>';
		}
		hideResults();
	}

	function escapeHtml(str) {
		return String(str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function showMessage(msg, isSuccess) {
		if (!messageEl) {
			return;
		}
		messageEl.hidden = false;
		messageEl.textContent = msg;
		messageEl.className = 'unfollowers-form-message' + (isSuccess ? ' is-success' : '');
	}

	function hideResults() {
		results = null;
		activeTab = 'unfollowers';
		if (resultsEl) {
			resultsEl.hidden = true;
		}
		if (downloadBtn) {
			downloadBtn.hidden = true;
			downloadBtn.disabled = true;
		}
	}

	function extractAccountsFromJson(jsonData) {
		var accounts = [];

		function processItem(item) {
			if (!item || typeof item !== 'object') {
				return;
			}
			var username = '';
			var profileUrl = '';
			var id = item.id || '';
			var timestamp = null;

			if (Array.isArray(item.string_list_data) && item.string_list_data.length > 0) {
				var strData = item.string_list_data[0];
				if (strData.value) {
					username = String(strData.value);
				}
				if (strData.href) {
					profileUrl = strData.href;
					if (!username) {
						var match = String(strData.href).match(/instagram\.com\/([A-Za-z0-9_.-]+)/i);
						if (match && match[1]) {
							username = match[1];
						}
					}
				}
				if (strData.timestamp) {
					timestamp = strData.timestamp;
				}
			}

			if (!username && item.title) {
				username = String(item.title);
			}
			if (!username && item.username) {
				username = String(item.username);
			}
			if (!username && item.value) {
				username = String(item.value);
			}

			if (username) {
				var cleanDisplay = username.trim().replace(/^@/, '');
				var normalized = cleanDisplay.toLowerCase();
				if (normalized) {
					accounts.push({
						id: id ? String(id) : normalized,
						username: cleanDisplay,
						normalized: normalized,
						profileUrl: profileUrl || 'https://www.instagram.com/' + cleanDisplay + '/',
						timestamp: timestamp
					});
				}
			}
		}

		if (Array.isArray(jsonData)) {
			jsonData.forEach(processItem);
		} else if (jsonData && typeof jsonData === 'object') {
			var candidateKeys = [
				'relationships_followers',
				'relationships_following',
				'data',
				'followers',
				'following'
			];
			var found = false;
			candidateKeys.forEach(function (key) {
				if (Array.isArray(jsonData[key])) {
					jsonData[key].forEach(processItem);
					found = true;
				}
			});
			if (!found) {
				Object.keys(jsonData).forEach(function (key) {
					if (Array.isArray(jsonData[key])) {
						jsonData[key].forEach(processItem);
					}
				});
			}
		}

		return accounts;
	}

	function isFollowerFile(lowerPath, fileName) {
		if (/^followers(_\d+)?\.json$/.test(fileName)) {
			return true;
		}
		return lowerPath.indexOf('followers_and_following/followers') !== -1 && !isFollowingFile(lowerPath, fileName);
	}

	function isFollowingFile(lowerPath, fileName) {
		if (/^following(_\d+)?\.json$/.test(fileName)) {
			return true;
		}
		return /followers_and_following\/following(\.json|_)/.test(lowerPath);
	}

	function parseZipExport(file) {
		if (typeof JSZip === 'undefined') {
			return Promise.reject(new Error('Zip reader is not available. Please refresh the page and try again.'));
		}

		return JSZip.loadAsync(file)
			.catch(function () {
				throw new Error('Please select a valid Instagram ZIP export.');
			})
			.then(function (zip) {
				var followerFiles = [];
				var followingFiles = [];

				zip.forEach(function (relativePath, zipEntry) {
					if (zipEntry.dir) {
						return;
					}
					var lowerPath = relativePath.toLowerCase();
					if (!/\.json$/.test(lowerPath)) {
						return;
					}
					var parts = lowerPath.split('/');
					var fileName = parts[parts.length - 1];
					if (isFollowingFile(lowerPath, fileName)) {
						followingFiles.push(zipEntry);
					} else if (isFollowerFile(lowerPath, fileName)) {
						followerFiles.push(zipEntry);
					}
				});

				function fillMap(entries) {
					var map = {};
					return entries
						.reduce(function (chain, entry) {
							return chain.then(function () {
								return entry.async('text').then(function (text) {
									try {
										var extracted = extractAccountsFromJson(JSON.parse(text));
										extracted.forEach(function (acc) {
											if (!map[acc.normalized]) {
												map[acc.normalized] = acc;
											}
										});
									} catch (err) {
										/* skip unreadable json */
									}
								});
							});
						}, Promise.resolve())
						.then(function () {
							return map;
						});
				}

				return fillMap(followerFiles).then(function (followersMap) {
					if (Object.keys(followersMap).length === 0) {
						throw new Error(
							"We couldn't find follower data in this export. Please make sure you exported Followers and Following in JSON format."
						);
					}
					return fillMap(followingFiles).then(function (followingMap) {
						return {
							followersMap: followersMap,
							followingMap: followingMap
						};
					});
				});
			});
	}

	function compareExports(oldData, newData) {
		var oldFollowers = oldData.followersMap;
		var newFollowers = newData.followersMap;
		var newFollowing = newData.followingMap;
		var unfollowers = [];
		var newFollowersList = [];
		var notFollowingBack = [];

		Object.keys(oldFollowers).forEach(function (norm) {
			if (!newFollowers[norm]) {
				unfollowers.push(oldFollowers[norm]);
			}
		});
		Object.keys(newFollowers).forEach(function (norm) {
			if (!oldFollowers[norm]) {
				newFollowersList.push(newFollowers[norm]);
			}
		});
		Object.keys(newFollowing).forEach(function (norm) {
			if (!newFollowers[norm]) {
				notFollowingBack.push(newFollowing[norm]);
			}
		});

		unfollowers.sort(function (a, b) {
			return a.username.localeCompare(b.username);
		});
		newFollowersList.sort(function (a, b) {
			return a.username.localeCompare(b.username);
		});
		notFollowingBack.sort(function (a, b) {
			return a.username.localeCompare(b.username);
		});

		return {
			unfollowers: unfollowers,
			newFollowers: newFollowersList,
			notFollowingBack: notFollowingBack,
			hasFollowingData: Object.keys(newFollowing).length > 0,
			oldCount: Object.keys(oldFollowers).length,
			newCount: Object.keys(newFollowers).length,
			isIdentical: unfollowers.length === 0 && newFollowersList.length === 0
		};
	}

	function currentList() {
		if (!results) {
			return [];
		}
		if (activeTab === 'newFollowers') {
			return results.newFollowers;
		}
		if (activeTab === 'notFollowingBack') {
			return results.notFollowingBack;
		}
		return results.unfollowers;
	}

	function tabLabel(tab) {
		if (tab === 'newFollowers') {
			return 'New Followers';
		}
		if (tab === 'notFollowingBack') {
			return 'Not Following Back';
		}
		return 'Unfollowed';
	}

	function renderResults() {
		if (!results || !resultsEl) {
			return;
		}

		var unf = results.unfollowers.length;
		if (headingEl) {
			headingEl.textContent =
				unf === 0
					? 'Nobody unfollowed you'
					: unf === 1
						? '1 person unfollowed you'
						: unf + ' people unfollowed you';
		}
		if (subEl) {
			subEl.textContent =
				'Compared ' +
				(prevInput.files[0] ? prevInput.files[0].name : 'older export') +
				' with ' +
				(currentInput.files[0] ? currentInput.files[0].name : 'latest export') +
				'. Files stay on this device.';
		}

		if (statsEl) {
			var stats =
				'<div class="unfollowers-stat"><span class="unfollowers-stat-label">Unfollowed</span><strong>' +
				results.unfollowers.length +
				'</strong></div>' +
				'<div class="unfollowers-stat"><span class="unfollowers-stat-label">New followers</span><strong>' +
				results.newFollowers.length +
				'</strong></div>' +
				'<div class="unfollowers-stat"><span class="unfollowers-stat-label">Current followers</span><strong>' +
				results.newCount.toLocaleString() +
				'</strong></div>';
			if (results.hasFollowingData) {
				stats +=
					'<div class="unfollowers-stat"><span class="unfollowers-stat-label">Not following back</span><strong>' +
					results.notFollowingBack.length +
					'</strong></div>';
			}
			statsEl.innerHTML = stats;
		}

		if (tabsEl) {
			var html =
				'<button type="button" class="unfollowers-tab' +
				(activeTab === 'unfollowers' ? ' is-active' : '') +
				'" data-tab="unfollowers">Unfollowed You (' +
				results.unfollowers.length +
				')</button>' +
				'<button type="button" class="unfollowers-tab' +
				(activeTab === 'newFollowers' ? ' is-active' : '') +
				'" data-tab="newFollowers">New Followers (' +
				results.newFollowers.length +
				')</button>';
			if (results.hasFollowingData) {
				html +=
					'<button type="button" class="unfollowers-tab' +
					(activeTab === 'notFollowingBack' ? ' is-active' : '') +
					'" data-tab="notFollowingBack">Not Following Back (' +
					results.notFollowingBack.length +
					')</button>';
			}
			tabsEl.innerHTML = html;
		}

		var list = currentList();
		if (listEl) {
			if (!list.length) {
				listEl.innerHTML =
					'<li class="unfollowers-empty">No accounts in this list.</li>';
			} else {
				listEl.innerHTML = list
					.map(function (item) {
						return (
							'<li class="unfollowers-person">' +
							'<div class="unfollowers-person-meta">' +
							'<span class="unfollowers-person-name">@' +
							escapeHtml(item.username) +
							'</span>' +
							'<a class="unfollowers-person-link" href="' +
							escapeHtml(item.profileUrl) +
							'" target="_blank" rel="noopener noreferrer">Open profile</a>' +
							'</div>' +
							'<button type="button" class="unfollowers-copy-btn" data-username="' +
							escapeHtml(item.username) +
							'">Copy</button>' +
							'</li>'
						);
					})
					.join('');
			}
		}

		resultsEl.hidden = false;
		if (downloadBtn) {
			downloadBtn.hidden = false;
			downloadBtn.disabled = list.length === 0;
		}
	}

	function downloadCurrentList() {
		var list = currentList();
		if (!list.length) {
			return;
		}
		var content = list
			.map(function (item) {
				return item.username;
			})
			.join('\n');
		var blob = new Blob([content], { type: 'text/plain;charset=utf-8;' });
		var url = URL.createObjectURL(blob);
		var link = document.createElement('a');
		link.href = url;
		link.download =
			'instagram-' +
			tabLabel(activeTab).toLowerCase().replace(/\s+/g, '-') +
			'.txt';
		document.body.appendChild(link);
		link.click();
		document.body.removeChild(link);
		URL.revokeObjectURL(url);
	}

	if (prevInput && prevLabel) {
		prevInput.addEventListener('change', function () {
			handleFileSelect(prevInput, prevLabel);
		});
	}
	if (currentInput && currentLabel) {
		currentInput.addEventListener('change', function () {
			handleFileSelect(currentInput, currentLabel);
		});
	}

	if (cards.length >= 2) {
		var setupCardDrop = function (card, input, label) {
			['dragenter', 'dragover'].forEach(function (evt) {
				card.addEventListener(evt, function (e) {
					e.preventDefault();
					e.stopPropagation();
					card.classList.add('is-dragover');
				});
			});
			['dragleave', 'drop'].forEach(function (evt) {
				card.addEventListener(evt, function (e) {
					e.preventDefault();
					e.stopPropagation();
					card.classList.remove('is-dragover');
				});
			});
			card.addEventListener('drop', function (e) {
				var dt = e.dataTransfer;
				if (dt && dt.files && dt.files[0]) {
					input.files = dt.files;
					handleFileSelect(input, label);
				}
			});
		};
		setupCardDrop(cards[0], prevInput, prevLabel);
		setupCardDrop(cards[1], currentInput, currentLabel);
	}

	if (swapBox) {
		swapBox.setAttribute('role', 'button');
		swapBox.setAttribute('tabindex', '0');
		swapBox.setAttribute('aria-label', 'Swap export files');
		swapBox.style.cursor = 'pointer';
		var swapFiles = function () {
			if (typeof DataTransfer === 'undefined') {
				return;
			}
			var dtPrev = new DataTransfer();
			var dtCurr = new DataTransfer();
			if (currentInput.files[0]) {
				dtPrev.items.add(currentInput.files[0]);
			}
			if (prevInput.files[0]) {
				dtCurr.items.add(prevInput.files[0]);
			}
			prevInput.files = dtPrev.files;
			currentInput.files = dtCurr.files;
			handleFileSelect(prevInput, prevLabel);
			handleFileSelect(currentInput, currentLabel);
		};
		swapBox.addEventListener('click', swapFiles);
		swapBox.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' || e.key === ' ') {
				e.preventDefault();
				swapFiles();
			}
		});
	}

	if (tabsEl) {
		tabsEl.addEventListener('click', function (e) {
			var btn = e.target.closest('[data-tab]');
			if (!btn) {
				return;
			}
			activeTab = btn.getAttribute('data-tab');
			renderResults();
		});
	}

	if (listEl) {
		listEl.addEventListener('click', function (e) {
			var btn = e.target.closest('.unfollowers-copy-btn');
			if (!btn) {
				return;
			}
			var name = btn.getAttribute('data-username') || '';
			if (!name) {
				return;
			}
			var done = function () {
				btn.textContent = 'Copied';
				setTimeout(function () {
					btn.textContent = 'Copy';
				}, 1600);
			};
			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(name).then(done).catch(done);
			} else {
				done();
			}
		});
	}

	if (downloadBtn) {
		downloadBtn.addEventListener('click', downloadCurrentList);
	}

	compareBtn.addEventListener('click', function () {
		var hasPrev = prevInput.files && prevInput.files.length > 0;
		var hasCurr = currentInput.files && currentInput.files.length > 0;

		if (!hasPrev && !hasCurr) {
			showMessage('Please upload both your older ZIP export and latest ZIP export to compare.', false);
			return;
		}
		if (!hasPrev) {
			showMessage('Please upload your older Instagram ZIP export (Card 1).', false);
			return;
		}
		if (!hasCurr) {
			showMessage('Please upload your latest Instagram ZIP export (Card 2).', false);
			return;
		}
		if (
			!prevInput.files[0].name.toLowerCase().endsWith('.zip') ||
			!currentInput.files[0].name.toLowerCase().endsWith('.zip')
		) {
			showMessage('Please select a valid Instagram ZIP export.', false);
			return;
		}

		compareBtn.disabled = true;
		compareBtn.innerHTML =
			'<span class="hero-btn-spinner" style="width:16px; height:16px; border-width:2px; border-color:rgba(255,255,255,0.4); border-top-color:#fff;" aria-hidden="true"></span><span>Comparing exports...</span>';
		showMessage('Reading export files and comparing follower lists...', true);
		hideResults();

		Promise.all([parseZipExport(prevInput.files[0]), parseZipExport(currentInput.files[0])])
			.then(function (parsed) {
				results = compareExports(parsed[0], parsed[1]);
				activeTab = results.unfollowers.length === 0 && results.newFollowers.length > 0 ? 'newFollowers' : 'unfollowers';
				renderResults();
				if (window.bfTrackSuccess) {
					window.bfTrackSuccess('instagram-unfollowers-tracker', 'unf_' + (parsed[0].length || 0) + '_' + (parsed[1].length || 0));
				}
				if (results.isIdentical) {
					showMessage('The two exports have the same follower list. No unfollowers were found.', true);
				} else {
					showMessage(
						results.unfollowers.length
							? 'Comparison complete. ' +
								results.unfollowers.length +
								' account' +
								(results.unfollowers.length === 1 ? '' : 's') +
								' unfollowed you.'
							: 'Comparison complete. Nobody unfollowed you between these exports.',
						true
					);
				}
				if (resultsEl) {
					resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
				}
			})
			.catch(function (err) {
				hideResults();
				showMessage(err && err.message ? err.message : 'Something went wrong while reading the export.', false);
			})
			.then(function () {
				compareBtn.disabled = false;
				compareBtn.innerHTML = originalBtnHtml;
			});
	});
})();
