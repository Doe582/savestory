<?php
/**
 * Instagram Reel extract + download API.
 *
 * Architecture:
 * URL normalize → VPS Extractor Service (FastAPI + yt-dlp) → public HTML scrape fallback.
 *
 * @package savestory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register REST extract endpoint.
 */
function savestory_reel_rest_routes() {
	register_rest_route(
		'savestory/v1',
		'/extract',
		array(
			'methods'             => 'POST',
			'callback'            => 'savestory_rest_extract_reel',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'savestory_reel_rest_routes' );

/**
 * Allow public access to SaveStory REST endpoints even if user session or nonce is expired.
 */
add_filter(
	'rest_authentication_errors',
	function( $result ) {
		if ( ! empty( $_SERVER['REQUEST_URI'] ) && false !== strpos( $_SERVER['REQUEST_URI'], '/savestory/v1/' ) ) {
			if ( is_wp_error( $result ) && in_array( $result->get_error_code(), array( 'rest_cookie_invalid_nonce', 'rest_not_logged_in', 'rest_forbidden' ), true ) ) {
				return null;
			}
		}
		return $result;
	},
	101
);

add_action( 'wp_ajax_savestory_extract', 'savestory_ajax_extract_reel' );
add_action( 'wp_ajax_nopriv_savestory_extract', 'savestory_ajax_extract_reel' );
add_action( 'wp_ajax_savestory_download', 'savestory_ajax_download_reel' );
add_action( 'wp_ajax_nopriv_savestory_download', 'savestory_ajax_download_reel' );
add_action( 'wp_ajax_savestory_proxy', 'savestory_ajax_proxy_media' );
add_action( 'wp_ajax_nopriv_savestory_proxy', 'savestory_ajax_proxy_media' );


/**
 * Locate ffmpeg if present (used for audio extract / mute video).
 */
function savestory_find_ffmpeg() {
	$candidates = array(
		'ffmpeg',
		'/usr/bin/ffmpeg',
		'/usr/local/bin/ffmpeg',
		'/home/pc-64/.local/bin/ffmpeg',
		'/var/www/html/BFS/savestory/extractor-service/venv/lib/python3.12/site-packages/imageio_ffmpeg/binaries/ffmpeg-linux-x86_64-v7.0.2',
		'/opt/homebrew/bin/ffmpeg',
	);
	foreach ( $candidates as $bin ) {
		if ( function_exists( 'exec' ) ) {
			$out  = array();
			$code = 1;
			try {
				@exec( 'command -v ' . escapeshellarg( $bin ) . ' 2>/dev/null', $out, $code );
			} catch ( Throwable $e ) {
				$code = 1;
				$out  = array();
			}
			if ( 0 === (int) $code && ! empty( $out[0] ) && is_executable( $out[0] ) ) {
				return $out[0];
			}
		}
		if ( @is_executable( $bin ) ) {
			return $bin;
		}
	}
	return '';
}

/**
 * Temporary directory for processed downloads.
 */
function savestory_temp_dir() {
	$upload = function_exists( 'wp_upload_dir' ) ? wp_upload_dir() : array( 'error' => true );
	if ( empty( $upload['error'] ) && ! empty( $upload['basedir'] ) ) {
		$dir = trailingslashit( $upload['basedir'] ) . 'savestory-temp';
	} else {
		$dir = get_template_directory() . '/inc/temp';
	}
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	return $dir;
}

/**
 * Delete temp files older than 30 minutes.
 */
function savestory_cleanup_temp() {
	$dir = savestory_temp_dir();
	$files = @scandir( $dir );
	if ( ! $files ) {
		return;
	}
	$now = time();
	foreach ( $files as $file ) {
		if ( '.' === $file || '..' === $file || '.htaccess' === $file ) {
			continue;
		}
		$path = $dir . '/' . $file;
		if ( is_file( $path ) && ( $now - filemtime( $path ) ) > 30 * MINUTE_IN_SECONDS ) {
			@unlink( $path );
		}
	}
}

/**
 * Sanitize a remote media URL without stripping CDN query signatures.
 */
function savestory_sanitize_media_url( $url ) {
	$url = trim( (string) $url );
	if ( ! preg_match( '#^https?://#i', $url ) ) {
		return '';
	}
	if ( ! savestory_is_allowed_media_host( $url ) ) {
		return '';
	}
	return $url;
}

/**
 * Whether a URL host is a known Instagram / Meta CDN (SSRF guard).
 */
function savestory_is_allowed_media_host( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	if ( '' === $host ) {
		return false;
	}
	$allowed = array(
		'instagram.com',
		'cdninstagram.com',
		'fbcdn.net',
		'facebook.com',
		'fb.com',
		'threads.net',
		'threads.com',
	);
	foreach ( $allowed as $suffix ) {
		if ( $host === $suffix || substr( $host, -strlen( '.' . $suffix ) ) === '.' . $suffix ) {
			return true;
		}
	}
	return false;
}

/**
 * Whether the input is a public Instagram reel / video / post URL.
 */
function savestory_is_instagram_media_url( $url ) {
	return (bool) preg_match( '#(?:https?://)?(?:www\.)?instagram\.com/(?:reel|reels|p|share|tv)/#i', $url );
}

/**
 * Normalize an Instagram URL. Mirrors extractor.py normalize_instagram_url().
 *
 * @return array{0:?string,1:string,2:?string} normalized, shortcode/error, type
 */
function savestory_normalize_instagram_url( $url ) {
	$clean = trim( (string) $url );
	$clean = preg_replace( '/^@+/', '', $clean );
	// Paste artifacts: trailing commas, periods, quotes, extra spaces.
	$clean = preg_replace( '/[\s,.;]+$/u', '', $clean );
	$clean = trim( $clean, " \t\n\r\0\x0B\"'" );
	if ( '' === $clean ) {
		return array( null, 'Empty URL provided', 'reel' );
	}

	$threads = array();
	if ( preg_match( '#(?:https?://)?(?:www\.)?threads\.(?:net|com)/share/([A-Za-z0-9_-]+)/?#i', $clean, $threads ) ) {
		$shortcode = $threads[1];
		return array( 'https://www.threads.com/share/' . $shortcode . '/', $shortcode, 'threads' );
	}
	if ( preg_match( '#(?:https?://)?(?:www\.)?threads\.(?:net|com)/@([A-Za-z0-9_.-]+)/post/([A-Za-z0-9_-]+)#i', $clean, $threads ) ) {
		return array( 'https://www.threads.com/@' . $threads[1] . '/post/' . $threads[2], $threads[2], 'threads' );
	}
	if ( preg_match( '#(?:https?://)?(?:www\.)?threads\.(?:net|com)/t/([A-Za-z0-9_-]+)#i', $clean, $threads ) ) {
		$shortcode = $threads[1];
		return array( 'https://www.threads.com/t/' . $shortcode, $shortcode, 'threads' );
	}

	$reserved = array( 'reel', 'reels', 'p', 'tv', 'share', 'explore', 'stories', 'accounts', 'direct' );

	$named = array();
	if ( preg_match( '#(?:https?://)?(?:www\.)?instagram\.com/([A-Za-z0-9._]+)/(reel|reels|p|tv)/([A-Za-z0-9_-]+)#i', $clean, $named ) ) {
		$maybe_user = strtolower( $named[1] );
		if ( ! in_array( $maybe_user, $reserved, true ) ) {
			$type      = strtolower( $named[2] );
			$shortcode = $named[3];
			$normalized = ( 'p' === $type ) ? 'https://www.instagram.com/p/' . $shortcode . '/' : 'https://www.instagram.com/reel/' . $shortcode . '/';
			return array( $normalized, $shortcode, $type );
		}
	}

	$profile = array();
	if ( preg_match( '#(?:https?://)?(?:www\.)?instagram\.com/([A-Za-z0-9._]+)/?(?:\?.*)?$#i', $clean, $profile ) ) {
		$username = $profile[1];
		if ( ! in_array( strtolower( $username ), $reserved, true ) ) {
			return array( 'https://www.instagram.com/' . $username . '/', $username, 'profile' );
		}
	}

	if ( ! preg_match( '#instagram\.com#i', $clean ) && preg_match( '#^[A-Za-z0-9._]+$#', $clean ) ) {
		return array( 'https://www.instagram.com/' . $clean . '/', $clean, 'profile' );
	}

	$match = array();
	if ( ! preg_match( '#(?:https?://)?(?:www\.)?instagram\.com/(reel|reels|p|share|tv)/([A-Za-z0-9_-]+)#i', $clean, $match ) ) {
		if ( preg_match( '#threads\.(?:net|com)#i', $clean ) ) {
			return array( null, 'Please enter a valid Threads post URL (video or photo).', null );
		}
		return array( null, 'Invalid URL. Please enter a valid public Instagram photo, Reel, or profile link.', null );
	}

	$type      = strtolower( $match[1] );
	$shortcode = $match[2];
	if ( 'p' === $type ) {
		$normalized = 'https://www.instagram.com/p/' . $shortcode . '/';
	} else {
		$normalized = 'https://www.instagram.com/reel/' . $shortcode . '/';
	}

	return array( $normalized, $shortcode, $type );
}

/**
 * Browser-like GET. Instagram origins go through proxy rotation + retries.
 */
function savestory_http_get( $url, $timeout = 20, $extra_headers = array() ) {
	if ( function_exists( 'savestory_is_instagram_origin' ) && savestory_is_instagram_origin( $url ) ) {
		return savestory_instagram_http_get( $url, $timeout, $extra_headers );
	}
	return wp_remote_get(
		$url,
		array(
			'timeout'     => $timeout,
			'redirection' => 5,
			'user-agent'  => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
			'headers'     => array_merge(
				array(
					'Accept'          => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8',
					'Accept-Language' => 'en-US,en;q=0.9',
				),
				is_array( $extra_headers ) ? $extra_headers : array()
			),
			'sslverify'   => true,
		)
	);
}

/**
 * Decode HTML entities in scraped text.
 */
function savestory_decode_meta( $value ) {
	$value = html_entity_decode( (string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( str_replace( array( '\\n', '\\/' ), array( "\n", '/' ), $value ) );
}


/**
 * Run a shell command and return stdout.
 *
 * @return array{code:int,stdout:string,stderr:string}
 */
function savestory_run_cmd( $command, $timeout = 60 ) {
	if ( ! function_exists( 'proc_open' ) ) {
		return array( 'code' => 1, 'stdout' => '', 'stderr' => 'Process execution is disabled on this server.' );
	}

	$descriptors = array(
		0 => array( 'pipe', 'r' ),
		1 => array( 'pipe', 'w' ),
		2 => array( 'pipe', 'w' ),
	);

	try {
		$process = @proc_open( $command, $descriptors, $pipes );
	} catch ( Throwable $e ) {
		return array( 'code' => 1, 'stdout' => '', 'stderr' => $e->getMessage() );
	}

	if ( ! is_resource( $process ) ) {
		return array( 'code' => 1, 'stdout' => '', 'stderr' => 'Unable to start process.' );
	}

	fclose( $pipes[0] );
	stream_set_blocking( $pipes[1], false );
	stream_set_blocking( $pipes[2], false );

	$stdout  = '';
	$stderr  = '';
	$started = time();

	while ( true ) {
		$status = @proc_get_status( $process );
		$stdout .= (string) @stream_get_contents( $pipes[1] );
		$stderr .= (string) @stream_get_contents( $pipes[2] );
		if ( ! is_array( $status ) || empty( $status['running'] ) ) {
			break;
		}
		if ( ( time() - $started ) > $timeout ) {
			@proc_terminate( $process, 9 );
			break;
		}
		usleep( 80000 );
	}

	$stdout .= (string) @stream_get_contents( $pipes[1] );
	$stderr .= (string) @stream_get_contents( $pipes[2] );
	fclose( $pipes[1] );
	fclose( $pipes[2] );
	$code = @proc_close( $process );

	return array(
		'code'   => (int) $code,
		'stdout' => (string) $stdout,
		'stderr' => (string) $stderr,
	);
}


/**
 * Standard photo-post payload.
 */
function savestory_photo_payload( $shortcode, $normalized_url, $photos, $caption = '', $uploader = '', $title = '' ) {
	if ( ! $photos ) {
		return null;
	}
	return array(
		'success'              => true,
		'media_type'           => 'photo',
		'shortcode'            => $shortcode,
		'title'                => $title ? $title : ( $uploader ? 'Instagram Photo by ' . $uploader : 'Instagram Photo (' . $shortcode . ')' ),
		'caption'              => $caption,
		'uploader'             => $uploader,
		'audio_title'          => $uploader ? 'Photo by @' . ltrim( $uploader, '@' ) : 'Instagram Photo',
		'thumbnail'            => $photos[0]['url'],
		'photos'               => $photos,
		'is_carousel'          => count( $photos ) > 1,
		'photo_count'          => count( $photos ),
		'both_qualities'       => array(),
		'video_only_qualities' => array(),
		'audio_qualities'      => array(),
		'original_url'         => $normalized_url,
	);
}

/**
 * Convert an Instagram shortcode to a numeric media id.
 */
function savestory_shortcode_to_media_id( $shortcode ) {
	$alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-_';
	$id       = 0;
	$length   = strlen( $shortcode );
	for ( $i = 0; $i < $length; $i++ ) {
		$pos = strpos( $alphabet, $shortcode[ $i ] );
		if ( false === $pos ) {
			return '';
		}
		$id = ( $id * 64 ) + $pos;
	}
	return (string) $id;
}

/**
 * Ask Instagram whether a media id exists (public ruling API).
 *
 * @return string ok|not_found|unknown
 */
function savestory_instagram_ruling( $shortcode ) {
	$media_id = savestory_shortcode_to_media_id( $shortcode );
	if ( ! $media_id ) {
		return 'unknown';
	}
	$response = savestory_http_get(
		'https://www.instagram.com/api/v1/web/get_ruling_for_content/?content_type=MEDIA&target_id=' . rawurlencode( $media_id ),
		15,
		array(
			'X-IG-WWW-Claim'   => '0',
			'Accept'           => 'application/json',
			'X-Requested-With' => 'XMLHttpRequest',
		)
	);
	if ( is_wp_error( $response ) ) {
		return 'unknown';
	}
	$code = (int) wp_remote_retrieve_response_code( $response );
	$body = (string) wp_remote_retrieve_body( $response );
	$data = json_decode( $body, true );
	if ( is_array( $data ) && isset( $data['status'] ) && 'ok' === $data['status'] ) {
		return 'ok';
	}
	if ( 404 === $code || ( is_array( $data ) && false !== strpos( strtolower( $body ), 'cannot be found' ) ) ) {
		return 'not_found';
	}
	return 'unknown';
}

/**
 * One quality row helper.
 */
function savestory_quality_row( $id, $format, $name, $description ) {
	$height = (int) $format['height'];
	$width  = (int) $format['width'];
	return array(
		'id'            => $id,
		'format_id'     => $format['format_id'],
		'name'          => $name,
		'quality_label' => $height > 0 ? $height . 'p' : 'Best Available',
		'resolution'    => $width ? $width . 'x' . $height : 'Original',
		'description'   => $description,
		'filesize'      => $format['filesize'],
		'direct_url'    => $format['url'],
	);
}

/**
 * Collect unique photo URLs from Instagram HTML.
 */
function savestory_collect_html_photos( $html, $primary = '' ) {
	$urls = array();
	if ( $primary ) {
		$urls[] = $primary;
	}
	if ( preg_match_all( '/"display_url"\s*:\s*"([^"]+)"/i', $html, $matches ) ) {
		foreach ( $matches[1] as $url ) {
			$urls[] = savestory_decode_meta( str_replace( '\\/', '/', $url ) );
		}
	}
	if ( preg_match_all( '#https?://[^"\']+(?:fbcdn\.net|cdninstagram\.com)/[^"\']+\.(?:jpg|jpeg|png|webp)[^"\']*#i', $html, $matches ) ) {
		foreach ( $matches[0] as $url ) {
			$clean = savestory_decode_meta( str_replace( array( '\\/', '&amp;' ), array( '/', '&' ), $url ) );
			if ( false !== strpos( $clean, 's150x150' ) || false !== strpos( $clean, '/rsrc.php/' ) ) {
				continue;
			}
			$urls[] = $clean;
		}
	}

	$photos = array();
	$seen   = array();
	foreach ( $urls as $url ) {
		$base = strtok( $url, '?' );
		if ( ! $base || isset( $seen[ $base ] ) ) {
			continue;
		}
		$seen[ $base ] = true;
		$index           = count( $photos ) + 1;
		$photos[]        = array(
			'id'          => 'photo_' . $index,
			'index'       => $index,
			'url'         => $url,
			'preview_url' => $url,
			'width'       => 1080,
			'height'      => 1350,
			'description' => 'Slide ' . $index . ' - Full Resolution JPG',
		);
	}
	return $photos;
}

/**
 * Return first regex capture from a list of patterns.
 */
function savestory_first_match( $html, $patterns ) {
	foreach ( $patterns as $pattern ) {
		if ( preg_match( $pattern, $html, $match ) && ! empty( $match[1] ) ) {
			return $match[1];
		}
	}
	return '';
}

/**
 * Public profile photos (photo downloader can accept a profile URL).
 */
function savestory_extract_profile_photos( $username ) {
	$username = preg_replace( '/[^A-Za-z0-9._]/', '', (string) $username );
	if ( '' === $username ) {
		return array(
			'success'    => false,
			'error_type' => 'INVALID_URL',
			'error'      => 'Please enter a valid public Instagram username or photo URL.',
		);
	}

	$photos   = array();
	$uploader = $username;
	$caption  = '';
	$title    = '@' . $username;

	$response = savestory_http_get(
		'https://www.instagram.com/api/v1/users/web_profile_info/?username=' . rawurlencode( $username ),
		20,
		array(
			'Accept'           => 'application/json',
			'Referer'          => 'https://www.instagram.com/' . $username . '/',
			'X-Requested-With' => 'XMLHttpRequest',
		)
	);

	if ( ! is_wp_error( $response ) ) {
		$body = (string) wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );
		$user = is_array( $data ) ? ( $data['data']['user'] ?? null ) : null;
		if ( is_array( $user ) ) {
			if ( ! empty( $user['is_private'] ) ) {
				return array(
					'success'    => false,
					'error_type' => 'PRIVATE_ACCOUNT_REEL',
					'error'      => 'This Instagram account is private. Private account photos cannot be downloaded.',
				);
			}
			$uploader = $user['username'] ?? $username;
			$full     = $user['full_name'] ?? '';
			$title    = $full ? $full . ' (@' . $uploader . ')' : '@' . $uploader;
			$caption  = isset( $user['biography'] ) ? (string) $user['biography'] : '';

			$hd = $user['profile_pic_url_hd'] ?? ( $user['profile_pic_url'] ?? '' );
			if ( $hd ) {
				$photos[] = array(
					'id'          => 'photo_profile',
					'index'       => 1,
					'url'         => $hd,
					'preview_url' => $hd,
					'width'       => 1080,
					'height'      => 1080,
					'description' => 'Profile Picture - Full Resolution JPG',
				);
			}

			$edges = $user['edge_owner_to_timeline_media']['edges'] ?? array();
			foreach ( $edges as $edge ) {
				$node = $edge['node'] ?? null;
				if ( ! is_array( $node ) ) {
					continue;
				}
				$children = $node['edge_sidecar_to_children']['edges'] ?? array();
				if ( $children ) {
					foreach ( $children as $child_edge ) {
						$child = $child_edge['node'] ?? null;
						if ( ! is_array( $child ) || ! empty( $child['is_video'] ) ) {
							continue;
						}
						$img = $child['display_url'] ?? '';
						if ( $img ) {
							$photos[] = savestory_profile_photo_item( $img, $child, count( $photos ) + 1 );
						}
					}
				} elseif ( empty( $node['is_video'] ) ) {
					$img = $node['display_url'] ?? '';
					if ( $img ) {
						$photos[] = savestory_profile_photo_item( $img, $node, count( $photos ) + 1 );
					}
				}
				if ( count( $photos ) >= 12 ) {
					break;
				}
			}
		}
	}

	if ( ! $photos ) {
		$profile_json_urls = array(
			'https://www.instagram.com/' . rawurlencode( $username ) . '/?__a=1&__d=dis',
			'https://www.instagram.com/' . rawurlencode( $username ) . '/?__a=1',
		);
		foreach ( $profile_json_urls as $json_url ) {
			if ( $photos ) {
				break;
			}
			$json_resp = savestory_http_get( $json_url, 20, array( 'Accept' => 'application/json' ) );
			if ( is_wp_error( $json_resp ) ) {
				continue;
			}
			$body = (string) wp_remote_retrieve_body( $json_resp );
			$data = json_decode( $body, true );
			$user = is_array( $data ) ? ( $data['graphql']['user'] ?? $data['user'] ?? ( $data['data']['user'] ?? null ) ) : null;
			if ( is_array( $user ) ) {
				$full = $user['full_name'] ?? '';
				$title = $full ? $full . ' (@' . ( $user['username'] ?? $username ) . ')' : '@' . ( $user['username'] ?? $username );
				$caption = isset( $user['biography'] ) ? (string) $user['biography'] : '';
				$picked = savestory_profile_user_picture( $user, $username );
				if ( ! empty( $picked['pic'] ) ) {
					$photos[] = array(
						'id'          => 'photo_1',
						'index'       => 1,
						'url'         => $picked['pic'],
						'preview_url' => $picked['pic'],
						'width'       => (int) ( $picked['width'] ?? 1080 ),
						'height'      => (int) ( $picked['height'] ?? 1080 ),
						'description' => 'Profile Picture - Full Resolution JPG',
					);
				}
			}
		}

		if ( ! $photos ) {
			$html_resp = savestory_http_get( 'https://www.instagram.com/' . $username . '/' );
			if ( ! is_wp_error( $html_resp ) ) {
				$html  = (string) wp_remote_retrieve_body( $html_resp );
				$image = savestory_first_match(
					$html,
					array(
						'/property="og:image"\s+content="([^"]+)"/i',
						'/"profile_pic_url_hd"\s*:\s*"([^"]+)"/i',
						'/"profile_pic_url"\s*:\s*"([^"]+)"/i',
						'/profile_pic_url_hd\s*:\s*"([^"]+)"/i',
					)
				);
				$image = savestory_decode_meta( str_replace( '\\/', '/', $image ) );
				$og_title = savestory_decode_meta(
					savestory_first_match( $html, array( '/property="og:title"\s+content="([^"]*)"/is' ) )
				);
				$og_desc = savestory_decode_meta(
					savestory_first_match( $html, array( '/property="og:description"\s+content="([^"]*)"/is' ) )
				);
				if ( $og_title ) {
					$title = trim( preg_split( '/•/', $og_title )[0] );
				}
				if ( $og_desc ) {
					$caption = $og_desc;
				}
				if ( $image ) {
					$photos[] = array(
						'id'          => 'photo_1',
						'index'       => 1,
						'url'         => $image,
						'preview_url' => $image,
						'width'       => 1080,
						'height'      => 1080,
						'description' => 'Profile Picture - Full Resolution JPG',
					);
				}
				$photos = array_merge( $photos, savestory_collect_html_photos( $html ) );
			}
		}
	}

	$unique = array();
	$seen   = array();
	foreach ( $photos as $photo ) {
		$base = strtok( $photo['url'], '?' );
		if ( isset( $seen[ $base ] ) ) {
			continue;
		}
		$seen[ $base ]     = true;
		$photo['index']    = count( $unique ) + 1;
		$photo['id']       = 'photo_' . $photo['index'];
		$unique[]          = $photo;
	}

	if ( ! $unique ) {
		$browser_pic = savestory_browser_profile_image( $username );
		if ( $browser_pic ) {
			$unique[] = array(
				'id'          => 'photo_1',
				'index'       => 1,
				'url'         => $browser_pic,
				'preview_url' => $browser_pic,
				'width'       => 1080,
				'height'      => 1080,
				'description' => 'Profile Picture - Full Resolution JPG',
			);
		}
	}

	if ( ! $unique ) {
		return array(
			'success'    => false,
			'error_type' => 'REEL_NOT_ACCESSIBLE',
			'error'      => 'Unable to load photos from this public profile. Please try a direct photo post URL, or try again later.',
		);
	}

	$payload = savestory_photo_payload(
		$username,
		'https://www.instagram.com/' . $username . '/',
		array_slice( $unique, 0, 12 ),
		$caption,
		$uploader,
		$title
	);
	if ( $payload ) {
		$payload['audio_title'] = 'Public photos from @' . ltrim( $uploader, '@' );
	}
	return $payload;
}

/**
 * Pick HD profile picture fields from an Instagram user object.
 */
function savestory_profile_user_picture( $user, $fallback_username ) {
	$uploader = $user['username'] ?? $fallback_username;
	$full     = $user['full_name'] ?? '';
	$title    = $full ? $full . ' (@' . $uploader . ')' : '@' . $uploader;
	$hd_info  = is_array( $user['hd_profile_pic_url_info'] ?? null ) ? $user['hd_profile_pic_url_info'] : array();
	$versions = is_array( $user['hd_profile_pic_versions'] ?? null ) ? $user['hd_profile_pic_versions'] : array();
	$pic      = $hd_info['url'] ?? '';
	$width    = (int) ( $hd_info['width'] ?? 1080 );
	$height   = (int) ( $hd_info['height'] ?? 1080 );
	if ( ! $pic && $versions ) {
		$best = null;
		$best_w = 0;
		foreach ( $versions as $version ) {
			$w = (int) ( $version['width'] ?? 0 );
			if ( ! empty( $version['url'] ) && $w >= $best_w ) {
				$best   = $version;
				$best_w = $w;
			}
		}
		if ( $best ) {
			$pic    = $best['url'];
			$width  = (int) ( $best['width'] ?? 1080 );
			$height = (int) ( $best['height'] ?? 1080 );
		}
	}
	if ( ! $pic ) {
		$pic = $user['profile_pic_url_hd'] ?? ( $user['profile_pic_url'] ?? '' );
	}
	return array(
		'pic'      => $pic,
		'uploader' => $uploader,
		'title'    => $title,
		'width'    => $width ? $width : 1080,
		'height'   => $height ? $height : 1080,
	);
}

/**
 * Last-resort browser fallback for public profile images.
 * Instagram often blocks raw HTTP requests for public profile metadata while a real browser still renders the page successfully.
 */
function savestory_browser_profile_image( $username ) {
	$username = (string) $username;
	if ( '' === trim( $username ) ) {
		return '';
	}

	$profile_url = 'https://www.instagram.com/' . rawurlencode( $username ) . '/';
	$user_agent  = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36';
	$chrome_bins = array(
		'/usr/bin/google-chrome',
		'/usr/bin/google-chrome-stable',
		'/usr/bin/chromium',
		'/usr/bin/chromium-browser',
		'/snap/bin/chromium',
		'/opt/google/chrome/chrome',
	);

	foreach ( $chrome_bins as $browser_bin ) {
		if ( ! is_executable( $browser_bin ) ) {
			continue;
		}

		$cmd = escapeshellarg( $browser_bin )
			. ' --headless --disable-gpu --no-sandbox --disable-dev-shm-usage --user-agent=' . escapeshellarg( $user_agent )
			. ' --dump-dom ' . escapeshellarg( $profile_url ) . ' 2>/dev/null';
		$run = savestory_run_cmd( $cmd, 30 );
		$html = is_array( $run ) ? (string) ( $run['stdout'] ?? '' ) : '';
		if ( '' === trim( $html ) ) {
			continue;
		}

		$image = savestory_decode_meta(
			str_replace(
				'\\/',
				'/',
				savestory_first_match(
					$html,
					array(
						'/property="og:image"\s+content="([^"]+)"/i',
						'/"profile_pic_url_hd"\s*:\s*"([^"]+)"/i',
						'/"profile_pic_url"\s*:\s*"([^"]+)"/i',
						'/profile_pic_url_hd\s*:\s*"([^"]+)"/i',
					)
				)
			)
		);
		if ( $image ) {
			return $image;
		}
	}

	$node_bin = trim( (string) shell_exec( 'command -v node || command -v nodejs || true' ) );
	if ( '' !== $node_bin ) {
		$script = __DIR__ . '/savestory-profile-probe.js';
		$script_body = <<<'JS'
const { chromium } = require('playwright');
(async () => {
  const target = process.argv[2];
  if (!target) process.exit(1);
  const browser = await chromium.launch({ headless: true, args: ['--no-sandbox', '--disable-dev-shm-usage'] });
  const page = await browser.newPage({ userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', viewport: { width: 1440, height: 1200 } });
  try {
    await page.goto(target, { waitUntil: 'domcontentloaded', timeout: 40000 });
    await page.waitForTimeout(3000);
    const result = await page.evaluate(() => {
      const fromMeta = document.querySelector('meta[property="og:image"]')?.getAttribute('content') || '';
      const scripts = Array.from(document.scripts).map((s) => s.textContent || '').join('\n');
      const patterns = [
        /"profile_pic_url_hd"\s*:\s*"([^"]+)"/i,
        /"profile_pic_url"\s*:\s*"([^"]+)"/i,
        /property="og:image"\s+content="([^"]+)"/i,
      ];
      for (const pattern of patterns) {
        const match = scripts.match(pattern) || (fromMeta ? [null, fromMeta] : null);
        if (match && match[1]) return match[1].replace(/\\\//g, '/');
      }
      return fromMeta ? fromMeta.replace(/\\\//g, '/') : '';
    });
    if (result) console.log(result);
  } finally {
    await browser.close();
  }
})();
JS;
		@file_put_contents( $script, $script_body );
		if ( is_file( $script ) ) {
			$cmd = escapeshellarg( $node_bin ) . ' ' . escapeshellarg( $script ) . ' ' . escapeshellarg( $profile_url ) . ' 2>/dev/null';
			$run = savestory_run_cmd( $cmd, 30 );
			if ( is_array( $run ) ) {
				$output = trim( (string) ( $run['stdout'] ?? '' ) );
				if ( '' !== $output ) {
					return $output;
				}
			}
		}
	}

	return '';
}

/**
 * HD profile picture only (Profile Picture Viewer).
 * Mirrors zip extractor.py profile branch: username or profile URL → og:image / HD pic.
 */
function savestory_extract_profile_picture( $username ) {
	$username = preg_replace( '/[^A-Za-z0-9._]/', '', (string) $username );
	if ( '' === $username ) {
		return array(
			'success'    => false,
			'error_type' => 'INVALID_URL',
			'error'      => 'Invalid input. Please enter a valid Instagram username or profile link.',
		);
	}

	$pic      = '';
	$uploader = $username;
	$caption  = '';
	$title    = '@' . $username;
	$width    = 1080;
	$height   = 1080;

	$try_profiles = array(
		'https://www.instagram.com/' . $username . '/',
		'https://instagram.com/' . $username,
	);
	foreach ( $try_profiles as $try ) {
		$meta = savestory_cardyb_extract( $try );
		if ( ! is_array( $meta ) ) {
			continue;
		}
		$from_cardyb = savestory_cardyb_media_url( isset( $meta['image'] ) ? $meta['image'] : '' );
		if ( ! $from_cardyb ) {
			continue;
		}
		$pic = $from_cardyb;
		if ( ! empty( $meta['title'] ) && false === stripos( (string) $meta['title'], 'Log in' ) && 'Instagram' !== trim( (string) $meta['title'] ) ) {
			$title = trim( preg_split( '/•/', (string) $meta['title'] )[0] );
		}
		if ( ! empty( $meta['description'] ) ) {
			$caption = (string) $meta['description'];
		}
		if ( preg_match( '/s(\d+)x(\d+)/i', $pic, $sz ) ) {
			$width  = (int) $sz[1];
			$height = (int) $sz[2];
		}
		break;
	}

	$app_headers = array(
		'User-Agent' => 'Instagram 192.168.2.4.117 Android (33/13; 420dpi; 1080x2400; Google; Pixel 6; oriole; oriole; en_US; 458229237)',
		'Accept'     => '*/*',
		'X-IG-App-ID' => '567067343352427',
	);
	$ig_headers = array(
		'User-Agent'       => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
		'X-IG-App-ID'      => '936619743392459',
		'X-ASBD-ID'        => '359341',
		'Accept'           => 'application/json',
		'Referer'          => 'https://www.instagram.com/' . $username . '/',
		'Origin'           => 'https://www.instagram.com',
		'X-Requested-With' => 'XMLHttpRequest',
	);

	$feed_urls = array(
		'https://i.instagram.com/api/v1/feed/user/' . rawurlencode( $username ) . '/username/?count=1',
		'https://www.instagram.com/api/v1/feed/user/' . rawurlencode( $username ) . '/username/?count=1',
	);
	foreach ( $feed_urls as $feed_url ) {
		if ( $pic ) {
			break;
		}
		$feed = savestory_http_get(
			$feed_url,
			20,
			array_merge(
				$app_headers,
				array(
					'Referer' => 'https://www.instagram.com/' . $username . '/',
				)
			)
		);
		if ( is_wp_error( $feed ) ) {
			continue;
		}
		$feed_data = json_decode( (string) wp_remote_retrieve_body( $feed ), true );
		$feed_user = is_array( $feed_data ) ? ( $feed_data['items'][0]['user'] ?? ( $feed_data['user'] ?? null ) ) : null;
		if ( ! is_array( $feed_user ) ) {
			continue;
		}
		if ( ! empty( $feed_user['is_private'] ) ) {
			return array(
				'success'    => false,
				'error_type' => 'PRIVATE_ACCOUNT_REEL',
				'error'      => 'This Instagram account is private. Private profile pictures cannot be viewed here.',
			);
		}
		$picked = savestory_profile_user_picture( $feed_user, $username );
		if ( $picked['pic'] ) {
			$pic      = $picked['pic'];
			$uploader = $picked['uploader'];
			$title    = $picked['title'];
			$width    = $picked['width'] ? $picked['width'] : 150;
			$height   = $picked['height'] ? $picked['height'] : 150;
			if ( false !== strpos( $pic, 's150x150' ) ) {
				$width  = 150;
				$height = 150;
			}
		}
	}

	$api_urls = array(
		'https://www.instagram.com/api/v1/users/web_profile_info/?username=' . rawurlencode( $username ),
		'https://i.instagram.com/api/v1/users/web_profile_info/?username=' . rawurlencode( $username ),
	);

	foreach ( $api_urls as $api_url ) {
		if ( $pic ) {
			break;
		}
		$response = savestory_http_get(
			$api_url,
			20,
			array_merge(
				$ig_headers,
				array(
					'Referer' => 'https://www.instagram.com/' . $username . '/',
				)
			)
		);
		if ( is_wp_error( $response ) ) {
			continue;
		}
		$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		$user = is_array( $data ) ? ( $data['data']['user'] ?? null ) : null;
		if ( ! is_array( $user ) ) {
			continue;
		}
		if ( ! empty( $user['is_private'] ) ) {
			return array(
				'success'    => false,
				'error_type' => 'PRIVATE_ACCOUNT_REEL',
				'error'      => 'This Instagram account is private. Private profile pictures cannot be viewed here.',
			);
		}
		$uploader = $user['username'] ?? $username;
		$full     = $user['full_name'] ?? '';
		$title    = $full ? $full . ' (@' . $uploader . ')' : '@' . $uploader;
		$caption  = isset( $user['biography'] ) ? (string) $user['biography'] : '';
		$picked   = savestory_profile_user_picture( $user, $username );
		if ( $picked['pic'] ) {
			$pic      = $picked['pic'];
			$uploader = $picked['uploader'];
			$title    = $picked['title'];
			$width    = $picked['width'];
			$height   = $picked['height'];
			break;
		}
	}

	if ( ! $pic ) {
		$json_urls = array(
			'https://www.instagram.com/' . rawurlencode( $username ) . '/?__a=1&__d=dis',
			'https://www.instagram.com/' . rawurlencode( $username ) . '/?__a=1',
		);
		foreach ( $json_urls as $json_url ) {
			if ( $pic ) {
				break;
			}
			$json_resp = savestory_http_get( $json_url, 20, array( 'Accept' => 'application/json' ) );
			if ( is_wp_error( $json_resp ) ) {
				continue;
			}
			$data = json_decode( (string) wp_remote_retrieve_body( $json_resp ), true );
			$user = is_array( $data ) ? ( $data['graphql']['user'] ?? $data['user'] ?? ( $data['data']['user'] ?? null ) ) : null;
			if ( ! is_array( $user ) ) {
				continue;
			}
			$uploader = $user['username'] ?? $username;
			$full     = $user['full_name'] ?? '';
			$title    = $full ? $full . ' (@' . $uploader . ')' : '@' . $uploader;
			$caption  = isset( $user['biography'] ) ? (string) $user['biography'] : '';
			$picked   = savestory_profile_user_picture( $user, $username );
			if ( ! empty( $picked['pic'] ) ) {
				$pic    = $picked['pic'];
				$width  = (int) ( $picked['width'] ?? 1080 );
				$height = (int) ( $picked['height'] ?? 1080 );
			}
		}
	}

	if ( ! $pic ) {
		$html_resp = savestory_http_get( 'https://www.instagram.com/' . $username . '/' );
		if ( ! is_wp_error( $html_resp ) ) {
			$html = (string) wp_remote_retrieve_body( $html_resp );
			$pic  = savestory_decode_meta(
				str_replace(
					'\\/',
					'/',
					savestory_first_match(
						$html,
						array(
							'/property="og:image"\s+content="([^"]+)"/i',
							'/"profile_pic_url_hd"\s*:\s*"([^"]+)"/i',
							'/"profile_pic_url"\s*:\s*"([^"]+)"/i',
							'/profile_pic_url_hd\s*:\s*"([^"]+)"/i',
						)
					)
				)
			);
			$og_title = savestory_decode_meta(
				savestory_first_match( $html, array( '/property="og:title"\s+content="([^"]*)"/is' ) )
			);
			$og_desc = savestory_decode_meta(
				savestory_first_match( $html, array( '/property="og:description"\s+content="([^"]*)"/is' ) )
			);
			if ( $og_title ) {
				$title = trim( preg_split( '/•/', $og_title )[0] );
			}
			if ( $og_desc ) {
				$caption = $og_desc;
			}
		}
	}


	if ( ! $pic ) {
		$browser_pic = savestory_browser_profile_image( $username );
		if ( $browser_pic && false === strpos( $browser_pic, '/rsrc.php/' ) ) {
			$pic = $browser_pic;
		}
	}

	if ( ! $pic ) {
		return array(
			'success'    => false,
			'error_type' => 'REEL_NOT_ACCESSIBLE',
			'error'      => 'Unable to load this profile picture. Please check the username and try again.',
		);
	}

	$photos = array(
		array(
			'id'          => 'photo_1',
			'index'       => 1,
			'url'         => $pic,
			'preview_url' => $pic,
			'width'       => $width,
			'height'      => $height,
			'description' => 'Profile Picture - Full Resolution JPG',
		),
	);

	$payload = savestory_photo_payload(
		$username,
		'https://www.instagram.com/' . $username . '/',
		$photos,
		$caption,
		$uploader,
		$title
	);
	if ( $payload ) {
		$payload['audio_title'] = 'HD profile picture';
	}
	return $payload;
}

/**
 * One photo row from a profile media node.
 */
function savestory_profile_photo_item( $url, $node, $index ) {
	$dims = $node['dimensions'] ?? array();
	return array(
		'id'          => 'photo_' . $index,
		'index'       => $index,
		'url'         => $url,
		'preview_url' => $url,
		'width'       => (int) ( $dims['width'] ?? 1080 ),
		'height'      => (int) ( $dims['height'] ?? 1350 ),
		'description' => 'Slide ' . $index . ' - Full Resolution JPG',
	);
}

/**
 * Fetch a public page through r.jina.ai (bypasses Threads login wall).
 */
function savestory_jina_get( $url, $as_html = false ) {
	if ( ! preg_match( '#^https://#i', (string) $url ) ) {
		return '';
	}
	$target = str_replace( '@', '%40', (string) $url );
	$jina   = 'https://r.jina.ai/' . $target;
	$headers = array(
		'User-Agent' => 'Mozilla/5.0',
		'Accept'     => '*/*',
	);
	if ( $as_html ) {
		$headers['X-Return-Format'] = 'html';
	}
	$args_list = array(
		array(
			'timeout'     => 28,
			'redirection' => 5,
			'headers'     => $headers,
			'sslverify'   => true,
		),
		array(
			'timeout'     => 28,
			'redirection' => 5,
			'headers'     => $headers,
			'sslverify'   => false,
		),
	);
	foreach ( $args_list as $args ) {
		$response = wp_remote_get( $jina, $args );
		if ( is_wp_error( $response ) ) {
			continue;
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = (string) wp_remote_retrieve_body( $response );
		if ( $code >= 200 && $code < 400 && $body && savestory_jina_body_is_useful( $body ) ) {
			return $body;
		}
	}

	if ( function_exists( 'curl_init' ) ) {
		$ch = curl_init( $jina );
		$hdr = array( 'User-Agent: ' . $headers['User-Agent'], 'Accept: */*' );
		if ( $as_html ) {
			$hdr[] = 'X-Return-Format: html';
		}
		curl_setopt_array(
			$ch,
			array(
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_TIMEOUT        => 28,
				CURLOPT_HTTPHEADER     => $hdr,
				CURLOPT_SSL_VERIFYPEER => false,
			)
		);
		$body = curl_exec( $ch );
		$code = (int) curl_getinfo( $ch, CURLINFO_HTTP_CODE );
		curl_close( $ch );
		if ( $code >= 200 && $code < 400 && is_string( $body ) && savestory_jina_body_is_useful( $body ) ) {
			return $body;
		}
	}
	return '';
}

/**
 * Ignore Jina captcha / empty-page stubs.
 */
function savestory_jina_body_is_useful( $body ) {
	$body = (string) $body;
	if ( strlen( $body ) < 800 ) {
		return false;
	}
	if ( preg_match( '/Just a moment\.\.\./i', $body ) ) {
		return false;
	}
	if ( preg_match( '/page is gone|maybe requiring CAPTCHA/i', $body ) && ! preg_match( '/video_versions|\.mp4/i', $body ) ) {
		return false;
	}
	return true;
}

/**
 * Decode JSON-style escapes in scraped Threads HTML.
 */
function savestory_threads_unescape_json_text( $text ) {
	$text = str_replace( array( '\\/', '&amp;' ), array( '/', '&' ), (string) $text );
	$text = preg_replace_callback(
		'/\\\\u([0-9a-fA-F]{4})/',
		function ( $m ) {
			$char = mb_convert_encoding( pack( 'H*', $m[1] ), 'UTF-8', 'UCS-2BE' );
			return ( false === $char || '' === $char ) ? '' : $char;
		},
		$text
	);
	return $text;
}

/**
 * Decode escaped Threads CDN URLs from JSON / HTML.
 */
function savestory_threads_clean_url( $url ) {
	$url = savestory_threads_unescape_json_text( $url );
	if ( preg_match( '/\\\\u[0-9a-fA-F]{4}/', $url ) ) {
		$decoded = json_decode( '"' . $url . '"' );
		if ( is_string( $decoded ) && $decoded ) {
			$url = $decoded;
		}
	}
	return savestory_decode_meta( $url );
}

/**
 * Whether a CDN image is a profile thumb / static asset, not post media.
 */
function savestory_threads_is_junk_image( $url ) {
	if ( ! $url ) {
		return true;
	}
	if ( false !== strpos( $url, '/rsrc.php/' ) ) {
		return true;
	}
	if ( preg_match( '/t51\.2885-19|s150x150|s206x206|profile_pic|profile.?picture/i', $url ) ) {
		return true;
	}
	return false;
}

/**
 * MP4s from the target post's video_versions (skip null blocks; ignore related threads).
 */
function savestory_threads_urls_from_video_versions_json( $block ) {
	$decoded = json_decode( $block, true );
	if ( ! is_array( $decoded ) ) {
		$decoded = json_decode( savestory_threads_unescape_json_text( $block ), true );
	}

	$urls = array();
	$seen = array();
	if ( is_array( $decoded ) ) {
		foreach ( $decoded as $item ) {
			$raw = is_array( $item ) && ! empty( $item['url'] ) ? $item['url'] : '';
			if ( ! $raw ) {
				continue;
			}
			$clean = savestory_threads_clean_url( $raw );
			if ( ! $clean || ! savestory_is_allowed_media_host( $clean ) || ! preg_match( '/\.mp4(\?|$)/i', $clean ) ) {
				continue;
			}
			$base = strtok( $clean, '?' );
			if ( ! $base || isset( $seen[ $base ] ) ) {
				continue;
			}
			$seen[ $base ] = true;
			$urls[]        = $clean;
		}
	}

	if ( $urls ) {
		return $urls;
	}

	$unescaped = savestory_threads_unescape_json_text( $block );
	if ( preg_match_all( '#https://[^\s"\'<>]+\.mp4[^\s"\'<>]*#i', $unescaped, $found ) ) {
		foreach ( $found[0] as $raw ) {
			$clean = savestory_threads_clean_url( $raw );
			if ( ! $clean || ! savestory_is_allowed_media_host( $clean ) ) {
				continue;
			}
			$base = strtok( $clean, '?' );
			if ( ! $base || isset( $seen[ $base ] ) ) {
				continue;
			}
			$seen[ $base ] = true;
			$urls[]        = $clean;
		}
	}
	return $urls;
}

/**
 * MP4s from the target post only. If the first video_versions is null, this is a photo post.
 */
function savestory_threads_first_video_urls( $html ) {
	$html = (string) $html;
	if ( preg_match( '/Related threads/i', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		$html = substr( $html, 0, $m[0][1] );
	}

	if ( preg_match( '/"video_versions":(\[.*?\]|null)/s', $html, $match ) ) {
		if ( 'null' === $match[1] ) {
			return array();
		}
		return savestory_threads_urls_from_video_versions_json( $match[1] );
	}

	$urls = array();
	$seen = array();
	if ( preg_match_all( '/property="og:video(?::secure_url)?"\s+content="([^"]+)"/i', $html, $vm ) ) {
		foreach ( $vm[1] as $raw ) {
			$clean = savestory_threads_clean_url( $raw );
			if ( ! $clean || ! savestory_is_allowed_media_host( $clean ) || ! preg_match( '/\.mp4(\?|$)/i', $clean ) ) {
				continue;
			}
			$base = strtok( $clean, '?' );
			if ( ! $base || isset( $seen[ $base ] ) ) {
				continue;
			}
			$seen[ $base ] = true;
			$urls[]        = $clean;
		}
	}
	return $urls;
}

/**
 * Decode a JSON array starting at $needle inside scraped HTML.
 */
function savestory_threads_json_array_at( $html, $needle ) {
	$pos = strpos( (string) $html, $needle );
	if ( false === $pos ) {
		return null;
	}
	$start = strpos( $html, '[', $pos );
	if ( false === $start ) {
		return null;
	}
	$len    = strlen( $html );
	$depth  = 0;
	$in_str = false;
	$esc    = false;
	for ( $i = $start; $i < $len; $i++ ) {
		$ch = $html[ $i ];
		if ( $in_str ) {
			if ( $esc ) {
				$esc = false;
				continue;
			}
			if ( '\\' === $ch ) {
				$esc = true;
				continue;
			}
			if ( '"' === $ch ) {
				$in_str = false;
			}
			continue;
		}
		if ( '"' === $ch ) {
			$in_str = true;
			continue;
		}
		if ( '[' === $ch ) {
			$depth++;
			continue;
		}
		if ( ']' === $ch ) {
			$depth--;
			if ( 0 === $depth ) {
				$json    = substr( $html, $start, $i - $start + 1 );
				$decoded = json_decode( $json, true );
				if ( ! is_array( $decoded ) ) {
					$decoded = json_decode( savestory_threads_unescape_json_text( $json ), true );
				}
				return is_array( $decoded ) ? $decoded : null;
			}
		}
	}
	return null;
}

/**
 * Highest-resolution still from an image_versions2 candidate list.
 */
function savestory_threads_best_candidate_url( $item ) {
	if ( ! is_array( $item ) ) {
		return '';
	}
	$cands = array();
	if ( isset( $item['image_versions2']['candidates'] ) && is_array( $item['image_versions2']['candidates'] ) ) {
		$cands = $item['image_versions2']['candidates'];
	}
	$best   = '';
	$best_w = -1;
	foreach ( $cands as $cand ) {
		if ( ! is_array( $cand ) || empty( $cand['url'] ) ) {
			continue;
		}
		$clean = savestory_threads_clean_url( $cand['url'] );
		if ( ! $clean || ! savestory_is_allowed_media_host( $clean ) || savestory_threads_is_junk_image( $clean ) ) {
			continue;
		}
		$width = isset( $cand['width'] ) ? (int) $cand['width'] : 0;
		if ( $width >= $best_w ) {
			$best   = $clean;
			$best_w = $width;
		}
	}
	return $best;
}

/**
 * Every still from the first carousel_media block of this post.
 */
function savestory_threads_carousel_images( $html ) {
	$html = (string) $html;
	if ( preg_match( '/Related threads/i', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		$html = substr( $html, 0, $m[0][1] );
	}
	$items = savestory_threads_json_array_at( $html, '"carousel_media":' );
	if ( ! is_array( $items ) || ! $items ) {
		return array();
	}
	$images = array();
	$seen   = array();
	foreach ( $items as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}
		$media_type = isset( $item['media_type'] ) ? (int) $item['media_type'] : 1;
		if ( 2 === $media_type ) {
			continue;
		}
		$url = savestory_threads_best_candidate_url( $item );
		if ( ! $url ) {
			continue;
		}
		$base = strtok( $url, '?' );
		if ( ! $base || isset( $seen[ $base ] ) ) {
			continue;
		}
		$seen[ $base ] = true;
		$images[]      = $url;
	}
	return $images;
}

/**
 * Direct .mp4 URLs in post HTML/markdown (same post only).
 */
function savestory_threads_mp4_urls_from_text( $html ) {
	$html = savestory_threads_unescape_json_text( (string) $html );
	$urls = array();
	$seen = array();
	if ( preg_match_all( '#https://[^\s"\'<>]+\.mp4[^\s"\'<>]*#i', $html, $found ) ) {
		foreach ( $found[0] as $raw ) {
			$clean = savestory_threads_clean_url( $raw );
			if ( ! $clean || ! savestory_is_allowed_media_host( $clean ) ) {
				continue;
			}
			$base = strtok( $clean, '?' );
			if ( ! $base || isset( $seen[ $base ] ) ) {
				continue;
			}
			$seen[ $base ] = true;
			$urls[]        = $clean;
		}
	}
	return $urls;
}

/**
 * Prefer a progressive playable MP4 (type 101 / t16) over DASH fragments.
 */
function savestory_threads_best_video( $urls ) {
	$pool = array();
	foreach ( $urls as $url ) {
		if ( preg_match( '/[?&]oh=/', $url ) ) {
			$pool[] = $url;
		}
	}
	if ( ! $pool ) {
		$pool = $urls;
	}
	foreach ( $pool as $url ) {
		if ( preg_match( '#/t16/|/m84/#i', $url ) ) {
			return $url;
		}
	}
	return $pool[0];
}

/**
 * Post photos from Jina markdown/HTML, stopping at related threads.
 */
function savestory_threads_images_from_text( $text ) {
	$text = (string) $text;
	if ( preg_match( '/Related threads/i', $text, $m, PREG_OFFSET_CAPTURE ) ) {
		$text = substr( $text, 0, $m[0][1] );
	}

	$found = array();
	if ( preg_match_all( '#https://[^\s\)"\']+\.(?:jpg|jpeg|webp)[^\s\)"\']*#i', $text, $matches ) ) {
		$found = $matches[0];
	}

	$images = array();
	$seen   = array();
	foreach ( $found as $raw ) {
		$clean = savestory_threads_clean_url( $raw );
		if ( savestory_threads_is_junk_image( $clean ) || ! savestory_is_allowed_media_host( $clean ) ) {
			continue;
		}
		$base = strtok( $clean, '?' );
		if ( ! $base || isset( $seen[ $base ] ) ) {
			continue;
		}
		$seen[ $base ] = true;
		$images[]      = $clean;
	}

	$carousel = array();
	foreach ( $images as $img ) {
		if ( false !== strpos( $img, 't51.82787-15' ) ) {
			$carousel[] = $img;
		}
	}
	if ( $carousel ) {
		return $carousel;
	}

	$photos = array();
	foreach ( $images as $img ) {
		if ( preg_match( '/t15\.|video_default_cover_frame|efg=.*video/i', $img ) ) {
			continue;
		}
		$photos[] = $img;
	}
	return $photos;
}

/**
 * Cover frame for a Threads video (poster only, not a downloadable photo).
 */
function savestory_threads_video_thumb( $text, $fallback = '' ) {
	$text = (string) $text;
	if ( preg_match( '/Related threads/i', $text, $m, PREG_OFFSET_CAPTURE ) ) {
		$text = substr( $text, 0, $m[0][1] );
	}
	if ( preg_match( '#https://[^\s\)"\']+(?:t15\.|video_default_cover_frame)[^\s\)"\']+\.(?:jpg|jpeg|webp)[^\s\)"\']*#i', $text, $mm ) ) {
		$clean = savestory_threads_clean_url( $mm[0] );
		if ( $clean && savestory_is_allowed_media_host( $clean ) ) {
			return $clean;
		}
	}
	return $fallback;
}

/**
 * Cardyb unfurl for canonical Threads URL / caption.
 */
function savestory_cardyb_extract( $url ) {
	$url = trim( (string) $url );
	if ( ! preg_match( '#^https://#i', $url ) ) {
		return null;
	}
	$response = wp_remote_get(
		'https://cardyb.bsky.app/v1/extract?url=' . rawurlencode( $url ),
		array(
			'timeout' => 20,
			'headers' => array(
				'User-Agent' => 'Mozilla/5.0',
				'Accept'     => 'application/json',
			),
		)
	);
	if ( is_wp_error( $response ) ) {
		return null;
	}
	$decoded = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $decoded ) || ! empty( $decoded['error'] ) ) {
		return null;
	}
	return $decoded;
}

/**
 * Unwrap cardyb/og image to a direct CDN URL.
 */
function savestory_cardyb_media_url( $raw ) {
	$raw = (string) $raw;
	if ( '' === $raw ) {
		return '';
	}
	if ( preg_match( '#[?&]url=([^&]+)#', $raw, $im ) ) {
		$raw = rawurldecode( $im[1] );
	}
	$clean = savestory_decode_meta( str_replace( '\\/', '/', $raw ) );
	if ( ! $clean || false !== strpos( $clean, '/rsrc.php/' ) ) {
		return '';
	}
	if ( function_exists( 'savestory_is_allowed_media_host' ) && ! savestory_is_allowed_media_host( $clean ) ) {
		return '';
	}
	return $clean;
}

/**
 * Cardyb unfurl for canonical Threads URL / caption.
 */
function savestory_threads_unfurl_meta( $normalized_url, $shortcode ) {
	$try_urls = array(
		'https://www.threads.com/share/' . $shortcode . '/',
		$normalized_url,
		'https://www.threads.net/t/' . $shortcode,
		'https://www.threads.com/t/' . $shortcode,
	);
	foreach ( $try_urls as $try ) {
		$decoded = savestory_cardyb_extract( $try );
		if ( is_array( $decoded ) && ( ! empty( $decoded['image'] ) || ! empty( $decoded['url'] ) ) ) {
			return $decoded;
		}
	}
	return null;
}

/**
 * Video result payload for a Threads post.
 */
function savestory_threads_video_payload( $shortcode, $normalized_url, $video_url, $thumb, $caption, $uploader ) {
	$uploader = $uploader ? $uploader : 'threads_user';
	return array(
		'success'              => true,
		'media_type'           => 'video',
		'shortcode'            => $shortcode,
		'title'                => 'threads_user' !== $uploader ? 'Threads Post by @' . $uploader : 'Threads Video (' . $shortcode . ')',
		'caption'              => $caption,
		'uploader'             => $uploader,
		'audio_title'          => 'threads_user' !== $uploader ? 'Original Audio - ' . $uploader : 'Threads Audio',
		'duration'             => 0,
		'preview_url'          => $video_url,
		'thumbnail'            => $thumb,
		'photos'               => array(),
		'both_qualities'       => array(
			array(
				'id'            => 'both_hd',
				'raw_quality'   => 'hd',
				'name'          => 'HD Video + Audio',
				'quality_label' => 'Original',
				'format'        => 'MP4',
				'resolution'    => 'Original',
				'description'   => 'Full Threads video with original sound',
				'direct_url'    => $video_url,
				'file_ext'      => 'mp4',
			),
		),
		'video_only_qualities' => array(
			array(
				'id'            => 'video_only_hd',
				'raw_quality'   => 'hd',
				'name'          => 'HD Video (No Sound)',
				'quality_label' => 'Original (Mute)',
				'format'        => 'MP4',
				'resolution'    => 'Original',
				'description'   => 'Threads video without audio track',
				'direct_url'    => $video_url,
				'file_ext'      => 'mp4',
			),
		),
		'audio_qualities'      => array(),
		'original_url'         => $normalized_url,
	);
}

/**
 * Photo / album payload for a Threads post.
 */
function savestory_threads_photo_payload( $shortcode, $normalized_url, $images, $caption, $uploader ) {
	$photos = array();
	foreach ( array_values( $images ) as $i => $img ) {
		$photos[] = array(
			'id'          => 'photo_' . ( $i + 1 ),
			'index'       => $i + 1,
			'url'         => $img,
			'preview_url' => $img,
			'width'       => 1080,
			'height'      => 1350,
			'description' => 'Threads Photo ' . ( $i + 1 ) . ' - Full Resolution JPG',
		);
	}
	$uploader = $uploader ? $uploader : 'threads_user';
	$title    = 'threads_user' !== $uploader ? 'Threads Photo by @' . $uploader : 'Threads Photo';
	if ( count( $photos ) > 1 ) {
		$title .= ' (' . count( $photos ) . ' Photos)';
	}
	$payload = savestory_photo_payload( $shortcode, $normalized_url, $photos, $caption, $uploader, $title );
	if ( $payload ) {
		$payload['audio_title'] = 'threads_user' !== $uploader ? 'Photo by @' . $uploader : 'Threads Photo';
	}
	return $payload;
}

/**
 * Threads post extract. Uses Jina reader so video posts return MP4, albums return every image.
 */
function savestory_extract_threads_info( $normalized_url, $shortcode ) {
	$meta       = savestory_threads_unfurl_meta( $normalized_url, $shortcode );
	$canonical  = $normalized_url;
	$caption    = '';
	$title      = '';
	$uploader   = '';
	$og_image   = '';
	$real_code  = $shortcode;

	if ( is_array( $meta ) ) {
		if ( ! empty( $meta['url'] ) ) {
			$canonical = (string) $meta['url'];
		}
		$caption = isset( $meta['description'] ) ? (string) $meta['description'] : '';
		$title   = isset( $meta['title'] ) ? (string) $meta['title'] : '';
		if ( ! empty( $meta['image'] ) ) {
			$og_image = (string) $meta['image'];
			if ( preg_match( '#[?&]url=([^&]+)#', $og_image, $im ) ) {
				$og_image = savestory_decode_meta( rawurldecode( $im[1] ) );
			}
			$og_image = savestory_threads_clean_url( $og_image );
		}
	}

	if ( $title && preg_match( '/\(@([A-Za-z0-9_.-]+)\)/', $title, $um ) ) {
		$uploader = $um[1];
	} elseif ( preg_match( '#threads\.(?:net|com)/@([A-Za-z0-9_.-]+)#i', $canonical, $um ) ) {
		$uploader = $um[1];
	}
	if ( preg_match( '#/(?:post|t)/([A-Za-z0-9_-]+)#i', $canonical, $cm ) ) {
		$real_code = $cm[1];
	}

	$try_pages = array_unique(
		array_filter(
			array(
				$normalized_url,
				'https://www.threads.com/share/' . $shortcode . '/',
				$canonical,
				$uploader ? 'https://www.threads.com/@' . $uploader . '/post/' . $real_code : '',
				'https://www.threads.com/t/' . $real_code,
				'https://www.threads.net/t/' . $real_code,
			)
		)
	);

	$jina_html = '';
	$jina_md   = '';
	foreach ( $try_pages as $page ) {
		if ( ! preg_match( '#^https://#i', $page ) ) {
			continue;
		}
		$html = savestory_jina_get( $page, true );
		$md   = savestory_jina_get( $page, false );
		if ( $html || $md ) {
			$jina_html = $html;
			$jina_md   = $md;
			$car       = savestory_threads_carousel_images( $html );
			$imgs      = $car ? $car : savestory_threads_images_from_text( $html ? $html : $md );
			$vids      = savestory_threads_first_video_urls( $html );
			if ( $car || count( $imgs ) > 1 ) {
				break;
			}
			if ( $imgs && ! $vids ) {
				break;
			}
			if ( $vids ) {
				break;
			}
		}
	}

	$images = savestory_threads_carousel_images( $jina_html );
	if ( ! $images ) {
		$html_images = savestory_threads_images_from_text( $jina_html );
		$md_images   = savestory_threads_images_from_text( $jina_md );
		$images      = count( $html_images ) >= count( $md_images ) ? $html_images : $md_images;
	}
	$videos = savestory_threads_first_video_urls( $jina_html );
	if ( ! $videos ) {
		$videos = savestory_threads_first_video_urls( $jina_md );
	}
	if ( ! $caption && $jina_md && preg_match( '/Markdown Content:\s*(.*)$/s', $jina_md, $capm ) ) {
		$block = $capm[1];
		if ( preg_match( '/Related threads/i', $block, $rm, PREG_OFFSET_CAPTURE ) ) {
			$block = substr( $block, 0, $rm[0][1] );
		}
		$block = preg_replace( '/!\[[^\]]*\]\([^)]+\)/', '', $block );
		$block = preg_replace( '/\[[^\]]*\]\([^)]+\)/', '', $block );
		$block = trim( preg_replace( '/\s+/', "\n", strip_tags( $block ) ) );
		if ( $block ) {
			$caption = $block;
		}
	}

	if ( $images && ( count( $images ) > 1 || ! $videos ) ) {
		return savestory_threads_photo_payload( $real_code, $normalized_url, $images, $caption, $uploader );
	}

	if ( $videos ) {
		$video = savestory_threads_best_video( $videos );
		$thumb = savestory_threads_video_thumb( $jina_md . "\n" . $jina_html, $og_image );
		return savestory_threads_video_payload( $real_code, $normalized_url, $video, $thumb, $caption, $uploader );
	}

	if ( $images ) {
		return savestory_threads_photo_payload( $real_code, $normalized_url, $images, $caption, $uploader );
	}

	$fallback = savestory_extract_threads_via_html_scrape( $normalized_url, $real_code, $caption, $uploader );
	if ( is_array( $fallback ) && ! empty( $fallback['success'] ) ) {
		return $fallback;
	}

	if ( $og_image && savestory_is_allowed_media_host( $og_image ) && ! savestory_threads_is_junk_image( $og_image ) ) {
		if ( preg_match( '/\.mp4(\?|$)/i', $og_image ) ) {
			return savestory_threads_video_payload( $real_code, $normalized_url, $og_image, $og_image, $caption, $uploader );
		}
		return savestory_threads_photo_payload( $real_code, $normalized_url, array( $og_image ), $caption, $uploader );
	}

	return array(
		'success'    => false,
		'error_type' => 'REEL_NOT_ACCESSIBLE',
		'error'      => 'Unable to fetch this Threads post. Please make sure the post is public and the URL is correct.',
	);
}

/**
 * Direct Threads HTML scrape (often a login wall; last-ditch fallback).
 */
function savestory_extract_threads_via_html_scrape( $normalized_url, $shortcode, $caption = '', $uploader = '' ) {
	$pages = array(
		$normalized_url,
		'https://www.threads.com/t/' . $shortcode,
		'https://www.threads.net/t/' . $shortcode . '/',
		'https://www.threads.com/share/' . $shortcode . '/',
	);

	$html      = '';
	$final_url = $normalized_url;
	foreach ( $pages as $page ) {
		$response = savestory_http_get( $page, 20 );
		if ( is_wp_error( $response ) ) {
			continue;
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = (string) wp_remote_retrieve_body( $response );
		if ( $code >= 200 && $code < 400 && $body ) {
			$html      = $body;
			$final_url = $page;
			if ( preg_match( '/og:video|og:image|video_versions|\.mp4/i', $html ) ) {
				break;
			}
		}
	}
	if ( ! $html ) {
		return null;
	}

	$videos = savestory_threads_first_video_urls( $html );
	if ( ! $videos && preg_match_all( '/property="og:video(?::secure_url)?"\s+content="([^"]+)"/i', $html, $vm ) ) {
		foreach ( $vm[1] as $vid ) {
			$clean = savestory_threads_clean_url( $vid );
			if ( $clean && savestory_is_allowed_media_host( $clean ) ) {
				$videos[] = $clean;
			}
		}
	}

	$images = savestory_threads_carousel_images( $html );
	if ( ! $images ) {
		$images = savestory_threads_images_from_text( $html );
	}
	if ( ! $images && preg_match_all( '/property="og:image"\s+content="([^"]+)"/i', $html, $im ) ) {
		foreach ( $im[1] as $img ) {
			$clean = savestory_threads_clean_url( $img );
			if ( $clean && ! savestory_threads_is_junk_image( $clean ) && savestory_is_allowed_media_host( $clean ) ) {
				$images[] = $clean;
			}
		}
	}

	if ( ! $caption ) {
		$caption = savestory_decode_meta(
			savestory_first_match(
				$html,
				array(
					'/property="og:description"\s+content="([^"]*)"/is',
					'/name="description"\s+content="([^"]*)"/is',
				)
			)
		);
	}
	if ( ! $uploader ) {
		$title = savestory_decode_meta(
			savestory_first_match( $html, array( '/property="og:title"\s+content="([^"]*)"/is' ) )
		);
		if ( $title && preg_match( '/\(@([A-Za-z0-9_.-]+)\)/', $title, $um ) ) {
			$uploader = $um[1];
		} elseif ( preg_match( '#threads\.(?:net|com)/@([A-Za-z0-9_.-]+)#i', $final_url, $um ) ) {
			$uploader = $um[1];
		}
	}

	if ( $images && ( count( $images ) > 1 || ! $videos ) ) {
		return savestory_threads_photo_payload( $shortcode, $normalized_url, $images, $caption, $uploader );
	}
	if ( $videos ) {
		$video = savestory_threads_best_video( $videos );
		$thumb = savestory_threads_video_thumb( $html, ! empty( $images[0] ) ? $images[0] : '' );
		return savestory_threads_video_payload( $shortcode, $normalized_url, $video, $thumb, $caption, $uploader );
	}
	if ( $images ) {
		return savestory_threads_photo_payload( $shortcode, $normalized_url, $images, $caption, $uploader );
	}
	return null;
}

/**
 * Kept for callers; full extract now lives in savestory_extract_threads_info().
 */
function savestory_extract_threads_via_unfurl( $normalized_url, $shortcode ) {
	return savestory_extract_threads_info( $normalized_url, $shortcode );
}

/**
 * Main extract orchestrator.
 */
function savestory_extract_reel_info( $url, $tool = '' ) {
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 );
	}
	list( $normalized, $result, $type ) = savestory_normalize_instagram_url( $url );
	if ( ! $normalized ) {
		$error = $result;
		if ( 'profile' === $tool ) {
			$error = 'Invalid input. Please enter a valid Instagram username or profile link.';
		} elseif ( 'threads' === $tool ) {
			$error = 'Please enter a valid Threads post URL.';
		} elseif ( 'photo' === $tool ) {
			$error = 'Please enter a valid Instagram photo URL.';
		} else {
			$error = 'Please enter a valid Instagram Reel URL';
		}
		return array(
			'success'    => false,
			'error_type' => 'INVALID_URL',
			'error'      => $error,
		);
	}

	if ( 'profile' === $tool && 'profile' !== $type ) {
		return array(
			'success'    => false,
			'error_type' => 'INVALID_URL',
			'error'      => 'Invalid input. Please enter a valid Instagram username or profile link.',
		);
	}

	if ( 'threads' === $tool && 'threads' !== $type ) {
		return array(
			'success'    => false,
			'error_type' => 'INVALID_URL',
			'error'      => 'Please enter a valid Threads post URL.',
		);
	}

	if ( 'threads' === $type ) {
		$threads = savestory_extract_threads_info( $normalized, $result );
		if ( is_array( $threads ) && ! empty( $threads['success'] ) ) {
			return savestory_attach_proxy_urls( $threads );
		}
		return is_array( $threads ) ? $threads : array(
			'success'    => false,
			'error_type' => 'REEL_NOT_ACCESSIBLE',
			'error'      => 'Unable to fetch this Threads post. Please make sure the post is public and the URL is correct.',
		);
	}

	if ( 'profile' === $type ) {
		if ( 'profile' === $tool ) {
			$picture = savestory_extract_profile_picture( $result );
			if ( is_array( $picture ) && ! empty( $picture['success'] ) ) {
				return savestory_attach_proxy_urls( $picture );
			}
			if ( is_array( $picture ) ) {
				return $picture;
			}
		}
		if ( 'photo' === $tool ) {
			$profile = savestory_extract_profile_photos( $result );
			if ( is_array( $profile ) && ! empty( $profile['success'] ) ) {
				return savestory_attach_proxy_urls( $profile );
			}
			if ( is_array( $profile ) ) {
				return $profile;
			}
		}
		return array(
			'success'    => false,
			'error_type' => 'INVALID_URL',
			'error'      => 'Please paste a public Instagram photo post URL, or a public profile URL on the Photo Downloader.',
		);
	}

	// 1. Standalone VPS Extractor Service (Primary).
	$vps = savestory_vps_extract_reel( $normalized, $result );
	if ( is_array( $vps ) && ! empty( $vps['success'] ) ) {
		if ( function_exists( 'savestory_instagram_debug_enabled' ) && savestory_instagram_debug_enabled() ) {
			error_log( 'savestory_ig PATH ts=' . gmdate( 'c' ) . ' backend=vps shortcode=' . $result );
		}
		return savestory_attach_proxy_urls( $vps );
	}
	if ( is_array( $vps ) ) {
		return $vps;
	}
	return savestory_instagram_error_payload( 'UNKNOWN', $tool );
}

