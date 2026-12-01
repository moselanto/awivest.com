# Architecture

## 1. Context

AWIVEST pools capital from women of African descent and invests it in strategic sectors. The website does four jobs:

1. **Tell the story.** Home, About, Investments, Gallery and Contact.
2. **Run events.** Wealth Summit, Conferences, delegate packages through WooCommerce, and a countdown.
3. **Serve members.** The Investor Portal: sign-up with email verification, Investor ID, KYC uploads, onboarding consents, PandaDoc e-signing, documents, opportunities, M-Pesa contributions, dividends, welfare, reports and the Member Success Index.
4. **Help people plan.** The investment calculator and fund planner.

## 2. Runtime view

```
Visitor --HTTPS--> Sucuri WAF/CDN --> cPanel Apache + PHP 8.2 --> WordPress 7.1
                                                        |-- theme: awivest-child -> awivest
                                                        |-- awivest-core            (security + speed, every request)
                                                        |-- awivest-investor-portal (portal pages, REST webhooks)
                                                        |-- awivest-calculator      (shortcodes + /awi-calculator/)
                                                        |-- Elementor / Pro, WooCommerce, forms (third party)
Safaricom Daraja --POST /wp-json/awivest/v1/mpesa-callback?token=--> portal
PandaDoc         --POST /wp-json/awivest/v1/pandadoc-webhook?signature=--> portal
```

## 3. Theme design

- **Parent `awivest`** is a classic PHP theme with a small surface: `header.php`, `footer.php`, `index/page/single/404`, a card partial and a full-width template.
  - `inc/setup.php`: theme supports, menus, sidebars, assets (one CSS, one deferred JS, `filemtime` cache-busting).
  - `inc/template-tags.php`: escaped helpers (`awivest_contact()`, `awivest_brand()`, social links).
  - `inc/customizer.php`: contact, header button and social settings, each with its own sanitizer.
  - `inc/elementor.php`: Elementor Pro locations. Builder pages get a full-width wrapper and no duplicate title.
  - `inc/woocommerce.php`: theme support and a container wrapper.
- **Child `awivest-child`** holds site-specific CSS (`assets/css/child.css`, loaded only when it isn't empty) and `inc/portal.php`. That file dequeues the portal's 2 stylesheets and 1 script on pages without a portal shortcode.
- **Design tokens** are in `:root` in `main.css`: magenta `#b42c78` (the current brand colour), ink `#1d1b2f`, and a system font stack. A system font stack means zero font downloads, which is the largest single LCP win on mobile.

## 4. Plugins we own

### AWIVEST Core 1.0.0
| Module | Responsibility | Off-switch filter |
|---|---|---|
| `headers.php` | HTTPS redirect, HSTS, CSP baseline, XFO, nosniff, Referrer/Permissions policies; `no-store` for logged-in pages | `awivest_core_feature_force_https`, `_security_headers` |
| `auth.php` | Lockout after 5 failures per IP+user or 20 per IP in 15 min; generic errors; sessions of 8 h (editors/admins), 12 h (members), 7 d with "remember me"; 12-character minimum; other sessions destroyed on password change | `_login_rate_limit`, `_session_expiry`, `_password_policy` |
| `hardening.php` | XML-RPC off, `?author=` and `/wp/v2/users` blocked for guests, oEmbed author removed, REST CORS allow-list, no generator tag, `DISALLOW_FILE_EDIT`, application passwords for admins only, no SVG or executables in uploads for non-admins | `_disable_xmlrpc`, `_block_user_enumeration`, `_rest_cors`, `_disallow_file_edit` |
| `performance.php` | Emojis and embeds off; WooCommerce, quick-view, wishlist, CF7 and WPForms assets only where used; block CSS off on Elementor-only pages; scripts deferred (jQuery excluded); heartbeat off for guests; async image decoding; revisions capped | `_disable_emojis`, `_disable_embeds`, `_trim_assets`, `_defer_scripts` |

### AWIVEST Investor Portal 2.12.0
Classes live in `includes/`; each is a singleton booted on `plugins_loaded`. Data is in custom tables (`AWIVEST_DB::*()`). Private files are in `uploads/awivest-secure/`, which has deny-all `.htaccess`, and are served only through the nonce- and ownership-checked `?awivest_download=` handler. New in 2.12.0: `AWIVEST_Config` (secrets, proxy-aware IP, rate limiter, CSV guard, password length). See `SECURITY-AUDIT.md`.

### AWIVEST Investment Tools 1.3.1
Static HTML apps in `app/`, embedded by iframe shortcode or served full-screen with a strict CSP. `postMessage` is restricted to the site's own origin.

## 5. Migration from Konsal (planned, staging first)

Konsal adds a large CSS/JS bundle and a Redux options panel. `konsal-core` provides about 40 Elementor widgets (banners, service lists, team, testimonials, header and footer builders).

1. **Inventory.** On staging, search `_elementor_data` for `"widgetType":"konsal` to list the pages and widgets that use Konsal.
2. **Rebuild** those sections with core Elementor or Pro widgets (Heading, Image, Icon List, Testimonial Carousel, Posts, Form), styled with the AWIVEST tokens.
3. **Header and footer:** the native theme header and footer cover the current menu, phone, email and CTA. An Elementor Pro Header/Footer template can override them later if wanted.
4. **Switch** to AWIVEST Child. Deactivate Konsal Core, Redux, One Click Demo Import and CMB2 (if nothing else needs it).
5. **QA:** every menu URL, portal sign-up and login, KYC upload, M-Pesa sandbox, PandaDoc test, shop checkout, calculators, contact forms, then PageSpeed.

## 6. Performance budget (home, mobile)

| Metric | Today | Target |
|---|---|---|
| Script tags | 66 | <= 15 |
| Stylesheets | 91 | <= 8 |
| Web fonts | Konsal and Google fonts | 0 (system stack) |
| LCP | not yet measured | < 2.5 s |
| CLS | not yet measured | < 0.1 |
| PageSpeed | not yet measured | >= 90 mobile, >= 95 desktop |

Images: the Image Optimization plugin converts uploads to WebP/AVIF. Hero images should be uploaded at 1600 px wide or less and marked `fetchpriority="high"`. Every other image is lazy-loaded (core). The Sucuri edge cache plus `mod_expires` (one-year cache on versioned assets) handle repeat views.
