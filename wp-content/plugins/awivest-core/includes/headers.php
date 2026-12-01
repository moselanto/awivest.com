<?php
/**
 * HTTPS everywhere + security headers.
 *
 * Headers are also set in .htaccess (docs/server/htaccess-security.conf) so
 * static files get them; sending them from PHP covers every dynamic page even
 * if the .htaccess block is missing.
 *
 * @package AWIVEST_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Redirect any plain-HTTP request to HTTPS (the WAF normally does this first).
 */
function awivest_core_request_is_secure() {
	if ( is_ssl() ) {
		return true;
	}
	// Behind Sucuri/Cloudflare the edge terminates TLS and may reach the origin
	// over plain HTTP. Trust the edge's scheme headers so we never create a loop.
	$proto = isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ) ) : '';
	if ( 'https' === $proto ) {
		return true;
	}
	if ( isset( $_SERVER['HTTP_CF_VISITOR'] ) && false !== strpos( sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_VISITOR'] ) ), 'https' ) ) {
		return true;
	}
	// Sucuri forces HTTPS at the edge; any request it forwards came in over HTTPS.
	return isset( $_SERVER['HTTP_X_SUCURI_CLIENTIP'] );
}

function awivest_core_force_https() {
	if ( ! awivest_core_enabled( 'force_https' ) || awivest_core_request_is_secure() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	if ( 0 !== strpos( home_url(), 'https://' ) ) {
		return; // Site URL is not HTTPS yet; do not create a redirect loop.
	}
	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : wp_parse_url( home_url(), PHP_URL_HOST );
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	if ( wp_parse_url( home_url(), PHP_URL_HOST ) !== $host ) {
		$host = wp_parse_url( home_url(), PHP_URL_HOST );
	}
	wp_safe_redirect( 'https://' . $host . $uri, 301 );
	exit;
}
add_action( 'init', 'awivest_core_force_https', 0 );

/**
 * Send security headers on every front-end, admin and REST response.
 */
function awivest_core_security_headers() {
	if ( ! awivest_core_enabled( 'security_headers' ) || headers_sent() ) {
		return;
	}
	$headers = array(
		'X-Content-Type-Options'       => 'nosniff',
		'X-Frame-Options'              => 'SAMEORIGIN',
		'Referrer-Policy'              => 'strict-origin-when-cross-origin',
		'Permissions-Policy'           => 'camera=(), microphone=(), geolocation=(), payment=(self), usb=(), interest-cohort=()',
		'Cross-Origin-Opener-Policy'   => 'same-origin-allow-popups',
		'X-Permitted-Cross-Domain-Policies' => 'none',
		// CSP: compatible with Elementor/WooCommerce inline scripts; blocks plugins/objects,
		// framing by other sites, and form posts to foreign hosts. Tighten via the filter.
		'Content-Security-Policy'      => "upgrade-insecure-requests; object-src 'none'; base-uri 'self'; frame-ancestors 'self'; form-action 'self' https://*.pandadoc.com https://checkout.stripe.com",
	);
	if ( awivest_core_request_is_secure() ) {
		$headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
	}
	$headers = apply_filters( 'awivest_core_security_headers', $headers );
	foreach ( $headers as $name => $value ) {
		if ( '' !== $value ) {
			header( $name . ': ' . $value );
		}
	}
	header_remove( 'X-Powered-By' );
}
add_action( 'send_headers', 'awivest_core_security_headers' );
add_action( 'admin_init', 'awivest_core_security_headers' );
add_action( 'login_init', 'awivest_core_security_headers' );

/**
 * Private pages must never be cached by shared caches or the WAF.
 */
function awivest_core_private_no_store() {
	if ( is_user_logged_in() && ! headers_sent() ) {
		header( 'Cache-Control: private, no-store, max-age=0' );
	}
}
add_action( 'template_redirect', 'awivest_core_private_no_store', 0 );
