# Architecture essentials

The one-page version of [ARCHITECTURE.md](ARCHITECTURE.md).

## The stack

**WordPress** + **AWIVEST** (parent theme) + **AWIVEST Child** + **AWIVEST Core** (security and speed plugin) + **AWIVEST Investor Portal** + **AWIVEST Investment Tools**. Optional: Elementor and Elementor Pro (layouts), WooCommerce (event tickets and shop). Edge: Sucuri WAF/CDN.

## The one rule

**Presentation in the theme, behaviour and data in plugins.** Security, speed, the portal and the calculators keep working if the theme changes.

## Where things are

| I want to change... | Go to |
|---|---|
| Colours, spacing, buttons | `themes/awivest/assets/css/main.css` (`:root` tokens). Site tweaks go in `themes/awivest-child/assets/css/child.css` |
| Header / footer markup | `themes/awivest/header.php`, `footer.php`. An Elementor Pro Header/Footer template overrides them |
| Phone, email, address, header button, socials | WordPress: Appearance > Customize > AWIVEST contact & header |
| Menus | Appearance > Menus (Primary, Footer, Legal) |
| Mobile menu behaviour | `themes/awivest/assets/js/main.js` |
| Elementor integration | `themes/awivest/inc/elementor.php` |
| Portal assets only on portal pages | `themes/awivest-child/inc/portal.php` |
| Security headers / HTTPS | `plugins/awivest-core/includes/headers.php` |
| Login limits, sessions, passwords | `plugins/awivest-core/includes/auth.php` |
| XML-RPC, enumeration, CORS, uploads | `plugins/awivest-core/includes/hardening.php` |
| Speed (asset trimming, defer, emojis) | `plugins/awivest-core/includes/performance.php` |
| Portal secrets, client IP, rate limiter, CSV guard | `plugins/awivest-investor-portal/includes/class-awivest-config.php` |
| M-Pesa / PandaDoc webhooks | `class-awivest-mpesa.php`, `class-awivest-pandadoc.php` |
| KYC uploads and secure downloads | `class-awivest-kyc.php`, `class-awivest-documents.php` |

## How a webhook is trusted

- **M-Pesa:** Safaricom posts to `/wp-json/awivest/v1/mpesa-callback?token=...`. The token is compared in constant time, and only a `pending` transaction can change state.
- **PandaDoc:** posts carry `?signature=HMAC-SHA256(body, shared key)`. It is verified with `hash_equals`. A missing key means the call is rejected.

## Security in one breath

HTTPS + HSTS · security headers · nonces + capabilities · typed sanitisation · escaped output · prepared SQL · rate-limited logins, sign-ups and uploads · 8 to 12 h sessions · 12-character passwords (bcrypt via core) · no user enumeration · XML-RPC off · REST CORS own-origin · signed webhooks · uploads magic-byte checked and stored privately · secrets only in env or wp-config.

## Never do

- Put keys or passwords in code.
- Echo request data without escaping, or build SQL by joining request data.
- Load a plugin's CSS/JS on every page when only one page uses it.
- Add web fonts, icon fonts or jQuery to the theme.
- Commit premium code, uploads, database dumps or `wp-config.php`.
