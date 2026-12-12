=== Linvara – Multilingual & AI Translation ===
Contributors: masayagh
Tags: multilingual, translation, translate, ai translation, language switcher
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.6.8
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Make your site multilingual without duplicate posts. Free manual translation, optional AI, translated URLs and a language switcher.

== Description ==

Linvara makes a WordPress site multilingual without duplicating it. Your posts, pages, and settings stay exactly as they are — the single source of truth — and Linvara stores each translation next to the original, then swaps it in when a visitor reads the site in another language. Everything below works entirely on your own server, with no account and no external service.

= Free to use, paid only for hosted AI =

The plugin is free and complete. Every translation feature on this page — the boards, the editor, language URLs, SEO tags, the switcher — works without an account and without a time limit. You translate by hand, or connect and use your own OpenAI or Anthropic key.

Paid plans add Linvara's hosted AI translation, with a monthly word allowance, and the add-ons for other plugins:

* **Free** — 1 website, unlimited manual translation, your own AI key, the free TranslatePress migration add-on.
* **Starter** — $9/month or $90/year. 50,000 AI words a month, 1 website. Adds the Elementor and SEO add-ons.
* **Pro** — $19/month or $190/year. 200,000 AI words a month, 3 websites. Adds the WooCommerce and ACF add-ons.
* **Agency** — $59/month or $590/year. 1,000,000 AI words a month, 10 websites. Everything in Pro.

Extra word packs are available for any plan. See https://www.lingowp.com/#pricing for current prices.

= What makes Linvara different =

* **No duplicate posts.** Most multilingual plugins clone every post per language, so you end up managing three copies of every page, menu, and category. Linvara keeps one canonical post and stores translations in its own tables keyed to the original text. Delete the original and its translations go with it; edit the original and the changed sentences are flagged for re-translation while the rest stay translated.
* **Finds translatable text for you, across everything.** Instead of asking you to register strings, Linvara discovers them: post titles and content (block by block, table cell by table cell), categories and tags, custom fields (including nested and repeater-style values), author bios, site title and tagline, widgets, theme customizer text, text stored inside block settings such as Search button labels and Navigation items, plus theme-rendered text that appears on the page but lives in no post at all. It all lands on one board, in one place.
* **Plugin and theme strings included.** The text your theme and plugins output through WordPress's translation functions gets its own board. Fetch WordPress.org's existing language pack for a plugin and translate only the strings it missed, import and export standard PO files, and see how much of each plugin is still untranslated — no separate translation-editor plugin needed.
* **An editor that cannot break your markup.** Links, bold text, and shortcodes inside a sentence become numbered placeholders while you translate, so word order is free but the tags and shortcodes are always rebuilt from the original. A translation with a missing or misplaced placeholder is rejected before it saves.
* **Translate once, apply everywhere.** Translations are keyed to the text itself, so a sentence that appears in ten places is translated once.
* **Language-aware frontend, done in the plugin.** Language-prefixed URLs, translated internal links, `hreflang` tags, the page's `lang` and `dir` attributes for RTL languages, localized dates and numbers, optional browser-language and cookie-based redirects, and a per-language fallback chain so a missing translation shows the next best language instead of nothing.
* **A switcher you can drop anywhere.** A dropdown, inline, or list switcher with flag icons, available as a shortcode, a template function, and a filterable link array for building your own. The dropdown works without JavaScript.
* **AI is optional and never required.** If you connect to Linvara Cloud, you can translate with Linvara's hosted models or bring your own OpenAI or Anthropic key. The plugin itself contains no translation engine and never contacts any service until an administrator chooses to connect.

Add-ons for Elementor, WooCommerce, Advanced Custom Fields, and the major SEO plugins extend discovery to their content through public hooks; they are separate plugins, not bundled here.

Connecting to Linvara Cloud is optional and never automatic. During setup, an administrator chooses "Connect to Linvara Cloud" or "Continue without connecting"; the connection can also be made later from the Workspace or Account page. Connecting enables AI translation, provider-key management, licensing, billing, and account management. An administrator can fully disconnect at any time from the Account page's Danger zone; disconnecting disables all cloud features until reconnected, and does not affect any manually translated content.

The Insights screen is an intentional preview of a possible future feature. Opening it does not submit demand data. For a connected site, its “Notify me at launch” button voluntarily submits the fixed product-interest code `feature_interest:translangs_insights` through the support suggestion service. The plugin does not include an email address in that request; the service associates it with the authenticated license owner, falling back to the site administrator email.

= External services =

Linvara Cloud is hosted at https://cloud.lingowp.com and provides optional account, AI translation, provider-key, billing, and authenticated support-suggestion services.

