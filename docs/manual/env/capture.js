#!/usr/bin/env node
/**
 * Takes every screenshot of the manual, in English and Spanish, from the wp-env site that
 * seed.php prepares. See docs/manual/README.md for the whole procedure.
 *
 *   node docs/manual/env/capture.js            # every shot, both languages
 *   node docs/manual/env/capture.js settings   # only shots whose name contains "settings"
 *
 * Each shot is one entry of SHOTS: where to go, what to do there, and what to capture. The file
 * name is the entry's name, so the manual's Markdown refers to images/<lang>/<name>.png.
 */

const path = require('path');
const { execSync } = require('child_process');

// This repository has no browser tests of its own: Playwright comes from PLAYWRIGHT_DIR, or from
// the Role Changer repository next door, whose e2e suite installs it.
const PLAYWRIGHT_DIR = process.env.PLAYWRIGHT_DIR || path.join(__dirname, '../../../../dfx-woo-role-changer-premium/tests/e2e/node_modules');
const { chromium } = require(path.join(PLAYWRIGHT_DIR, '@playwright/test'));

const BASE = process.env.WP_URL || 'http://localhost:8947/';
const ENV_DIR = __dirname;
const OUT = path.join(__dirname, '..', 'images');
const only = process.argv[2] || '';

function wp(cmd) {
  return execSync(`npx -y @wordpress/env run cli wp ${cmd}`, { cwd: ENV_DIR, stdio: ['ignore', 'pipe', 'ignore'] }).toString().trim();
}

// Re-seeded per language, so the channel's posts and the pages match the manual's language.
let ids = {};
const seed = (lang) => {
  ids = JSON.parse(wp(`eval-file wp-content/plugins/dfx-feed-for-telegram-channels/docs/manual/env/seed.php ${lang}`).split('\n').pop());
};

/** Clip from the top of one element to the top (or bottom) of another, full content width. */
async function clipBetween(page, from, to, { toBottom = false, pad = 12 } = {}) {
  const a = await page.locator(from).first().boundingBox();
  const b = await page.locator(to).first().boundingBox();
  const content = await page.locator('#wpbody-content').boundingBox();
  const top = a.y - pad;
  const bottom = (toBottom ? b.y + b.height : b.y) + pad;
  return { x: content.x, y: top, width: content.width, height: bottom - top };
}

/** The block editor without its welcome guide, with a block selected and its settings open. */
async function editorWithBlock(page, tab) {
  await page.waitForFunction(() => window.wp && wp.data && wp.data.select('core/block-editor').getBlocks().length > 0, null, { timeout: 60_000 });
  await page.evaluate(() => {
    wp.data.dispatch('core/preferences').set('core/edit-post', 'welcomeGuide', false);
    wp.data.dispatch('core/preferences').set('core', 'fixedToolbar', false);
    const block = wp.data.select('core/block-editor').getBlocks()[0];
    wp.data.dispatch('core/block-editor').selectBlock(block.clientId);
    wp.data.dispatch('core/edit-post').openGeneralSidebar('edit-post/block');
  });
  await page.waitForSelector('.dfxfftc-tabs');
  if (tab) {
    await page.locator(`.dfxfftc-tabs .tab-${tab}`).click();
    await page.locator(`.dfxfftc-tabs .tab-${tab}.is-active`).waitFor();
  }
  // Every panel of the tab open, so the screenshot shows all its settings.
  for (const toggle of await page.locator('.dfxfftc-tabs .components-panel__body:not(.is-opened) > h2 > button').all()) {
    await toggle.click();
  }
  // The preview in the canvas is rendered by the server; wait for it and for its photos.
  const canvas = page.frameLocator('iframe[name="editor-canvas"]');
  await canvas.locator('.dfxfftc-message').first().waitFor({ timeout: 60_000 }).catch(() => {});
  const frame = page.frame({ name: 'editor-canvas' });
  if (frame) {
    await frame.waitForFunction(() => [...document.querySelectorAll('.dfxfftc img')].every((img) => img.complete && img.naturalWidth > 0), null, { timeout: 30_000 }).catch(() => {});
    // The floating block toolbar would cover the page title.
    await frame.addStyleTag({ content: '.block-editor-block-list__block.is-selected { outline: none !important; } .block-editor-block-list__block.is-selected::after { display: none !important; }' });
  }
  await page.addStyleTag({ content: '.block-editor-block-contextual-toolbar, .block-editor-block-popover { display: none !important; }' });
  // A tab taller than the window scrolls inside the sidebar, and a screenshot of it comes out
  // garbled: make the window tall enough for the whole tab.
  if (tab) {
    const height = await page.locator('.block-editor-block-inspector').evaluate((el) => el.scrollHeight);
    await page.setViewportSize({ width: 1440, height: Math.max(1000, Math.ceil(height) + 400) });
  }
  await page.waitForTimeout(1500);
}

