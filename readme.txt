=== Sheet Monkey's Contact Form 7 to Google Sheets ===
Contributors: levismmall
Tags: google sheets, contact form 7, cf7, spreadsheet, leads
Requires at least: 6.0
Tested up to: 7.1
Stable tag: 1.1.0
Requires PHP: 7.4
Requires Plugins: contact-form-7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Send every Contact Form 7 submission to Google Sheets: leads, quotes, bookings and signups. No Google keys stored in WordPress.

== Description ==

Sheet Monkey's Contact Form 7 to Google Sheets sends each submission from your Contact Form 7 forms to a row in a Google Sheet. Use it to collect leads, contact requests, quote requests, event registrations or newsletter signups in a spreadsheet your whole team can share, filter and chart.

Most Google Sheets plugins ask you to create a Google Cloud project and paste API credentials into WordPress. This one doesn't. You connect your Google account to [Sheet Monkey](https://sheetmonkey.io/platforms/wordpress?utm_source=wordpress&utm_medium=plugin&utm_campaign=cf7&utm_content=readme-description), then paste a single form URL into Contact Form 7. If your WordPress site is ever compromised, there are no Google credentials in it to steal.

= Features =

* **One-step setup.** Paste your Sheet Monkey form URL into the "Google Sheets" tab of any Contact Form 7 form.
* **Automatic columns.** Sheet Monkey creates a column for each form field the first time it sees it, so you don't have to map fields to headers.
* **No credentials in WordPress.** The form URL is the only setting the plugin stores.
* **Works alongside Contact Form 7.** Your email notifications, validation and spam settings keep working as before. A submission goes to Google Sheets after Contact Form 7 accepts it.
* **File uploads** (paid plans). Files from upload fields are stored by Sheet Monkey, and your sheet gets a link to each file.
* **Email notifications and autoresponders** (paid plans), managed in the Sheet Monkey dashboard.

= How it works =

1. Install and activate the plugin (Contact Form 7 is required).
2. Sign in to the [Sheet Monkey dashboard](https://dashboard.sheetmonkey.io/?utm_source=wordpress&utm_medium=plugin&utm_campaign=cf7&utm_content=readme-how-it-works) with Google and create a form linked to your sheet.
3. Copy the form URL (it looks like `https://api.sheetmonkey.io/form/...`).
4. In WordPress, open your contact form, go to the **Google Sheets 🐵** tab, paste the URL and save.

= Pricing =

The plugin is free. Sheet Monkey's free plan includes 1 form and 100 submissions a month. If you go over the limit, the extra submissions are held, not lost, and are sent to your sheet when you upgrade. Pro ($79/year) adds unlimited forms and submissions, file uploads, email notifications and autoresponders. [See plans](https://sheetmonkey.io/pricing?utm_source=wordpress&utm_medium=plugin&utm_campaign=cf7&utm_content=readme-pricing).

== Tour Video ==

How to connect your Contact Form 7 with Google Sheets.

https://www.youtube.com/watch?v=jdjexcjAhaU

== Frequently Asked Questions ==

= Do I have to match my form fields to sheet headers? =

No. Sheet Monkey creates headers from your form field names (like `your-name` and `your-email`) and fills in the matching columns. If you're not sure how this works, [read this guide](https://docs.sheetmonkey.io/#three-rules-of-sheet-monkey).

= Is this plugin free? =

Yes. It requires a Sheet Monkey account, and the free plan includes 1 form and 100 submissions a month. Paid plans add unlimited submissions, file uploads, email notifications and autoresponders.

= What happens if I go over 100 submissions in a month? =

Submissions over the limit are held, not lost. Sheet Monkey emails you, and the held submissions are sent to your sheet as soon as you upgrade.

= Does this plugin store API keys or Client Credentials? =

No. Your Google connection lives in Sheet Monkey's cloud. The only thing stored in WordPress is your Sheet Monkey form URL, so even if your site is compromised, nobody can reach your Google account through it.

= How do I connect my forms? =

Create a form in the [Sheet Monkey dashboard](https://dashboard.sheetmonkey.io/?utm_source=wordpress&utm_medium=plugin&utm_campaign=cf7&utm_content=readme-faq) and copy its form URL into the **Google Sheets 🐵** tab of your Contact Form 7 form. No other steps are needed. There's a step-by-step guide [on our blog](https://sheetmonkey.io/blog/how-to-submit-wordpress-contact-form-7-to-google-sheets?utm_source=wordpress&utm_medium=plugin&utm_campaign=cf7&utm_content=readme-faq-guide).

= Can I send file uploads to Google Sheets? =

Yes, on paid Sheet Monkey plans. Turn on file uploads for the form in the Sheet Monkey dashboard. Files from Contact Form 7 upload fields are stored by Sheet Monkey, and your sheet gets a link to each file.

If file uploads aren't turned on for the form, Sheet Monkey rejects any submission that includes a file, so remove upload fields from forms that don't need them.

= Does it work with Contact Form 7's spam protection? =

Yes. Submissions are only sent to Google Sheets after Contact Form 7 accepts them, so reCAPTCHA, Akismet and other spam checks you've set up in Contact Form 7 still apply.

= Submissions aren't reaching my sheet. What should I check? =

The plugin sends a submission after Contact Form 7 has sent its email. If your site can't send email, Contact Form 7 shows an error and the submission isn't sent to Sheets. Check that your form's Mail settings work (an SMTP plugin usually fixes this), that the form URL in the Google Sheets tab matches the one in your Sheet Monkey dashboard, and, if the form has upload fields, that file uploads are turned on for it in Sheet Monkey.

= Can this plugin send my contact form data to any other services? =

This plugin sends to Google Sheets. Sheet Monkey can also [send HTML form data to Notion](https://sheetmonkey.io/notion).

== Screenshots ==

1. Copy the form action from the Sheet Monkey dashboard
2. Paste the URL into the Contact Form 7 panel
3. The form data will automatically be stored in Google Sheets

== Changelog ==

= 1.1.0 =
* Tested with WordPress 7.1 and Contact Form 7 6.2.
* Now requires PHP 7.4+ and WordPress 6.0+, and declares Contact Form 7 as a required plugin.
* Fixed PHP 8 warnings when a form has no Sheet Monkey URL saved, or when creating a new form.
* Fixed submissions with more than one file upload field being cut off after the first file.
* Fixed the Sheet Monkey logo not showing on the plugin's info page.
* Uninstalling the plugin now removes its per-form settings.
* Added plan details and upgrade links to the plugin screens, and fixed the broken Help link.
* Rewrote the plugin description and FAQ.

= 1.0.2 =
* Fixed bug in some versions of WordPress where select lists values would be returned as arrays.

= 1.0.1 =
* Fixed bug where uploaded files would not be correctly sent to Google Sheets.

= 1.0 =
* Initial release.
