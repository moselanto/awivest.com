=== AWIVEST Investment Tools ===
Version: 1.3.0

Two tools in one plugin, branded AWIVEST, in KSh, for phones, tablets and computers:
- AWIVEST Investment Calculator (end balance, contribution, return rate, starting amount, time needed)
- AWI Fund Scenario Planner (fund split across investments, cautious / expected / strong outcomes after fees, tax and inflation)

== Install ==
1. WordPress admin > Plugins > Add New > Upload Plugin > choose awivest-calculator.zip > Install Now > Activate.
2. Full-screen links, ready immediately:
   https://awivest.com/awi-calculator/
   https://awivest.com/awi-fund-planner/
   If either shows "Page not found": Settings > Permalinks > Save Changes (once).
3. Optional, inside normal website pages with the site menu:
   Pages > Add New > "Investment Calculator" > add a Shortcode block (Elementor: Shortcode widget) with  [awivest_calculator]
   Pages > Add New > "Fund Planner" > Shortcode block with  [awivest_fund_planner]
   Add header="yes" to show the AWIVEST header/footer inside the page, e.g. [awivest_calculator header="yes"]
4. If a caching or security plugin is active, purge the cache after installing or updating.

== Update ==
Upload a newer zip and choose "Replace current with uploaded".