const SHOTS = [
  {
    name: 'settings',
    url: 'wp-admin/admin.php?page=dfxfftc',
    clip: (page) => clipBetween(page, '.wrap h1', 'p.submit', { toBottom: true }),
  },
  {
    name: 'settings-test',
    url: 'wp-admin/admin.php?page=dfxfftc',
    prepare: async (page) => {
      await page.click('#dfxfftc-test-btn');
      await page.locator('#dfxfftc-test-result strong').first().waitFor();
    },
    clip: (page) => clipBetween(page, 'h3 >> nth=0', '#dfxfftc-test-result', { toBottom: true }),
  },
  {
    name: 'settings-reload',
    url: 'wp-admin/admin.php?page=dfxfftc',
    prepare: async (page) => {
      await page.click('#dfxfftc-reload-btn');
      await page.locator('#dfxfftc-reload-result span[style*="green"]').waitFor({ timeout: 60_000 });
    },
    clip: (page) => clipBetween(page, 'h3 >> nth=1', 'ul >> nth=-1', { toBottom: true }),
  },
  {
    name: 'more-plugins',
    url: 'wp-admin/admin.php?page=dfxfftc&tab=more-plugins',
    locator: '#wpbody-content > .wrap',
  },
  {
    name: 'messages-list',
    url: () => `wp-admin/edit.php?post_type=dfxfftc_message&channel_filter=${encodeURIComponent(ids.channel)}`,
    // Row actions normally appear on hover: show them on the first row, as when the mouse is over it.
    prepare: (page) => page.addStyleTag({ content: '#the-list tr:first-child .row-actions { left: 0 !important; position: static !important; }' }),
    // The top of the list, down to the fifth message: enough to show a hidden one and the media icons.
    clip: (page) => clipBetween(page, '.wrap h1', '#the-list tr:nth-child(5)', { toBottom: true }),
  },
  {
    name: 'block-settings',
    url: () => `wp-admin/post.php?post=${ids.block}&action=edit`,
    viewport: { width: 1440, height: 1000 },
    waitUntil: 'load',
    prepare: (page) => editorWithBlock(page, null),
  },
  {
    name: 'block-styles',
    url: () => `wp-admin/post.php?post=${ids.block}&action=edit`,
    viewport: { width: 1440, height: 2000 },
    waitUntil: 'load',
    prepare: (page) => editorWithBlock(page, 'block-styles'),
    locator: '.block-editor-block-inspector',
  },
  {
    name: 'block-message-styles',
    url: () => `wp-admin/post.php?post=${ids.block}&action=edit`,
    viewport: { width: 1440, height: 2000 },
    waitUntil: 'load',
    prepare: (page) => editorWithBlock(page, 'message-styles'),
    locator: '.block-editor-block-inspector',
  },
  {
    name: 'elementor-widgets',
    url: () => `wp-admin/post.php?post=${ids.elementor}&action=elementor`,
    viewport: { width: 1440, height: 1000 },
    prepare: async (page) => {
      await page.waitForSelector('#elementor-panel-elements-search-input', { timeout: 120_000 });
      await page.fill('#elementor-panel-elements-search-input', 'telegram');
      await page.waitForTimeout(800);
      const preview = page.frameLocator('#elementor-preview-iframe');
      await preview.locator('.dfxfftc-message').first().waitFor({ timeout: 60_000 }).catch(() => {});
      await page.addStyleTag({ content: '#elementor-navigator, .e-notice, .elementor-introduction, .dialog-widget, #elementor-try-safe-mode, .announcements-container { display: none !important; }' });
      await page.waitForTimeout(1500);
    },
  },
  {
    name: 'frontend-feed',
    url: () => `?page_id=${ids.feed}`,
    guest: true,
    viewport: { width: 1280, height: 2400 },
    clip: (page) => clipFrontend(page, '.dfxfftc'),
  },
  {
    name: 'frontend-block',
    url: () => `?page_id=${ids.block}`,
    guest: true,
    viewport: { width: 1280, height: 2000 },
    clip: (page) => clipFrontend(page, '.dfxfftc'),
  },
  {
    name: 'frontend-browser',
    url: () => `?page_id=${ids.browser}`,
    guest: true,
    viewport: { width: 1280, height: 1400 },
    clip: async (page) => {
      const c = await clipFrontend(page, '.dfxfftc-browser');
      return { ...c, height: Math.min(c.height, 1100) };
    },
  },
  {
    name: 'frontend-lightbox',
    url: () => `?page_id=${ids.feed}`,
    guest: true,
    viewport: { width: 1280, height: 800 },
    prepare: async (page) => {
      await waitForMedia(page);
      // The harvest photo: the first image is the workshop video's thumbnail.
      await page.locator('.dfxfftc-media img:not([alt*="sticker"])').nth(1).click();
      await page.waitForTimeout(800);
    },
  },
];

