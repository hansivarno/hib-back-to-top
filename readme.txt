=== HIB Back to Top ===
Contributors: hansivar
Tags: back to top, scroll to top, scroll button, progress ring
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.1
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

If the button stays hidden, check the page length, excluded IDs, and whether your threshold is in pixels or percent. Try 10 percent on a short page. When Floating Contact is on the same side, the arrow moves above it and hides while its menu is open.

[Read the HIB Back to Top guide](https://www.hansivar.no/hib-back-to-top.html#how)

**Privacy**

The plugin runs on your site and does not send usage data to HIB Tools.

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

= 1.0.1 =

* Use literal translation strings and validate settings before preview and save.
* Improve handling of labels, form attributes, and save confirmations.
* Filter public markup while preserving icons and controls.
* Use WordPress.org updates and keep the settings page focused on this plugin.

= 1.0.0 =

* First public release of HIB Back to Top.
* Give readers a quick route back to the menu on long pages, with a choice of arrows and a progress ring.
* Includes US English and Norwegian Bokmål.

== Upgrade Notice ==

= 1.0.1 =

This edition uses WordPress.org updates. Existing settings and content are preserved when you replace the previous HIB edition in place.

== Credits ==

Developed by Hans Ivar Bendiksen, HIB Tools. The settings panel uses Fraunces and Inter under the SIL Open Font License 1.1. Both license notices are included in the fonts folder.

== Source code ==

The PHP, JavaScript, and CSS are included in this plugin. No build step is required to use it.
