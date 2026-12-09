# Verification record

Executed in the build environment: PHP CLI syntax lint (PHP 8.4), local helper tests, ZIP integrity test. The environment does not have pdo_mysql or a MySQL/MariaDB server. Therefore the following checks require your configured local or hosting environment; they have not been claimed as passed.

- Import SQL into a fresh database and load the homepage and all navigation links.
- Install admin, sign in, change temporary password, log out, check restricted routes and repeated invalid login handling.
- Create a category and draft post with tags, upload a valid image, set alt text and assign the image, preview the draft, confirm it is not publicly visible.
- Publish, edit and delete the post; test scheduling in UTC and confirm sitemap visibility changes.
- Test blog search, category filter, pagination, canonical URLs, article schema, sharing and headings.
- Submit contact and group forms, verify saved entries, reject malformed email/date/passenger inputs, reject bad CSRF and repeat submissions.
- Edit page content, SEO and social settings; confirm public display.
- Test mobile navigation, responsive layouts and keyboard interactions in a real browser.
- Try direct URLs for config/database/includes and executable uploads; verify denied. Ensure HTTPS and secure cookies.
- Check hosting limits and Apache rewrite compatibility. No guarantee of compatibility with any particular host until tested there.
