<?php
/**
 * Prototype design support: real URLs for the former SPA pages, current-page
 * detection, image URLs and the site-wide prototype CSS/JS.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prototype page key => site path. 'news' has no page of its own; its
 * "Latest news" block lives on the Investments page.
 *
 * @return array<string,string>
 */
function awivest_child_page_paths() {
	return (array) apply_filters(
		'awivest_child_page_paths',
		array(
			'home'           => '/',
			'about'          => '/about-us/',
			'investments'    => '/investments/',
			'portal'         => '/investor-portal/',
			'events'         => '/events/',
			'conference2019' => '/conferences/',
			'summit2025'     => '/wealth-summit-25/',
			'gallery'        => '/gallery/',
			'news'           => '/investments/',
			'contact'        => '/contact-us/',
		)
	);
}

/**
 * Absolute URL for a prototype page key (unescaped; escape on output).
 *
 * @param string $key Prototype page key.
 * @return string
 */
function awivest_child_url( $key ) {
	$paths = awivest_child_page_paths();
	return home_url( isset( $paths[ $key ] ) ? $paths[ $key ] : '/' );
}

/**
 * Prototype key of the page being viewed, or '' for any other page.
 *
 * @return string
 */
function awivest_child_current_key() {
	static $key = null;
	if ( null !== $key ) {
		return $key;
	}
	$key = '';
	if ( is_front_page() ) {
		$key = 'home';
		return $key;
	}
	$slugs = array(
		'about-us'         => 'about',
		'investments'      => 'investments',
		'investor-portal'  => 'portal',
		'events'           => 'events',
		'conferences'      => 'conference2019',
		'wealth-summit-25' => 'summit2025',
		'gallery'          => 'gallery',
		'contact-us'       => 'contact',
	);
	foreach ( $slugs as $slug => $k ) {
		if ( is_page( $slug ) ) {
			$key = $k;
			return $key;
		}
	}
	$portal_page = (int) get_option( 'awivest_portal_page' );
	if ( $portal_page && is_page( $portal_page ) ) {
		$key = 'portal';
	}
	return $key;
}

/**
 * Echo the href (and class / aria-current) attributes of a navigation link.
 *
 * @param string $key       Prototype page key.
 * @param string $classes   Existing classes from the prototype markup.
 * @param bool   $mark_current Whether to mark the link active on its own page.
 */
function awivest_child_link( $key, $classes = '', $mark_current = true ) {
	$classes = trim( (string) $classes );
	$current = $mark_current && awivest_child_current_key() === $key;
	if ( $current ) {
		$classes = trim( $classes . ' active' );
	}
	echo ' href="' . esc_url( awivest_child_url( $key ) ) . '"';
	if ( '' !== $classes ) {
		echo ' class="' . esc_attr( $classes ) . '"';
	}
	if ( $current ) {
		echo ' aria-current="page"';
	}
}

/**
 * AWIVEST social profile URLs (unescaped; escape on output).
 * LinkedIn, Instagram, Facebook and X confirmed by the owner on 2026-12-02;
 * YouTube is the link the old Konsal site used. Override with the
 * 'awivest_child_social_urls' filter.
 *
 * @param string $network linkedin|instagram|facebook|youtube|x.
 * @return string
 */
function awivest_child_social_url( $network ) {
	$urls = (array) apply_filters(
		'awivest_child_social_urls',
		array(
			'linkedin'  => 'https://www.linkedin.com/company/africa-women-investors/',
			'instagram' => 'https://www.instagram.com/africawomeninvestor/',
			'facebook'  => 'https://web.facebook.com/africanwomeninvestors/',
			'youtube'   => 'https://www.youtube.com/@africanwomeninvestors5417',
			'x'         => 'https://x.com/Awivest1',
		)
	);
	return isset( $urls[ $network ] ) ? (string) $urls[ $network ] : home_url( '/' );
}

/**
 * URL of an image shipped in assets/img (unescaped; escape on output).
 *
 * @param string $file File name, e.g. 'logo.webp'.
 * @return string
 */
