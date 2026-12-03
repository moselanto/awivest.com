<?php
/**
 * Front page (page ID 36): prototype "home" section.
 *
 * Markup ported from the approved prototype; see assets/css/prototype.css.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="page active" id="home"><div class="hero"><div class="wrap hero-grid"><div><h1>Transforming economies<br><span>through investment.</span></h1><p class="hero-copy">AWIVEST brings together African women investors from the continent and the diaspora to channel transformative capital across emerging markets. As women, we recognize the critical role women play in economic development. Our model is based on capital consolidation from women of African descent across the globe and deploying it in strategic sectors to enhance economic development.</p><div class="hero-actions"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/connect-with-us/' ) ); ?>">Connect with us <span>↗</span></a><a<?php awivest_child_link( 'investments', 'btn btn-outline', false ); ?>>Explore our investments</a></div></div><div class="hero-art"><div class="hero-photo"><img loading="eager" fetchpriority="high" decoding="async" src="<?php echo esc_url( awivest_child_img( 'hero-women-professionals.webp' ) ); ?>" alt="Two African women professionals reviewing investment information"></div><div class="float-card"><b>Since 2018</b><small>Building enduring wealth through collective investment.</small></div><div class="circle-stamp">AFRICAN<br>WOMEN<br>INVESTORS</div></div></div></div>
<div class="stats"><div class="wrap stats-grid"><div class="stat"><b>2018</b><span>Established</span></div><div class="stat"><b>44+</b><span>Members*</span></div><div class="stat"><b>4</b><span>Conferences and events*</span></div></div></div>
<section class="section"><div class="wrap purpose-grid"><div><div class="eyebrow">Our purpose</div><h2>Invest. Create Value. <span style="color:#d77eb2">Build an Enduring Legacy.</span></h2><p>We believe collective capital, informed decisions and long-term thinking can help unlock opportunity and strengthen communities across Africa.</p><a<?php awivest_child_link( 'about', 'btn btn-primary', false ); ?>>Our story ↗</a></div><div class="principles"><div class="principle"><span class="num">01 / PURPOSE</span><h3>Invest with intent</h3><p>Mobilise capital around strategic, sustainable opportunities.</p></div><div class="principle"><span class="num">02 / MISSION</span><h3>Grow and protect</h3><p>Grow, protect and generate superior investment returns.</p></div><div class="principle"><span class="num">03 / VALUES</span><h3>Integrity first</h3><p>Service, integrity and accountability guide our work.</p></div><div class="principle"><span class="num">04 / PHILOSOPHY</span><h3>Think long term</h3><p>Long-term strategic growth and dividend reinvestment.</p></div></div></div></section>
<section class="section home-investment-section" style="background:#f7f4f6"><div class="wrap"><div class="section-head center home-investment-heading"><div class="eyebrow">Our investment universe</div><h2>Where we invest</h2><p class="investment-intro-desktop">Our portfolio spans real estate, capital markets, equities and alternative asset classes, with a strategic focus on East Africa.</p><p class="investment-intro-mobile">Explore the asset classes that shape AWIVEST’s diversified investment universe.</p></div><div class="cards home-investment-grid"><article class="card"><div class="asset-icon">▤</div><h3>Bonds</h3><p>Government, corporate and municipal bonds as part of a considered investment mix.</p><a<?php awivest_child_link( 'investments', '', false ); ?>>Explore asset class ↗</a></article><article class="card"><div class="asset-icon">↗</div><h3>Stocks</h3><p>Equity ownership in companies through listed and other capital-market opportunities.</p><a<?php awivest_child_link( 'investments', '', false ); ?>>Explore asset class ↗</a></article><article class="card"><div class="asset-icon">▣</div><h3>Cash equivalents & deposits</h3><p>Cash-equivalent instruments and deposits offered through commercial banks.</p><a<?php awivest_child_link( 'investments', '', false ); ?>>Explore asset class ↗</a></article><article class="card"><div class="asset-icon">◎</div><h3>Currencies</h3><p>Currency opportunities through banks and registered foreign-exchange providers.</p><a<?php awivest_child_link( 'investments', '', false ); ?>>Explore asset class ↗</a></article><article class="card"><div class="asset-icon">◷</div><h3>Treasury bills</h3><p>Short-term government securities designed for defined investment horizons.</p><a<?php awivest_child_link( 'investments', '', false ); ?>>Explore asset class ↗</a></article><article class="card"><div class="asset-icon">⌂</div><h3>Real estate</h3><p>Property and related opportunities, including land and built assets.</p><a<?php awivest_child_link( 'investments', '', false ); ?>>Explore asset class ↗</a></article><article class="card"><div class="asset-icon">◆</div><h3>Alternative assets</h3><p>Investment opportunities beyond traditional stocks, bonds and cash, helping to diversify AWIVEST’s portfolio.</p><a<?php awivest_child_link( 'investments', '', false ); ?>>Explore asset class ↗</a></article></div></div></section>
<section class="section"><div class="wrap feature"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'community-investment-discussion-1100.webp' ) ); ?>" srcset="<?php echo esc_url( awivest_child_img( 'community-investment-discussion-640.webp' ) ); ?> 640w, <?php echo esc_url( awivest_child_img( 'community-investment-discussion-1100.webp' ) ); ?> 1100w" sizes="(max-width: 900px) 92vw, 560px" alt="Professional investment discussion"><div><div class="eyebrow">A community of investors</div><h2>Knowledge, partnership and collective progress.</h2><p>AWIVEST convenes women, investment professionals and partners to share knowledge, evaluate opportunities and build meaningful relationships.</p><div class="feature-list"><div><span class="check">✓</span> Capital consolidation from women of African descent across the globe</div><div><span class="check">✓</span> Dialogue on investment opportunities, risks and frameworks</div><div><span class="check">✓</span> Outreach to empower informed investment decisions</div></div><a<?php awivest_child_link( 'events', 'btn btn-dark', false ); ?>>Explore our events ↗</a></div></div></section>
<section class="sponsors sponsors-grouped">
  <div class="wrap">
    <div class="partner-group">
      <div class="partner-heading"><span class="eyebrow">Our ecosystem</span><h3>Thank you to our current and past sponsors</h3></div>
      <div class="brand-grid sponsors-grid" aria-label="Current and past sponsors">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'sponsor-britam.webp' ) ); ?>" alt="Britam" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'sponsor-centum.webp' ) ); ?>" alt="Centum" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'sponsor-maridady.webp' ) ); ?>" alt="Maridady" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'sponsor-arvocap.webp' ) ); ?>" alt="Arvocap" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'sponsor-fairdeal-properties.webp' ) ); ?>" alt="Fairdeal Properties" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'sponsor-kcb.webp' ) ); ?>" alt="KCB" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'sponsor-bamburi-cement.webp' ) ); ?>" alt="Bamburi Cement" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'sponsor-nic.webp' ) ); ?>" alt="NIC" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'sponsor-usern.webp' ) ); ?>" alt="Usern" loading="eager">
      </div>
    </div>
    <div class="partner-group strategic-partners">
      <div class="partner-heading"><span class="eyebrow">Collaboration & knowledge</span><h3>Current and past strategic partners</h3></div>
      <div class="brand-grid strategic-grid" aria-label="Current and past strategic partners">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'partner-baojan.webp' ) ); ?>" alt="Baojan" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'partner-strathmore-university.webp' ) ); ?>" alt="Strathmore University" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'partner-nimesot.webp' ) ); ?>" alt="Nimesot" loading="eager">
        <img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'partner-nairobi-securities-exchange.webp' ) ); ?>" alt="Nairobi Securities Exchange" loading="eager">
      </div>
    </div>
  </div>
</section>
<div class="cta-band"><div class="wrap"><div><h2>Be part of a lasting investment legacy.</h2><p>Connect with AWIVEST to learn more about membership and collaboration.</p></div><a<?php awivest_child_link( 'contact', 'btn', false ); ?>>Connect with us ↗</a></div></div></section>
<?php
get_footer();
