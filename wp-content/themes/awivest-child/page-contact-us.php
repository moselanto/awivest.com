<?php
/**
 * Contact us (/contact-us/): prototype "contact" section; the mock form is replaced by WPForms form 3358.
 *
 * Markup ported from the approved prototype; see assets/css/prototype.css.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="page active" id="contact"><div class="page-hero"><div class="wrap"><div class="crumb"><a<?php awivest_child_link( 'home', '', false ); ?>>Home</a> / Contact</div><div class="eyebrow">Start a conversation</div><h1>Let’s build value<br><span style="color:var(--plum)">together.</span></h1><p>For membership, investment, partnership and general enquiries, get in touch with the AWIVEST team.</p></div></div><section class="section"><div class="wrap contact-grid"><div><div class="section-head"><div class="eyebrow">Send an enquiry</div><h2>How can we help?</h2><p>Complete the form and our team will respond to your enquiry.</p></div><div class="form-grid awivest-contact-form">
<?php echo do_shortcode( '[wpforms id="3358"]' ); // phpcs:ignore WordPress.Security.EscapeOutput -- WPForms renders and escapes its own form markup. ?>
</div></div><div class="contact-info"><div class="contact-item"><div class="asset-icon">☎</div><b>General enquiries</b><span><a href="tel:+254748475347">+254 748 475 347</a><br><a href="mailto:info@awivest.com">info@awivest.com</a></span></div><div class="contact-item"><div class="asset-icon">⌖</div><b>Office location</b><span>Keystone Park, 95 Riverside Drive, Riverside, Nairobi, Kenya</span></div><div class="contact-item"><div class="asset-icon">✉</div><b>Post address</b><span>P.O. BOX 4801-00100 Nairobi, Kenya</span></div><div class="contact-note"><strong>Prefer to speak with our team?</strong><br>Call or email AWIVEST using the contact details above. For your security, do not send passwords, banking credentials or sensitive financial documents through this general enquiry form.</div></div></div></section></section>
<?php
get_footer();
