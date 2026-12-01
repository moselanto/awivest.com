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
| Header / footer markup (live design) | `themes/awivest-child/header.php`, `footer.php` (prototype top bar, nav, mobile menu, footer, mobile bottom nav). Parent `themes/awivest/header.php`/`footer.php` are only the fallback. Elementor header/footer locations are off unless the `awivest_child_use_elementor_header` / `_footer` filters return true |
| Prototype design CSS / JS | `themes/awivest-child/assets/css/prototype.css` (site-wide), `assets/js/prototype.js` (deferred, footer) |
| Prototype images | `themes/awivest-child/assets/img/` (referenced via `awivest_child_img()`) |
| Page links, current-page marking, prototype asset loading | `themes/awivest-child/inc/prototype.php` (`awivest_child_page_paths()`, `awivest_child_link()`) |
| Home page | `themes/awivest-child/front-page.php` (static front page, ID 36) |
| About / Investments / Events / Gallery | `themes/awivest-child/page-about-us.php`, `page-investments.php`, `page-events.php`, `page-gallery.php` |
| Contact page (WPForms 3358) | `themes/awivest-child/page-contact-us.php`; form styling in `assets/css/child.css` |
| Investor Portal page layout | `themes/awivest-child/page-investor-portal.php` (portal plugin output via `the_content()`) |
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
