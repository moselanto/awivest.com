<?php
/**
 * Front-end speed for the prototype pages (child 1.4.0).
 *
 * Scope: Home, About, Investments, Events, Gallery, Contact and Investor Portal
 * (awivest_child_current_key()). Conferences and Wealth Summit 25 render with the
 * Konsal theme (mu-plugins/awivest-legacy-pages.php), so this file never runs there.
 *
 * 1. Asset allowlist: only the prototype CSS/JS (plus WPForms on Contact and the
 *    portal plugin on Investor Portal) are printed. Everything else that plugins
 *    enqueue site-wide (Elementor, WooCommerce, timeline, countdown, slick,
 *    magnific-popup, thickbox, block library ...) is dropped.
 * 2. LCP: the home hero image is preloaded with fetchpriority=high.
 *    Fonts: the prototype uses the system font stack, so there is no web font to preload.
 * 3. HTML is revalidated on every visit (no 2-day browser cache of pages), so
 *    visitors never keep a stale page after a deploy. Static assets stay long-cached
 *    because their URLs carry a version.
 *
 * Off switch: add_filter( 'awivest_child_trim_assets', '__return_false' ).
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prototype page key, or '' when this is not a prototype page.
 *
 * @return string
 */
function awivest_child_speed_key() {
	if ( is_admin() || wp_doing_ajax() || is_customize_preview() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return '';
	}
	$key = function_exists( 'awivest_child_current_key' ) ? awivest_child_current_key() : '';
	return in_array( $key, array( 'home', 'about', 'investments', 'events', 'gallery', 'contact', 'portal' ), true ) ? $key : '';
}

/**
 * Handles allowed on a prototype page. Dependencies of allowed handles are still
 * printed by WordPress automatically, so they do not need listing.
 *
 * @param string $type style|script.
 * @param string $key  Page key.
 * @return string[] Exact handles or prefixes ending in '*'.
 */
function awivest_child_allowed_handles( $type, $key ) {
	// jQuery stays: plugins print small inline jQuery snippets in the footer (for
	// example a "Vanue" -> "Venue" label fix) that would throw without it.
	$allow = array( 'awivest-prototype', 'awivest-child', 'jquery', 'jquery-core' );
	if ( is_user_logged_in() ) {
		$allow = array_merge( $allow, array( 'admin-bar', 'dashicons', 'hoverintent-js' ) );
	}
	if ( 'contact' === $key ) {
		$allow = array_merge( $allow, array( 'wpforms*', 'wp-*', 'underscore' ) );
	}
	if ( 'portal' === $key ) {
		$allow = array_merge( $allow, array( 'awivest', 'awivest-*', 'user-registration*', 'ur-*', 'jquery', 'jquery-core' ) );
	}
	return (array) apply_filters( 'awivest_child_allowed_handles', $allow, $type, $key );
}

/**
 * True when a handle matches the allowlist.
 *
 * @param string   $handle Handle.
 * @param string[] $allow  Allowlist.
 * @return bool
 */
function awivest_child_handle_allowed( $handle, $allow ) {
	foreach ( $allow as $rule ) {
		if ( '*' === substr( $rule, -1 ) ? 0 === strpos( $handle, substr( $rule, 0, -1 ) ) : $handle === $rule ) {
			return true;
		}
	}
	return false;
}

/**
 * Dequeue everything outside the allowlist. Runs late in enqueue, again just
 * before head styles print, and again before footer scripts (plugins such as
 * Elementor enqueue during rendering).
 */
function awivest_child_trim_assets() {
	if ( ! apply_filters( 'awivest_child_trim_assets', true ) ) {
		return;
	}
	$key = awivest_child_speed_key();
	if ( '' === $key ) {
		return;
	}
	foreach ( array( 'style' => wp_styles(), 'script' => wp_scripts() ) as $type => $deps ) {
		$allow = awivest_child_allowed_handles( $type, $key );
		foreach ( (array) $deps->queue as $handle ) {
			if ( ! awivest_child_handle_allowed( $handle, $allow ) ) {
				'style' === $type ? wp_dequeue_style( $handle ) : wp_dequeue_script( $handle );
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'awivest_child_trim_assets', 9999 );
add_action( 'wp_print_styles', 'awivest_child_trim_assets', 1 );
add_action( 'wp_print_footer_scripts', 'awivest_child_trim_assets', 1 );
add_action( 'wp_footer', 'awivest_child_trim_assets', 1 );

/**
 * Elementor prints its own frontend config and kit CSS for every page; neither is
 * used by the prototype templates.
 */
add_action(
	'wp',
	function () {
		if ( '' === awivest_child_speed_key() || ! apply_filters( 'awivest_child_trim_assets', true ) ) {
			return;
		}
		add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );
		remove_action( 'wp_head', 'wp_generator' );
		// Block-editor global styles and SVG filters are not used by these templates.
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
		remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
	}
);

/**
 * Preload the home hero image (LCP) as early as possible in <head>.
 */
function awivest_child_preload_hero() {
	if ( 'home' !== awivest_child_speed_key() || ! function_exists( 'awivest_child_img' ) ) {
		return;
	}
	printf( '<link rel="preload" as="image" href="%s" type="image/webp" fetchpriority="high">' . "\n", esc_url( awivest_child_img( 'hero-women-professionals.webp' ) ) );
}
add_action( 'wp_head', 'awivest_child_preload_hero', 1 );

/**
 * Pages must be revalidated by browsers on every visit. Without this the server
 * sent "Cache-Control: max-age=172800" for HTML, so browsers kept showing an old
 * page for two days after each deploy (seen on staging 2026-12-02). Setting
 * Expires here also stops Apache mod_expires from adding its own.
 */
function awivest_child_html_cache_headers() {
	if ( is_admin() || headers_sent() || '' === awivest_child_speed_key() ) {
		return;
	}
	header( 'Cache-Control: no-cache, must-revalidate, max-age=0', true );
	header( 'Expires: ' . gmdate( 'D, d M Y H:i:s', time() - 60 ) . ' GMT', true );
}
add_action( 'template_redirect', 'awivest_child_html_cache_headers', 1 );
