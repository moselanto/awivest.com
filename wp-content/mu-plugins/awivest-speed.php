<?php
/**
 * Plugin Name: AWIVEST Speed (prototype pages)
 * Description: Removes stray resource preloads from pages rendered by AWIVEST Child. Velocity Accelerator injects ~30 rel=preload hints (block-editor, Elementor, WooCommerce, countdown, thickbox CSS and the old Konsal home banner), even though the child theme no longer loads those files. Preloads are fetched at high priority, so they compete with the real page. Conferences and Wealth Summit 25 (Konsal) are not touched.
 * Version: 1.1.0
 * Author: AWIVEST
 *
 * Install: wp-content/mu-plugins/. Off switch: define( 'AWIVEST_SPEED_OFF', true ).
 * This buffer starts in mu-plugins (before regular plugins), so it is the outermost
 * buffer and sees the final HTML after Velocity has added its hints. Pages Velocity
 * serves straight from its disk cache never reach PHP; purge that cache after deploys.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

if ( ( defined( 'AWIVEST_SPEED_OFF' ) && AWIVEST_SPEED_OFF ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	return;
}

/**
 * Start the outer buffer for normal front-end GET page views.
 */
function awivest_speed_start() {
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) $_SERVER['REQUEST_METHOD'] ) : 'GET'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( 'GET' !== $method || is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) ) {
		return;
	}
	ob_start( 'awivest_speed_filter_html' );
}
add_action( 'muplugins_loaded', 'awivest_speed_start', 0 );

/**
 * Drop preload hints for files the page does not use.
 *
 * @param string $html Final page HTML.
 * @return string
 */
function awivest_speed_filter_html( $html ) {
	if ( ! is_string( $html ) || strlen( $html ) < 200 || false === stripos( $html, '<html' ) ) {
		return $html;
	}
	// Only pages rendered by AWIVEST Child (not the Konsal legacy pages).
	if ( ! function_exists( 'get_stylesheet' ) || 'awivest-child' !== get_stylesheet() || false === strpos( $html, 'wp-child-theme-awivest-child' ) ) {
		return $html;
	}
	// Inline jQuery snippets that plugins echo on every page (e.g. a schedule-table
	// "Vanue" -> "Venue" fix meant for the Konsal pages) throw "jQuery is not defined"
	// once the child theme stops loading jQuery. Drop them when the page has no jQuery.
	if ( ! preg_match( '#<script\b[^>]*\bsrc=["\'][^"\']*/jquery(?:\.min)?\.js#i', $html ) ) {
		$html = (string) preg_replace_callback(
			'#<script\b(?![^>]*\bsrc=)(?![^>]*application/(?:ld\+)?json)[^>]*>(.*?)</script>\s*#is',
			function ( $s ) {
				return preg_match( '#\bjQuery\s*[(.]#', $s[1] ) ? '' : $s[0];
			},
			$html
		);
	}
	return (string) preg_replace_callback(
		'#<link\b[^>]*\brel=["\']preload["\'][^>]*>\s*#i',
		function ( $m ) use ( $html ) {
			$tag = $m[0];
			if ( ! preg_match( '#\bhref=["\']([^"\']+)["\']#i', $tag, $h ) ) {
				return $tag;
			}
			$href = html_entity_decode( $h[1] );
			// Keep the child theme's own hints (hero image) and anything the page really loads.
			if ( false !== strpos( $href, '/themes/awivest-child/' ) ) {
				return $tag;
			}
			$path = (string) wp_parse_url( $href, PHP_URL_PATH );
			if ( '' === $path ) {
				return $tag;
			}
			$used = preg_match( '#<(?:link|script)\b[^>]*\b(?:href|src)=["\'][^"\']*' . preg_quote( $path, '#' ) . '#i', str_replace( $tag, '', $html ) );
			return $used ? $tag : '';
		},
		$html
	);
}
