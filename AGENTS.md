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

1. **Make this GitHub repo private.** It contains the Investor Portal source, which handles investor PII and payments. Public code is not itself a vulnerability, but it makes targeted attacks easier.
2. **Set the PandaDoc webhook shared key** in Portal Settings and in PandaDoc. Unsigned webhooks are rejected from 2.12.0.
3. **Update the M-Pesa callback URL** in Daraja. It now includes a secret `token` (shown in Portal Settings).
4. **Theme switch on staging**, then production. Rebuild the sections that use Konsal widgets (see `ARCHITECTURE.md`).
5. **Content clean-up:** the live home page still shows Konsal demo text ("SOLUTION FOR KONSAL", placeholder FAQ, "105 Awards", "75k Konsal Complete"). Replace or remove it.
6. **Plugin diet:** see `SECURITY-AUDIT.md` section 4 (One Click Demo Import, Duplicate Page, Redux, WPCode, quick-view and wishlist, the two form plugins).
7. **Rotate WordPress salts and admin passwords** after deployment. Turn on two-factor login for admins.
8. Run PageSpeed after the switch and record the scores in `PRD.md`.

## Log

- 2026-12-01: Initial repo. Added the AWIVEST parent theme 1.0.0, AWIVEST Child 1.0.0 and AWIVEST Core 1.0.0. Hardened Investor Portal 2.11.7 to 2.12.0 and Calculator 1.3.0 to 1.3.1 (see `SECURITY-AUDIT.md`). Server snippets and the check script added. Nothing deployed to production yet.
