<?php
/**
 * AWIVEST Child theme bootstrap.
 *
 * The parent theme loads its stylesheet; this file adds the prototype design
 * (inc/prototype.php), the child overrides and site-specific modules from /inc.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

define( 'AWIVEST_CHILD_VERSION', '1.8.3' );

require_once get_stylesheet_directory() . '/inc/portal.php';
require_once get_stylesheet_directory() . '/inc/prototype.php';
require_once get_stylesheet_directory() . '/inc/performance.php';
require_once get_stylesheet_directory() . '/inc/contact-guard.php';

/**
 * Child stylesheet, loaded after the prototype CSS so overrides win.
 */
function awivest_child_assets() {
	$rel  = file_exists( get_stylesheet_directory() . '/assets/css/child.min.css' ) && ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '/assets/css/child.min.css' : '/assets/css/child.css';
	$path = get_stylesheet_directory() . $rel;
	if ( file_exists( $path ) && filesize( $path ) > 0 ) {
		wp_enqueue_style( 'awivest-child', get_stylesheet_directory_uri() . $rel, array( 'awivest-prototype' ), awivest_child_asset_version( $rel ) );
	}
}
add_action( 'wp_enqueue_scripts', 'awivest_child_assets', 20 );

/**
 * 1.8.2: serve a light WebP instead of the 1.6 MB PNG used inside the
 * "AWI Investor Education Forum" story (same photo, about 95 KB).
 *
 * @param string $content Post content.
 * @return string
 */
function awivest_child_light_content_images( $content ) {
	if ( false === strpos( $content, 'background-small-1536x861' ) ) {
		return $content;
	}
	$content = preg_replace( '~\ssrcset="[^"]*background-small[^"]*"~', '', $content );
	$content = preg_replace( '~\ssizes="[^"]*"(?=[^>]*background-small)~', '', $content );
	return preg_replace( '~https?://[^"\'\s]+/background-small-1536x861\.png~', esc_url( awivest_child_img( 'news-forum-room.webp' ) ), $content );
}
add_filter( 'the_content', 'awivest_child_light_content_images', 20 );
add_filter( 'post_thumbnail_html', 'awivest_child_light_content_images', 20 );
