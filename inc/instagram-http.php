<?php
/**
 * Instagram HTTP: residential proxy pool, browser headers, retries, logging, RPS cap.
 *
 * Credentials come from environment / wp-config only — never from this file.
 *
 * @package savestory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load KEY=VALUE pairs from a local .env if present (no extra packages).
 */
function savestory_load_dotenv() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;
	$candidates = array();
	if ( defined( 'ABSPATH' ) ) {
		$candidates[] = ABSPATH . '.env';
		$candidates[] = dirname( ABSPATH ) . '/.env';
	}
	$candidates[] = get_template_directory() . '/.env';
	foreach ( $candidates as $file ) {
		if ( ! $file || ! is_readable( $file ) ) {
			continue;
		}
		$lines = file( $file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
		if ( ! is_array( $lines ) ) {
			continue;
		}
		foreach ( $lines as $line ) {
			$line = trim( $line );
			if ( '' === $line || '#' === $line[0] ) {
				continue;
			}
			if ( ! preg_match( '/^([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(.*)$/', $line, $m ) ) {
				continue;
			}
			$key = $m[1];
			$val = trim( $m[2], " \t\"'" );
			if ( false === getenv( $key ) ) {
				putenv( $key . '=' . $val );
				$_ENV[ $key ] = $val;
			}
		}
		break;
	}
}

/**
 * Env or wp-config constant.
 */
function savestory_env( $name, $default = '' ) {
	savestory_load_dotenv();
	$const = 'SAVESTORY_' . $name;
	if ( defined( $const ) && '' !== constant( $const ) && null !== constant( $const ) ) {
		$val = constant( $const );
		return is_string( $val ) || is_numeric( $val ) ? (string) $val : $val;
	}
	if ( defined( $name ) && '' !== constant( $name ) ) {
		$val = constant( $name );
		return is_string( $val ) || is_numeric( $val ) ? (string) $val : $val;
	}
	$env = getenv( $name );
	if ( false !== $env && '' !== $env ) {
		return $env;
	}
	return $default;
}

/**
 * Whether this URL is an Instagram origin we must proxy.
 */
function savestory_is_instagram_origin( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	if ( '' === $host ) {
		return false;
	}
	return (bool) preg_match( '/(^|\.)instagram\.com$/', $host );
}

/**
 * Rotating desktop + mobile User-Agents (real browser strings).
 */
function savestory_instagram_user_agents() {
	return array(
		'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
		'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36',
		'Mozilla/5.0 (iPhone; CPU iPhone OS 17_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.2 Mobile/15E148 Safari/604.1',
		'Mozilla/5.0 (Linux; Android 14; SM-S918B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.6261.119 Mobile Safari/537.36',
		'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:123.0) Gecko/20100101 Firefox/123.0',
	);
}

/**
 * Proxy pool from env / wp-config / optional JSON file. No credentials in code.
 *
 * PROXY_POOL examples:
 *   host:port:user:pass|host2:port2:user2:pass2
 *   http://user:pass@host:port,http://user:pass@host2:port
 * Or JSON array of {host,port,username,password,scheme}
 */
