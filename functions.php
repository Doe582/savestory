<?php
/**
 * savestory functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package savestory
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.5' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function savestory_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on savestory, use a find and replace
		* to change 'savestory' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'savestory', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'savestory' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'savestory_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'savestory_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function savestory_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'savestory_content_width', 640 );
}
add_action( 'after_setup_theme', 'savestory_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function savestory_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'savestory' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'savestory' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'savestory_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function savestory_scripts() {
	wp_enqueue_style( 'savestory-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Public+Sans:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'savestory-style', get_stylesheet_uri(), array( 'savestory-google-fonts' ), filemtime( get_stylesheet_directory() . '/style.css' ) );
	wp_style_add_data( 'savestory-style', 'rtl', 'replace' );

	if ( is_page( 'instagram-image-compressor' ) ) {
		$ig_comp_css = get_template_directory() . '/css/instagram-image-compressor.css';
		wp_enqueue_style(
			'savestory-image-compressor',
			get_template_directory_uri() . '/css/instagram-image-compressor.css',
			array( 'savestory-style' ),
			file_exists( $ig_comp_css ) ? filemtime( $ig_comp_css ) : _S_VERSION
		);
	}

	if ( is_page( 'instagram-reels-cutter' ) ) {
		$ig_cut_css = get_template_directory() . '/css/instagram-reels-cutter.css';
		wp_enqueue_style(
			'savestory-reels-cutter',
			get_template_directory_uri() . '/css/instagram-reels-cutter.css',
			array( 'savestory-style' ),
			file_exists( $ig_cut_css ) ? filemtime( $ig_cut_css ) : _S_VERSION
		);
	}

	if ( is_page( 'reels-looper' ) ) {
		$ig_loop_css = get_template_directory() . '/css/reels-looper.css';
		wp_enqueue_style(
			'savestory-reels-looper',
			get_template_directory_uri() . '/css/reels-looper.css',
			array( 'savestory-style' ),
			file_exists( $ig_loop_css ) ? filemtime( $ig_loop_css ) : _S_VERSION
		);
	}

	if ( is_page( 'reels-speed-changer' ) ) {
		$ig_spd_css = get_template_directory() . '/css/reels-speed-changer.css';
		wp_enqueue_style(
			'savestory-reels-speed',
			get_template_directory_uri() . '/css/reels-speed-changer.css',
			array( 'savestory-style' ),
			file_exists( $ig_spd_css ) ? filemtime( $ig_spd_css ) : _S_VERSION
		);
	}

	if ( is_page( 'reels-resizer' ) ) {
		$ig_rsz_css = get_template_directory() . '/css/reels-resizer.css';
		wp_enqueue_style(
			'savestory-reels-resizer',
			get_template_directory_uri() . '/css/reels-resizer.css',
			array( 'savestory-style' ),
			file_exists( $ig_rsz_css ) ? filemtime( $ig_rsz_css ) : _S_VERSION
		);
	}

	if ( is_page( 'contact' ) ) {
		if ( function_exists( 'wpcf7_enqueue_scripts' ) ) {
			wpcf7_enqueue_scripts();
			wpcf7_enqueue_styles();
		}
		$contact_css = get_template_directory() . '/css/contact-page.css';
		wp_enqueue_style(
			'savestory-contact-page',
			get_template_directory_uri() . '/css/contact-page.css',
			array( 'savestory-style' ),
			file_exists( $contact_css ) ? filemtime( $contact_css ) : _S_VERSION
		);
		$contact_js = get_template_directory() . '/js/contact-page.js';
		wp_enqueue_script(
			'savestory-contact-page',
			get_template_directory_uri() . '/js/contact-page.js',
			array(),
			file_exists( $contact_js ) ? filemtime( $contact_js ) : _S_VERSION,
			true
		);
	}

	if ( is_page( array(
		'instagram-dm-link-generator',
		'instagram-whatsapp-link-generator',
		'instagram-fb-messenger-link',
		'instagram-open-in-app-link',
		'instagram-font-generator',
		'instagram-bold-italic-text',
		'instagram-line-breaker',
		'instagram-caption-formatter',
		'instagram-carousel-text-splitter',
	) ) ) {
		$tl_css = get_template_directory() . '/css/text-link-tools.css';
		wp_enqueue_style(
			'savestory-text-link-tools',
			get_template_directory_uri() . '/css/text-link-tools.css',
			array( 'savestory-style' ),
			file_exists( $tl_css ) ? filemtime( $tl_css ) : _S_VERSION
		);
		$tl_js = get_template_directory() . '/js/text-link-tools.js';
		wp_enqueue_script(
			'savestory-text-link-tools-js',
			get_template_directory_uri() . '/js/text-link-tools.js',
			array(),
			file_exists( $tl_js ) ? filemtime( $tl_js ) : _S_VERSION,
			true
		);
	}

	if ( is_page( 'instagram-reel-safe-zone-checker' ) ) {
		$ig_sz_css = get_template_directory() . '/css/instagram-reel-safe-zone-checker.css';
		wp_enqueue_style(
			'savestory-reel-safe-zone',
			get_template_directory_uri() . '/css/instagram-reel-safe-zone-checker.css',
			array( 'savestory-style' ),
			file_exists( $ig_sz_css ) ? filemtime( $ig_sz_css ) : _S_VERSION
		);
	}

	if ( is_page( array( 'privacy-policy', 'terms-of-service' ) ) ) {
		$legal_css = get_template_directory() . '/css/privacy-policy.css';
		wp_enqueue_style(
			'savestory-privacy-policy',
			get_template_directory_uri() . '/css/privacy-policy.css',
			array( 'savestory-style' ),
			file_exists( $legal_css ) ? filemtime( $legal_css ) : _S_VERSION
		);
		$legal_js = get_template_directory() . '/js/legal-toc.js';
		wp_enqueue_script(
			'savestory-legal-toc',
			get_template_directory_uri() . '/js/legal-toc.js',
			array(),
			file_exists( $legal_js ) ? filemtime( $legal_js ) : _S_VERSION,
			true
		);
	}

	if ( is_page_template( 'template-about.php' ) ) {
		$about_css = get_template_directory() . '/css/about-page.css';
		wp_enqueue_style(
			'savestory-about-page',
			get_template_directory_uri() . '/css/about-page.css',
			array( 'savestory-style' ),
			file_exists( $about_css ) ? filemtime( $about_css ) : _S_VERSION
		);
		$about_js = get_template_directory() . '/js/about-page.js';
		wp_enqueue_script(
			'savestory-about-page',
			get_template_directory_uri() . '/js/about-page.js',
			array(),
			file_exists( $about_js ) ? filemtime( $about_js ) : _S_VERSION,
			true
		);
	}

	if ( is_404() ) {
		$err_css = get_template_directory() . '/css/404-page.css';
		wp_enqueue_style(
			'savestory-404-page',
			get_template_directory_uri() . '/css/404-page.css',
			array( 'savestory-style' ),
			file_exists( $err_css ) ? filemtime( $err_css ) : _S_VERSION
		);
	}

	wp_enqueue_script( 'savestory-navigation', get_template_directory_uri() . '/js/navigation.js', array(), filemtime( get_template_directory() . '/js/navigation.js' ), true );

	$logo_anim_js = get_template_directory() . '/js/logo-animation.js';
	if ( file_exists( $logo_anim_js ) ) {
		wp_enqueue_script(
			'savestory-logo-animation',
			get_template_directory_uri() . '/js/logo-animation.js',
			array(),
			filemtime( $logo_anim_js ),
			true
		);
	}

	if ( is_front_page() || savestory_is_tool_page() || is_page( array(
		'instagram-reel-downloader',
		'instagram-video-downloader',
		'instagram-photo-downloader',
		'instagram-to-mp3-converter',
		'threads-video-image-downloader',
		'instagram-profile-picture-viewer',
		'instagram-unfollowers-tracker',
	) ) ) {
		$hero_canvas = get_template_directory() . '/js/hero-canvas.js';
		wp_enqueue_script(
			'savestory-hero-canvas',
			get_template_directory_uri() . '/js/hero-canvas.js',
			array(),
			file_exists( $hero_canvas ) ? filemtime( $hero_canvas ) : _S_VERSION,
			true
		);
	}

	$tool_urls = array();
	foreach ( savestory_explore_tools_catalog() as $tool ) {
		$url = savestory_page_permalink( $tool['slug'] );
		if ( $url ) {
			$tool_urls[ $tool['slug'] ] = $url;
		}
	}
	wp_localize_script(
		'savestory-navigation',
		'savestoryNav',
		array(
			'toolUrls'    => $tool_urls,
			'toolsUrl'    => savestory_page_permalink( 'tools' ) ? savestory_page_permalink( 'tools' ) : home_url( '/tools/' ),
			'contactUrl'  => savestory_contact_page_url(),
			'privacyUrl'  => savestory_legal_page_url( 'privacy-policy' ),
			'termsUrl'    => savestory_legal_page_url( 'terms-of-service' ),
		)
	);

	$nl_js = get_template_directory() . '/js/newsletter.js';
	wp_enqueue_script(
		'savestory-newsletter',
		get_template_directory_uri() . '/js/newsletter.js',
		array(),
		file_exists( $nl_js ) ? filemtime( $nl_js ) : _S_VERSION,
		true
	);
	wp_localize_script(
		'savestory-newsletter',
		'savestoryNewsletter',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'savestory_newsletter' ),
		)
	);

	if ( is_page( 'instagram-comment-to-dm-calculator' ) ) {
		$comment_dm_script = get_template_directory() . '/js/comment-to-dm-calculator.js';
		wp_enqueue_script(
			'savestory-comment-to-dm-calculator',
			get_template_directory_uri() . '/js/comment-to-dm-calculator.js',
			array(),
			file_exists( $comment_dm_script ) ? filemtime( $comment_dm_script ) : _S_VERSION,
			true
		);
	}

	$ig_calc_scripts = array(
		'instagram-money-calculator'                => 'instagram-money-calculator.js',
		'instagram-influencer-pricing-calculator'   => 'instagram-influencer-pricing-calculator.js',
		'instagram-emv-calculator'                  => 'instagram-emv-calculator.js',
		'instagram-follower-ratio-calculator'       => 'instagram-follower-ratio-calculator.js',
		'instagram-likes-to-followers-calculator'   => 'instagram-likes-to-followers-calculator.js',
		'instagram-reel-post-analyzer'              => 'instagram-reel-post-analyzer.js',
		'instagram-account-audit'                   => 'instagram-account-audit.js',
		'instagram-follower-milestone-tracker'      => 'instagram-follower-milestone-tracker.js',
		'instagram-metrics-knowledge-quiz'          => 'instagram-metrics-knowledge-quiz.js',
		'instagram-ai-caption-generator'            => 'instagram-ai-caption-generator.js',
		'instagram-hook-generator'                  => 'instagram-hook-generator.js',
		'instagram-content-ideas-generator'         => 'instagram-content-ideas-generator.js',
		'instagram-growth-tips-generator'           => 'instagram-growth-tips-generator.js',
		'instagram-hashtag-generator'               => 'instagram-hashtag-generator.js',
		'instagram-trending-hashtags'               => 'instagram-trending-hashtags.js',
		'instagram-ai-prompt-vault'                 => 'instagram-ai-prompt-vault.js',
		'instagram-fake-post-generator'             => 'instagram-fake-post-generator.js',
		'instagram-fake-profile-generator'          => 'instagram-fake-profile-generator.js',
		'instagram-post-mockup-desktop'             => 'instagram-post-mockup-desktop.js',
		'instagram-comment-sticker-generator'       => 'instagram-comment-sticker-generator.js',
		'instagram-screenshot-background'           => 'instagram-screenshot-background.js',
		'instagram-media-kit-generator'             => 'instagram-media-kit-generator.js',
		'instagram-grid-maker'                      => 'instagram-grid-maker.js',
		'instagram-feed-planner'                    => 'instagram-feed-planner.js',
		'instagram-carousel-maker'                  => 'instagram-carousel-maker.js',
		'instagram-post-preview'                    => 'instagram-post-preview.js',
		'instagram-image-compressor'                => 'instagram-image-compressor.js',
		'instagram-reel-safe-zone-checker'         => 'instagram-reel-safe-zone-checker.js',
		'instagram-reels-cutter'                    => 'instagram-reels-cutter.js',
		'reels-looper'                              => 'reels-looper.js',
		'reels-speed-changer'                       => 'reels-speed-changer.js',
		'reels-resizer'                             => 'reels-resizer.js',
		'instagram-dm-link-generator'               => 'instagram-link-generators.js',
		'instagram-whatsapp-link-generator'         => 'instagram-link-generators.js',
		'instagram-fb-messenger-link'               => 'instagram-link-generators.js',
		'instagram-open-in-app-link'                => 'instagram-link-generators.js',
		'instagram-font-generator'                  => 'instagram-font-tools.js',
		'instagram-bold-italic-text'                => 'instagram-font-tools.js',
		'instagram-line-breaker'                    => 'instagram-line-breaker.js',
		'instagram-caption-formatter'               => 'instagram-caption-formatter.js',
		'instagram-carousel-text-splitter'          => 'instagram-carousel-text-splitter.js',
	);
	$ig_tool_data = array(
		'instagram-hook-generator'          => array( 'generator-data/hook-generator.js' ),
		'instagram-content-ideas-generator' => array( 'generator-data/content-ideas-db.js' ),
		'instagram-growth-tips-generator'   => array( 'generator-data/growth-tips-db.js' ),
		'instagram-hashtag-generator'       => array( 'generator-data/hashtag-db.js' ),
		'instagram-trending-hashtags'       => array( 'generator-data/trending-hashtags-db.js' ),
		'instagram-ai-prompt-vault'         => array( 'generator-data/prompt-vault-db.js' ),
		'instagram-font-generator'          => array( 'instagram-unicode-fonts.js' ),
		'instagram-bold-italic-text'        => array( 'instagram-unicode-fonts.js' ),
	);
	foreach ( $ig_calc_scripts as $page_slug => $script_file ) {
		if ( ! is_page( $page_slug ) ) {
			continue;
		}
		$deps = array();
		if ( in_array( $page_slug, array( 'instagram-fake-post-generator', 'instagram-fake-profile-generator', 'instagram-post-mockup-desktop', 'instagram-comment-sticker-generator', 'instagram-screenshot-background', 'instagram-feed-planner', 'instagram-carousel-maker', 'instagram-media-kit-generator', 'instagram-reel-safe-zone-checker' ), true ) ) {
			$html_to_image = get_template_directory() . '/js/vendor/html-to-image.min.js';
			wp_enqueue_script(
				'savestory-html-to-image',
				get_template_directory_uri() . '/js/vendor/html-to-image.min.js',
				array(),
				file_exists( $html_to_image ) ? filemtime( $html_to_image ) : _S_VERSION,
				true
			);
			$deps[] = 'savestory-html-to-image';
		}
		if ( in_array( $page_slug, array( 'instagram-grid-maker', 'instagram-carousel-maker' ), true ) ) {
			$jszip = get_template_directory() . '/js/vendor/jszip.min.js';
			wp_enqueue_script(
				'savestory-jszip',
				get_template_directory_uri() . '/js/vendor/jszip.min.js',
				array(),
				file_exists( $jszip ) ? filemtime( $jszip ) : _S_VERSION,
				true
			);
			$deps[] = 'savestory-jszip';
		}
		if ( ! empty( $ig_tool_data[ $page_slug ] ) ) {
			foreach ( $ig_tool_data[ $page_slug ] as $data_file ) {
				$data_path = get_template_directory() . '/js/' . $data_file;
				$handle    = 'savestory-' . sanitize_title( $data_file );
				wp_enqueue_script(
					$handle,
					get_template_directory_uri() . '/js/' . $data_file,
					array(),
					file_exists( $data_path ) ? filemtime( $data_path ) : _S_VERSION,
					true
				);
				$deps[] = $handle;
			}	
		}
		$script_path = get_template_directory() . '/js/' . $script_file;
		wp_enqueue_script(
			'savestory-' . $page_slug,
			get_template_directory_uri() . '/js/' . $script_file,
			$deps,
			file_exists( $script_path ) ? filemtime( $script_path ) : _S_VERSION,
			true
		);
	}

	$reel_js = get_template_directory() . '/js/reel-downloader.js';
	wp_enqueue_script(
		'savestory-reel-downloader',
		get_template_directory_uri() . '/js/reel-downloader.js',
		array( 'savestory-navigation' ),
		file_exists( $reel_js ) ? filemtime( $reel_js ) : _S_VERSION,
		true
	);
	wp_localize_script(
		'savestory-reel-downloader',
		'savestoryReel',
		array(
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'restUrl'   => esc_url_raw( rest_url( 'savestory/v1/extract' ) ),
			'nonce'     => wp_create_nonce( 'wp_rest' ),
			'ajaxNonce' => wp_create_nonce( 'savestory_reel' ),
			'assets'    => array(
				'videoIcon'    => get_template_directory_uri() . '/images/videoplayer.svg',
				'audioIcon'    => get_template_directory_uri() . '/images/audio.svg',
				'downloadIcon' => get_template_directory_uri() . '/images/downlods.svg',
			),
		)
	);

	if ( is_page( 'instagram-unfollowers-tracker' ) ) {
		$jszip = get_template_directory() . '/js/vendor/jszip.min.js';
		$unf_js = get_template_directory() . '/js/unfollowers-tracker.js';
		wp_enqueue_script(
			'savestory-jszip',
			get_template_directory_uri() . '/js/vendor/jszip.min.js',
			array(),
			file_exists( $jszip ) ? filemtime( $jszip ) : _S_VERSION,
			true
		);
		wp_enqueue_script(
			'savestory-unfollowers-tracker',
			get_template_directory_uri() . '/js/unfollowers-tracker.js',
			array( 'savestory-jszip' ),
			file_exists( $unf_js ) ? filemtime( $unf_js ) : _S_VERSION,
			true
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'savestory_scripts' );

/**
 * Permalink for a published page slug, or empty string if missing.
 *
 * @param string $slug Page slug.
 * @return string
 */
