=== BookingsXP – Booking Widget for Microsoft Bookings ===
Contributors: bookingsxp
Tags: microsoft bookings, booking, appointments, scheduling, conversion tracking
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show your Microsoft Bookings page as a responsive booking widget, popup or floating button, with GA4, Google Ads, Meta and LinkedIn tracking.

== Description ==

BookingsXP is a booking widget for businesses that take appointments with Microsoft Bookings. BookingsXP is an independent product. It is not made by, affiliated with, endorsed or sponsored by Microsoft.

A standard Microsoft Bookings page is hard to fit into a website. It opens as a full-page app, it does not match your brand, and bookings made in it are invisible to your analytics and ad platforms.

BookingsXP shows your Microsoft Bookings availability in a clean, responsive widget inside your page, and reports each step of the booking to the tools you already use. Appointments are still created in Microsoft Bookings, so your calendar, staff and confirmation emails work as they do today.

**Three ways to show it**

* **Inline** – the widget embedded in a page, resizing to fit its content.
* **Popup button** – a button that opens the widget in an accessible dialog.
* **Floating button** – a "Book" button in the bottom-right corner of every page.

The widget's buttons and labels are in English and German. Visitors whose browser prefers German see German automatically, or you can set the language per block or shortcode.

**Already embedded Microsoft Bookings?**

Switch on one setting and the Microsoft Bookings iframes already on your pages show as the BookingsXP widget: sized to its content on every screen, and reporting each booking to your analytics. Links and buttons to your Bookings page can open the widget in a popup, so visitors stay on your site. Settings → BookingsXP lists the posts and pages where it found a Bookings iframe or link. Your pages are not edited, so switching the setting off brings the original iframes back.

**Two ways to set it up**

* **Link only, no account** – paste your public Microsoft Bookings link. You get the free templates (classic, compact, minimal, profile) and all the tracking events on your page.
* **Saved widget, free BookingsXP account** – create a widget at bookingsxp.com to pick templates and colours, add tracking IDs in one place, and see booking analytics.

**Conversion tracking without extra code**

* Pushes `bookingsxp.*` events (for example `bookingsxp.booking_completed`) to the Google Tag Manager `dataLayer`.
* Sends GA4 events (`generate_lead` on a completed booking), Google Ads conversions (with enhanced conversions when enabled), Meta Pixel `Schedule` and LinkedIn Insight conversions when those tags are on your site and configured on your widget. The plugin never adds those tags itself.
* Keeps the campaign that brought the visitor (UTM parameters and ad click IDs), so bookings are credited to the right ad or email.
* Optional redirect to a thank-you page after booking, with `{booking_id}`, `{service}` and `{start}` placeholders.
* Optional "Wait for consent" mode that works with consent plugins supporting the WP Consent API.

**Built for WordPress**

* A block ("BookingsXP booking widget") with its settings in the sidebar.
* A `[bookingsxp]` shortcode for the classic editor, widgets and page builders.
* Settings → BookingsXP for a default widget, a site-wide floating button and consent mode.
* The widget script (about 8 KB gzipped) loads asynchronously and only on pages that show a widget, unless you switch on "Load on every page". Inline widgets load when they scroll into view.
* No database tables, no cron jobs, no admin notices. Deleting the plugin removes its only option.

Microsoft and Microsoft Bookings are trademarks of Microsoft Corporation. They are used here only to describe what the plugin works with.

== Installation ==

1. In your WordPress admin go to Plugins → Add New Plugin, search for "BookingsXP", then install and activate it. Or upload the `bookingsxp` folder to `/wp-content/plugins/` and activate it on the Plugins screen.
2. Add the "BookingsXP booking widget" block to a page and paste your Microsoft Bookings link (or your BookingsXP widget ID) in the block settings. Or add a shortcode:
   `[bookingsxp url="your public Microsoft Bookings page link"]`
   (replace the text in quotes with the link to your own public Microsoft Bookings page)
   or, with a free BookingsXP account:
   `[bookingsxp widget="w_8fk2m1qz"]`