function awivest_child_img( $file ) {
	return get_stylesheet_directory_uri() . '/assets/img/' . rawurlencode( basename( (string) $file ) );
}

/**
 * True on the marketing templates that are fully styled by the prototype CSS,
 * where the parent stylesheet is not needed (it would leak .btn/.card/.section rules).
 * The portal keeps the parent stylesheet because the plugin's forms rely on it.
 *
 * @return bool
 */
function awivest_child_is_prototype_page() {
	$is = in_array( awivest_child_current_key(), array( 'home', 'about', 'investments', 'events', 'gallery', 'contact', 'conference2019', 'summit2025' ), true );
	return (bool) apply_filters( 'awivest_child_is_prototype_page', $is );
}

/**
 * True when a known SEO plugin prints its own meta description.
 *
 * @return bool
 */
function awivest_child_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

/**
 * Cache-busting version for a child asset: file mtime, else the theme version.
 *
 * @param string $relative Path relative to the child theme root.
 * @return string
 */
function awivest_child_asset_version( $relative ) {
	$path = get_stylesheet_directory() . $relative;
	return file_exists( $path ) ? AWIVEST_CHILD_VERSION . '.' . filemtime( $path ) : AWIVEST_CHILD_VERSION;
}

/**
 * Prototype stylesheet (site-wide, after the parent) and deferred footer script.
 */
function awivest_child_prototype_assets() {
	$css  = file_exists( get_stylesheet_directory() . '/assets/css/prototype.min.css' ) && ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '/assets/css/prototype.min.css' : '/assets/css/prototype.css';
	$js   = '/assets/js/prototype.js';
	$uri  = get_stylesheet_directory_uri();
	$deps = array();
	if ( awivest_child_is_prototype_page() ) {
		wp_dequeue_style( 'awivest' );
	} elseif ( wp_style_is( 'awivest', 'registered' ) ) {
		$deps[] = 'awivest';
	}
	wp_enqueue_style( 'awivest-prototype', $uri . $css, $deps, awivest_child_asset_version( $css ) );

	wp_enqueue_script(
		'awivest-prototype',
		$uri . $js,
		array(),
		awivest_child_asset_version( $js ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	$urls = array();
	foreach ( array_keys( awivest_child_page_paths() ) as $key ) {
		$urls[ $key ] = esc_url_raw( awivest_child_url( $key ) );
	}
	wp_add_inline_script(
		'awivest-prototype',
		'window.awivestProto=' . wp_json_encode(
			array(
				'urls'      => $urls,
				'searchUrl' => esc_url_raw( home_url( '/?s=' ) ),
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'awivest_child_prototype_assets', 15 );

/**
 * URL of a file in the WordPress uploads folder (unescaped; escape on output).
 * Used by the event archive templates for speaker photos already in the Media Library.
 *
 * @param string $relative Path below wp-content/uploads, e.g. '2025/01/frank.webp'.
 * @return string
 */
function awivest_child_upload( $relative ) {
	$dir = wp_get_upload_dir();
	return trailingslashit( $dir['baseurl'] ) . ltrim( (string) $relative, '/' );
}

/**
 * True on the event archive pages (Conferences, Wealth Summit 25).
 *
 * @return bool
 */
function awivest_child_is_event_page() {
	return in_array( awivest_child_current_key(), array( 'conference2019', 'summit2025' ), true );
}

/**
 * Event archive stylesheet (child 1.6.0), only on Conferences and Wealth Summit 25.
 */
function awivest_child_event_assets() {
	if ( ! awivest_child_is_event_page() ) {
		return;
	}
	$rel = '/assets/css/events.css';
	wp_enqueue_style( 'awivest-child-events', get_stylesheet_directory_uri() . $rel, array( 'awivest-prototype' ), awivest_child_asset_version( $rel ) );
}
add_action( 'wp_enqueue_scripts', 'awivest_child_event_assets', 21 );
