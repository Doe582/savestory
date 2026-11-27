/**
 * Instagram Reel downloader: extract, player, caption, and quality downloads.
 */
(function () {
	'use strict';

	const config = window.savestoryReel || {};
	const form = document.getElementById('reel-downloader-form') || document.getElementById('video-downloader-form');
	const input = document.getElementById('reel-url-input');
	const submitBtn = document.getElementById('hero-download-btn');
	const workspace = document.getElementById('download-workspace-container');
	if (!form || !input || !workspace) {
		return;
	}
	const tool = form.getAttribute('data-tool') || (submitBtn && /photo/i.test(submitBtn.textContent) ? 'photo' : 'reel');
	const isPhotoTool = tool === 'photo';
	const isProfileTool = tool === 'profile';

	const messageEl = document.getElementById('hero-form-message');
	const inputWrap = form.querySelector('.hero-input-inner');
	const video = document.getElementById('workspace-video');
	const videoWrapper = document.getElementById('workspace-video-wrapper');
	const igBadge = document.getElementById('workspace-ig-badge');
	const playBtn = document.getElementById('video-play-btn');
	const muteBtn = document.getElementById('video-mute-btn');
	const fullBtn = document.getElementById('video-fullscreen-btn');
	const moreBtn = document.getElementById('video-more-btn');
	const moreMenu = document.getElementById('video-more-menu');
	const menuDownload = document.getElementById('video-menu-download');
	const timeEl = document.getElementById('video-time-display');
	const progressTrack = document.getElementById('video-progressbar-track');
	const progressFill = document.getElementById('video-progressbar-fill');
	const handleEl = document.getElementById('caption-author-handle');
	const audioTitleEl = document.getElementById('caption-audio-title');
	const captionBody = document.getElementById('caption-text-body');
	const copyBtn = document.getElementById('btn-copy-caption');
	const anotherBtn = document.getElementById('btn-download-another');
	const tabButtons = document.querySelectorAll('.workspace-tabs-switcher .tab-btn');
	const qualityTitle = document.getElementById('quality-list-title');
	const qualityBadge = document.getElementById('quality-list-badge');
	const qualityList = document.getElementById('quality-items-container');
	const guaranteeEl = document.getElementById('workspace-guarantee-note');

	const playIcon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="#ffffff" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>';
	const pauseIcon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="#ffffff" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect></svg>';
	const volumeIcon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>';
	const muteIcon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><line x1="23" y1="9" x2="17" y2="15"></line><line x1="17" y1="9" x2="23" y2="15"></line></svg>';

	let result = null;
	let activeTab = 'both';
	let submitDefaultHtml = submitBtn ? submitBtn.innerHTML : '';

	function isValidInstagramUrl(value) {
		const trimmed = String(value || '').trim().replace(/^@+/, '');
		if (!trimmed) {
			return false;
		}
		if (tool === 'threads') {
			return /(?:https?:\/\/)?(?:www\.)?threads\.(?:net|com)\//i.test(trimmed);
		}
		if (isProfileTool) {
			if (/instagram\.com\//i.test(trimmed)) {
				return true;
			}
			return /^[A-Za-z0-9._]+$/.test(trimmed);
		}
		if (/(?:https?:\/\/)?(?:www\.)?instagram\.com\/(?:[A-Za-z0-9._]+\/)?(?:reel|reels|p|share|tv)\/[A-Za-z0-9_-]+/i.test(trimmed)) {
			return true;
		}
		if (!isPhotoTool) {
			return false;
		}
		const profileMatch = trimmed.match(/(?:https?:\/\/)?(?:www\.)?instagram\.com\/([A-Za-z0-9._]+)\/?(?:\?.*)?$/i);
		if (profileMatch) {
			const user = profileMatch[1].toLowerCase();
			return ['reel', 'reels', 'p', 'tv', 'share', 'explore', 'stories', 'accounts', 'direct'].indexOf(user) === -1;
		}
		return /^[A-Za-z0-9._]+$/.test(trimmed);
	}

	function showMessage(text, type) {
		if (!messageEl) {
			return;
		}
		if (!text) {
			messageEl.hidden = true;
			messageEl.innerHTML = '';
			messageEl.classList.remove('is-error', 'is-info');
			if (inputWrap) {
				inputWrap.classList.remove('is-bad');
			}
			return;
		}
		messageEl.hidden = false;

		let icon = '';
		if (type === 'error') {
			icon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:6px; vertical-align:middle; margin-top:-2px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';
		} else if (type === 'info') {
			icon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:6px; vertical-align:middle; margin-top:-2px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>';
		}

		messageEl.innerHTML = icon + '<span>' + escapeHtml(text) + '</span>';
		messageEl.classList.toggle('is-error', type === 'error');
		messageEl.classList.toggle('is-info', type === 'info');
		if (inputWrap) {
			inputWrap.classList.toggle('is-bad', type === 'error');
		}
	}

	function formatTime(seconds) {
		if (!isFinite(seconds) || seconds < 0) {
			return '00:00';
		}
		const m = Math.floor(seconds / 60);
		const s = Math.floor(seconds % 60);
		return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
	}

	function updatePlayButton() {
		if (!playBtn || !video) {
			return;
		}
		playBtn.innerHTML = video.paused ? playIcon : pauseIcon;
		playBtn.setAttribute('aria-label', video.paused ? 'Play' : 'Pause');
	}

	function updateMuteButton() {
		if (!muteBtn || !video) {
			return;
		}
		muteBtn.innerHTML = video.muted || video.volume === 0 ? muteIcon : volumeIcon;
		muteBtn.setAttribute('aria-label', video.muted ? 'Unmute' : 'Mute');
	}

	function updateProgress() {
		if (!video || !timeEl || !progressFill) {
			return;
		}
		const duration = video.duration || 0;
		const current = video.currentTime || 0;
		timeEl.textContent = formatTime(current) + ' / ' + formatTime(duration);
		const pct = duration ? (current / duration) * 100 : 0;
		progressFill.style.width = pct + '%';
	}

	function closeMoreMenu() {
		if (moreMenu) {
			moreMenu.classList.remove('is-open');
		}
		if (moreBtn) {
			moreBtn.setAttribute('aria-expanded', 'false');
		}
	}

	function currentItems() {
		if (!result) {
			return [];
		}
		if (activeTab === 'video') {
			return result.video_only_qualities || [];
		}
		if (activeTab === 'audio') {
			return result.audio_qualities || [];
		}
		return result.both_qualities || [];
	}

	function renderQualities() {
		if (!qualityList) {
			return;
		}

		const meta = {
			both: {
				title: 'Video + Audio Qualities',
				badge: 'Complete (.mp4)',
				note: 'Downloaded file is full video with sound without watermarks.',
				icon: config.assets && config.assets.videoIcon,
			},
			video: {
				title: 'Muted Video Qualities',
				badge: 'Video (.mp4)',
				note: 'Downloaded file is video only, without an audio track.',
				icon: config.assets && config.assets.videoIcon,
			},
			audio: {
				title: 'Audio Only Options',
				badge: 'Audio (.mp3)',
				note: 'Downloaded file is the original audio track only.',
				icon: config.assets && config.assets.audioIcon,
			},
		}[activeTab];

		if (qualityTitle) {
			qualityTitle.textContent = meta.title;
		}
		if (qualityBadge) {
			qualityBadge.textContent = meta.badge;
		}
		if (guaranteeEl) {
			guaranteeEl.textContent = meta.note;
		}

		const items = currentItems();
		if (!items.length) {
			qualityList.innerHTML = '<p class="quality-empty-note">No download options available for this mode.</p>';
			return;
		}

		const downloadIcon = (config.assets && config.assets.downloadIcon) || '';
		qualityList.innerHTML = items.map(function (item) {
			const name = item.name || 'Download';
			const label = item.quality_label || '';
			const desc = item.description || '';
			const href = item.download_url || '#';
			return (
				'<div class="quality-card-row">' +
				'<div class="quality-card-left">' +
				'<div class="quality-icon-box" aria-hidden="true">' +
				(meta.icon ? '<img src="' + meta.icon + '" alt="" width="22" height="22" />' : '') +
				'</div>' +
				'<div class="quality-card-info">' +
				'<div class="quality-title-line">' +
				'<span class="quality-name">' + escapeHtml(name) + '</span>' +
				(label ? '<span class="quality-pill-tag">' + escapeHtml(label) + '</span>' : '') +
				'</div>' +
				'<span class="quality-desc">' + escapeHtml(desc) + '</span>' +
				'</div>' +
				'</div>' +
				'<a href="' + escapeAttr(href) + '" class="btn-download-quality" download>' +
				(downloadIcon ? '<img src="' + downloadIcon + '" alt="" width="16" height="16" />' : '') +
				'<span>Download</span>' +
				'</a>' +
				'</div>'
			);
		}).join('');
	}

	function escapeHtml(value) {
		return String(value)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function escapeAttr(value) {
		return escapeHtml(value);
	}

	function setActiveTab(type, btn) {
		activeTab = type;
		tabButtons.forEach(function (tab) {
			const selected = tab === btn || tab.getAttribute('data-tab') === type;
			tab.classList.toggle('active', selected);
			tab.setAttribute('aria-selected', selected ? 'true' : 'false');
		});
		renderQualities();
	}

	function populateResult(data) {
		result = data;
		activeTab = 'both';

		const handle = data.uploader ? '@' + String(data.uploader).replace(/^@/, '') : (tool === 'threads' ? '@threads' : '@instagram');
		const audioTitle = data.audio_title || (data.uploader ? 'Original Audio - ' + data.uploader : 'Original Audio');
		const caption = data.caption || (tool === 'threads'
			? 'No caption available for this Threads post.'
			: isProfileTool
				? 'Instagram Profile'
				: isPhotoTool
					? 'No caption available for this photo.'
					: 'No caption available for this Reel.');

		if (handleEl) {
			handleEl.textContent = handle;
		}
		if (audioTitleEl) {
			audioTitleEl.textContent = audioTitle;
		}
		if (captionBody) {
			captionBody.textContent = caption;
		}
		if (copyBtn) {
			const label = copyBtn.querySelector('.copy-btn-text');
			if (label) {
				label.textContent = 'Copy Caption';
			}
		}

		const toolTypeInput = document.getElementById('savestory-tool-type');
		const toolType = toolTypeInput ? toolTypeInput.value : '';

		if (toolType === 'audio') {
			if (video) video.pause();
			document.getElementById('workspace-video-wrapper').hidden = true;
			document.getElementById('workspace-photo-wrapper').hidden = true;
			document.querySelector('.workspace-tabs-switcher').hidden = true;
			document.querySelector('.quality-list-header').hidden = true;
			document.getElementById('quality-items-container').hidden = true;
			if (igBadge) igBadge.hidden = true;
			document.querySelector('.workspace-caption-card').hidden = true;
			const guaranteeNote = document.getElementById('workspace-guarantee-note');
			if (guaranteeNote) guaranteeNote.hidden = true;

			const audioWrapper = document.getElementById('workspace-audio-wrapper');
			if (audioWrapper) {
				audioWrapper.hidden = false;

				const audioQuality = data.audio_qualities && data.audio_qualities.length > 0 ? data.audio_qualities[0] : null;
				const audioPreviewUrl = data.audio_preview_stream || data.preview_stream || data.audio_preview_url || data.preview_url || (audioQuality && (audioQuality.direct_url || audioQuality.url)) || '';
				const audioDownloadUrl = audioQuality ? (audioQuality.download_url || '') : '';
				const audioSize = audioQuality ? (audioQuality.filesize_mb || 'Unknown Size') : '';

				document.querySelector('.workspace-heading').textContent = 'MP3 Audio Download';
				const anotherBtn = document.getElementById('btn-download-another');
				if (anotherBtn) {
					anotherBtn.style.display = 'inline-flex';
				}
				const outerIcon = document.querySelector('.workspace-icon-badge');
				if (outerIcon) {
					outerIcon.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle></svg>';
				}

				let html = `
				<div class="custom-audio-player">
					<audio id="hidden-audio-element" src="${escapeAttr(audioPreviewUrl)}" preload="metadata"></audio>
					<button type="button" class="audio-play-btn" id="custom-audio-play" aria-label="Play">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
					</button>
					<div class="audio-time" id="custom-audio-time">00:00 / 00:00</div>
					<div class="audio-progress-container" id="custom-audio-progress-container">
						<div class="audio-progress-bar">
							<div class="audio-progress-fill" id="custom-audio-progress-fill" style="width: 0%;"></div>
						</div>
					</div>
					<button type="button" class="audio-mute-btn" id="custom-audio-mute" aria-label="Mute">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
					</button>
					<button type="button" class="audio-more-btn" aria-label="More options">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg>
					</button>
				</div>

				<a href="${escapeAttr(audioDownloadUrl)}" class="btn-download-mp3" download>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
					<span>Download MP3</span>
				</a>
				
				<p class="audio-file-info">MP3 - ${escapeHtml(audioSize)}</p>
				<p class="audio-guarantee-note">High-quality MP3 extracted from the original video.</p>
				`;
				audioWrapper.innerHTML = html;

				// Initialize Custom Audio Player Logic
				const audioElement = document.getElementById('hidden-audio-element');
				const playBtn = document.getElementById('custom-audio-play');
				const timeDisplay = document.getElementById('custom-audio-time');
				const progressContainer = document.getElementById('custom-audio-progress-container');
				const progressFill = document.getElementById('custom-audio-progress-fill');
				const muteBtn = document.getElementById('custom-audio-mute');

				function formatTime(seconds) {
					if (isNaN(seconds) || seconds <= 0) return "00:00";
					const m = Math.floor(seconds / 60);
					const s = Math.floor(seconds % 60);
					return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
				}

				if (audioElement && playBtn) {
					const initialDuration = parseFloat(data.duration) || 0;
					if (initialDuration > 0) {
						timeDisplay.textContent = '00:00 / ' + formatTime(initialDuration);
					}

					audioElement.addEventListener('loadedmetadata', () => {
						const dur = audioElement.duration || initialDuration;
						timeDisplay.textContent = '00:00 / ' + formatTime(dur);
					});

					audioElement.addEventListener('error', () => {
						if (initialDuration > 0) {
							timeDisplay.textContent = '00:00 / ' + formatTime(initialDuration);
						}
					});

					playBtn.addEventListener('click', () => {
						if (audioElement.paused) {
							const promise = audioElement.play();
							if (promise !== undefined) {
								promise.then(() => {
									playBtn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>';
								}).catch(e => {
									console.warn('Audio play prevented or failed:', e);
								});
							}
						} else {
							audioElement.pause();
							playBtn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>';
						}
					});

					audioElement.addEventListener('timeupdate', () => {
						const current = audioElement.currentTime;
						const dur = audioElement.duration || initialDuration;
						timeDisplay.textContent = formatTime(current) + ' / ' + formatTime(dur);
						if (dur > 0) {
							const percent = (current / dur) * 100;
							progressFill.style.width = percent + '%';
						}
					});

					audioElement.addEventListener('ended', () => {
						playBtn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>';
						audioElement.currentTime = 0;
						if (progressFill) progressFill.style.width = '0%';
						const dur = audioElement.duration || initialDuration;
						timeDisplay.textContent = '00:00 / ' + formatTime(dur);
					});

					audioElement.addEventListener('pause', () => {
						playBtn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>';
					});

					progressContainer.addEventListener('click', (e) => {
						const rect = progressContainer.getBoundingClientRect();
						const pos = (e.clientX - rect.left) / rect.width;
						const dur = audioElement.duration || initialDuration;
						if (dur > 0) {
							audioElement.currentTime = pos * dur;
						}
					});

					muteBtn.addEventListener('click', () => {
						audioElement.muted = !audioElement.muted;
						if (audioElement.muted) {
							muteBtn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/></svg>';
						} else {
							muteBtn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>';
						}
					});
				}
			}
		} else if (tool === 'profile') {
			if (video) video.pause();
			document.getElementById('workspace-video-wrapper').hidden = true;
			document.querySelector('.workspace-tabs-switcher').hidden = true;
			document.querySelector('.quality-list-header').hidden = true;
			document.getElementById('quality-items-container').hidden = true;
			if (igBadge) igBadge.hidden = true;
			document.querySelector('.workspace-caption-card').hidden = true;
			const guaranteeNote = document.getElementById('workspace-guarantee-note');
			if (guaranteeNote) guaranteeNote.hidden = true;

			const photoWrapper = document.getElementById('workspace-photo-wrapper');
			if (photoWrapper) {
				photoWrapper.hidden = false;

				const firstPhoto = data.photos && data.photos[0] ? data.photos[0] : null;
				let profileUrl = '';
				if (firstPhoto) {
					profileUrl = firstPhoto.proxy_url || firstPhoto.preview_url || firstPhoto.url;
				}
				if (!profileUrl) {
					profileUrl = data.proxy_url || data.thumbnail || '';
				}
				const downloadUrl = (firstPhoto && (firstPhoto.download_url || firstPhoto.proxy_url || firstPhoto.url)) || data.download_url || profileUrl;
				const caption = data.caption || 'Instagram Profile Picture';
				const handle = data.uploader ? '@' + String(data.uploader).replace(/^@/, '') : 'Instagram Profile';

				document.querySelector('.workspace-heading').textContent = 'Profile Picture Download';
				document.getElementById('btn-download-another').style.display = 'flex';

				const outerIcon = document.querySelector('.workspace-icon-badge');
				if (outerIcon) {
					outerIcon.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle></svg>';
					outerIcon.style.background = ''; // Clear any inline background to use CSS gradient
					outerIcon.style.color = '#1e3a8a';
				}

				let html = `
				<div class="profile-content-body">
					<div class="profile-image-left">
						<img src="${escapeAttr(profileUrl)}" alt="Profile Picture" referrerpolicy="no-referrer" />
					</div>
					<div class="profile-info-right">
						<div>
							<h3>${escapeHtml(handle)}</h3>
							<p class="profile-bio">${escapeHtml(caption)}</p>
							<p class="profile-meta">1080×1080 px &bull; HD Quality</p>
						</div>
						<div class="profile-download-wrapper">
							<a href="${escapeAttr(downloadUrl)}" class="btn-download-profile" download>
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
								Download Profile Picture
							</a>
						</div>
					</div>
				</div>
				`;
				photoWrapper.innerHTML = html;
			}
		} else if (data.media_type === 'photo') {
			if (video) {
				video.pause();
			}
			document.getElementById('workspace-video-wrapper').hidden = true;
			document.querySelector('.workspace-tabs-switcher').hidden = true;
			document.querySelector('.quality-list-header').hidden = true;
			document.getElementById('quality-items-container').hidden = true;
			if (guaranteeEl) guaranteeEl.hidden = true;
			if (igBadge) igBadge.hidden = true;
			const captionCard = document.querySelector('.workspace-caption-card');
			if (captionCard) captionCard.hidden = false;

			const photoWrapper = document.getElementById('workspace-photo-wrapper');
			if (photoWrapper) {
				photoWrapper.hidden = false;

				const isCarousel = data.is_carousel;
				const count = data.photo_count || 1;
				const titleText = tool === 'threads'
					? (isCarousel ? `Threads Photo Album (${count} Photos)` : 'Threads Photo')
					: isProfileTool
						? 'Profile Picture'
						: (isCarousel ? `Carousel Album (${count} Photos)` : 'Instagram Photo');
				document.querySelector('.workspace-heading').textContent = titleText;

				let html = '';
				if (isCarousel) {
					html += `
					<div class="photo-album-header">
						<span class="album-title">Found ${count} photos in this album</span>
						<button type="button" class="btn-download-all" id="btn-download-all-photos">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg> Download All
						</button>
					</div>`;
				}

				html += '<div class="photo-grid' + (count === 1 ? ' photo-grid--single' : '') + '">';
				if (data.photos && data.photos.length > 0) {
					data.photos.forEach(photo => {
						const slideText = isProfileTool
							? 'Full Size Picture - HD JPG'
							: (isCarousel ? `Slide ${photo.index} of ${count} - Full Quality JPG` : 'Full Quality JPG');
						const preview = photo.proxy_url || photo.preview_url || photo.url || '';
						const download = photo.download_url || photo.proxy_url || photo.url || '';
						const width = photo.width || 1080;
						const height = photo.height || 1350;
						html += `
						<div class="photo-card">
							<div class="photo-card-img">
								<img src="${escapeAttr(preview)}" alt="${escapeAttr(slideText)}" referrerpolicy="no-referrer" />
							</div>
							<div class="photo-card-footer">
								<div class="photo-info">
									<span class="photo-slide-text">${escapeHtml(slideText)}</span>
									<span class="photo-res-text">${width} × ${height} JPG</span>
								</div>
								<button type="button" class="btn-download-photo" data-url="${escapeAttr(download)}">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg> Download
								</button>
							</div>
						</div>`;
					});
				}
				html += '</div>';
				photoWrapper.innerHTML = html;

				// Attach event listeners for photo downloads
				const downloadAllBtn = document.getElementById('btn-download-all-photos');
				if (downloadAllBtn) {
					downloadAllBtn.addEventListener('click', function () {
						const buttons = photoWrapper.querySelectorAll('.btn-download-photo');
						buttons.forEach((btn, index) => {
							setTimeout(() => {
								startDownload(btn.getAttribute('data-url'));
							}, index * 500);
						});
					});
				}

				const downloadButtons = photoWrapper.querySelectorAll('.btn-download-photo');
				downloadButtons.forEach(btn => {
					btn.addEventListener('click', function () {
						startDownload(this.getAttribute('data-url'));
					});
				});
			}
		} else {
			if (video) {
				const stream = data.preview_stream || data.preview_url || '';
				video.pause();
				video.removeAttribute('src');
				video.load();
				if (data.thumbnail) {
					video.setAttribute('poster', data.thumbnail);
				}
				video.src = stream;
				video.load();
				updatePlayButton();
				updateMuteButton();
				updateProgress();
			}
			document.getElementById('workspace-video-wrapper').hidden = false;
			document.querySelector('.workspace-tabs-switcher').hidden = false;
			document.querySelector('.quality-list-header').hidden = false;
			document.getElementById('quality-items-container').hidden = false;
			if (guaranteeEl) guaranteeEl.hidden = false;
			if (igBadge) {
				igBadge.hidden = false;
			}
			const photoWrap = document.getElementById('workspace-photo-wrapper');
			if (photoWrap) {
				photoWrap.hidden = true;
			}
			const captionCardVideo = document.querySelector('.workspace-caption-card');
			if (captionCardVideo) captionCardVideo.hidden = false;
			document.querySelector('.workspace-heading').textContent = tool === 'threads' ? 'Threads Video Downloader' : 'Video downloader';
		}

		if (toolType !== 'audio' && data.media_type !== 'photo') {
			setActiveTab('both', document.querySelector('.workspace-tabs-switcher .tab-btn[data-tab="both"]'));
		}

		workspace.classList.remove('is-hidden');
		workspace.removeAttribute('hidden');
		workspace.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	function resetWorkspace() {
		result = null;
		workspace.classList.add('is-hidden');
		workspace.setAttribute('hidden', 'hidden');
		if (video) {
			video.pause();
			video.removeAttribute('src');
			video.load();
		}
		const photoWrapper = document.getElementById('workspace-photo-wrapper');
		if (photoWrapper) {
			photoWrapper.innerHTML = '';
			photoWrapper.hidden = true;
		}

		const audioWrapper = document.getElementById('workspace-audio-wrapper');
		if (audioWrapper) {
			audioWrapper.innerHTML = '';
			audioWrapper.hidden = true;
		}

		const captionCard = document.querySelector('.workspace-caption-card');
		if (captionCard) {
			captionCard.hidden = false;
		}

		const guaranteeNote = document.getElementById('workspace-guarantee-note');
		if (guaranteeNote) {
			guaranteeNote.hidden = false;
		}

		const downloadAnother = document.getElementById('btn-download-another');
		if (downloadAnother) {
			downloadAnother.style.display = 'inline-flex';
		}

		if (document.getElementById('workspace-video-wrapper')) {
			document.getElementById('workspace-video-wrapper').hidden = false;
		}
		closeMoreMenu();
		input.value = '';
		input.focus();
		window.scrollTo({ top: 0, behavior: 'smooth' });
	}

	function startDownload(url) {
		if (!url) {
			return;
		}
		const link = document.createElement('a');
		link.href = url;
		link.setAttribute('download', '');
		document.body.appendChild(link);
		link.click();
		document.body.removeChild(link);
	}

	async function copyCaption() {
		if (!result) {
			return;
		}
		const text = result.caption || '';
		if (!text) {
			return;
		}

		let copied = false;
		try {
			await navigator.clipboard.writeText(text);
			copied = true;
		} catch (err) {
			const area = document.createElement('textarea');
			area.value = text;
			area.setAttribute('readonly', '');
			area.style.position = 'fixed';
			area.style.left = '-9999px';
			document.body.appendChild(area);
			area.select();
			try {
				copied = document.execCommand('copy');
			} catch (copyErr) {
				copied = false;
			}
			document.body.removeChild(area);
		}

		if (!copied || !copyBtn) {
			return;
		}
		const originalHTML = copyBtn.innerHTML;
		copyBtn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg><span class="copy-btn-text">Copied!</span>';
		copyBtn.classList.add('is-copied');
		copyBtn.style.transform = 'scale(0.95)';
		setTimeout(() => copyBtn.style.transform = 'scale(1)', 150);

		setTimeout(function () {
			copyBtn.innerHTML = originalHTML;
			copyBtn.classList.remove('is-copied');
		}, 2000);
	}

	function defaultExtractError() {
		if (tool === 'threads') {
			return 'Unable to process this Threads link. Please check the link and try again.';
		}
		if (isProfileTool) {
			return 'Unable to load this profile picture. Please check the username and try again.';
		}
		if (isPhotoTool) {
			return 'Unable to process this photo. Please check the link and try again.';
		}
		if (tool === 'mp3') {
			return 'Unable to convert this video to MP3. Please check the link and try again.';
		}
		return 'Unable to process this Reel. Please check the link and try again.';
	}

	function resolveExtractError(response, data) {
		if (data) {
			if (data.error) {
				return data.error;
			}
			if (data.code === 'internal_server_error' || (response && response.status >= 500)) {
				return 'A server error occurred while processing this link. Please try again. If this continues on live, the latest theme files may not be deployed.';
			}
			if (data.code === 'rest_no_route') {
				return 'Download service is not available. Please refresh the page and try again.';
			}
			if (data.code === 'rest_cookie_invalid_nonce' || data.code === 'rest_forbidden') {
				return 'Your session expired. Please refresh the page and try again.';
			}
			if (data.message) {
				return data.message;
			}
		}
		if (response && response.status >= 500) {
			return 'A server error occurred while processing this link. Please try again.';
		}
		if (response && response.status === 404) {
			return 'Download service was not found. Please refresh the page and try again.';
		}
		return defaultExtractError();
	}

	async function parseResponseJson(response) {
		const text = await response.text();
		if (!text) {
			return null;
		}
		try {
			return JSON.parse(text);
		} catch (err) {
			return null;
		}
	}

	async function requestExtract(payload) {
		const restEndpoint = config.restUrl || '/index.php/wp-json/savestory/v1/extract';
		let response = await fetch(restEndpoint, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': config.nonce || '',
			},
			credentials: 'same-origin',
			body: JSON.stringify(payload),
		});
		let data = await parseResponseJson(response);

		// 429 = server rate limited — no point trying AJAX fallback (same block)
		if (response && response.status === 429) {
			return {
				response: response,
				data: { success: false, error: 'Server is busy. Please wait a moment and try again.' },
			};
		}

		const restFailed = !data || data.success !== true;
		const shouldFallbackAjax = restFailed && config.ajaxUrl && (
			!data
			|| data.code === 'rest_no_route'
			|| data.code === 'internal_server_error'
			|| (response && !response.ok && !(data && data.error))
		);

		if (shouldFallbackAjax) {
			const formData = new FormData();
			formData.append('action', 'savestory_extract');
			formData.append('nonce', config.ajaxNonce || '');
			formData.append('url', payload.url);
			formData.append('tool', payload.tool || '');
			const ajaxResponse = await fetch(config.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData,
			});
			const ajaxData = await parseResponseJson(ajaxResponse);
			if (ajaxData && (ajaxData.success || ajaxData.error)) {
				return { response: ajaxResponse, data: ajaxData };
			}
		}

		return { response: response, data: data };
	}

	async function handleSubmit(event) {
		event.preventDefault();
		const value = input.value.trim().replace(/[\s,.;]+$/g, '');
		if (!value) {
			input.focus();
			showMessage(
				tool === 'threads'
					? 'Please paste a valid Threads URL.'
					: isProfileTool
						? 'Please enter an Instagram username or profile link.'
						: isPhotoTool
							? 'Please paste a public Instagram photo URL.'
							: 'Please paste a public Instagram video URL.',
				'error'
			);
			return;
		}
		if (!isValidInstagramUrl(value)) {
			showMessage(
				tool === 'threads'
					? 'Please enter a valid Threads URL.'
					: isProfileTool
						? 'Invalid input. Please enter a valid Instagram username or profile link.'
						: isPhotoTool
							? 'Please enter a valid public Instagram photo URL.'
							: 'Please enter a valid public Instagram Reel or video URL.',
				'error'
			);
			input.focus();
			return;
		}

		showMessage('');
		if (submitBtn) {
			if (!submitBtn.classList.contains('is-loading')) {
				submitDefaultHtml = submitBtn.innerHTML;
			}
			submitBtn.disabled = true;
			submitBtn.classList.add('is-loading');
			submitBtn.innerHTML = '<span class="hero-btn-spinner" aria-hidden="true"></span><span>Processing...</span>';
		}

		workspace.classList.add('is-hidden');
		workspace.setAttribute('hidden', 'hidden');
		result = null;

		const cleaned = String(value || '').trim().replace(/^@+/, '').replace(/[\s,.;]+$/g, '');
		const payload = {
			url: isProfileTool ? cleaned : cleaned,
			tool: tool || '',
		};

		try {
			const { response, data } = await requestExtract(payload);
			if (!data || !data.success) {
				showMessage(resolveExtractError(response, data), 'error');
				return;
			}
			if (tool === 'threads' && data.photos && data.photos.length > 1) {
				data.media_type = 'photo';
			}
			if (tool === 'threads' && data.media_type !== 'photo' && data.photos && data.photos.length && !(data.preview_stream || data.preview_url || (data.both_qualities && data.both_qualities.length))) {
				data.media_type = 'photo';
			}
			if ((isPhotoTool || isProfileTool) && data.media_type !== 'photo') {
				if (!data.photos || !data.photos.length) {
					showMessage(
						isProfileTool
							? 'Unable to find a profile picture for this username.'
							: 'This link is not a photo post. Please paste a public Instagram photo URL.',
						'error'
					);
					return;
				}
				data.media_type = 'photo';
			}

			showMessage('');
			populateResult(data);
			if (window.bfTrackSuccess) {
				const opId = data.shortcode ? ('extract_' + data.shortcode) : ('url_' + cleaned);
				window.bfTrackSuccess(tool || 'instagram-reel-downloader', opId);
			}
		} catch (err) {
			showMessage(defaultExtractError(), 'error');
		} finally {
			if (submitBtn) {
				submitBtn.disabled = false;
				submitBtn.classList.remove('is-loading');
				if (submitDefaultHtml) {
					submitBtn.innerHTML = submitDefaultHtml;
				}
			}
		}
	}

	form.addEventListener('submit', handleSubmit);

	if (anotherBtn) {
		anotherBtn.addEventListener('click', function () {
			resetWorkspace();
		});
	}

	if (copyBtn) {
		copyBtn.addEventListener('click', function (event) {
			event.preventDefault();
			copyCaption();
		});
	}

	tabButtons.forEach(function (btn) {
		btn.addEventListener('click', function () {
			setActiveTab(btn.getAttribute('data-tab') || 'both', btn);
		});
	});

	if (playBtn && video) {
		playBtn.addEventListener('click', function () {
			if (video.paused) {
				video.play();
			} else {
				video.pause();
			}
		});
		video.addEventListener('click', function () {
			if (video.paused) {
				video.play();
			} else {
				video.pause();
			}
		});
		video.addEventListener('play', function () {
			updatePlayButton();
			if (igBadge) {
				igBadge.hidden = true;
			}
		});
		video.addEventListener('pause', updatePlayButton);
		video.addEventListener('timeupdate', updateProgress);
		video.addEventListener('loadedmetadata', updateProgress);
		video.addEventListener('ended', updatePlayButton);
	}

	if (muteBtn && video) {
		muteBtn.addEventListener('click', function () {
			video.muted = !video.muted;
			updateMuteButton();
		});
	}

	if (fullBtn && videoWrapper) {
		fullBtn.addEventListener('click', function () {
			const node = videoWrapper;
			if (!document.fullscreenElement) {
				if (node.requestFullscreen) {
					node.requestFullscreen();
				} else if (node.webkitRequestFullscreen) {
					node.webkitRequestFullscreen();
				}
			} else if (document.exitFullscreen) {
				document.exitFullscreen();
			}
		});
	}

	if (progressTrack && video) {
		progressTrack.addEventListener('click', function (event) {
			const rect = progressTrack.getBoundingClientRect();
			const ratio = rect.width ? (event.clientX - rect.left) / rect.width : 0;
			if (video.duration) {
				video.currentTime = Math.max(0, Math.min(1, ratio)) * video.duration;
			}
		});
	}

	if (moreBtn && moreMenu) {
		moreBtn.addEventListener('click', function (event) {
			event.stopPropagation();
			const open = moreMenu.classList.toggle('is-open');
			moreBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('click', function (event) {
			if (!moreMenu.contains(event.target) && event.target !== moreBtn) {
				closeMoreMenu();
			}
		});
	}

	if (menuDownload) {
		menuDownload.addEventListener('click', function () {
			closeMoreMenu();
			const items = (result && result.both_qualities) || [];
			if (items[0] && items[0].download_url) {
				startDownload(items[0].download_url);
			}
		});
	}

	updatePlayButton();
	updateMuteButton();
	updateProgress();
})();
