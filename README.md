# Sheet Monkey's Contact Form 7 to Google Sheets

Send every Contact Form 7 submission to Google Sheets, with no Google keys stored in WordPress.

**Install:** [wordpress.org/plugins/cf7-to-google-sheets](https://wordpress.org/plugins/cf7-to-google-sheets/)

## How it works

1. Install and activate the plugin. Contact Form 7 is required.
2. Sign in to the [Sheet Monkey dashboard](https://dashboard.sheetmonkey.io/?utm_source=github&utm_medium=readme&utm_campaign=cf7) with Google and create a form linked to your sheet.
3. Copy the form URL (`https://api.sheetmonkey.io/form/...`).
4. In WordPress, open your contact form, go to the **Google Sheets 🐵** tab, paste the URL and save.

Each submission is posted to that URL after Contact Form 7 sends its email, and Sheet Monkey writes it to your sheet, creating a column for each field.

- **Secure:** the form URL is the only setting stored in WordPress. Your Google connection lives in Sheet Monkey.
- **Plans:** the free plan includes 1 form and 100 submissions a month. Pro ($79/year) adds unlimited submissions, file uploads, email notifications and autoresponders. See [pricing](https://sheetmonkey.io/pricing?utm_source=github&utm_medium=readme&utm_campaign=cf7).

## Requirements

- WordPress 6.0+ (tested up to 7.1)
- PHP 7.4+
- Contact Form 7

## Development

- `plugin.php`: plugin header, admin menu, CF7 editor panel and hooks
- `lib/interface.php`: info page and the per-form settings panel
- `lib/handler.php`: saves settings and forwards submissions
- `uninstall.php`: removes the plugin's data

Releases are published to WordPress.org from SVN (`https://plugins.svn.wordpress.org/cf7-to-google-sheets`). The version in `plugin.php` must match `Stable tag` in `readme.txt`.
