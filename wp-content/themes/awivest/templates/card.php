<?php
/**
 * Post card used on the blog, archives and search.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'awivest-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		</a>
	<?php endif; ?>
	<div class="card__body">
		<?php the_title( '<h2 class="card__title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
		<?php awivest_posted_on(); ?>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
	</div>
</article>
