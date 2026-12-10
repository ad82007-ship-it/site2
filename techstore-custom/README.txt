=== TechStore Custom ===
Contributors: techstore
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A premium RTL WordPress + WooCommerce theme for Persian technology and
electronics stores.

== Description ==

TechStore Custom is a fast, RTL-first WooCommerce theme built for Persian
technology and electronics retailers. Products, cart, checkout, customer
accounts, orders and prices all stay inside WooCommerce — the theme only
provides the design and layout around them.

Features:

* Real WooCommerce product search with live suggestions (products, images,
  prices) powered by a lightweight AJAX endpoint
* Header with logo, account link, cart link and dynamic Persian-numeral
  cart count (updated by WooCommerce cart fragments)
* Homepage built from Customizer settings: hero banner, promo banners,
  store benefits, newsletter toggle, plus live sections for categories,
  latest, featured, best-selling and on-sale products (clean empty states
  when a store has no products)
* WooCommerce shop, category, tag archives with 4-column responsive
  product grid, sorting, pagination, sale badges and ratings
* Full styling for cart, checkout, My Account, order details, reviews,
  variable / grouped / external / downloadable / virtual products
* Blog templates (single, page, archive, search, 404, comments)
* Customizer: hero content and image, two promo banners, four benefit
  cards, newsletter section, six social links
* Persian typography via locally hosted Vazirmatn (no external font
  services; graceful fallback when font files are not supplied)
* Translation-ready, PHP 8.x compatible, no third-party JS libraries

== Installation ==

1. In WordPress go to Appearance → Themes → Add New → Upload Theme.
2. Choose techstore-custom.zip and click Install Now, then Activate.
3. Install and activate the free WooCommerce plugin and run its setup
   wizard (WooCommerce decides currency, payment and tax — the theme never
   overrides them).
4. Go to Appearance → Customize to add your logo, hero content, promo
   banners, benefits and social links.
5. Go to Appearance → Menus and assign a menu to "Primary menu"
   (and optionally "Footer menu").

== Adding the Vazirmatn font (recommended) ==

The theme prefers locally hosted Vazirmatn fonts:

1. Download Vazirmatn from https://github.com/rastikerdar/vazirmatn/releases
   (free, SIL Open Font License — commercial use allowed).
2. Copy Vazirmatn-Regular.woff2 and Vazirmatn-Bold.woff2 into the folder:
   techstore-custom/assets/fonts/
3. That is all — the theme detects the files automatically. Without them
   the site uses system fonts and makes no external requests.

== Frequently Asked Questions ==

= Does the theme change prices, currency or payment? =

No. Currency, payment gateways, taxes and shipping come from your
WooCommerce settings. The theme only displays them.

= The homepage shows empty sections =

Empty sections display a clean empty state. Add products in WooCommerce
(Products → Add New) and they will appear automatically.

= Live search shows nothing =

Live search needs pretty permalinks (Settings → Permalinks, anything but
Plain) and at least 2 typed characters.

== Changelog ==

= 1.0.0 =
* Initial release.

== Credits ==

* Based on WordPress theme development standards.
* Vazirmatn font by Saber Rastikerdar, SIL Open Font License 1.1
  (font files are NOT bundled; see installation notes).
* All icons are original inline SVG, GPL-2.0-or-later, no external icon
  services.

== Limitations ==

* Payment gateways for Iran (e.g. ZarinPal) must be added as separate
  WooCommerce plugins — the theme does not include payment logic by design.
* The newsletter section stores nothing; connect it to a service such as
  MailPoet by pasting the form URL in the Customizer.
* A one-column screenshot.png placeholder is bundled; replace it with a
  1200x900 screenshot of your finished site.
