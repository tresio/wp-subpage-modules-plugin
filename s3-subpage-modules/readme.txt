=== S3E Subpage Modules ===
Contributors: Studio 3 Marketing
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 0.1.31
License: Proprietary, Studio 3 Marketing

Reusable WPBakery modules for service, treatment and pricing subpages on the Salient theme.

== Description ==

Adds 14 modules under the "S3E Subpages" category in WPBakery, plus one saved template (S3E Subpages | Standard Subpage), plus a Brand Settings screen.

Modules (WPBakery names):
S3E | Hero
S3E | Quick Links (Table of Contents)
S3E | Intro Content
S3E | Two Columns with Image
S3E | Two Columns Text Only
S3E | Before & After Slider
S3E | Full Width Text
S3E | Subpage CTA
S3E | Tabbed Services  (+ S3E | Service Tab inside)
S3E | FAQ Accordion
S3E | Services Menu with Pricing  (+ S3E | Pricing Tab and S3E | Pricing Group inside)
S3E | Boxed Content
S3E | Featured Quote
S3E | Treatment Overview

Saved template (WPBakery > Templates > My templates):
S3E Subpages | Standard Subpage

Brand settings: Settings > S3E Subpages. Set the color presets, fonts, button style, container widths, section padding and currency once per site; every module reads from it.

== Installation ==

1. Plugins > Add New > Upload Plugin, choose the zip, activate. WPBakery Page Builder must be active.
2. Settings > S3E Subpages: enter the site's brand colors and button style. Leave the fonts blank to inherit from Salient.
3. Edit a page with WPBakery > Templates > Default Templates > pick a template, or add modules one at a time from the "S3E Subpages" category.

== Responsive design ==

Four sizes, matching Salient's 690px and 1000px breakpoints:
Mobile up to 689px, Tablet 690 to 999px, Laptop 1000 to 1399px, Large desktop 1400px and up.
Image-beside-text layouts stack below 1000px. Tabs become an accordion on mobile; pricing tabs become a scrollable pill row. "Hide on" in each module's Section Settings uses the same four sizes.

== Notes for the team ==

* Each module sits in its own full-width, zero-padding Salient row. Use Salient's own row animation setting on that row for scroll animation.
* Wrap a word in <em></em> inside any heading for the italic accent.
* To link from Quick Links, set the "Section anchor (ID)" in the target module's Section Settings (for example "recovery") and use #recovery in the link.
* Tabbed Services and Pricing Tabs can be deep linked: https://site.com/page/#option-two opens that tab.
* In WPBakery's front-end editor, items inside Tabbed Services and Services Menu update on save; use the backend editor for live structure.

== Changelog ==

= 0.1.31 =
Headings (H1-H6), body text, bold and italic in every module now come from Salient > Typography > General HTML Elements instead of the plugin's own sizes.

= 0.1.0 =
First release.