function savestory_page_permalink( $slug ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}
	return '';
}

function savestory_contact_page_url() {
	$url = savestory_page_permalink( 'contact' );
	return $url ? $url : home_url( user_trailingslashit( 'contact' ) );
}

function savestory_legal_page_url( $slug ) {
	savestory_ensure_legal_pages();
	$url = savestory_page_permalink( $slug );
	return $url ? $url : home_url( user_trailingslashit( $slug ) );
}

/**
 * Always create Privacy Policy and Terms of Service WP pages if they are missing.
 */
function savestory_ensure_legal_pages() {
	static $done = false;
	if ( $done || ! function_exists( 'wp_insert_post' ) ) {
		return;
	}
	$done  = true;
	$pages = array(
		array( 'slug' => 'privacy-policy', 'title' => 'Privacy Policy' ),
		array( 'slug' => 'terms-of-service', 'title' => 'Terms of Service' ),
	);
	$created = false;
	foreach ( $pages as $item ) {
		$existing = get_page_by_path( $item['slug'] );
		if ( $existing instanceof WP_Post ) {
			if ( 'publish' !== $existing->post_status ) {
				wp_update_post(
					array(
						'ID'          => $existing->ID,
						'post_status' => 'publish',
					)
				);
			}
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_title'   => $item['title'],
				'post_name'    => $item['slug'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			),
			true
		);
		if ( ! is_wp_error( $id ) && $id ) {
			$created = true;
		}
	}
	if ( $created ) {
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'savestory_ensure_legal_pages', 20 );

/**
 * Keep Privacy and Terms out of the primary navbar (they stay in the footer).
 *
 * @param array    $items Menu items.
 * @param stdClass $args  wp_nav_menu args.
 * @return array
 */
function savestory_primary_nav_legal_items( $items, $args ) {
	if ( empty( $args->theme_location ) || 'menu-1' !== $args->theme_location ) {
		return $items;
	}

	$out = array();
	foreach ( $items as $item ) {
		$title = strtolower( trim( wp_strip_all_tags( $item->title ) ) );
		$url   = isset( $item->url ) ? (string) $item->url : '';
		$is_privacy = ( 'privacy' === $title || 'privacy policy' === $title || false !== strpos( $url, 'privacy-policy' ) );
		$is_terms   = ( 'terms' === $title || 'terms of service' === $title || false !== strpos( $url, 'terms-of-service' ) );
		if ( $is_privacy || $is_terms ) {
			continue;
		}
		$out[] = $item;
	}
	return $out;
}
add_filter( 'wp_nav_menu_objects', 'savestory_primary_nav_legal_items', 20, 2 );

/**
 * Point header Contact / About / Blog at real page permalinks.
 * Also prefix root-relative links so they stay inside the WP subdirectory.
 */
function savestory_fix_nav_menu_urls( $atts, $item ) {
	$title = strtolower( trim( wp_strip_all_tags( $item->title ) ) );
	$map   = array(
		'contact' => 'contact',
		'about'   => 'about',
		'blog'    => 'blog',
		'privacy policy' => 'privacy-policy',
		'privacy' => 'privacy-policy',
		'terms of service' => 'terms-of-service',
		'terms' => 'terms-of-service',
	);
	if ( isset( $map[ $title ] ) ) {
		if ( in_array( $map[ $title ], array( 'privacy-policy', 'terms-of-service' ), true ) ) {
			savestory_ensure_legal_pages();
		}
		$url = savestory_page_permalink( $map[ $title ] );
		if ( $url ) {
			$atts['href'] = $url;
			return $atts;
		}
	}

	if ( empty( $atts['href'] ) ) {
		return $atts;
	}

	$href = $atts['href'];
	if ( '#' === $href || 0 === strpos( $href, '#' ) || preg_match( '#^(https?:)?//#i', $href ) ) {
		return $atts;
	}

	if ( isset( $href[0] ) && '/' === $href[0] ) {
		$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$home_path = $home_path ? untrailingslashit( $home_path ) : '';
		if ( $home_path && 0 !== strpos( $href, $home_path . '/' ) && $href !== $home_path && $href !== $home_path . '/' ) {
			$atts['href'] = home_url( $href );
		}
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'savestory_fix_nav_menu_urls', 10, 2 );

/**
 * Ensure active state classes for main navigation menu items (About, Blog, Contact).
 */
function savestory_nav_menu_active_classes( $classes, $item ) {
	$title   = strtolower( trim( wp_strip_all_tags( $item->title ) ) );
	$req_uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';

	if ( 'about' === $title && ( is_page( 'about' ) || is_page_template( 'template-about.php' ) || false !== strpos( $req_uri, '/about' ) ) ) {
		$classes[] = 'current-menu-item';
		$classes[] = 'is-active';
		$classes[] = 'current_page_item';
	} elseif ( 'blog' === $title && ( is_page( 'blog' ) || is_page_template( 'template-blog.php' ) || is_home() || false !== strpos( $req_uri, '/blog' ) ) ) {
		$classes[] = 'current-menu-item';
		$classes[] = 'is-active';
		$classes[] = 'current_page_item';
	} elseif ( 'contact' === $title && ( is_page( 'contact' ) || false !== strpos( $req_uri, '/contact' ) ) ) {
		$classes[] = 'current-menu-item';
		$classes[] = 'is-active';
		$classes[] = 'current_page_item';
	} elseif ( ( 'tool' === $title || 'tools' === $title ) && ( is_page( 'tools' ) || is_page_template( 'template-tool-page.php' ) || false !== strpos( $req_uri, '/tools' ) ) ) {
		$classes[] = 'current-menu-item';
		$classes[] = 'is-active';
		$classes[] = 'current_page_item';
	}

	return array_unique( $classes );
}
add_filter( 'nav_menu_css_class', 'savestory_nav_menu_active_classes', 10, 2 );

/**
 * Never canonical-redirect a real inner page to the homepage.
 */
function savestory_keep_inner_page_url( $redirect_url, $requested_url ) {
	if ( ! $redirect_url || ! is_page() || is_front_page() ) {
		return $redirect_url;
	}
	$home = untrailingslashit( home_url() );
	$dest = untrailingslashit( strtok( $redirect_url, '?' ) );
	if ( $dest === $home ) {
		return false;
	}
	return $redirect_url;
}
add_filter( 'redirect_canonical', 'savestory_keep_inner_page_url', 10, 2 );

function savestory_contact_form7_shortcode() {
	if ( ! post_type_exists( 'wpcf7_contact_form' ) ) {
		return '';
	}

	$forms = get_posts(
		array(
			'post_type'              => 'wpcf7_contact_form',
			'post_status'            => 'any',
			'numberposts'            => 1,
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'title'                  => 'SaveStory Contact',
			'update_post_meta_cache' => true,
		)
	);

	if ( empty( $forms ) ) {
		$forms = get_posts(
			array(
				'post_type'   => 'wpcf7_contact_form',
				'post_status' => 'any',
				'numberposts' => 1,
				'orderby'     => 'ID',
				'order'       => 'ASC',
			)
		);
	}

	if ( empty( $forms ) ) {
		return '';
	}

	$hash = get_post_meta( $forms[0]->ID, '_hash', true );
	$id   = $hash ? substr( (string) $hash, 0, 7 ) : (string) $forms[0]->ID;

	return sprintf(
		'[contact-form-7 id="%s" title="%s" html_id="contact-form" html_class="contact-form"]',
		esc_attr( $id ),
		esc_attr( $forms[0]->post_title )
	);
}

function savestory_contact_form7_markup() {
	return <<<'FORM'
<div class="contact-form-fields">
<label class="contact-form-field"><span>Your name</span>[text* your-name maxlength:120 autocomplete:name placeholder "Your full name"]</label>
<label class="contact-form-field"><span>Email address</span>[email* your-email maxlength:254 autocomplete:email placeholder "you@example.com"]</label>
<label class="contact-form-field"><span>What is this about?</span>[select* your-subject first_as_label "Choose a topic" "Download error" "Suggestion" "Content removal" "Something else"]</label>
<label class="contact-form-field"><span>Tool you used <small>(optional)</small></span>[text your-tool maxlength:160 placeholder "e.g. Instagram Reel Downloader"]</label>
<label class="contact-form-field contact-form-field-wide"><span>Message</span>[textarea* your-message maxlength:5000 rows:5 placeholder "Tell us what happened. If a link failed, paste it here."]</label>
</div>
<button class="contact-submit-button" type="submit"><span class="contact-submit-label">Send message</span><span class="contact-submit-arrow" aria-hidden="true"><svg class="contact-submit-icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg><svg class="contact-submit-icon-spinner" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.4" opacity="0.22"/><path d="M12 3a9 9 0 0 1 9 9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg><svg class="contact-submit-icon-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m4.5 12.5 5 5 10-10"/></svg></span></button>
<p class="contact-form-privacy">We only use your details to reply to this message.</p>
FORM;
}

function savestory_contact_form7_mail() {
	return array(
		'active'             => true,
		'subject'            => '[SaveStory Contact] [your-subject]',
		'sender'             => 'SaveStory <[_site_admin_email]>',
		'recipient'          => '[_site_admin_email]',
		'body'               => "Topic: [your-subject]\nName: [your-name]\nEmail: [your-email]\nTool used: [your-tool]\n\n[your-message]\n\n--\nThis message was sent from the SaveStory contact page.",
		'additional_headers' => "Reply-To: [your-name] <[your-email]>",
		'attachments'        => '',
		'use_html'           => false,
		'exclude_blank'      => false,
	);
}

add_filter( 'wpcf7_autop_or_not', '__return_false' );

function savestory_register_contact_messages() {
	register_post_type(
		'ss_contact_msg',
		array(
			'labels'          => array(
				'name'               => 'User messages',
				'singular_name'      => 'User message',
				'menu_name'          => 'User messages',
				'all_items'          => 'User messages',
				'edit_item'          => 'View message',
				'search_items'       => 'Search messages',
				'not_found'          => 'No messages yet.',
				'not_found_in_trash' => 'No messages in trash.',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 26,
			'menu_icon'       => 'dashicons-email-alt2',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'savestory_register_contact_messages' );

function savestory_contact_messages_columns( $columns ) {
	return array(
		'cb'         => '<input type="checkbox" />',
		'title'      => 'From',
		'ss_email'   => 'Email',
		'ss_subject' => 'Topic',
		'ss_tool'    => 'Tool',
		'date'       => 'Date',
	);
}
add_filter( 'manage_ss_contact_msg_posts_columns', 'savestory_contact_messages_columns' );

function savestory_contact_messages_column_content( $column, $post_id ) {
	if ( 'ss_email' === $column ) {
		$email = (string) get_post_meta( $post_id, '_ss_email', true );
		echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—';
	} elseif ( 'ss_subject' === $column ) {
		$subject = (string) get_post_meta( $post_id, '_ss_subject', true );
		echo $subject ? esc_html( $subject ) : '—';
	} elseif ( 'ss_tool' === $column ) {
		$tool = (string) get_post_meta( $post_id, '_ss_tool', true );
		echo $tool ? esc_html( $tool ) : '—';
	}
}
add_action( 'manage_ss_contact_msg_posts_custom_column', 'savestory_contact_messages_column_content', 10, 2 );

function savestory_register_newsletter_emails() {
	register_post_type(
		'ss_newsletter',
		array(
			'labels'          => array(
				'name'               => 'Newsletter emails',
				'singular_name'      => 'Newsletter email',
				'menu_name'          => 'Newsletter emails',
				'all_items'          => 'Newsletter emails',
				'edit_item'          => 'View email',
				'search_items'       => 'Search emails',
				'not_found'          => 'No emails yet.',
				'not_found_in_trash' => 'No emails in trash.',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=ss_contact_msg',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'savestory_register_newsletter_emails' );

function savestory_newsletter_columns( $columns ) {
	return array(
		'cb'       => '<input type="checkbox" />',
		'title'    => 'Email',
		'ss_page'  => 'Page',
		'date'     => 'Date',
	);
}
add_filter( 'manage_ss_newsletter_posts_columns', 'savestory_newsletter_columns' );

function savestory_newsletter_column_content( $column, $post_id ) {
	if ( 'ss_page' === $column ) {
		$page = (string) get_post_meta( $post_id, '_ss_page', true );
		echo $page ? esc_html( $page ) : '—';
	}
}
add_action( 'manage_ss_newsletter_posts_custom_column', 'savestory_newsletter_column_content', 10, 2 );

function savestory_handle_newsletter_subscribe() {
	check_ajax_referer( 'savestory_newsletter', 'nonce' );

	$honeypot = isset( $_POST['website'] ) ? trim( (string) wp_unslash( $_POST['website'] ) ) : '';
	if ( '' !== $honeypot ) {
		wp_send_json_success( array( 'message' => 'Thanks — you are on the list.' ) );
	}

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid email.' ), 400 );
	}

	$existing = get_posts(
		array(
			'post_type'      => 'ss_newsletter',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'title'          => $email,
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $existing ) ) {
		wp_send_json_success( array( 'message' => 'You are already on the list.' ) );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'ss_newsletter',
			'post_status' => 'publish',
			'post_title'  => $email,
		),
		true
	);
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_send_json_error( array( 'message' => 'Could not save your email. Please try again.' ), 500 );
	}

	update_post_meta( $post_id, '_ss_email', $email );
	update_post_meta( $post_id, '_ss_page', isset( $_POST['page'] ) ? esc_url_raw( wp_unslash( $_POST['page'] ) ) : '' );
	wp_send_json_success( array( 'message' => 'Thanks — you are on the list.' ) );
}
add_action( 'wp_ajax_savestory_newsletter', 'savestory_handle_newsletter_subscribe' );
add_action( 'wp_ajax_nopriv_savestory_newsletter', 'savestory_handle_newsletter_subscribe' );

function savestory_store_cf7_message( $contact_form ) {
	$submission = class_exists( 'WPCF7_Submission' ) ? WPCF7_Submission::get_instance() : null;
	if ( ! $submission ) {
		return;
	}
	$posted = $submission->get_posted_data();
	$name    = isset( $posted['your-name'] ) ? sanitize_text_field( (string) $posted['your-name'] ) : '';
	$email   = isset( $posted['your-email'] ) ? sanitize_email( (string) $posted['your-email'] ) : '';
	$subject = isset( $posted['your-subject'] ) ? sanitize_text_field( is_array( $posted['your-subject'] ) ? implode( ', ', $posted['your-subject'] ) : (string) $posted['your-subject'] ) : '';
	$tool    = isset( $posted['your-tool'] ) ? sanitize_text_field( (string) $posted['your-tool'] ) : '';
	$message = isset( $posted['your-message'] ) ? sanitize_textarea_field( (string) $posted['your-message'] ) : '';

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'ss_contact_msg',
			'post_status' => 'publish',
			'post_title'  => $name ? $name . ' — ' . $subject : 'Contact message',
		),
		true
	);
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}
	update_post_meta( $post_id, '_ss_name', $name );
	update_post_meta( $post_id, '_ss_email', $email );
	update_post_meta( $post_id, '_ss_subject', $subject );
	update_post_meta( $post_id, '_ss_tool', $tool );
	update_post_meta( $post_id, '_ss_message', $message );
	$submission->set_response( $contact_form->message( 'mail_sent_ok' ) );
}
add_action( 'wpcf7_before_send_mail', 'savestory_store_cf7_message', 10, 1 );

function savestory_cf7_keep_success_if_saved( $response, $result ) {
	if ( isset( $result['status'] ) && 'mail_failed' === $result['status'] ) {
		$response['status']  = 'mail_sent';
		$response['message'] = 'Thanks for reaching out. Your message has been sent.';
	}
	return $response;
}
add_filter( 'wpcf7_feedback_response', 'savestory_cf7_keep_success_if_saved', 10, 2 );

function savestory_contact_message_meta_box() {
	add_meta_box(
		'ss_contact_msg_details',
		'Message',
		'savestory_contact_message_meta_box_html',
		'ss_contact_msg',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'savestory_contact_message_meta_box' );

function savestory_contact_message_meta_box_html( $post ) {
	$fields = array(
		'Name'    => get_post_meta( $post->ID, '_ss_name', true ),
		'Email'   => get_post_meta( $post->ID, '_ss_email', true ),
		'Topic'   => get_post_meta( $post->ID, '_ss_subject', true ),
		'Tool'    => get_post_meta( $post->ID, '_ss_tool', true ),
		'Message' => get_post_meta( $post->ID, '_ss_message', true ),
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $fields as $label => $value ) {
		echo '<tr><th style="width:140px;text-align:left;">' . esc_html( $label ) . '</th><td>' . ( 'Message' === $label ? nl2br( esc_html( (string) $value ) ) : esc_html( (string) $value ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

function savestory_contact_redirect( $status ) {
	$url = add_query_arg( 'contact_status', sanitize_key( $status ), savestory_contact_page_url() );
	wp_safe_redirect( $url . '#contact-form' );
	exit;
}

function savestory_handle_contact_submission() {
	if ( 'POST' !== strtoupper( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		savestory_contact_redirect( 'invalid' );
	}

	$honeypot = isset( $_POST['company_website'] ) ? trim( (string) wp_unslash( $_POST['company_website'] ) ) : '';
	if ( '' !== $honeypot ) {
		savestory_contact_redirect( 'sent' );
	}

	$nonce = isset( $_POST['contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_nonce'] ) ) : '';
	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'savestory_contact_submit' ) ) {
		savestory_contact_redirect( 'invalid' );
	}

	$subjects = array(
		'download-error'  => 'Download error',
		'suggestion'      => 'Suggestion',
		'content-removal' => 'Content removal',
		'other'           => 'Something else',
	);
	$subject_key = isset( $_POST['subject'] ) ? sanitize_key( wp_unslash( $_POST['subject'] ) ) : '';
	$name        = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$message     = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$instagram   = isset( $_POST['instagram_url'] ) ? esc_url_raw( wp_unslash( $_POST['instagram_url'] ), array( 'http', 'https' ) ) : '';
	$tool_used   = isset( $_POST['tool_used'] ) ? sanitize_text_field( wp_unslash( $_POST['tool_used'] ) ) : '';
	if ( strlen( $tool_used ) > 160 ) {
		$tool_used = substr( $tool_used, 0, 160 );
	}

	if ( ! isset( $subjects[ $subject_key ] ) || '' === $name || strlen( $name ) > 120 || ! is_email( $email ) || strlen( $email ) > 254 || '' === $message || strlen( $message ) > 5000 ) {
		savestory_contact_redirect( 'invalid' );
	}

	if ( '' !== $instagram ) {
		$instagram_host = strtolower( (string) wp_parse_url( $instagram, PHP_URL_HOST ) );
		if ( ! in_array( $instagram_host, array( 'instagram.com', 'www.instagram.com', 'm.instagram.com' ), true ) ) {
			savestory_contact_redirect( 'invalid' );
		}
	}

	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rate_key = 'savestory_contact_' . hash( 'sha256', $ip ? $ip : 'unknown' );
	if ( get_transient( $rate_key ) ) {
		savestory_contact_redirect( 'rate' );
	}
	set_transient( $rate_key, 1, 60 );

	$recipient = sanitize_email( get_option( 'admin_email' ) );
	if ( ! is_email( $recipient ) ) {
		savestory_contact_redirect( 'error' );
	}

	$body = implode(
		"\n",
		array(
			'Topic: ' . $subjects[ $subject_key ],
			'Name: ' . $name,
			'Email: ' . $email,
			'Tool used: ' . ( $tool_used ? $tool_used : 'Not provided' ),
			'Instagram link: ' . ( $instagram ? $instagram : 'Not provided' ),
			'',
			$message,
		)
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( $recipient, '[SaveStory Contact] ' . $subjects[ $subject_key ], $body, $headers );
	savestory_contact_redirect( $sent ? 'sent' : 'error' );
}
add_action( 'admin_post_nopriv_savestory_contact_submit', 'savestory_handle_contact_submission' );
add_action( 'admin_post_savestory_contact_submit', 'savestory_handle_contact_submission' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Instagram HTTP (proxy pool, retries) then extract + download API.
 */

/**
 * Instagram HTTP (proxy pool, retries) then extract + download API.
 */
require get_template_directory() . '/inc/instagram-http.php';
require get_template_directory() . '/inc/vps-extractor-client.php';
require get_template_directory() . '/inc/reel-extractor.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Output default SaveStory favicon in wp_head, admin_head, and login_head if site_icon is not set.
 */
function savestory_favicon_meta() {
	if ( ! has_site_icon() ) {
		$theme_uri = get_template_directory_uri();
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( $theme_uri . '/images/favicon.svg' ) . '">' . "\n";
		echo '<link rel="alternate icon" type="image/png" sizes="32x32" href="' . esc_url( $theme_uri . '/images/favicon-32x32.png' ) . '">' . "\n";
		echo '<link rel="alternate icon" type="image/png" sizes="16x16" href="' . esc_url( $theme_uri . '/images/favicon-16x16.png' ) . '">' . "\n";
		echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $theme_uri . '/images/apple-touch-icon.png' ) . '">' . "\n";
		echo '<link rel="manifest" href="' . esc_url( $theme_uri . '/images/site.webmanifest' ) . '">' . "\n";
		echo '<meta name="theme-color" content="#06B6D4">' . "\n";
	}
}
add_action( 'wp_head', 'savestory_favicon_meta', 2 );
add_action( 'admin_head', 'savestory_favicon_meta', 2 );
add_action( 'login_head', 'savestory_favicon_meta', 2 );

/**
 * Filter default site icon URL to use SaveStory favicon if no custom icon uploaded in Customizer.
 */
add_filter( 'get_site_icon_url', function( $url, $size, $blog_id ) {
	if ( empty( $url ) ) {
		if ( $size <= 32 ) {
			return get_template_directory_uri() . '/images/favicon-32x32.png';
		} elseif ( $size <= 180 ) {
			return get_template_directory_uri() . '/images/apple-touch-icon.png';
		} else {
			return get_template_directory_uri() . '/images/android-chrome-512x512.png';
		}
	}
	return $url;
}, 10, 3 );

/**
 * Icon for a FAQ row. Picks from the question text, then falls back by index.
 *
 * @param string $question Question text.
 * @param int    $index    Item index.
 * @return string
 */
function savestory_faq_item_icon_svg( $question, $index = 0 ) {
	$q     = strtolower( (string) $question );
	$order = array( 'check', 'dollar', 'link', 'phone', 'shield', 'hd', 'zap', 'help' );
	$key   = $order[ absint( $index ) % count( $order ) ];

	if ( preg_match( '/free|cost|price|charge|earn|money|value|cpm|pay|roi/', $q ) ) {
		$key = 'dollar';
	} elseif ( preg_match( '/link|url|copy|paste/', $q ) ) {
		$key = 'link';
	} elseif ( preg_match( '/mobile|phone|ios|android/', $q ) ) {
		$key = 'phone';
	} elseif ( preg_match( '/private|privacy|password|store|anonym|notify|data|upload|login/', $q ) ) {
		$key = 'shield';
	} elseif ( preg_match( '/quality|hd|original|resolution|full.size/', $q ) ) {
		$key = 'hd';
	} elseif ( preg_match( '/account|without an|do i need/', $q ) ) {
		$key = 'check';
	}

	if ( 'hd' === $key ) {
		return '<span class="faq-item-icon-text">HD</span>';
	}

	$icons = array(
		'check'  => '<polyline points="20 6 9 17 4 12"></polyline>',
		'dollar' => '<line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>',
		'link'   => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>',
		'phone'  => '<rect x="5" y="2" width="14" height="20" rx="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line>',
		'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>',
		'zap'    => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>',
		'help'   => '<circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line>',
	);
	$path = isset( $icons[ $key ] ) ? $icons[ $key ] : $icons['check'];
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}

/**
 * Shared FAQ accordion markup (one open item at a time).
 *
 * @param string $accordion_id Unique accordion element id.
 * @param string $line1 Unused heading remnant (kept for existing callers).
 * @param string $line2 Unused heading remnant (kept for existing callers).
 * @param string $subtitle Intro copy.
 * @param array  $items Array of array( 'q' => string, 'a' => string ).
 */
function savestory_theme_faq_section( $accordion_id, $line1, $line2, $subtitle, $items ) {
	savestory_print_before_faq();
	$accordion_id = sanitize_html_class( $accordion_id );
	$contact_url  = savestory_contact_page_url();
	unset( $line1, $line2 );
	?>
<section class="faq-section" id="faq-section">
	<div class="faq-container">
		<div class="faq-left-col">
			<p class="faq-eyebrow"><span class="faq-eyebrow-dot" aria-hidden="true"></span> FAQs</p>
			<h2 class="faq-main-heading">Everything you need to <span class="faq-heading-accent">know</span></h2>
			<p class="faq-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<div class="faq-help-card">
				<span class="faq-help-icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
				</span>
				<h3 class="faq-help-title">Still need help?</h3>
				<p class="faq-help-copy">Send us a short note about the tool you are using. We reply within a day.</p>
				<a class="faq-help-btn" href="<?php echo esc_url( $contact_url ); ?>">
					<span>Contact us</span>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="M13 6l6 6-6 6"></path></svg>
				</a>
			</div>
		</div>
		<div class="faq-right-col">
			<div class="faq-card" id="<?php echo esc_attr( $accordion_id ); ?>">
				<?php foreach ( $items as $index => $item ) : ?>
					<?php
					$n          = $index + 1;
					$header_id  = $accordion_id . '-header-' . $n;
					$content_id = $accordion_id . '-content-' . $n;
					$is_first   = 0 === $index;
					$icon_svg   = savestory_faq_item_icon_svg( isset( $item['q'] ) ? $item['q'] : '', $index );
					?>
					<div class="faq-item<?php echo $is_first ? ' active' : ''; ?>" data-faq="<?php echo esc_attr( (string) $n ); ?>">
						<button class="faq-header" type="button" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $content_id ); ?>" id="<?php echo esc_attr( $header_id ); ?>">
							<span class="faq-item-icon" aria-hidden="true"><?php echo $icon_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="faq-question"><?php echo esc_html( $item['q'] ); ?></span>
							<span class="faq-toggle" aria-hidden="true"><span></span><span></span></span>
						</button>
						<div class="faq-content" id="<?php echo esc_attr( $content_id ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $header_id ); ?>">
							<div class="faq-content-inner">
								<p><?php echo wp_kses_post( $item['a'] ); ?></p>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
	const faqCard = document.getElementById(<?php echo wp_json_encode( $accordion_id ); ?>);
	if (!faqCard) { return; }
	faqCard.querySelectorAll('.faq-header').forEach(function (header) {
		header.addEventListener('click', function () {
			const item = this.closest('.faq-item');
			const isActive = item.classList.contains('active');
			faqCard.querySelectorAll('.faq-item').forEach(function (faqItem) {
				faqItem.classList.remove('active');
				faqItem.querySelector('.faq-header').setAttribute('aria-expanded', 'false');
			});
			if (!isActive) {
				item.classList.add('active');
				this.setAttribute('aria-expanded', 'true');
			}
		});
	});
});
</script>
	<?php
}

/**
 * Catalog of public tools for the Explore Tools cards.
 *
 * @return array<int, array<string, string>>
 */
function savestory_explore_tools_catalog() {
	return array(
		array( 'slug' => 'instagram-reel-downloader', 'title' => 'Instagram Reel Downloader', 'description' => 'Save any public Instagram reel to your device in the best available quality.', 'badge' => 'Popular', 'icon' => 'reel' ),
		array( 'slug' => 'instagram-video-downloader', 'title' => 'Instagram Video Downloader', 'description' => 'Save any public Instagram video to your device in the best available quality.', 'badge' => 'Downloader', 'icon' => 'download' ),
		array( 'slug' => 'instagram-photo-downloader', 'title' => 'Instagram Photo Downloader', 'description' => 'Download full-size public Instagram photos without logging in.', 'badge' => 'Downloader', 'icon' => 'image' ),
		array( 'slug' => 'instagram-to-mp3-converter', 'title' => 'Instagram to MP3 Converter', 'description' => 'Extract the audio from any public reel and save it as a clean MP3 file.', 'badge' => 'Converter', 'icon' => 'music' ),
		array( 'slug' => 'instagram-profile-picture-viewer', 'title' => 'Instagram Profile Picture Viewer', 'description' => 'Enter a username and view the profile picture in full size, then save it instantly.', 'badge' => 'Popular', 'icon' => 'user' ),
		array( 'slug' => 'instagram-unfollowers-tracker', 'title' => 'Instagram Unfollowers Tracker', 'description' => 'See follower changes without sharing your Instagram password.', 'badge' => 'Downloader', 'icon' => 'users' ),
		array( 'slug' => 'threads-video-image-downloader', 'title' => 'Threads Downloader', 'description' => 'Save public Threads videos and images in one click.', 'badge' => 'Popular', 'icon' => 'message' ),
		array( 'slug' => 'instagram-comment-to-dm-calculator', 'title' => 'Comment-to-DM Calculator', 'description' => 'Estimate DMs, leads, and monthly value from comment automation.', 'badge' => 'Calculator', 'icon' => 'message' ),
		array( 'slug' => 'instagram-ai-agent-roi-calculator', 'title' => 'AI Agent ROI Calculator', 'description' => 'See what an AI reply agent could save in time and cost.', 'badge' => 'Exclusive', 'icon' => 'sparkles' ),
		array( 'slug' => 'instagram-engagement-rate-calculator', 'title' => 'Engagement Rate Calculator', 'description' => 'Check likes and comments against your follower count.', 'badge' => 'Calculator', 'icon' => 'activity' ),
		array( 'slug' => 'instagram-money-calculator', 'title' => 'Instagram Money Calculator', 'description' => 'Estimate sponsored and affiliate income from your audience.', 'badge' => 'Calculator', 'icon' => 'dollar' ),
		array( 'slug' => 'instagram-influencer-pricing-calculator', 'title' => 'Influencer Pricing Calculator', 'description' => 'Price posts, Reels, Stories, and extras with a clear quote.', 'badge' => 'Calculator', 'icon' => 'tag' ),
		array( 'slug' => 'instagram-emv-calculator', 'title' => 'EMV Calculator', 'description' => 'Estimate earned media value for Instagram campaigns.', 'badge' => 'Calculator', 'icon' => 'chart' ),
		array( 'slug' => 'instagram-follower-ratio-calculator', 'title' => 'Follower Ratio Calculator', 'description' => 'Check followers vs following for a credibility read.', 'badge' => 'Calculator', 'icon' => 'users' ),
		array( 'slug' => 'instagram-likes-to-followers-calculator', 'title' => 'Likes-to-Followers Calculator', 'description' => 'See how your like rate stacks up against audience size.', 'badge' => 'Calculator', 'icon' => 'heart' ),
		array( 'slug' => 'instagram-reel-post-analyzer', 'title' => 'Reel & Post Analyzer', 'description' => 'Score a reel or post from Insights metrics.', 'badge' => 'Calculator', 'icon' => 'reel' ),
		array( 'slug' => 'instagram-account-audit', 'title' => 'Instagram Account Audit', 'description' => 'Score profile, content mix, and growth habits.', 'badge' => 'Exclusive', 'icon' => 'clipboard' ),
		array( 'slug' => 'instagram-follower-milestone-tracker', 'title' => 'Follower Milestone Tracker', 'description' => 'Log growth and project when you hit the next milestone.', 'badge' => 'Calculator', 'icon' => 'flag' ),
		array( 'slug' => 'instagram-metrics-knowledge-quiz', 'title' => 'Metrics Knowledge Quiz', 'description' => '12 questions on Instagram analytics, with explanations.', 'badge' => 'Quiz', 'icon' => 'help' ),
		array( 'slug' => 'instagram-ai-caption-generator', 'title' => 'AI Caption Generator', 'description' => 'Caption drafts with tone, emojis, hashtags, and a CTA.', 'badge' => 'Featured', 'icon' => 'type' ),
		array( 'slug' => 'instagram-hook-generator', 'title' => 'Hook Generator', 'description' => '10 first lines for Reels and posts in your niche.', 'badge' => 'Generator', 'icon' => 'zap' ),
		array( 'slug' => 'instagram-content-ideas-generator', 'title' => 'Content Ideas Generator', 'description' => 'Eight filmable ideas by niche, format, and goal.', 'badge' => 'Generator', 'icon' => 'lightbulb' ),
		array( 'slug' => 'instagram-growth-tips-generator', 'title' => 'Growth Tips Generator', 'description' => 'A ranked 7-tip plan for your size and struggle.', 'badge' => 'Generator', 'icon' => 'trend' ),
		array( 'slug' => 'instagram-hashtag-generator', 'title' => 'Hashtag Generator', 'description' => 'Balanced massive-to-micro hashtag sets by niche.', 'badge' => 'Generator', 'icon' => 'hash' ),
		array( 'slug' => 'instagram-trending-hashtags', 'title' => 'Trending Hashtags', 'description' => 'A curated library by niche and reach tier.', 'badge' => 'Generator', 'icon' => 'hash' ),
		array( 'slug' => 'instagram-ai-prompt-vault', 'title' => 'AI Prompt Vault', 'description' => 'Copy-ready ChatGPT and Claude prompts for Instagram.', 'badge' => 'Generator', 'icon' => 'terminal' ),
		array( 'slug' => 'instagram-fake-post-generator', 'title' => 'Fake Instagram Post Generator', 'description' => 'Build a realistic feed mockup and download it as a PNG.', 'badge' => 'Mockup', 'icon' => 'layout' ),
		array( 'slug' => 'instagram-fake-profile-generator', 'title' => 'Fake Instagram Profile Generator', 'description' => 'Build a full profile mockup with bio, highlights, and a grid.', 'badge' => 'Mockup', 'icon' => 'user' ),
		array( 'slug' => 'instagram-post-mockup-desktop', 'title' => 'Instagram Post Mockup for Desktop', 'description' => 'Desktop lightbox mockup with caption and comments, as a PNG.', 'badge' => 'Mockup', 'icon' => 'layout' ),
		array( 'slug' => 'instagram-comment-sticker-generator', 'title' => 'Instagram Comment Sticker Generator', 'description' => 'Comment bubbles as a transparent PNG for Reels overlays.', 'badge' => 'Mockup', 'icon' => 'message' ),
		array( 'slug' => 'instagram-screenshot-background', 'title' => 'Screenshot Background Generator', 'description' => 'Add gradients, padding, and shadows to any screenshot.', 'badge' => 'Mockup', 'icon' => 'image' ),
		array( 'slug' => 'instagram-media-kit-generator', 'title' => 'Instagram Media Kit Generator', 'description' => 'Fill stats and rates, then download a premium one-page kit PNG.', 'badge' => 'Mockup', 'icon' => 'clipboard' ),
		array( 'slug' => 'instagram-grid-maker', 'title' => 'Instagram Grid Maker', 'description' => 'Split one image into a 3x3 or custom grid ZIP.', 'badge' => 'Mockup', 'icon' => 'layout' ),
		array( 'slug' => 'instagram-feed-planner', 'title' => 'Instagram Feed Planner', 'description' => 'Arrange up to 12 posts and export a profile grid PNG.', 'badge' => 'Mockup', 'icon' => 'layout' ),
		array( 'slug' => 'instagram-carousel-maker', 'title' => 'Instagram Carousel Maker', 'description' => 'Write swipe slides and export high-res PNGs as a ZIP.', 'badge' => 'Mockup', 'icon' => 'layout' ),
		array( 'slug' => 'instagram-post-preview', 'title' => 'Instagram Post Preview', 'description' => 'Preview posts, carousels, and Reels on mobile, desktop, and grid.', 'badge' => 'Mockup', 'icon' => 'image' ),
		array( 'slug' => 'instagram-image-compressor', 'title' => 'Instagram Image Compressor', 'description' => 'Compress images to reduce file size without losing quality.', 'badge' => 'New', 'icon' => 'image' ),
		array( 'slug' => 'instagram-reel-safe-zone-checker', 'title' => 'Reel Safe Zone Checker', 'description' => 'Check safe zones so captions and UI never get cut off.', 'badge' => 'New', 'icon' => 'eye' ),
		array( 'slug' => 'instagram-reels-cutter', 'title' => 'Instagram Reels Cutter', 'description' => 'Trim and cut Reels and videos with millisecond precision.', 'badge' => 'New', 'icon' => 'scissors' ),
		array( 'slug' => 'reels-looper', 'title' => 'Reels Looper', 'description' => 'Create seamless looping video repeats for Reels and Stories.', 'badge' => 'New', 'icon' => 'repeat' ),
		array( 'slug' => 'reels-speed-changer', 'title' => 'Reels Speed Changer', 'description' => 'Speed up or slow down videos with smooth playback rate.', 'badge' => 'New', 'icon' => 'zap' ),
		array( 'slug' => 'reels-resizer', 'title' => 'Reels Resizer', 'description' => 'Resize and fit videos to 9:16 vertical, 1:1, or 4:5 ratios.', 'badge' => 'New', 'icon' => 'layout' ),
		array( 'slug' => 'instagram-dm-link-generator', 'title' => 'IG DM Link Generator', 'description' => 'Create click-to-DM ig.me links for your profile.', 'badge' => 'New', 'icon' => 'message' ),
		array( 'slug' => 'instagram-whatsapp-link-generator', 'title' => 'WhatsApp Link Generator', 'description' => 'Build wa.me chat links with a prefilled message.', 'badge' => 'New', 'icon' => 'message' ),
		array( 'slug' => 'instagram-fb-messenger-link', 'title' => 'Facebook Messenger Link', 'description' => 'Generate a direct m.me chat link for your Page.', 'badge' => 'New', 'icon' => 'message' ),
		array( 'slug' => 'instagram-open-in-app-link', 'title' => 'Open in App Link', 'description' => 'Deep links that open Instagram in the native app.', 'badge' => 'New', 'icon' => 'link' ),
		array( 'slug' => 'instagram-font-generator', 'title' => 'Instagram Font Generator', 'description' => 'Cursive, gothic, and Unicode fonts for bios and captions.', 'badge' => 'New', 'icon' => 'type' ),
		array( 'slug' => 'instagram-bold-italic-text', 'title' => 'Bold & Italic Text', 'description' => 'Bold and italic Unicode text with a live bio preview.', 'badge' => 'New', 'icon' => 'type' ),
		array( 'slug' => 'instagram-line-breaker', 'title' => 'Instagram Line Breaker', 'description' => 'Line breaks that survive posting instead of collapsing.', 'badge' => 'New', 'icon' => 'type' ),
		array( 'slug' => 'instagram-caption-formatter', 'title' => 'Caption Formatter', 'description' => 'Clean spacing, emoji bullets, and a first-line hook check.', 'badge' => 'New', 'icon' => 'type' ),
		array( 'slug' => 'instagram-carousel-text-splitter', 'title' => 'Instagram Carousel Text Splitter', 'description' => 'Split long text into sized chunks for carousel slides.', 'badge' => 'New', 'icon' => 'layout' ),
	);
}

/**
 * Tools hub plus every public tool page.
 *
 * @return bool
 */
function savestory_is_tool_page() {
	if ( ! is_page() ) {
		return false;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	if ( 'tools' === $slug ) {
		return true;
	}
	foreach ( savestory_explore_tools_catalog() as $tool ) {
		if ( ! empty( $tool['slug'] ) && $slug === $tool['slug'] ) {
			return true;
		}
	}
	return false;
}

/**
 * Create missing tool / support pages on live (theme files are not enough).
 */
function savestory_ensure_required_pages() {
	if ( get_option( 'savestory_pages_ready' ) === '1.1.5' ) {
		return;
	}
	if ( ! function_exists( 'wp_insert_post' ) ) {
		return;
	}

	$created = false;
	$pages   = array(
		array( 'slug' => 'contact', 'title' => 'Contact' ),
		array( 'slug' => 'about', 'title' => 'About' ),
		array( 'slug' => 'blog', 'title' => 'Blog' ),
		array( 'slug' => 'tools', 'title' => 'Tools' ),
		array( 'slug' => 'privacy-policy', 'title' => 'Privacy Policy' ),
		array( 'slug' => 'terms-of-service', 'title' => 'Terms of Service' ),
	);
	foreach ( savestory_explore_tools_catalog() as $tool ) {
		$pages[] = array( 'slug' => $tool['slug'], 'title' => $tool['title'] );
	}

	foreach ( $pages as $item ) {
		if ( get_page_by_path( $item['slug'] ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_title'  => $item['title'],
				'post_name'   => $item['slug'],
				'post_status' => 'publish',
				'post_type'   => 'page',
				'post_content'=> '',
			),
			true
		);
		if ( ! is_wp_error( $id ) && $id ) {
			$created = true;
		}
	}

	if ( $created ) {
		flush_rewrite_rules( false );
	}
	update_option( 'savestory_pages_ready', '1.1.5' );
}
add_action( 'after_switch_theme', 'savestory_ensure_required_pages' );
add_action( 'init', 'savestory_ensure_required_pages', 30 );

/**
 * Small SVG icon for Explore Tools cards.
 *
 * @param string $icon Icon key.
 * @return string
 */
function savestory_explore_tools_icon_svg( $icon ) {
	$icons = array(
		'reel'      => '<rect x="2" y="2" width="20" height="20" rx="5"></rect><polygon points="10 8 16 12 10 16"></polygon>',
		'download'  => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line>',
		'image'     => '<rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><path d="M21 15l-5-5L5 21"></path>',
		'music'     => '<path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle>',
		'user'      => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>',
		'users'     => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>',
		'message'   => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>',
		'sparkles'  => '<path d="M12 3l1.5 4.5L18 9l-4.5 1.5L12 15l-1.5-4.5L6 9l4.5-1.5L12 3z"></path>',
		'activity'  => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>',
		'dollar'    => '<line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>',
		'tag'       => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line>',
		'chart'     => '<line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line>',
		'heart'     => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>',
		'clipboard' => '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1"></rect>',
		'flag'      => '<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path><line x1="4" y1="22" x2="4" y2="15"></line>',
		'help'      => '<circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line>',
		'type'      => '<polyline points="4 7 4 4 20 4 20 7"></polyline><line x1="9" y1="20" x2="15" y2="20"></line><line x1="12" y1="4" x2="12" y2="20"></line>',
		'zap'       => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>',
		'lightbulb' => '<path d="M9 18h6"></path><path d="M10 22h4"></path><path d="M12 2a7 7 0 0 1 7 7c0 2.38-1.19 4.47-3 5.74V17H8v-2.26C6.19 13.47 5 11.38 5 9a7 7 0 0 1 7-7z"></path>',
		'trend'     => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline>',
		'hash'      => '<line x1="4" y1="9" x2="20" y2="9"></line><line x1="4" y1="15" x2="20" y2="15"></line><line x1="10" y1="3" x2="8" y2="21"></line><line x1="16" y1="3" x2="14" y2="21"></line>',
		'terminal'  => '<polyline points="4 17 10 11 4 5"></polyline><line x1="12" y1="19" x2="20" y2="19"></line>',
		'layout'    => '<rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line>',
		'link'      => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>',
		'scissors'  => '<circle cx="6" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><line x1="20" y1="4" x2="8.12" y2="15.88"></line><line x1="14.47" y1="14.48" x2="20" y2="20"></line><line x1="8.12" y1="8.12" x2="12" y2="12"></line>',
		'repeat'    => '<polyline points="17 1 21 5 17 9"></polyline><path d="M3 11V9a4 4 0 0 1 4-4h14"></path><polyline points="7 23 3 19 7 15"></polyline><path d="M21 13v2a4 4 0 0 1-4 4H3"></path>',
		'eye'       => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>',
		'gauge'     => '<path d="M12 2v4"></path><path d="m4.93 4.93 2.83 2.83"></path><path d="M2 12h4"></path><path d="M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12z"></path><path d="m14 14-4-4"></path>',
	);
	$path = isset( $icons[ $icon ] ) ? $icons[ $icon ] : $icons['sparkles'];
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}

/**
 * Grouped catalog for the Tools hub page.
 *
 * @return array<string, array<string, mixed>>
 */
function savestory_tools_hub_groups() {
	$categories = array(
		'downloaders'           => array(
			'id'    => 'downloaders',
			'label' => 'Photos, Reels & Video',
			'icon'  => 'download',
			'slugs' => array(
				'instagram-reel-downloader',
				'instagram-to-mp3-converter',
				'instagram-video-downloader',
				'instagram-photo-downloader',
				'instagram-profile-picture-viewer',
				'instagram-unfollowers-tracker',
				'threads-video-image-downloader',
			),
		),
		'calculators-analyzers' => array(
			'id'    => 'calculators-analyzers',
			'label' => 'Calculators & Analyzers',
			'icon'  => 'activity',
			'slugs' => array(
				'instagram-comment-to-dm-calculator',
				'instagram-ai-agent-roi-calculator',
				'instagram-engagement-rate-calculator',
				'instagram-money-calculator',
				'instagram-influencer-pricing-calculator',
				'instagram-emv-calculator',
				'instagram-follower-ratio-calculator',
				'instagram-likes-to-followers-calculator',
				'instagram-reel-post-analyzer',
				'instagram-account-audit',
				'instagram-follower-milestone-tracker',
				'instagram-metrics-knowledge-quiz',
			),
		),
		'generators-ideation'   => array(
			'id'    => 'generators-ideation',
			'label' => 'Generators & Ideation',
			'icon'  => 'sparkles',
			'slugs' => array(
				'instagram-ai-caption-generator',
				'instagram-hook-generator',
				'instagram-content-ideas-generator',
				'instagram-growth-tips-generator',
				'instagram-hashtag-generator',
				'instagram-trending-hashtags',
				'instagram-ai-prompt-vault',
			),
		),
		'mockups-design'        => array(
			'id'    => 'mockups-design',
			'label' => 'Mockups & Design',
			'icon'  => 'layout',
			'slugs' => array(
				'instagram-fake-post-generator',
				'instagram-fake-profile-generator',
				'instagram-post-mockup-desktop',
				'instagram-comment-sticker-generator',
				'instagram-screenshot-background',
				'instagram-media-kit-generator',
				'instagram-grid-maker',
				'instagram-feed-planner',
				'instagram-carousel-maker',
				'instagram-post-preview',
			),
		),
		'reels-media-tools'     => array(
			'id'    => 'reels-media-tools',
			'label' => 'Reels & Media Tools',
			'icon'  => 'reel',
			'slugs' => array(
				'instagram-image-compressor',
				'instagram-reel-safe-zone-checker',
				'instagram-reels-cutter',
				'reels-looper',
				'reels-speed-changer',
				'reels-resizer',
			),
		),
		'text-link-tools'       => array(
			'id'    => 'text-link-tools',
			'label' => 'Text & Link Tools',
			'icon'  => 'type',
			'slugs' => array(
				'instagram-dm-link-generator',
				'instagram-whatsapp-link-generator',
				'instagram-fb-messenger-link',
				'instagram-open-in-app-link',
				'instagram-font-generator',
				'instagram-bold-italic-text',
				'instagram-line-breaker',
				'instagram-caption-formatter',
				'instagram-carousel-text-splitter',
			),
		),
	);

	$by_slug = array();
	foreach ( savestory_explore_tools_catalog() as $tool ) {
		$by_slug[ $tool['slug'] ] = $tool;
	}

	$groups = array();
	foreach ( $categories as $key => $group ) {
		$tools = array();
		foreach ( $group['slugs'] as $slug ) {
			if ( empty( $by_slug[ $slug ] ) ) {
				continue;
			}
			$tool = $by_slug[ $slug ];
			$page = get_page_by_path( $slug );
			if ( ! $page ) {
				continue;
			}
			$tool['url'] = get_permalink( $page );
			$tools[]     = $tool;
		}
		if ( $tools ) {
			$group['tools'] = $tools;
			$groups[ $key ] = $group;
		}
	}
	return $groups;
}

/**
 * Explore tools, then promo banner, then FAQs.
 */
function savestory_print_before_faq() {
	savestory_print_explore_tools();
	savestory_print_midpage_banner();
}

/**
 * Print Explore Tools above FAQs. Skips the current page’s tool. Random 3 cards.
 */
function savestory_print_explore_tools() {
	static $printed = false;
	if ( $printed || is_admin() || is_page( 'tools' ) || is_page( 'about' ) || is_page_template( 'template-about.php' ) ) {
		return;
	}
	$printed = true;
	get_template_part( 'template-parts/explore-tools' );
}

/**
 * Poster banner between More tools and FAQs.
 */
function savestory_print_midpage_banner() {
	static $printed = false;
	if ( $printed || is_admin() ) {
		return;
	}
	$printed = true;

	$ww_js = get_template_directory() . '/js/worldwide-banner.js';
	wp_enqueue_script(
		'savestory-worldwide-banner',
		get_template_directory_uri() . '/js/worldwide-banner.js',
		array(),
		file_exists( $ww_js ) ? filemtime( $ww_js ) : _S_VERSION,
		true
	);
	get_template_part( 'template-parts/worldwide-banner' );
}

add_action( 'get_template_part', function( $slug ) {
	if ( 0 !== strpos( (string) $slug, 'template-parts/faq' ) ) {
		return;
	}
	savestory_print_before_faq();
}, 10, 1 );

/**
 * Footer tool link if the page exists.
 *
 * @param string $slug  Page slug.
 * @param string $label Link label.
 */
function savestory_footer_tool_item( $slug, $label ) {
	$page = get_page_by_path( $slug );
	if ( ! $page instanceof WP_Post ) {
		return;
	}
	echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $label ) . '</a></li>';
}

/**
 * SEO metadata, OpenGraph, Twitter Cards, and JSON-LD schema for About page.
 */
function savestory_about_seo_head() {
	if ( ! is_page_template( 'template-about.php' ) ) {
		return;
	}

	$about_desc = 'Discover SaveStory — a collection of 50+ free online tools for downloading Instagram Reels, Threads videos, calculators, analyzers, and generators in one simple place.';
	$about_url  = savestory_page_permalink( 'about' );
	$about_url  = $about_url ? $about_url : home_url( '/about/' );
	$about_img  = get_template_directory_uri() . '/images/savestory-about-reference.jpg';
	$site_name  = get_bloginfo( 'name' );
	?>
	<meta name="description" content="<?php echo esc_attr( $about_desc ); ?>">
	<link rel="canonical" href="<?php echo esc_url( $about_url ); ?>">

	<!-- Open Graph / Facebook -->
	<meta property="og:type" content="website">
	<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $about_url ); ?>">
	<meta property="og:title" content="About SaveStory — Useful Online Tools in One Place">
	<meta property="og:description" content="<?php echo esc_attr( $about_desc ); ?>">
	<meta property="og:image" content="<?php echo esc_url( $about_img ); ?>">

	<!-- Twitter Card -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="About SaveStory — Useful Online Tools in One Place">
	<meta name="twitter:description" content="<?php echo esc_attr( $about_desc ); ?>">
	<meta name="twitter:image" content="<?php echo esc_url( $about_img ); ?>">

	<!-- Schema.org JSON-LD -->
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "AboutPage",
		"name": "About SaveStory",
		"url": <?php echo wp_json_encode( $about_url ); ?>,
		"description": <?php echo wp_json_encode( $about_desc ); ?>,
		"mainEntity": {
			"@type": "Organization",
			"name": "SaveStory",
			"url": <?php echo wp_json_encode( home_url( '/' ) ); ?>,
			"logo": <?php echo wp_json_encode( get_template_directory_uri() . '/images/story-saver-logo.svg' ); ?>,
			"description": "SaveStory brings 50+ free online tools together in one convenient place for creators and everyday users."
		}
	}
	</script>
	<?php
}
add_action( 'wp_head', 'savestory_about_seo_head', 1 );

/**
 * Ensure 404 HTTP header is sent if Default template is selected for guarded pages (About, Blog).
 */
function savestory_custom_template_status_guard() {
	$guarded_pages = array(
		'about' => 'template-about.php',
		'blog'  => 'template-blog.php',
	);

	foreach ( $guarded_pages as $page_slug => $required_template ) {
		if ( is_page( $page_slug ) ) {
			$post_id       = get_queried_object_id();
			$template_slug = get_page_template_slug( $post_id );

			if ( is_preview() ) {
				$preview_id = isset( $_GET['preview_id'] ) ? (int) $_GET['preview_id'] : $post_id;
				$autosave   = wp_get_post_autosave( $preview_id );
				if ( $autosave ) {
					$autosave_slug = get_page_template_slug( $autosave->ID );
					if ( $autosave_slug ) {
						$template_slug = $autosave_slug;
					}
				}
			}

			if ( $required_template !== $template_slug ) {
				global $wp_query;
				$wp_query->set_404();
				status_header( 404 );
				nocache_headers();
			}
			break;
		}
	}
}
add_action( 'template_redirect', 'savestory_custom_template_status_guard', 1 );

/**
 * Only render custom page templates when explicitly selected in WP-Admin (e.g. template-about.php, template-blog.php).
 * If 'Default template' is selected, render a 404 No Page Found.
 */
function savestory_custom_template_guard( $template ) {
	$guarded_pages = array(
		'about' => 'template-about.php',
		'blog'  => 'template-blog.php',
	);

	foreach ( $guarded_pages as $page_slug => $required_template ) {
		if ( is_page( $page_slug ) ) {
			$post_id       = get_queried_object_id();
			$template_slug = get_page_template_slug( $post_id );

			// Check preview autosave if previewing in block/classic editor
			if ( is_preview() ) {
				$preview_id = isset( $_GET['preview_id'] ) ? (int) $_GET['preview_id'] : $post_id;
				$autosave   = wp_get_post_autosave( $preview_id );
				if ( $autosave ) {
					$autosave_slug = get_page_template_slug( $autosave->ID );
					if ( $autosave_slug ) {
						$template_slug = $autosave_slug;
					}
				}
			}

			if ( $required_template === $template_slug ) {
				$custom_template = locate_template( array( $required_template ) );
				if ( $custom_template ) {
					return $custom_template;
				}
			} else {
				global $wp_query;
				$wp_query->set_404();
				status_header( 404 );
				nocache_headers();
				$not_found_template = get_404_template();
				if ( $not_found_template ) {
					return $not_found_template;
				}
			}
			break;
		}
	}

	return $template;
}
add_filter( 'template_include', 'savestory_custom_template_guard', 99 );