When an administrator clicks "Connect to Linvara Cloud", the site domain and WordPress administrator email address are sent to create the site connection. No request is made to Linvara Cloud before that click, other than an unauthenticated reachability check during setup that sends no site data. AI translation requests send the selected source text, source and target languages, and grouping identifiers, and only when an administrator explicitly requests AI translation. Provider keys entered by an administrator are sent for provider validation and encrypted storage. Billing and account actions send the information necessary to perform the requested action. Clicking “Notify me at launch” sends the legacy backend code `feature_interest:translangs_insights` with the site's existing authentication and domain headers. It does not send an email address in the request body. An administrator can disconnect entirely at any time from the Account page's Danger zone, which stops all further requests to Linvara Cloud until reconnected.

Local manual translation works fully without Linvara Cloud; disconnecting does not affect it.

Linvara Cloud Terms of Service: https://www.lingowp.com/legal/terms-of-service/
Linvara Cloud Privacy Policy: https://www.lingowp.com/legal/privacy-policy/
Refunds policy: https://www.lingowp.com/legal/refunds-policy/
Legal notice: https://www.lingowp.com/legal/legal-notice/

Linvara can also contact WordPress.org language-pack APIs when an administrator explicitly requests an available translation package for an installed theme or plugin.

= Human-readable source =

The plugin ships two compiled bundles. The human-readable JavaScript and CSS source of both is included in this package:

