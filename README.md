# Project Lantern

The in-progress Florida Care Team website. [PLAN.md](PLAN.md) describes the agreed scope.

**Preview only — not ready for public launch.** The site has public event and resource displays, but the admin portal, photo galleries, contact form, donations, and editable page content are not implemented. Do not enter real event or resource data yet: the way data is managed may change. Site copy and branding are placeholders. The preview notice and `noindex` tag are not access controls.

## What this version needs

- PHP 8.3 or later with the extensions required by Composer, including `pdo_mysql` for MariaDB.
- Composer 2 and a MariaDB database.
- A web server configured to serve **only** the `public` folder as its document root, with Laravel URL rewriting enabled.

## Preview on SiteCritter/Plesk

Use a **separate, password-protected staging site**. Do not deploy this unfinished version over a live website. These instructions are for a first-time staging setup; exact Plesk labels and how commands run depend on SiteCritter's configuration.

1. In Plesk, create a staging domain or subdomain and enable HTTPS and password protection. Select PHP 8.3 for it.
2. Create a new, empty MariaDB database and database user for staging. Note the database name, user, password, server address, and port privately. Do not post or commit them.
3. Use Plesk **Git** to connect this repository and deploy its `main` branch to a directory **outside** the publicly served folder. Set the staging site's document root to the `public` folder within that checkout. Do not use the project root as the document root. SiteCritter can configure this if the option isn't visible.
4. In Plesk's file manager, make a copy of `.env.example` named `.env` in the project root (not in `public`). If hidden files aren't visible, enable their display or ask SiteCritter. Set `APP_URL` to the staging HTTPS address and enter the database settings (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`). Leave `APP_DEBUG=false` and `APP_ENV=production`. Never add `.env` to Git.
5. In Plesk's Composer interface, install dependencies from the existing `composer.lock`, with development packages excluded. The equivalent command, run in the project root using PHP 8.3, is `composer install --no-dev --optimize-autoloader --no-interaction`.
6. Ask SiteCritter how to run these two commands **once** in the project root using PHP 8.3:

   ```sh
   php artisan key:generate
   php artisan migrate --force
   ```

   The first writes a new secret key into `.env`; do not share the key. Never regenerate it during routine deployments, because it invalidates encrypted data and sessions. The second creates the database tables.
7. Ensure the web server can write to `storage` and `bootstrap/cache`, while `.env` and all project files outside `public` are not served. Open the staging address and check the preview notice and four navigation links. Check that `https://YOUR-STAGING-DOMAIN/.env` does not reveal the environment file; if it does, take the site offline and ask SiteCritter to correct the document root.

**Updates:** Plesk Git pulls only update code; they do not automatically install changed dependencies or apply database migrations. Back up the database and application files, then use Composer and run `php artisan migrate --force` when the update instructions require it. Never run `migrate:fresh`, `migrate:refresh`, or `db:wipe` on a site with data. Confirm with SiteCritter that Git deployment cannot overwrite or delete `.env`, `storage`, or other persistent files; future gallery uploads must persist across deployments and be included in backups.

If Composer, commands, URL rewriting, the document root, or file permissions are unclear, ask SiteCritter to perform those steps. The exact no-SSH command procedure needs to be confirmed for your Plesk account. Do not work around it by exposing a web-based command runner.

## Local development

Install PHP and Composer. Create `.env` from `.env.example`, configure a local database, then run `composer install`, `php artisan key:generate`, and `php artisan migrate`. Start with `php artisan serve`. To run tests, install development dependencies and use `php artisan test`; tests use an in-memory SQLite database and require PHP's SQLite extension.

## Before launch

Complete the unfinished functionality and production deployment guide, configure verified email delivery, confirm backup restoration, obtain approved content and notices, and verify security and accessibility. Do not publish the staging preview as the finished site.
