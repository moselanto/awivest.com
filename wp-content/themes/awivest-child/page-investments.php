<?php
/**
 * Investments (/investments/): prototype "investments" section, incl. category filters and latest news.
 *
 * Markup ported from the approved prototype; see assets/css/prototype.css.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="page active" id="investments"><div class="page-hero"><div class="wrap"><div class="crumb"><a<?php awivest_child_link( 'home', '', false ); ?>>Home</a> / Investments</div><div class="eyebrow">Our investment approach</div><h1>Thoughtful capital.<br><span style="color:var(--plum)">Long-term value.</span></h1><p>AWIVEST’s investment portfolio spans real estate, capital markets, equities and alternative asset classes. Strategic investments are currently in East Africa, with the possibility of expanding to other regions.</p><ul class="hero-chips"><li>7 asset classes</li><li>East Africa focus</li><li>Long-term horizon</li></ul></div></div><section class="section inv-page-section"><div class="wrap"><div class="section-head center"><div class="eyebrow">Where we invest</div><h2>A diversified investment universe</h2><p>Filter by asset family to explore the seven asset classes in AWIVEST’s portfolio.</p></div><div class="filterbar inv-filterbar" role="group" aria-label="Filter asset classes"><button class="filter active" data-filter="all">All asset classes</button><button class="filter inv-cap" data-filter="markets">Capital markets</button><button class="filter inv-liq" data-filter="liquid">Cash &amp; currencies</button><button class="filter inv-real" data-filter="alternatives">Real &amp; alternative assets</button></div><div class="inv-grid inv-page-grid" id="assetGrid"><article class="card inv-card inv-cap" data-category="markets"><div class="inv-card-top"><span class="inv-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 19V5M4 19h16"/><path d="m7 15 4-4 3 3 6-6"/><path d="M16 8h4v4"/></svg></span><span class="inv-num">01</span></div><span class="inv-tag">Equities</span><h3>Stocks</h3><p>Shares that represent ownership in a company, held for long-term growth and dividend income.</p><ul class="inv-chips"><li>Listed shares</li><li>Dividends</li></ul></article><article class="card inv-card inv-cap" data-category="markets"><div class="inv-card-top"><span class="inv-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h3"/></svg></span><span class="inv-num">02</span></div><span class="inv-tag">Fixed income</span><h3>Bonds</h3><p>Debt securities that pay regular interest over a defined term, from issuers of differing credit quality.</p><ul class="inv-chips"><li>Government</li><li>Corporate</li><li>Municipal</li><li>High-yield</li></ul></article><article class="card inv-card inv-cap" data-category="markets"><div class="inv-card-top"><span class="inv-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 10 12 4l9 6"/><path d="M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18"/></svg></span><span class="inv-num">03</span></div><span class="inv-tag">Government securities</span><h3>Treasury bills</h3><p>Secure, short-term government securities that return funds after a relatively short commitment.</p><ul class="inv-chips"><li>91-day</li><li>182-day</li><li>364-day</li></ul></article><article class="card inv-card inv-liq" data-category="liquid"><div class="inv-card-top"><span class="inv-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M15.5 14.5h2.5"/></svg></span><span class="inv-num">04</span></div><span class="inv-tag">Liquidity</span><h3>Cash equivalents &amp; deposits</h3><p>Cash-equivalent instruments and deposits offered through commercial banks, keeping capital accessible.</p><ul class="inv-chips"><li>Fixed deposits</li><li>Call deposits</li><li>Money market</li></ul></article><article class="card inv-card inv-liq" data-category="liquid"><div class="inv-card-top"><span class="inv-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 8h13l-3-3M20 16H7l3 3"/></svg></span><span class="inv-num">05</span></div><span class="inv-tag">Foreign exchange</span><h3>Currencies</h3><p>Currency opportunities through banks and registered foreign-exchange bureaus.</p><ul class="inv-chips"><li>Banks</li><li>Forex bureaus</li></ul></article><article class="card inv-card inv-real" data-category="alternatives"><div class="inv-card-top"><span class="inv-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 21V9l8-5 8 5v12"/><path d="M9 21v-6h6v6"/></svg></span><span class="inv-num">06</span></div><span class="inv-tag">Real assets</span><h3>Real estate</h3><p>Land and the buildings on it, together with natural resources such as crops, minerals or water.</p><ul class="inv-chips"><li>Land</li><li>Residential</li><li>Commercial</li></ul></article><article class="card inv-card inv-real" data-category="alternatives"><div class="inv-card-top"><span class="inv-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 13 9 5 9-5"/></svg></span><span class="inv-num">07</span></div><span class="inv-tag">Diversifiers</span><h3>Alternative assets</h3><p>Opportunities beyond traditional stocks, bonds and cash that help diversify AWIVEST’s portfolio.</p><ul class="inv-chips"><li>Private equity</li><li>REITs</li><li>Special funds</li></ul></article><a<?php awivest_child_link( 'contact', 'inv-card inv-cta', false ); ?>><span class="inv-cta-eyebrow">Invest with AWIVEST</span><strong>Talk to us about membership and investing.</strong><span class="inv-cta-text">Our team will walk you through how the collective portfolio is built.</span><span class="inv-cta-go">Enquire now <span aria-hidden="true">↗</span></span></a></div></div></section><section class="section focus-section"><div class="wrap"><div class="section-head center"><div class="eyebrow">Strategic focus</div><h2>Rooted in East Africa, built by a global community.</h2></div><div class="focus-grid"><div class="focus-item"><span class="focus-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><small>Current focus</small><h3>East Africa</h3><p>Strategic investments are currently concentrated in East Africa.</p></div><div class="focus-item"><span class="focus-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.8 3.8 5.8 3.8 9s-1.3 6.2-3.8 9c-2.5-2.8-3.8-5.8-3.8-9S9.5 5.8 12 3z"/></svg></span><small>Our members</small><h3>Continent &amp; diaspora</h3><p>Capital consolidated from women of African descent across the globe.</p></div><div class="focus-item"><span class="focus-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20V10"/><path d="M12 10c0-4 3-6 7-6 0 4-3 6-7 6zM12 13c0-3-2.5-5-6-5 0 3 2.5 5 6 5z"/></svg></span><small>Looking ahead</small><h3>New regions</h3><p>With the possibility of expanding to other regions over time.</p></div></div></div></section><section class="section phil-section"><div class="wrap"><div class="section-head center"><div class="eyebrow">Our philosophy</div><h2>Invest with a long-term perspective.</h2><p>AWIVEST’s investment philosophy centres on long-term strategic sustainable growth and dividend reinvestment.</p></div><div class="phil-grid"><div class="phil-card"><span class="phil-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/></svg></span><span class="phil-num">01</span><h3>Strategic growth</h3><p>Opportunities considered with a long-term horizon.</p></div><div class="phil-card"><span class="phil-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span><span class="phil-num">02</span><h3>Capital markets</h3><p>A range of capital-market instruments across the portfolio.</p></div><div class="phil-card"><span class="phil-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/></svg></span><span class="phil-num">03</span><h3>Real assets</h3><p>Property and alternative asset classes for diversification.</p></div><div class="phil-card"><span class="phil-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 12a8 8 0 1 1-2.3-5.6"/><path d="M20 4v5h-5"/></svg></span><span class="phil-num">04</span><h3>Reinvestment</h3><p>Dividend reinvestment to compound long-term value.</p></div></div><div class="phil-cta"><a<?php awivest_child_link( 'contact', 'btn btn-lime', false ); ?>>Enquire about AWIVEST ↗</a></div></div></section>
<section class="section latest-news-section" aria-labelledby="latestNewsTitle">
  <div class="wrap">
    <div class="latest-news-heading">
      <div>
        <div class="eyebrow">News &amp; insights</div>
        <h2 id="latestNewsTitle">Our Latest News</h2>
        <p>Stories, milestones and moments from the AWIVEST community.</p>
      </div>
      <span class="news-heading-mark" aria-hidden="true">AWI<span> / </span>NEWS</span>
    </div>
    <div class="latest-news-grid">
      <article class="latest-news-card">
        <a class="latest-news-image" href="<?php echo esc_url( home_url( '/awi-investor-education-forum/' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Read AWI Investor Education Forum">
          <img decoding="async" loading="lazy" src="<?php echo esc_url( awivest_child_img( 'news-investor-education-forum.webp' ) ); ?>" alt="Participants at the AWI Investor Education Forum" loading="lazy" decoding="async">
          <span class="news-category">Investor education</span>
        </a>
        <div class="latest-news-body">
          <div class="news-meta"><time datetime="2020-11-29">29 November 2020</time><span>AWIVEST</span></div>
          <h3><a href="<?php echo esc_url( home_url( '/awi-investor-education-forum/' ) ); ?>" target="_blank" rel="noopener noreferrer">AWI Investor Education Forum</a></h3>
          <p>Exploring intentional investing and the importance of making informed, purpose-led financial decisions.</p>
          <a class="news-read-more" href="<?php echo esc_url( home_url( '/awi-investor-education-forum/' ) ); ?>" target="_blank" rel="noopener noreferrer">Read story <span aria-hidden="true">↗</span></a>
        </div>
      </article>
      <article class="latest-news-card">
        <a class="latest-news-image" href="<?php echo esc_url( home_url( '/awinextgen-class-of-2019/' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Read AWInextgen Class of 2019">
          <img decoding="async" loading="lazy" src="<?php echo esc_url( awivest_child_img( 'news-awinextgen-class-2019.webp' ) ); ?>" alt="AWInextgen Class of 2019 participants" loading="lazy" decoding="async">
          <span class="news-category">NextGen</span>
        </a>
        <div class="latest-news-body">
          <div class="news-meta"><time datetime="2020-01-29">29 January 2020</time><span>AWIVEST</span></div>
          <h3><a href="<?php echo esc_url( home_url( '/awinextgen-class-of-2019/' ) ); ?>" target="_blank" rel="noopener noreferrer">AWInextgen Class of 2019</a></h3>
          <p>Celebrating scholarship recipients and the next generation of financial and investment professionals.</p>
          <a class="news-read-more" href="<?php echo esc_url( home_url( '/awinextgen-class-of-2019/' ) ); ?>" target="_blank" rel="noopener noreferrer">Read story <span aria-hidden="true">↗</span></a>
        </div>
      </article>
      <article class="latest-news-card">
        <a class="latest-news-image" href="<?php echo esc_url( home_url( '/awi-conference-delegates/' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Read AWI Conference Delegates">
          <img decoding="async" loading="lazy" src="<?php echo esc_url( awivest_child_img( 'news-conference-delegates.webp' ) ); ?>" alt="AWI Conference delegates and invited guests" loading="lazy" decoding="async">
          <span class="news-category">Conferences</span>
        </a>
        <div class="latest-news-body">
          <div class="news-meta"><time datetime="2019-01-13">13 January 2019</time><span>AWIVEST</span></div>
          <h3><a href="<?php echo esc_url( home_url( '/awi-conference-delegates/' ) ); ?>" target="_blank" rel="noopener noreferrer">AWI Conference Delegates</a></h3>
          <p>Recognising the people, expertise and partnerships that contribute to AWIVEST’s investment conversations.</p>
          <a class="news-read-more" href="<?php echo esc_url( home_url( '/awi-conference-delegates/' ) ); ?>" target="_blank" rel="noopener noreferrer">Read story <span aria-hidden="true">↗</span></a>
        </div>
      </article>
    </div>
  </div>
</section></section>
<?php
get_footer();
