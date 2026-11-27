<?php
/**
 * SaveStory VPS Extractor Client Module
 *
 * Communicates with the standalone FastAPI VPS Extractor Service using
 * native WordPress HTTP APIs (wp_remote_post).
 *
 * @package savestory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve the base URL of the Scraper Service.
 */
function savestory_vps_extractor_url() {
	if ( defined( 'SCRAPER_BASE_URL' ) && SCRAPER_BASE_URL ) {
		return rtrim( (string) SCRAPER_BASE_URL, '/' );
	}
	if ( defined( 'SAVESTORY_EXTRACTOR_URL' ) && SAVESTORY_EXTRACTOR_URL ) {
		return rtrim( (string) SAVESTORY_EXTRACTOR_URL, '/' );
	}
	$env = getenv( 'SCRAPER_BASE_URL' );
	if ( ! $env ) {
		$env = getenv( 'SAVESTORY_EXTRACTOR_URL' );
	}
	if ( $env ) {
		return rtrim( (string) $env, '/' );
	}
	return 'https://scraper.autopublix.com';
}

/**
 * Resolve the shared secret key for Scraper authentication.
 */
function savestory_vps_extractor_secret() {
	if ( defined( 'SCRAPER_SHARED_SECRET' ) && SCRAPER_SHARED_SECRET ) {
		return trim( (string) SCRAPER_SHARED_SECRET );
	}
	if ( defined( 'SAVESTORY_EXTRACTOR_SECRET' ) && SAVESTORY_EXTRACTOR_SECRET ) {
		return trim( (string) SAVESTORY_EXTRACTOR_SECRET );
	}
	if ( defined( 'SAVESTORY_EXTRACTOR_API_KEY' ) && SAVESTORY_EXTRACTOR_API_KEY ) {
		return trim( (string) SAVESTORY_EXTRACTOR_API_KEY );
	}
	$env = getenv( 'SCRAPER_SHARED_SECRET' );
	if ( ! $env ) {
		$env = getenv( 'SAVESTORY_EXTRACTOR_SECRET' );
	}
	if ( $env ) {
		return trim( (string) $env );
	}
	return '88d73fa8431c4e80e63ebe35ec205b15d7ff1d39320206f1aae21af6c2c3e67b';
}

/**
 * Resolve an optional API key configured in wp-config.php.
 */
function savestory_vps_extractor_api_key() {
	if ( defined( 'SAVESTORY_EXTRACTOR_API_KEY' ) && SAVESTORY_EXTRACTOR_API_KEY ) {
		return trim( (string) SAVESTORY_EXTRACTOR_API_KEY );
	}
	return '';
}

/**
 * Resolve timeout for extraction requests (seconds).
 */
function savestory_scraper_extract_timeout() {
	if ( defined( 'SCRAPER_TIMEOUT_MS' ) && (int) SCRAPER_TIMEOUT_MS > 0 ) {
		return (int) ceil( (int) SCRAPER_TIMEOUT_MS / 1000 );
	}
	return 60;
}

/**
 * Resolve timeout for media download and audio conversion requests (seconds).
 */
function savestory_scraper_download_timeout() {
	if ( defined( 'DOWNLOADER_TIMEOUT_MS' ) && (int) DOWNLOADER_TIMEOUT_MS > 0 ) {
		return (int) ceil( (int) DOWNLOADER_TIMEOUT_MS / 1000 );
	}
	return 120;
}

/**
 * Request extraction of a public Instagram Reel from the VPS Extractor Service.
 *
 * Includes 15-minute transient caching for successful responses.
 *
 * @param string $url Normalized or raw Instagram Reel URL.
 * @param string $shortcode Reel shortcode identifier.
 * @return array|null Standardized Savestory payload or error array.
 */
