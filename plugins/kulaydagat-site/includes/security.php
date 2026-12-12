<?php
/**
 * Security hardening for Kulaydagat.
 *
 * Each block is small and independent so a client (or another developer)
 * can read what it does and switch it off on its own. File editing is
 * disabled in wp-config.php via DISALLOW_FILE_EDIT (see blueprint.json).
 *
 * @package KulaydagatSite
 */

defined( 'ABSPATH' ) || exit;

/* 1. XML-RPC off: an old remote API that is a common brute-force target. */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter(
	'wp_headers',
	static function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);
add_action(
	'init',
	static function () {
		if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
			status_header( 403 );
			exit;
		}
	},
	0
);

/* 2. Don't advertise the WordPress version. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* 3. Security headers on every front-end and admin response. */
add_action(
	'send_headers',
	static function () {
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
		if ( is_ssl() ) {
			header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
		}
	}
);

/* 4. Stop username discovery via /?author=1 and the public users endpoint. */
add_action(
	'template_redirect',
	static function () {
		if ( ! is_user_logged_in() && isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
);
add_filter(
	'rest_endpoints',
	static function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

/* 5. One vague login error, so attackers can't tell which half was wrong. */
add_filter(
	'login_errors',
	static function ( $error ) {
		if ( (int) get_transient( kulaydagat_login_key() ) >= KULAYDAGAT_LOGIN_MAX_FAILS ) {
			return $error; // Keep the lockout message visible.
		}
		return __( 'Those details did not match. Please try again.', 'kulaydagat-site' );
	}
);

/*
 * 6. Login attempt limit: 5 failures per IP in 15 minutes, then a 15-minute
 * lockout. Stored in transients, so it needs no extra tables. On a real
 * host this sits behind a firewall/WAF rule as well.
 */
const KULAYDAGAT_LOGIN_MAX_FAILS = 5;
const KULAYDAGAT_LOGIN_WINDOW    = 15 * MINUTE_IN_SECONDS;

function kulaydagat_login_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	return 'kulaydagat_login_' . md5( $ip );
}

add_action(
	'wp_login_failed',
	static function () {
		$key   = kulaydagat_login_key();
		$fails = (int) get_transient( $key );
		if ( $fails >= KULAYDAGAT_LOGIN_MAX_FAILS ) {
			return; // Already locked: let the 15 minutes run out instead of restarting them.
		}
		set_transient( $key, $fails + 1, KULAYDAGAT_LOGIN_WINDOW );
	}
);

add_filter(
	'authenticate',
	static function ( $user ) {
		if ( (int) get_transient( kulaydagat_login_key() ) >= KULAYDAGAT_LOGIN_MAX_FAILS ) {
			return new WP_Error(
				'kulaydagat_locked',
				__( 'Too many failed attempts. Try again in 15 minutes.', 'kulaydagat-site' )
			);
		}
		return $user;
	},
	30
);

add_action(
	'wp_login',
	static function () {
		delete_transient( kulaydagat_login_key() );
	}
);
