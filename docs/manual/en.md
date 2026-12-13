---
title: "DFX Feed for Telegram Channels: the manual"
plugin_version: 2.1.3
language: en
translation: es.md
---

# DFX Feed for Telegram Channels: the manual

This plugin copies the posts of a Telegram channel into your WordPress site and shows them wherever you want: in a page, in a sidebar, inside an Elementor design. You keep posting in Telegram as always (it's where your people already are), and the website follows on its own, photos and stickers included.

It does it through a Telegram bot that you create and that belongs only to you. The bot sits in your channel as an administrator, receives every new post, and the plugin stores each one in WordPress. From then on your site doesn't depend on Telegram to show them: they're yours, in your own database.

I wrote this manual for version 2.1.3. Everything in it is in the free version from WordPress.org; there is no paid version.

The screenshots come from a demo site, the Greenway Community Garden, whose channel announces work days, harvests and the odd change of gate code. Your channel will talk about other things, but the screens will be the same.

## Contents

1. [Installation](#installation)
2. [How it works, in two paragraphs](#how-it-works-in-two-paragraphs)
3. [Creating the bot and adding it to your channel](#creating-the-bot-and-adding-it-to-your-channel)
4. [The settings page](#the-settings-page)
5. [Testing the connection](#testing-the-connection)
6. [Loading the messages for the first time](#loading-the-messages-for-the-first-time)
7. [Showing the channel: the shortcodes](#showing-the-channel-the-shortcodes)
8. [Showing the channel: the blocks](#showing-the-channel-the-blocks)
9. [Showing the channel: Elementor](#showing-the-channel-elementor)
10. [What a message looks like](#what-a-message-looks-like)
11. [Managing the messages](#managing-the-messages)
12. [How the messages stay up to date](#how-the-messages-stay-up-to-date)
13. [Photos, stickers and your bot's token](#photos-stickers-and-your-bots-token)
14. [Changing the HTML from your theme](#changing-the-html-from-your-theme)
15. [The More plugins tab](#the-more-plugins-tab)
16. [Troubleshooting and FAQ](#troubleshooting-and-faq)
17. [For developers](#for-developers)

## Installation

You need WordPress 5.0 or later and PHP 7.4 or later. Elementor is optional: the widgets appear only if it's active.

In your WordPress admin, go to **Plugins → Add New**, search for "DFX Feed for Telegram Channels" and click **Install Now**, then **Activate**. A new **Telegram Messages** menu appears in the admin, with two entries: **All Messages** and **Settings**.

## How it works, in two paragraphs

Telegram lets a bot read a channel when the bot is one of the channel's administrators. Each time someone posts, Telegram keeps the post for the bot for a while, and the plugin collects it (every two minutes in the background, and also when someone visits a page with the feed). Each post becomes a "Telegram message" in WordPress, with its date, its text, its formatting and its photo or sticker.

There's one limit worth knowing from the start, because it's Telegram's and no plugin can get round it: **a bot only sees what is posted after it joins the channel.** The old posts of your channel will never reach your site. If your channel is new, perfect; if it has years of history, the website starts from the day you add the bot.

## Creating the bot and adding it to your channel

This happens in Telegram, not in WordPress, and takes five minutes.

1. In Telegram, open a chat with [@BotFather](https://t.me/botfather), Telegram's official bot for creating bots.
2. Send it `/newbot`. It will ask for a name (whatever you like, such as "Greenway website") and a username ending in `bot` (such as `greenway_site_bot`).
3. BotFather answers with the bot's **token**: a long string like `7000000001:AAF...`. Copy it. That token is the bot's password, so don't publish it anywhere.
4. Open your channel, go to **Administrators → Add Admin**, search for the bot by its username and add it. It doesn't need any special permission: being an administrator is enough for it to receive the posts.

The bot works for as many channels as you want: add it as administrator to each of them.

### Private channels

Private channels work too, as long as the bot is an administrator. As they have no public username, you'll use their numeric ID (something like `-1001234567890`) wherever this manual says `@yourchannel`. The easiest way to find it is to forward a post of the channel to a bot such as @userinfobot.

## The settings page

Go to **Telegram Messages → Settings**. At the top there's a reminder of the steps above, and below it the three settings:

![The settings page, with the bot token, the test channel and the default number of messages](images/en/settings.png)

- **Telegram Bot Token**: the token BotFather gave you. Paste it and save. Without it the plugin does nothing.
- **Test Channel Username (optional)**: a channel to use with the test and reload buttons further down, with its `@`. It doesn't limit anything: each shortcode, block or widget says which channel it shows, and they can all be different.
- **Default Message Count**: how many messages a feed shows when it doesn't say otherwise. Between 1 and 100; 10 by default.

Click **Save Settings**.

## Testing the connection

Below the form, **Test Connection** checks, with the token and the test channel you saved, the three things that usually go wrong: that the channel exists and the bot can see it, that the bot is an administrator, and that there are posts waiting.

![The result of Test Connection: the channel was found, the bot is an administrator and there are messages available](images/en/settings-test.png)

If the last line says there are no messages, it's not an error: it means nothing has been posted since the bot joined. Post something in the channel and test again.

## Loading the messages for the first time

The messages arrive on their own, but you don't need to wait. In **Reload Messages from Telegram**, write the channel (it comes filled in with the test channel) and click **Reload All Messages**. The plugin collects everything Telegram has waiting for the bot and saves it.

![The Reload Messages section after a reload: the messages have been saved](images/en/settings-reload.png)

It's harmless to repeat: messages already saved are not duplicated, and the ones edited in Telegram are updated.

## Showing the channel: the shortcodes

There are two ways of showing a channel, and each has its shortcode. Put them in any page, post or text widget.

**The feed** shows the latest messages, newest first. It's what you'd put on the home page or in a sidebar:

```
[dfxfftc_channel_feed channel="@greenway_garden" count="5"]
```

![A page with the feed: the latest messages of the channel, with their dates, authors, photos and stickers](images/en/frontend-feed.png)

**The browser** shows the channel's whole history (up to the latest 200 messages), for an "archive" page:

```
[dfxfftc_channel_browser channel="@greenway_garden"]
```

![A page with the browser: the channel's history in a more compact layout](images/en/frontend-browser.png)

| Attribute | Shortcode | What it does |
|---|---|---|
| `channel` | both | The channel, with its `@`, or its numeric ID if it's private. Required. |
| `count` | feed only | How many messages to show. If you leave it out, the **Default Message Count** of the settings. |

## Showing the channel: the blocks

In the block editor there are two blocks with the same two views: **Feed for Telegram Channels** and **Telegram Channel Browser**. Search for "Telegram" in the inserter. The editor shows the real messages as you configure the block, so you see what your visitors will see.

The block's settings, in the sidebar, are split into three tabs. **Settings** holds the channel and, in the feed, the number of messages:

![The feed block in the editor, with its Settings tab: channel username and number of messages](images/en/block-settings.png)

**Block Styles** dresses the box that contains all the messages: background colour, border (style, width, colour and radius), padding, margin and shadow. The shadow has five ready-made sizes, an inner one, and **Custom** for writing your own CSS shadow.

![The Block Styles tab, with the background, border, spacing and shadow of the container](images/en/block-styles.png)

**Message Styles** does the same for each message, and adds **Typography**: font, size and colour for the date, the author and the text, each on its own.

![The Message Styles tab, with each message's box and the typography of the date, the author and the text](images/en/block-message-styles.png)

Everything you leave empty takes the look of your theme. In the demo site the block has a pale green background, white messages with a thin border, and greens for the date and the author:

![The styled feed block, as visitors see it](images/en/frontend-block.png)

Each block's styles apply only to that block, so you can have two feeds of the same channel with different looks on the same page.

## Showing the channel: Elementor

If Elementor is active, its panel has a **Telegram Feed** category with two widgets, the same two again: **Feed for Telegram Channels** and **Telegram Channel Browser**. Search for "telegram" in the panel and drag one to your design.

![The Elementor editor: the two widgets in the panel and the feed in the page](images/en/elementor-widgets.png)

The **Content** tab holds the channel and the number of messages; the **Style** tab, the background, radius and spacing of the container and of each message, and the typography of the date, the author and the text, with Elementor's own controls.

## What a message looks like

Each message shows, from top to bottom:

- **The date and time** it was posted, in your site's time zone and date format (**Settings → General**).
- **"(edited)"**, if it was changed in Telegram after posting. Hover over it to see when.
- **The author**, if the channel signs its posts (in Telegram, **Sign messages** in the channel settings).
- **The photo, sticker or video thumbnail**, if it has one.
- **The text**, with its formatting: bold, italics, underline, strikethrough, code, quotes, links, email addresses, phone numbers, mentions and hashtags, as they were written.

Visitors can click a photo to see it large. The viewer zooms with the buttons or the mouse wheel, lets them drag the zoomed photo, and closes with the button, by clicking outside or with Escape.

![A photo open in the viewer, with the zoom buttons](images/en/frontend-lightbox.png)

**Stickers** are shown in all three of Telegram's types: still ones, animated ones (which move, as in Telegram) and video ones. **Videos** are shown as their thumbnail, with the caption below: the plugin doesn't download the video itself.

A message with nothing to show (no text, photo or sticker, such as a poll or a voice note) is skipped.

## Managing the messages

**Telegram Messages → All Messages** lists everything the plugin has saved, newest first, with a preview of the text, the channel, the author (the post's signature, or the sender's name and username), whether it has media (a sticker or a photo), its number in Telegram, whether it's visible and the date.

![The list of messages, filtered by channel, with the row actions of the first one](images/en/messages-list.png)

- **Filter by channel**: the drop-down above the list. With a channel chosen, the **Refresh Messages** button next to it collects that channel's new posts right away.
- **View in Telegram**: opens the post in Telegram (it only works for public channels).
- **Hide / Unhide**: hides a message from the website without deleting it. A hidden message stays in the list, marked as Hidden, and you can show it again whenever you want. Useful for a test post or one that only made sense for a day.
- **Trash**: removes it from the website. It doesn't come back on the next refresh, even though Telegram still has it (you can still restore it from the trash, like any post).
- **Bulk actions**: tick several messages and choose **Hide**, **Unhide** or **Move to Trash** in **Bulk actions**.

Messages can't be created here: they come only from Telegram. **Edit** does open one in the editor, but a change made there stays on your site only, and the next edit of that post in Telegram overwrites it. To correct a message, edit it in Telegram and the website will follow.

### Deleting a message in Telegram

This one deserves its own heading because it surprises people: **when you delete a post in Telegram, the website doesn't find out.** Telegram tells bots about new posts and edits, but not about deletions. So, after deleting something in the channel, move it to the trash here too (or hide it).

## How the messages stay up to date

Two things keep the website in step with the channel, and you don't need to set up either:

- **A background task every two minutes.** It collects the new posts and edits of every channel the plugin knows. It uses WordPress's scheduled tasks (WP-Cron), which only run when someone visits the site; on a site with very few visits they can be late. If that's your case, set up a real cron on your server that calls `wp-cron.php` every few minutes (your hosting provider will know how).
- **When someone opens a page with the feed**, if the channel hasn't been updated for ten minutes, the plugin updates it there and then. That's the safety net for quiet sites.

Edits arrive on the next refresh: the text is replaced and the message gets its "(edited)" mark. Telegram only keeps posts waiting for the bot for about a day, so if your site spends longer than that without refreshing (no visits and no cron), the posts of those days are lost for the website. On a site with even a few daily visits, it doesn't happen.

When the plugin is deactivated, the background task is removed; the saved messages stay where they were.

## Photos, stickers and your bot's token

The addresses of Telegram's files contain the bot's token. If the plugin put them in your pages, anybody could read your token in the page source and use your bot. So it never does: photos and stickers are served from your own site (through `admin-ajax.php`), which fetches them from Telegram the first time and keeps a copy in `wp-content/uploads/dfxfftc-cache/`. From then on they load from your server, and Telegram doesn't even find out who is looking.

That folder can be deleted at any time: the files are downloaded again as they're needed.

## Changing the HTML from your theme

If the blocks' styles aren't enough, you can replace the HTML altogether. Copy the plugin's `templates/feed.php` or `templates/browser.php` into a `dfxfftc` folder in your theme (better, in your child theme):

```
wp-content/themes/your-theme/dfxfftc/feed.php
wp-content/themes/your-theme/dfxfftc/browser.php
```

The plugin will use your copy instead of its own, for the shortcodes, the blocks and the Elementor widgets. The template receives `$messages` (the list of messages, each with `id`, `date`, `edit_date`, `text`, `entities`, `media`, `file_id`, `sticker`, `sticker_type`, `emoji` and `author`), `$channel` and `$wrapper_class`. Start from the original, which shows how to build the photo's address and format the text, and keep using `\DFXFFTC\Plugin::media_proxy_url()` for media so the token stays hidden.

## The More plugins tab

The settings page has a second tab, **More plugins**, with the other plugins I've written, in case any of them is useful to you. The list comes inside the plugin itself: opening the tab downloads nothing except the plugins' icons, which your browser loads from WordPress.org.

![The More plugins tab, with the author's other plugins](images/en/more-plugins.png)

## Troubleshooting and FAQ

**The feed says "No messages found for channel".**
Check, in this order: that the channel in the shortcode or block is written exactly as in Telegram, with its `@`; that the bot is an administrator of that channel; and that something has been posted since the bot joined. **Test Connection** checks the three.

**It says "Telegram Bot Token not configured".**
The token is missing in **Telegram Messages → Settings**. Paste it and save.

**Test Connection says "chat not found".**
The bot can't see that channel: it isn't an administrator, or the username is wrong. For a private channel, use its numeric ID.

**I can't see the old posts of my channel.**
Nor will you, I'm afraid: a bot only receives what's posted after it joins. It's a limit of Telegram, not of the plugin.

**I deleted a post in Telegram and it's still on the website.**
Telegram doesn't tell bots about deletions. Move it to the trash in **All Messages**. See [Deleting a message in Telegram](#deleting-a-message-in-telegram).

**New posts take a long time to appear.**
On sites with few visits WP-Cron runs late. The feed updates itself when a page with it is opened (every ten minutes at most), and **Refresh Messages** does it right away. For something steady, a real server cron. See [How the messages stay up to date](#how-the-messages-stay-up-to-date).

**The photos don't load.**
The site must be able to reach `api.telegram.org`, and `wp-content/uploads/` must be writable (the plugin keeps its copies there). Some security plugins block `admin-ajax.php` for visitors: the media go through it.

**Can I show several channels?**
Yes, as many as you want, with the same bot: one shortcode, block or widget per channel, each with its own `channel`.

**Does it work with groups?**
It's designed for channels. Groups' messages are also collected if the bot is in the group and can read them, but group privacy, group bots and members' names are a different story, so I don't recommend it.

**Is my visitors' data sent to Telegram?**
No. Your server talks to Telegram, never your visitors' browsers: they get the photos and stickers from your site.

**Something else?**
Ask in the [support forum](https://wordpress.org/support/plugin/dfx-feed-for-telegram-channels/). I answer there myself.

## For developers

**Where things are stored.** Each message is a post of type `dfxfftc_message`, with its text in `post_content` and its Telegram date as the post date. The rest is post meta:

| Meta key | Content |
|---|---|
| `_dfxfftc_channel` | The channel, as written in the shortcode or block. |
| `_dfxfftc_message_id` | The message's number in Telegram. |
| `_dfxfftc_date`, `_dfxfftc_edit_date` | Post and edit dates, as Unix timestamps. |
| `_dfxfftc_entities` | Telegram's formatting entities (offsets in UTF-16 units). |
| `_dfxfftc_author` | The signature or the author's name and username. |
| `_dfxfftc_media`, `_dfxfftc_file_id` | Whether it has media, and Telegram's file ID for it. Never a URL. |
| `_dfxfftc_is_sticker`, `_dfxfftc_sticker_type`, `_dfxfftc_emoji` | Stickers: `static`, `tgs` or `webm`, and their emoji. |
| `_dfxfftc_hidden` | `1` if the message is hidden from the website. |

The settings are the options `dfxfftc_bot_token`, `dfxfftc_channel` and `dfxfftc_default_count`. The background task is the cron hook `dfxfftc_cron_refresh`, on the `dfxfftc_two_minutes` schedule.

**Hooks.**

| Hook | Type | What it does |
|---|---|---|
| `dfxfftc_wrapper_class` | Filter | Extra CSS classes for the next feed or browser that is rendered. The blocks use it to scope their styles. |

**CSS.** Everything hangs from `.dfxfftc` (the feed) or `.dfxfftc-browser` (the browser). Each message is an `article.dfxfftc-message`, with `.dfxfftc-meta` (date and `.dfxfftc-edited`), `.dfxfftc-author`, `.dfxfftc-media` and `.dfxfftc-text` inside; mentions and hashtags carry `.dfxfftc-mention` and `.dfxfftc-hashtag`.

**Templates.** See [Changing the HTML from your theme](#changing-the-html-from-your-theme).
