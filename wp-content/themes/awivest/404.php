<?php
/**
 * Not found.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="container container--narrow section center">
	<h1 class="page-title"><?php esc_html_e( 'Page not found', 'awivest' ); ?></h1>
	<p><?php esc_html_e( 'The page you are looking for has moved or no longer exists.', 'awivest' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'awivest' ); ?></a></p>
</div>
<?php
get_footer();
