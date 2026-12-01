<?php
/**
 * Central configuration and request helpers (security hardening, 2.12.0).
 *
 * Secrets: every key/secret is read from, in order,
 *   1. a PHP constant in wp-config.php   (e.g. define( 'AWIVEST_MPESA_PASSKEY', '...' );)
 *   2. a server environment variable     (e.g. SetEnv AWIVEST_MPESA_PASSKEY ... / cPanel env)
 *   3. the WordPress option saved on the Settings screen (legacy fallback).
 * Nothing is hard-coded in the plugin. When a constant or env var is set, the
 * Settings screen shows the field as "managed in wp-config / environment".
 *
 * Client IP: the site sits behind the Sucuri WAF, so REMOTE_ADDR is a Sucuri
 * edge address for every visitor. The real address is read from
 * X-Sucuri-ClientIP / CF-Connecting-IP / X-Forwarded-For ONLY when the request
 * really came from a trusted proxy range, so the header cannot be spoofed by
 * someone hitting the origin server directly.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AWIVEST_Config {

	/** Map of setting key => option name. */
	const SECRETS = array(
		'mpesa_consumer_key'    => 'awivest_mpesa_consumer_key',
		'mpesa_consumer_secret' => 'awivest_mpesa_consumer_secret',
		'mpesa_shortcode'       => 'awivest_mpesa_shortcode',
		'mpesa_passkey'         => 'awivest_mpesa_passkey',
		'mpesa_env'             => 'awivest_mpesa_env',
		'mpesa_callback_token'  => 'awivest_mpesa_callback_token',
		'pandadoc_api_key'      => 'awivest_pandadoc_api_key',
		'pandadoc_webhook_key'  => 'awivest_pandadoc_webhook_secret',
		'captcha_secret_key'    => 'awivest_captcha_secret_key',
	);

	/** Sucuri WAF + Cloudflare edge ranges (CIDR). Filterable. */
	const TRUSTED_PROXIES = array(
		'192.88.134.0/23',
		'185.93.228.0/22',
		'66.248.200.0/22',
		'208.109.0.0/22',
		'2a02:fe80::/29',
		'173.245.48.0/20',
		'103.21.244.0/22',
		'103.22.200.0/22',
		'103.31.4.0/22',
		'141.101.64.0/18',
		'108.162.192.0/18',
		'190.93.240.0/20',
		'188.114.96.0/20',
		'197.234.240.0/22',
		'198.41.128.0/17',
		'162.158.0.0/15',
		'104.16.0.0/13',
		'104.24.0.0/14',
		'172.64.0.0/13',
		'131.0.72.0/22',
	);

	/**
	 * Read a secret/setting: constant > environment variable > option.
	 *
	 * @param string $key Key from self::SECRETS.
	 * @param string $default Default value.
	 * @return string
	 */
	public static function get( $key, $default = '' ) {
		$const = 'AWIVEST_' . strtoupper( $key );
		if ( defined( $const ) && '' !== (string) constant( $const ) ) {
			return trim( (string) constant( $const ) );
		}
		$env = getenv( $const );
		if ( false !== $env && '' !== $env ) {
			return trim( (string) $env );
		}
		$option = isset( self::SECRETS[ $key ] ) ? self::SECRETS[ $key ] : 'awivest_' . $key;
		return trim( (string) get_option( $option, $default ) );
	}

	/** True when the value is supplied by wp-config.php or the environment. */
	public static function is_external( $key ) {
		$const = 'AWIVEST_' . strtoupper( $key );
		return ( defined( $const ) && '' !== (string) constant( $const ) ) || ( false !== getenv( $const ) && '' !== getenv( $const ) );
	}

	/**
	 * Return the M-Pesa callback token, creating a random one on first use.
	 */
	public static function mpesa_callback_token() {
		$token = self::get( 'mpesa_callback_token' );
		if ( '' === $token ) {
			$token = wp_generate_password( 40, false, false );
			update_option( 'awivest_mpesa_callback_token', $token, false );
		}
		return $token;
	}

	/**
	 * Real visitor IP, proxy-aware and spoof-resistant.
	 */
	public static function client_ip() {
		$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		if ( ! filter_var( $remote, FILTER_VALIDATE_IP ) ) {
			return '';
		}
		if ( ! self::is_trusted_proxy( $remote ) ) {
			return $remote;
		}
		foreach ( array( 'HTTP_X_SUCURI_CLIENTIP', 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP' ) as $header ) {
			if ( empty( $_SERVER[ $header ] ) ) {
				continue;
			}
			$parts     = explode( ',', sanitize_text_field( wp_unslash( $_SERVER[ $header ] ) ) );
			$candidate = trim( $parts[0] );
			if ( filter_var( $candidate, FILTER_VALIDATE_IP ) ) {
				return $candidate;
			}
		}
		return $remote;
	}

	private static function is_trusted_proxy( $ip ) {
		$ranges = apply_filters( 'awivest_trusted_proxies', self::TRUSTED_PROXIES );
		foreach ( (array) $ranges as $cidr ) {
			if ( self::ip_in_range( $ip, $cidr ) ) {
				return true;
			}
		}
		return false;
	}

	/** CIDR match for IPv4 and IPv6. */
	public static function ip_in_range( $ip, $cidr ) {
		if ( false === strpos( $cidr, '/' ) ) {
			return $ip === $cidr;
		}
		list( $subnet, $bits ) = explode( '/', $cidr, 2 );
		$ip_bin  = @inet_pton( $ip );
		$net_bin = @inet_pton( $subnet );
		if ( false === $ip_bin || false === $net_bin || strlen( $ip_bin ) !== strlen( $net_bin ) ) {
			return false;
		}
		$bits  = (int) $bits;
		$bytes = intdiv( $bits, 8 );
		$rem   = $bits % 8;
		if ( substr( $ip_bin, 0, $bytes ) !== substr( $net_bin, 0, $bytes ) ) {
			return false;
		}
		if ( 0 === $rem ) {
			return true;
		}
		$mask = chr( ( 0xff << ( 8 - $rem ) ) & 0xff );
		return ( $ip_bin[ $bytes ] & $mask ) === ( $net_bin[ $bytes ] & $mask );
	}

	/**
	 * Simple fixed-window rate limiter backed by transients.
	 *
	 * @param string $bucket  Logical name, e.g. 'login'.
	 * @param string $subject Who is being limited (IP, IP|email...).
	 * @param int    $max     Allowed hits per window.
	 * @param int    $window  Window length in seconds.
	 * @return bool True when the limit is exceeded.
	 */
	public static function too_many( $bucket, $subject, $max, $window ) {
		$key  = 'awivest_rl_' . $bucket . '_' . md5( $subject );
		$hits = (int) get_transient( $key );
		if ( $hits >= $max ) {
			return true;
		}
		set_transient( $key, $hits + 1, $window );
		return false;
	}

	/** Reset a limiter bucket (e.g. after a successful login). */
	public static function reset_limit( $bucket, $subject ) {
		delete_transient( 'awivest_rl_' . $bucket . '_' . md5( $subject ) );
	}

	/**
	 * Neutralise spreadsheet formulas in CSV cells (CSV/formula injection).
	 */
	public static function csv_safe( $value ) {
		$value = (string) $value;
		if ( '' !== $value && in_array( $value[0], array( '=', '+', '-', '@', "\t", "\r" ), true ) ) {
			return "'" . $value;
		}
		return $value;
	}

	/** Minimum password length for members (NIST SP 800-63B: length over complexity). */
	public static function min_password_length() {
		return (int) apply_filters( 'awivest_min_password_length', 12 );
	}
}
