<?php
/**
 * Plugin Name: AWIVEST Staging Guard
 * Description: STAGING ONLY. Stops the staging copy from emailing real investors, calling M-Pesa/PandaDoc, or being indexed, and lets it be reviewed over plain HTTP while staging has no valid certificate. Delete this file if the site is ever promoted to production.
 * Version: 1.1.0
 */

defined( 'ABSPATH' ) || exit;

// Belt and braces: do nothing if this file is ever copied to the live host by mistake.
$awivest_staging_host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( (string) $_SERVER['HTTP_HOST'] ) : '';
if ( '' !== $awivest_staging_host && 0 !== strpos( $awivest_staging_host, 'staging.' ) ) {
	return;
}

// 1. No outgoing email: log instead of sending.
add_filter( 'pre_wp_mail', function ( $return, $atts ) {
	error_log( 'AWIVEST staging: blocked email to ' . ( is_array( $atts['to'] ) ? implode( ',', $atts['to'] ) : $atts['to'] ) );
	return true;
}, 10, 2 );

// 2. No calls to payment / e-signature / SMS APIs.
add_filter( 'pre_http_request', function ( $pre, $args, $url ) {
	$host = (string) wp_parse_url( $url, PHP_URL_HOST );
	foreach ( array( 'safaricom.co.ke', 'pandadoc.com', 'sheets.googleapis.com', 'www.googleapis.com' ) as $blocked ) {
		if ( $host === $blocked || str_ends_with( $host, '.' . $blocked ) ) {
			return new WP_Error( 'awivest_staging', 'External API blocked on staging: ' . $host );
		}
	}
	return $pre;
}, 10, 3 );

// 3. Never indexed.
add_filter( 'pre_option_blog_public', '__return_zero' );
add_action( 'send_headers', function () {
	header( 'X-Robots-Tag: noindex, nofollow', true );
} );

// 4. Visible reminder for logged-in users.
add_action( 'admin_bar_menu', function ( $bar ) {
	$bar->add_node( array( 'id' => 'awivest-staging', 'title' => 'STAGING - emails and payments disabled' ) );
}, 1 );

// 5. Plain-HTTP review (added 2026-12-02). https://staging.awivest.com is answered by a
//    different vhost (GoDaddy "Coming Soon" page, *.prod.phx3.secureserver.net certificate),
//    so the CSP "upgrade-insecure-requests" directive made browsers request every CSS, JS
//    and image over HTTPS and they all failed. On staging only: no HTTPS redirect, no HSTS,
//    no upgrade-insecure-requests. Remove this block once staging has a valid certificate.
add_filter( 'awivest_core_feature_force_https', '__return_false' );
add_filter( 'awivest_core_security_headers', function ( $headers ) {
	unset( $headers['Strict-Transport-Security'] );
	if ( isset( $headers['Content-Security-Policy'] ) ) {
		$csp = preg_replace( '/\s*upgrade-insecure-requests\s*;?/i', '', (string) $headers['Content-Security-Policy'] );
		$headers['Content-Security-Policy'] = trim( (string) $csp, " ;" );
	}
	return $headers;
}, 99 );
