=== Random Scripture – Bible Verse of the Day ===
Contributors: randomscripture
Tags: bible, bible verse, verse of the day, scripture, christian
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A free daily Bible verse widget for church and personal sites: the verse of the day, a random verse or a verse on a topic, in the BSB, KJV or WEB.

== Description ==

Random Scripture – Bible Verse of the Day adds a daily Bible verse to your WordPress site: the verse of the day, a random verse, or a verse on a topic such as hope, peace, grief or strength. It is made for church, ministry and personal websites, and it is free, with no account and no ads.

* **Verse of the day**: a new verse every day at midnight in your site's time zone.
* **Random verse**: a different verse about every hour.
* **Verse on a topic**: 22 topics, from love and hope to anxiety and grief, plus Christmas, the new year, Valentine's Day, Lent and Easter. The topic's verses take turns, one a day.
* **Three translations**: the Berean Standard Bible (BSB), the King James Version (KJV) and the World English Bible (WEB). All three are in the public domain.
* **Your theme's look**: the verse uses your site's fonts and colours. A small stylesheet adds spacing and a thin line beside the verse, and you can turn it off.
* **Fast and private**: your server fetches the verse and caches it, so pages stay fast and your visitors' browsers never contact another site. No cookies, no tracking, no account and no ads.

Each verse shows its reference, linked to the verse's page on [Random Scripture](https://randomscripture.org/) (where it can be read in context and in the other translations), and a short line naming Random Scripture.

The verses are hand-picked from well-known passages. There is no commentary.

Not on WordPress? The same verses are available as free copy-and-paste code for Squarespace, Wix and other website builders on the [Bible verse widget page](https://randomscripture.org/bible-verse-widget/).

= How to add it =

* **Block editor**: add the "Bible Verse (Random Scripture)" block and choose what to show in the block settings.
* **Shortcode**: `[random_scripture]` shows the verse of the day, `[random_scripture mode="random"]` a random verse, and `[random_scripture mode="topic" topic="hope"]` a verse on a topic. Add `translation="kjv"` or `translation="web"` for those translations.
* **Widget**: in Appearance > Widgets, add "Bible Verse (Random Scripture)" to a widget area.

Topics for the shortcode: love, strength, encouragement, anxiety, comfort, hope, peace, healing, forgiveness, grief, faith, fear, gratitude, depression, stress, loneliness, joy, christmas, new-year, valentines-day, lent, easter.

== External services ==

This plugin shows verses from Random Scripture (https://randomscripture.org/), a free Bible verse website by the same authors. Without it the plugin has nothing to show.

What is sent, and when: when a page with the block, shortcode or widget is shown and no copy is cached, your site's server downloads a small verse file from https://randomscripture.org/data/widget/v1/. That happens about once a day for the verse of the day, once a day for each topic you use and for the list of topics, and about once an hour for the random verse. The block editor and the widget settings also load the list of topics. A request only asks for a file: it sends no information about your visitors, your pages or your users, and the user agent names only the plugin and its version. Like any web server, randomscripture.org sees the IP address of your server.

* About the verse files: https://randomscripture.org/bible-verse-widget/
* Terms of use: https://randomscripture.org/terms/#widget
* Privacy policy: https://randomscripture.org/privacy/#widget

== Installation ==

1. In your dashboard, go to Plugins > Add New Plugin and search for "Random Scripture".
2. Install and activate the plugin.
3. Add the block, the shortcode or the widget where the verse should appear.

== Frequently Asked Questions ==

= When does the verse of the day change? =

At midnight in your site's time zone, which you set in Settings > General.

= Will it slow down my site? =

No. Your server downloads a small verse file only when no copy is cached: about once a day for the verse of the day, for each topic you use and for the list of topics, and about once an hour for the random verse. If Random Scripture can't be reached, the plugin shows the last verse it fetched and waits ten minutes before asking again.

= What if Random Scripture is down? =

The plugin shows the last verse it fetched. If it has never fetched one, it shows nothing, and the rest of your page is not affected.

= Can I change how it looks? =

Yes. The verse uses your theme's fonts and colours, and in the block editor you can change its font size and spacing. To style it entirely in your theme, turn off the plugin's stylesheet with `add_filter( 'random_scripture_load_css', '__return_false' );` and use the `random-scripture` CSS classes.

= Can I remove the line that names Random Scripture? =

That line and the reference link come with each verse from Random Scripture, as part of the service. Please keep them: they show where the verse comes from and help keep the service free.

= Do the verses come with commentary? =

No. The plugin shows the Bible text and its reference only.

= Is it free? =

Yes. There is no paid version, no account and no ads.

= Can I add the verse to a church website that isn't on WordPress? =

Yes. The [Bible verse widget page](https://randomscripture.org/bible-verse-widget/) on Random Scripture has free copy-and-paste code, with steps for Squarespace, Wix and other website builders.

== Screenshots ==

1. The verse of the day on a page, in the theme's own fonts. The reference links to the verse on Random Scripture.
2. The block settings: the verse of the day, a random verse or a verse on a topic, in the BSB, KJV or WEB.

== Changelog ==

= 1.0.0 =
* First release: the verse of the day, a random verse or a verse on a topic, as a block, a shortcode or a widget, in the BSB, KJV or WEB.

== Upgrade Notice ==

= 1.0.0 =
First release.
