<?php
/**
 * Site footer (overrides the parent): prototype fixed mobile bottom nav,
 * footer, gallery lightbox, search overlay and toast, with real links.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;
?>
</main>
<?php if ( ! ( apply_filters( 'awivest_child_use_elementor_footer', false ) && function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' ) ) ) : ?>
<nav class="mobile-bottom-nav" aria-label="Primary mobile navigation">
  <a<?php awivest_child_link( 'home', '', true ); ?> aria-label="Home"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/></svg><span>Home</span></a>
  <a<?php awivest_child_link( 'investments', '', true ); ?> aria-label="Investments"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19V5m0 14h17M7 15l4-4 3 2 6-7"/><path d="M16 6h4v4"/></svg><span>Investments</span></a>
  <a<?php awivest_child_link( 'events', '', true ); ?> aria-label="Past events"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3m-3 3h7"/></svg><span>Events</span></a>
  <a<?php awivest_child_link( 'portal', '', true ); ?> aria-label="Investor portal"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/></svg><span>Portal</span></a>
</nav>

<footer class="footer"><div class="wrap footer-grid"><div><a<?php awivest_child_link( 'home', 'brand', true ); ?> aria-label="AWIVEST home"><img decoding="async" loading="lazy" class="brand-logo brand-logo-light" src="<?php echo esc_url( awivest_child_img( 'logo-light.webp' ) ); ?>" alt="AWIVEST"></a><p style="margin-top:20px;max-width:300px">Transforming economies through investments. Building value and enduring legacy.</p></div><div><h3>Explore</h3><a<?php awivest_child_link( 'about', '', true ); ?>>About AWIVEST</a><a<?php awivest_child_link( 'investments', '', true ); ?>>Our investments</a><a<?php awivest_child_link( 'events', '', true ); ?>>Past events</a><a<?php awivest_child_link( 'gallery', '', true ); ?>>Photo gallery</a></div><div><h3>Member resources</h3><a<?php awivest_child_link( 'portal', '', true ); ?>>Investor portal</a><a<?php awivest_child_link( 'contact', '', true ); ?>>Contact us</a></div><div><h3>Contact information</h3><a href="tel:+254748475347">+254 748 475 347</a><a href="mailto:info@awivest.com">info@awivest.com</a><p>Keystone Park, 95 Riverside Drive, Riverside, Nairobi, Kenya</p><p>P.O. BOX 4801-00100 Nairobi, Kenya</p></div></div><div class="footer-bottom"><div class="wrap"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> AWIVEST. All rights reserved.</span><span>Privacy · Terms · Risk disclosure</span></div></div></footer>
<div class="lightbox" id="lightbox"><button type="button" aria-label="Close">×</button><img loading="lazy" decoding="async" id="lightboxImg" src="<?php echo esc_url( awivest_child_img( 'blank.gif' ) ); ?>" alt="Expanded gallery image"></div><div class="searchbox" id="searchbox" role="dialog" aria-modal="true" aria-label="Search AWIVEST"><div class="search-panel"><button type="button" class="js-close-search search-close" aria-label="Close search">×</button><div class="search-eyebrow">Search AWIVEST</div><p class="search-title">What are you looking for?</p><div class="search-field"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input id="searchInput" type="search" placeholder="Try investments, portal, summit, contact…" autocomplete="off"><button type="button" class="js-run-search search-go">Search</button></div><div class="search-popular"><span>Popular</span><a<?php awivest_child_link( 'investments', '', false ); ?>>Investments</a><a<?php awivest_child_link( 'portal', '', false ); ?>>Investor portal</a><a<?php awivest_child_link( 'summit2025', '', false ); ?>>Wealth Summit 25</a><a<?php awivest_child_link( 'conference2019', '', false ); ?>>Conferences</a><a<?php awivest_child_link( 'about', '', false ); ?>>About us</a><a<?php awivest_child_link( 'contact', '', false ); ?>>Contact</a></div><p class="search-hint">Press Enter to search · Esc to close</p></div></div><div class="toast" id="toast"></div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
