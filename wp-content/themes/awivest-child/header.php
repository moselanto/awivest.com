<?php
/**
 * Site header (overrides the parent): prototype top bar, header, desktop nav
 * and mobile menu with real WordPress links. Always rendered, so existing
 * Elementor Pro header templates no longer replace it (filter
 * 'awivest_child_use_elementor_header' restores the old behaviour).
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#9d236f">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="format-detection" content="telephone=no">
<?php if ( is_front_page() && ! awivest_child_has_seo_plugin() ) : ?>
<meta name="description" content="<?php echo esc_attr__( 'AWIVEST brings African women investors together to transform economies through investment, build wealth and create an enduring legacy.', 'awivest-child' ); ?>">
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if ( ! ( apply_filters( 'awivest_child_use_elementor_header', false ) && function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' ) ) ) : ?>
<div class="topbar"><div class="wrap"><div class="topbar-contact"><a href="tel:+254748475347"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg><span>+254 748 475 347</span></a><span class="topbar-sep" aria-hidden="true">·</span><a href="mailto:info@awivest.com"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="2.5" y="4.5" width="19" height="15" rx="2"/><path d="m3 6 9 7 9-7"/></svg><span>info@awivest.com</span></a></div><div class="social">Follow AWIVEST &nbsp; · &nbsp; <a href="<?php echo esc_url( awivest_child_social_url( 'linkedin' ) ); ?>" target="_blank" rel="noopener">LinkedIn</a> &nbsp; <a href="<?php echo esc_url( awivest_child_social_url( 'instagram' ) ); ?>" target="_blank" rel="noopener">Instagram</a> &nbsp; <a href="<?php echo esc_url( awivest_child_social_url( 'facebook' ) ); ?>" target="_blank" rel="noopener">Facebook</a> &nbsp; <a href="<?php echo esc_url( awivest_child_social_url( 'x' ) ); ?>" target="_blank" rel="noopener">X</a></div></div></div>
<header class="nav"><div class="wrap navin"><a<?php awivest_child_link( 'home', 'brand', true ); ?> aria-label="AWIVEST home"><img decoding="async" class="brand-logo" src="<?php echo esc_url( awivest_child_img( 'logo.webp' ) ); ?>" alt="AWIVEST"></a><nav class="navlinks"><a<?php awivest_child_link( 'home', '', true ); ?>>HOME</a><a<?php awivest_child_link( 'about', '', true ); ?>>ABOUT US</a><a<?php awivest_child_link( 'investments', '', true ); ?>>INVESTMENTS</a><a<?php awivest_child_link( 'portal', '', true ); ?>>INVESTOR PORTAL</a><div class="nav-dropdown">
<button class="nav-drop-trigger" type="button" aria-expanded="false" aria-haspopup="true">PAST EVENTS <span aria-hidden="true"></span></button>
<div class="nav-drop-menu">
<a<?php awivest_child_link( 'events', '', true ); ?>>All past events</a>
<a<?php awivest_child_link( 'conference2019', '', true ); ?>>Conferences</a>
<a<?php awivest_child_link( 'summit2025', '', true ); ?>>Wealth Summit 25</a>
<a<?php awivest_child_link( 'gallery', '', true ); ?>>Photo gallery</a>
</div></div><a<?php awivest_child_link( 'contact', '', true ); ?>>CONTACT US</a></nav><div class="nav-actions"><button class="nav-search js-open-search" type="button" aria-label="Search the AWIVEST website"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><span>Search</span></button><a<?php awivest_child_link( 'portal', 'btn btn-primary btn-small', true ); ?>>Member Login ↗</a></div><button class="menu-toggle" type="button" aria-label="Open navigation" aria-controls="mobileNav" aria-expanded="false">☰</button></div><nav class="mobile-nav" id="mobileNav" aria-label="Mobile navigation">
<a<?php awivest_child_link( 'home', '', true ); ?>>Home</a>
<a<?php awivest_child_link( 'about', '', true ); ?>>About us</a>
<a<?php awivest_child_link( 'investments', '', true ); ?>>Investments</a>
<a<?php awivest_child_link( 'portal', '', true ); ?>>Investor portal</a>
<div class="mobile-nav-group">
  <div class="mobile-nav-parent-row">
    <a<?php awivest_child_link( 'events', 'mobile-nav-parent', true ); ?>>Past events &amp; summits</a>
    <button class="mobile-submenu-toggle" type="button" aria-label="Expand Past Events submenu" aria-expanded="false" aria-controls="mobilePastEvents">⌄</button>
  </div>
  <div class="mobile-subnav" id="mobilePastEvents">
    <a<?php awivest_child_link( 'conference2019', '', true ); ?>>Conferences <span>2019 archive</span></a>
    <a<?php awivest_child_link( 'summit2025', '', true ); ?>>Wealth Summit 25 <span>Event archive</span></a>
    <a<?php awivest_child_link( 'gallery', '', true ); ?>>Photo gallery <span>Event photographs</span></a>
  </div>
</div>
<a<?php awivest_child_link( 'contact', '', true ); ?>>Contact us</a>
</nav></header>
<?php endif; ?>
<main id="content">