/** A front-end element with its page title above it, and some margin around. */
async function clipFrontend(page, selector) {
  await waitForMedia(page);
  const title = await page.locator('h1').first().boundingBox();
  const el = await page.locator(selector).first().boundingBox();
  const left = Math.min(title.x, el.x) - 24;
  const right = Math.max(title.x + title.width, el.x + el.width) + 24;
  return { x: Math.max(0, left), y: title.y - 24, width: right - Math.max(0, left), height: el.y + el.height - title.y + 48 };
}

/** Every image and animated sticker loaded (they come through the plugin's media proxy). */
async function waitForMedia(page) {
  await page.waitForFunction(() => [...document.querySelectorAll('.dfxfftc img')].every((img) => img.complete && img.naturalWidth > 0), null, { timeout: 30_000 }).catch(() => {});
  await page.waitForFunction(() => [...document.querySelectorAll('.dfxfftc-sticker-container')].every((c) => c.querySelector('svg, canvas')), null, { timeout: 30_000 }).catch(() => {});
  await page.waitForTimeout(500);
}

const LANGS = {
  en: { locale: 'en_US' },
  es: { locale: 'es_ES' },
};

// Admin notices from WordPress and Elementor are not part of what the manual explains.
const HIDE_NOISE = `
  #wpbody-content > .notice, #wpbody-content > .update-nag, #wpbody-content > .error,
  .wrap > .notice, .e-notice, #screen-meta-links { display: none !important; }
`;

let failed = 0;

(async () => {
  const browser = await chromium.launch();

  for (const [lang, t] of Object.entries(LANGS)) {
    wp(`option update WPLANG ${lang === 'en' ? '""' : t.locale}`);
    seed(lang);
    wp(`user meta update admin locale ${t.locale}`);

    const context = await browser.newContext({ viewport: { width: 1280, height: 2000 }, deviceScaleFactor: 2 });
    const page = await context.newPage();

    await page.goto(BASE + 'wp-login.php');
    await page.fill('#user_login', 'admin');
    await page.fill('#user_pass', 'password');
    await page.click('#wp-submit');
    await page.waitForURL(/wp-admin/);

    for (const shot of SHOTS.filter((s) => s.name.includes(only))) {
      const target = shot.guest ? await (await browser.newContext({ viewport: shot.viewport, deviceScaleFactor: 2, locale: t.locale })).newPage() : page;

      if (shot.viewport && !shot.guest) await target.setViewportSize(shot.viewport);

      try {
        await target.goto(BASE + (typeof shot.url === 'function' ? shot.url() : shot.url), { waitUntil: shot.waitUntil || 'networkidle', timeout: 120_000 });
        await target.addStyleTag({ content: HIDE_NOISE });
        if (shot.prepare) await shot.prepare(target, t);
      } catch (err) {
        // One broken screen shouldn't cost the rest: report it and go on.
        console.error(`FAILED ${lang}/${shot.name}.png: ${err.message.split('\n')[0]}`);
        failed++;
        if (shot.viewport && !shot.guest) await target.setViewportSize({ width: 1280, height: 2000 });
        if (shot.guest) await target.context().close();
        continue;
      }

      // No focus rings: a field WordPress auto-focuses would stand out for no reason.
      await target.evaluate(() => document.activeElement && document.activeElement.blur && document.activeElement.blur());
      // The mouse away from everything: at (0, 0) it would open the admin bar's WordPress menu.
      const vp = target.viewportSize();
      await target.mouse.move(vp.width - 5, vp.height - 5);

      const file = path.join(OUT, lang, `${shot.name}.png`);

      if (shot.locator) {
        await target.locator(shot.locator).first().evaluate((el) => { el.style.padding = '12px'; });
        await target.locator(shot.locator).first().screenshot({ path: file });
      } else if (shot.clip) {
        await target.screenshot({ path: file, clip: await shot.clip(target, t), fullPage: true });
      } else {
        await target.screenshot({ path: file });
      }

      if (shot.viewport && !shot.guest) await target.setViewportSize({ width: 1280, height: 2000 });
      if (shot.guest) await target.context().close();
      console.log(`${lang}/${shot.name}.png`);
    }

    await context.close();
  }

  // Leave the site as the next seed expects it.
  wp('user meta update admin locale en_US');
  wp('option update WPLANG ""');

  await browser.close();

  // davefx.com shows the manual 42rem (~672 px) wide, 80rem for alignwide images: up to 1600 px is sharp on retina and no
  // heavier than it needs to be. Then shrink losslessly.
  const images = path.join(OUT, '*', '*.png');
  execSync(`mogrify -resize '1600x>' ${images}`);
  execSync(`optipng -quiet -o2 ${images}`);

  if (failed) {
    console.error(`${failed} screenshot(s) failed`);
    process.exit(1);
  }
})().catch((err) => {
  console.error(err);
  process.exit(1);
});
