/**
 * File navigation.js.
 *
 * Handles toggling the navigation menu for small screens and enables click & hover
 * navigation support for dropdown menus with active state management.
 */
( function() {
	function getDirectLink( element ) {
		if ( ! element ) {
			return null;
		}
		try {
			return element.querySelector( ':scope > a' );
		} catch ( e ) {
			for ( let i = 0; i < element.children.length; i++ ) {
				if ( element.children[ i ].tagName === 'A' ) {
					return element.children[ i ];
				}
			}
			return element.querySelector( 'a' );
		}
	}

	const siteNavigation = document.getElementById( 'site-navigation' );

	// Return early if the navigation doesn't exist.
	if ( ! siteNavigation ) {
		return;
	}

	const button = siteNavigation.getElementsByTagName( 'button' )[ 0 ];
	const menu = siteNavigation.getElementsByTagName( 'ul' )[ 0 ];

	// Hide menu toggle button if menu is empty and return early.
	if ( 'undefined' === typeof menu ) {
		if ( button ) {
			button.style.display = 'none';
		}
		return;
	}

	if ( ! menu.classList.contains( 'nav-menu' ) ) {
		menu.classList.add( 'nav-menu' );
	}

	var mobileDrawerController = null;

	// Toggle mobile menu drawer
	if ( button ) {
		button.addEventListener( 'click', function( event ) {
			if ( window.innerWidth <= 600 && mobileDrawerController ) {
				event.preventDefault();
				event.stopPropagation();
				if ( mobileDrawerController.isOpen() ) {
					mobileDrawerController.close();
				} else {
					mobileDrawerController.open();
				}
				return;
			}

			siteNavigation.classList.toggle( 'toggled' );

			if ( button.getAttribute( 'aria-expanded' ) === 'true' ) {
				button.setAttribute( 'aria-expanded', 'false' );
			} else {
				button.setAttribute( 'aria-expanded', 'true' );
			}
		} );
	}

	// Get all menu items with dropdown children
	const itemsWithChildren = siteNavigation.querySelectorAll( '.menu-item-has-children, .page_item_has_children' );

	function closeAllDropdowns( exceptItem ) {
		itemsWithChildren.forEach( function( item ) {
			if ( item !== exceptItem ) {
				item.classList.remove( 'is-active', 'focus' );
				const link = getDirectLink( item );
				if ( link ) {
					link.setAttribute( 'aria-expanded', 'false' );
				}
			}
		} );
	}

	// Setup click toggle on menu items with children
	itemsWithChildren.forEach( function( item ) {
		const toggleLink = getDirectLink( item );
		if ( ! toggleLink ) {
			return;
		}

		toggleLink.setAttribute( 'aria-haspopup', 'true' );
		toggleLink.setAttribute( 'aria-expanded', 'false' );

		// Click to toggle active state on desktop and mobile
		toggleLink.addEventListener( 'click', function( event ) {
			event.preventDefault();
			event.stopPropagation();

			const isCurrentlyActive = item.classList.contains( 'is-active' );

			// Close any other open dropdowns first
			closeAllDropdowns( item );

			// Toggle current item
			if ( isCurrentlyActive ) {
				item.classList.remove( 'is-active', 'focus' );
				toggleLink.setAttribute( 'aria-expanded', 'false' );
			} else {
				item.classList.add( 'is-active', 'focus' );
				toggleLink.setAttribute( 'aria-expanded', 'true' );
			}
		} );
	} );

	// Close dropdowns and mobile menu when clicking outside
	document.addEventListener( 'click', function( event ) {
		const drawerEl = document.querySelector( '.mobile-nav-drawer' );
		if ( drawerEl && drawerEl.contains( event.target ) ) {
			return;
		}

		if ( ! siteNavigation.contains( event.target ) ) {
			siteNavigation.classList.remove( 'toggled' );
			if ( button ) {
				button.setAttribute( 'aria-expanded', 'false' );
			}
			closeAllDropdowns( null );
		}
	} );

	// Close dropdowns on Escape key press
	document.addEventListener( 'keydown', function( event ) {
		if ( event.key === 'Escape' || event.keyCode === 27 ) {
			closeAllDropdowns( null );
		}
	} );

	// Submenu links: clicking a dropdown item closes the dropdown menu
	const subMenuLinks = siteNavigation.querySelectorAll( 'ul.sub-menu a, ul ul a' );
	subMenuLinks.forEach( function( subLink ) {
		subLink.addEventListener( 'click', function() {
			closeAllDropdowns( null );
		} );
	} );

	const toolCategories = [
		{ id: 'downloaders', label: 'Downloaders' },
		{ id: 'calculators-analyzers', label: 'Calculators & Analyzers' },
		{ id: 'generators-ideation', label: 'Generators & Ideation' },
		{ id: 'mockups-design', label: 'Mockups & Design' },
		{ id: 'reels-media-tools', label: 'Reels & Media Tools' },
		{ id: 'text-link-tools', label: 'Text & Link Tools' }
	];
	const toolDetails = {
		'instagram-reel-downloader': { category: 'downloaders', title: 'Reels Downloader', description: 'Save reels in HD', badge: 'Popular', icon: 'reel' },
		'instagram-video-downloader': { category: 'downloaders', title: 'Video Downloader', description: 'Download public videos', icon: 'download' },
		'instagram-photo-downloader': { category: 'downloaders', title: 'Photo Downloader', description: 'Save full-size photos', icon: 'image' },
		'instagram-to-mp3-converter': { category: 'downloaders', title: 'MP3 Converter', description: 'Extract audio from video', icon: 'music' },
		'instagram-unfollowers-tracker': { category: 'downloaders', title: 'Unfollowers Tracker', description: 'See follower changes', icon: 'users' },
		'instagram-comment-to-dm-calculator': { category: 'calculators-analyzers', title: 'Comment-to-DM Calculator', description: 'Project DMs, leads, and monthly value', icon: 'message' },
		'instagram-ai-agent-roi-calculator': { category: 'calculators-analyzers', title: 'AI Agent ROI Calculator', description: 'Calculate AI agent ROI', badge: 'Exclusive', icon: 'sparkles' },
		'instagram-engagement-rate-calculator': { category: 'calculators-analyzers', title: 'Engagement Rate Calculator', description: 'Check your engagement rate', icon: 'activity' },
		'instagram-money-calculator': { category: 'calculators-analyzers', title: 'Money Calculator', description: 'Estimate sponsored and affiliate income', icon: 'dollar' },
		'instagram-influencer-pricing-calculator': { category: 'calculators-analyzers', title: 'Influencer Pricing Calculator', description: 'Price posts, Reels, Stories, and extras', icon: 'tag' },
		'instagram-emv-calculator': { category: 'calculators-analyzers', title: 'EMV Calculator', description: 'Earned media value for campaigns', icon: 'chart' },
		'instagram-follower-ratio-calculator': { category: 'calculators-analyzers', title: 'Follower Ratio Calculator', description: 'Followers vs following credibility check', icon: 'users' },
		'instagram-likes-to-followers-calculator': { category: 'calculators-analyzers', title: 'Likes-to-Followers Calculator', description: 'Like rate vs audience size', icon: 'heart' },
		'instagram-reel-post-analyzer': { category: 'calculators-analyzers', title: 'Reel & Post Analyzer', description: 'Virality score from Insights metrics', icon: 'reel' },
		'instagram-account-audit': { category: 'calculators-analyzers', title: 'Instagram Account Audit', description: 'Score profile, content, and growth', badge: 'Exclusive', icon: 'clipboard' },
		'instagram-follower-milestone-tracker': { category: 'calculators-analyzers', title: 'Follower Milestone Tracker', description: 'Log growth and project the next milestone', icon: 'flag' },
		'instagram-metrics-knowledge-quiz': { category: 'calculators-analyzers', title: 'Metrics Knowledge Quiz', description: '12 questions on Instagram analytics', icon: 'help' },
		'instagram-ai-caption-generator': { category: 'generators-ideation', title: 'AI Caption Generator', description: 'Caption options with tone, emojis, and CTAs', badge: 'Featured', icon: 'type' },
		'instagram-hook-generator': { category: 'generators-ideation', title: 'Hook Generator', description: '10 first lines for Reels and posts', icon: 'zap' },
		'instagram-content-ideas-generator': { category: 'generators-ideation', title: 'Content Ideas Generator', description: 'Niche ideas by format and goal', icon: 'lightbulb' },
		'instagram-growth-tips-generator': { category: 'generators-ideation', title: 'Growth Tips Generator', description: 'Ranked tips for size and struggle', icon: 'trend' },
		'instagram-hashtag-generator': { category: 'generators-ideation', title: 'Hashtag Generator', description: 'Balanced massive-to-micro tag sets', icon: 'hash' },
		'instagram-trending-hashtags': { category: 'generators-ideation', title: 'Trending Hashtags', description: 'Curated library by niche and reach tier', icon: 'hash' },
		'instagram-ai-prompt-vault': { category: 'generators-ideation', title: 'AI Prompt Vault', description: 'Copy-ready prompts for ChatGPT and Claude', icon: 'terminal' },
		'instagram-fake-post-generator': { category: 'mockups-design', title: 'Fake Post Generator', description: 'Realistic feed mockup as a PNG', badge: 'New', icon: 'layout' },
		'instagram-fake-profile-generator': { category: 'mockups-design', title: 'Fake Profile Generator', description: 'Full profile mockup with grid and highlights', badge: 'New', icon: 'user' },
		'instagram-post-mockup-desktop': { category: 'mockups-design', title: 'Desktop Post Mockup', description: 'Lightbox mockup with caption and comments', badge: 'New', icon: 'layout' },
		'instagram-comment-sticker-generator': { category: 'mockups-design', title: 'Comment Sticker Generator', description: 'Comment bubbles as a transparent PNG', badge: 'New', icon: 'message' },
		'instagram-screenshot-background': { category: 'mockups-design', title: 'Screenshot Background', description: 'Gradient frames for screenshots', badge: 'New', icon: 'image' },
		'instagram-media-kit-generator': { category: 'mockups-design', title: 'Media Kit Generator', description: 'Premium one-page kit as PNG or PDF', badge: 'New', icon: 'clipboard' },
		'instagram-grid-maker': { category: 'mockups-design', title: 'Grid Maker', description: 'Split an image into a profile grid ZIP', badge: 'New', icon: 'layout' },
		'instagram-feed-planner': { category: 'mockups-design', title: 'Feed Planner', description: 'Arrange posts and export a grid PNG', badge: 'New', icon: 'layout' },
		'instagram-carousel-maker': { category: 'mockups-design', title: 'Carousel Maker', description: 'Write swipe slides and export PNGs', badge: 'New', icon: 'layout' },
		'instagram-post-preview': { category: 'mockups-design', title: 'Post Preview', description: 'Mobile, desktop, and grid preview', badge: 'New', icon: 'image' },
		'instagram-image-compressor': { category: 'reels-media-tools', title: 'Image Compressor', description: 'Compress images without quality loss', badge: 'New', icon: 'image' },
		'instagram-reel-safe-zone-checker': { category: 'reels-media-tools', title: 'Reel Safe Zone Checker', description: 'Check overlays, safe zones & margins', badge: 'New', icon: 'eye' },
		'instagram-reels-cutter': { category: 'reels-media-tools', title: 'Reels Cutter', description: 'Trim & cut videos with precision', badge: 'New', icon: 'scissors' },
		'reels-looper': { category: 'reels-media-tools', title: 'Reels Looper', description: 'Create seamless repeating video loops', badge: 'New', icon: 'repeat' },
		'reels-speed-changer': { category: 'reels-media-tools', title: 'Reels Speed Changer', description: 'Speed up or slow down video clips', badge: 'New', icon: 'zap' },
		'reels-resizer': { category: 'reels-media-tools', title: 'Reels Resizer', description: 'Resize & fit video to 9:16, 1:1, 4:5', badge: 'New', icon: 'layout' },
		'instagram-dm-link-generator': { category: 'text-link-tools', title: 'IG DM Link Generator', description: 'Click-to-DM ig.me links', badge: 'New', icon: 'message' },
		'instagram-whatsapp-link-generator': { category: 'text-link-tools', title: 'WhatsApp Link Generator', description: 'wa.me chat links with a message', badge: 'New', icon: 'message' },
		'instagram-fb-messenger-link': { category: 'text-link-tools', title: 'Facebook Messenger Link', description: 'Direct m.me chat links', badge: 'New', icon: 'message' },
		'instagram-open-in-app-link': { category: 'text-link-tools', title: 'Open in App Link', description: 'Open Instagram in the native app', badge: 'New', icon: 'link' },
		'instagram-font-generator': { category: 'text-link-tools', title: 'Instagram Font Generator', description: 'Unicode fonts for bios and captions', badge: 'New', icon: 'type' },
		'instagram-bold-italic-text': { category: 'text-link-tools', title: 'Bold & Italic Text', description: 'Bold and italic Unicode with preview', badge: 'New', icon: 'type' },
		'instagram-line-breaker': { category: 'text-link-tools', title: 'Line Breaker', description: 'Line breaks that survive posting', badge: 'New', icon: 'type' },
		'instagram-caption-formatter': { category: 'text-link-tools', title: 'Caption Formatter', description: 'Spacing, bullets, and hook check', badge: 'New', icon: 'type' },
		'instagram-carousel-text-splitter': { category: 'text-link-tools', title: 'Instagram Carousel Text Splitter', description: 'Split text into carousel slides', badge: 'New', icon: 'layout' },
		'instagram-profile-picture-viewer': { category: 'downloaders', title: 'Profile Picture Viewer', description: 'View profile pictures', icon: 'user' },
		'threads-video-image-downloader': { category: 'downloaders', title: 'Threads Downloader', description: 'Save Threads media', badge: 'Popular', icon: 'message' }
	};

	function pathSlug( pathname ) {
		const parts = String( pathname || '' ).split( '/' ).filter( function( part ) {
			return part && 'index.php' !== part;
		} );
		return ( parts.pop() || '' ).toLowerCase();
	}

	function hrefSlug( href ) {
		try {
			return pathSlug( new URL( href, window.location.href ).pathname );
		} catch ( e ) {
			return '';
		}
	}

	function isCurrentHref( href ) {
		const pageSlug = pathSlug( window.location.pathname );
		const linkSlug = hrefSlug( href );
		return Boolean( pageSlug && linkSlug && pageSlug === linkSlug );
	}

	const currentPageSlug = pathSlug( window.location.pathname );
	const currentToolMeta = toolDetails[ currentPageSlug ] || null;

	const toolMenuItem = Array.from( itemsWithChildren ).find( function( item ) {
		const directLink = getDirectLink( item );
		return directLink && directLink.textContent.trim().toLowerCase() === 'tool';
	} );

	if ( toolMenuItem ) {
		const subMenu = toolMenuItem.querySelector( ':scope > ul.sub-menu' );
		let sourceLinks = subMenu ? Array.from( subMenu.children ).map( getDirectLink ).filter( Boolean ) : [];

		if ( subMenu && sourceLinks.length ) {
			const knownUrls = ( window.savestoryNav && savestoryNav.toolUrls ) ? savestoryNav.toolUrls : {};
			function toolPermalink( slug, baseHref ) {
				if ( knownUrls[ slug ] ) {
					return knownUrls[ slug ];
				}
				const url = new URL( baseHref, window.location.href );
				url.pathname = url.pathname.replace( /[^/]+\/?$/, '' ) + slug.replace( /\/?$/, '' ) + '/';
				url.search = '';
				url.hash = '';
				return url.href;
			}
			sourceLinks = sourceLinks.map( function( sourceLink ) {
				try {
					const slug = new URL( sourceLink.href, window.location.href ).pathname.replace( /\/+$/, '' ).split( '/' ).pop();
					if ( knownUrls[ slug ] ) {
						return { href: knownUrls[ slug ], textContent: sourceLink.textContent };
					}
				} catch ( e ) {
					return sourceLink;
				}
				return sourceLink;
			} );

			const calculatorUrl = toolPermalink( 'instagram-comment-to-dm-calculator', sourceLinks[ 0 ].href );
			sourceLinks.push( {
				href: calculatorUrl,
				textContent: 'Comment-to-DM Calculator'
			} );

			const aiRoiUrl = toolPermalink( 'instagram-ai-agent-roi-calculator', sourceLinks[ 0 ].href );
			sourceLinks.push( {
				href: aiRoiUrl,
				textContent: 'AI Agent ROI Calculator'
			} );

			const engRateUrl = toolPermalink( 'instagram-engagement-rate-calculator', sourceLinks[ 0 ].href );
			sourceLinks.push( {
				href: engRateUrl,
				textContent: 'Engagement Rate Calculator'
			} );

			[
				[ 'instagram-money-calculator', 'Money Calculator' ],
				[ 'instagram-influencer-pricing-calculator', 'Influencer Pricing Calculator' ],
				[ 'instagram-emv-calculator', 'EMV Calculator' ],
				[ 'instagram-follower-ratio-calculator', 'Follower Ratio Calculator' ],
				[ 'instagram-likes-to-followers-calculator', 'Likes-to-Followers Calculator' ],
				[ 'instagram-reel-post-analyzer', 'Reel & Post Analyzer' ],
				[ 'instagram-account-audit', 'Instagram Account Audit' ],
				[ 'instagram-follower-milestone-tracker', 'Follower Milestone Tracker' ],
				[ 'instagram-metrics-knowledge-quiz', 'Metrics Knowledge Quiz' ],
				[ 'instagram-ai-caption-generator', 'AI Caption Generator' ],
				[ 'instagram-hook-generator', 'Hook Generator' ],
				[ 'instagram-content-ideas-generator', 'Content Ideas Generator' ],
				[ 'instagram-growth-tips-generator', 'Growth Tips Generator' ],
				[ 'instagram-hashtag-generator', 'Hashtag Generator' ],
				[ 'instagram-trending-hashtags', 'Trending Hashtags' ],
				[ 'instagram-ai-prompt-vault', 'AI Prompt Vault' ],
				[ 'instagram-fake-post-generator', 'Fake Post Generator' ],
				[ 'instagram-fake-profile-generator', 'Fake Profile Generator' ],
				[ 'instagram-post-mockup-desktop', 'Desktop Post Mockup' ],
				[ 'instagram-comment-sticker-generator', 'Comment Sticker Generator' ],
				[ 'instagram-screenshot-background', 'Screenshot Background' ],
				[ 'instagram-media-kit-generator', 'Media Kit Generator' ],
				[ 'instagram-grid-maker', 'Grid Maker' ],
				[ 'instagram-feed-planner', 'Feed Planner' ],
				[ 'instagram-carousel-maker', 'Carousel Maker' ],
				[ 'instagram-post-preview', 'Post Preview' ],
				[ 'instagram-image-compressor', 'Instagram Image Compressor' ],
				[ 'instagram-reel-safe-zone-checker', 'Reel Safe Zone Checker' ],
				[ 'instagram-reels-cutter', 'Instagram Reels Cutter' ],
				[ 'reels-looper', 'Reels Looper' ],
				[ 'reels-speed-changer', 'Reels Speed Changer' ],
				[ 'reels-resizer', 'Reels Resizer' ],
				[ 'instagram-dm-link-generator', 'IG DM Link Generator' ],
				[ 'instagram-whatsapp-link-generator', 'WhatsApp Link Generator' ],
				[ 'instagram-fb-messenger-link', 'Facebook Messenger Link' ],
				[ 'instagram-open-in-app-link', 'Open in App Link' ],
				[ 'instagram-font-generator', 'Instagram Font Generator' ],
				[ 'instagram-bold-italic-text', 'Bold & Italic Text' ],
				[ 'instagram-line-breaker', 'Line Breaker' ],
				[ 'instagram-caption-formatter', 'Caption Formatter' ],
				[ 'instagram-carousel-text-splitter', 'Instagram Carousel Text Splitter' ]
			].forEach( function( tool ) {
				sourceLinks.push( {
					href: toolPermalink( tool[ 0 ], sourceLinks[ 0 ].href ),
					textContent: tool[ 1 ]
				} );
			} );

			const panel = document.createElement( 'div' );
			panel.className = 'tools-mega-panel';
			panel.id = 'tools-directory-panel';
			panel.setAttribute( 'aria-label', 'Browse tools' );

			const toolbar = document.createElement( 'div' );
			toolbar.className = 'tools-directory-toolbar';
			const searchLabel = document.createElement( 'label' );
			searchLabel.className = 'tools-directory-search';
			const searchText = document.createElement( 'span' );
			searchText.className = 'screen-reader-text';
			searchText.textContent = 'Search tools';
			const searchInput = document.createElement( 'input' );
			searchInput.type = 'search';
			searchInput.placeholder = 'Search 50+ tools, e.g. reel, mp3, profile';
			searchInput.setAttribute( 'autocomplete', 'off' );
			const escHint = document.createElement( 'kbd' );
			escHint.className = 'tools-directory-esc';
			escHint.textContent = 'Esc';
			searchLabel.append( searchText, searchInput, escHint );

			const allToolsButton = document.createElement( 'a' );
			allToolsButton.className = 'tools-directory-all';
			allToolsButton.href = ( window.savestoryNav && savestoryNav.toolsUrl ) ? savestoryNav.toolsUrl : '/tools/';
			allToolsButton.innerHTML = '<span class="tools-directory-all-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span><span>All tools</span><span aria-hidden="true">&#8594;</span>';
			toolbar.append( searchLabel, allToolsButton );

			const panelBody = document.createElement( 'div' );
			panelBody.className = 'tools-directory-body';
			const categoryNav = document.createElement( 'nav' );
			categoryNav.className = 'tools-directory-categories';
			categoryNav.setAttribute( 'aria-label', 'Tool categories' );
			const results = document.createElement( 'section' );
			results.className = 'tools-directory-results';
			const resultsHeading = document.createElement( 'h2' );
			resultsHeading.className = 'tools-directory-heading';
			const resultsList = document.createElement( 'ul' );
			resultsList.className = 'tools-directory-links';
			const noResults = document.createElement( 'p' );
			noResults.className = 'tools-directory-empty';
			noResults.textContent = 'No tools match your search.';
			noResults.hidden = true;
			results.append( resultsHeading, resultsList, noResults );
			panelBody.append( categoryNav, results );
			panel.append( toolbar, panelBody );
			subMenu.insertAdjacentElement( 'afterend', panel );
			toolMenuItem.classList.add( 'tools-directory-enhanced' );
			if ( currentToolMeta ) {
				toolMenuItem.classList.add( 'current-menu-ancestor', 'current-menu-parent' );
			}
			toolMenuItem.querySelector( ':scope > a' ).setAttribute( 'aria-controls', panel.id );
			subMenu.setAttribute( 'aria-hidden', 'true' );

			const toolCards = sourceLinks.map( function( sourceLink, index ) {
				const url = new URL( sourceLink.href, window.location.href );
				const slug = pathSlug( url.pathname );
				const details = toolDetails[ slug ] || { category: 'downloaders', description: 'Explore this tool', icon: 'sparkles' };
				const item = document.createElement( 'li' );
				item.className = 'tools-directory-item';
				item.dataset.category = details.category;
				item.dataset.title = ( details.title || sourceLink.textContent.replace( /\s+/g, ' ' ).trim() ).toLowerCase();
				item.dataset.search = ( item.dataset.title + ' ' + slug.replace( /-/g, ' ' ) + ' ' + details.description ).toLowerCase();

				const link = document.createElement( 'a' );
				link.className = 'tools-directory-link';
				link.href = sourceLink.href;
				link.dataset.toolIcon = details.icon || 'sparkles';
				if ( isCurrentHref( sourceLink.href ) ) {
					link.setAttribute( 'aria-current', 'page' );
				}
				const icon = document.createElement( 'span' );
				icon.className = 'tools-directory-icon';
				icon.setAttribute( 'aria-hidden', 'true' );
				const copy = document.createElement( 'span' );
				copy.className = 'tools-directory-copy';
				const title = document.createElement( 'span' );
				title.className = 'tools-directory-name';
				title.textContent = details.title || sourceLink.textContent.replace( /\s+/g, ' ' ).trim();
				if ( details.badge ) {
					const badge = document.createElement( 'span' );
					badge.className = 'tools-directory-badge is-' + details.badge.toLowerCase();
					badge.textContent = details.badge;
					title.appendChild( badge );
				}
				const description = document.createElement( 'span' );
				description.className = 'tools-directory-description';
				description.textContent = details.description;
				copy.append( title, description );
				link.append( icon, copy );
				item.appendChild( link );
				resultsList.appendChild( item );
				return item;
			} );

			const categoryButtons = [];
			toolCategories.forEach( function( category ) {
				const categoryCount = toolCards.filter( function( card ) {
					return card.dataset.category === category.id;
				} ).length;
				const categoryButton = document.createElement( 'button' );
				categoryButton.className = 'tools-directory-category';
				categoryButton.type = 'button';
				categoryButton.dataset.category = category.id;
				categoryButton.setAttribute( 'aria-pressed', 'false' );
				const categoryName = document.createElement( 'span' );
				categoryName.textContent = category.label;
				const count = document.createElement( 'span' );
				count.className = 'tools-directory-count';
				count.textContent = String( categoryCount );
				categoryButton.append( categoryName, count );
				categoryNav.appendChild( categoryButton );
				categoryButtons.push( categoryButton );
			} );

			const currentToolCard = toolCards.find( function( card ) {
				return card.querySelector( '[aria-current="page"]' );
			} );
			let activeCategory = currentToolCard
				? currentToolCard.dataset.category
				: categoryButtons.length ? categoryButtons[ 0 ].dataset.category : 'all';
			function escapeRegExp( value ) {
				return value.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
			}
			function toolMatchesQuery( card, query ) {
				if ( ! query ) {
					return true;
				}
				const tokens = query.split( /\s+/ ).filter( Boolean );
				const title = card.dataset.title || '';
				const haystack = card.dataset.search || '';
				return tokens.every( function( token ) {
					const startsWithWord = new RegExp( '(^|[^a-z0-9])' + escapeRegExp( token ) );
					if ( startsWithWord.test( title ) ) {
						return true;
					}
					return token.length >= 3 && startsWithWord.test( haystack );
				} );
			}
			function renderToolDirectory() {
				const query = searchInput.value.trim().toLowerCase();
				let visibleCount = 0;
				toolCards.forEach( function( card ) {
					const categoryMatches = 'all' === activeCategory || Boolean( query ) || card.dataset.category === activeCategory;
					const isVisible = categoryMatches && toolMatchesQuery( card, query );
					card.hidden = ! isVisible;
					if ( isVisible ) {
						visibleCount++;
					}
				} );
				categoryButtons.forEach( function( categoryButton ) {
					categoryButton.setAttribute( 'aria-pressed', String( ! query && categoryButton.dataset.category === activeCategory ) );
				} );
				resultsHeading.textContent = query ? 'Search results' : 'all' === activeCategory ? 'All tools' : toolCategories.find( function( category ) {
					return category.id === activeCategory;
				} ).label;
				noResults.textContent = query
					? 'No tools match your search.'
					: ( 'mockups-design' === activeCategory
						? 'Mockups & design tools are coming soon.'
						: 'No tools in this category yet.' );
				noResults.hidden = visibleCount > 0;
			}

			categoryButtons.forEach( function( categoryButton ) {
				categoryButton.addEventListener( 'click', function() {
					activeCategory = categoryButton.dataset.category;
					searchInput.value = '';
					renderToolDirectory();
				} );
			} );
			searchInput.addEventListener( 'input', function() {
				if ( searchInput.value.trim() ) {
					activeCategory = 'all';
				}
				renderToolDirectory();
			} );
			renderToolDirectory();

			function initMobileNavDrawer() {
				const existingDrawer = document.getElementById( 'mobile-nav-drawer' );
				if ( existingDrawer ) {
					existingDrawer.remove();
				}

				const drawer = document.createElement( 'div' );
				drawer.id = 'mobile-nav-drawer';
				drawer.className = 'mobile-nav-drawer';
				drawer.setAttribute( 'role', 'dialog' );
				drawer.setAttribute( 'aria-modal', 'true' );
				drawer.setAttribute( 'aria-label', 'Mobile Navigation' );
				drawer.setAttribute( 'aria-hidden', 'true' );

				const backdrop = document.createElement( 'div' );
				backdrop.className = 'mobile-nav-backdrop';

				const sheet = document.createElement( 'div' );
				sheet.className = 'mobile-nav-sheet';

				// 1. Header: Close Button on Right (Logo removed per user request)
				const header = document.createElement( 'div' );
				header.className = 'mobile-nav-header';

				const closeBtn = document.createElement( 'button' );
				closeBtn.type = 'button';
				closeBtn.className = 'mobile-nav-close';
				closeBtn.setAttribute( 'aria-label', 'Close navigation' );
				closeBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';

				header.appendChild( closeBtn );

				// 2. Body
				const body = document.createElement( 'div' );
				body.className = 'mobile-nav-body';

				// Tools Section
				const toolsSection = document.createElement( 'div' );
				toolsSection.className = 'mobile-nav-tools-section is-open' + ( currentToolMeta ? ' is-current' : '' );

				const toolsHeader = document.createElement( 'button' );
				toolsHeader.type = 'button';
				toolsHeader.className = 'mobile-nav-tools-header';
				toolsHeader.setAttribute( 'aria-expanded', 'true' );
				toolsHeader.innerHTML = '<span class="mobile-nav-tools-badge-icon" aria-hidden="true">' +
					'<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>' +
					'</span>' +
					'<span class="mobile-nav-tools-title">Tools</span>' +
					'<span class="mobile-nav-chevron" aria-hidden="true">' +
					'<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>' +
					'</span>';

				toolsHeader.addEventListener( 'click', function() {
					const isOpen = toolsSection.classList.toggle( 'is-open' );
					toolsHeader.setAttribute( 'aria-expanded', String( isOpen ) );
				} );

				const tree = document.createElement( 'div' );
				tree.className = 'mobile-nav-tree';

				const categorySVGs = {
					'downloaders': '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
					'calculators-analyzers': '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>',
					'generators-ideation': '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
					'mockups-design': '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>',
					'reels-media-tools': '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>',
					'text-link-tools': '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>'
				};

				const catGroupElements = [];

				toolCategories.forEach( function( cat ) {
					const catTools = sourceLinks.filter( function( sLink ) {
						const slug = hrefSlug( sLink.href );
						const d = toolDetails[ slug ] || { category: 'downloaders' };
						return d.category === cat.id;
					} );

					const catGroup = document.createElement( 'div' );
					catGroup.className = 'mobile-nav-cat-group';
					catGroup.dataset.catId = cat.id;

					const catBtn = document.createElement( 'button' );
					catBtn.type = 'button';
					catBtn.className = 'mobile-nav-cat-btn';
					catBtn.setAttribute( 'aria-expanded', 'false' );

					const catIcon = document.createElement( 'span' );
					catIcon.className = 'mobile-nav-cat-icon';
					catIcon.innerHTML = categorySVGs[ cat.id ] || categorySVGs['downloaders'];

					const catName = document.createElement( 'span' );
					catName.className = 'mobile-nav-cat-name';
					catName.textContent = cat.label;

					const catCount = document.createElement( 'span' );
					catCount.className = 'mobile-nav-cat-count';
					catCount.textContent = String( catTools.length );

					const catChevron = document.createElement( 'span' );
					catChevron.className = 'mobile-nav-cat-chevron';
					catChevron.innerHTML = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>';

					catBtn.append( catIcon, catName, catCount, catChevron );

					// Scroller container
					const toolsContainer = document.createElement( 'div' );
					toolsContainer.className = 'mobile-nav-tools-container';

					const scrollerWrap = document.createElement( 'div' );
					scrollerWrap.className = 'mobile-nav-tools-scroller-wrap';

					const scroller = document.createElement( 'div' );
					scroller.className = 'mobile-nav-tools-scroller';

					catTools.forEach( function( sLink ) {
						const slug = hrefSlug( sLink.href );
						const details = toolDetails[ slug ] || { category: cat.id, description: 'Explore this tool', icon: 'sparkles' };

						const row = document.createElement( 'a' );
						row.className = 'tools-directory-link mobile-nav-tool-row';
						row.href = sLink.href;
						row.dataset.toolIcon = details.icon || 'sparkles';
						if ( isCurrentHref( sLink.href ) ) {
							row.setAttribute( 'aria-current', 'page' );
							row.classList.add( 'is-current' );
						}

						const tIcon = document.createElement( 'span' );
						tIcon.className = 'tools-directory-icon mobile-nav-tool-icon';
						tIcon.setAttribute( 'aria-hidden', 'true' );

						const tCopy = document.createElement( 'span' );
						tCopy.className = 'mobile-nav-tool-copy';

						const tTitle = document.createElement( 'span' );
						tTitle.className = 'mobile-nav-tool-title';
						tTitle.textContent = details.title || sLink.textContent.trim();

						if ( details.badge ) {
							const tBadge = document.createElement( 'span' );
							tBadge.className = 'mobile-nav-tool-badge is-' + details.badge.toLowerCase();
							tBadge.textContent = details.badge;
							tTitle.appendChild( tBadge );
						}

						const tDesc = document.createElement( 'span' );
						tDesc.className = 'mobile-nav-tool-desc';
						tDesc.textContent = details.description || '';

						tCopy.append( tTitle, tDesc );
						row.append( tIcon, tCopy );

						row.addEventListener( 'click', function() {
							closeDrawer();
						} );

						scroller.appendChild( row );
					} );

					const fadeOverlay = document.createElement( 'div' );
					fadeOverlay.className = 'mobile-nav-fade-overlay';
					fadeOverlay.setAttribute( 'aria-hidden', 'true' );

					scroller.addEventListener( 'scroll', function() {
						if ( scroller.scrollTop + scroller.clientHeight >= scroller.scrollHeight - 6 ) {
							fadeOverlay.style.opacity = '0';
						} else {
							fadeOverlay.style.opacity = '1';
						}
					} );

					scrollerWrap.append( scroller, fadeOverlay );
					toolsContainer.appendChild( scrollerWrap );

					catBtn.addEventListener( 'click', function() {
						const isCurrentOpen = catGroup.classList.contains( 'is-open' );
						catGroupElements.forEach( function( otherGroup ) {
							if ( otherGroup !== catGroup ) {
								otherGroup.classList.remove( 'is-open' );
								const otherBtn = otherGroup.querySelector( '.mobile-nav-cat-btn' );
								if ( otherBtn ) {
									otherBtn.setAttribute( 'aria-expanded', 'false' );
								}
							}
						} );
						if ( isCurrentOpen ) {
							catGroup.classList.remove( 'is-open' );
							catBtn.setAttribute( 'aria-expanded', 'false' );
						} else {
							catGroup.classList.add( 'is-open' );
							catBtn.setAttribute( 'aria-expanded', 'true' );
							scroller.scrollTop = 0;
							fadeOverlay.style.opacity = '1';
						}
					} );

					catGroup.append( catBtn, toolsContainer );
					if ( currentToolMeta && currentToolMeta.category === cat.id ) {
						catGroup.classList.add( 'is-open', 'is-current' );
						catBtn.setAttribute( 'aria-expanded', 'true' );
					}
					tree.appendChild( catGroup );
					catGroupElements.push( catGroup );
				} );

				toolsSection.append( toolsHeader, tree );

				// Secondary Links (Blog, About, Contact)
				const secondaryNav = document.createElement( 'nav' );
				secondaryNav.className = 'mobile-nav-secondary-links';
				secondaryNav.setAttribute( 'aria-label', 'Secondary Navigation' );

				const secIcons = {
					'blog': '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>',
					'about': '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>',
					'contact': '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
					'privacy': '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>',
					'privacy policy': '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>',
					'terms': '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
					'terms of service': '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>'
				};

				const secItems = [];
				const rawLis = siteNavigation.querySelectorAll( 'ul#primary-menu > li' );
				rawLis.forEach( function( li ) {
					const link = getDirectLink( li );
					if ( ! link ) return;
					const txt = link.textContent.trim();
					if ( txt.toLowerCase() === 'tool' ) return;
					if ( /^(privacy|privacy policy|terms|terms of service)$/.test( txt.toLowerCase() ) ) return;
					secItems.push( { title: txt, href: link.href } );
				} );
				if ( ! secItems.length ) {
					const nav = window.savestoryNav || {};
					secItems.push(
						{ title: 'Blog', href: '/index.php/blog/' },
						{ title: 'About', href: '/index.php/about/' },
						{ title: 'Contact', href: nav.contactUrl || '/index.php/contact/' }
					);
				}

				secItems.forEach( function( item ) {
					const key = item.title.toLowerCase();
					const secLink = document.createElement( 'a' );
					secLink.className = 'mobile-nav-sec-link';
					secLink.href = item.href;
					if ( isCurrentHref( item.href ) ) {
						secLink.setAttribute( 'aria-current', 'page' );
						secLink.classList.add( 'is-current' );
					}

					const iconSpan = document.createElement( 'span' );
					iconSpan.className = 'mobile-nav-sec-icon';
					iconSpan.innerHTML = secIcons[ key ] || '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>';

					const labelSpan = document.createElement( 'span' );
					labelSpan.className = 'mobile-nav-sec-label';
					labelSpan.textContent = item.title;

					secLink.append( iconSpan, labelSpan );
					secLink.addEventListener( 'click', function() {
						closeDrawer();
					} );
					secondaryNav.appendChild( secLink );
				} );

				body.append( toolsSection, secondaryNav );

				// 3. Footer with "All tools ->"
				const footer = document.createElement( 'div' );
				footer.className = 'mobile-nav-footer';

				const allToolsBtn = document.createElement( 'a' );
				allToolsBtn.className = 'mobile-nav-all-tools-btn';
				allToolsBtn.href = ( window.savestoryNav && savestoryNav.toolsUrl ) ? savestoryNav.toolsUrl : '/tools/';
				allToolsBtn.innerHTML = '<span>All tools</span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';
				allToolsBtn.addEventListener( 'click', function() {
					closeDrawer();
				} );
				footer.appendChild( allToolsBtn );

				sheet.append( header, body, footer );
				drawer.append( backdrop, sheet );
				document.body.appendChild( drawer );

				function openDrawer() {
					if ( currentToolMeta ) {
						toolsSection.classList.add( 'is-open' );
						toolsHeader.setAttribute( 'aria-expanded', 'true' );
						catGroupElements.forEach( function( group ) {
							const isCurrentCat = group.dataset.catId === currentToolMeta.category;
							group.classList.toggle( 'is-open', isCurrentCat );
							const groupBtn = group.querySelector( '.mobile-nav-cat-btn' );
							if ( groupBtn ) {
								groupBtn.setAttribute( 'aria-expanded', String( isCurrentCat ) );
							}
						} );
					}

					drawer.classList.add( 'is-open' );
					drawer.setAttribute( 'aria-hidden', 'false' );
					document.documentElement.classList.add( 'mobile-nav-open' );
					document.body.classList.add( 'mobile-nav-open' );
					if ( siteNavigation ) {
						siteNavigation.classList.add( 'toggled' );
					}
					if ( button ) {
						button.setAttribute( 'aria-expanded', 'true' );
					}

					window.requestAnimationFrame( function() {
						const currentRow = drawer.querySelector( '.mobile-nav-tool-row[aria-current="page"]' );
						if ( currentRow && currentRow.scrollIntoView ) {
							currentRow.scrollIntoView( { block: 'nearest' } );
						}
					} );
				}

				function closeDrawer() {
					drawer.classList.remove( 'is-open' );
					drawer.setAttribute( 'aria-hidden', 'true' );
					document.documentElement.classList.remove( 'mobile-nav-open' );
					document.body.classList.remove( 'mobile-nav-open' );
					if ( siteNavigation ) {
						siteNavigation.classList.remove( 'toggled' );
					}
					if ( button ) {
						button.setAttribute( 'aria-expanded', 'false' );
					}
				}

				closeBtn.addEventListener( 'click', closeDrawer );
				backdrop.addEventListener( 'click', closeDrawer );

				document.addEventListener( 'keydown', function( evt ) {
					if ( evt.key === 'Escape' || evt.keyCode === 27 ) {
						if ( drawer.classList.contains( 'is-open' ) ) {
							closeDrawer();
						}
					}
				} );

				window.addEventListener( 'resize', function() {
					if ( window.innerWidth > 600 && drawer.classList.contains( 'is-open' ) ) {
						closeDrawer();
					}
				} );

				return {
					open: openDrawer,
					close: closeDrawer,
					isOpen: function() {
						return drawer.classList.contains( 'is-open' );
					}
				};
			}

			mobileDrawerController = initMobileNavDrawer();
		}
	}

	// Accessible tab focus for all links
	const allLinks = menu.getElementsByTagName( 'a' );
	for ( const link of allLinks ) {
		link.addEventListener( 'focus', function() {
			let el = this.parentElement;
			while ( el && el !== menu ) {
				if ( el.tagName === 'LI' && el.classList.contains( 'menu-item-has-children' ) ) {
					el.classList.add( 'focus' );
				}
				el = el.parentElement;
			}
		} );

		link.addEventListener( 'blur', function() {
			let el = this.parentElement;
			while ( el && el !== menu ) {
				if ( el.tagName === 'LI' && el.classList.contains( 'menu-item-has-children' ) && ! el.classList.contains( 'is-active' ) ) {
					el.classList.remove( 'focus' );
				}
				el = el.parentElement;
			}
		} );
	}

}() );

