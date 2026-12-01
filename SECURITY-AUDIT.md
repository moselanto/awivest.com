# Security audit: awivest.com

**Date:** 1 Dec 2026 · **Scope:** custom code (AWIVEST Investor Portal 2.11.7, AWIVEST Investment Tools 1.3.0), the live HTTP surface, the plugin inventory, and the new theme and Core plugin. **Method:** manual code review of every request handler, REST route, SQL call, upload path and output path, plus automated greps (`scripts/check.sh`). **Result:** 2 critical, 3 high, 4 medium and 4 low findings in custom code, all fixed in Portal 2.12.0, Calculator 1.3.1 and AWIVEST Core 1.0.0. Owner actions are listed in section 5.

## 1. Findings and fixes (custom code)

| # | Severity | Finding | Risk | Fix (file) |
|---|---|---|---|---|
| 1 | **Critical** | M-Pesa callback `/awivest/v1/mpesa-callback` was public with no authentication. | Anyone who learns a `CheckoutRequestID` can mark an unpaid contribution as **paid** and trigger a receipt email. | The callback URL now carries a 40-character random token, checked with `hash_equals`. A wrong token returns 403 and is written to the audit log. The update is idempotent: only `pending` transactions can change state. (`class-awivest-mpesa.php`, `class-awivest-config.php`) |
| 2 | **Critical** | PandaDoc webhook accepted any request when no secret was set, and compared the secret with `!==`, which is not constant-time. | Forged `document.completed` events mark agreements and onboarding consents as **signed**. | Fails closed: with no key, every call is rejected. Verifies PandaDoc's HMAC-SHA256 `signature` of the raw body, or the legacy `?secret=`, with `hash_equals`. Rejections are logged. (`class-awivest-pandadoc.php`) |
| 3 | High | No rate limit on the portal login form. | Password brute force and credential stuffing against member accounts. | 5 failures per IP+account and 20 per IP in 15 minutes, logged as `login_throttled`; the counter resets on success. AWIVEST Core adds the same protection to `wp-login.php`. (`class-awivest-auth.php`, `awivest-core/includes/auth.php`) |
| 4 | High | Client IP taken from `REMOTE_ADDR`, which is always a Sucuri edge address behind the WAF. | Sign-up throttles were global: one attacker could lock out everyone. Audit-log IPs were useless. | `AWIVEST_Config::client_ip()` trusts `X-Sucuri-ClientIP` / `CF-Connecting-IP` / `X-Forwarded-For` **only** when `REMOTE_ADDR` is inside the published Sucuri or Cloudflare ranges, so it can't be spoofed. Used by the throttle, the audit log and flash messages. |
| 5 | High | KYC upload type check could be bypassed. A `.docx` passed even when its content check failed, and there was a `rename()` fallback for non-uploaded files. | A disguised script or polyglot file stored as a KYC document. (Storage is deny-all, so this is defence in depth.) | Magic-byte check per type (PDF, JPEG, PNG, ZIP for DOCX). Rejects files containing `<?php` or `<script`. Requires `is_uploaded_file`. Removed the `rename()` fallback. Document type capped at 80 characters. 20 uploads per member per hour. (`class-awivest-kyc.php`) |
| 6 | Medium | CSV exports (investors, payments, dividends, MSI) wrote user text into cells as-is. | **CSV/formula injection:** a member named `=HYPERLINK(...)` runs a formula when an admin opens the export in Excel. | `AWIVEST_Config::csv_safe()` prefixes `= + - @ TAB CR` with `'`. (`class-awivest-reports.php`, `msi/class-msi-admin.php`) |
| 7 | Medium | Secrets (M-Pesa key, secret and passkey, PandaDoc API key, CAPTCHA secret) only lived in `wp_options` and were shown in clear `type="text"` fields. | Leaked through screenshots, shoulder-surfing or a DB dump. | Secrets are read from a **constant, then env var, then option** (`AWIVEST_Config::get`). Settings fields are now `type="password"`. `docs/server/wp-config-security.php` documents the constants. |
| 8 | Medium | Password minimum was 8 characters. | Weak member and admin passwords. | 12 characters minimum (NIST 800-63B length-first) in the portal, wp-admin, password reset and WooCommerce. Hashing stays with WordPress core (bcrypt from WP 6.8, phpass hashes upgraded on login). |
| 9 | Medium | Secure download responses had no content-sniffing or sandbox headers for inline PDF and image views. | Stored XSS through a crafted file opened inline. | `X-Content-Type-Options: nosniff`, `Content-Security-Policy: default-src 'none'; sandbox` and `Referrer-Policy: no-referrer` on every download. `disp` is sanitised. (`class-awivest-documents.php`) |
| 10 | Low | Calculator `postMessage(..., "*")`. | Height and scroll messages could be read by any parent frame. | Target origin is now `location.origin`. The full-screen app sends CSP, XFO, nosniff and Referrer-Policy headers. (`awivest-calculator`) |
| 11 | Low | CAPTCHA verification fails open when the provider is unreachable. | Bots get through during an outage. | Kept, because it stops a provider outage from blocking real sign-ups. Honeypot, signed timestamp and the per-IP throttle (now with the real IP) still apply. |
| 12 | Low | 14-day WordPress sessions; other sessions survive a password change. | Session hijacking window. | 8 h for editors and admins, 12 h for others, 7 d only with "remember me". All other sessions are destroyed on password change or reset. `Cache-Control: no-store` on logged-in pages. (`awivest-core/includes/auth.php`, `headers.php`) |
| 13 | Low | User enumeration through `?author=N`, `/wp-json/wp/v2/users` and oEmbed. XML-RPC enabled. | Username discovery for brute force; amplified login attempts. | Blocked for guests. XML-RPC off. Generic login errors. (`awivest-core/includes/hardening.php`) |

