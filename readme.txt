=== SmartServer ===
Contributors: SmartServer
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 7.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Text Domain: smartserver

A clean, blocks-only child theme of Twenty Twenty-Five for SmartServer.

This child theme replaces the earlier "Material Dark" experiment, which
forced its design with a large custom stylesheet. SmartServer instead
follows the WordPress block-theme model:

* Typography, spacing, layout and the color palette are inherited from
  Twenty Twenty-Five. Brand color is applied through the existing
  `accent-3` preset only (links and buttons).
* `style.css` contains no CSS rules. All design tokens live in
  `theme.json`; the "SmartServer Dark" style variation in `styles/`
  redefines the same preset slugs for a dark scheme.
* Header and footer are template parts built from core blocks
  (Site Logo, Site Title, Navigation, Group, Paragraph).
* Starter patterns (hero, latest posts grid, call to action, starter
  homepage) are filesystem block patterns using preset tokens only.
  No page builder, no custom CSS classes, no JavaScript.

== Installation ==

1. Install and activate the parent theme "Twenty Twenty-Five".
2. Upload the `smartserver` folder (or the built zip) to
   Appearance > Themes > Add New > Upload, then activate SmartServer.
3. In Appearance > Editor, review the header/footer template parts,
   assign navigation menus, and optionally apply the SmartServer Dark
   style variation or insert the starter homepage pattern.

== Changelog ==

= 1.0.2 =
* Add bundled SVG icons (assets/icons/) extracted from the former
  lemmony-companion icon blocks, for use with core Image blocks
  on the front page.

= 1.0.1 =
* Add Git Updater headers (GitHub Theme URI, Primary Branch) for
  in-WordPress updates directly from GitHub.

= 1.0.0 =
* Initial release: supported block child theme replacing the
  Material Dark stylesheet-based experiment.
