<?php
/**
 * Read-only software inventory for the monthly update check.
 *
 * GET /wp-json/awivest-core/v1/inventory
 * Header: Authorization: Bearer <token>
 *
 * The token comes from the AWIVEST_INVENTORY_TOKEN constant/env var, or is
 * generated on first use and shown to administrators under
 * Tools > AWIVEST Inventory. It returns versions only: no users, content or
 * secrets. Requests are rate limited and compared in constant time.
 *
 * @package AWIVEST_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Current inventory token.
 *
 * @return string
 */
function awivest_core_inventory_token() {
	if ( defined( 'AWIVEST_INVENTORY_TOKEN' ) && '' !== (string) AWIVEST_INVENTORY_TOKEN ) {
		return (string) AWIVEST_INVENTORY_TOKEN;
	}
	$env = getenv( 'AWIVEST_INVENTORY_TOKEN' );
	if ( false !== $env && '' !== $env ) {
		return (string) $env;
	}
	$token = (string) get_option( 'awivest_core_inventory_token', '' );
	if ( '' === $token ) {
		$token = wp_generate_password( 48, false, false );
		update_option( 'awivest_core_inventory_token', $token, false );
	}
	return $token;
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'awivest-core/v1',
			'/inventory',
			array(
				'methods'             => 'GET',
				'callback'            => 'awivest_core_inventory',
				'permission_callback' => 'awivest_core_inventory_auth',
			)
		);
	}
);

/**
 * Bearer-token check with rate limiting (10 requests per IP per hour).
 *
 * @param WP_REST_Request $request Request.
 * @return bool|WP_Error
 */
function awivest_core_inventory_auth( $request ) {
	$ip  = awivest_core_ip();
	$key = 'awivest_core_inv_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 10 ) {
		return new WP_Error( 'rate_limited', 'Too many requests.', array( 'status' => 429 ) );
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	$auth = (string) $request->get_header( 'authorization' );
	if ( 0 !== stripos( $auth, 'Bearer ' ) ) {
		return new WP_Error( 'forbidden', 'Forbidden.', array( 'status' => 403 ) );
	}
	return hash_equals( awivest_core_inventory_token(), trim( substr( $auth, 7 ) ) ) ? true : new WP_Error( 'forbidden', 'Forbidden.', array( 'status' => 403 ) );
}

/**
 * Build the inventory.
 *
 * @return WP_REST_Response
 */
function awivest_core_inventory() {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	require_once ABSPATH . 'wp-admin/includes/update.php';
	wp_version_check();
	wp_update_plugins();
	wp_update_themes();

	global $wp_version;
	$core_updates  = get_core_updates();
	$latest_core   = ( is_array( $core_updates ) && isset( $core_updates[0]->version ) ) ? $core_updates[0]->version : $wp_version;
	$plugin_update = get_site_transient( 'update_plugins' );
	$theme_update  = get_site_transient( 'update_themes' );

	$plugins = array();
	foreach ( get_plugins() as $file => $data ) {
		$slug      = dirname( $file );
		$plugins[] = array(
			'name'      => $data['Name'],
			'slug'      => '.' === $slug ? basename( $file, '.php' ) : $slug,
			'version'   => $data['Version'],
			'active'    => is_plugin_active( $file ),
			'update_to' => isset( $plugin_update->response[ $file ]->new_version ) ? $plugin_update->response[ $file ]->new_version : null,
		);
	}
	$themes = array();
	foreach ( wp_get_themes() as $stylesheet => $theme ) {
		$themes[] = array(
			'name'      => $theme->get( 'Name' ),
			'slug'      => $stylesheet,
			'version'   => $theme->get( 'Version' ),
			'active'    => get_stylesheet() === $stylesheet || get_template() === $stylesheet,
			'update_to' => isset( $theme_update->response[ $stylesheet ]['new_version'] ) ? $theme_update->response[ $stylesheet ]['new_version'] : null,
		);
	}

	$response = new WP_REST_Response(
		array(
			'site'         => home_url(),
			'generated_at' => gmdate( 'c' ),
			'wordpress'    => array(
				'version'   => $wp_version,
				'latest'    => $latest_core,
				'update_to' => version_compare( $latest_core, $wp_version, '>' ) ? $latest_core : null,
			),
			'php'          => PHP_VERSION,
			'mysql'        => $GLOBALS['wpdb']->db_version(),
			'plugins'      => $plugins,
			'themes'       => $themes,
		)
	);
	$response->header( 'Cache-Control', 'no-store' );
	return $response;
}

/**
 * Tools > AWIVEST Inventory: shows the token to administrators.
 */
add_action(
	'admin_menu',
	function () {
		add_management_page(
			'AWIVEST Inventory',
			'AWIVEST Inventory',
			'manage_options',
			'awivest-inventory',
			function () {
				if ( ! current_user_can( 'manage_options' ) ) {
					return;
				}
				echo '<div class="wrap"><h1>AWIVEST Inventory</h1>';
				echo '<p>Read-only endpoint for the monthly update check: <code>' . esc_html( rest_url( 'awivest-core/v1/inventory' ) ) . '</code></p>';
				echo '<p>Send header <code>Authorization: Bearer TOKEN</code>. Token:</p>';
				echo '<p><input type="password" readonly class="large-text code" onfocus="this.type=\'text\';this.select()" value="' . esc_attr( awivest_core_inventory_token() ) . '"></p>';
				echo '<p class="description">To rotate it, define AWIVEST_INVENTORY_TOKEN in wp-config.php.</p></div>';
			}
		);
	}
);
