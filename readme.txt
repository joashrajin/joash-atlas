=== Joash Atlas ===
Contributors: Joash
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

The child theme of Joey's Atlas for joash.blog.

== Description ==

The design, fonts, contact sheet, flipbook, cockatiel, lightbox captions and most templates are in the parent
theme, Joey's Atlas (folder "joeys-atlas"). See its readme.txt for those. This theme holds what belongs to
joash.blog only:

* The home page: Garden Route, Namibia, KwaZulu-Natal, Spotted, Tips, Projects and About me, between the
  parent's latest posts and its A to Z list. The category sections find their category by slug (garden-route,
  namibia, kwazulu-natal, travel) and show nothing when it is missing or has no posts to show.
* The header, masthead and footer, and the 404 page with the "Where was this?" game.
* Spotted: the animals in the photos of the posts, found through their alt text.
* The GitHub heat map in the footer.
* Sharing images, author details and breadcrumbs for Yoast SEO.

To keep a post at the top of the home page while newer posts come out, open it, click its status in the sidebar and tick
"Sticky".

Editing the home page: change the pattern files rather than the Home template. If the template is saved in the Site
Editor, the patterns are copied into it, and later changes to the files do not show until you use "Reset" on it.

Projects: edit the list at the top of patterns/projects.php. The screenshots are in assets/images/projects.

About me: the text is in patterns/about.php and the photo is the first image on the page with the slug "about-me".
Links to the About, Blog and Spotted pages show only while those pages are published and have no password.

Dates are "4 Dec 2026" in lists and "4 December 2026" on a post, whatever is set under Settings > General
(joash_atlas_date_format() in inc/site.php).

== Installation ==

From version 1 to version 2:

1. Upload joeys-atlas.zip under Appearance > Themes > Add Theme. Do not activate it.
2. Upload joash-atlas.zip there and choose "Replace installed with uploaded".
3. Clear the site's cache. Pages cached before the update look for the fonts in this theme's old folder.

If Joey's Atlas is missing, visitors see "This site is being updated" (status 503) and the dashboard says what to do.

Back to version 1: upload the version 1 ZIP and choose "Replace installed with uploaded", then clear the cache.
Joey's Atlas can stay or be deleted. If you replace the files another way (SFTP, for example), delete the old
folder first, so that no file of version 2 is left, and also run
"wp option update template joash-atlas", or activate another theme and then this one again.

Menus, Spotted covers, Additional CSS and theme settings are kept both ways.

== Spotted and "Where was this?" ==

inc/photo-index.php keeps a list of the photos that show an animal (at most 2,000, newest first) and of all photos of
the posts in the game. It leaves out posts with a password or for subscribers only, hidden blocks, and photos inside blocks it does not know,
because those may be for members only. Add a block that only arranges photos with 'joash_atlas_photo_wrappers'.

WP-Cron builds the list after a published post changes, and once a day while the site has visitors. On a site with
more than 100 posts a page view never builds it: the sections stay hidden until WP-Cron has run. A post that is
made private, gets a password or is deleted disappears from Spotted and the game at once.

Build it by hand: wp cron event run joash_atlas_photos_rebuild (when it is listed), or save any published post.

Spotted (inc/spotted.php) needs a published page with the slug "spotted". Without it, the home strip and the footer
link stay hidden. Tick "Spotted cover" on a photo in the Media Library to show it for its animal on the home page.
Filters: 'joash_atlas_animals', 'joash_atlas_spotted_overrides', 'joash_atlas_museum_posts' and
'joash_atlas_spotted_featured' (animal slug => attachment ID).

Where was this? (inc/where-was-this.php): the places are post slugs in joash_atlas_where_places(). The game needs at
least four that are published.

Photos with a mark from the plugin Stamp My Photos count as the same photo as the original.

== GitHub heat map ==

inc/github.php reads https://github.com/users/joashrajin/contributions from WP-Cron about every 12 hours. No page view
waits for it. The map shows after the first successful fetch and is hidden when no fetch has worked for 14 days.
Refresh by hand: wp cron event run joash_atlas_github_refresh. Filter: 'joash_atlas_github_user'.

== Yoast SEO ==

inc/seo.php uses Yoast's own filters only.

