# The user manual

`en.md` and `es.md` are the plugin's user manual, published on davefx.com. `images/en/` and
`images/es/` hold its screenshots, which are generated, never taken by hand.

None of this ships with the plugin: `.distignore` lists `/docs`, and both the WordPress.org deploy
action and `build-zip.sh` read it (`tests/test-distignore.php` checks it stays that way).

## Keeping it current

The manual describes the plugin as it is. A change that a site owner can see (a new setting, a
renamed label, a new block control, a behaviour that changes) updates, in the same commit:

1. the affected section of **both** `en.md` and `es.md` (and `plugin_version` in their front matter
   when a release goes out);
2. the screenshots, regenerated with `capture.js` below, plus a new entry in its `SHOTS` list if
   the change deserves its own picture;
3. `env/seed.php`, if the screenshot needs data the demo channel doesn't have yet.

After the release, the manual is republished on davefx.com (see the end of this file).

## Regenerating the screenshots

Requirements: Docker, Node, ImageMagick and optipng, and Playwright with its Chromium. This
repository has no browser tests of its own, so `capture.js` borrows Playwright from the Role
Changer repository next door (`../dfx-woo-role-changer-premium/tests/e2e/node_modules`, installed
with `npm --prefix tests/e2e install && npx --prefix tests/e2e playwright install chromium` there),
or from the folder in `PLAYWRIGHT_DIR`. The blocks must be built (`npm run build`), since the
editor screenshots load `build/`.

```sh
# 1. Start the demo site (http://localhost:8947, admin / password). First time only:
#    activate the plugins and install Spanish.
cd docs/manual/env
npx @wordpress/env start
npx @wordpress/env run cli wp plugin activate dfx-feed-for-telegram-channels elementor
npx @wordpress/env run cli wp language core install es_ES
npx @wordpress/env run cli wp language plugin install dfx-feed-for-telegram-channels elementor es_ES
npx @wordpress/env run cli wp rewrite structure /%postname%/
cd -

# 2. Take every screenshot in both languages (seeds the site itself, per language), then
#    resize them to at most 1600 px wide and shrink them losslessly.
node docs/manual/env/capture.js
#    or only some:  node docs/manual/env/capture.js frontend-

# 3. When done, stop it.
(cd docs/manual/env && npx @wordpress/env stop)
```

How it works:

- There is no real bot. `env/dfx-manual-telegram.php` is a mu-plugin that answers every request
  to `api.telegram.org` (`getMe`, `getChat`, `getChatMember`, `getUpdates`, `getFile` and the
  file downloads) from the demo channel that the seed stores in the option `dfx_manual_telegram`,
  and serves the files in `env/media/`. Everything else is the plugin's own code: the seed stores
  the messages by calling the same refresh the background task uses, and photos and stickers go
  through the real media and sticker proxies. Never install that mu-plugin on a real site.
- `env/media/` holds the channel's photos, video thumbnail and stickers. They are drawings made by
  `env/make-media.sh` with ImageMagick (the animated sticker is a hand-written Lottie file,
  gzipped as Telegram's `.tgs`), so the manual shows no real photos. Run it only to change them.
- `env/seed.php` builds the demo site (the Greenway Community Garden / Huerto Vecinal La Vega):
  the plugin's settings with a placeholder token, nine channel posts (text with formatting,
  photos, a video, a still and an animated sticker, an edited post, a post that is then hidden),
  and four pages (the feed shortcode, the browser shortcode, a styled feed block and an Elementor
  page with the feed widget). It takes the language as its argument (`en` or `es`) so the
  channel's posts, the pages and the date format match the manual's language, and it is
  idempotent: it deletes the stored messages and the media cache and starts again.
- `env/capture.js` sets the site and admin language, seeds, logs in and walks through `SHOTS`.
  Each entry is a page, an optional preparation (click Test Connection, open a block's tab,
  search the Elementor panel, open the lightbox) and what to capture. The file name is the
  entry's name: `images/<lang>/<name>.png`.
- `capture.js` reports a shot that fails and carries on with the rest; it exits with an error
  at the end if any failed.

## Publishing on davefx.com

The `davefx.com` ccfarm session publishes it, with a script in the davefx-site repository that
reads `en.md`, `es.md` and `images/` from a release tag of this repository, turns the Markdown into
blocks and updates two child pages of the plugin's page (EN and ES, linked as translations in
Polylang). Its requirements, which this folder follows:

- headings from H2 down (the page title is the H1, so the script drops the Markdown's H1);
- the site shows its own fixed table of contents on the left, so the script drops the
  «Contents» / «Índice» section; keep it in the `.md` anyway, for reading on GitHub;
- each screenshot is laid out next to the paragraph just before it, so always put a screenshot
  right after the paragraph that explains it;
- every table has a header row with clear column names: on mobile, davefx.com shows each row
  as a card labelled with them;
- no text after a nested list inside a list item (a Gutenberg list block can't hold it): put it in
  the item's own sentence or outside the list;
- PNG screenshots up to 1600 px wide, cropped to what matters, with no real personal data, in the
  manual's language, each with descriptive alt text in that language (the site is audited for
  WCAG 2.2 AA);
- no em dashes; «» in Spanish.

Images are cached by Photon and Cloudflare by file name, so the script renames a screenshot that
changed when it uploads it. Tell that session the new tag after each release.