function savestory_instagram_proxy_pool() {
	static $pool = null;
	if ( null !== $pool ) {
		return $pool;
	}
	$pool = array();

	if ( defined( 'SAVESTORY_PROXY_POOL' ) && is_array( SAVESTORY_PROXY_POOL ) ) {
		foreach ( SAVESTORY_PROXY_POOL as $row ) {
			$parsed = savestory_instagram_normalize_proxy( $row );
			if ( $parsed ) {
				$pool[] = $parsed;
			}
		}
	}

	$raw_pool = savestory_env( 'PROXY_POOL', '' );
	if ( is_string( $raw_pool ) && $raw_pool ) {
		$json = json_decode( $raw_pool, true );
		if ( is_array( $json ) ) {
			foreach ( $json as $row ) {
				$parsed = savestory_instagram_normalize_proxy( $row );
				if ( $parsed ) {
					$pool[] = $parsed;
				}
			}
		} else {
			foreach ( preg_split( '/[|,]/', $raw_pool ) as $chunk ) {
				$parsed = savestory_instagram_normalize_proxy( trim( $chunk ) );
				if ( $parsed ) {
					$pool[] = $parsed;
				}
			}
		}
	}

	$opt_pool = get_option( 'savestory_proxy_pool', '' );
	if ( is_array( $opt_pool ) ) {
		foreach ( $opt_pool as $row ) {
			$parsed = savestory_instagram_normalize_proxy( $row );
			if ( $parsed ) {
				$pool[] = $parsed;
			}
		}
	} elseif ( is_string( $opt_pool ) && $opt_pool ) {
		foreach ( preg_split( '/[\r\n|,]+/', $opt_pool ) as $chunk ) {
			$parsed = savestory_instagram_normalize_proxy( trim( $chunk ) );
			if ( $parsed ) {
				$pool[] = $parsed;
			}
		}
	}

	$json_file = get_template_directory() . '/inc/proxies.json';
	if ( is_readable( $json_file ) ) {
		$from_file = json_decode( (string) file_get_contents( $json_file ), true );
		if ( is_array( $from_file ) ) {
			foreach ( $from_file as $row ) {
				$parsed = savestory_instagram_normalize_proxy( $row );
				if ( $parsed ) {
					$pool[] = $parsed;
				}
			}
		}
	}

	$single = savestory_instagram_normalize_proxy(
		array(
			'host'     => savestory_env( 'PROXY_HOST', (string) get_option( 'savestory_proxy_host', '' ) ),
			'port'     => savestory_env( 'PROXY_PORT', (string) get_option( 'savestory_proxy_port', '' ) ),
			'username' => savestory_env( 'PROXY_USERNAME', (string) get_option( 'savestory_proxy_username', '' ) ),
			'password' => savestory_env( 'PROXY_PASSWORD', (string) get_option( 'savestory_proxy_password', '' ) ),
			'scheme'   => savestory_env( 'PROXY_SCHEME', (string) get_option( 'savestory_proxy_scheme', 'http' ) ),
		)
	);
	if ( $single ) {
		$pool[] = $single;
	}

	$dedup = array();
	$out   = array();
	foreach ( $pool as $p ) {
		$key = $p['host'] . ':' . $p['port'] . ':' . $p['username'];
		if ( isset( $dedup[ $key ] ) ) {
			continue;
		}
		$dedup[ $key ] = true;
		$out[]         = $p;
	}
	$pool = $out;
	return $pool;
}

/**
 * Normalize one proxy definition. Returns null if host/port missing.
 *
 * @param array|string $row
 * @return array|null
 */
function savestory_instagram_normalize_proxy( $row ) {
	if ( is_string( $row ) ) {
		$row = trim( $row );
		if ( '' === $row ) {
			return null;
		}
		if ( preg_match( '#^[a-z][a-z0-9+.-]*://#i', $row ) ) {
			$parts = wp_parse_url( $row );
			if ( empty( $parts['host'] ) ) {
				return null;
			}
			return array(
				'host'     => $parts['host'],
				'port'     => isset( $parts['port'] ) ? (string) $parts['port'] : '80',
				'username' => isset( $parts['user'] ) ? rawurldecode( $parts['user'] ) : '',
				'password' => isset( $parts['pass'] ) ? rawurldecode( $parts['pass'] ) : '',
				'scheme'   => isset( $parts['scheme'] ) ? strtolower( $parts['scheme'] ) : 'http',
			);
		}
		$bits = explode( ':', $row );
		if ( count( $bits ) >= 2 ) {
			return array(
				'host'     => $bits[0],
				'port'     => $bits[1],
				'username' => isset( $bits[2] ) ? $bits[2] : '',
				'password' => isset( $bits[3] ) ? implode( ':', array_slice( $bits, 3 ) ) : '',
				'scheme'   => 'http',
			);
		}
		return null;
	}
	if ( ! is_array( $row ) ) {
		return null;
	}
	$host = isset( $row['host'] ) ? trim( (string) $row['host'] ) : '';
	$port = isset( $row['port'] ) ? trim( (string) $row['port'] ) : '';
	if ( ! $host || ! $port ) {
		return null;
	}
	return array(
		'host'     => $host,
		'port'     => $port,
		'username' => isset( $row['username'] ) ? (string) $row['username'] : '',
		'password' => isset( $row['password'] ) ? (string) $row['password'] : '',
		'scheme'   => isset( $row['scheme'] ) && $row['scheme'] ? strtolower( (string) $row['scheme'] ) : 'http',
	);
}

