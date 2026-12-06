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
<section class="page active" id="portal"><div class="page-hero"><div class="wrap"><div class="crumb"><a<?php awivest_child_link( 'home', '', false ); ?>>Home</a> / Investor portal</div><div class="eyebrow">Member access</div><h1>Your AWIVEST<br><span style="color:var(--plum)">member space.</span></h1><p>Secure, members-only access to your AWIVEST account, profile and documents.</p></div></div><div class="wrap"><div class="<?php echo esc_attr( is_user_logged_in() ? 'portal-shell portal-shell--member' : 'portal-shell pt-shell' ); ?>"><?php if ( ! is_user_logged_in() ) : ?><aside class="portal-aside pt-aside"><img loading="lazy" decoding="async" class="brand-logo brand-logo-light pt-logo" src="<?php echo esc_url( awivest_child_img( 'logo-light.webp' ) ); ?>" alt="AWIVEST"><div class="eyebrow pt-eyebrow">Investor portal</div><h2>Connected to your investment journey.</h2><p>Sign in to manage your membership with AWIVEST, or register to apply for an account.</p><ul class="pt-feats"><li><span class="pt-ico"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg></span><span><strong>Member dashboard</strong><small>Your membership details in one place.</small></span></li><li><span class="pt-ico"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2.5"/><path d="M5.5 16.5c.8-1.6 2-2.4 3.5-2.4s2.7.8 3.5 2.4M15 10h3M15 13.5h3"/></svg></span><span><strong>Verified profile</strong><small>Keep your personal and KYC details up to date.</small></span></li><li><span class="pt-ico"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="m9 15 2 2 4-4"/></svg></span><span><strong>Signed agreements</strong><small>Access the documents you signed at registration.</small></span></li><li><span class="pt-ico"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg></span><span><strong>Members only</strong><small>Accounts are approved by AWIVEST before access.</small></span></li></ul><div class="pt-help"><span>Need help accessing your account?</span><a href="mailto:info@awivest.com">info@awivest.com</a><a href="tel:+254748475347">+254 748 475 347</a></div></aside><?php endif; ?><div class="portal-main portal-live"><?php if ( ! is_user_logged_in() ) : ?><div class="pt-head"><h3>Member sign in</h3><p>Log in with your email or Investor ID, or register to apply for membership.</p></div><?php endif; ?>
<?php
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
?>
</div></div><?php if ( ! is_user_logged_in() ) : ?><ul class="pt-trust"><li>Members-only access</li><li>Accounts approved by AWIVEST</li><li>Your details are never shared</li></ul><?php endif; ?></div></section>
<?php
get_footer();