3. Optional: set a default widget, the floating button and consent mode under Settings → BookingsXP.

**Shortcode options**

* `widget` – your BookingsXP widget ID (`w_…`).
* `url` – your public Microsoft Bookings page URL (used when no widget ID is given).
* `mode` – `inline` (default), `popup` or `floating`.
* `button_text` – label of the popup or floating button (default "Book a time").
* `template` – `classic`, `compact`, `minimal`, `profile`, `split`, `week`, `stepper` or `cards` (the last four need a BookingsXP plan; link-only widgets fall back to `classic`).
* `theme` – `light`, `dark` or `auto`.
* `accent` – button and highlight colour, for example `#4f46e5`.
* `service` – preselect a service by ID or by the code from your Bookings link (`/s/<code>`).
* `redirect_url` – page to open after a booking; supports `{booking_id}`, `{service}` and `{start}`.
* `height` – initial height in pixels before the widget sizes itself.
* `locale` – widget language, for example `de` or `de-DE` for German or `en` for English. Leave it out to follow the visitor's browser.

Example: `[bookingsxp widget="w_8fk2m1qz" mode="popup" button_text="Book a call" accent="#4f46e5"]`

In German: `[bookingsxp url="your public Microsoft Bookings page link" locale="de"]`

== Frequently Asked Questions ==

= Is this made by Microsoft? =

No. BookingsXP is an independent product that works with the public booking pages of Microsoft Bookings. It is not made by, affiliated with, endorsed or sponsored by Microsoft. Microsoft and Microsoft Bookings are trademarks of Microsoft Corporation.

= Do I need an account? =

No, not for link-only mode: paste your Microsoft Bookings link into the block or shortcode and it works, with the free templates. A free BookingsXP account adds saved widgets, tracking IDs managed in one place and booking analytics. Paid plans add more templates and data features; the plugin itself has no paid features and no upsell notices.

= Does the widget show BookingsXP branding? =

The widget is served by BookingsXP inside an iframe. On link-only widgets and free accounts it shows a small "Powered by BookingsXP" link in its footer; paid BookingsXP plans can remove it. The plugin itself adds no links or credits to your site.

= I already pasted Microsoft's Bookings iframe. Do I have to redo my pages? =

No. Go to Settings → BookingsXP and turn on "Upgrade iframes". Every Microsoft Bookings iframe in your posts, pages and widgets then shows as the BookingsXP widget, using the booking page from the iframe and the free templates. Turn on "Open links in a popup" to do the same for links and buttons, including menu links. The settings page lists where it found Bookings iframes and links. Nothing in your content is changed. Personal "Bookings with me" pages are left as they are, because Microsoft asks those visitors for an email code.

= Do bookings still go into Microsoft Bookings? =

Yes. BookingsXP books through your Microsoft Bookings page, so appointments appear in Microsoft Bookings, and Microsoft Bookings sends its usual confirmation emails.

= Which analytics and ad platforms are supported? =

Google Tag Manager (`dataLayer`), Google Analytics 4, Google Ads (including enhanced conversions), Meta Pixel and LinkedIn Insight Tag. The plugin does not add those tags to your site; it sends events to them only when they are already installed.

= How do I track bookings in Google Tag Manager? =

Create a Custom Event trigger for `bookingsxp.booking_completed`. Booking details are available in the `bookingsxp` data layer variable.

= What about privacy and consent? =

See "External services" below for exactly what is sent. Campaign attribution (UTM parameters and ad click IDs) is kept in the visitor's browser (local storage key `bxp_attr`) for up to 90 days and is shared only with the widget, never placed in URLs. If the browser sends Global Privacy Control, or your consent tool sets `window.bxpConsent = false`, only the current page address and the referring site are shared and nothing is stored.