/**
 * Random proxy from the pool. $exclude_label skips the one that just failed.
 */
function savestory_instagram_pick_proxy( $exclude_label = '' ) {
	$pool = savestory_instagram_proxy_pool();
	if ( ! $pool ) {
		return null;
	}
	$candidates = array();
	foreach ( $pool as $p ) {
		if ( $exclude_label && savestory_instagram_proxy_label( $p ) === $exclude_label ) {
			continue;
		}
		$candidates[] = $p;
	}
	if ( ! $candidates ) {
		$candidates = $pool;
	}
	return $candidates[ random_int( 0, count( $candidates ) - 1 ) ];
}


/**
 * Build a proxy URL for cURL / yt-dlp.
 */
function savestory_instagram_proxy_url( array $p ) {
	$scheme = in_array( $p['scheme'], array( 'http', 'https', 'socks5', 'socks5h', 'socks4' ), true ) ? $p['scheme'] : 'http';
	$auth   = '';
	if ( $p['username'] !== '' ) {
		$auth = rawurlencode( $p['username'] );
		if ( $p['password'] !== '' ) {
			$auth .= ':' . rawurlencode( $p['password'] );
		}
		$auth .= '@';
	}
	return $scheme . '://' . $auth . $p['host'] . ':' . $p['port'];
}

/**
 * Safe label for logs (no password).
 */
function savestory_instagram_proxy_label( $p ) {
	if ( ! $p ) {
		return 'direct';
	}
	return $p['scheme'] . '://' . $p['host'] . ':' . $p['port'];
}

/**
 * Cap Instagram origin RPS across concurrent visitors.
 */
function savestory_instagram_throttle() {
	$max = (int) savestory_env( 'IG_MAX_RPS', '2' );
	if ( $max < 1 ) {
		$max = 2;
	}
	$now   = microtime( true );
	$key   = 'ss_ig_rps';
	$times = get_transient( $key );
	if ( ! is_array( $times ) ) {
		$times = array();
	}
	$times = array_values(
		array_filter(
			$times,
			function ( $t ) use ( $now ) {
				return ( $now - (float) $t ) < 1.0;
			}
		)
	);
	if ( count( $times ) >= $max ) {
		$wait = 1.05 - ( $now - (float) min( $times ) );
		if ( $wait > 0 && $wait < 3 ) {
			usleep( (int) ( $wait * 1000000 ) );
		}
	}
	$times[] = microtime( true );
	set_transient( $key, $times, 15 );
}

/**
 * Classify Instagram HTTP failure. Each branch is the user-facing error_type.
 *
 * @return string INVALID_URL|PRIVATE_ACCOUNT_REEL|MEDIA_NOT_FOUND|RATE_LIMITED|NETWORK|UNKNOWN
 */
function savestory_classify_instagram_failure( $http_code, $body, $is_wp_error = false, $error_message = '' ) {
	$code = (int) $http_code;
	$text = strtolower( (string) $body . ' ' . (string) $error_message );

	// Malformed / empty target (should be rare here — URL already normalized).
	if ( $code === 400 ) {
		return 'INVALID_URL';
	}

	// Removed or unknown media.
	if ( 404 === $code || false !== strpos( $text, 'cannot be found' ) || false !== strpos( $text, 'page isn\'t available' ) || false !== strpos( $text, 'the link you followed may be broken' ) ) {
		return 'MEDIA_NOT_FOUND';
	}

	// Explicit private / login gate from Instagram JSON or HTML.
	if ( false !== strpos( $text, 'login_required' ) || false !== strpos( $text, 'this account is private' ) || false !== strpos( $text, '"private"' ) && false !== strpos( $text, 'is_private' ) ) {
		return 'PRIVATE_ACCOUNT_REEL';
	}

	// Login splash on a 200 page is almost always IP block, not a private reel.
	if ( false !== strpos( $text, 'log in to continue' ) || false !== strpos( $text, 'log into instagram' ) || false !== strpos( $text, 'signup_page' ) || ( 200 === $code && false !== strpos( $text, 'login' ) && false !== strpos( $text, 'instagram' ) && strlen( $text ) < 80000 && false === strpos( $text, 'og:video' ) && false === strpos( $text, 'video_versions' ) ) ) {
		return 'RATE_LIMITED';
	}

	// HTTP block / quota — already retried with another proxy when this is returned to the user.
	if ( in_array( $code, array( 403, 429, 401 ), true ) || false !== strpos( $text, 'rate limit' ) || false !== strpos( $text, 'please wait' ) ) {
		return 'RATE_LIMITED';
	}

	// Timeouts, DNS, TLS, empty transport.
	if ( $is_wp_error || in_array( $code, array( 0, 408 ), true ) || false !== strpos( $text, 'timed out' ) || false !== strpos( $text, 'could not resolve' ) || false !== strpos( $text, 'curl error' ) ) {
		return 'NETWORK';
	}

	if ( $code >= 500 ) {
		return 'RATE_LIMITED';
	}

	return 'UNKNOWN';
}

