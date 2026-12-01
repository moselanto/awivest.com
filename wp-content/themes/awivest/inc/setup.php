<?php
/**
 * Theme supports, menus, widget areas and assets.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function awivest_setup() {
	load_theme_textdomain( 'awivest', AWIVEST_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_editor_style( 'assets/css/main.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'awivest' ),
			'footer'  => __( 'Footer menu', 'awivest' ),
			'legal'   => __( 'Legal menu (bottom bar)', 'awivest' ),
		)
	);

	// Sensible image sizes for cards and heroes (WebP is produced by the image optimisation plugin).
	add_image_size( 'awivest-card', 640, 400, true );
	add_image_size( 'awivest-hero', 1600, 800, true );
}
add_action( 'after_setup_theme', 'awivest_setup' );

/**
 * Content width for embeds.
 */
function awivest_content_width() {
	$GLOBALS['content_width'] = (int) apply_filters( 'awivest_content_width', 1200 );
}
add_action( 'after_setup_theme', 'awivest_content_width', 0 );

/**
 * Widget areas.
 */
function awivest_widgets_init() {
	$common = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);
	register_sidebar( array_merge( $common, array( 'name' => __( 'Blog sidebar', 'awivest' ), 'id' => 'sidebar-1' ) ) );
	register_sidebar( array_merge( $common, array( 'name' => __( 'Footer column', 'awivest' ), 'id' => 'footer-1' ) ) );
}
add_action( 'widgets_init', 'awivest_widgets_init' );

/**
 * Front-end assets: one stylesheet, one deferred script, no jQuery, no web fonts.
 */
function awivest_assets() {
	$css = '/assets/css/main.css';
	$js  = '/assets/js/main.js';
	wp_enqueue_style( 'awivest', AWIVEST_THEME_URI . $css, array(), awivest_asset_version( $css ) );
	wp_enqueue_script(
		'awivest',
		AWIVEST_THEME_URI . $js,
		array(),
		awivest_asset_version( $js ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'awivest_assets' );

/**
 * Cache-busting version: file modification time (falls back to theme version).
 *
 * @param string $relative Path relative to the theme root.
 * @return string
 */
function awivest_asset_version( $relative ) {
	$path = AWIVEST_THEME_DIR . $relative;
	return file_exists( $path ) ? (string) filemtime( $path ) : AWIVEST_THEME_VERSION;
}

/**
 * Add a "no-js" -> "js" switch without a render-blocking script file.
 */
function awivest_js_class() {
	echo "<script>document.documentElement.classList.replace('no-js','js');</script>\n";
}
add_action( 'wp_head', 'awivest_js_class', 0 );
