<?php
/**
 * Plugin Name: AWIVEST Staging Guard
 * Description: STAGING ONLY. Stops the staging copy from emailing real investors, calling M-Pesa/PandaDoc, or being indexed. Delete this file if the site is ever promoted to production.
 */

defined( 'ABSPATH' ) || exit;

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
