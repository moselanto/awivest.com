<?php
/**
 * Site header. Elementor Pro "Header" templates replace it automatically.
 *
 * @package AWIVEST
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'awivest' ); ?></a>
<?php
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) :
	$awivest_phone = awivest_contact( 'phone' );
	$awivest_email = awivest_contact( 'email' );
	?>
<header class="site-header" role="banner">
	<div class="topbar">
		<div class="container topbar__inner">
			<?php if ( $awivest_phone ) : ?>
				<a href="<?php echo esc_url( awivest_tel( $awivest_phone ) ); ?>"><?php echo esc_html( $awivest_phone ); ?></a>
			<?php endif; ?>
			<?php if ( $awivest_email ) : ?>
				<a href="<?php echo esc_url( 'mailto:' . antispambot( $awivest_email ) ); ?>"><?php echo esc_html( antispambot( $awivest_email ) ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<div class="container header__inner">
		<div class="header__brand"><?php awivest_brand(); ?></div>
		<button class="nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false">
			<span class="nav-toggle__bar" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'awivest' ); ?></span>
		</button>
		<nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'awivest' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 2,
					'fallback_cb'    => false,
				)
			);
			$awivest_cta = awivest_contact( 'cta_url' );
			if ( $awivest_cta ) :
				?>
				<a class="btn btn--sm header__cta" href="<?php echo esc_url( $awivest_cta ); ?>"><?php echo esc_html( awivest_contact( 'cta_label' ) ); ?></a>
			<?php endif; ?>
		</nav>
	</div>
</header>
<?php endif; ?>
<main id="content" class="site-main">