Turn on Settings → BookingsXP → "Wait for consent" to share campaign attribution only after the visitor accepts marketing cookies. It follows the WP Consent API when a compatible consent plugin is installed; other consent tools can set `window.bxpConsent = true`. The plugin also adds suggested text to Settings → Privacy → Policy Guide.

= Can I self-host the script? =

Yes. Set "Script base URL" under Settings → BookingsXP to the server that serves `/embed/v1.js` and the widget pages.

= Does it work with caching and page builders? =

Yes. The widget is plain HTML (`<bookingsxp-widget>`) plus one asynchronous script, so page caches and optimisation plugins do not need special settings. Use the shortcode in page builders that do not support blocks.

== External services ==

This plugin connects to BookingsXP (https://bookingsxp.com), a booking widget service, to display your booking widget. Without it the plugin cannot show a widget.

What is loaded and when:

* On pages that show a BookingsXP block, shortcode, floating button or an upgraded Microsoft Bookings iframe (or on every page if you switch on "Load on every page" or "Open links in a popup"), the visitor's browser loads the script `https://bookingsxp.com/embed/v1.js` and the widget itself in an iframe served from bookingsxp.com. Nothing is loaded in the WordPress admin, and your server makes no requests to BookingsXP.

What is sent:

* To display the widget: your BookingsXP widget ID or your Microsoft Bookings page URL, the widget options you set (mode, template, theme, colour, preselected service, redirect URL, language) and the address of your site.
* When the visitor books: the details they enter (name, email address, phone number, notes and chosen time). BookingsXP passes them to your Microsoft Bookings calendar to create the appointment and, only if you switch on data collection in your BookingsXP account, stores them for you.
* For campaign attribution, unless the visitor's browser sends Global Privacy Control, your site sets `window.bxpConsent = false`, or "Wait for consent" is on and the visitor has not consented: the page address, the referring page, UTM parameters and ad click IDs from the page address, and the values of the first-party `_ga`, `_fbp` and `_fbc` cookies. Otherwise only the page address (without query string) and the referring site are sent.

BookingsXP then creates the appointment through Microsoft Bookings (Microsoft Corporation), which is where your bookings are stored: https://www.microsoft.com/en-us/servicesagreement and https://www.microsoft.com/en-us/privacy/privacystatement

BookingsXP terms of service: https://bookingsxp.com/legal/terms
BookingsXP privacy policy: https://bookingsxp.com/legal/privacy

== Screenshots ==

1. An inline booking widget (classic template) on a WordPress page, created with the block or the `[bookingsxp]` shortcode.
2. Choosing a time: available slots for the selected day in the visitor's time zone.
3. The compact template in dark theme with a custom accent colour.
4. The popup dialog opened from a "Book a call" button.
5. The BookingsXP block in the editor, with widget ID, booking URL and display settings in the sidebar.
6. Settings → BookingsXP: default widget, site-wide floating button and "Wait for consent".

== Changelog ==

= 1.1.0 =
* New: "Upgrade iframes" shows the Microsoft Bookings iframes already on your site as the BookingsXP widget, without editing your pages.
* New: "Open links in a popup" opens links and buttons to your Microsoft Bookings page in the BookingsXP popup.
* New: Settings → BookingsXP lists the posts and pages that contain a Microsoft Bookings iframe or link, including Elementor layouts.
* New: a "Language" setting on the block and a `locale` shortcode option. The widget shows German labels to visitors whose browser prefers German, or always when set to German.

= 1.0.1 =
* The loader is now added on any post or page that contains a BookingsXP shortcode, block or Elementor widget, so widgets keep working when Elementor Element Caching or a page cache serves stored output.

= 1.0.0 =
* First release: block, shortcode, popup and floating buttons, settings page, conversion tracking, consent mode and privacy policy text.

== Upgrade Notice ==

= 1.1.0 =
Upgrade the Microsoft Bookings iframes and links already on your site to the BookingsXP widget, with one setting. Adds a widget language option (English or German).

= 1.0.1 =
Widgets now load reliably with Elementor Element Caching and page caches.

= 1.0.0 =
First release.
