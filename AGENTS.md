# AGENTS.md: start here (for the next AI agent or developer)

Read this file first, then `ARCHITECTURE-ESSENTIALS.md` and `SECURITY-AUDIT.md`. When you finish, add a line to the log at the bottom.

## The project

- **Live:** https://awivest.com (WordPress 7.1.5, PHP 8.2, cPanel behind Sucuri WAF).
- **Owner:** AWIVEST, African Women Investors (Nairobi, Karen Plains Arcade).
- **Code:** this repo. It contains our theme, child theme and three custom plugins. It holds no premium code and no secrets.

## Standing rules

1. **Never remove existing functionality.** The Investor Portal, calculators, shop, events and forms must keep working. Add an off-switch filter instead of deleting a feature.
2. **No secrets in code.** Use `AWIVEST_Config::get()` in the portal and `wp-config.php` constants or env vars on the server.
3. **Escape late, sanitise early, prepare SQL.** Use `esc_html`, `esc_attr`, `esc_url`, `wp_kses_post` for output, `sanitize_*` and `absint` for input, and `$wpdb->prepare()` for any query with a variable.
4. **Nonce and capability on every state change.** Use `wp_verify_nonce` or `check_admin_referer`, plus `current_user_can`.
5. **Keep the theme light.** No jQuery dependency, no web fonts, no icon fonts and no sliders in the theme. New CSS goes in the child theme. Load page-specific assets only on those pages.
6. **Releases:** bump the version in the file header and constant, run `bash scripts/check.sh`, commit to `main`, deploy and log it below.
7. **Do not commit** Konsal, Elementor Pro, WPForms add-ons or anything under `uploads/`. The `.gitignore` enforces this.

## Where things are

See the table in `ARCHITECTURE-ESSENTIALS.md`.

## Open items (owner decisions and next steps)

