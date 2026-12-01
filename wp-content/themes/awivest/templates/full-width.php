<?php
/**
 * Template Name: Full width (no title)
 * Template Post Type: page, post
 *
 * Edge-to-edge content for Elementor or block layouts, keeping the site header and footer.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="entry entry--builder"><?php the_content(); ?></div>
	<?php
endwhile;
get_footer();
