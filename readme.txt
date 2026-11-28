=== 1-Click Share My Exact Selection Card ===
Contributors: orens12
Tags: highlight, share quote, social sharing, quote card, selection
Requires at least: 6.0
Tested up to: 7.1
Stable tag: 1.0.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lets readers highlight text and copy a quote with attribution link, share to X, or generate a quote card image.

== Description ==

**1-Click Share My Exact Selection Card** turns any highlighted sentence or passage into an easy-to-share quote with automatic source attribution or a downloadable quote card image.

Key features:
* **Smart Selection Toolbar:** Appears when a reader selects between 8 and 420 characters, with automatic viewport boundary adjustment.
* **1-Click Copy with Attribution:** Copies the selected text along with the post title and page URL in a single click.
* **Direct X Sharing:** Opens an X (Twitter) share window pre-populated with the selected quote, post title, and link.
* **Instant Quote Card Generator:** Renders a clean `1080x620` PNG quote card in the browser using HTML5 Canvas for easy downloading.

== Installation ==

1. Upload the `1-click-share-my-exact-selection-card` folder to the `/wp-content/plugins/` directory, or install the plugin ZIP directly through the WordPress admin dashboard under **Plugins > Add New > Upload Plugin**.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Open any page or post, highlight a section of text (8 to 420 characters), and use the floating toolbar that appears.

== Frequently Asked Questions ==

= Does this plugin require external APIs or paid accounts? =

No. Quote formatting, X share links, and PNG quote card generation all run directly in the visitor's browser without external APIs.

= Does it work on mobile and touch devices? =

Yes. Selection detection listens to both mouse and touch selection events and keeps the toolbar positioned inside the visible screen area.

= Can I customize the quote card gradient colors? =

Yes. You can adjust the gradient color stops inside the `render_ui()` method in the main plugin file to match your site's palette.

== Changelog ==

= 1.0.1 =
* Added viewport boundary checks for the selection toolbar.
* Added touch selection support alongside mouse selection.
* Escaped output values and strings for WordPress coding standards.

= 1.0.0 =
* Initial release of 1-Click Share My Exact Selection Card.