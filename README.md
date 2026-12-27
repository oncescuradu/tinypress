# TinyPress 2.0

A classic WordPress theme for journals and essays. The single-column layout pairs a monochrome palette with short previews, adjustable typography and a collapsible menu.

![Desktop journal with four article previews](screenshot.png)

[View the mobile layout](docs/mobile.png)

## Install

1. Back up your site and try the release on staging.
2. Open **Appearance → Themes → Add New → Upload Theme**. Select the theme ZIP and activate TinyPress 2.0.
3. For a manual installation, place the folder containing style.css directly in wp-content/themes/tinypress.

Target minimums are WordPress 6.3 and PHP 7.4. No build step or companion plugin is required.

## Set up the journal

- Under **Settings → Reading**, choose the latest posts or assign a posts page.
- Under **Appearance → Customize → Site Identity**, set the title, tagline and optional logo.
- Assign a menu to **Primary navigation** and an optional menu of custom links to **Social links**. The second menu appears above the footer.
- Under **Customize → TinyPress → Layout and footer**, set the post count, body and heading sizes, heading weight, dark mode, winter decoration and footer copy.
- In **Post sharing**, choose individual services or switch off the entire group. Instagram copies a link in supported secure contexts. Mastodon asks for a server. External destinations receive the article URL when a reader shares it.

This edition starts with fresh theme settings. It does not import settings from a previous installation. Use a form plugin for contact pages. Existing shortcodes that depend on other software need their original provider.

## Development

Edit the PHP, CSS and JavaScript directly. The index template uses the main WordPress query. The singular template handles posts and pages. Sharing scripts load only on eligible posts. Winter styles load on demand. Fonts come from the visitor’s system.

Before submitting a change, lint each PHP file with php -l and both scripts with node --check. Test keyboard navigation, search, archive pagination, comments, protected posts, dark mode and both menu locations. Include desktop and mobile captures for layout changes. Use fictional content and exclude database dumps and credentials.

## Credits and licensing

Original theme by Caslay Family. See [NOTICE.md](NOTICE.md) for the licensing discrepancy in the source and [LICENSE](LICENSE) for GPL version 2.