* `assets/admin/build/` (the admin screens) is built with `@wordpress/scripts` (webpack) from the `admin-ui/` directory, using `webpack.config.js` and `postcss.config.js`.
* `assets/switcher/build/` (the front-end language switcher, `switcher.js` and `switcher.css`) is built with Vite from the `assets/switcher/src/` directory, using `vite.config.mjs`. It bundles the third-party library Floating UI (`@floating-ui/dom` 1.8.0, MIT license, https://github.com/floating-ui/floating-ui) to position the dropdown.

`package.json` and `package-lock.json` list every build tool and dependency with its exact version.

= Bundled PHP libraries =

`vendor/` holds the PHP libraries the plugin runs with, installed by Composer from `composer.json` and `composer.lock`: Action Scheduler (background jobs), and Masterminds HTML5 (HTML parsing). Their licenses are listed in `THIRD-PARTY-NOTICES.txt`.

To reproduce both bundles from that source, with Node.js 20 or newer, run from the plugin directory:

`npm ci`
`npm run build`

That runs `wp-scripts build admin-ui/index.js --output-path=assets/admin/build` followed by `vite build`, and writes the same files shipped here.

== Installation ==

1. Upload the `linvara` folder to `/wp-content/plugins/`, or install it through the WordPress Plugins screen.
2. Activate Linvara.
3. Open Linvara in wp-admin and choose the source and target languages.
4. Choose whether to connect to Linvara Cloud (for AI translation, billing, and account features) or continue without connecting. You can connect later from the Workspace or Account page, and disconnect anytime from Account → Danger zone.

== Frequently Asked Questions ==

= Is Linvara really free? =

Yes. Manual translation of everything Linvara finds, on any number of languages, is free with no time limit and no account. You only pay if you want Linvara's hosted AI to translate for you.

= What do the paid plans add? =

A monthly allowance of hosted AI translation, more websites per licence, and add-ons for Elementor, SEO plugins (Starter), WooCommerce and Advanced Custom Fields (Pro and Agency). All plans include the full workspace and unlimited manual translation.

= What counts as a word? =

Each word of source text that Linvara's hosted AI translates into one language counts once. Manual translations and translations made with your own AI key never count.

= What happens when I run out of AI words? =

AI translation pauses until the next month or until you add a word pack. Your translations stay published, and manual translation keeps working.

= Can I cancel, and what happens to my translations? =

Yes, at any time. Plans are paid through PayPal, so you cancel the subscription from your PayPal account. Every translation is stored in your own WordPress database, so nothing is removed when a plan ends. Refunds follow the refunds policy: https://www.lingowp.com/legal/refunds-policy/

= I use TranslatePress. Can I switch? =

Yes. The free TranslatePress Migration add-on imports your existing TranslatePress translations in the background. Download it from Account → Integrations.

= Does Linvara require a cloud account? =

No. Local manual translation works fully without using any Linvara Cloud feature. The site never connects on its own: an administrator chooses to connect during setup or later from the Workspace or Account page, and can fully disconnect at any time from the Account page.

= When is content sent to Linvara Cloud? =

The site domain and administrator email are sent only when an administrator clicks "Connect to Linvara Cloud". Translation text is sent only when an administrator explicitly requests AI translation. An administrator can disconnect entirely at any time from the Account page's Danger zone.

= How are Linvara add-ons (Elementor, WooCommerce, ACF, SEO) installed? =

Like any other plugin, by you, through WordPress's own Plugins screen. Account → Integrations only shows which add-ons your plan includes for the plugins active on your site and which are already installed. Free migration add-ons (for sites moving from another translation plugin) show a Download link to a zip you then upload under Plugins → Add New yourself. Linvara itself never downloads, installs, or updates any code.

= Does the Insights preview track visitors? =

No. The preview contains illustrative placeholders. On a connected site, clicking “Notify me at launch” sends a fixed Insights-interest code through the authenticated support service; no visitor data or frontend-supplied email address is included.

== Screenshots ==

1. The content board: every text of the site, with how much of each language is done.
2. Translating a row by hand. The row is marked Ready once saved.
3. Each language's menu: translate everything with AI, publish, or change its settings.
4. The language switcher in a shop's header.
5. The same home page in French, with its translated menu and buttons.
6. Setup: search and add the languages you need.

== For developers ==

Linvara exposes a small template API for building your own language switcher.

`lingowp_get_language_links( array $args = [] )` returns the current page's URL
in every enabled language, as an array of rows with keys `code`, `slug`, `url`
(absolute), `native_name`, `english_name`, `dir` (`ltr`/`rtl`), `region` (ISO
region from the locale, or empty), `flag_url` (bundled flag SVG, or empty when
none maps), `is_source`, and `current`. Values are raw — escape at output. It
runs no database query and is memoized per request. Args: `hide_current`
(bool), `include` (array of locale codes), `order` (`settings`, `alpha`, or an
explicit array of codes).

`lingowp_get_switcher( array $args = [] )` returns the bundled switcher markup;
`lingowp_switcher( array $args = [] )` echoes it. Args: `display` (`native`,
`english`, `code`), `layout` (`dropdown`, `inline`, `list`), `flags` (`true`,
`false`, or `only` — default `true` for `dropdown`, `false` otherwise; `only`
keeps the label for screen readers), `flag_fallback` (`globe`, `code`, `none`
— shown when a language has no bundled flag), `size` (`lg` default, `md`, `sm`),
`shadow` (`true` default; `false` removes the control's drop shadow),
`hide_current`, `label` (the wrapper's aria-label), `id`, `class`, `include`,
`order`.

The dropdown is a native `<details>` element and works without JavaScript; a
small bundled script adds `aria-expanded`, close-on-Escape / click-outside, and
arrow-key navigation when it loads.

The `[lingowp_language_switcher]` shortcode accepts the same attributes (as
strings; `include`/`order` take a comma-separated list) and works in every page
builder.

Filter `lingowp_language_links` ( `array $links`, `array $args` ) to reorder,
relabel, or drop languages once for every switcher surface at the same time.

Language-prefixed URLs require pretty permalinks (Settings → Permalinks).

== Privacy ==

Linvara adds suggested disclosure text to WordPress's Privacy Policy Guide. Site owners remain responsible for adapting that text to their configuration and publishing an accurate privacy policy.

== Changelog ==

= 1.6.8 =

* Network Activate on a multisite network now sets up the current site only; every other site sets itself up on its first load, so activation no longer loops over the whole network in one request.
* The Plugins & Themes board finds translatable strings with PHP's own tokenizer. PHP Parser and the Gettext libraries are no longer bundled, and scanning is about 13 times faster.
* Every database query is written out in full, with values only through placeholders. Tables are created with dbDelta().

= 1.6.7 =

* Linvara now activates on every supported database. Where foreign keys are not available (WordPress tables on MyISAM, or a host that refuses them), it runs without them; the only difference is that deleting a post, term, option or user then leaves its translations in place. Site Health explains this when it applies.
* Database queries pass every table and column name through WordPress's identifier placeholder.
* The release archive no longer includes command-line scripts from bundled libraries.

= 1.6.6 =

* Security: translation file paths for plugins and themes are now built only from validated values (type, text domain and locale), so a crafted request can no longer write outside wp-content/uploads/linvara/.
* Translated titles, excerpts and author bios are escaped where Linvara returns them.

= Earlier versions =

* 1.6.0 – 1.6.5: translated image alt text and other HTML attributes, language sitemaps, one release archive with the full source.
* 1.5.x: new language switcher with design options, WordPress in a subfolder, TranslatePress migration.
* 1.3.1 – 1.4.1: first marketplace release; connecting to Linvara Cloud became an explicit choice.

The full history is on GitHub: https://github.com/aminesayagh/lingowp/releases
