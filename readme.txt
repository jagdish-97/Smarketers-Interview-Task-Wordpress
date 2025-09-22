=== Media Redirector ===
Contributors: Hash Agile Technologies
Donate link: https://hashagile.com
Tags: redirect, media, htaccess, 302, pdf, images
Requires at least: 6.0
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

== Description ==
Media Redirector allows you to easily redirect specific media URLs (images, PDFs, pages, etc.) to another URL using temporary 302 redirects. It automatically updates your `.htaccess` file for optimal performance and provides a non-technical friendly admin interface to manage redirects.

**Features:**
* Redirect media files, pages, PDFs, images, or any URL on your site.
* Automatic `.htaccess` updates.
* Non-technical friendly UI for adding/removing redirects.
* Temporary 302 redirects (ideal for testing or temporary links).

== Installation ==
1. Upload the `media-redirector` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to **Media Redirector** menu in the admin dashboard.
4. Add source URL (relative URL) and target URL (full URL) and save.
5. The redirects are automatically updated in `.htaccess`.

== Frequently Asked Questions ==

= Can I redirect PDFs and images? =
Yes, you can redirect any media files including PDFs, images, or even pages.

= Does it overwrite existing `.htaccess` rules? =
No, it only adds a block for Media Redirector at the top and keeps your WordPress rules intact.

= Can I delete a redirect? =
Yes, you can remove any redirect from the admin UI. The `.htaccess` file will update automatically.

== Screenshots ==
1. Admin UI for adding new redirects
2. Table showing existing redirects with delete option

== Changelog ==
= 1.0 =
* Initial release

== Upgrade Notice ==
= 1.0 =
Initial release of Media Redirector plugin.

== Arbitrary section ==
Developed by Hash Agile Technologies.