/**
 * User-facing copy after retries are exhausted.
 */
function savestory_instagram_error_payload( $error_type, $tool = '' ) {
	switch ( $error_type ) {
		case 'INVALID_URL':
			return array(
				'success'    => false,
				'error_type' => 'INVALID_URL',
				'error'      => 'Please enter a valid Instagram Reel URL',
			);
		case 'PRIVATE_ACCOUNT_REEL':
			return array(
				'success'    => false,
				'error_type' => 'PRIVATE_ACCOUNT_REEL',
				'error'      => 'This reel is private and cannot be downloaded',
			);
		case 'MEDIA_NOT_FOUND':
			return array(
				'success'    => false,
				'error_type' => 'MEDIA_NOT_FOUND',
				'error'      => 'This reel doesn\'t exist or was removed',
			);
		case 'RATE_LIMITED':
			return array(
				'success'    => false,
				'error_type' => 'RATE_LIMITED',
				'error'      => 'Server is temporarily rate-limited, retrying automatically...',
			);
		case 'NETWORK':
			return array(
				'success'    => false,
				'error_type' => 'NETWORK',
				'error'      => 'Network issue, please try again',
			);
		default:
			if ( savestory_instagram_debug_enabled() ) {
				error_log( 'savestory_ig UNKNOWN extract failure tool=' . $tool );
			}
			if ( 'photo' === $tool ) {
				$msg = 'Unable to retrieve this photo. The post may be private, removed, or temporarily unavailable.';
			} elseif ( 'mp3' === $tool ) {
				$msg = 'Unable to retrieve this video for MP3 conversion. Please try again.';
			} elseif ( 'video' === $tool ) {
				$msg = 'Unable to retrieve this video. Please try again.';
			} else {
				$msg = 'Unable to process this Reel. Please try again.';
			}
			return array(
				'success'    => false,
				'error_type' => 'REEL_NOT_ACCESSIBLE',
				'error'      => $msg,
			);
	}
}

function savestory_instagram_debug_enabled() {
	return ( defined( 'WP_DEBUG' ) && WP_DEBUG ) || ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG );
}

/**
 * Technical failure line for wp-content/debug.log (never logs the proxy password).
 */
function savestory_instagram_log_failure( $url, $proxy_label, $http_code, $error_type, $attempt, $curl_error = '' ) {
	if ( ! savestory_instagram_debug_enabled() ) {
		return;
	}
	error_log(
		sprintf(
			'savestory_ig [%s] attempt=%d proxy=%s http=%s curl_error=%s type=%s url=%s',
			gmdate( 'c' ),
			(int) $attempt,
			$proxy_label,
			(string) $http_code,
			$curl_error ? $curl_error : '-',
			$error_type,
			esc_url_raw( $url )
		)
	);
}

/**
 * GET Instagram via raw cURL + proxy. Never uses wp_remote_get (proxy auth is unreliable there).
 *
 * @return array|\WP_Error Same shape as wp_remote_get() for existing callers.
 */
