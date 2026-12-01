<?php
/**
 * Attack-surface reduction: XML-RPC, user enumeration, REST CORS, version leaks,
 * file editing.
 *
 * @package AWIVEST_Core
 */

defined( 'ABSPATH' ) || exit;

// XML-RPC: a brute-force amplifier that the site does not use.
if ( awivest_core_enabled( 'disable_xmlrpc' ) ) {
	add_filter( 'xmlrpc_enabled', '__return_false' );
	add_filter( 'xmlrpc_methods', '__return_empty_array' );
	add_filter( 'wp_headers', function ( $h ) {
		unset( $h['X-Pingback'] );
		return $h;
	} );
}

// Block ?author=N enumeration and author archives' login exposure.
add_action( 'template_redirect', function () {
	if ( ! awivest_core_enabled( 'block_user_enumeration' ) || is_user_logged_in() ) {
		return;
	}
	if ( isset( $_GET['author'] ) || is_author() ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );

// REST: hide /wp/v2/users from anonymous visitors.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( awivest_core_enabled( 'block_user_enumeration' ) && ! is_user_logged_in() ) {
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
	}
	return $endpoints;
} );

// oEmbed author data leaks usernames.
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

/**
 * REST CORS: only the site's own origin (plus filterable extras) may read
 * responses cross-origin with credentials. Webhooks (server-to-server) are
 * unaffected because they do not send an Origin header.
 */
add_action( 'rest_api_init', function () {
	if ( ! awivest_core_enabled( 'rest_cors' ) ) {
		return;
	}
	remove_filter( 'rest_pre_serve_request', 'rest_send_cors_headers' );
	add_filter( 'rest_pre_serve_request', function ( $value ) {
		$origin  = get_http_origin();
		$home    = wp_parse_url( home_url() );
		$self    = $home['scheme'] . '://' . $home['host'] . ( isset( $home['port'] ) ? ':' . $home['port'] : '' );
		$allowed = (array) apply_filters( 'awivest_core_cors_origins', array( $self, 'https://www.awivest.com', 'https://awivest.com' ) );
		if ( $origin && in_array( $origin, $allowed, true ) ) {
			header( 'Access-Control-Allow-Origin: ' . esc_url_raw( $origin ) );
			header( 'Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS' );
			header( 'Access-Control-Allow-Credentials: true' );
			header( 'Access-Control-Allow-Headers: Authorization, X-WP-Nonce, Content-Type' );
			header( 'Vary: Origin', false );
		}
		return $value;
	} );
}, 15 );

// Remove version leaks.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// No theme/plugin file editor in the dashboard (code changes go through Git).
if ( awivest_core_enabled( 'disallow_file_edit' ) && ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

// Application passwords only for administrators.
add_filter( 'wp_is_application_passwords_available_for_user', function ( $available, $user ) {
	return $available && user_can( $user, 'manage_options' );
}, 10, 2 );

// Uploads: block SVG and executable-looking names for non-admins.
add_filter( 'upload_mimes', function ( $mimes ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		unset( $mimes['svg'], $mimes['svgz'], $mimes['swf'], $mimes['exe'], $mimes['htm|html'] );
	}
	return $mimes;
} );
add_filter( 'wp_handle_upload_prefilter', function ( $file ) {
	if ( isset( $file['name'] ) && preg_match( '/\.(php[0-9]?|phtml|phar|pl|py|cgi|sh|asp|aspx|jsp)(\.|$)/i', $file['name'] ) ) {
		$file['error'] = __( 'This file type is not allowed.', 'awivest-core' );
	}
	return $file;
} );
