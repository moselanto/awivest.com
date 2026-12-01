<?php
/**
 * Authentication hardening: rate limiting, session expiry, password policy,
 * generic login errors.
 *
 * Password hashing: WordPress 6.8+ hashes passwords with bcrypt
 * (password_hash, cost 10+) and re-hashes old phpass hashes on next login, so
 * no custom hashing is added here (custom crypto would be weaker).
 *
 * @package AWIVEST_Core
 */

defined( 'ABSPATH' ) || exit;

const AWIVEST_CORE_LOGIN_MAX_PER_USER = 5;   // failures per IP+username per window.
const AWIVEST_CORE_LOGIN_MAX_PER_IP   = 20;  // failures per IP per window.
const AWIVEST_CORE_LOGIN_WINDOW       = 900; // 15 minutes.

/**
 * Transient key helper.
 *
 * @param string $scope   'ip' or 'user'.
 * @param string $subject Value.
 * @return string
 */
function awivest_core_lock_key( $scope, $subject ) {
	return 'awivest_core_lf_' . $scope . '_' . md5( strtolower( $subject ) );
}

/**
 * Block authentication while a lockout is active (runs before password check).
 *
 * @param WP_User|WP_Error|null $user     Result so far.
 * @param string                $username Username or email.
 * @return WP_User|WP_Error|null
 */
function awivest_core_check_lockout( $user, $username ) {
	if ( ! awivest_core_enabled( 'login_rate_limit' ) || '' === (string) $username ) {
		return $user;
	}
	$ip = awivest_core_ip();
	$by_user = (int) get_transient( awivest_core_lock_key( 'user', $ip . '|' . $username ) );
	$by_ip   = (int) get_transient( awivest_core_lock_key( 'ip', $ip ) );
	if ( $by_user >= AWIVEST_CORE_LOGIN_MAX_PER_USER || $by_ip >= AWIVEST_CORE_LOGIN_MAX_PER_IP ) {
		return new WP_Error( 'awivest_locked', __( 'Too many failed sign-in attempts. Please wait 15 minutes and try again.', 'awivest-core' ) );
	}
	return $user;
}
add_filter( 'authenticate', 'awivest_core_check_lockout', 1, 2 );

/**
 * Count a failed login.
 *
 * @param string $username Username.
 */
function awivest_core_login_failed( $username ) {
	if ( ! awivest_core_enabled( 'login_rate_limit' ) ) {
		return;
	}
	$ip = awivest_core_ip();
	foreach ( array( array( 'user', $ip . '|' . $username ), array( 'ip', $ip ) ) as $pair ) {
		$key = awivest_core_lock_key( $pair[0], $pair[1] );
		set_transient( $key, (int) get_transient( $key ) + 1, AWIVEST_CORE_LOGIN_WINDOW );
	}
}
add_action( 'wp_login_failed', 'awivest_core_login_failed' );

/**
 * Clear the per-user counter after a successful login.
 *
 * @param string $username Username.
 */
function awivest_core_login_ok( $username ) {
	delete_transient( awivest_core_lock_key( 'user', awivest_core_ip() . '|' . $username ) );
}
add_action( 'wp_login', 'awivest_core_login_ok' );

/**
 * Generic error so attackers cannot tell whether a username exists.
 *
 * @param string $error Original message.
 * @return string
 */
function awivest_core_generic_login_error( $error ) {
	if ( false !== strpos( (string) $error, 'Too many failed' ) ) {
		return $error;
	}
	return __( 'Sign-in failed. Check your details and try again.', 'awivest-core' );
}
add_filter( 'login_errors', 'awivest_core_generic_login_error' );

/**
 * Session expiry: 8 hours for administrators/editors, 12 hours for others;
 * "Remember me" extends to 7 days (never the 14-day WordPress default).
 *
 * @param int  $seconds  Default length.
 * @param int  $user_id  User.
 * @param bool $remember Remember me.
 * @return int
 */
function awivest_core_session_length( $seconds, $user_id, $remember ) {
	if ( ! awivest_core_enabled( 'session_expiry' ) ) {
		return $seconds;
	}
	if ( $remember ) {
		return 7 * DAY_IN_SECONDS;
	}
	return user_can( $user_id, 'edit_others_posts' ) ? 8 * HOUR_IN_SECONDS : 12 * HOUR_IN_SECONDS;
}
add_filter( 'auth_cookie_expiration', 'awivest_core_session_length', 10, 3 );

/**
 * Minimum password length (12) on profile edits, resets and registration.
 *
 * @param WP_Error $errors Errors.
 */
function awivest_core_password_policy( $errors ) {
	if ( ! awivest_core_enabled( 'password_policy' ) ) {
		return;
	}
	$pass = '';
	foreach ( array( 'pass1', 'password_1', 'password' ) as $field ) {
		if ( ! empty( $_POST[ $field ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- core verifies the nonce for these forms.
			$pass = (string) wp_unslash( $_POST[ $field ] ); // phpcs:ignore WordPress.Security.NonceVerification,WordPress.Security.ValidatedSanitizedInput -- password, never output.
			break;
		}
	}
	$min = (int) apply_filters( 'awivest_core_min_password_length', 12 );
	if ( '' !== $pass && strlen( $pass ) < $min ) {
		/* translators: %d: minimum length. */
		$errors->add( 'awivest_weak_password', sprintf( __( 'Please use a password of at least %d characters. A short sentence works well.', 'awivest-core' ), $min ) );
	}
}
add_action( 'user_profile_update_errors', 'awivest_core_password_policy' );
add_action( 'validate_password_reset', 'awivest_core_password_policy' );
add_action( 'woocommerce_save_account_details_errors', 'awivest_core_password_policy' );

/**
 * Destroy other sessions when a user changes their password (session hijack defence).
 *
 * @param int $user_id User.
 */
function awivest_core_logout_other_sessions( $user_id ) {
	if ( get_current_user_id() === (int) $user_id ) {
		wp_destroy_other_sessions();
	} else {
		WP_Session_Tokens::get_instance( $user_id )->destroy_all();
	}
}
add_action( 'after_password_reset', function ( $user ) {
	WP_Session_Tokens::get_instance( $user->ID )->destroy_all();
} );
add_action( 'profile_update', function ( $user_id, $old ) {
	$new = get_userdata( $user_id );
	if ( $new && $old && $new->user_pass !== $old->user_pass ) {
		awivest_core_logout_other_sessions( $user_id );
	}
}, 10, 2 );