function savestory_instagram_http_get( $url, $timeout = 20, $extra_headers = array() ) {
	if ( savestory_instagram_debug_enabled() ) {
		error_log( 'savestory_ig ENTER http_get ts=' . gmdate( 'c' ) . ' pool=' . count( savestory_instagram_proxy_pool() ) . ' url=' . esc_url_raw( $url ) );
	}
	$agents      = savestory_instagram_user_agents();
	$max_tries   = 3;
	$last_proxy  = '';
	$used_agents = array();

	for ( $attempt = 1; $attempt <= $max_tries; $attempt++ ) {
		savestory_instagram_throttle();
		$proxy = savestory_instagram_pick_proxy( $last_proxy );
		$ua    = $agents[ array_rand( $agents ) ];
		if ( isset( $used_agents[ $ua ] ) && count( $used_agents ) < count( $agents ) ) {
			foreach ( $agents as $candidate ) {
				if ( ! isset( $used_agents[ $candidate ] ) ) {
					$ua = $candidate;
					break;
				}
			}
		}
		$used_agents[ $ua ] = true;

		$headers = array_merge(
			array(
				'User-Agent'      => $ua,
				'X-IG-App-ID'     => '936619743392459',
				'X-ASBD-ID'       => '198387',
				'Referer'         => 'https://www.instagram.com/',
				'Accept-Language' => 'en-US,en;q=0.9',
				'Accept'          => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8',
				'Origin'          => 'https://www.instagram.com',
			),
			is_array( $extra_headers ) ? $extra_headers : array()
		);
		$headers['User-Agent'] = $ua;

		$result = savestory_instagram_curl_get( $url, $timeout, $headers, $proxy );
		$code   = (int) $result['code'];
		$body   = (string) $result['body'];
		$err    = (string) $result['error'];
		$label  = savestory_instagram_proxy_label( $proxy );
		$last_proxy = $label;

		$empty = ( '' === trim( $body ) );
		$ok    = ( $code >= 200 && $code < 400 && ! $empty );
		if ( $ok ) {
			$GLOBALS['savestory_ig_last'] = array(
				'error_type' => '',
				'http_code'  => $code,
				'proxy'      => $label,
			);
			return savestory_instagram_fake_wp_response( $code, $body, $result['headers'] );
		}

		$is_net     = ( 0 === $code || '' !== $err );
		$error_type = savestory_classify_instagram_failure( $code, $body, $is_net, $err );
		if ( $empty && ! $is_net && $code > 0 ) {
			$error_type = 'RATE_LIMITED';
		}
		savestory_instagram_log_failure( $url, $label, $code, $error_type, $attempt, $err );

		$GLOBALS['savestory_ig_last'] = array(
			'error_type' => $error_type,
			'http_code'  => $code,
			'proxy'      => $label,
		);

		$retryable = $is_net || $empty || in_array( $code, array( 403, 429, 408, 500, 502, 503, 504 ), true );
		if ( in_array( $error_type, array( 'MEDIA_NOT_FOUND', 'PRIVATE_ACCOUNT_REEL', 'INVALID_URL' ), true ) && ! $is_net && ! $empty ) {
			$retryable = false;
		}

		if ( ! $retryable || $attempt >= $max_tries ) {
			if ( $code ) {
				return savestory_instagram_fake_wp_response( $code, $body, $result['headers'] );
			}
			return new WP_Error( 'http_request_failed', $err ? $err : 'Instagram request failed' );
		}

		usleep( (int) ( 400000 * $attempt ) );
	}

	return new WP_Error( 'http_request_failed', 'Instagram request failed' );
}

/**
 * Raw PHP cURL GET. HTTPS through an HTTP proxy uses CONNECT (HTTPPROXYTUNNEL).
 *
 * @return array{code:int,body:string,error:string,headers:array}
 */