/**
 * User-facing message when the post cannot be found.
 */
function savestory_extract_not_found_message( $tool ) {
	if ( 'photo' === $tool ) {
		return 'This Instagram photo could not be found. Please check the link and make sure the post is public.';
	}
	if ( 'mp3' === $tool ) {
		return 'This Instagram video could not be found. Please check the link and make sure the post is public.';
	}
	return 'This Instagram Reel could not be found. Please check the link and make sure the post is public.';
}

/**
 * User-facing message when extract backends all fail.
 */
function savestory_extract_unavailable_message( $tool ) {
	if ( 'photo' === $tool ) {
		return 'Unable to retrieve this photo. The post may be private, removed, or temporarily unavailable.';
	}
	if ( 'mp3' === $tool ) {
		return 'Unable to retrieve this video for MP3 conversion. The post may be private, removed, or Instagram may be blocking this server.';
	}
	if ( 'video' === $tool ) {
		return 'Unable to retrieve this video. The post may be private, removed, or Instagram may be blocking this server.';
	}
	return 'Unable to process this Reel. The post may be private, removed, or Instagram may be blocking this server. Please try again.';
}

/**
 * Build an admin-ajax URL with safely encoded query values.
 */
function savestory_build_ajax_url( $args ) {
	$pairs = array();
	foreach ( $args as $key => $value ) {
		if ( null === $value || '' === $value ) {
			continue;
		}
		$pairs[] = rawurlencode( (string) $key ) . '=' . rawurlencode( (string) $value );
	}
	return admin_url( 'admin-ajax.php' ) . '?' . implode( '&', $pairs );
}

