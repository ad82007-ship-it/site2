# Project memory

## Product intent & audience

- TechStore: custom production-ready WordPress + WooCommerce theme for a Persian electronics/tech e-commerce store (components, dev boards, gadgets, smart devices, digital/downloadable products).
- Target market: Iran first, possible international expansion later. Persian language, full RTL, no hardcoded currency/payment logic — follows WP/WooCommerce settings.
- Deliverable: installable `techstore-custom.zip`, README with installation, Vazirmatn font setup, feature list, limitations, compatibility checklist.

## Brand personality & voice

- Serious technology retailer; premium, modern, clean — not a generic AI-generated template.

## Visual design & UX direction

- Colors: white/very light gray backgrounds, deep navy primary, electric blue accent, subtle gray/light blue secondary. Consistent design system (colors, spacing, typography, buttons, cards, forms, breakpoints).
- Rounded cards, elegant shadows, subtle borders, polished hover effects; avoid excessive gradients, oversized animations, clutter.
- Typography: Vazirmatn (locally hosted, with fallback fonts, folder + instructions if files absent). Correct Persian numerals, punctuation, line height, mixed Persian/English text.
- Responsive: desktop, laptop, tablet, Android, iPhone; attention to RTL mobile nav (drawer), product grids, galleries, search input, cart/checkout forms, touch targets, no horizontal overflow.

## Decisions, constraints & rationale

- WordPress + WooCommerce is the single source of truth (products, customers, orders, inventory, prices, settings). No standalone React/Next/Vite/Supabase store; no separate DB, cart, checkout, or account system.
- No paid plugins or external services; no proprietary theme code copied; no tracking scripts or hidden external connections.
- Use native WP/WooCommerce APIs, hooks, template hierarchy; minimize template overrides for future compatibility. Real products only — no fake products, hardcoded prices, or custom fake cart/variation logic; clean empty states when no data.
- Customization via native WP (Customizer for logo, homepage sections, promo banners, brand colors, social links; menus, widgets) — no PHP edits for ordinary content.
- Header: WP logo/store name fallback, functional live product search (real WooCommerce products, accessible form), My Account link, cart link with dynamic count (Persian numerals), primary nav.
- Homepage: editable hero, dynamic categories, latest/featured/best-selling/on-sale sections, promo banners, optional recently viewed, benefits, disable-able newsletter.
- Templates: full standard set (style.css header, functions.php, front-page.php, home.php, single.php, archive.php, search.php, 404.php, rtl.css, screenshot.png, README.txt, etc.).
- Security/quality: WP coding standards, escaping/sanitizing, nonces, proper enqueueing, PHP 8.x, translation-ready, no deprecated functions, no direct DB queries.
- Performance/SEO: lightweight assets, responsive/lazy images, semantic HTML, heading hierarchy, SEO-plugin compatible, no duplicate product schema.
- Known fixes during review: cart-fragment filter returns array (not string), `ul.products` wrapper on search page, menu fallback function definition, search label `for`/input match, removed duplicate pagination call, cleaned dead JS, fixed CSS selector typo.
- Stated limitation: sandbox cannot execute PHP or a live WordPress install — theme not run end-to-end; manual review + automated static checks only. First activation needs visual testing.

## Open questions & assumptions

- Vazirmatn font files not yet supplied — user must add properly licensed files to theme assets folder.
- Payment gateways (e.g., ZarinPal) and newsletter integration are left to separate plugins; newsletter section can be disabled until then.
- Compatibility with the latest WooCommerce version is assumed, not runtime-verified (no live install available).
- International expansion (multilingual/currency) is future; no i18n beyond translation-ready strings decided yet.