function savestory_instagram_curl_get( $url, $timeout, array $headers, $proxy ) {
	// Temporary probe: prove whether proxy constants/options are loaded (no secrets).
	if ( savestory_instagram_debug_enabled() ) {
		$host_c  = defined( 'PROXY_HOST' ) ? ( PROXY_HOST ? 'set' : 'empty' ) : 'undefined';
		$pool_c  = defined( 'PROXY_POOL' ) ? ( PROXY_POOL ? 'set' : 'empty' ) : 'undefined';
		$opt_h   = get_option( 'savestory_proxy_host', '' ) ? 'set' : 'empty';
		$opt_p   = get_option( 'savestory_proxy_pool', '' ) ? 'set' : 'empty';
		$parsed  = savestory_instagram_proxy_pool();
		error_log(
			sprintf(
				'savestory_ig CONFIG ts=%s PROXY_HOST=%s PROXY_POOL=%s option_host=%s option_pool=%s parsed_pool=%d proxy_arg=%s url=%s',
				gmdate( 'c' ),
				$host_c,
				$pool_c,
				$opt_h,
				$opt_p,
				count( $parsed ),
				savestory_instagram_proxy_label( $proxy ),
				esc_url_raw( $url )
			)
		);
	}

	if ( ! function_exists( 'curl_init' ) ) {
		return array(
			'code'    => 0,
			'body'    => '',
			'error'   => 'PHP cURL extension is not enabled',
			'headers' => array(),
		);
	}

	$header_lines = array();
	foreach ( $headers as $k => $v ) {
		$header_lines[] = $k . ': ' . $v;
	}

	$ch = curl_init( $url );
	curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
	curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, true );
	curl_setopt( $ch, CURLOPT_MAXREDIRS, 5 );
	curl_setopt( $ch, CURLOPT_TIMEOUT, (int) $timeout );
	curl_setopt( $ch, CURLOPT_CONNECTTIMEOUT, min( 20, (int) $timeout ) );
	curl_setopt( $ch, CURLOPT_HTTPHEADER, $header_lines );
	curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, true );
	curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, 2 );
	curl_setopt( $ch, CURLOPT_ENCODING, '' );
	curl_setopt( $ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1 );

	if ( $proxy ) {
		// host:port only — credentials go in PROXYUSERPWD (wp_remote_get often drops these).
		curl_setopt( $ch, CURLOPT_PROXY, $proxy['host'] . ':' . $proxy['port'] );
		$scheme = $proxy['scheme'];
		if ( 'socks5' === $scheme || 'socks5h' === $scheme ) {
			if ( defined( 'CURLPROXY_SOCKS5_HOSTNAME' ) && 'socks5h' === $scheme ) {
				curl_setopt( $ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS5_HOSTNAME );
			} else {
				curl_setopt( $ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS5 );
			}
		} elseif ( 'socks4' === $scheme ) {
			curl_setopt( $ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS4 );
		} else {
			curl_setopt( $ch, CURLOPT_PROXYTYPE, CURLPROXY_HTTP );
			// Required to fetch https://www.instagram.com through an HTTP proxy.
			curl_setopt( $ch, CURLOPT_HTTPPROXYTUNNEL, true );
		}
		if ( $proxy['username'] !== '' ) {
			curl_setopt( $ch, CURLOPT_PROXYUSERPWD, $proxy['username'] . ':' . $proxy['password'] );
			if ( defined( 'CURLAUTH_ANY' ) ) {
				curl_setopt( $ch, CURLOPT_PROXYAUTH, CURLAUTH_ANY );
			}
		}
	}

	$body = curl_exec( $ch );
	$err  = curl_error( $ch );
	$code = (int) curl_getinfo( $ch, CURLINFO_HTTP_CODE );
	curl_close( $ch );

	if ( savestory_instagram_debug_enabled() ) {
		error_log(
			sprintf(
				'savestory_ig RESULT ts=%s http=%d bytes=%d curl_error=%s proxy=%s',
				gmdate( 'c' ),
				$code,
				is_string( $body ) ? strlen( $body ) : 0,
				$err ? $err : '-',
				savestory_instagram_proxy_label( $proxy )
			)
		);
	}

	if ( false === $body ) {
		return array(
			'code'    => 0,
			'body'    => '',
			'error'   => $err ? $err : 'cURL failed',
			'headers' => array(),
		);
	}

	return array(
		'code'    => $code,
		'body'    => (string) $body,
		'error'   => $err,
		'headers' => array(),
	);
}

/**
 * Minimal wp_remote_get-compatible response.
 */
function savestory_instagram_fake_wp_response( $code, $body, $headers = array() ) {
	return array(
		'headers'  => $headers,
		'body'     => $body,
		'response' => array(
			'code'    => (int) $code,
			'message' => '',
		),
		'cookies'  => array(),
		'filename' => null,
	);
}

/**
 * Last Instagram HTTP classification (for extract fallbacks).
 */
function savestory_instagram_last_error_type() {
	if ( empty( $GLOBALS['savestory_ig_last']['error_type'] ) ) {
		return 'UNKNOWN';
	}
	return (string) $GLOBALS['savestory_ig_last']['error_type'];
}