// Sticky header compact state — CSS handles the smooth shrink.
( function() {
	function scrollYPos() {
		return window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
	}

	var isCurrentlyCompact = document.documentElement.classList.contains( 'header-is-scrolled' );

	function setCompact( isCompact ) {
		if ( isCurrentlyCompact === isCompact ) {
			return;
		}
		isCurrentlyCompact = isCompact;
		var header = document.querySelector( '.site-header' );
		document.documentElement.classList.toggle( 'header-is-scrolled', isCompact );
		if ( header ) {
			header.classList.toggle( 'is-scrolled', isCompact );
		}
	}

	function syncHeader() {
		var y = scrollYPos();
		if ( y > 60 ) {
			setCompact( true );
		} else if ( y < 20 ) {
			setCompact( false );
		}
	}

	var ticking = false;
	function onScroll() {
		if ( ticking ) {
			return;
		}
		ticking = true;
		window.requestAnimationFrame( function() {
			ticking = false;
			syncHeader();
		} );
	}

	syncHeader();
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'pageshow', syncHeader );
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', syncHeader );
	}
}() );

( function() {
	function paintCalculatorHeroTitles() {
		document.querySelectorAll( '.calculator-hero-section .hero-title' ).forEach( function( el ) {
			if ( el.querySelector( 'span' ) ) {
				return;
			}
			var raw = ( el.textContent || '' ).replace( /\s+/g, ' ' ).trim();
			if ( ! raw ) {
				return;
			}
			var parts = raw.split( ' ' );
			var rest = '';
			var accent = raw;
			if ( parts[ 0 ] === 'Instagram' && parts.length > 1 ) {
				rest = 'Instagram';
				accent = parts.slice( 1 ).join( ' ' );
			} else if ( parts.length > 2 ) {
				rest = parts.slice( 0, -2 ).join( ' ' );
				accent = parts.slice( -2 ).join( ' ' );
			} else if ( parts.length === 2 ) {
				rest = parts[ 0 ];
				accent = parts[ 1 ];
			}
			el.textContent = '';
			if ( rest ) {
				el.appendChild( document.createTextNode( rest + ' ' ) );
			}
			var span = document.createElement( 'span' );
			span.textContent = accent;
			el.appendChild( span );
		} );
	}
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', paintCalculatorHeroTitles );
	} else {
		paintCalculatorHeroTitles();
	}
}() );

( function() {
	function initWhyChooseCards() {
		document.querySelectorAll( '.why-choose-grid' ).forEach( function( grid ) {
			const cards = grid.querySelectorAll( '.why-choose-card' );
			cards.forEach( function( card ) {
				card.addEventListener( 'click', function() {
					const wasActive = this.classList.contains( 'active' );
					cards.forEach( function( c ) { c.classList.remove( 'active' ); } );
					if ( ! wasActive ) {
						this.classList.add( 'active' );
					}
				} );
			} );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initWhyChooseCards );
	} else {
		initWhyChooseCards();
	}
}() );

( function() {
	function initExploreToolsAllBtn() {
		document.querySelectorAll( '.explore-tools-all' ).forEach( function( btn ) {
			btn.addEventListener( 'pointerdown', function() {
				btn.classList.add( 'is-active' );
			} );
			btn.addEventListener( 'pointerup', function() {
				setTimeout( function() {
					btn.classList.remove( 'is-active' );
				}, 600 );
			} );
			btn.addEventListener( 'pointercancel', function() {
				btn.classList.remove( 'is-active' );
			} );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initExploreToolsAllBtn );
	} else {
		initExploreToolsAllBtn();
	}
}() );