function savestory_vps_extract_reel( $url, $shortcode = '' ) {
	$clean_url = trim( (string) $url );
	if ( ! $clean_url ) {
		return array(
			'success'    => false,
			'error_type' => 'INVALID_URL',
			'error'      => 'Please enter a valid Instagram Reel URL',
		);
	}

	$cache_key = 'savestory_cache_v3_' . md5( $shortcode ? $shortcode : $clean_url );
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) && ! empty( $cached['success'] ) ) {
		return $cached;
	}

	// CIRCUIT BREAKER: If the extractor recently failed, do NOT hang PHP workers!
	// Instantly bypass and return user-friendly "Server is busy" in 0.001 seconds.
	$circuit_key = 'savestory_extractor_circuit_tripped';
	if ( get_transient( $circuit_key ) ) {
		return array(
			'success'    => false,
			'error_type' => 'SERVER_BUSY',
			'error'      => 'Server is currently busy. Please wait a moment and try again.',
		);
	}

	$base_url = savestory_vps_extractor_url();
	if ( ! $base_url ) {
		return array(
			'success'    => false,
			'error_type' => 'SERVICE_UNCONFIGURED',
			'error'      => 'The download service is not configured. Please try again later.',
		);
	}
	$secret   = savestory_vps_extractor_secret();
	$api_key  = savestory_vps_extractor_api_key();

	// Support Autopublix Scraper endpoints
	$endpoint = $base_url . ( ( false !== strpos( $clean_url, 'threads.net' ) ) ? '/downloaders/threads/extract' : '/downloaders/extract' );

	$headers = array(
		'Content-Type'     => 'application/json',
		'Accept'           => 'application/json',
		'X-Scraper-Secret' => $secret,
	);
	if ( $secret ) {
		$headers['X-Extractor-Secret'] = $secret;
		$headers['Authorization']      = 'Bearer ' . $secret;
	}
	if ( $api_key ) {
		$headers['X-API-Key'] = $api_key;
	}

	// Dynamic timeout from configuration (defaults to 60s)
	$timeout  = savestory_scraper_extract_timeout();
	$response = wp_remote_post(
		$endpoint,
		array(
			'timeout'     => $timeout,
			'redirection' => 1,
			'httpversion' => '1.1',
			'blocking'    => true,
			'headers'     => $headers,
			'body'        => wp_json_encode( array( 'url' => $clean_url ) ),
			'data_format' => 'body',
		)
	);

	if ( is_wp_error( $response ) ) {
		$error_message = $response->get_error_message();
		error_log( 'savestory VPS extractor connection error: ' . $error_message );

		// Trip circuit breaker for 45 seconds so subsequent visitors fail instantly without hanging
		set_transient( $circuit_key, true, 45 );

		return array(
			'success'    => false,
			'error_type' => 'SERVER_BUSY',
			'error'      => 'The download service is temporarily unavailable. Please try again in a few moments.',
		);
	}

	$http_code = (int) wp_remote_retrieve_response_code( $response );
	$body      = wp_remote_retrieve_body( $response );
	$data      = json_decode( $body, true );
	if ( ! is_array( $data ) ) {
		$is_html = false !== stripos( (string) $body, '<html' ) || false !== stripos( (string) $body, '<!doctype html' );
		return array(
			'success'    => false,
			'error_type' => 'INVALID_API_RESPONSE',
			'error'      => $is_html
				? 'The download service returned a web page instead of data. Please check the tunnel URL and try again.'
				: 'The download service returned an unreadable response. Please try again later.',
		);
	}

	if ( 200 === $http_code && ! empty( $data['success'] ) ) {
		// Reset circuit breaker on success
		delete_transient( $circuit_key );
		// Cache successful public extraction results for 15 minutes
		set_transient( $cache_key, $data, 15 * MINUTE_IN_SECONDS );
		return $data;
	}

	// If tunnel or backend returned 502, 503, 504 or 429
	if ( in_array( $http_code, array( 429, 502, 503, 504 ), true ) ) {
		set_transient( $circuit_key, true, 45 );
		return array(
			'success'    => false,
			'error_type' => 'SERVER_BUSY',
			'error'      => 'Server is currently busy. Please wait a moment and try again.',
		);
	}

	// Structured error response from VPS (e.g. private reel, deleted video, etc.)
	$api_error = ! empty( $data['error'] ) ? $data['error'] : '';
	if ( ! $api_error && ! empty( $data['detail'] ) && is_array( $data['detail'] ) ) {
		$api_error = $data['detail']['error'] ?? '';
	}
	if ( $api_error ) {
		delete_transient( $circuit_key ); // Extractor is healthy and responding
		return array(
			'success'    => false,
			'error_type' => $data['error_type'] ?? ( $data['detail']['error_type'] ?? 'EXTRACTOR_ERROR' ),
			'error'      => $api_error,
		);
	}

	// HTTP Status Code fallback classifications
	switch ( $http_code ) {
		case 400:
			return array(
				'success'    => false,
				'error_type' => 'INVALID_URL',
				'error'      => 'Please enter a valid Instagram Reel URL',
			);
		case 403:
			return array(
				'success'    => false,
				'error_type' => 'PRIVATE_ACCOUNT_REEL',
				'error'      => 'This reel is private and cannot be downloaded. Only public reels are supported.',
			);
		case 401:
			return array(
				'success'    => false,
				'error_type' => 'EXTRACTOR_AUTH_FAILED',
				'error'      => 'The download service could not authenticate this request. Please contact the site administrator.',
			);
		case 404:
			return array(
				'success'    => false,
				'error_type' => 'MEDIA_NOT_FOUND',
				'error'      => 'This reel doesn\'t exist or was removed',
			);
		case 429:
			return array(
				'success'    => false,
				'error_type' => 'RATE_LIMITED',
				'error'      => 'The extraction server is temporarily busy. Please wait a moment and try again.',
			);
		case 504:
			return array(
				'success'    => false,
				'error_type' => 'NETWORK',
				'error'      => 'The extraction service took too long to respond. Please try again.',
			);
		default:
			return array(
				'success'    => false,
				'error_type' => 'SERVER_ERROR',
				'error'      => 'Unable to process this Reel at this moment. Please try again.',
			);
	}
}

