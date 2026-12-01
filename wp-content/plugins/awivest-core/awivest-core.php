<?php
/**
 * Plugin Name:       AWIVEST Core (Security & Performance)
 * Plugin URI:        https://github.com/moselanto/awivest.com
 * Description:       Site-wide hardening and speed for awivest.com: security headers, HSTS, login rate limiting, session expiry, password policy, user-enumeration and XML-RPC lockdown, REST CORS, and front-end weight trimming. Theme-independent, so it keeps working if the theme changes. Every feature has an off-switch filter.
 * Version:           1.0.1
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            AWIVEST
 * License:           GPL-2.0-or-later
 * Text Domain:       awivest-core
 *
 * @package AWIVEST_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'AWIVEST_CORE_VERSION', '1.0.1' );
define( 'AWIVEST_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once AWIVEST_CORE_DIR . 'includes/helpers.php';
require_once AWIVEST_CORE_DIR . 'includes/headers.php';
require_once AWIVEST_CORE_DIR . 'includes/auth.php';
require_once AWIVEST_CORE_DIR . 'includes/hardening.php';
require_once AWIVEST_CORE_DIR . 'includes/performance.php';
require_once AWIVEST_CORE_DIR . 'includes/inventory.php';
