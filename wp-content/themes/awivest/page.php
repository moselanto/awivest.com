<?php
/**
 * Single page.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		$awivest_elementor = function_exists( 'awivest_is_built_with_elementor' ) && awivest_is_built_with_elementor();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( $awivest_elementor ? 'entry entry--builder' : 'entry container section' ); ?>>
			<?php if ( awivest_show_title() ) : ?>
				<h1 class="page-title"><?php the_title(); ?></h1>
			<?php endif; ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
		<?php
		if ( ! $awivest_elementor && ( comments_open() || get_comments_number() ) ) {
			comments_template();
		}
	endwhile;
endif;

get_footer();
