# KSI Bangladesh — PHP Replica (cPanel Shared Hosting)

Plain PHP + JS, no build step, no framework. 5 pages + a database-backed contact form.

## Pages
- `index.php` — Home
- `about.php` — About
- `services.php` — Services
- `business-unit.php` — Business Unit (First Class Contractor, Supplier, IT & Technology, Digital Content)
- `contact.php` — Contact (form saves to database)

## Deploy to cPanel
1. **Upload files**: zip the contents of `php-site/` and upload/extract into `public_html/` (or a subfolder) via cPanel File Manager, or upload over FTP.
2. **Create the database**: cPanel → MySQL Databases → create a database and a database user, add the user to the database with **All Privileges**. Note the full names (cPanel prefixes both, e.g. `cpaneluser_ksibd` / `cpaneluser_ksiuser`).
3. **Import the schema**: cPanel → phpMyAdmin → select your database → Import → choose `database/schema.sql`. This creates the `users` and `contact_messages` tables.
4. **Configure the connection**: edit `config/db.php` and set `DB_HOST` (usually `localhost`), `DB_NAME`, `DB_USER`, `DB_PASS` to match step 2.
5. **PHP version**: set PHP 8.x in cPanel → MultiPHP Manager (PDO MySQL extension must be enabled — it is by default on virtually all cPanel hosts).
6. **SSL**: once the domain is pointed at this hosting, issue a free cert via cPanel → SSL/TLS Status → AutoSSL (or Let's Encrypt, depending on host). `.htaccess` already force-redirects `http://` → `https://`, so the site will be broken until a cert is active — do this before going live.
7. Visit the site and submit the Contact form to confirm rows appear in `contact_messages` (via phpMyAdmin → Browse).

## CI/CD — auto-deploy on push (GitHub Actions)
`.github/workflows/deploy.yml` deploys to cPanel over FTP every time `main` is pushed. Two things to set up once:

**1. A dedicated FTP account in cPanel** (don't use your main cPanel login for this):
- cPanel → **FTP Accounts** → create a new account, e.g. `deploy@ksibd.com`, with its home directory scoped to `public_html` (not the whole account).
- Note the full FTP username (cPanel shows it as `deploy@ksibd.com` or `ksibdcom_deploy` depending on host), the password you set, and the FTP hostname (usually `ftp.ksibd.com` or the server hostname/IP from your welcome email).

**2. Repository secrets** — GitHub repo → **Settings → Secrets and variables → Actions → New repository secret**. Add all seven:

| Secret | Value |
|---|---|
| `FTP_SERVER` | e.g. `ftp.ksibd.com` |
| `FTP_USERNAME` | the FTP account from step 1 |
| `FTP_PASSWORD` | its password |
| `DB_HOST` | `localhost` |
| `DB_NAME` | your cPanel MySQL database name |
| `DB_USER` | your cPanel MySQL database user |
| `DB_PASS` | its password |

`config/db.php` is git-ignored and never committed — the workflow generates it fresh from `config/db.example.php` + the four `DB_*` secrets on every deploy, so real credentials never touch git history. `dangerous-clean-slate` is left `false`, so files that exist on the server but not in this repo are left alone rather than deleted.

If your host only offers plain FTP (no FTPS), change `protocol: ftps` to `protocol: ftp` in the workflow — ask your host's support if unsure, FTPS is preferred when available.

## Database
- `users` — reserved for future login/registration; not used by any page yet.
- `contact_messages` — every Contact form submission (`name`, `email`, `phone`, `subject`, `message`, `ip_address`, `created_at`, `is_read`).

## Notes
- Images are hot-linked from Unsplash CDN and the map from OpenStreetMap — both need outbound internet access from the visitor's browser (not the server), so nothing to configure on the host.
- The contact form works with and without JavaScript: JS submits it via `fetch()` for an inline success/error message; without JS it falls back to a normal POST that redirects back to `contact.php` with a status banner.
- `config/` and `database/` are blocked from direct web access via `.htaccess` (`Require all denied`).
