=== Under Construction, Coming Soon & Maintenance Mode ===
Contributors: WPBrigade, hiddenpearls, AbdulWahab610, desideveloper
Author URI: https://wpbrigade.com/?utm_source=ucmm-org&utm_medium=author-url-link
Donate link: https://wpbrigade.com/?utm_source=ucmm-org&utm_medium=donate-url-link
Tags: coming soon, under construction, maintenance mode, maintenance, comingsoon,
Requires at least: 5.0
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: 3.2.1
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Under Construction is a simple plugin for setting up Under Construction, Coming Soon and Maintenance Mode using WordPress Customizer.

== Description ==

Under Construction, Coming Soon & Maintenance Mode plugin makes you create or set up Maintenance Mode Page, Coming Soon Page, or Under Construction Page for your upcoming new WordPress website.

This Under Construction plugin is a simple & easy to use WordPress plugin and works with any WordPress theme and plugin.

With this plugin, you can create a maintenance mode landing page without any coding skills. It’s a completely free WordPress plugin.

**Features**

* Can easily change or upload any background image.
* You can easily disable the Under Construction for your different roles (Admin, Editor, Author, Subscriber, Customer, Shop Manager, or any other role).
* You can easily upload the logo and set the Height and width of your Logo
* Easily update the content of your page that includes Main header text and Subheading text, including text color.
* You can also add social media icons and links to your landing page.
* Can add custom CSS to customize the design of your landing page.
* With UCMM you can easily apply SEO on your page that includes (SEO Title, Description, Keyword, SEO URL, SEO Site Name, and SEO Author name)
* UCMM plugin also allows you to add the Google Analytics Tracking Code to your landing page for tracking.
* You can also set your Maintenance mode starting and ending date with the UCMM plugin.
* You can easily preview your page in the UCMM customizer before activation.
* Page created with this plugin is fully mobile-friendly (responsive).


**If you find our plugin useful, please leave a good rating/review and check our other plugins.**

