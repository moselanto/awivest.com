<?php
/**
 * Past events (/events/): prototype "events" section.
 *
 * Markup ported from the approved prototype; see assets/css/prototype.css.
 *
 * @package AWIVEST_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="page active" id="events"><div class="page-hero"><div class="wrap"><div class="crumb"><a<?php awivest_child_link( 'home', '', false ); ?>>Home</a> / Past events</div><div class="eyebrow">Our convenings</div><h1>Ideas that move<br><span style="color:var(--plum)">capital forward.</span></h1><p>Explore AWIVEST’s past conferences, investment summits and community engagements.</p></div></div><section class="section"><div class="wrap"><div class="filterbar"><button class="filter active" data-event-filter="all">All events</button><button class="filter" data-event-filter="summit">Investment summits</button><button class="filter" data-event-filter="community">Community & visits</button></div><div class="cards" id="eventGrid"><article class="card event-card" data-event="summit"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'event-summit-2019.webp' ) ); ?>" alt="Delegates at the 2019 Africa Women International Business and Investment Summit"><div class="body"><span class="tag">2019 · Investment summit</span><h3>The 2nd Africa Women International Business & Investment Summit</h3><p>Global Partnership, Impact Investment and Wealth Management. Radisson Blu Hotel, Nairobi · 12 December 2019.</p><div class="event-meta"><span>300+ invited guests</span><span>20 speakers</span></div><a<?php awivest_child_link( 'conference2019', '', false ); ?>>View event details ↗</a></div></article><article class="card event-card" data-event="summit"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'event-wealth-summit-25.webp' ) ); ?>" alt="Nairobi skyline featured in Wealth Summit 25"><div class="body"><span class="tag">2025 · Wealth summit</span><h3>Wealth Summit 25</h3><p>Inclusive Capitalism: Building Generational Wealth Through Africa’s Evolving Capital Markets.</p><div class="event-meta"><span>150+ invited guests</span><span>12 speakers</span></div><a<?php awivest_child_link( 'summit2025', '', false ); ?>>View summit details ↗</a></div></article><article class="card event-card" data-event="community"><img loading="lazy" decoding="async" src="<?php echo esc_url( awivest_child_img( 'community-investment-discussion-1100.webp' ) ); ?>" srcset="<?php echo esc_url( awivest_child_img( 'community-investment-discussion-640.webp' ) ); ?> 640w, <?php echo esc_url( awivest_child_img( 'community-investment-discussion-1100.webp' ) ); ?> 1100w" sizes="(max-width: 900px) 92vw, 560px" alt="Community group meeting"><div class="body"><span class="tag">Community engagement</span><h3>AWI Visits & Partnerships</h3><p>University visits, partner engagements and activities supporting the next generation.</p><div class="event-meta"><span>Regional engagements</span></div><a<?php awivest_child_link( 'gallery', '', false ); ?>>Explore photo gallery ↗</a></div></article></div></div></section></section>
<?php
get_footer();