### Verified as already safe (no change needed)
- **SQL injection:** every query that uses a variable goes through `$wpdb->prepare()`. Unprepared queries only join table-name constants and static `WHERE` literals. `$wpdb->insert` and `update` escape values.
- **CSRF:** every portal form checks `wp_verify_nonce`. Admin exports use `check_admin_referer` plus `current_user_can( 'manage_options' )`.
- **Broken access control / IDOR:** downloads check ownership by `investor_id`, or `visibility = all`, or an admin capability. Paths are confined with `realpath()` inside `uploads/awivest-secure/`, which has deny-all `.htaccess` and `index.php`.
- **Registration:** email verification code (hashed), password stored only as a WP hash in a 15-minute transient, honeypot plus signed timestamp.
- **Password reset:** uses core `get_password_reset_key` / `check_password_reset_key`. Responses are generic, so they don't reveal whether an account exists.

## 2. Platform controls added (AWIVEST Core 1.0.0)

| Requirement | Control |
|---|---|
| Rate limiting | wp-login and portal login lockouts; sign-up throttle; upload throttle |
| Input sanitisation | `sanitize_*`, `absint`, `esc_url_raw` on every input; Customizer settings have per-field sanitisers |
| Password hashing | WordPress core bcrypt; 12-character minimum; no custom crypto |
| Environment variables | `AWIVEST_*` constants or env vars for every secret; `.gitignore` blocks `wp-config.php` and `.env` |
| CORS | REST responses allow only the site's own origins with credentials |
| SQL/NoSQL injection | Prepared statements; `check.sh` fails on SQL built from request data |
| Session expiry | 8 to 12 h, 7 d with "remember me", sessions killed on password change |
| HTTPS everywhere | PHP 301 to HTTPS, HSTS for one year, `FORCE_SSL_ADMIN`, CSP `upgrade-insecure-requests` |
| Security headers | CSP baseline (`object-src 'none'`, `base-uri 'self'`, `frame-ancestors 'self'`, `form-action`), XFO, nosniff, Referrer-Policy, Permissions-Policy, COOP; `X-Powered-By` removed |
| Regular dependency updates | Section 6 routine |

## 3. Live HTTP surface (1 Dec 2026)

- Already present at Sucuri: `X-Frame-Options`, `X-Content-Type-Options`, CSP `upgrade-insecure-requests`. **Missing:** HSTS, Referrer-Policy and Permissions-Policy. AWIVEST Core and the `.htaccess` snippet add them.
- `server: Sucuri/Cloudproxy`. Make sure the origin firewall only accepts Sucuri IPs (Sucuri dashboard > "Protect your origin").

## 4. Plugin inventory and recommendations

| Plugin | Recommendation |
|---|---|
| One Click Demo Import | **Remove.** Demo importer; not needed in production. |
| Duplicate Page | Remove if unused. It has a history of access-control CVEs. |
| WPCode Lite | Review its snippets. Move any code into the child theme or Core, then remove. |
| Redux Framework, Konsal Core, CMB2 | Remove after the Konsal migration (CMB2 only if the portal doesn't use it). |
| Contact Form 7 and WPForms (+5 add-ons) | Two form systems. Standardise on one (WPForms is used for Google Sheets and Calendar). |
| WPC Smart Quick View and Wishlist | Remove unless the shop needs them. They load CSS and JS on every page. |
| LoginPress | Keep or drop. Core now provides the security part. |
| WP Mail SMTP (inactive) | **Activate and configure.** Without SMTP, verification codes and reset emails may land in spam or fail. |
| Velocity Accelerator + `advanced-cache.php` | Overlaps with Sucuri caching. Keep one page cache only, and never cache logged-in or portal pages. |
| Elementor 4.4.2 / Pro 3.32.3, WooCommerce 11.3.1 | Keep updated monthly. |
| Timeline Event History, Countdown Wpdevart, GTranslate, Advanced Editor Tools, Classic Widgets, User Registration & Membership | Confirm each is still used. Remove the ones that aren't, because every plugin adds attack surface. |

## 5. Owner actions (in order)

1. Make the GitHub repository **private**.
2. Set the PandaDoc webhook shared key (Portal Settings and PandaDoc). Copy the new M-Pesa callback URL into Daraja.
3. Move secrets into `wp-config.php` constants, then clear them from the Settings screen.
4. Rotate WordPress salts, admin passwords, the PandaDoc API key and the M-Pesa passkey. They have been stored in the database, which shows in plain text in the admin.
5. Turn on two-factor login for every administrator (Two Factor plugin or Sucuri).
6. Make sure the hosting backups are daily, kept off-site and restore-tested.

## 6. Dependency-update routine (monthly, first Tuesday)

1. Take a full backup in cPanel.
2. Update WordPress core, then plugins, then themes, on staging. Check the WPScan/Wordfence vulnerability feeds for anything installed.
3. Smoke-test: home, menu, portal login, KYC upload, a download, the calculator, a form, cart and checkout.
4. Repeat on production. Record the date and versions in `AGENTS.md`.
5. PHP: stay on a supported version (8.2 until Dec 2026 EOL; plan **8.3**).
