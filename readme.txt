=== HIB Back to Top ===
Contributors: hansivar
Tags: back to top, scroll to top, scroll button, progress ring
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a back to top button to long pages. Choose an arrow, a scroll threshold, and an optional progress ring.

== Description ==

A reader reaches the end of a long guide and wants the menu again. Give them a button that appears after the first few paragraphs and carries them back to the start.

**Features**

* Show the button after a number of pixels or a percentage of the page.
* Adjust position, shape, arrow, color, and scroll behavior.
* Use a different side on phones and exclude pages by ID.

**Ways to use it**

* Choose Progress Ring and 20 percent for a hiking guide so the arrow also shows how much of the page remains.
* Set the left margin to 24 pixels and choose Left to keep a right-hand booking widget clear.

**Getting started**

Activate the plugin and open a long page. The default arrow appears after 320 pixels. In HIB Tools, choose Progress Ring to show the distance traveled, or set a short label such as Top. Save and try the button with both a mouse and the Tab key.

If the button stays hidden, check the page length, excluded IDs, and whether your threshold is in pixels or percent. Try 10 percent on a short page. The arrow makes room for Floating Contact, the Web Wizard chat button and the Frontlight lock. The arrow hides while the contact menu is open.

[Read the HIB Back to Top guide](https://www.hansivar.no/hib-back-to-top.html#how)

**Privacy**

All features work locally without sharing. See External services for optional, private website sharing.

== External services ==

Website sharing is optional and off by default. Only an administrator who checks the consent box and selects Share once sends the website domain (no URL path), plugin identifier and a random removal key to HIB Tools at plugins.hansivar.no. This lets the developer privately see where this plugin is used. There is no background reporting. The service records the submission time and a hash of the key. It expires after 90 days. To remove it sooner, choose Withdraw and delete submission in this plugin before uninstalling. A withdrawal sends the same three fields to identify your own submission. Uninstalling alone does not contact the service.

[Service terms](https://www.hansivar.no/shop/terms/) · [Privacy policy](https://www.hansivar.no/shop/privacy/)

== Installation ==

1. Install HIB Back to Top from Plugins > Add New Plugin or upload the plugin ZIP.
2. Activate it and open HIB Tools > Back to Top in your dashboard.
3. Review the defaults in the live preview and save your changes.

== Frequently Asked Questions ==

= Can I jump straight to the top? =

Set the duration to 0. Visitors who prefer reduced motion get an instant jump regardless of your setting.

= Can I put the arrow on the other side on phones? =

Yes. Choose the side, size and margins for screens up to 640 pixels wide. Use the phone visibility switch to remove it on small screens.

= What happens if I deactivate or delete the plugin? =

Deactivation keeps your settings. To remove them on deletion, select Erase settings in Plugin preferences and save before deleting the plugin.

== Screenshots ==

1. A floating arrow with a progress ring appears as the reader scrolls.
2. Arrow, shape, and color settings with a button preview.
3. Scroll behavior and progress ring controls.
4. The return button on a phone, positioned near the bottom of the screen.

== Changelog ==

= 1.0.4 =

* Place the HIB Tools menu lower in the WordPress dashboard and reuse an existing HIB menu when available.
* Use a longer PHP namespace and menu identifier while preserving saved settings, blocks and shortcodes.
* Align neighboring phone controls in a compact column without changing desktop placement.
* Keep the accessible button name and progress ring when using the arrow alone in a phone stack.
* Use WordPress.org updates and keep the settings page focused on this plugin.

= 1.0.3 =

* Keep Back to Top clear of other floating buttons as the screen, button sizes or visible controls change.
* Respect separate mobile and desktop positions and release unused space when a neighboring widget is hidden.
* Allow space for the Footer Manager mobile dock, FrontPage navigation arrows and Header Master search controls.

= 1.0.2 =

* Add optional, private website sharing for site administrators. Sharing is off by default.
* Allow administrators to withdraw submissions or let them expire after 90 days.
* Use WordPress.org updates and keep the settings page focused on this plugin.

= 1.0.1 =

* Use literal translation strings and validate settings before preview and save.
* Improve handling of labels, form attributes, and save confirmations.
* Filter public markup while preserving icons and controls.

= 1.0.0 =

* First public release of HIB Back to Top.
* Give readers a quick route back to the menu on long pages, with a choice of arrows and a progress ring.
* Includes US English and Norwegian Bokmål.

== Upgrade Notice ==

= 1.0.4 =

This edition uses WordPress.org updates. Existing settings and content are preserved when you replace the previous HIB edition in place.

== Credits ==

Developed by Hans Ivar Bendiksen, HIB Tools. The settings panel uses Fraunces and Inter under the SIL Open Font License 1.1. Both license notices are included in the fonts folder.

== Source code ==

The PHP, JavaScript, and CSS are included in this plugin. No build step is required to use it.
