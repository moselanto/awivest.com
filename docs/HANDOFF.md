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
