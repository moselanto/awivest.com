<?php
/**
 * Single post.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry container container--narrow section' ); ?>>
			<?php if ( awivest_show_title() ) : ?>
				<h1 class="page-title"><?php the_title(); ?></h1>
				<?php awivest_posted_on(); ?>
			<?php endif; ?>
			<?php if ( has_post_thumbnail() && awivest_show_title() ) : ?>
				<figure class="entry-media"><?php the_post_thumbnail( 'awivest-hero', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?></figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
			<?php the_post_navigation(); ?>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
endif;

get_footer();