* [Analytify - Google Analytics Plugin](https://analytify.io/ref/73/?utm_source=ucmm-org&amp;utm_medium=readme&amp;utm_campaign=pro-upgrade)
* [LoginPress](https://loginpress.pro?utm_source=ucmm-org&amp;utm_medium=readme&amp;utm_campaign=pro-upgrade) - For Custom login page and login page security
* [Simple Social Buttons](https://simplesocialbuttons.com?utm_source=ucmm-org&amp;utm_medium=readme&amp;utm_campaign=pro-upgrade) - Plugin for Social share buttons and social icons
* [Related Posts Thumbnails Plugin](https://wordpress.org/plugins/related-posts-thumbnails/) - For related posts/products
* [Under Construction, Coming Soon & Maintenance Mode](http://wpbrigade.com/recommend/maintenance-mode?utm_source=ucmm-org&amp;utm_medium=readme&amp;utm_campaign=pro-upgrade) - Plugin for Under construction & Coming soon page


== Screenshots ==

1. Under Construction by WPBrigade - [Demo page](https://wpbrigade.com/wordpress/plugins/under-construction-maintenance-mode/)
1. Under Construction by WPBrigade - [settings page](https://wpbrigade.com/wordpress/plugins/under-construction-maintenance-mode/)
1. Under Construction by WPBrigade - [Edit page with WordPress Customizer](https://wpbrigade.com/wordpress/plugins/under-construction-maintenance-mode/)

== Frequently Asked Questions ==

= Is the Under Construction, Coming Soon & Maintenance Mode plugin compatible with all WordPress themes and plugins? =
 
Yes, Under Construction, Coming Soon & Maintenance Mode plugin is compatible with all WordPress themes and plugins.
 
= Can we track our Under construction or Maintenance mode page performance in Google Analytics? = 
 
Yes, Under Construction, Coming Soon & Maintenance Mode plugin provides an option to insert the Google Analytics tracking in your landing page to track the performance of your page.
 
= Can we set the starting and ending date with the time of our maintenance mode page? = 
 
Yes, you can set your start and ending date with the time of your maintenance mode page.
 
= Can we configure SEO of our maintenance or under construction mode page? = 
 
Yes, you can easily configure SEO of your landing page that includes SEO Meta title, Meta Description, and Focus keyword.
 
= Who can view the website while it's under construction or maintenance mode? =

Only logged-in users can see the website while it’s under construction or maintenance mode, plus you can also disable different roles to view the website during the maintenance or under construction mode.

= Why does the site still show as live after I turned on maintenance mode? =

If you use a page cache or CDN (for example WP Rocket, LiteSpeed Cache, Cloudflare), a URL that was cached while maintenance was off can keep returning 200 after maintenance is enabled, because the plugin never runs on a cache hit. The 503 response itself is not cacheable, which is correct. Purge your page cache and CDN cache after enabling maintenance mode so visitors receive the maintenance page.

= Is the REST API blocked during maintenance mode? =

Yes. In "Whole Site" mode, REST API requests (`/wp-json/...` and `?rest_route=...`) return a 503 response with a Retry-After header for logged-out visitors and for roles that are not ticked under "Disable Mode For:". This stops posts, pages and the author list from being read through the API while the site is hidden.

Users who can edit posts (Contributor and above) are not blocked, even when their role is not ticked. The block editor and other admin screens need the REST API to work, and these users can already see the content in wp-admin. They still see the maintenance page on the front end.

In "Specific Pages" mode, only the selected pages, posts and custom post type items are hidden: their single-item routes (for example `/wp-json/wp/v2/pages/<id>`, `/wp-json/wp/v2/posts/<id>` or `/wp-json/wp/v2/product/<id>`) return 503, and they are left out of list endpoints, search results and oEmbed. Their comments and attached media are hidden too. The rest of the REST API stays open.

= How can I keep a REST API route open during maintenance mode? =

Use the `ucmm_rest_allowed_namespaces` filter. For example, to keep Contact Form 7 working on a page you excluded from maintenance:

`add_filter( 'ucmm_rest_allowed_namespaces', function ( $namespaces ) {
	$namespaces[] = 'contact-form-7/v1';
	return $namespaces;
} );`

In the same way, add `'wc/store/v1'` to keep the WooCommerce cart and checkout blocks working on an excluded page.

The plugin's own `ucmm/v1` namespace is always allowed so its settings screen keeps working.

== Installation ==

This section describes how to install the plugin and get it working.

= 1) Install =

= Modern Way: =
1. Go to the WordPress Dashboard "Add New Plugin" section.
2. Search For "Under Construction & Maintenance Mode".
3. Install, then Activate it.

= Old Way: =
1. Unzip (if it is zipped) and Upload `Under Construction & Maintenance Mode` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress

= 2) Configure =
1. Reach out to the Under Construction & Maintenance Mode -> Settings Page. It contains all the settings.
2. Check the Activate button to enable the Under Construction mode.
3. If you want to Disable Roles for admin or someone else. Choose Disable Roles option.
4. Under Construction & Maintenance Mode -> Customizer can be used to change the text, logo, background and many more.

== Changelog ==

= 3.2.1 – 2026-12-30 =
* Security: Removed an unused public AJAX endpoint and blocked direct access to the plugin's PHP files.
* Enhancement: The page pickers now list a "Home page" entry, so the front page can be picked even when it shows your latest posts.
* Enhancement: The plugin header and the Save Changes button now stay visible while you scroll the settings page.
* Bugfix: "Delete all plugin settings" on uninstall now also removes the review notice options.
* Tweak: Introduced Analytify MCP.

= 3.2.0 – 2026-12-08 =
* Security: Visitors can no longer read your posts, pages or author list through the REST API while maintenance mode is on. Thanks to [kta1kri](https://github.com/kta1kri) for reporting it.
* Security: The settings page no longer prints your user account details into the page source.
* New Feature: Redesigned settings sidebar with collapsible panels, recommended plugins, newsletter sign-up and star rating.
* Enhancement: You can now pick custom post type items (for example products or portfolio items) in "Exclude specific pages" and "Specific Pages Only".
* Enhancement: In "Specific Pages" mode, the pages, posts and custom post type items you pick are now hidden from the REST API too.
* Enhancement: The page picker now searches on the server, so it stays fast on sites with thousands of posts or products.
* Enhancement: Selecting the WooCommerce Shop page now also covers the shop (product archive) page.
* Enhancement: New filter to keep chosen REST API routes open during maintenance.
* Enhancement: Added FAQs about the REST API and about clearing your cache after turning maintenance mode on.
* Bugfix: The settings screen no longer loads blank on WordPress versions older than 6.6.
* Bugfix: The settings screen now warns you when "Specific Pages Only" is chosen but no pages are picked.
* Bugfix: Fixed the heading overlapping the social icons and sideways scrolling on small screens.
* Bugfix: Fixed a stray quote left in tracking code after it is cleaned.
* Bugfix: Removed the blank item under Help in the admin menu.
* Compatibility: Compatible with WordPress 7.2

= 3.1.0 – 2026-10-19 =
* Enhancement: Maintenance and Coming Soon pages now send a 503 status with a Retry-After header, which is better for SEO.
* Enhancement: Logo width and height now accept plain numbers (e.g. 320 is treated as 320px).
* Enhancement: Social links typed without `https://` are fixed automatically.
* Enhancement: Improved the "System Info" report on the Help page.
* Enhancement: Added Russian, Spanish, French, Italian and Arabic translations.
* Bugfix: Fixed schedule start and end date handling in the Customizer.
* Bugfix: Improved keyboard and focus behavior of the page/post exclude dropdown.
* Bugfix: Fixed translation of some Customizer color labels.
* Bugfix: Clearer error codes from the settings REST API.
* Compatibility: Compatible with WordPress 7.1

= 3.0.1 – 2026-07-16 =
* Bug Fix: Fixed settings dropdown scroll so the search field stays visible while options scroll.
* Bug Fix: Corrected opt-in logo/CSS display.
* Enhancement: Minor internal improvements and code optimization.

= 3.0.0 – 2026-07-15 =
* New Feature: Completely redesigned settings interface for faster, easier configuration.
* New Feature: Choose whether to enable mode for the entire site or specific pages only.
* New Feature: Multi-select option to exclude specific pages and posts.
* New Feature: Real-time preview of changes before saving.
* New Feature: Status indicators show whether maintenance mode is active.
* New Feature: Clearer error messages to help resolve issues quickly.
* Enhancement: Mobile-friendly design for phones and tablets.
* Enhancement: Better-organized Customizer with new controls.
* Enhancement: Drag-and-drop reordering for social media icons.
* Enhancement: Introduced 2 social sharing icons layout.
* Enhancement: Improved contrast and accessibility.
* Enhancement: Added `ucmm_redirect_message` filter to customize the pre-live message when the schedule ends.
* Bugfix: Fixed layout issues on the settings page.
* Bugfix: Twitter/X icon now displays correctly.
* Bugfix: SEO default values no longer reset unexpectedly.
* Bugfix: Resolved admin bar compatibility issues.
* Security: Updated dependencies for improved security.
* Compatibility: Compatible with WordPress 7.0
* Compatibility: Compatible with PHP 8.5

= 2.1.3 – 2026-05-25 =
* Enhancement: General code refactoring and internal cleanup.
* Compatibility: Compatible with WordPress 7.0.

= 2.1.2 – 2026-03-17 =
* Security: Added nonce verification and capability checks to prevent CSRF attacks.

= 2.1.1 – 2025-02-20 =
* Bugfix: Resolved an issue with the Customizer screen on Linux/Nginx servers.
* Compatibility: Compatible with WordPress 6.7

= 2.1.0 – 2024-12-16 =
* Bugfix: PHP Warning for translation hook.
* New Feature: Create a option for removing the plugin settings/page during un-installation of the plugin.
* Enhancement: Update the responsive view for mobile devices.
* Enhancement: Update the Twitter X icon.
* Compatibility: Compatible with WordPress 6.7

= 2.0.0 – 2024-09-11 =
* Security Fix: Fixed Opt-out and Opt-in consent.
* Enhancement: Code re-factorization and optimization.

= 1.5.3 – 2024-08-22 =
* Enhancement: Code re-factorization and optimization.
* Compatibility: Compatible with WordPress 6.6

= 1.5.2 - 2024-07-30 =
* BugFix: Update the Google Analytics sanitization function.
* Enhancement: Update the plugin link in footer.
* Compatibility: Compatible with WordPress 6.6
* Compatibility: Compatible with PHP 8.2

= 1.5.1 - 2023-11-07 =
* Enhancement: Introducing a new control in customizer to change the footer text color.
* Compatibility: Compatible with WordPress 6.4

= 1.5.0 - 2023-10-25 =
* Enhancement: Introduce a new control in customizer to change the footer link position.
* Compatibility: Compatible with WordPress 6.3

= 1.4.2 - 2023-04-03 =
* Enhancement: Created the .pot file.
* Compatibility: Compatible with WordPress 6.2
* Compatibility: Compatible with PHP 8.1

= 1.4.1 - 2023-02-20 =
* Enhancement: A new experience. Add HTML tags under the sub-heading area.

= 1.4.0 - 2023-01-12 =
* Enhancement: Added a filter `ucmm_exclude_post` to exclude the specific post/pages from the UCMM.
* Compatibility: Compatible with WordPress 6.1

= 1.3.1 - 2021-10-04 =
* BugFix: PHP warning fix.

= 1.3.0 - 2021-10-04 =
* BugFix: Apply sanitization on social links.
* BugFix: Apply sanitization on logo controls.

= 1.2.1 - 2021-07-21 =
* BugFix: Redirect message on a time zone settings.
* Compatibility: Compatible with WordPress 5.8

= 1.2.0 - 2021-04-01 =
* BugFix: Default heading and subheading text on UCMM page (can remove now).
* Enhancement: Added a filter `ucmm_redirect_message` to change the redirect message upon redirect.
* Enhancement: code optimization.
* Compatibility: Compatible with PHP 8.0
* Compatibility: Compatible with WordPress 5.7

= 1.1.2 - 2021-02-25 =
* BugFix: Remove PHP warning.
* BugFix: Security Vulnerability fix.
* Enhancement: Improved security checks and code optimization.
* Compatibility: Compatible with WordPress 5.6

= 1.1.1 - 2020-12-23 =
* BugFix: fatal error, missed file is uploaded.
* Compatibility: Compatible with WordPress 5.6

= 1.1.0 - 2020-12-15 =

* BugFix: Redirect loop during live preview in customizer.
* BugFix: Time schedule optmized.
* BugFix: Deprecated function call removals.
* BugFix: Page reload time.
* BugFix: Visitor is not able to see the site even if no/every role is selected.
* New Feature: Heading and Subheading color modifications.
* New Feature: Background image modifications.
* New Feature: Automaticity after time scheduling.
* Enhancement: Improved security checks and code optimization.
* Enhancement: Improved UX experience.
* Enhancement: Timezone settings is set by deafult to server's time setting.
* Enhancement: Update social icons.
* Enhancement: Improved user experience for social icons in customizer settings.
* Compatibility: Compatible with WordPress 5.6

= 1.0.6 - 2020-03-21 =

* New Feature: Maintenance mode scheduling mode added.
* New Feature: Auto UCMM customizer panel focus.
* Enhancement: Improve user experience for social icon customizer settings.
* Enhancement: Removed Google+ social icon.
* Compatibility: Compatible with WordPress 5.4

= 1.0.5 - 2018-09-24 =

* New Feature: Top admin menu to quick check (enable/disable) status.
* New Feature: Help page added.

= 1.0.4 - 2018-03-31 =

* New Feature: Social Icons.
* Enhancement: Logo Live Change in Customizer.
* Enhancement: Background Image Live Change in Customizer.
* Enhancement: Custom CSS Live Change in Customizer.
* Enhancement: Placeholder added for Google Analytics and Custom CSS control.
* BugFix: Deprecated function call on  line number  105.


= 1.0.3 =
* New Feature: Customize all the layout with WordPress Customizer and see it live preview along with changes live.
* New Feature: Add your own logo for Under Construction Page.
* New Feature: Add Social Media links at Under Construction Page.
* New Feature: SEO Configuration for Under Construction Page.
* New Feature: Add Google Analytics tracking for Under Construction Page.
* New Feature: Customize Under Construction Page with Custom CSS section.
* New Feature: Change Under Construction Page Background with WordPress Customizer.

= 1.0.2 =
* PostMessage Integration, no more refresh while editing the page in customizer.
* Added new default theme
* Code cleanup

= 1.0.1 =
* Feedback integration.

= 1.0.0 =
* Initial Release.

== Upgrade Notice ==

= 3.2.1 =
Lets you pick the home page in the page pickers, loads community translations and tightens security.

= 3.2.0 =
Security release: blocks REST API content during maintenance mode and stops printing account details into the settings page. Update recommended.

= 3.1.0 =
Adds a proper 503 status for maintenance pages, new translations and several fixes.