0. **Sucuri / GoDaddy Website Security:** (a) turn on "HTTPS only" protocol redirection (plain http://awivest.com still returns 200 at the edge); (b) whitelist POST to `/wp-json/awivest/v1/mpesa-callback` and `/wp-json/awivest/v1/pandadoc-webhook` (the WAF returned 403 Access Denied to test POSTs, which may also block Safaricom and PandaDoc); (c) issue a trusted certificate for staging.awivest.com.

1. **Make this GitHub repo private.** It contains the Investor Portal source, which handles investor PII and payments. Public code is not itself a vulnerability, but it makes targeted attacks easier.
2. **Set the PandaDoc webhook shared key** in Portal Settings and in PandaDoc. Unsigned webhooks are rejected from 2.12.0.
3. **Update the M-Pesa callback URL** in Daraja. It now includes a secret `token` (shown in Portal Settings).
4. **Theme switch on staging**, then production. Rebuild the sections that use Konsal widgets (see `ARCHITECTURE.md`).
5. **Content clean-up:** the live home page still shows Konsal demo text ("SOLUTION FOR KONSAL", placeholder FAQ, "105 Awards", "75k Konsal Complete"). Replace or remove it.
6. **Plugin diet:** see `SECURITY-AUDIT.md` section 4 (One Click Demo Import, Duplicate Page, Redux, WPCode, quick-view and wishlist, the two form plugins).
7. **Rotate WordPress salts and admin passwords** after deployment. Turn on two-factor login for admins.
8. Run PageSpeed after the switch and record the scores in `PRD.md`.

## Current state and next steps

See `docs/HANDOFF.md` for exactly where the prototype rebuild stands, what is deployed where, and what to do next. Update it at the end of every session.

## Log

- 2026-12-06 (10:30 EAT)
  - **legacy-pages 1.6.2 built, not on staging yet.** It removes `defer` from wp-hooks/wp-i18n with a `script_loader_tag` filter at priority 11, and the 1.4.0 i18n wrapper is gone.
    - Staging upload is blocked: the agent's browser quota is used up.
    - Simulated 1.6.2 output on staging: 0 page errors, and 0 differing pixels vs live on all four views.
  - **Owner document** on the error and the two fix options was written.
  - **Release rebuilt** as `awivest-release-2026-12-r2.zip`: legacy-pages 1.6.1 plus `awivest-opt-fa.zip`. `docs/release/` is updated to match.
  - **Go-live plan document updated** to the new release.
  - **Live untouched.** Velocity's code is unchanged.
  - Details are in HANDOFF.

- 2026-12-04 (03:00 EAT), STAGING only.
  - **`wp is not defined` cause confirmed** (read-only on live): Velocity Accelerator 3.2.1 `defer_scripts()` adds `defer` to every script except jQuery. It has no exclusion setting. Removing defer from wp-hooks/wp-i18n fixes the error (tested in a browser only).
  - **legacy-pages 1.6.1**: the Font Awesome copy `<link>` is moved after Velocity's combined CSS. Only the 6 KB subset fonts load now; before, the full 1,045 KB fonts loaded.
  - **Staging database**: `elementor_experiment-e_font_icon_svg` changed active -> inactive, to match live. This caused the Wealth Summit 25 carousel-arrow pixel differences.
  - **Staging vs live screenshots**: 0 differing pixels on all four views (Conferences and Wealth Summit 25, desktop and mobile).
  - **Still to do**: delete `~/awivest-staging/velo-src-8f3k2q.zip` (Velocity source, publicly downloadable) and empty the Velocity cache. The agent's browser quota ran out.
  - Details are in HANDOFF.

- 2026-12-02 (17:00 EAT): STAGING: child **1.5.1** (Contact critical CSS incl. WPForms, desktop CLS 0.027 -> 0) and legacy-pages **1.4.0** (unused Woo/QuickView/thickbox/editor assets removed on Conferences/Wealth Summit 25, `wp is not defined` fixed, WebP thumbnails/footer bg in uploads/awivest-opt/, hero preload). Konsal mobile LCP 7.0-7.6 s -> 4.0 s; weight 2.8 MB -> 2.0 MB. Release package built (docs/release). Live untouched; go-live waits for the owner's time slot. NOTE: the sandbox copy of awivest-speed.php was stale (1.0.0); the 1.1.0 file in the repo is the one to ship.

- 2026-12-02 (14:30 EAT): STAGING: child **1.5.0** (critical CSS inline + async CSS, Speculation Rules, 640/1100 srcset/image-set, minified CSS; build with `scripts/build-assets.py`), legacy-pages **1.3.0** (Elementor CSS self-heal + no-cache: fixes Conferences/Wealth Summit 25 header/footer/banners), staging `.htaccess` cache/compression block with HTML at 0 s. A 10-minute 500 on Home/About/Events (escaped quotes from the srcset edit) was hot-fixed. Numbers and details are in HANDOFF. The live go-live plan is a Town document; nothing is deployed to live.

- 2026-12-02 (13:50 EAT): Deployed child 1.4.0 then **1.4.1**, `awivest-speed.php` 1.1.0 and `awivest-legacy-pages.php` 1.2.0 to STAGING (agent, cPanel). 1.4.1 = owner's hero/top-bar media queries, larger phone/email with SVG icons. Verified: 0 console errors on all 7 prototype pages (desktop + mobile), Konsal pages now include header/footer/colours. Details in `docs/HANDOFF.md` "Deployed and verified on staging".

- 2026-12-02 (13:25 EAT): "Inner pages empty" report was the owner's browser showing cached 1.3.1 HTML (pages were sent with a 2-day `max-age`); the server and a headless render both show full pages. Child **1.4.0**: speed allowlist trimmer (`inc/performance.php`), hero preload, lazy-loading, three photos compressed by about half, HTML no-cache headers, section failsafe, mobile top bar, WPForms and portal styled like the prototype. New `mu-plugins/awivest-speed.php` 1.0.0 strips stray Velocity preloads. Rendered comparison vs the prototype, before/after numbers and the cross-repo technique table are in `docs/HANDOFF.md`. QA method now: headless Chromium in the agent sandbox (libs extracted to ~/libs without root). Not yet deployed.

- 2026-12-01: Initial repo. Added the AWIVEST parent theme 1.0.0, AWIVEST Child 1.0.0 and AWIVEST Core 1.0.0. Hardened Investor Portal 2.11.7 to 2.12.0 and Calculator 1.3.0 to 1.3.1 (see `SECURITY-AUDIT.md`). Server snippets and the check script added. Nothing deployed to production yet.
- 2026-12-01 (afternoon): Full cPanel backup `12.1.2026_03-23-18` (2.55 GB, home dir). Deployed to LIVE: AWIVEST Core 1.0.1 (HSTS includeSubDomains removed on server = 1.0.2 code), Investor Portal 2.12.0, Calculator 1.3.1, `.htaccess` block (headers, X-Forwarded-Proto HTTPS rule, deflate, expires), `uploads/.htaccess` PHP block, wp-config constants. Verified home, portal login page, calculator (100,000 at 10% for 1 year = 110,000), wp-login. Staging created: https://staging.awivest.com (folder `~/awivest-staging`, DB `awiveststaging2026`, staging guard mu-plugin from `docs/staging/`), AWIVEST Child set active in the staging DB. Blocked: staging has a self-signed certificate (needs AutoSSL/GoDaddy SSL). Konsal inventory: 19 pages, 7 footers, 7 headers, 10 tab-builder templates use Konsal widgets.
- 2026-12-01 (evening): AWIVEST Child 1.0.0 to 1.1.0 on branch `prototype-rebuild` (not merged, not deployed). Ported the approved single-file prototype (v4) into the child theme: `assets/css/prototype.css` (verbatim, image URLs fixed, `.page` scoped to `section.page`), `assets/js/prototype.js` (SPA switching removed, real links, filters/menus/lightbox/search kept, deferred), 54 images in `assets/img/` (WebP, ~0.78 MB), new `header.php`/`footer.php` (always shown, Elementor header/footer locations off by default via `awivest_child_use_elementor_header`/`_footer` filters), and slug templates `front-page.php`, `page-about-us.php`, `page-investments.php`, `page-events.php`, `page-gallery.php`, `page-contact-us.php` (WPForms 3358), `page-investor-portal.php` (the_content, so the real portal renders). Parent stylesheet is dequeued on the six marketing templates only. No web fonts (system-ui). Deploy needs a new page with slug `events`. Conferences and Wealth Summit 25 keep their existing content.
- 2026-12-02: Diagnosed staging (details in `docs/HANDOFF.md`): unstyled pages came from CSP `upgrade-insecure-requests` pushing assets to the HTTPS vhost, which serves GoDaddy "Coming Soon"; broken Conferences / Wealth Summit 25 came from konsal-core widgets not rendering without the Konsal theme. Added `wp-content/mu-plugins/awivest-legacy-pages.php` 1.0.0 (those two pages render with Konsal, header `X-AWIVEST-Legacy-Theme`), staging guard 1.1.0 (staging only: no upgrade-insecure-requests, no HSTS, no HTTPS redirect), AWIVEST Child 1.2.0 (gallery note removed, empty 2018 block hidden behind `awivest_child_gallery_show_2018`, real social links via `awivest_child_social_url()`). `scripts/check.sh` not run (no PHP in the agent sandbox). Branch `prototype-rebuild` only; live untouched.
- 2026-12-02 (midday): Deployed child 1.2.0, legacy-pages mu-plugin and staging guard 1.1.0 to STAGING only (old child kept as `awivest-child-backup-20261202`; staging `.htaccess` HSTS removed and staging exempted from the HTTPS redirect). Curl checks pass (see `docs/HANDOFF.md`), and the Konsal switch works, but Conferences / Wealth Summit 25 still render "Your Name" image-boxes and no konsal widgets on staging. This is a staging data or plugin difference (Konsal Core inactive, or the pages' `_elementor_data` differs from live), not a theme problem. Browser visual QA is still blocked by the staging certificate.
- 2026-12-02 (afternoon): Checked awi prompt.docx against the branch (table in `docs/HANDOFF.md`). AWIVEST Child 1.3.0: About purpose now reads "Invest, Create Value, Build an Enduring Legacy."; a new flat Alternative Assets icon replaces the photo; `child.css` adds hero spacing without the eyebrow and stops mobile investment cards from clipping or overflowing. The home eyebrow removal, headline, intro, Alternative Assets card and filter were already in place. Staging DB: copied `_elementor_data` for 2447, 3487, 2484, 2689, 2735, 5040 and 5041 from live (it was already identical) and cleared the staging Elementor CSS and element cache. Found that the stored data for 2447/3487 has no Konsal widgets ("Your Name" image-boxes) while live HTML shows them, so live is probably serving cached HTML from 2026-12-01 18:41. **Do not purge the live page cache**; that HTML is saved in `docs/reference/live-cache-2026-12-01/`. Konsal Core active state on staging is unconfirmed (it was in active_plugins at one check and missing at the next).
- 2026-12-02 (12:36 EAT): 1.3.0 deploy to staging is BLOCKED (agent browser tool hit its 30-day call limit). Staging still runs child 1.2.0. Manual steps are in `docs/HANDOFF.md` under "Deploy status".
- 2026-12-02 (12:40 EAT): Correction: live renders Konsal widgets fresh even when Velocity and Sucuri are bypassed, so the "stale live cache" theory and the "do not purge" warning are withdrawn. Staging's data did differ from live before the copy; it now holds live's data. The remaining staging cause is Konsal Core not running there. Legacy-pages mu-plugin 1.1.0 forces Konsal Core on for the two legacy pages. Child 1.3.1 uses the owner's social links and adds X to the top bar. Prototype preview (https://awivest.com/preview-d973dd74/) compared: CSS identical, and Home/About/Investments/Events text identical word for word. NOT deployed: the browser tool limit is still reached; deploy 1.3.1 plus mu-plugin 1.1.0 by hand (steps in HANDOFF).
- 2026-12-02 (13:00 EAT): The owner deployed child 1.3.1 and legacy-pages 1.1.0 by hand and cleared the Elementor CSS and cache. All nine staging pages pass the curl checks (table in HANDOFF). Konsal page widgets on Conferences/Wealth Summit 25 now match live. The Konsal header (2484), footer (2735) and Redux dynamic CSS are still missing, most likely because Redux Framework does not run. Legacy-pages **1.2.0** also forces Redux Framework on for those two pages; upload is pending.
- 2026-12-02 (13:10 EAT): The inner pages were blank in browsers because `section.page{display:none}` hid every template section without `.active`. Child **1.3.2** adds `active` to About, Contact, Events, Gallery, Investments and Investor Portal; deploy is pending (manual upload). Recorded a speed baseline and plan in HANDOFF (54-77 stylesheet tags per page; plugin assets loading on prototype pages).