/**
 * Stream converted MP3 audio directly from the Scraper Downloader Service.
 *
 * @param string $url Instagram reel / post URL.
 * @param string $source_url Direct CDN video stream URL.
 * @param string $quality Quality setting (hq or standard).
 * @param string $filename Output filename for download.
 * @return bool True if successfully streamed, false otherwise.
 */
function savestory_vps_stream_audio( $url, $source_url, $quality, $filename ) {
	$base_url = savestory_vps_extractor_url();
	if ( ! $base_url ) {
		return false;
	}
	$secret   = savestory_vps_extractor_secret();
	$api_key  = savestory_vps_extractor_api_key();

	// Autopublix Scraper downloader endpoint
	$endpoint = $base_url . '/downloaders/download';

	$safe_quality = in_array( $quality, array( 'hq', 'standard', 'hd', 'medium' ), true ) ? $quality : ( 'audio_hq' === $quality ? 'hq' : 'standard' );
	$payload = array(
		'url'        => (string) $url,
		'quality'    => $safe_quality,
		'media_type' => 'audio',
		'filename'   => $filename,
	);

	if ( ! function_exists( 'curl_init' ) ) {
		return false;
	}

	$ch      = curl_init( $endpoint );
	$headers = array(
		'Content-Type: application/json',
		'Accept: audio/mpeg, application/octet-stream, */*',
		'X-Scraper-Secret: ' . $secret,
	);
	if ( $secret ) {
		$headers[] = 'X-Extractor-Secret: ' . $secret;
		$headers[] = 'Authorization: Bearer ' . $secret;
	}
	if ( $api_key ) {
		$headers[] = 'X-API-Key: ' . $api_key;
	}

	$timeout    = savestory_scraper_download_timeout();
	$status     = 0;
	$sent       = false;
	$error_body = '';

	curl_setopt_array(
		$ch,
		array(
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => wp_json_encode( $payload ),
			CURLOPT_HTTPHEADER     => $headers,
			CURLOPT_TIMEOUT        => $timeout,
			CURLOPT_CONNECTTIMEOUT => 15,
			CURLOPT_SSL_VERIFYPEER => true,
			CURLOPT_RETURNTRANSFER => false,
		)
	);

	curl_setopt(
		$ch,
		CURLOPT_HEADERFUNCTION,
		function ( $ch, $header_line ) use ( &$status ) {
			if ( preg_match( '#^HTTP/\S+\s+(\d+)#', $header_line, $m ) ) {
				$status = (int) $m[1];
			}
			return strlen( $header_line );
		}
	);

	curl_setopt(
		$ch,
		CURLOPT_WRITEFUNCTION,
		function ( $ch, $chunk ) use ( &$sent, &$status, $filename, &$error_body ) {
			if ( ! $sent ) {
				if ( $status >= 400 || $status < 200 ) {
					$error_body .= $chunk;
					return strlen( $chunk );
				}
				status_header( 200 );
				header( 'Content-Type: audio/mpeg' );
				header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
				header( 'Cache-Control: no-cache, no-store, must-revalidate' );
				header( 'Pragma: no-cache' );
				$sent = true;
			}
			echo $chunk;
			return strlen( $chunk );
		}
	);

	$ok = curl_exec( $ch );
	curl_close( $ch );

	if ( ! $sent && ! empty( $error_body ) ) {
		error_log( 'savestory scraper download audio error (HTTP ' . $status . '): ' . $error_body );
	}

	return $ok && $sent;
}