/**
 * Store a CDN URL behind a short token so proxy/download GET URLs stay small.
 */
function savestory_media_token_store( $url ) {
	$url = savestory_sanitize_media_url( $url );
	if ( ! $url ) {
		return '';
	}
	$token = wp_generate_password( 20, false, false );
	set_transient( 'ss_media_' . $token, $url, 30 * MINUTE_IN_SECONDS );
	return $token;
}

/**
 * Resolve a stored media token.
 */
function savestory_media_token_get( $token ) {
	$token = preg_replace( '/[^A-Za-z0-9]/', '', (string) $token );
	if ( ! $token ) {
		return '';
	}
	$url = get_transient( 'ss_media_' . $token );
	return is_string( $url ) ? savestory_sanitize_media_url( $url ) : '';
}

/**
 * Wrap preview / download URLs with this site's proxy.
 */
function savestory_attach_proxy_urls( $data ) {
	$nonce = wp_create_nonce( 'savestory_reel' );

	if ( ! empty( $data['preview_url'] ) ) {
		$mid = savestory_media_token_store( $data['preview_url'] );
		$data['preview_stream'] = savestory_build_ajax_url(
			array(
				'action' => 'savestory_proxy',
				'nonce'  => $nonce,
				'mid'    => $mid,
			)
		);
	}

	if ( ! empty( $data['preview_url'] ) || ! empty( $data['audio_preview_url'] ) ) {
		$audio_src = ! empty( $data['audio_preview_url'] ) ? $data['audio_preview_url'] : $data['preview_url'];
		$aid = savestory_media_token_store( $audio_src );
		$data['audio_preview_stream'] = savestory_build_ajax_url(
			array(
				'action' => 'savestory_proxy',
				'nonce'  => $nonce,
				'mid'    => $aid,
				'type'   => 'audio',
			)
		);
	}

	if ( ! empty( $data['thumbnail'] ) ) {
		$tid = savestory_media_token_store( $data['thumbnail'] );
		$data['thumbnail'] = savestory_build_ajax_url(
			array(
				'action' => 'savestory_proxy',
				'nonce'  => $nonce,
				'mid'    => $tid,
			)
		);
	}

	if ( ! empty( $data['photos'] ) && is_array( $data['photos'] ) ) {
		foreach ( $data['photos'] as $i => $photo ) {
			$raw = $photo['url'] ?? ( $photo['preview_url'] ?? '' );
			if ( ! $raw ) {
				continue;
			}
			$index        = isset( $photo['index'] ) ? (int) $photo['index'] : ( $i + 1 );
			$is_threads   = ! empty( $data['original_url'] ) && preg_match( '#threads\.(?:net|com)#i', (string) $data['original_url'] );
			$photo_prefix = $is_threads ? 'threads_photo_' : 'instagram_photo_';
			$pid          = savestory_media_token_store( $raw );
			$data['photos'][ $i ]['proxy_url']    = savestory_build_ajax_url(
				array(
					'action' => 'savestory_proxy',
					'nonce'  => $nonce,
					'mid'    => $pid,
				)
			);
			$data['photos'][ $i ]['download_url'] = savestory_build_ajax_url(
				array(
					'action'   => 'savestory_proxy',
					'nonce'    => $nonce,
					'mid'      => $pid,
					'filename' => $photo_prefix . sanitize_file_name( $data['shortcode'] ?? 'post' ) . '_' . $index . '.jpg',
				)
			);
		}
	}

	foreach ( array( 'both_qualities', 'video_only_qualities', 'audio_qualities' ) as $group ) {
		if ( empty( $data[ $group ] ) || ! is_array( $data[ $group ] ) ) {
			continue;
		}
		foreach ( $data[ $group ] as $i => $item ) {
			$media_type = 'both';
			if ( 'video_only_qualities' === $group ) {
				$media_type = 'video_only';
			} elseif ( 'audio_qualities' === $group ) {
				$media_type = 'audio';
			}
			$sid = ! empty( $item['direct_url'] ) ? savestory_media_token_store( $item['direct_url'] ) : '';
			$data[ $group ][ $i ]['download_url'] = savestory_build_ajax_url(
				array(
					'action'     => 'savestory_download',
					'nonce'      => $nonce,
					'url'        => $data['original_url'],
					'quality'    => $item['raw_quality'] ?? 'hd',
					'media_type' => $media_type,
					'filename'   => sanitize_file_name( $data['shortcode'] ?? 'reel' ),
					'mid'        => $sid,
				)
			);
		}
	}

	return $data;
}

