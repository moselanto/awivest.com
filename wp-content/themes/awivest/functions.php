<?php
/**
 * AWIVEST parent theme bootstrap.
 *
 * Keep this file tiny: it only defines constants and loads the modules in /inc.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

define( 'AWIVEST_THEME_VERSION', '1.0.0' );
define( 'AWIVEST_THEME_DIR', get_template_directory() );
define( 'AWIVEST_THEME_URI', get_template_directory_uri() );

require_once AWIVEST_THEME_DIR . '/inc/setup.php';
require_once AWIVEST_THEME_DIR . '/inc/template-tags.php';
require_once AWIVEST_THEME_DIR . '/inc/customizer.php';
require_once AWIVEST_THEME_DIR . '/inc/elementor.php';
require_once AWIVEST_THEME_DIR . '/inc/woocommerce.php';
