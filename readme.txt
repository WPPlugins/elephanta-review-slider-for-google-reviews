=== Elephanta Review Slider for Google Reviews ===
Contributors: elephantaagency
Tags: google reviews, review slider, google reviews widget, testimonials, google business profile
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Google review slider and Google reviews widget for WordPress. Embed Google reviews on your website with a free carousel block or shortcode.

== Description ==

**Elephanta Review Slider for Google Reviews** is a free Google reviews plugin for WordPress. It shows the reviews from your Google Business Profile in a responsive Google review slider, so visitors can see what your customers say without leaving your website.

Connect your business once with a Google Places API key and Place ID. Then add the **Review Slider block** or the `[elephanta_reviews]` shortcode to any page, post or widget area. You can embed Google reviews on your website without writing any code.

The shortcode works in the Classic Editor, Elementor, Divi, Beaver Builder, WPBakery and any other theme or page builder that supports shortcodes.

= Who is it for? =

* Local businesses such as restaurants, salons, clinics, hotels and shops
* Service businesses that want to show customer testimonials from Google
* Agencies and freelancers who build WordPress sites for clients
* Businesses with several locations, each with its own Google reviews

= Why choose this Google reviews slider? =

* **Lightweight and fast** – vanilla JavaScript with no jQuery and no slider library on the frontend. CSS and JS load only on pages that show the slider.
* **Smart caching** – reviews are cached on your server, so visitors never wait for Google and your API usage stays low. If Google is briefly unreachable, the last fetched reviews are shown.
* **Secure** – all Google requests happen server-side. Your API key is never exposed to visitors.
* **Accessible** – keyboard navigation, screen-reader labels, a pause button for autoplay, and reduced-motion support.
* **SEO friendly** – clean semantic HTML, and you choose the heading tag for the section title.
* **Fully customizable** – colors, borders, radius, padding, shadow, layout and slider behavior, with no CSS required.
* **Translation ready and RTL compatible.**

= Features =

* Google reviews carousel with arrows, dots, swipe and autoplay
* Rating summary with business name, average star rating and total review count
* Cards per view for desktop, tablet and mobile
* Sort reviews by Google's order, newest, oldest, highest rating, lowest rating or random
* Show only reviews with a minimum star rating (for example, 4 stars and up)
* Hide reviews without text
* Show or hide reviewer photo, name, date, star rating and review text
* Exact or relative review dates ("2 weeks ago")
* Limit long reviews to a number of lines with a "Read more" button
* Three card layouts
* Custom section title and description
* Google reviews block for the block editor, and a shortcode for everything else
* Optional review language (for example en, de, fr, pt-BR)
* Multiple locations: `[elephanta_reviews place_id="..."]`
* Manual "Fetch reviews now" button that also tests your connection
* Theme template overrides and developer filters

= How to use =

1. Go to **Elephanta Reviews** in the WordPress admin menu.
2. Add your Google Places API key and your Place ID, then click **Save settings**.
3. Click **Fetch reviews now** to test the connection.
4. Add the **Review Slider for Google Reviews** block to any page, or paste the shortcode `[elephanta_reviews]`.

= Developers =

* Filter `elrs_reviews` – change, filter or reorder the reviews before they are displayed.
* Filter `elrs_template_path` – load a custom template file.
* Template override – copy `templates/reviews.php` to `your-theme/elephanta-review-slider/reviews.php`.

= Important notes =

* The Google Places API returns up to 5 reviews per location. This is a limit set by Google.
* You need a Google Cloud project with the Places API (New) enabled and billing configured. Google offers a monthly free usage allowance. With caching, a typical site makes only a few requests per day.

