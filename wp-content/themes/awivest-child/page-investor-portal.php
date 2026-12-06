<?php
/**
 * Investor Portal (/investor-portal/): prototype "portal" layout; the mock login/register is replaced by the page content, which the Investor Portal plugin renders (real login, registration and dashboard).
 *
 * Markup ported from the approved prototype; see assets/css/prototype.css.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="page active" id="portal"><div class="page-hero"><div class="wrap"><div class="crumb"><a<?php awivest_child_link( 'home', '', false ); ?>>Home</a> / Investor portal</div><div class="eyebrow">Member access</div><h1>Your AWIVEST<br><span style="color:var(--plum)">member space.</span></h1><p>Secure access for registered members.</p></div></div><div class="wrap"><div class="<?php echo esc_attr( is_user_logged_in() ? 'portal-shell portal-shell--member' : 'portal-shell' ); ?>"><?php if ( ! is_user_logged_in() ) : ?><aside class="portal-aside"><div class="brand" style="color:white;margin-bottom:50px"><img loading="lazy" decoding="async" class="brand-logo brand-logo-light" src="<?php echo esc_url( awivest_child_img( 'logo-light.webp' ) ); ?>" alt="AWIVEST"></div><div class="eyebrow" style="color:#e8a4cc">Member access</div><h2>Connected to your investment journey.</h2><p>Access your member account, keep your details current and stay connected with AWIVEST.</p><div style="margin-top:35px;padding-top:25px;border-top:1px solid #554455;font-size:.78rem;color:#c9bdcc">Need help accessing your account?<br><b style="color:white">info@awivest.com</b></div></aside><?php endif; ?><div class="portal-main portal-live">
<?php
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
?>
</div></div></div></section>
<?php
get_footer();
