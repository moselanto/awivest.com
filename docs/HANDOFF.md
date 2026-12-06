# Handoff: prototype rebuild (read after AGENTS.md)

Last updated: 2026-12-02. Update this file at the end of every session.

## Goal

Make awivest.com match the approved prototype (v4) exactly, on every page except
`/conferences/` and `/wealth-summit-25/`, which must keep looking exactly as they do on live.
Work happens on staging first; live only after the owner reviews staging.

## Where things are

| What | Where |
|---|---|
| Branch | `prototype-rebuild` (not merged to `main`) |
| Child theme | `wp-content/themes/awivest-child` (1.2.0) |
| Legacy pages switch | `wp-content/mu-plugins/awivest-legacy-pages.php` |
| Staging guard | `docs/staging/awivest-staging-guard.php` (copy to staging `wp-content/mu-plugins/` only) |
| Staging site | http://staging.awivest.com (cPanel folder `~/awivest-staging`, DB `awiveststaging2026`) |
| Live site | https://awivest.com (Konsal theme still active; nothing from this branch deployed) |

## Decisions already made

- Owner (Agnes) approved replacing the current site design. Build on staging first, live after review.
- Home keeps the approved heading, the "4 Conferences and events" count, the Alternative Assets card
  with the current general wording, and no "For women. By women." line.
- Conferences and Wealth Summit 25 keep their current Konsal look (see below).

## Diagnosis (2026-12-02)

Why staging showed unstyled pages and broken Conferences / Wealth Summit 25:

1. **HTTPS (all pages).** Staging WordPress runs on plain HTTP and its asset URLs are `http://`.
   AWIVEST Core sends `Content-Security-Policy: upgrade-insecure-requests`, so browsers re-requested
   every CSS, JS and image over HTTPS. `https://staging.awivest.com` is answered by a different
   vhost (GoDaddy "Coming Soon" page, certificate `*.prod.phx3.secureserver.net`), so all of those
   requests failed. HSTS was not the cause (PHP only sends it on secure requests and the staging
   .htaccess does not set it). Fix: staging guard 1.1.0 removes `upgrade-insecure-requests`, HSTS and
   the HTTPS redirect on staging only.
2. **Konsal not active (Conferences and Wealth Summit 25 only).** Both pages are built from
   konsal-core Elementor widgets: konsalbanner, konsalbutton, konsalfeatures, konsalheader,
   konsalmenuselect, konsalprice, konsalschedule (3 on Conferences, 6 on Wealth Summit),
   konsalsectiontitle, konsaltabbuilder, konsalteam, konsalvideo, konsalfooterwidgets.
   Under AWIVEST Child none of them render, and the leftover core Elementor widgets show their raw
   content ("Your Name" image-box titles, demo "CALL US TO GET A FREE QUOTE" text, repeated tab
   titles, unstyled carousels). Missing Konsal assets (from the live HTML):
   - CSS: `themes/konsal/style.css`, `assets/css/bootstrap.min.css`, `assets/css/style.css`,
     `assets/css/color.schemes.css` (+ inline `konsal-color-schemes-inline-css`),
     `assets/css/fontawesome.min.css`, `assets/css/th-wl.css`, Redux `konsal_opt-dynamic-css`.
   - JS: `themes/konsal/assets/js/bootstrap.min.js`, `main.js`, `isotope.pkgd.min.js`,
     `jquery-ui.min.js`, `jquery.counterup.min.js`, `circle-progress.js`, `tweenmax.min.js`,
     plus `plugins/konsal-core/assets/js/konsal-core.js` and `konsal.ajax.js`.
   Loading those files alone would not be enough, because the widgets themselves are not registered
   without Konsal. Fix: `awivest-legacy-pages.php` renders only those two pages with the Konsal theme
   (swaps the `template`/`stylesheet` options for that request). Responses carry the header
   `X-AWIVEST-Legacy-Theme: konsal`. It is a no-op while Konsal is the active theme (live today).
   Trade-off: on those two pages visitors see the old Konsal header and footer, exactly as on live.

## Done

- 2026-12-01: prototype ported into AWIVEST Child 1.1.0 (see AGENTS.md log). Per the previous
  session's report: installed on staging (old child kept as a backup), Events page created on staging,
  staging subdomain folder setting re-saved in cPanel so it stops showing "Coming Soon" over HTTP.
- 2026-12-02: AWIVEST Child 1.2.0: gallery "replace preview photos" note removed; empty 2018 filter
  and block hidden (turn back on with the `awivest_child_gallery_show_2018` filter once photos exist);
  top-bar social links now go to AWIVEST's real profiles via `awivest_child_social_url()`
  (Facebook `africanwomeninvestors`, Instagram `africawomeninvestor`, LinkedIn
  `in/africa-women-investors-1b8951198`; YouTube and X also available). New mu-plugin
  `awivest-legacy-pages.php`. Staging guard 1.1.0.

## Staging deploy and checks (2026-12-02, midday)

Deployed to staging only (browser session in cPanel File Manager): child 1.2.0 (previous copy kept as
`themes/awivest-child-backup-20261202`), `mu-plugins/awivest-legacy-pages.php`, staging guard 1.1.0.
Staging `.htaccess` was also edited: HSTS line removed and staging.awivest.com exempted from the
HTTP-to-HTTPS redirect. `~/public_html` (live) untouched.

Server-side checks with curl over plain HTTP (all pass unless noted):
- All nine pages return 200 over HTTP with no redirect, no HSTS, and a CSP without `upgrade-insecure-requests`.
- No `https://staging` asset URLs; prototype.css/js and Konsal style.css/main.js load (200).
- Seven prototype pages render with AWIVEST Child; Conferences and Wealth Summit 25 render with
  Konsal (`wp-theme-konsal`, header `X-AWIVEST-Legacy-Theme: konsal`, 13 Konsal/konsal-core assets).
- Gallery: no visitor note, no 2018 filter/block. Top bar links go to AWIVEST's Facebook,
  Instagram and LinkedIn. Contact page has the WPForms form; portal page has the `awivest-form` form.
- **NOT fixed: Conferences / Wealth Summit 25 content still differs from live.** Even under Konsal,
  staging outputs zero `konsal*` widgets and 22 / 11 core `image-box` widgets titled "Your Name"
  (live: zero image-box, full set of konsal widgets, plus Elementor templates 2484, 2689, 2735, 5040,
  5041 that staging does not render). So the cause is no longer the theme: either the Konsal Core
  plugin is inactive on staging, or the staging copy of pages 2447 (Conferences) and 3487 (Wealth
  Summit 25) has different `_elementor_data` from live (older clone or edited). Next: in staging
  wp-admin > Plugins confirm Konsal Core is active; if it is, export those two pages (and templates
  2484, 2689, 2735, 5040, 5041) from live with Elementor > Templates or copy their `_elementor_data`
  and `_elementor_page_settings` postmeta from the live DB, then regenerate Elementor CSS on staging.
- Visual QA in a browser is still blocked: the agent's browser upgrades http:// navigations to
  HTTPS itself (client-side HTTPS-first), and https://staging.awivest.com serves GoDaddy's "Coming
  Soon" vhost with a `*.prod.phx3.secureserver.net` certificate. Fix: issue a certificate for
  staging.awivest.com (cPanel SSL/TLS Status > AutoSSL, or GoDaddy support) and point its HTTPS
  vhost at `~/awivest-staging`.

## awi prompt.docx vs the branch (2026-12-02, afternoon)

Source: "AWIVEST WEBSITE - ADDITIONAL DESIGN & CONTENT AMENDMENTS" (awi prompt.docx; no tracked changes or comments).

