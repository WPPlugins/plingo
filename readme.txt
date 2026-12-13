=== PlinGO ===
Contributors: plingo
Tags: price comparison, product widgets, price history, products, shopping
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.9
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Embed live Romanian product comparisons, observed price history and curated product collections from PlinGO.

== Description ==

Connect your articles to [PlinGO, a Romanian price comparison platform](https://plingo.ro/), with product cards, observed price history and curated product collections.

The plugin includes a local, nonce-protected shortcode generator. Add an individual product card, a historical price chart, or a product collection. The service supplies the live information; prices and stock may change. Visitors may follow links to PlinGO to view the merchant offers. PlinGO may receive affiliate commissions; this plugin does not promise a revenue share or create affiliate accounts.

No PlinGO account, API key or payment is required to load public widgets. The plugin does not insert widgets automatically into posts. It does not collect analytics or set its own tracking cookies.

= External service =

The service is [PlinGO](https://plingo.ro/). It supplies product data and visual widgets through the following public routes:

* https://plingo.ro/embed/card/{numeric-product-id}/script/
* https://plingo.ro/embed/product/{numeric-product-id}/script/
* https://plingo.ro/embed/selectie/{collection}/script/

These are service endpoints, not plugin updates. Local JavaScript creates a sandboxed frame only after a visitor chooses Load PlinGO widget. The remote service script executes inside that frame, not in the host site's origin. The frame does not allow same-origin privileges, forms or parent navigation. The browser may send its IP address, user agent and requested widget to PlinGO as part of normal HTTPS requests. Referrers are suppressed by the widget. Product images are also loaded from PlinGO. The plugin does not send WordPress account credentials or customer data. A direct link is available if a widget cannot load.

* [PlinGO price comparison service](https://plingo.ro/)
* [Terms and conditions](https://plingo.ro/termeni-si-conditii/)
* [Privacy policy](https://plingo.ro/confidentialitate/)
* [Contact and support](https://plingo.ro/contact/)

== Installation ==

1. In WordPress administration, open Plugins > Add New Plugin, search for PlinGO, install it and activate it.
2. If you have an older PlinGOweb or PlinGO Publisher installation, deactivate it before installing and activating PlinGO. Existing shortcodes do not need to be changed.
3. Open PlinGO in the admin menu. Select a widget type and generate the shortcode.
4. For a product or history widget, use the numeric product ID from its PlinGO widget code.
5. Paste the shortcode into a Shortcode block in a post or page. Preview, click Load and verify the information before publishing.

Examples (123 is a placeholder for a real product ID):

`[plingo_product id="123"]`

`[plingo_history id="123"]`

`[plingo_collection type="reduceri"]`

Supported collections: produse-noi, reduceri, minim-30-zile, minim-90-zile, minim-365-zile, reduceri-24-ore, revenite-in-stoc, promotii-active.

== Frequently Asked Questions ==

= How do I enable Romanian translations? =

Set the WordPress site or user language to Romanian. WordPress installs language packs from translate.wordpress.org when translations are available. You can contribute to the Romanian translation at https://translate.wordpress.org/projects/wp-plugins/plingo/.

= Why does a visitor need to click Load? =

This prevents the plugin from loading remote widgets automatically. The link still works without JavaScript. After loading, the button can reload the widget if the remote service is temporarily unavailable.

= Why is the widget unavailable? =

The product may be unpublished, the service may be unavailable, or a browser or site security policy may block the sandboxed frame or remote resources. Check the original product and the site's content security policy. Do not disable site security to load a widget.

= Does the plugin work without PlinGO? =

No. Live information depends on the external service. The shortcodes and configuration page are local.

= Does this plugin pay affiliate commissions to the publisher? =

No. This version does not implement revenue sharing, conversion attribution to the publisher or payout handling.

= How do I get support? =

[Contact PlinGO](https://plingo.ro/contact/) and provide the widget type and public product ID, not passwords or private credentials.

== Changelog ==

= 1.0.9 =
* Removed bundled Romanian PO and MO files for distribution through the WordPress.org translation system.
* Updated installation and translation instructions. Existing shortcodes and widget behavior are unchanged.

= 1.0.8 =
* Restored the official PlinGO name and aligned the plugin directory, main file, admin menu and translation domain with the proposed plingo slug. Existing shortcodes and widget behavior are unchanged.

= 1.0.7 =
* Removed the discouraged explicit plugin text-domain loader; uses WordPress translation loading.
* Retained the bundled Romanian translation and documented manual language-file installation.

= 1.0.6 =
* Rebuilt the distribution ZIP with explicit directory entries and standard file permissions.
* Normalized the main plugin header for directory submission.

= 1.0.5 =
* Added the required Tested up to metadata with WordPress 7.1 as the compatibility test target. Publication remains pending real compatibility tests and Plugin Check.

= 1.0.4 =
* Removed the duplicate Plugin URI header; the author website remains https://plingo.ro/.
* Renamed the plugin to PlinGOweb and aligned the slug and translation domain. Existing shortcodes are unchanged. Deactivate the previous PlinGO Publisher version before activating PlinGOweb.

= 1.0.3 =
* Added the confirmed WordPress.org contributor account and updated translations.
* Added a nonce-protected shortcode generator and localized collection labels.
* Added an explicit reload control for isolated widgets.

= 1.0.2 =
* Documented the external service and privacy behavior.
* Added visitor-initiated loading and sandbox isolation.
* Added English and Romanian interface translations and complete GPL license.
* Expanded installation and usage instructions.

= 1.0.1 =
* Added the branded shortcode generator and admin menu.

= 1.0.0 =
* Initial release.
