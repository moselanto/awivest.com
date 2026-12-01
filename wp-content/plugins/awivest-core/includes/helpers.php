<?php
/**
 * Shared helpers.
 *
 * @package AWIVEST_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a feature is enabled. Disable any feature from wp-config.php or a
 * snippet with: add_filter( 'awivest_core_feature_<name>', '__return_false' );
 *
 * @param string $name Feature name.
 * @return bool
 */
function awivest_core_enabled( $name ) {
	return (bool) apply_filters( 'awivest_core_feature_' . $name, true );
}

/**
 * Real client IP. Reuses the Investor Portal's proxy-aware helper when present
 * (Sucuri/Cloudflare aware, spoof resistant), otherwise REMOTE_ADDR.
 *
 * @return string
 */
function awivest_core_ip() {
	if ( class_exists( 'AWIVEST_Config' ) ) {
		return AWIVEST_Config::client_ip();
	}
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';
}