/**
 * REST extract handler.
 */
function savestory_rest_extract_reel( WP_REST_Request $request ) {
	try {
		$params = $request->get_json_params();
		if ( empty( $params ) ) {
			$params = $request->get_body_params();
		}
		$url  = isset( $params['url'] ) ? sanitize_text_field( $params['url'] ) : sanitize_text_field( $request->get_param( 'url' ) );
		$tool = isset( $params['tool'] ) ? sanitize_key( $params['tool'] ) : sanitize_key( $request->get_param( 'tool' ) );
		$data = savestory_extract_reel_info( $url, $tool );

		if ( ! empty( $data['success'] ) && function_exists( 'bf_track_successful_tool_use' ) ) {
			$op_id = ! empty( $data['shortcode'] ) ? ( 'extract_' . $data['shortcode'] ) : ( 'url_' . md5( $url ) );
			bf_track_successful_tool_use( ! empty( $tool ) ? $tool : 'instagram-reel-downloader', $op_id );
		}

		return rest_ensure_response( $data );
	} catch ( Throwable $e ) {
		error_log( 'savestory extract: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() );
		return rest_ensure_response(
			array(
				'success'    => false,
				'error_type' => 'SERVER_ERROR',
				'error'      => 'Unable to process this Reel on the server (' . $e->getMessage() . '). Please try again.',
			)
		);
	}
}

/**
 * AJAX extract handler.
 */
function savestory_ajax_extract_reel() {
	check_ajax_referer( 'savestory_reel', 'nonce' );
	$url  = isset( $_POST['url'] ) ? wp_unslash( $_POST['url'] ) : '';
	$tool = isset( $_POST['tool'] ) ? sanitize_key( wp_unslash( $_POST['tool'] ) ) : '';
	try {
		$data = savestory_extract_reel_info( $url, $tool );

		if ( ! empty( $data['success'] ) && function_exists( 'bf_track_successful_tool_use' ) ) {
			$op_id = ! empty( $data['shortcode'] ) ? ( 'extract_' . $data['shortcode'] ) : ( 'url_' . md5( $url ) );
			bf_track_successful_tool_use( ! empty( $tool ) ? $tool : 'instagram-reel-downloader', $op_id );
		}

		wp_send_json( $data );
	} catch ( Throwable $e ) {
		error_log( 'savestory extract ajax: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() );
		wp_send_json(
			array(
				'success'    => false,
				'error_type' => 'SERVER_ERROR',
				'error'      => 'A server error occurred while processing this link. Please try again.',
			)
		);
	}
}

/**
 * Download via yt-dlp (zip download_reel) or stream a direct source URL.
 */
function savestory_ajax_download_reel() {
	if ( ! wp_verify_nonce( isset( $_GET['nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['nonce'] ) ) : '', 'savestory_reel' ) ) {
		status_header( 403 );
		echo 'Invalid request.';
		exit;
	}

	savestory_cleanup_temp();

	$url        = isset( $_GET['url'] ) ? esc_url_raw( wp_unslash( $_GET['url'] ) ) : '';
	$source     = isset( $_GET['source'] ) ? savestory_sanitize_media_url( wp_unslash( $_GET['source'] ) ) : '';
	if ( ! $source && isset( $_GET['source_url'] ) ) {
		$source = savestory_sanitize_media_url( wp_unslash( $_GET['source_url'] ) );
	}
	if ( ! $source && ! empty( $_GET['mid'] ) ) {
		$source = savestory_media_token_get( sanitize_text_field( wp_unslash( $_GET['mid'] ) ) );
	}
	$quality    = isset( $_GET['quality'] ) ? sanitize_key( wp_unslash( $_GET['quality'] ) ) : 'hd';
	$media_type = isset( $_GET['media_type'] ) ? sanitize_key( wp_unslash( $_GET['media_type'] ) ) : 'both';
	$filename   = isset( $_GET['filename'] ) ? sanitize_file_name( wp_unslash( $_GET['filename'] ) ) : 'instagram_reel';

	if ( ! in_array( $quality, array( 'hd', 'medium', 'standard', 'hq' ), true ) ) {
		$quality = 'hd';
	}
	if ( ! in_array( $media_type, array( 'both', 'video_only', 'audio' ), true ) ) {
		$media_type = 'both';
	}

	list( $normalized, $shortcode, $type ) = savestory_normalize_instagram_url( $url );
	if ( ! $normalized || 'profile' === $type ) {
		status_header( 400 );
		echo 'Invalid Instagram URL.';
		exit;
	}

	$ext          = 'audio' === $media_type ? 'mp3' : 'mp4';
	$content_type = 'audio' === $media_type ? 'audio/mpeg' : 'video/mp4';
	$safe_name    = ( $filename ? $filename : ( 'threads' === $type ? 'threads_media' : 'instagram_reel' ) ) . '_' . $media_type . '_' . $quality . '.' . $ext;

	if ( function_exists( 'bf_track_successful_tool_use' ) ) {
		$dl_tool = ( 'audio' === $media_type ) ? 'instagram-to-mp3-converter' : ( ( 'threads' === $type ) ? 'threads-video-image-downloader' : 'instagram-video-downloader' );
		$op_id   = 'dl_' . ( $shortcode ? $shortcode : md5( $source ? $source : $url ) );
		bf_track_successful_tool_use( $dl_tool, $op_id );
	}

	if ( $source && savestory_is_allowed_media_host( $source ) && 'audio' !== $media_type ) {
		if ( 'video_only' === $media_type ) {
			$muted = savestory_strip_audio_with_ffmpeg( $source );
			if ( $muted ) {
				savestory_stream_local_file( $muted, $safe_name, $content_type, true );
				exit;
			}
		}
		savestory_stream_remote_attachment( $source, $safe_name, $content_type );
		exit;
	}

	if ( 'audio' === $media_type ) {
		// All MP3 conversions are delegated directly to Autopublix Scraper /downloaders/download
		if ( function_exists( 'savestory_vps_stream_audio' ) ) {
			$streamed = savestory_vps_stream_audio( $url, $source, $quality, $safe_name );
			if ( $streamed ) {
				exit;
			}
		}
	}

	status_header( 502 );
	echo 'Unable to prepare this download right now. Please try again.';
	exit;
}


/**
 * Strip audio from a remote video with ffmpeg.
 */
function savestory_strip_audio_with_ffmpeg( $source_url ) {
	$ffmpeg = savestory_find_ffmpeg();
	if ( ! $ffmpeg ) {
		return '';
	}
	$out     = savestory_temp_dir() . '/mute_' . time() . '.mp4';
	$headers = "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\nReferer: https://www.instagram.com/\r\n";
	$cmd     = escapeshellarg( $ffmpeg ) . ' -y -headers ' . escapeshellarg( $headers ) . ' -i ' . escapeshellarg( $source_url ) . ' -c copy -an ' . escapeshellarg( $out );
	savestory_run_cmd( $cmd, 60 );
	return ( file_exists( $out ) && filesize( $out ) > 0 ) ? $out : '';
}

/**
 * Stream a local file, then optionally delete it.
 */
function savestory_stream_local_file( $path, $filename, $content_type, $delete_after = false ) {
	if ( headers_sent() ) {
		return;
	}
	header( 'Content-Type: ' . $content_type );
	header( 'Content-Length: ' . filesize( $path ) );
	header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
	header( 'Cache-Control: no-cache' );
	header( 'X-Content-Type-Options: nosniff' );
	readfile( $path );
	if ( $delete_after ) {
		@unlink( $path );
	}
}

/**
 * Stream a remote media URL as an attachment (Node /api/proxy equivalent).
 */
function savestory_stream_remote_attachment( $url, $filename, $content_type ) {
	savestory_stream_remote( $url, $filename, $content_type, true );
}

/**
 * Proxy / stream remote media with Range + Instagram Referer.
 */
function savestory_ajax_proxy_media() {
	$nonce = isset( $_GET['nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'savestory_reel' ) ) {
		status_header( 403 );
		echo 'Invalid request.';
		exit;
	}

	$url = '';
	if ( ! empty( $_GET['mid'] ) ) {
		$url = savestory_media_token_get( sanitize_text_field( wp_unslash( $_GET['mid'] ) ) );
	}
	if ( ! $url && isset( $_GET['media'] ) ) {
		$url = savestory_sanitize_media_url( wp_unslash( $_GET['media'] ) );
	}
	if ( ! $url && isset( $_GET['url'] ) ) {
		$url = savestory_sanitize_media_url( wp_unslash( $_GET['url'] ) );
	}
	if ( ! $url || ! savestory_is_allowed_media_host( $url ) ) {
		status_header( 400 );
		echo 'Invalid media URL.';
		exit;
	}

	$filename  = isset( $_GET['filename'] ) ? sanitize_file_name( wp_unslash( $_GET['filename'] ) ) : '';
	$as_attach = ! empty( $filename );
	$type      = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';
	$fallback  = 'audio' === $type ? 'audio/mp4' : '';
	savestory_stream_remote( $url, $filename, $fallback, $as_attach );
	exit;
}

/**
 * Follow redirects and pipe remote bytes to the browser.
 */
function savestory_stream_remote( $url, $filename = '', $fallback_type = '', $as_attachment = false, $max_redirects = 5 ) {
	if ( ! function_exists( 'curl_init' ) ) {
		savestory_stream_remote_wp( $url, $filename, $fallback_type, $as_attachment );
		return;
	}

	$current = $url;
	for ( $i = 0; $i <= $max_redirects; $i++ ) {
		if ( ! savestory_is_allowed_media_host( $current ) ) {
			status_header( 400 );
			echo 'Blocked host.';
			return;
		}

		$req_headers = array(
			'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
			'Referer: https://www.threads.com/',
			'Origin: https://www.threads.com',
			'Accept: video/mp4,video/*,image/avif,image/webp,image/*,*/*;q=0.8',
		);
		if ( ! empty( $_SERVER['HTTP_RANGE'] ) ) {
			$req_headers[] = 'Range: ' . sanitize_text_field( wp_unslash( $_SERVER['HTTP_RANGE'] ) );
		}

		$ch     = curl_init( $current );
		$status = 0;
		$parsed = array();
		$sent   = false;

		curl_setopt_array(
			$ch,
			array(
				CURLOPT_FOLLOWLOCATION => false,
				CURLOPT_RETURNTRANSFER => false,
				CURLOPT_HEADER         => false,
				CURLOPT_TIMEOUT        => 90,
				CURLOPT_HTTPHEADER     => $req_headers,
				CURLOPT_SSL_VERIFYPEER => true,
			)
		);

		curl_setopt(
			$ch,
			CURLOPT_HEADERFUNCTION,
			function ( $ch, $header_line ) use ( &$status, &$parsed ) {
				if ( preg_match( '#^HTTP/\S+\s+(\d+)#', $header_line, $m ) ) {
					$status = (int) $m[1];
				} elseif ( false !== strpos( $header_line, ':' ) ) {
					list( $key, $value ) = explode( ':', $header_line, 2 );
					$parsed[ strtolower( trim( $key ) ) ] = trim( $value );
				}
				return strlen( $header_line );
			}
		);

		curl_setopt(
			$ch,
			CURLOPT_WRITEFUNCTION,
			function ( $ch, $chunk ) use ( &$sent, &$status, &$parsed, $filename, $fallback_type, $as_attachment ) {
				if ( $status >= 300 && $status < 400 ) {
					return strlen( $chunk );
				}
				if ( ! $sent ) {
					if ( $status < 200 || $status >= 400 ) {
						return 0;
					}
					$ctype = $parsed['content-type'] ?? ( $fallback_type ? $fallback_type : 'application/octet-stream' );
					if ( preg_match( '#text/html#i', $ctype ) ) {
						return 0;
					}
					if ( $as_attachment && $filename && preg_match( '/\.mp4$/i', $filename ) && ! preg_match( '#video/|octet-stream#i', $ctype ) ) {
						$ctype = $fallback_type ? $fallback_type : 'video/mp4';
					}
					if ( ! empty( $_GET['type'] ) && 'audio' === $_GET['type'] ) {
						$ctype = 'audio/mp4';
					}
					status_header( $status ? $status : 200 );
					header( 'Content-Type: ' . $ctype );
					header( 'Access-Control-Allow-Origin: *' );
					header( 'Cache-Control: ' . ( $as_attachment ? 'no-cache' : 'public, max-age=3600' ) );
					if ( ! empty( $parsed['content-length'] ) ) {
						header( 'Content-Length: ' . $parsed['content-length'] );
					}
					if ( ! empty( $parsed['accept-ranges'] ) ) {
						header( 'Accept-Ranges: ' . $parsed['accept-ranges'] );
					} else {
						header( 'Accept-Ranges: bytes' );
					}
					if ( ! empty( $parsed['content-range'] ) ) {
						header( 'Content-Range: ' . $parsed['content-range'] );
					}
					if ( $as_attachment && $filename ) {
						header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
					}
					$sent = true;
				}
				echo $chunk; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				return strlen( $chunk );
			}
		);

		$ok  = curl_exec( $ch );
		$err = curl_error( $ch );
		curl_close( $ch );

		if ( $status >= 300 && $status < 400 && ! empty( $parsed['location'] ) ) {
			$current = savestory_resolve_redirect( $current, $parsed['location'] );
			continue;
		}

		if ( $ok && $sent ) {
			return;
		}

		status_header( $status && $status >= 400 ? $status : 502 );
		echo $err ? 'Error fetching media.' : 'Error fetching media.';
		return;
	}

	status_header( 502 );
	echo 'Too many redirects.';
}

/**
 * Fallback remote stream when cURL is unavailable.
 */
function savestory_stream_remote_wp( $url, $filename, $fallback_type, $as_attachment ) {
	$response = wp_remote_get(
		$url,
		array(
			'timeout' => 60,
			'headers' => array(
				'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
				'Referer'    => 'https://www.instagram.com/',
			),
		)
	);
	if ( is_wp_error( $response ) ) {
		status_header( 502 );
		echo 'Error fetching media.';
		return;
	}
	$code = (int) wp_remote_retrieve_response_code( $response );
	status_header( $code ? $code : 200 );
	$ctype = wp_remote_retrieve_header( $response, 'content-type' );
	header( 'Content-Type: ' . ( $ctype ? $ctype : ( $fallback_type ? $fallback_type : 'application/octet-stream' ) ) );
	if ( $as_attachment && $filename ) {
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
	}
	echo wp_remote_retrieve_body( $response ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Parse raw HTTP response headers into a lowercase map.
 */
function savestory_parse_raw_headers( $raw ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\n|\r/', $raw ) as $line ) {
		if ( false === strpos( $line, ':' ) ) {
			continue;
		}
		list( $key, $value ) = explode( ':', $line, 2 );
		$out[ strtolower( trim( $key ) ) ] = trim( $value );
	}
	return $out;
}

/**
 * Resolve a possibly-relative redirect Location.
 */
function savestory_resolve_redirect( $current, $location ) {
	if ( preg_match( '#^https?://#i', $location ) ) {
		return $location;
	}
	$parts = wp_parse_url( $current );
	$base  = $parts['scheme'] . '://' . $parts['host'] . ( ! empty( $parts['port'] ) ? ':' . $parts['port'] : '' );
	if ( 0 === strpos( $location, '/' ) ) {
		return $base . $location;
	}
	return $base . '/' . ltrim( $location, '/' );
}
