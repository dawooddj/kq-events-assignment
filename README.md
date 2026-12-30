# Northfield Events: WordPress developer assignment

A small WordPress site with an Events page, four simple pages, a custom theme and a separate events plugin. The company and events are fictional.

| Folder | Contents |
|---|---|
| `theme/kq-events` | Classic PHP theme with the "Events Landing" page template |
| `plugin/kq-events-manager` | Event post type, date and location fields, `[upcoming_events]` shortcode |
| `export/northfield-events.xml` | Pages, menu and seven sample events (six upcoming, one past) |
| `sample-images` | Images for the Events page and the sample events |
| `screenshots` | Events page on desktop and mobile, and the open mobile menu |

Built and tested on WordPress 7.2 and PHP 8.4. There is no build step.

## Setup

1. Copy `theme/kq-events` into `wp-content/themes` and `plugin/kq-events-manager` into `wp-content/plugins`.
2. Activate the **KQ Events Manager** plugin, then the **KQ Events** theme. The plugin must be active before the import, or WordPress will skip the events.
3. Go to **Tools > Import > WordPress**, install the importer and import `export/northfield-events.xml`.
4. Go to **Appearance > Menus > Manage Locations** and set **Main menu** to the imported "Main menu".
5. Go to **Settings > Reading**, choose **A static page** and set the homepage to **Home**.
6. Go to **Settings > Permalinks**, choose **Post name** and save.

The import will report that the images failed, because they were stored on my local site. The site works without them. To add them, set these files from `sample-images` as featured images:

| File | Use it for |
|---|---|
| `events-hero.jpg` | Events page |
| `event-1.jpg` | Website Security Basics |
| `event-2.jpg` | Design for Everyone |
| `event-3.jpg` | Northfield Open Day |
| `event-4.jpg` | Content Writing Workshop |
| `event-5.jpg` | Mobile First Evening |
| `event-6.jpg` | Summer Meetup |
| `event-7.jpg` | Autumn Planning Day (past event) |

## Choices

- **Events are in the plugin**, so they stay in the admin when the theme is changed. The card styles are there too.
- **Events use the classic edit screen.** The browser can then require the date, and WordPress can show an error without extra JavaScript.
- **The date is also checked on the server.** An event published from the edit screen without a valid date is kept as a draft.
- **Saving** checks a nonce and the user's permission, skips autosaves, and cleans both values. Output is escaped.
- **No framework.** The layout needs one grid and one menu, so plain CSS and a short script are enough.

## Testing

- Layout at 320, 375, 767, 768, 1023, 1024 and 1440px.
- Menu and "See events" button with the keyboard.
- Saving with a missing date, an impossible date, a wrong nonce and a user without permission.
- Events dated today and yesterday, drafts, events with no date, and the empty message.
- The PHP files pass PHP_CodeSniffer with the WordPress standard. Three lines have an ignore comment that gives the reason.
- The export was imported into a blank WordPress site.

## Time spent

TODO: X hours

## Tools and outside code

- **Claude Code (AI assistant)** was used to write and test the code, make the sample images and draft this README.
- **Laragon** and **WP-CLI** for the local site.
- **PHP_CodeSniffer** with the WordPress Coding Standards.
- No outside code or libraries are included in the theme or plugin.

## What I would improve

- Require the date in Quick Edit too. An event published there without a date does not appear in the list, but it can still be published.
- Show the date and location as columns in the admin events list, sorted by date.
- Add a page of past events.
- Keep the mobile menu usable when JavaScript is turned off.
- Add automated tests for saving and for the shortcode.
