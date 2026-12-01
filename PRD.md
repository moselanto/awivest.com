# PRD: awivest.com rebuild (theme, child theme and security)

## Problem

The site runs a heavy commercial theme (Konsal) with 30 active plugins. The home page loads 66 scripts and 91 stylesheets and still shows theme demo text. The Investor Portal handles personal data, KYC documents and payments, so it needs production-grade security.

## Goals

1. **Simple, professional design** that loads in 1 to 3 s on a mid-range phone, including images.
2. **PageSpeed Insights 90+ on mobile and desktop** for Home, About, Investments, Investor Portal and Contact.
3. **Security by default:** rate limiting, input sanitisation, password hashing, env-based secrets, CORS, SQL-injection protection, session expiry, HTTPS everywhere, security headers and a regular dependency-update routine.
4. **No lost functionality.** The portal, calculators, events and shop, forms, gallery and countdown all keep working.
5. **Maintainable:** clear structure, documentation, and a check script anyone can run.

## Non-goals

- Changing portal business rules or data models.
- Replacing WooCommerce, Elementor or the form plugins in this phase.

## Users

- Prospective members and the public (mostly mobile, Kenya and the diaspora).
- Members (Investor Portal).
- AWIVEST admins (portal back office, content editors).

## Requirements

| # | Requirement | Status |
|---|---|---|
| R1 | Light parent theme + child theme in Git | Done (1.0.0) |
| R2 | Security/performance plugin independent of the theme | Done (AWIVEST Core 1.0.0) |
| R3 | Portal security review and fixes | Done (2.12.0, see SECURITY-AUDIT) |
| R4 | Secrets from env/wp-config, none in code | Done |
| R5 | Docs: README, AGENTS, ARCHITECTURE(-ESSENTIALS), PRD, SECURITY-AUDIT | Done |
| R6 | Deploy Core + hardened plugins to production | Pending owner go-ahead |
| R7 | Rebuild Konsal-widget sections; switch theme on staging, then production | Pending |
| R8 | Remove demo/placeholder content on the live pages | Pending (content) |
| R9 | PageSpeed >= 90 mobile and desktop, measured and recorded | Pending (after R6 and R7) |
| R10 | Monthly dependency updates (WP core, plugins, PHP) with a check after each | Process defined in SECURITY-AUDIT section 6 |

## Success metrics

- PSI mobile >= 90, desktop >= 95. LCP < 2.5 s, CLS < 0.1, TBT < 200 ms.
- Zero critical or high findings in the next audit.
- No portal regressions: sign-up, login, KYC, e-sign, M-Pesa, downloads.

## PageSpeed log

| Date | Page | Mobile | Desktop | Notes |
|---|---|---|---|---|
| 2026-12-01 | Home (Konsal, before) | not yet measured | not yet measured | 66 JS, 91 CSS, 110 KB HTML |
