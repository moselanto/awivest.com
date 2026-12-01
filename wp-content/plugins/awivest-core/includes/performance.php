<?php
/**
 * Front-end weight trimming. Target: < 1 MB home page, LCP < 2.5 s on mobile.
 *
 * Each block is safe on its own and can be disabled with its feature filter.
 *
 * @package AWIVEST_Core
 */

defined( 'ABSPATH' ) || exit;

// 1. Emojis (1 script + inline CSS on every page).
if ( awivest_core_enabled( 'disable_emojis' ) ) {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}

// 2. oEmbed discovery + wp-embed script.
if ( awivest_core_enabled( 'disable_embeds' ) ) {
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	add_action( 'wp_footer', function () {
		wp_dequeue_script( 'wp-embed' );
	} );
}

// 3. Head clean-up.
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

/**
 * 4. Dequeue plugin assets on pages that do not use them.
 */
function awivest_core_trim_assets() {
	if ( is_admin() || ! awivest_core_enabled( 'trim_assets' ) ) {
		return;
	}

	// Dashicons only for logged-in users (admin bar).
	if ( ! is_user_logged_in() ) {
		wp_dequeue_style( 'dashicons' );
	}

	// jQuery Migrate is only needed by very old plugins.
	if ( ! is_user_logged_in() ) {
		$scripts = wp_scripts();
		if ( isset( $scripts->registered['jquery'] ) && ! empty( $scripts->registered['jquery']->deps ) ) {
			$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
		}
	}

	// WooCommerce: keep assets only on shop, cart, checkout, account and product pages.
	if ( class_exists( 'WooCommerce' ) && ! ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		foreach ( array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'wc-blocks-style', 'wc-blocks-vendors-style', 'woosq-frontend', 'woosw-frontend', 'woosq-feather', 'woosw-feather', 'slick', 'magnific-popup' ) as $h ) {
			wp_dequeue_style( $h );
		}
		foreach ( array( 'wc-cart-fragments', 'woocommerce', 'wc-add-to-cart', 'woosq-frontend', 'woosw-frontend', 'js-cookie', 'jquery-blockui', 'sourcebuster-js', 'wc-order-attribution' ) as $h ) {
			wp_dequeue_script( $h );
		}
	}

	// Contact Form 7 / WPForms: only where a form is rendered.
	$post    = is_singular() ? get_post() : null;
	$content = $post ? (string) $post->post_content . (string) get_post_meta( $post->ID, '_elementor_data', true ) : '';
	if ( false === strpos( $content, 'contact-form-7' ) && false === stripos( $content, 'wpcf7' ) ) {
		wp_dequeue_style( 'contact-form-7' );
		wp_dequeue_script( 'contact-form-7' );
		wp_dequeue_script( 'swv' );
	}
	if ( false === stripos( $content, 'wpforms' ) ) {
		wp_dequeue_style( 'wpforms-full' );
		wp_dequeue_style( 'wpforms-classic-full' );
		wp_dequeue_style( 'wpforms-modern-full' );
	}

	// Block library CSS is unused on Elementor-only pages.
	if ( $post && 'builder' === get_post_meta( $post->ID, '_elementor_edit_mode', true ) && ! has_blocks( $post ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'awivest_core_trim_assets', 999 );

/**
 * 5. Defer non-critical scripts (jQuery stays blocking for compatibility).
 *
 * @param string $tag    Script tag.
 * @param string $handle Handle.
 * @return string
 */
function awivest_core_defer_scripts( $tag, $handle ) {
	if ( is_admin() || ! awivest_core_enabled( 'defer_scripts' ) ) {
		return $tag;
	}
	$skip = (array) apply_filters( 'awivest_core_no_defer', array( 'jquery', 'jquery-core', 'jquery-migrate', 'wp-i18n', 'wp-hooks' ) );
	if ( in_array( $handle, $skip, true ) || false !== strpos( $tag, ' defer' ) || false !== strpos( $tag, ' async' ) || false === strpos( $tag, ' src=' ) ) {
		return $tag;
	}
	return str_replace( ' src=', ' defer src=', $tag );
}
add_filter( 'script_loader_tag', 'awivest_core_defer_scripts', 10, 2 );

/**
 * 6. Heartbeat: slower in the editor, off on the front end.
 */
add_filter( 'heartbeat_settings', function ( $settings ) {
	$settings['interval'] = 60;
	return $settings;
} );
add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_user_logged_in() ) {
		wp_deregister_script( 'heartbeat' );
	}
}, 1 );

/**
 * 7. Images: async decoding everywhere; first content image is eager (LCP).
 *
 * @param array $attr Attributes.
 * @return array
 */
function awivest_core_image_attrs( $attr ) {
	$attr['decoding'] = 'async';
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'awivest_core_image_attrs' );
add_filter( 'wp_omit_loading_attr_threshold', function () {
	return 1;
} );

/**
 * 8. Resource hints: drop the DNS prefetch for s.w.org (emoji CDN).
 *
 * @param array  $urls URLs.
 * @param string $type Hint type.
 * @return array
 */
function awivest_core_resource_hints( $urls, $type ) {
	if ( 'dns-prefetch' === $type ) {
		$urls = array_filter(
			$urls,
			function ( $u ) {
				$href = is_array( $u ) ? ( $u['href'] ?? '' ) : $u;
				return false === strpos( (string) $href, 's.w.org' );
			}
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'awivest_core_resource_hints', 10, 2 );

/**
 * 9. Limit post revisions (database bloat) unless wp-config sets it.
 */
if ( ! defined( 'WP_POST_REVISIONS' ) ) {
	add_filter( 'wp_revisions_to_keep', function () {
		return 10;
	} );
}
