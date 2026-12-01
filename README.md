# awivest.com

Code for **African Women Investors (AWIVEST)**, https://awivest.com. This repo holds the WordPress theme, the child theme and the custom plugins. Premium and third-party code (Konsal, Elementor Pro, WPForms add-ons, WooCommerce extensions) is installed on the server and is **not** kept here.

## What's in the repo

| Path | What it is | Version |
|---|---|---|
| `wp-content/themes/awivest/` | **AWIVEST parent theme.** Light, accessible and security-first. It has its own header and footer, one ~10 KB stylesheet, one ~1 KB deferred script, no jQuery and no web fonts. It supports Elementor, Elementor Pro theme locations and WooCommerce. | 1.0.0 |
| `wp-content/themes/awivest-child/` | **AWIVEST Child.** Holds site-specific CSS and loads Investor Portal assets only on portal pages. | 1.0.0 |
| `wp-content/plugins/awivest-core/` | **AWIVEST Core.** Security headers, HTTPS, login rate limiting, session expiry, password policy, XML-RPC and user-enumeration lockdown, REST CORS and front-end speed trimming. It works with any theme. | 1.0.2 |
| `wp-content/plugins/awivest-investor-portal/` | **Investor Portal.** Registration, KYC, documents, e-signatures (PandaDoc), M-Pesa, dividends, welfare and the Member Success Index. Security-hardened in this release. | 2.12.0 |
| `wp-content/plugins/awivest-calculator/` | **Investment Tools.** `[awivest_calculator]`, `[awivest_fund_planner]`, `/awi-calculator/` and `/awi-fund-planner/`. | 1.3.1 |
| `docs/server/` | Snippets for `.htaccess` and `wp-config.php`: headers, caching, compression and secrets. | |
| `docs/staging/awivest-staging-guard.php` | Must-use plugin for staging only: blocks email, M-Pesa/PandaDoc/Google API calls and indexing. | |
| `scripts/check.sh` | Quality and security gate covering PHP syntax, hard-coded secrets, dangerous functions and unprepared SQL. | |

## Environment (checked 1 Dec 2026)

- WordPress 7.1.5, PHP 8.2.36, hosted on cPanel (GoDaddy, `p3plzcpnl505850`) behind the **Sucuri WAF/CDN**.
- Active theme today: **Konsal 1.0.0** (ThemeForest), with no child theme.
- 31 plugins are installed (30 active). The full list and recommendations are in `SECURITY-AUDIT.md`, section 4.

## Install and deploy

1. Run `PHP=php bash scripts/check.sh`. It must print "All checks passed".
2. Back up the site in cPanel: files and database.
3. Upload these folders to `~/public_html/wp-content/`: `plugins/awivest-core`, `plugins/awivest-investor-portal`, `plugins/awivest-calculator`, `themes/awivest` and `themes/awivest-child`.
4. Activate **AWIVEST Core** right away. It is safe with the current Konsal theme.
5. Add the lines from `docs/server/wp-config-security.php` to `wp-config.php`. Paste `docs/server/htaccess-security.conf` above `# BEGIN WordPress`.
6. Investor Portal settings:
   - Set a **PandaDoc webhook shared key** under Investor Portal > Settings and the same key in PandaDoc. Webhooks without a key are now rejected.
   - Copy the new **M-Pesa callback URL**, which now carries a secret token, into the Daraja app.
7. **Theme switch (staging first).** Clone the site to staging with cPanel/Softaculous, activate **AWIVEST Child** and check every page. Pages that use Konsal widgets (`konsal-core`) need those sections rebuilt with core Elementor widgets. See `ARCHITECTURE.md`, "Migration from Konsal".
8. Re-test PageSpeed (mobile and desktop) and record the scores in `PRD.md`.

## Configuration without code

- **Appearance > Customize > AWIVEST contact & header**: phone, email, address, header button and social links.
- **Appearance > Menus**: Primary, Footer and Legal locations.
- **Secrets**: use `wp-config.php` constants or environment variables (`AWIVEST_MPESA_*`, `AWIVEST_PANDADOC_*`, `AWIVEST_CAPTCHA_SECRET_KEY`). Secrets are never committed.

## Security summary

HTTPS everywhere with HSTS · security headers (CSP baseline, XFO, nosniff, Referrer and Permissions policies) · rate limiting on wp-login, portal login, sign-up and uploads · typed input sanitisation with escaped output · prepared SQL · bcrypt password hashing (WordPress core) with a 12-character minimum · 8 to 12 hour sessions, other sessions killed on password change · no user enumeration · XML-RPC off · REST CORS limited to its own origin · signed or tokenised webhooks · magic-byte-checked uploads stored outside public access · CSV formula-injection guard · secrets only in env or wp-config. Full details: [`SECURITY-AUDIT.md`](SECURITY-AUDIT.md).

## Performance summary

Today the home page loads **66 scripts and 91 stylesheets**, mostly Konsal, Elementor, WooCommerce and the quick-view and wishlist plugins. The new stack targets fewer than 15 requests of CSS and JS, a page under 1 MB and LCP under 2.5 s on mobile, for **90+ in PageSpeed on mobile and desktop**. The plan and the measurements are in `PRD.md` and `ARCHITECTURE.md`.

## Docs

[`AGENTS.md`](AGENTS.md) (start here) · [`ARCHITECTURE-ESSENTIALS.md`](ARCHITECTURE-ESSENTIALS.md) · [`ARCHITECTURE.md`](ARCHITECTURE.md) · [`PRD.md`](PRD.md) · [`SECURITY-AUDIT.md`](SECURITY-AUDIT.md)