This plugin is developed and maintained by Elephanta Agency (https://elephantaagency.com/) and is named after our own business.

This plugin is not affiliated with, endorsed by or sponsored by Google LLC. Google and Google Maps are trademarks of Google LLC.

== External services ==

This plugin connects to the **Google Places API (New)**, a service provided by Google LLC, to retrieve your business details and reviews. Without this service the plugin cannot display reviews.

**What is sent and when:** Your Google Place ID, your Google API key and, if configured, a language code are sent from your WordPress server to `https://places.googleapis.com/` in these cases:

* when a page containing the slider is viewed and there are no cached reviews (at most once per cache period, which you choose in the settings), and
* when an administrator clicks "Fetch reviews now" on the settings page.

No information about your site visitors is sent in these requests.

**Reviewer photos:** Reviewer profile photos are loaded by the visitor's browser directly from Google's servers (`googleusercontent.com`). As with any external image, Google may receive the visitor's IP address and browser information. Links to reviewer profiles and to your business on Google Maps open google.com.

* Google Maps Platform Terms of Service: https://cloud.google.com/maps-platform/terms
* Google Privacy Policy: https://policies.google.com/privacy

== Installation ==

1. In your WordPress admin, go to **Plugins → Add New**, search for "Elephanta Review Slider", then install and activate it. Alternatively, upload the plugin folder to `/wp-content/plugins/` and activate it.
2. Go to **Elephanta Reviews** in the WordPress admin menu.
3. Create an API key in the Google Cloud Console with the **Places API (New)** enabled: https://developers.google.com/maps/documentation/places/web-service/get-api-key
4. Find your Place ID: https://developers.google.com/maps/documentation/javascript/examples/places-placeid-finder
5. Enter both values, save, and click **Fetch reviews now**.
6. Add the block or the `[elephanta_reviews]` shortcode to any page.

== Frequently Asked Questions ==

= Why are only 5 reviews shown? =

The Google Places API returns a maximum of 5 reviews per location. The plugin never duplicates reviews to fill the slider.

= Which 5 reviews does Google return? =

Google selects them (usually the most relevant ones). You can re-order them, filter by minimum rating, or hide reviews without text in the settings.

= Is this Google reviews plugin free? =

Yes, the plugin is free. Google's Places API requires a Google Cloud account with billing enabled. Google provides a monthly free usage allowance, and this plugin's caching keeps requests to a minimum.

= Is my API key safe? =

Yes. The key is stored in your WordPress database and is only used in server-to-server requests. It is never printed in your pages or sent to visitors. We also recommend restricting the key to the Places API in Google Cloud.

= How often are reviews updated? =

Every 1, 6, 12 or 24 hours, depending on your settings. You can also click "Fetch reviews now" at any time.

= How do I add Google reviews to my WordPress website? =

Install the plugin, open **Elephanta Reviews** in the admin menu and enter your Google Places API key and Place ID. Click **Fetch reviews now** to test the connection, then add the Review Slider block or the `[elephanta_reviews]` shortcode to a page.

= How do I embed Google reviews in Elementor? =

Add Elementor's Shortcode widget to your page and enter `[elephanta_reviews]`. Divi, Beaver Builder and WPBakery work the same way with their own shortcode, text or code modules.

= Can I use it as a Google reviews widget in a sidebar or footer? =

Yes. Add the Review Slider block or a Shortcode block to any widget area. In a narrow area, set the cards per view to 1.

= Can I change the colors and layout? =

Yes. You can change the card colors, border, corner radius, padding and shadow, choose one of three card layouts, and set how many cards show on desktop, tablet and mobile.

= Can I show reviews from multiple locations? =

Yes. Use `[elephanta_reviews place_id="PLACE_ID"]`, or set the Place ID in the block's sidebar.

= Nothing is displayed on my page. =

Visitors see nothing when the plugin is not configured or Google returns an error, so your page never shows broken content. Log in as an administrator and view the page to see the reason, or check the connection status on the settings page.

= Does it slow down my site? =

No. Reviews are cached, the frontend script is small and has no dependencies, and assets load only where the slider is used.

= Is it accessible? =

Yes. The slider supports keyboard navigation, has labelled controls, hides off-screen slides from screen readers, includes an autoplay pause button, and disables autoplay for visitors who prefer reduced motion.

== Screenshots ==

1. Google reviews slider with the rating summary.
2. Settings: Google connection and connection status.
3. Settings: review and rating summary options.
4. Settings: slider and card style options.
5. Settings: card style, section title and description.

== Changelog ==

= 1.0.0 =
* Initial release on WordPress.org.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