| # | Requirement | State before | Action (child 1.3.0) |
|---|---|---|---|
| 1 | Home: remove "For Women. By Women." eyebrow; keep headline "Transforming economies through investment." and the intro paragraph word for word; keep hero photo and pink circular accent; rebalance spacing | Already met (no eyebrow; headline and intro match exactly; photo and stamp kept) | `child.css`: headline starts the hero column (`margin-top:0`) so spacing stays balanced without the eyebrow |
| 2 | About "Our Purpose": "Invest, Create Value, Build an Enduring Legacy." in Title Case | **Gap**: "Invest, Create Value and Enduring Legacy." | Fixed in `page-about-us.php`; description and button untouched |
| 3 | Investments: add Alternative Assets alongside the six existing categories, same card design, consistent plum-style icon, in filters | Card, filter ("Alternative assets") and data-category existed. **Gap**: its image was a 579x592 photo of people, unlike the six ~100 px flat icons on a light-green tile | New flat icon `assets/img/asset-alternative-assets.webp` (100x100, light-green tile, plum gem, coin, leaf). Description kept as the current general wording (owner decision); the doc's suggested copy is not used |
| 4 | Investment cards on mobile: consistent padding, icon size, alignment, headings, no clipping, no horizontal overflow; four-item fixed mobile nav unchanged | Mostly met by prototype.css (68 px icon grid, 380 px breakpoint) | `child.css`: `overflow-wrap` on card text, 1:1 icon box, `overflow-x:clip` on the investments wrap under 760 px, aligned heading/description sizes. Mobile bottom nav untouched |
| 5 | QA on iPhone Safari, Android Chrome, iPad, desktop; run build/tests; do not declare done until visually inspected | Not possible yet | **Open**: browser QA blocked by the staging certificate; `scripts/check.sh` needs PHP 8.1+ |

Not changed, flagged for the owner: the card is titled "Cash Equivalent / Deposits"; the doc lists "Cash Equivalents & Deposits". Real Estate sits under the "Alternative assets" filter together with Alternative Assets. There are no per-filter counts on the page, so there are no counts to update.

## Conferences / Wealth Summit 25 investigation (2026-12-02, afternoon)

