<?php
/**
 * Single news story (child 1.6.6): centred article header, wide cover image,
 * readable body column, styled image galleries, share links and "More stories".
 * Styles: assets/css/child.css (art-* classes).
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Story image shipped with the theme for the known news posts (unescaped URL), or ''.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function awivest_child_story_image( $post_id ) {
	$map  = array(
		'awi-investor-education-forum' => 'news-forum-room.webp',
		'awinextgen-class-of-2019'     => 'news-nextgen-class.webp',
		'awi-conference-delegates'     => 'news-delegates-red-carpet.webp',
	);
	$slug = (string) get_post_field( 'post_name', $post_id );
	return isset( $map[ $slug ] ) ? awivest_child_img( $map[ $slug ] ) : '';
}

get_header();

while ( have_posts() ) :
	the_post();
	$awi_tags     = get_the_tags();
	$awi_label    = ( $awi_tags && ! is_wp_error( $awi_tags ) ) ? $awi_tags[0]->name : __( 'News', 'awivest-child' );
	$awi_raw      = (string) get_post_field( 'post_content', get_the_ID() );
	$awi_words    = str_word_count( wp_strip_all_tags( $awi_raw ) );
	$awi_minutes  = max( 1, (int) ceil( $awi_words / 200 ) );
	$awi_thumb_id = (int) get_post_thumbnail_id();
	$awi_cover    = $awi_thumb_id && false === strpos( $awi_raw, 'wp-image-' . $awi_thumb_id );
	$awi_link     = rawurlencode( get_permalink() );
	$awi_title    = rawurlencode( get_the_title() );
	$awi_news_url = awivest_child_url( 'news' ) . '#latestNewsTitle';
	?>
<article class="art" id="post-<?php the_ID(); ?>">
	<header class="art-hero<?php echo $awi_cover ? '' : ' art-hero--plain'; ?>"><div class="wrap">
		<div class="crumb"><a<?php awivest_child_link( 'home', '', false ); ?>>Home</a> / <a href="<?php echo esc_url( $awi_news_url ); ?>">News</a> / <?php the_title(); ?></div>
		<span class="art-chip"><?php echo esc_html( $awi_label ); ?></span>
		<h1><?php the_title(); ?></h1>
		<div class="art-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time><span>AWIVEST</span><?php if ( $awi_words > 40 ) : ?><span><?php echo esc_html( $awi_minutes . ' min read' ); ?></span><?php endif; ?></div>
	</div></header>
	<?php if ( $awi_cover ) : ?>
	<figure class="art-cover"><?php the_post_thumbnail( 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => get_the_title() ) ); ?></figure>
	<?php endif; ?>
	<div class="art-main">
		<div class="art-body">
			<?php if ( has_excerpt() ) : ?><p class="art-lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			<?php the_content(); ?>
		</div>
		<div class="art-share">
			<span class="art-share-label">Share this story</span>
			<a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $awi_link ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
			<a href="<?php echo esc_url( 'https://x.com/intent/post?url=' . $awi_link . '&text=' . $awi_title ); ?>" target="_blank" rel="noopener noreferrer">X</a>
			<a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $awi_link ); ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
			<a href="<?php echo esc_url( 'https://wa.me/?text=' . $awi_title . '%20' . $awi_link ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
			<a class="art-back" href="<?php echo esc_url( $awi_news_url ); ?>">← All news</a>
		</div>
	</div>
</article>
	<?php
	$awi_more = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $awi_more->have_posts() ) :
		?>
<section class="section art-more"><div class="wrap">
	<div class="section-head center"><div class="eyebrow">Keep reading</div><h2>More stories</h2></div>
	<div class="art-more-grid">
		<?php
		while ( $awi_more->have_posts() ) :
			$awi_more->the_post();
			$awi_img = awivest_child_story_image( get_the_ID() );
			if ( '' === $awi_img && has_post_thumbnail() ) {
				$awi_img = (string) get_the_post_thumbnail_url( null, 'large' );
			}
			if ( '' === $awi_img ) {
				$awi_img = awivest_child_img( 'news-forum-room.webp' );
			}
			?>
		<article class="art-card">
			<a class="art-card-img" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url( $awi_img ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async"></a>
			<div class="art-card-body">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
				<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<a class="art-card-more" href="<?php the_permalink(); ?>">Read story <span aria-hidden="true">→</span></a>
			</div>
		</article>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</div></section>
		<?php
	endif;
	?>
<div class="cta-band"><div class="wrap"><div><h2>Be part of a lasting investment legacy.</h2><p>Connect with AWIVEST to learn more about membership and collaboration.</p></div><a<?php awivest_child_link( 'contact', 'btn', false ); ?>>Connect with us ↗</a></div></div>
	<?php
endwhile;

get_footer();
