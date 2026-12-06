<?php
/**
 * Front-end speed for the prototype pages (child 1.4.0).
 *
 * Scope: Home, About, Investments, Events, Gallery, Contact and Investor Portal
 * (awivest_child_current_key()). Since child 1.6.0 Conferences and Wealth Summit 25
 * are child templates too (keys conference2019 / summit2025).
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
	return in_array( $key, array( 'home', 'about', 'investments', 'events', 'gallery', 'contact', 'portal', 'conference2019', 'summit2025' ), true ) ? $key : '';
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
	$allow = array( 'awivest-prototype', 'awivest-child', 'awivest-child-events', 'jquery', 'jquery-core' );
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

/*
 * ---------------------------------------------------------------------------
 * 1.5.0: critical CSS, async full CSS, Speculation Rules.
 * Build: python3 scripts/build-assets.py (writes assets/build/critical-*.min.css
 * and assets/css/*.min.css). Off switches: 'awivest_child_critical_css' and
 * 'awivest_child_speculation_rules' filters.
 * ---------------------------------------------------------------------------
 */

/**
 * Path of the critical CSS file for this page, or '' when not used.
 *
 * @return string
 */
function awivest_child_critical_file() {
	$key = awivest_child_speed_key();
	// 1.6.0: no critical CSS on the event pages (their dark hero is not in critical-inner),
	// so the stylesheets load normally there and the hero never flashes unstyled.
	if ( '' === $key || in_array( $key, array( 'conference2019', 'summit2025' ), true ) || is_user_logged_in() || ! apply_filters( 'awivest_child_critical_css', true ) ) {
		return '';
	}
	// 1.5.1: Contact gets its own file (inner + the WPForms/form rules), so the form
	// does not shift when the async stylesheets arrive (desktop CLS 0.028 -> 0).
	$kind = 'home' === $key ? 'home' : ( 'contact' === $key ? 'contact' : 'inner' );
	$file = get_stylesheet_directory() . '/assets/build/critical-' . $kind . '.min.css';
	if ( 'contact' === $kind && ! file_exists( $file ) ) {
		$file = get_stylesheet_directory() . '/assets/build/critical-inner.min.css';
	}
	return file_exists( $file ) ? $file : '';
}

/**
 * Inline the above-the-fold CSS in <head> (before any stylesheet link).
 */
function awivest_child_print_critical_css() {
	$file = awivest_child_critical_file();
	if ( '' === $file ) {
		return;
	}
	$css = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$css = str_replace( array( "url('../img/", 'url("../img/', 'url(../img/' ), array( "url('" . get_stylesheet_directory_uri() . '/assets/img/', 'url("' . get_stylesheet_directory_uri() . '/assets/img/', 'url(' . get_stylesheet_directory_uri() . '/assets/img/' ), $css );
	echo '<style id="awivest-critical-css">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- theme-built CSS file.
}
add_action( 'wp_head', 'awivest_child_print_critical_css', 2 );

/**
 * Load the full prototype/child stylesheets without blocking the first paint
 * when the critical CSS is inlined (noscript fallback keeps them for no-JS).
 *
 * @param string $tag    Link tag.
 * @param string $handle Style handle.
 * @return string
 */
function awivest_child_async_styles( $tag, $handle ) {
	if ( ! in_array( $handle, array( 'awivest-prototype', 'awivest-child' ), true ) || '' === awivest_child_critical_file() ) {
		return $tag;
	}
	$async = preg_replace( '/\smedia=([\'"])[^\'"]*\1/', ' media="print" onload="this.media=\'all\'"', $tag, 1 );
	return $async . '<noscript>' . trim( $tag ) . '</noscript>' . "\n";
}
add_filter( 'style_loader_tag', 'awivest_child_async_styles', 10, 2 );

/**
 * Speculation Rules: prerender same-site pages on hover/press (moderate eagerness),
 * so moving between pages is near-instant in Chromium browsers. Login, portal,
 * admin, query-string and external links are excluded.
 */
function awivest_child_speculation_rules() {
	if ( '' === awivest_child_speed_key() || is_user_logged_in() || ! apply_filters( 'awivest_child_speculation_rules', true ) ) {
		return;
	}
	$rules = array(
		'prerender' => array(
			array(
				'where'     => array(
					'and' => array(
						array( 'href_matches' => '/*' ),
						array( 'not' => array( 'href_matches' => array( '/wp-admin/*', '/wp-login.php*', '/wp-json/*', '/wp-content/*', '/investor-portal/*', '/*\\?*', '/*logout*' ) ) ),
						array( 'not' => array( 'selector_matches' => '[rel~=nofollow], [target=_blank], .no-prerender' ) ),
					),
				),
				'eagerness' => 'moderate',
			),
		),
	);
	echo '<script type="speculationrules">' . wp_json_encode( $rules, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'wp_footer', 'awivest_child_speculation_rules', 99 );
