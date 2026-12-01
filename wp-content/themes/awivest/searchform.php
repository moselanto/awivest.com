<?php
/**
 * Accessible search form.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

$awivest_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $awivest_id ); ?>"><?php esc_html_e( 'Search for:', 'awivest' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $awivest_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search', 'awivest' ); ?>" maxlength="100">
	<button type="submit" class="btn btn--sm"><?php esc_html_e( 'Search', 'awivest' ); ?></button>
</form>