* Sharing images from this site's uploads are 1200px copies from the image CDN with matching width and height. They
  show the whole photo; only a "?resize=" crop in another shape (1200x630, for example) is kept.
* The person the site represents links to the About page, gets a short description when the profile has none, and
  never lists x.com/howtoinc, which Yoast still has stored. JOASH_ATLAS_X_HANDLE is the X handle used instead, also
  for an author without one.
* The breadcrumbs in the schema are the same as the ones on the page.

== Other notes ==

Photos open in WordPress's own lightbox; the theme stops the CoBlocks gallery lightbox, so they do not open twice. The
previous and next arrows come from the Gutenberg plugin. Check that WordPress has them before turning that plugin off.

== Copyright ==

Joash Atlas WordPress Theme, (C) 2026 Joash.
Joash Atlas is distributed under the terms of the GNU GPL v2 or later.

== Resources ==

Project screenshots (assets/images/projects/*.webp) and screenshot.png
Copyright 2026 Joash. Screenshots of the author's own apps and site.
License: GPLv2 or later, https://www.gnu.org/licenses/gpl-2.0.html
Not covered by that license: the lion photo in screenshot.png (copyright Joash, all rights reserved) and the shop
product pictures in healthycare-tracker.webp (they belong to their owners).

== Changelog ==

= 2.0.0 =
* The theme is now a child theme of Joey's Atlas and needs it. joash.blog looks the same.
* Spotted, the home strip and the game leave out posts with a password, hidden photos and photos in blocks that may be for members only.
* A post that is made private, gets a password or is deleted disappears from them at once.
* The photo list no longer slows down or breaks a site with thousands of posts, and is built once at a time.
* Spotted works without pretty permalinks, shows the Museum switch only when there are museum and wild photos, and always shows the photo from the post.
* The game reads its photos and links only from the theme itself.
* The About photo and the links to the About and Blog pages show only while those pages are published.
* Switching to another theme removes the stored photo lists.
* Works with the plugin Stamp My Photos.

= 1.2.15 =
* Body text: Literata now comes in its cut for body text. The theme used the 72pt cut, made for very large headlines, whose thin strokes looked faint, most of all on Android. Normal, bold and italic text now come from the same cut.
* The font family is called "Literata Text", so WordPress.com no longer adds its own bold from Google Fonts, which did not match and was an extra 85 KB. The old Literata72pt-*-latin files stay for this release, for pages cached before the update. Font copies under the names from before 1.2.12 are removed.

= 1.2.14 =
* Code samples: long lines scroll inside the code box. Before, they made the whole page scroll sideways on phones. Code also shows its characters as typed, such as -> instead of an arrow.

= 1.2.13 =
* Home: a sticky post ("Stick to the top of the blog" in the post settings) stays at the top of the home page, labelled "Featured post", while newer posts come out. The newest post then moves to Recent posts. Without a sticky post the top is the newest post, as before.

= 1.2.12 =
* Fonts: the Latin subset files have new names, so WordPress.com's cache stops sending browsers the old full-size fonts (about 250 KB less on every first visit). Copies under the old names stay for this release, for pages cached before the update.
* Home: the latest-post photo keeps its space on phones and tablets while it loads, so the text below no longer jumps (CLS 0.11 to 0.26 down to 0).
* Posts: VideoPress, YouTube and Vimeo players in a post always load lazily, including the first two.
* Sharing images: og:image and twitter:image from this site are 1200px CDN copies (about 130 to 300 KB instead of up to 1.8 MB), with matching width and height. The whole photo is shared in its own shape unless a different-shaped ?resize= crop was chosen.
* Author: the byline links to the About page; in the schema the Person links to the About page, has a short description and no longer lists the dead @howtoinc X profile.
* X: twitter:site, twitter:creator and the Person's sameAs use @joashr8 instead of the dead @howtoinc (JOASH_ATLAS_X_HANDLE in inc/seo.php). This overrides the Yoast profile, so change the constant if the handle changes.
* Breadcrumbs: the BreadcrumbList schema follows the visible breadcrumbs, and Uncategorized is never used when a post has another category.

= 1.2.11 =
* Cockatiel: he now perches in the compact header too, so he is on every post, page, archive, search, 404 and Spotted page, not only the home page. On wide screens he stands on the header's bottom rule just right of the wordmark, facing it; below 900px wide he stands at the right end of the menu grid's top line. He grows a little with larger text, up to a cap. Where the menu fills the row or wraps onto its own line (about 901 to 992px wide, or with very large text) he is not shown. The header's height and layout are unchanged, including in the Site Editor.

= 1.2.10 =
* Photo matching (Spotted, photo links, lightbox caption, flipbook) ignores the Joash Watermark plugin's "-wm" file suffix and WordPress's "-rotated" suffix, so watermarked copies are still recognised as the same photo.

= 1.2.9 =
* Footer shows both credits: "Proudly powered by WordPress · Hosted by WordPress.com".

= 1.2.8 =
* Footer credit reads "Hosted by WordPress.com" and links to WordPress.com.

= 1.2.7 =
* Cockatiel: the perched bird now faces left, towards the tagline and the page, with his tail sloping down to the right onto the rule; his eyes and head still follow the pointer. On narrow screens the tagline stops short of his beak, and he stays on the rule.
* Flying cockatiel: once you scroll past the first screen of a long page (2.5 screens or more), his twin flies along a faint dashed track at the right edge of the window, marking how far down the page you are. He flaps while the page scrolls, glides when it stops, and turns head up or head down with the scroll. He turns only after a deliberate change of direction, not on small nudges. Decorative only; hidden below 1000px wide (where there is no room beside the page) and in print; with reduced motion he neither flaps nor swings round.

= 1.2.6 =
* Posts: a heading straight above a gallery or wide image lines up with the photos' left edge instead of the text column.

= 1.2.5 =
* Spotted: the lion is locked in first place on the home strip and leads the Spotted page buttons (filter 'joash_atlas_spotted_lead'). Animals with a ticked Spotted cover always get a place on the strip; with more covers than places, the most recently ticked win.

= 1.2.4 =
* Spotted: new animals for the Kgalagadi post (lion, leopard, cheetah, hyena, jackal, meerkat, ground squirrel, fox, honey badger, springbok, gemsbok, reptiles) and more bird and antelope names. Big cats split into lion, leopard and cheetah.
* Where was this?: Kgalagadi added as a place once its post is published.

= 1.2.3 =
* Removed the rate card from the home page.

= 1.2.2 =
* Spotted cover: tick a photo in the Media Library to show it for its animal on the home page.

= 1.2.1 =
* Cockatiel redrawn closer to the real bird (swept-back crest, small eye, long tail, toes round the rule) and he now stands on the menu rule.
* Rate card reads as one printed line, "Fix your Wi-Fi · R50 · cash only"; the lever is gone and the jackpot feathers look like feathers.
* Spotted shows each place once as a heading over its photos; the home strip shows plain counts and better default photos.
* The lightbox caption no longer covers the bottom of the photo; lightbox buttons are 44px.
* "Where was this?" deals a random first photo, reads the answer with the "Another photo" button, and its data is smaller.
* Flipbook galleries keep 4:3 photos before the script runs; Play stops when the button loses focus.
* The GitHub map crops to whole weeks on phones, is a little smaller on desktop, and hides itself if its data is more than 14 days old.
* The photo index is stored more compactly and rebuilt in the background after a published post changes.
* Responsiveness: the current menu item shows on category archives, cards and headings fit at 200% text, section heads are left-aligned on phones, portrait VideoPress videos keep their shape, larger tap targets for menus, breadcrumbs and section links, a smaller masthead in phone landscape, wide About page titles, and WordAds units stay in the reading column.

= 1.2.0 =
* Cockatiel on the masthead, rate card slot machine, photo links and lightbox caption, Spotted page and home strip, "Where was this?" on the 404 page, Flipbook gallery style and a GitHub heat map in the footer.
* Lighter fonts (Latin subset), better image sizes, and related "More posts" on single posts.

= 1.1.0 =
* Quiet, scroll-linked motion (CSS only): the Garden Route road draws in, its stops appear in turn and a small bakkie drives along it; section rules draw in; gallery photos rise into place; a reading-progress line on posts; gentle hover states on cards. All of it is off with reduced motion.

= 1.0.2 =
* Sky blue and cobalt replace the pink accents.

= 1.0.0 =
* First release.
