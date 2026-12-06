<?php
/**
 * About us (/about-us/): prototype "about" section.
 *
 * Markup ported from the approved prototype; see assets/css/prototype.css.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="page active" id="about"><div class="page-hero about-hero-center"><div class="wrap"><div class="crumb"><a<?php awivest_child_link( 'home', '', false ); ?>>Home</a> / About us</div><div class="eyebrow">Who we are</div><h1>Investing together.<br><span style="color:var(--plum)">Building for generations.</span></h1><p>AWIVEST brings together African women investors from the continent and the diaspora to channel transformative capital across emerging markets.</p></div></div><section class="section"><div class="wrap about-story"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'about-professional-woman-1100.webp' ) ); ?>" srcset="<?php echo esc_url( awivest_child_img( 'about-professional-woman-640.webp' ) ); ?> 640w, <?php echo esc_url( awivest_child_img( 'about-professional-woman-1100.webp' ) ); ?> 1100w" sizes="(max-width: 900px) 92vw, 560px" alt="Professional woman in business"><div><div class="eyebrow">Our story</div><h2>A collective vision for African wealth creation.</h2><p>Established in May 2018 by a group of women living in the diaspora and Africa, AWIVEST was formed with the objective of investing in capital markets, real estate and alternative asset classes in emerging markets.</p><p>Our model is based on capital consolidation from women of African descent across the globe and deploying it in strategic sectors to enhance economic development.</p><div class="accordion"><div class="acc-item open"><button class="acc-trigger">Our purpose <span>＋</span></button><div class="acc-panel"><p>Invest, Create Value, Build an Enduring Legacy.</p></div></div><div class="acc-item"><button class="acc-trigger">Our mission <span>＋</span></button><div class="acc-panel"><p>Grow, Protect and Generate Superior Investment Returns. Engage in outreach to empower women maximize their full potential as informed investors.</p></div></div><div class="acc-item"><button class="acc-trigger">Core values <span>＋</span></button><div class="acc-panel"><p>Service, Integrity, Accountability.</p></div></div><div class="acc-item"><button class="acc-trigger">Investment philosophy <span>＋</span></button><div class="acc-panel"><p>Long-term strategic sustainable growth and dividend re-investment.</p></div></div></div></div></div></section><section class="section accomplishments-section acc-v2"><div class="wrap">
  <div class="section-head center">
    <div class="eyebrow">Our accomplishments</div>
    <h2>Progress built through collective action.</h2>
    <p>Since 2018, AWIVEST has continued to bring women together around investment, learning and long-term opportunity.</p>
  </div>
  <div class="accomplishment-grid">
    <article class="accomplishment-card inv-cap">
      <span class="accomplishment-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
      <strong>7+</strong>
      <h3>Years of operations</h3>
      <p>Building a collective investment community since 2018.</p>
    </article>
    <article class="accomplishment-card inv-liq">
      <span class="accomplishment-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M12 16v4M8 20h8"/><path d="m7 12 3-3 3 2 4-4"/></svg></span>
      <strong>4</strong>
      <h3>Conferences and events</h3>
      <p>Convening conversations around investment, wealth creation and opportunity.</p>
    </article>
    <article class="accomplishment-card inv-real">
      <span class="accomplishment-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="m2 9 10-5 10 5-10 5-10-5z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg></span>
      <strong>4</strong>
      <h3>Girls supported in 2019</h3>
      <p>Supporting financial literacy and encouraging the next generation of African women investors.</p>
    </article>
  </div>
</div></section></section>
<?php
get_footer();