Confirmed (phpMyAdmin on both databases, curl, and the backup SQL):
- Live DB is `awivestfeatures2026`; staging DB is `awiveststaging2026`.
- All seven posts exist in both databases with the same type, slug and `publish` status: 2447 page `conferences`, 3487 page `wealth-summit-25`, 2484 `konsal_header` header-6, 2689 / 5041 / 5040 `konsal_tab_builder` (1st/2nd/3rd session Dec 2019), 2735 `konsal_footer_build` footer-6.
- Before the copy, `_elementor_data` was byte-identical between live and staging for all seven (MD5s in the session report; backup of the staging rows: `staging-elementor-backup.sql`, kept outside the repo).
- The stored `_elementor_data` of **page 2447 contains no Konsal widgets**: 33 image-box, 27 heading, 20 text-editor, 6 spacer, 4 button, 4 image, 4 counter, 3 tabs, 2 image-carousel, and "Your Name" 33 times. **Page 3487** likewise: 11 image-box, 14 heading, 5 text-editor, 2 tabs, 2 image-carousel, "Your Name" 11 times. The templates do contain Konsal widgets (2484 konsalheader2, 2689/5040/5041 konsalschedule, 2735 konsalfooterwidgets + konsalmenuselect + konsalbutton).
- Live HTML for both pages shows Konsal widgets (konsalbanner, konsalteam, konsalschedule, konsaltabbuilder, konsalprice ...) and no image-box. The normal response is a Velocity Accelerator page-cache HIT stamped `Cached by Velocity Accelerator 2026-12-01 18:41 UTC`. A request with a random query string returned the same Konsal markup without the `x-velocity-cache` header.
- Copied all seven `_elementor_data` values live to staging (URLs rewritten to http://staging.awivest.com inside the JSON only) and deleted 17 staging `_elementor_css` / `_elementor_element_cache` rows. `_elementor_global_css` was already absent.
- After that, staging renders both pages with Konsal (`wp-theme-konsal`) but outputs only heading / spacer / text-editor widgets, no Konsal widgets, no image-boxes, no "Your Name", and none of the header/footer/tab templates.
- `konsal-core` was in staging `active_plugins` at one check and missing at a later check in the same session. Staging HTML loads no konsal-core assets and no `konsal_opt-dynamic-css`.

Likely causes (not yet proven):
- **The live page data was changed after the cached HTML was made, so what visitors see on live is a cached copy, not the current DB.** The current data (same on live and staging) is a core-Elementor rebuild with placeholder "Your Name" titles. If the live page cache is purged, live Conferences and Wealth Summit 25 will probably lose their current look. The cache-bypass test argues against this: either Velocity or Sucuri ignores the query string, or live renders from another source (a revision or another meta row). Next check: in live phpMyAdmin, look for duplicate `_elementor_data` rows for 2447/3487 and for revisions (`post_type='revision' AND post_parent IN (2447,3487)`) whose `_elementor_data` contains `konsal`.
- The earlier staging "Your Name" image-boxes came from that same stored data. Elementor's element cache, now cleared, could explain why staging output changed between checks.
- Konsal Core deactivates itself, or is deactivated, when Konsal is not the active theme (staging runs AWIVEST Child). Without it, none of its widgets render, which matches the current staging output. Not verified: wp-admin is unreachable because of the certificate.

Do not purge the live page cache until this is resolved. The cached live HTML is saved as a reference in `docs/reference/live-cache-2026-12-01/`. Recovery options, in order: (1) an Elementor revision of 2447/3487 containing Konsal widgets; (2) the 2026-12-01 cPanel backup `12.1.2026_03-23-18` (taken before any rebuild work that day); (3) rebuild the two pages to match the reference HTML.

## Correction: cache-bypass test and live data (2026-12-02, 12:40 EAT)

This replaces the "Likely causes" in the section above. The "live is serving cached HTML" theory and the "do not purge the live cache" warning are **withdrawn**.

Confirmed (curl against live, read only):
- Plain request: `x-velocity-cache: HIT`, `x-sucuri-cache: HIT`, stamped `Cached by Velocity Accelerator 2026-12-01 18:41:25 UTC`, 18 Konsal widgets.
- Random query string: no Velocity header or stamp, `x-sucuri-cache: MISS`, same 18 Konsal widgets.
- Random query string plus a `wordpress_logged_in_*` cookie: `x-sucuri-cache: BYPASS`, no Velocity stamp, same 18 Konsal widgets.
- `Cache-Control: no-cache` request: MISS, same Konsal markup.
- So the bypass requests were rendered fresh by WordPress on live, and live genuinely renders Konsal widgets from its current database. Neither cache explains the Konsal markup.
- After the live-to-staging copy, staging's page body output for Conferences is exactly live's non-Konsal widgets (1 heading, 2 spacers, text-editors), with no image-boxes and no "Your Name". The pre-copy staging backup had 33 image-boxes and "Your Name" 33 times. **So staging's `_elementor_data` really did differ from live before the copy, and the earlier "byte-identical" report was wrong.** The likeliest explanation is that the comparison read the staging database twice. Staging now holds live's data.

Likely cause of what remains:
- Konsal Core does not run on staging (missing from `active_plugins` at the last check, and no konsal-core assets in the HTML), so the Konsal widgets now in the data render as nothing. Fixed in code: `awivest-legacy-pages.php` 1.1.0 adds `konsal-core/konsal-core.php` to `active_plugins` in memory, for the two legacy pages only. The stored option is not changed. This is still to be deployed.

Not done (needs phpMyAdmin, and the browser tool limit is reached): checking live `awivestfeatures2026` for duplicate `_elementor_data` rows on 2447/3487 and for revisions containing Konsal widgets. This is now low priority because live renders correctly from its own data.

## Prototype vs staging (2026-12-02, 12:40 EAT)

Reference prototype: https://awivest.com/preview-d973dd74/ (single file, 10 sections).
- CSS: the prototype's `<style>` (74 KB without embedded images) matches `assets/css/prototype.css`. Similarity is 0.998; the only differences are the header comment and the `.page` → `section.page` scoping.
- Text, word for word, prototype section vs staging page: Home 410/410 identical, About 213/213 identical, Investments 323/323 identical (only `&amp;` vs `&`), Events 112/112 identical.
- Intentional differences: Gallery (prototype note and empty 2018 block removed at the owner's request), Contact (real WPForms form 3358 replaces the prototype's demo form), Investor Portal (the real portal plugin replaces the prototype's demo login), About purpose (1.3.0 uses the docx wording "Invest, Create Value, Build an Enduring Legacy."; the prototype still says "Invest, Create Value and Enduring Legacy."), Alternative Assets icon (1.3.0).
- Not ported, by design: the prototype's Conferences and Wealth Summit sections. Those two URLs keep the live Konsal pages. The prototype's "News" section lives on the Investments page.

## Child 1.3.1 (2026-12-02)

- Social links confirmed by the owner: LinkedIn https://www.linkedin.com/company/africa-women-investors/, Instagram https://www.instagram.com/africawomeninvestor/, X https://x.com/Awivest1, Facebook https://web.facebook.com/africanwomeninvestors/. An "X" link is added to the top bar after Facebook.
- `awivest-legacy-pages.php` 1.1.0: Konsal Core forced on for the legacy pages (see above).

## Deploy status (2026-12-02, 12:36 EAT)

- **Child 1.3.0 is committed but NOT yet on staging.** Staging still runs 1.2.0. The deploy was blocked because the agent's browser tool hit its limit of 150 calls per rolling 30 days. No staging or live files changed in that attempt.
- Also still pending on staging: deleting the files in `~/awivest-staging/wp-content/uploads/elementor/css/` and `~/awivest-staging/wp-content/cache/`. The Elementor CSS postmeta is already cleared.
- Update 12:40 EAT: deploy **1.3.1** (supersedes 1.3.0) and also upload `wp-content/mu-plugins/awivest-legacy-pages.php` 1.1.0 over the staging copy in `~/awivest-staging/wp-content/mu-plugins/`.
- Manual deploy (cPanel File Manager): rename `~/awivest-staging/wp-content/themes/awivest-child` to `awivest-child-backup-1.2.0`, upload and extract the 1.3.1 zip (built from this branch's `wp-content/themes/awivest-child`), then clear the two cache folders above. Never touch `~/public_html`.

## Manual deploy progress (2026-12-02, 12:53 EAT)

The owner did steps 1-2 by hand. Verified with curl over HTTP:
- `themes/awivest-child/style.css` reports Version 1.3.1, and `themes/awivest-child-backup-1.2.0/` exists.
- The top bar has the four owner links (LinkedIn company page, Instagram, web.facebook, X).
- About reads "Invest, Create Value, Build an Enduring Legacy."
- Conferences carries `X-AWIVEST-Legacy-Theme: konsal` but still shows 0 Konsal widgets. Expected: `mu-plugins/awivest-legacy-pages.php` is still 1.0.0, and the Elementor CSS and cache folders are not yet cleared (steps 3-4).

## Staging verification after manual steps 3-4 (2026-12-02, 13:00 EAT)

The owner uploaded `awivest-legacy-pages.php` 1.1.0 and cleared the Elementor CSS and cache folders. Checked with curl over HTTP:

| Page | Result |
|---|---|
| Home | 200 (a bare `/` with a query string 301s to itself with a slash, which is normal). AWIVEST Child. No "For Women. By Women.", headline present, Alternative Assets present |
| About | 200, AWIVEST Child, "Invest, Create Value, Build an Enduring Legacy." |
| Investments | 200, AWIVEST Child, 7 asset cards, Alternative Assets card and filter, new icon loads (200, 2.3 KB) |
| Events | 200, AWIVEST Child |
| Gallery | 200, AWIVEST Child, no visitor note, no 2018 block |
| Contact | 200, AWIVEST Child, WPForms form present |
| Investor Portal | 200, AWIVEST Child, portal form present |
| Conferences | 200, Konsal (`X-AWIVEST-Legacy-Theme: konsal`), **14 Konsal widgets render** |
| Wealth Summit 25 | 200, Konsal, **17 Konsal widgets render** |

On every page: no HSTS, no `upgrade-insecure-requests`, no `https://staging` asset URLs, no PHP errors, no "Your Name". All 45 CSS/JS files sampled from Home, Investments and Conferences return 200.

Conferences / Wealth Summit 25 compared with live:
- Page body widgets now match live exactly: Conferences has konsalbanner, konsalbutton, konsalfeatures, konsalprice, konsalschedule x3, konsalsectiontitle x4, konsaltabbuilder, konsalteam, konsalvideo. Wealth Summit 25 has the same set with konsalschedule x6 and konsaltabbuilder x2, and no konsalprice. The schedule and tab templates (2689, 5040, 5041, 2703, 2704, 5051, 5324, 5327, 5333) render as on live. Konsal assets match: 20 on each side.
- **Still different:** the Konsal Elementor header (template 2484: konsalheader, konsalmenuselect, one konsalbutton) and footer (template 2735: konsalfooterwidgets) do not render on staging. Staging shows Konsal's fallback `th-header header-default` and no footer. Live also outputs Redux's `redux-options-output` and `konsal_opt-dynamic-css`; staging outputs neither.
- Likely cause: the Redux Framework plugin (installed on staging, 4.5.19) does not run there, so the Konsal options that pick header 2484 and footer 2735 and set the colours are not loaded. Fix: `awivest-legacy-pages.php` **1.2.0** also adds `redux-framework/redux-framework.php` to `active_plugins` in memory for the legacy pages. It needs to be uploaded to staging `mu-plugins/`, replacing 1.1.0.

## Blank inner pages fix: child 1.3.2 (2026-12-02, 13:10 EAT)

Owner report: the homepage looks right on staging but the inner pages show nothing.
- Confirmed cause: `prototype.css` has `section.page{display:none}` and `section.page.active{display:block}`. That is the prototype's single-page switcher, where JS adds `.active` to the current section. In WordPress every page is its own template, and only `front-page.php` printed `class="page active"`. About, Contact, Events, Gallery, Investments and Investor Portal printed `class="page"`, so their whole content was hidden by CSS even though the HTML was complete (38-51 KB). curl checks could not see this because they read HTML, not rendered output.
- Fix: those six templates now print `class="page active"`. Child 1.3.2. Deploy as before: rename the current theme folder to `awivest-child-backup-1.3.1`, upload and extract the 1.3.2 zip, then clear `uploads/elementor/css/` and `cache/`.
- Lesson for QA: always check computed visibility, not just markup. A page is only verified when someone has seen it rendered.

## Speed baseline (2026-12-02, 13:10 EAT, curl from the agent sandbox; not Lighthouse)

| URL | TTFB | stylesheet tags | script tags |
|---|---|---|---|
| staging / | 0.81 s | 66 | 17 |
| staging /about-us/ | 0.76 s | 58 | 16 |
| staging /investments/ | 0.58 s | 54 | 16 |
| live / | 1.38 s | 77 | 31 |
| live /conferences/ | 0.61 s | 72 | 31 |

The prototype pages need only `awivest-prototype` + `awivest-child` CSS and `prototype.js`, but they still load site-wide plugin assets: Elementor frontend and kit/post CSS (`elementor-post-2947`, `elementor-post-439`), WooCommerce inline CSS, `timeline-fontawosome`, global styles and block library. The heaviest theme images are `investments-bg-2.webp` (141 KB), `community-investment-discussion.webp` (76 KB) and `about-professional-woman.webp` (72 KB).

Speed plan (next batch, target under 3 s fully loaded on mobile 4G and LCP under 2.5 s; check against the approach used in the owner's other repos: smilecommunitycentre.org, nurabeauty.co.ke, vtechaudio, sylviasdream.com, lightoffuturefoundation.org):
1. Child theme asset trimmer: on prototype templates only, dequeue Elementor, WooCommerce, timeline and block-library assets. Keep WPForms on Contact and the portal plugin's assets on Investor Portal. Never touch the two Konsal pages.
2. Preload the hero image and the main font; give the LCP image `fetchpriority="high"`; lazy-load everything below the fold; set width/height on every image.
3. Recompress the three largest images (aim for 40-60 KB each) and serve responsive sizes.
4. Inline critical CSS for the first screen and defer the rest; defer `prototype.js`.
5. Page cache on for staging/live (Velocity already on live); long cache headers for theme assets; check Sucuri CDN settings.
6. Measure with PageSpeed Insights / Lighthouse once staging has a certificate or the change is on live.

## "Inner pages empty" after 1.3.2 (2026-12-02, 13:20 EAT)

- Confirmed: the server sends correct 1.3.2 HTML (`class="page active"`) to a real Chrome request (gzip/br), and a headless Chromium render shows full content on all six inner pages.
- The owner's screenshots show the 1.3.1 top bar (with X) and no section, so the owner's browser was showing **its own cached copy of the old HTML**. Staging and live send `Cache-Control: max-age=172800` + `Expires` (+2 days) on HTML, so browsers do not ask again for 2 days. Workaround now: Ctrl+Shift+R or a private window.
- Fixed in 1.4.0: pages send `Cache-Control: no-cache, must-revalidate, max-age=0` and an expired `Expires`, so browsers revalidate HTML on every visit; plus a CSS failsafe so `section.page` is always visible. Still to do in `.htaccess` (needs cPanel): `ExpiresByType text/html "access plus 0 seconds"` so Velocity-cached pages carry the same rule.

## Rendered comparison with the prototype (headless Chromium 1366x900 and 390x844, 2026-12-02)

Section height, prototype vs staging 1.3.2: Home 3788/3788 (mobile 5405/5405), About 2044/2044 (2845/2872), Investments 3169/3169 (4379/4384), Events 1250/1250 (2185/2185): identical layout. Gallery 2520/2221 (owner-approved removals), Contact 1487/1473, Portal 1047/1018. No horizontal overflow, no broken images, headings identical.
Differences found and fixed in 1.4.0:
1. Mobile top bar wrapped to 3 lines: an old child rule forced `.topbar .social` on; the prototype hides it under 700px. Fixed.
2. Contact: WPForms looked like default WPForms (narrow fields, blue Submit, fieldset border). Restyled to the prototype form (full-width 48px fields, bold labels, plum full-width button).
3. Investor Portal: plugin tabs were pink pills and Login a small button. Restyled to the prototype (underline tabs, full-width plum button).
4. JS errors on every page (`elementorFrontendConfig is not defined`, `wp is not defined` on Contact) and 404s for `uploads/elementor/css/post-*.css`: caused by Elementor/WooCommerce scripts loading on pages that do not use them. Gone after the 1.4.0 trimmer (simulated: 0 JS errors on all 7 pages).
Not changed: Portal hero sentence ("Use the tabs to preview...") is a prototype placeholder; staging wording is better. WPForms phone flag defaults by visitor location.

## Speed batch: child 1.4.0 + mu-plugins (2026-12-02)

- `inc/performance.php`: allowlist trimmer on the 7 prototype pages (keeps prototype CSS/JS, child CSS, jQuery; WPForms + wp-* on Contact; portal plugin + User Registration on Portal); drops Elementor, WooCommerce, timeline, countdown, slick, magnific-popup, thickbox, block library and global styles. Home hero preloaded with `fetchpriority=high`. HTML no-cache headers. Off switch: `awivest_child_trim_assets` filter.
- Fonts: the prototype uses the system font stack, so there is no web font to preload (fastest option).
- Lazy-loading: every template image below the fold has `loading="lazy" decoding="async"`; home hero is `loading="eager" fetchpriority="high"`.
- Images: investments-bg-2 144 KB -> 69 KB (1200 px), community-investment-discussion 78 KB -> 40 KB (1100 px), about-professional-woman 74 KB -> 36 KB (1100 px).
- `mu-plugins/awivest-speed.php` 1.0.0: strips the ~30 Velocity `rel=preload` hints for files the page no longer loads (only on AWIVEST Child pages; Konsal pages untouched).

Before (staging 1.3.2, measured) vs after (1.4.0, simulated in headless Chromium against staging with the new files served and trimmed assets blocked; to be re-measured once deployed):

| Page | Before requests (CSS/JS/img) | Before weight | After requests | After weight desktop / mobile |
|---|---|---|---|---|
| Home | 72 (36/17/18) | 610 KB | 21 | 276 / 208 KB |
| About | 53 (32/16/4) | 483 KB | 8 | 172 / 139 KB |
| Investments | 60 (30/16/13) | 464 KB | 17 | 137 / 148 KB |
| Events | 46 (28/11/6) | 527 KB | 10 | 114 / 195 KB |
| Gallery | 80 (34/18/27) | 695 KB | 31 | 153 / 113 KB |
| Contact | 66 (32/29/4) | 622 KB | 7 | 160 / 160 KB |
| Portal | 46 (30/12/3) | 413 KB | 8 | 156 / 94 KB |

Before TTFB 0.72-0.91 s (uncached staging). Before figures count every CSS/JS/img URL in the HTML; after figures count bytes actually transferred, with lazy images loading only when scrolled to.

## Techniques from the owner's other sites (Smile, Nura, VTech, Sylvia, LoF) and what AWIVEST uses

| Technique (repos using it) | AWIVEST status |
|---|---|
| LCP image preload + fetchpriority (5/5) | Done 1.4.0 (home hero) |
| Emoji/oEmbed/head cleanup (5/5) | Already in AWIVEST Core `performance.php` |
| Unload unused CSS/JS (5/5) | Done 1.4.0 (allowlist, stricter than the others) |
| Self-hosted WOFF2 fonts (4/5) | Not needed: system font stack, zero font downloads |
| Lazy load + async decoding (5/5) | Done 1.4.0 |
| WebP + responsive sizes (4/5) | WebP everywhere; next: 640/1100 px srcset for the 4 large photos |
| Critical CSS inline (4/5) | Next: prototype.css is 75 KB, worth inlining the above-the-fold part (Smile `scripts/build-critical-css.py` pattern) |
| Defer/delay JS and analytics (4/5) | prototype.js deferred; AWIVEST Core defers the rest; add analytics delay if GA/Meta is added |
| 1-year cache headers + Brotli, HTML 0 s (3/5) | Assets already 30 d-1 y; HTML fixed in PHP; next: Smile's `htaccess-production.conf` block for `.htaccess` |
| Page cache / CDN (3/5) | Live: Velocity + Sucuri. Staging: no page cache (TTFB 0.7-0.9 s); fine for review |
| Speculation Rules prerender (2/5) | Next: cheap win for instant page-to-page navigation (VTech/Smile pattern) |
| Minified builds (3/5) | Next: minify prototype.css/child.css |

## Deploy 1.4.0 (manual, staging only)

1. `themes/`: rename `awivest-child` to `awivest-child-backup-1.3.2`, upload and extract `awivest-child-1.4.0.zip`.
2. `mu-plugins/`: upload and extract `awivest-mu-plugins-1.4.0.zip` (adds `awivest-speed.php`, updates `awivest-legacy-pages.php` to 1.2.0). Keep `awivest-staging-guard.php`.
3. Empty `uploads/elementor/css/` and `cache/`.
4. In your own browser press Ctrl+Shift+R once (old HTML is cached for 2 days by the previous headers).

## Deployed and verified on staging (2026-12-02, 13:50 EAT)

Deployed by the agent in cPanel File Manager (staging only; `~/public_html` untouched): child 1.4.0 (backup `awivest-child-backup-1.3.2`), mu-plugins `awivest-speed.php` + `awivest-legacy-pages.php` 1.2.0, then child **1.4.1** (backup `awivest-child-backup-1.4.0`) and `awivest-speed.php` **1.1.0**; staging Velocity cache and Elementor CSS cleared each time.

Verified (curl + headless Chromium against the live staging site):
- All 7 prototype pages: 200, `Cache-Control: no-cache, must-revalidate, max-age=0`, content visible, no horizontal overflow, **0 console errors** at 1366x768, 1366x650 and 390x844. Home/About/Investments/Events/Gallery now load 2 stylesheets + 1 script (was 28-36 CSS + 11-18 JS); Contact keeps WPForms, Portal keeps portal assets.
- Conferences / Wealth Summit 25: Konsal header (2484), footer (2735), Redux colours and 18 / 21 Konsal widgets all render, matching live. Legacy-pages 1.2.0 (Redux) fixed the missing header/footer.
- 1.4.1 homepage (owner request): `@media (min-width:1000px) and (max-height:680px){.hero{padding:20px 0 9px}}` and `@media (min-width:1000px) and (max-height:820px){.topbar .wrap{padding:16px 0}}` added last in child.css (confirmed: hero 20px/9px at 650 px high, top bar 16px at 768 px high). Phone/email in the top bar 14.4 px (was 12.5 px), now `tel:`/`mailto:` links with 17 px SVG icons (were ☎/✉ text glyphs that rendered small/clipped); 15 px icons and 13.4 px text on mobile.
- `awivest-speed.php` 1.1.0 also removes inline `jQuery(...)` snippets echoed by plugins on pages that no longer load jQuery (a "Vanue" fix for Konsal schedules threw `jQuery is not defined` on 5 pages after 1.4.0). jQuery is no longer printed on Home/About/Investments/Events/Gallery.

## Child 1.5.0, legacy-pages 1.3.0, staging .htaccess (2026-12-02, 14:30 EAT)

Deployed to STAGING by the agent (cPanel; `~/public_html` untouched). Backups: `themes/awivest-child-backup-1.4.1`, `~/awivest-staging/.htaccess.bak-20261202`.

- **Critical CSS** (Smile `build-critical-css.py` approach, new `scripts/build-assets.py`): `assets/build/critical-home.min.css` (24.8 KB) and `critical-inner.min.css` (18.3 KB) are inlined in `<head>`; prototype/child CSS load with `media="print" onload` and a `<noscript>` fallback. Skipped for logged-in users. Off switch: `awivest_child_critical_css` filter.
- **Minified CSS**: `prototype.min.css` (68.5 KB, from 74.6 KB) and `child.min.css` (9.6 KB, from 13.1 KB), used unless `SCRIPT_DEBUG`. Rebuild with `python3 scripts/build-assets.py` after any CSS change.
- **Speculation Rules**: moderate-eagerness prerender of same-site links; excludes admin, login, wp-json, wp-content, investor portal, query strings, logout, `_blank` and nofollow links. Off switch: `awivest_child_speculation_rules`.
- **Responsive images**: -640 and -1100 WebP for investments-bg-1, investments-bg-2, community-investment-discussion and about-professional-woman. `srcset`/`sizes` on the two content photos; `image-set()` 1x/2x for the investment card backgrounds.
- **Staging .htaccess**: Smile's compression and cache block (`docs/server/htaccess-performance.conf`) pasted above `# BEGIN WordPress`, plus `ExpiresByType text/html "access plus 0 seconds"` inside Velocity's mod_expires block. Confirmed: all 9 pages return `Cache-Control: no-cache, must-revalidate, max-age=0` with gzip; theme CSS returns `public, max-age=31536000, immutable`.
- **Incident (fixed in about 10 minutes):** the srcset edit left `\'` in three templates, so Home, About and Events returned HTTP 500 on staging. Hot-fixed by re-uploading the three files; all 9 pages returned 200 after that. Lesson: there is no PHP in the agent sandbox, so every PHP edit must be curl-checked on staging immediately after upload.

**Conferences / Wealth Summit 25 fix (legacy-pages 1.3.0):** the owner's 14:06 captures showed Konsal's fallback header, the "Themeholy" footer and flat pink blocks. Confirmed causes:
- Every Elementor CSS file for those pages (post-2447/3487/2484/2735/2947/5040/5041/5051/5324/5327/5333 and others) returned 404. The files had been deleted, but the `_elementor_css` meta still said "file", so Elementor never rebuilt them.
- The pages still sent HTML with a 2-day browser cache, so browsers kept the older broken copy.

Fix: legacy-pages 1.3.0 removes stale `_elementor_css` meta for missing files on legacy page views (Elementor rebuilds them in the same request), and sends no-cache headers. Verified: all of those CSS files now return 200. The pages render the AWIVEST Elementor header, the hero banners and the countdown like live, with 18 / 21 Konsal widgets and no "Themeholy" text. **Never delete `uploads/elementor/css/` again without this plugin in place.**

Before (1.4.1) vs after (1.5.0) on staging, headless Chromium. Mobile = 390x844 with 150 ms latency, 1.6 Mbps and 4x CPU throttling (Lighthouse-like); desktop is unthrottled. Times in ms.

| Page | Mobile FCP | Mobile LCP | Mobile load | Desktop FCP/LCP |
|---|---|---|---|---|
| Home | 1324 -> 960 | 1340 -> 960 | 1329 -> 1373 | 1024 -> 1060 / 1024 -> 1144 |
| About | 1308 -> 956 | 1320 -> 1308 | 1362 -> 1286 | 988 -> 812 / 988 -> 812 |
| Investments | 1448 -> 876 | 1448 -> 876 | 1481 -> 1243 | 1380 -> 896 / 1380 -> 896 |
| Events | 1448 -> 884 | 1460 -> 1476 | 1514 -> 1526 | 904 -> 800 / 904 -> 800 |
| Gallery | 1308 -> 932 | 1308 -> 1388 | 1361 -> 2015 | 1068 -> 940 / 1068 -> 988 |
| Contact | 1524 -> 1084 | 1524 -> 1084 | 2414 -> 2522 | 1072 -> 944 / 1072 -> 944 |
| Portal | 1752 -> 1348 | 1752 -> 1520 | 1778 -> 1484 | 992 -> not measured |
| Conferences (Konsal) | 4096 -> 4680 | 7508 -> 7048 | 12992 -> 15602 | not measured |
| Wealth Summit 25 (Konsal) | 6524 -> 4648 | 10648 -> 7136 | 16933 -> 16120 | not measured |

- All 7 prototype pages now reach first paint in under 1.4 s and LCP in under 1.6 s on throttled mobile. CLS is 0 on mobile; on desktop, Home 0.007 and Contact 0.028 (Contact: the WPForms block shifts when the async CSS arrives, so its rules should move into critical CSS).
- Staging TTFB is 0.7-0.95 s with no page cache, so live (Velocity) should be faster.
- Gallery load rose because Speculation Rules/lazy images are fetched after onload; LCP is unaffected.
- The two Konsal pages are 2.3-2.9 MB with LCP around 7 s on mobile, plus a pre-existing `wp is not defined` error. They are kept as-is by decision, but they are the slowest pages on the site.

## Child 1.5.1, legacy-pages 1.4.0, release package (2026-12-02, 17:00 EAT)

Deployed to STAGING only via cPanel. Backups: `themes/awivest-child-backup-1.5.0`, `mu-plugins/awivest-legacy-pages.php.bak-1.3.0`. Velocity cache emptied.

**Contact layout shift (child 1.5.1):**
- Cause: Velocity loads every stylesheet asynchronously, including wpforms-full and our form overrides, so the form fields moved when those styles arrived.
- Fix: `assets/build/critical-contact.min.css` (41.6 KB) is critical-inner plus the WPForms, intl-tel-input and child.css rules whose classes appear on the Contact page, plus `.nav-dropdown`. `inc/performance.php` inlines it on Contact only.
- Rebuild with `scripts/build-contact-critical.py`; its docstring lists the inputs.

**Conferences / Wealth Summit 25 (legacy-pages 1.4.0, same look):**
- Assets removed on those two pages only:
  - WooCommerce blockUI and variation scripts, wp-util and underscore
  - Smart Quick View slick and perfect-scrollbar
  - thickbox
  - investor-portal CSS/JS
  - `wp-includes/css/dist/*` (block-editor styles)
  - Timeline plugin CSS and its duplicate Font Awesome
  - wishlist icons and the AIOSEO table-of-contents CSS
  - dashicons for visitors
- Kept on purpose: Magnific Popup, because Konsal `main.js` calls it without checking it exists.
- `wp is not defined`: Velocity defers wp-i18n, but its inline "after" script ran at once. The inline code now waits for DOMContentLoaded. The error is gone on both pages; live still has it.
- Images:
  - Konsal's hidden hero shape (0x0, but `fetchpriority=high`, 89 KB) is now lazy.
  - The hero background `stock.webp` (the LCP element) is preloaded.
  - Speaker thumbnails shown at 56px were 500px PNG/WebP files (128-318 KB each). They now use 168px WebP copies (4-9 KB).
  - The footer background `footer_bg_6.png` (527 KB) is replaced by a 68 KB WebP through an inline override.
  - The copies are in `wp-content/uploads/awivest-opt/`, and each rewrite only happens if its file exists.
- Off switch: `AWIVEST_LEGACY_SPEED_OFF`.
- Visual check: full-page desktop screenshots of staging and live are the same height (9689 / 5314 px) and pixel-identical down to the footer. The only difference is a footer "Useful Links" item ("Wealth Summit 25") that exists in the staging menu but not live. That is menu data, not this change.

**Before (1.5.0 / legacy 1.3.0) -> after (1.5.1 / legacy 1.4.0)**, staging, headless Chromium. Mobile is throttled (150 ms, 1.6 Mbps, 4x CPU). The after values are from the second run, once Velocity had rebuilt its cache.

| Page | FCP ms | LCP ms | CLS | Load ms | Requests | KB |
|---|---|---|---|---|---|---|
| Contact mobile | 1132 -> 936 | 1132 -> 1032 | 0 -> 0 | 2622 -> 2466 | 25 -> 24 | 305 -> 308 |
| Contact desktop | 872 -> 956 | 872 -> 956 | **0.027 -> 0** | 1251 -> 1258 | 25 -> 25 | 305 -> 308 |
| Conferences mobile | 4648 -> 4000 | **7032 -> 4000** | 0.033 -> 0.033 | 15557 -> 11351 | 99 -> 71 | **2798 -> 1966** |
| Conferences desktop | 1728 -> 1660 | 1920 -> 1712 | 0.004 -> 0.004 | 3096 -> 2349 | 113 -> 85 | 3030 -> 2196 |
| Wealth Summit mobile | 5304 -> 3912 | **7604 -> 3972** | 0.042 -> 0.042 | 16657 -> 11748 | 118 -> 90 | **2863 -> 2029** |
| Wealth Summit desktop | 2280 -> 1916 | 2492 -> 1916 | 0.006 -> 0.006 | 4277 -> 4009 | 128 -> 100 | 3097 -> 2263 |

Still heavy on the Konsal pages, left alone to keep the look:
- Konsal Font Awesome Pro, three weights, about 1 MB of woff2.
- Velocity's combined CSS (about 250 KB gzipped), which also downloads the individual files a second time.
- Font subsetting is the next big win, but it needs a full icon audit first.

**Release package** (`docs/release/README.txt`, `SHA256SUMS.txt`; Library: awivest-release-2026-12.zip):
- awivest-child-1.5.1.zip
- awivest-speed.php 1.1.0
- awivest-legacy-pages.php 1.4.0
- awivest-opt-images.zip
- htaccess-performance.conf

**Live pre-flight** (read-only curl, 2026-12-02):
- These pages return 200: Home, About, Investments, Gallery, Contact, Investor Portal, Conferences, Wealth Summit 25.
- `/events/` returns **404**, so the page must be created on live before the theme switch.
- Konsal theme, Konsal Core, Redux and Elementor are present.
- WPForms runs from `plugins/wpforms`.
- Live runs Velocity behind Sucuri. Live HTML is still sent with `max-age=172800`.

## legacy-pages 1.5.0 (Font Awesome subset), staging footer menu, live Events draft (2026-12-03, 21:00 EAT)

- **Live:** Events page created as a **Draft**: ID 5487, slug `events`. Publish it at go-live. Nothing else on live was changed.
- **PR #1 is NOT merged.** The GitHub tools cannot merge, and the browser GitHub sign-in prompt expired twice. The tag `live-2026-12-<day>` is waiting for the actual go-live date; the owner's message still had a "[date]" placeholder.
- **Staging legacy-pages 1.5.0:**
  - Adds `@font-face` rules for "Font Awesome 6 Pro" 300/400/900, limited by `unicode-range` to the 18 icons the two pages use (U+E09F, E1CF, F002, F00D, F058, F062, F067, F073, F095, F0C6, F0C9, F105, F106, F107, F2B6, F324, F3C5, F8CB).
  - The subset files are in `uploads/awivest-opt/fa/` (6 KB in total). The rules are printed before `</body>`.
  - Backup: `mu-plugins/awivest-legacy-pages.php.bak-1.4.0`.
  - **Result: the subset files load, but Chrome still downloads the three full fonts (1,045 KB), so there is no saving yet.** Konsal's full faces have no unicode-range.
  - Proposed fix: serve a copy of Konsal's fontawesome.min.css on these two pages, in which the full faces get a unicode-range that excludes the 18 icons.
- **Staging footer:** the Useful Links menu item 4184 ("Wealth Summit 25") was set to `draft` in the staging database (`awiveststaging2026`, prefix `wp_`). To undo it, set it back to `publish`. Staging page heights now equal live: 9689 / 5314 px on desktop and 22133 / 10409 px on mobile.
- **Pixel compare (staging vs live):**
  - Remaining differences are only in the speaker thumbnails. legacy-pages 1.4.0 serves 168px WebP copies, which resample slightly differently at 56px.
  - Differing pixels: Conferences 56 on desktop and 774 on mobile; Wealth Summit 25 215 on desktop and 243 on mobile.
  - Icons and the footer match live.

## PR #1 merged; 'wp is not defined' root cause; legacy-pages 1.6.0 on staging (2026-12-03, 22:30 EAT)

- **PR #1 merged** into main with a normal merge commit: `ff2f941f2a179ec4f157ea52f3d1d9a4a80ab550`. The tag `live-2026-12-<day>` is still waiting for the real go-live date.

**`wp is not defined` on live (read-only investigation)**

Confirmed:
- The error is thrown by the inline script `wp-i18n-js-after` (`wp.i18n.setLocaleData({'text direction\u0004ltr':['ltr']})`). It is the only inline script on these pages that uses `wp.`.
- Live HTML loads `hooks.min.js` and `i18n.min.js` with `defer`, but the inline "after" script has no `defer`, so it runs before `window.wp` exists.
- On live, 30 of 31 script tags are deferred; only jQuery is not. Velocity is active (`data-vela` attributes and the Velocity CSS cache).
- Staging does not throw because legacy-pages 1.4.0+ makes that inline code wait for DOMContentLoaded.
- No visible effect. After load on live: `wp.i18n` and `wp.hooks` exist, `isRTL()` is false, the page direction is ltr, Elementor Pro has initialised, tab switching works and the countdown is present. Live and staging screenshots match.

Likely, not confirmed:
- Velocity's "defer JavaScript" option adds the `defer`. WordPress core keeps scripts that have inline "after" code blocking. Velocity's settings were not inspected.
- The only lost effect is the LTR locale data, which is already WordPress's default. It would only matter for an RTL language.

**Staging legacy-pages 1.6.0**
- Backup: `mu-plugins/awivest-legacy-pages.php.bak-1.5.0`.
- The speaker thumbnails use the original images again (the image map is empty by default).
- Konsal's `fontawesome.min.css` is swapped for `uploads/awivest-opt/fa/fontawesome.min.css`. In the copy, the Pro 300/400/900 faces have a unicode-range that excludes the 18 icons, and three subset faces cover those 18.

Result:
- Screenshots match live: Conferences 0 / 0 differing pixels (desktop / mobile), Wealth Summit 25 1 / 37.
- **But the full Font Awesome fonts (1,045 KB) are still downloaded.**
- Confirmed cause: Velocity's combined CSS (`cache/velocity/assets/css-*.css`) still contains Konsal's original Font Awesome rules with no unicode-range. It sits later in the page, so its full faces win.

Test results (browser-side only, nothing deployed):
- Removing those three rules from the Velocity file leaves only the 6 KB subsets downloading.
- Dropping the whole Velocity file also fixes the fonts but changes the look (5,000-21,000 differing pixels), so that is rejected.
- Moving the subset stylesheet after Velocity's file works on Conferences: 0 differing pixels and only the 6 KB fonts. Wealth Summit 25 still pulls the full fonts, so it probably renders at least one icon outside the 18. This needs another audit.

## Velocity defer confirmed; legacy-pages 1.6.1 and Elementor icon fix on staging (2026-12-04, 03:00 EAT)

**`wp is not defined`: Velocity Accelerator is the cause (confirmed)**
- Plugin: Velocity Accelerator 3.2.1 by Pimofy Digital, in `wp-content/plugins/velocity-accelerator/`. It is a custom plugin that also contains the AWIVEST modules. Live setting "Defer JavaScript" is On. Settings were read only; nothing on live was changed.
- Code (`includes/class-velocity-optimizer.php`, `defer_scripts()`, `script_loader_tag` priority 10): it adds ` defer` to every script that has a `src`. Only the `jquery`, `jquery-core` and `jquery-migrate` handles are skipped. It does not check for inline "after" code, and there is no filter for it.
- The settings page has no exclusion field for defer, delay or combine. The only exclusion field is "Keep these stylesheets render-blocking", which is for CSS and is empty.
- Test (live HTML rewritten in a test browser only): removing `defer` from `wp-hooks-js` and `wp-i18n-js` gives 0 page errors on both pages. The locale data is then set (`text direction\u0004ltr`), and the tabs and Elementor Pro still work.
- So excluding those two handles fixes the error without the 1.4.0 DOMContentLoaded wrapper. There are two ways to do it:
  - add `'wp-hooks', 'wp-i18n'` to the skip list in Velocity's `defer_scripts()`, or
  - add a `script_loader_tag` filter at priority 11 that removes ` defer` for those two handles.
- Not done: this is the owner's decision.

**Font Awesome: only the 6 KB subsets now load (legacy-pages 1.6.1)**
- Root cause (confirmed from Velocity's code): `Velocity_Assets::combine_css()` runs at `wp_enqueue_scripts` priority `PHP_INT_MAX`. It reads each handle's registered `->src`, so it combined Konsal's original `fontawesome.min.css` (full faces) into `cache/velocity/assets/css-*.css`. The handle still printed separately because other styles depend on it, so 1.6.0's `style_loader_src` swap only changed that separate link. Velocity's "Safe CSS mode" leaves URLs containing `fontawesome` render-blocking.
- 1.6.1: inside our output buffer, which runs after Velocity's optimiser and before Velocity writes its page cache, the copy's `<link>` moves to directly after Velocity's combined stylesheet (and its `<noscript>`), still in `<head>`. Later `@font-face` rules win, so the full faces are never used.
- Wealth Summit 25 uses no icons outside the 18 (computed-style audit of all elements and `::before`/`::after`, after scrolling and tab hover). In the earlier test where the copy link was at the end of `<body>`, Wealth Summit 25 still fetched the full fonts because of a load-order race, not a missing icon.
- Verified on staging after deploy (headless Chrome, desktop 1366 and mobile 390, both pages): only `uploads/awivest-opt/fa/` fonts load, 2,112 + 2,120 + 1,808 = 6,040 bytes. Live loads 388,560 + 354,424 + 301,680 = 1,044,664 bytes. Saving: 1,038,624 bytes per first view.
- Backup: `mu-plugins/awivest-legacy-pages.php.bak-1.6.0`.

**Wealth Summit 25 pixel differences: cause found and fixed on staging**
- Live vs live baseline, 3 captures: mobile 0 and 0 differing pixels. Desktop 0 in one pair and 21,643 in the other, all inside the partner logo carousel band (y 4814-4858), which autoplays. So the carousel is normal capture noise on desktop. Nothing else differs.
- Cause: staging had the Elementor experiment `elementor_experiment-e_font_icon_svg` = `active`, while live has `inactive`. So the carousel arrows rendered as inline SVG on staging (`e-font-icon-svg e-eicon-chevron-*`) and as the eicons font on live (`<i class="eicon-chevron-*">`). The arrows' anti-aliasing differed: 29-37 pixels on mobile and 1 pixel on desktop.
- Fix (staging database only, phpMyAdmin): option set to `inactive` (1 row). `DELETE FROM wp_postmeta WHERE meta_key='_elementor_element_cache'` removed 0 rows. Live was only read with a SELECT.
- After fix + 1.6.1, staging vs live: Conferences desktop 0 / mobile 0; Wealth Summit 25 desktop 0 / mobile 0. Page heights are equal (9,689 / 22,133 / 5,314 / 10,409). Staging has no page errors.

**Left open on staging (the browser tool hit its monthly quota mid-run)**
- `~/awivest-staging/velo-src-8f3k2q.zip` (Velocity source, 95.7 KB) is still in the staging web root and is publicly downloadable. Delete it.
- The Velocity cache folder was not emptied by hand. The pages already serve 1.6.1 output (checked in the HTML), so this is housekeeping only.
- The 1.6.1 header was not opened in File Manager. The served HTML shows the 1.6.1 behaviour, and the upload size was 20.70 KB (21,197 bytes).

**Go-live implications**
- Live needs `fontawesome.min.css` in `uploads/awivest-opt/fa/` plus the three subset fonts, and legacy-pages 1.6.1. The release zip and go-live plan still list 1.4.0, so rebuild them.
- Live's `e_font_icon_svg` is already `inactive`; leave it.

## legacy-pages 1.6.2 built; release rebuilt for 1.6.1 (2026-12-06, 10:30 EAT)

**legacy-pages 1.6.2: in the repo, NOT on staging yet**
- Adds `awivest_legacy_undefer_core_i18n()` on `script_loader_tag` at priority 11 (Velocity's defer runs at 10). It removes `defer` from `wp-hooks` and `wp-i18n`, on the two legacy pages only.
- The handle list can be changed with the filter `awivest_legacy_no_defer_handles`.
- Removes the 1.4.0 DOMContentLoaded wrapper (`awivest_legacy_fix_i18n` / `awivestI18nAfter`).
- Velocity's code is unchanged.

**Simulation results (staging HTML rewritten to match 1.6.2's output, in headless Chrome)**
- Conferences and Wealth Summit 25, desktop 1366 and mobile 390:
  - 0 page errors.
  - Locale data set (`text direction`).
  - Elementor Pro initialised.
  - Neither script carries `defer`.
- Staging vs live screenshots: 0 / 0 / 0 / 0 differing pixels.
- Live, for comparison: still `wp is not defined` on all four views.

**Deploy is blocked**
- The browser tool has reached its quota (150 calls per rolling 30 days), so nothing was uploaded.
- Steps once the browser is available, or for the owner by hand in cPanel:
  1. Copy `mu-plugins/awivest-legacy-pages.php` to `.bak-1.6.1`.
  2. Upload 1.6.2 (in the Library as `awivest-legacy-pages-1.6.2.php`).
  3. Delete `~/awivest-staging/velo-src-8f3k2q.zip`.
  4. Empty `wp-content/cache/velocity/`.
  5. Rerun `/home/user/q/v161.py`-style verification.

**Owner document**
- "wp is not defined on Conferences and Wealth Summit 25": https://www.town.com/content/document/nx7fcpdgt9we6f1qxeekhg62sh8kjd7z
- Recommendation: option B, our priority-11 filter. Also ask Pimofy Digital to stop deferring scripts that have inline "after" code.

**Release package rebuilt: `awivest-release-2026-12-r2.zip`** (Library; SHA-256 `f6babc81e9ca233b2ece009149da5ab2f22399749a29e79a22c885449054a1a0`)
- Contents:
  - child 1.5.1
  - speed 1.1.0
  - **legacy-pages 1.6.1** (21,197 B)
  - `awivest-opt-images.zip`
  - **new `awivest-opt-fa.zip`**: `awivest-opt/fa/` with `fontawesome.min.css` 457,165 B and the 2,112 / 2,120 / 1,808 B subset fonts
  - `htaccess-performance.conf`
  - README and SHA256SUMS (copies in `docs/release/`)
- The older `awivest-release-2026-12.zip` is superseded.

**Go-live plan document updated**
- Ships 1.6.1 and the `fa/` files.
- Upload order: uploads before mu-plugins.
- New icon-font check.
- Live `elementor_experiment-e_font_icon_svg` is already `inactive`: no change needed.

**Repo state**
- The repo's `awivest-legacy-pages.php` is now 1.6.2.
- To ship 1.6.1 exactly, use the release zip, or the Library file `awivest-legacy-pages-1.6.1.php`.

## legacy-pages 1.6.2 deployed to staging and verified; release r3 (2026-12-06, 11:00 EAT)

**Deploy (done by the owner in cPanel File Manager)**
- `~/awivest-staging/wp-content/mu-plugins/awivest-legacy-pages.php` replaced with 1.6.2; old file kept as `awivest-legacy-pages.php.bak-1.6.1`.
- `~/awivest-staging/velo-src-8f3k2q.zip` deleted (now 404).
- `wp-content/cache/velocity/` emptied (folder kept; listing returns 403).

**Verification on the real staging site (headless Chromium in the Town sandbox, cache-busting query string)**
- Conferences and Wealth Summit 25, desktop 1366 and mobile 390, all HTTP 200.
- Staging: **0 page errors, 0 console errors** on all four views. `wp-hooks` and `wp-i18n` carry no `defer`; `wp.i18n` present, `isRTL()` false; Elementor Pro initialised. Only the subset Font Awesome fonts load (2,112 / 2,120 / 1,808 B).
- Live (unchanged, for comparison): still `wp is not defined` on all four views, `defer` on both scripts, full FA fonts (~1,045 KB), plus two Elementor google-fonts CSS files refused (served as text/html).
- Staging vs live full-page screenshots: same page heights (9663 / 22124 / 5314 / 10409 px). No visible differences. Pixel compare is not strictly 0: 66,700-140,000 pixels differ by at most 5-8 of 255 (anti-aliasing / image re-encoding; staging serves the original PNG thumbnails, live serves WebP). Conferences desktop has 1 pixel over 24.
- The first Wealth Summit 25 desktop capture showed the agenda speaker thumbnails missing on staging. Cause: lazy-loaded images not yet loaded at capture time. After a scroll-through capture they load on staging (`Dr-Agnes.png`, `Monicah-Mwaniki.png`, `frank.png`, `favicon.jpg`) and the band matches live (max difference 8 of 255).

**Security finding (staging)**
- `http://staging.awivest.com/wp-content/mu-plugins/awivest-legacy-pages.php.bak-1.6.1` returns 200 with the PHP source, because `.bak-1.6.1` is not executed as PHP. Move the backup outside `public_html`/`awivest-staging` (for example `~/backups/`). Do not rename it to `.php` inside `mu-plugins/`: WordPress would load it as a second mu-plugin. Use the same rule on live: never leave `.bak` copies in web-served folders.

**Release package r3: `awivest-release-2026-12-r3.zip`** (Library; supersedes r2)
- Ships **legacy-pages 1.6.2** (21,713 B) instead of 1.6.1.
- Rebuilt from `prototype-rebuild`: child 1.5.1 (85 files), speed 1.1.0, `awivest-opt-images.zip` (6 WebP), `awivest-opt-fa.zip` (4 files), `htaccess-performance.conf`.
- `awivest-speed.php` and `htaccess-performance.conf` are byte-identical to r2 (same SHA-256). The three inner zips were re-zipped from the repo with fixed timestamps, so their hashes differ from r2.
- README and SHA256SUMS copies in `docs/release/`.

## Child 1.6.0: Conferences and Wealth Summit 25 rebuilt as child templates (2026-12-06, 11:30 EAT)

**Owner decision (6 Dec):** the two event pages must use the same header and footer as the homepage, and Conferences must be redesigned to look fully professional. This replaces the earlier "keep the Konsal look" decision.

**Changes (committed, NOT yet on staging)**
- New `page-conferences.php` and `page-wealth-summit-25.php` (WordPress picks them by page slug). Sections: dark event hero with keynote photo, sticky in-page menu, stats band, about block with four highlights, speaker grid (20 / 9 speakers, photos from the Media Library), collapsible programme by session (and by day for the summit), sponsorship packages plus 2019 payment details marked historical (Conferences only), sponsors and strategic partners, CTA band.
- New `assets/css/events.css` (handle `awivest-child-events`), loaded on those two pages only. Builds on the event-* classes already in prototype.css.
- `inc/prototype.php`: `awivest_child_upload()`, `awivest_child_is_event_page()`, events stylesheet; the two keys count as prototype pages (parent stylesheet dropped).
- `inc/performance.php`: the two keys get the asset allowlist; no critical CSS on them (stylesheets load normally, so the dark hero never flashes).
- `functions.php` / `style.css`: 1.6.0.
- `mu-plugins/awivest-legacy-pages.php` 1.7.0: default page list is now empty, so neither page is switched to Konsal. Roll back with `define( 'AWIVEST_LEGACY_PAGE_SLUGS', 'conferences,wealth-summit-25' );` in wp-config.php.
- Content clean-up: Konsal placeholder text ("Konsal community") removed; typos fixed (Main Satge, Dinning Hall, Manin Stage, Growt); 2019 schedule speaker titles aligned with the speaker list; "Buy ticket" buttons removed from the 2019 packages (past event); summit Q&A shown as 3:30-4:00 PM (source said 3:30-4:40, overlapping the 4:00 closing) and gala entertainment as 9:00-10:00 PM (source 8:00-10:00).

**Verification so far:** rendered in headless Chromium by injecting the templates into staging's real header, footer and CSS (sandbox has no PHP): 0 page errors, 0 broken images, desktop 1366 and mobile 390. PHP syntax not linted (no PHP in the sandbox): run `php -l` on the changed files or check staging right after upload.

**Deploy to staging:** `awivest-staging-update-child-1.6.0.zip` (Library). Upload into `~/awivest-staging/wp-content/` keeping folder structure; back up `mu-plugins/awivest-legacy-pages.php` OUTSIDE the web root first; empty `wp-content/cache/velocity/`.

## Next steps

1. Deploy check: confirm staging has child 1.2.0, `mu-plugins/awivest-legacy-pages.php` and staging
   guard 1.1.0, then run the visual QA on all nine pages (Home, About, Investments, Events, Gallery,
   Contact, Investor Portal, Conferences, Wealth Summit 25), including investment filters, menus
   (desktop dropdown and mobile), contact form, portal login/register.
2. Compare Conferences and Wealth Summit 25 on staging against live side by side.
3. Run `bash scripts/check.sh` on a machine with PHP 8.1+ (not run on 2026-12-02: no PHP available).
4. Owner review of staging, then merge `prototype-rebuild` to `main` and plan the live switch
   (copy the legacy-pages mu-plugin to live **before** activating AWIVEST Child; never copy the staging guard).
5. Get a trusted certificate for staging.awivest.com (GoDaddy), then delete block 5 of the staging guard.
6. Gallery: replace cropped preview images with full-resolution originals; add 2018 photos if found.
7. Open items 0 to 8 in AGENTS.md still apply.
