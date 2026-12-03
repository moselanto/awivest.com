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
<section class="page active" id="investments"><div class="page-hero"><div class="wrap"><div class="crumb">Home / Investments</div><div class="eyebrow">Our investment approach</div><h1>Thoughtful capital.<br><span style="color:var(--plum)">Long-term value.</span></h1><p>AWIVEST’s investment portfolio spans real estate, capital markets, equities and alternative asset classes. Strategic investments are currently in East Africa, with the possibility of expanding to other regions.</p></div></div><section class="section"><div class="wrap"><div class="section-head"><div class="eyebrow">Where we invest</div><h2>A diversified investment universe</h2><p>Select an asset class to explore the categories described in AWIVEST’s current website.</p></div><div class="filterbar"><button class="filter active" data-filter="all">All asset classes</button><button class="filter" data-filter="markets">Capital markets</button><button class="filter" data-filter="liquid">Cash & liquidity</button><button class="filter" data-filter="alternatives">Alternative assets</button></div><div class="cards" id="assetGrid"><article class="card" data-category="markets"><div class="asset-visual"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'asset-bonds.webp' ) ); ?>" alt="" loading="lazy"></div><h3>Bonds</h3><p>Government bonds, Corporate Bonds, Municipal Bonds, Junk Bonds.</p></article><article class="card" data-category="markets"><div class="asset-visual"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'asset-stocks.webp' ) ); ?>" alt="" loading="lazy"></div><h3>Stocks</h3><p>The stock of a corporation is all of the shares into which ownership of the corporation is divided.</p></article><article class="card" data-category="liquid"><div class="asset-visual"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'asset-cash-deposits.webp' ) ); ?>" alt="" loading="lazy"></div><h3>Cash Equivalent / Deposits</h3><p>Cash Equivalent/Deposits – offered through commercial banks.</p></article><article class="card" data-category="liquid"><div class="asset-visual"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'asset-currencies.webp' ) ); ?>" alt="" loading="lazy"></div><h3>Currencies</h3><p>Currencies – (Offered through banks, registered bureaus, and black market).</p></article><article class="card" data-category="markets"><div class="asset-visual"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'asset-treasury-bills.webp' ) ); ?>" alt="" loading="lazy"></div><h3>Treasury Bills</h3><p>These are a secure, short-term investment, offering you returns after a relatively short commitment of funds.</p></article><article class="card" data-category="alternatives"><div class="asset-visual"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'asset-real-estate.webp' ) ); ?>" alt="" loading="lazy"></div><h3>Real Estate</h3><p>Its property consists of land and the buildings on it, along with its natural resources such as crops, minerals or water.</p></article><article class="card" data-category="alternatives"><div class="asset-visual"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'asset-alternative-assets.webp' ) ); ?>" alt="" loading="lazy"></div><h3>Alternative Assets</h3><p>Investment opportunities beyond traditional stocks, bonds and cash, helping to diversify AWIVEST’s portfolio.</p></article></div></div></section><section class="section" style="background:var(--deep);color:white"><div class="wrap feature"><div><div class="eyebrow">Our philosophy</div><h2>Invest with a long-term perspective.</h2><p style="color:#c9bdcc">AWIVEST’s stated investment philosophy centres on long-term strategic sustainable growth and dividend re-investment.</p><a<?php awivest_child_link( 'contact', 'btn btn-lime', false ); ?>>Enquire about AWIVEST ↗</a></div><div class="principles"><div class="principle"><span class="num">01</span><h3>Strategic growth</h3><p>Consider opportunities with a long-term horizon.</p></div><div class="principle"><span class="num">02</span><h3>Capital markets</h3><p>Explore a range of capital-market instruments.</p></div><div class="principle"><span class="num">03</span><h3>Real assets</h3><p>Include property and alternative asset classes.</p></div><div class="principle"><span class="num">04</span><h3>Reinvestment</h3><p>Dividend reinvestment as part of the philosophy.</p></div></div></div></section>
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
