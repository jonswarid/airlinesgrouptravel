# Airlines Group Travel

Standalone PHP 8.1+ / MySQL website. No WordPress, Composer, Node or external CDN required. The supplied aircraft artwork is an original local SVG illustration. Three starter articles are generic editorial examples, not current airline policy statements.

## Quick start (local, no MySQL needed)
1. Install PHP 8.1+ (with the `pdo_sqlite` and `fileinfo` extensions, enabled by default in XAMPP/WAMP/Laragon and most PHP installs).
2. Run `start-local.sh` (Mac/Linux) or double-click `start-local.bat` (Windows). Or manually: `php -S 127.0.0.1:8000 router.php`.
3. Website: http://127.0.0.1:8000  ·  Blog: http://127.0.0.1:8000/blog/  ·  Admin: http://127.0.0.1:8000/admin/login.php
4. Sign in with the details in `LOGIN-DETAILS.txt` (next to this folder in the ZIP). Change the password under Admin > Password.
5. Blog posts: Admin > New post. Status `draft` stays private, `published` goes live, `scheduled` goes live at the chosen UTC time.

Local mode stores everything in `data/site.sqlite` (blocked from web access). To reset to a fresh site with a new login: `php tools/setup-local.php <username> <password-12+chars>`. If you copy the site to XAMPP/Apache, keep the folder writable (`data/` and `uploads/blogs/`).
For production on MySQL, set `db_driver` to `mysql` in `config/config.php` and follow the steps below. Do not deploy the local login or `data/site.sqlite` to a public server.

## Requirements
PHP 8.1+ with PDO MySQL, fileinfo, sessions and MySQL or MariaDB. Apache 2.4 with directory overrides and mod_rewrite for clean routes. HTTPS is required in production. The application stores enquiries in the database; it does not send emails or make actual flight reservations. All publishing times are UTC.

## Local installation
1. Extract the ZIP. Put the inner `airlines-group-travel` directory into your web server document root (for example `htdocs` or `www`).
2. In phpMyAdmin create an empty utf8mb4 database and import `database/database.sql` once. Alternatively use your MySQL administration client.
3. Edit `config/config.php`: database host, name, username and password. Set `base_url` to the exact full website URL including any subfolder, without a trailing slash. Set `install_key` to a new random secret at least 24 characters long. Do not reuse your database password.
4. Open `/install.php` relative to the configured site URL. Enter the installation key, choose an administrator username (suggested: admin), and a unique temporary password of 12–72 characters. There is deliberately no universal default password. Sign in at `/admin/login.php` and change the temporary password when prompted.
5. Delete `install.php` after successful setup. Open the public homepage and admin dashboard.
6. If using PHP's built-in local development server instead of Apache, from the project directory run `php -S 127.0.0.1:8000 router.php` and configure the corresponding base URL. Never use this server publicly. MySQL is still required.

## Shared hosting / cPanel / FTP
1. Create a website/domain and enable HTTPS. Select PHP 8.1 or later and enable PDO MySQL and fileinfo if your host offers module controls.
2. Create the database and user in the hosting control panel, assign the user permissions for the database, and note the exact database hostname (it may not be localhost). Free hosts often prefix database names and usernames.
3. In hosting phpMyAdmin select that database, choose Import and upload `database/database.sql`. Do not import twice.
4. Using File Manager upload the ZIP and extract it, then move the contents of the inner folder into the domain's document root (often public_html or htdocs). Alternatively extract locally and upload the contents using FTP/SFTP, including hidden .htaccess files. Prefer SFTP or FTPS when available.
5. Update `config/config.php` with actual database values, full HTTPS base URL and a unique installation key. Run the installation steps above and remove the installer.
6. Typical permissions are 755 for directories and 644 for files; use the hosting provider's recommended restricted permissions for configuration and ensure the PHP process can write to `uploads/blogs`. Never use 777 as a blanket fix.
7. Check that direct HTTP requests to config, includes and database folders return 403. If overrides are not supported, configure equivalent server access restrictions before using the site. If mod_rewrite is unavailable set `pretty_urls` to false and use `/sitemap.php?xml=1`. If `Options -Indexes` triggers a 500 error, ask the provider to disable directory listing at server level before removing that directive. Do not remove access protections.
8. Update robots.txt with the absolute sitemap URL, and prefix disallow paths if installed in a subfolder. Submit the sitemap to your search engine webmaster tools.
9. Review privacy, terms and disclaimer pages for your actual business operations and applicable law. Confirm accreditation before making an IATA claim; the supplied business description was not independently verified. Replace draft legal copy before launch. Back up files and database regularly; keep PHP updated and review server error logs.

## Admin usage
- Dashboard: counts and recent posts.
- Media: upload JPEG, PNG, GIF or WebP (up to 5 MB and 40 megapixels); set alt text. Select an uploaded image in a post. Deleting a media record clears associated featured images.
- Categories: add/delete categories. Posts: add/edit/delete; use the local rich-text toolbar for headings, formatting, lists and links. Save a draft before previewing it. Enter comma-separated tags and optional custom slug and SEO fields. Select published or scheduled and set the publication time in UTC; scheduled posts become visible automatically on page requests without cron. A published post with a future timestamp also remains hidden until that time.
- Pages: edit page heading, main content and SEO metadata. Homepage service cards, layout, navigation and other structural marketing sections are fixed templates, not a drag-and-drop CMS.
- Settings: contact details, footer line and social links. Enquiries: review or delete contact and group form entries. No email notification is configured.

## Acceptance checklist
See TESTING.md. Do not launch until the database-dependent checks have been completed on your target server. No provider-specific deployment was performed.
