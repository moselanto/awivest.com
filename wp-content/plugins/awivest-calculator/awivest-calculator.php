<?php
/**
 * Plugin Name:       AWIVEST Investment Tools
 * Description:       Adds the AWIVEST Investment Calculator and the AWI Fund Scenario Planner. Shortcodes: [awivest_calculator] and [awivest_fund_planner]. Full-screen links: /awi-calculator/ and /awi-fund-planner/.
 * Version:           1.3.1
 * Requires at least: 5.0
 * Requires PHP:      5.6
 * Author:            Moses Njeru Munyi
 * License:           GPL-2.0-or-later
 * Text Domain:       awivest-calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AWI_CALC_VERSION', '1.3.1' );
define( 'AWI_CALC_SLUG', 'awi-calculator' );
define( 'AWI_CALC_APP', plugin_dir_path( __FILE__ ) . 'app/index.html' );

/* ---------- Shortcode: [awivest_calculator] ---------- */
function awi_calc_frame( $atts, $tag, $file, $title ) {
	$atts = shortcode_atts(
		array(
			'height' => '1800',
			'header' => 'no', // "yes" shows the calculator's own AWIVEST header and footer inside the page.
		),
		$atts,
		$tag
	);

	$GLOBALS['awi_calc_used'] = true;

	$height = absint( $atts['height'] );
	if ( ! $height ) {
		$height = 1800;
	}
	$src = add_query_arg(
		array(
			'embed' => ( 'yes' === strtolower( $atts['header'] ) ) ? '0' : '1',
			'v'     => AWI_CALC_VERSION,
		),
		plugins_url( 'app/' . $file, __FILE__ )
	);

	return '<div class="awi-calc-wrap" style="width:100%;max-width:100%;margin:0 auto;clear:both;">'
		. '<iframe class="awi-calc-frame" src="' . esc_url( $src ) . '" title="' . esc_attr( $title ) . '"'
		. ' style="display:block;width:1px;min-width:100%;max-width:100%;height:' . $height . 'px;border:0;overflow:hidden;" scrolling="no" allow="clipboard-write"></iframe>'
		. '</div>';
}
function awi_calc_shortcode( $atts ) {
	return awi_calc_frame( $atts, 'awivest_calculator', 'index.html', 'AWIVEST Investment Calculator' );
}
add_shortcode( 'awivest_calculator', 'awi_calc_shortcode' );

function awi_planner_shortcode( $atts ) {
	return awi_calc_frame( $atts, 'awivest_fund_planner', 'planner.html', 'AWI Fund Scenario Planner' );
}
add_shortcode( 'awivest_fund_planner', 'awi_planner_shortcode' );

/* Resizes the calculator frame to fit its content and handles the "See results" scroll on phones. */
function awi_calc_footer_script() {
	if ( empty( $GLOBALS['awi_calc_used'] ) ) {
		return;
	}
	?>
<script>
(function(){
	window.addEventListener('message', function(e){
		var d = e.data;
		if (!d || typeof d !== 'object' || d.source !== 'awi-calc') { return; }
		var frames = document.querySelectorAll('iframe.awi-calc-frame');
		for (var i = 0; i < frames.length; i++) {
			if (frames[i].contentWindow !== e.source) { continue; }
			if (d.type === 'height' && d.height > 200) {
				frames[i].style.height = Math.ceil(d.height) + 'px';
			}
			if (d.type === 'scroll') {
				var top = frames[i].getBoundingClientRect().top + (window.pageYOffset || document.documentElement.scrollTop) + (d.top || 0) - 90;
				try { window.scrollTo({ top: top, behavior: 'smooth' }); } catch (err) { window.scrollTo(0, top); }
			}
		}
	}, false);
})();
</script>
	<?php
}
add_action( 'wp_footer', 'awi_calc_footer_script', 99 );

/* ---------- Full-screen version: https://your-site/awi-calculator/ ---------- */
function awi_calc_rewrite() {
	add_rewrite_rule( '^' . AWI_CALC_SLUG . '/?$', 'index.php?awi_calc_app=calc', 'top' );
	add_rewrite_rule( '^awi-fund-planner/?$', 'index.php?awi_calc_app=planner', 'top' );
}
add_action( 'init', 'awi_calc_rewrite' );

function awi_calc_query_vars( $vars ) {
	$vars[] = 'awi_calc_app';
	return $vars;
}
add_filter( 'query_vars', 'awi_calc_query_vars' );

function awi_calc_render_app() {
	$app = get_query_var( 'awi_calc_app' );
	if ( ! $app ) {
		return;
	}
	$file = ( 'planner' === $app ) ? plugin_dir_path( __FILE__ ) . 'app/planner.html' : AWI_CALC_APP;
	if ( ! file_exists( $file ) ) {
		status_header( 404 );
		exit;
	}
	status_header( 200 );
	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( "Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com data:; img-src 'self' data:; connect-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'" );
	header( 'Cache-Control: public, max-age=3600' );
	readfile( $file );
	exit;
}
add_action( 'template_redirect', 'awi_calc_render_app', 1 );

function awi_calc_activate() {
	awi_calc_rewrite();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'awi_calc_activate' );

function awi_calc_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'awi_calc_deactivate' );

/* Helpful links on the Plugins screen. */
function awi_calc_action_links( $links ) {
	$links[] = '<a href="' . esc_url( home_url( '/' . AWI_CALC_SLUG . '/' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Open calculator', 'awivest-calculator' ) . '</a>';
	$links[] = '<a href="' . esc_url( home_url( '/awi-fund-planner/' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Open fund planner', 'awivest-calculator' ) . '</a>';
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'awi_calc_action_links' );
