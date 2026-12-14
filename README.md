# Dentcure

A WordPress site for a dental clinic, built with a custom theme (`Dentcure`) on top of standard WordPress core, running locally via XAMPP.

## Stack

- WordPress core (`wp-admin/`, `wp-includes/`, root `wp-*.php` files)
- Custom theme: `wp-content/themes/dentcure` — page templates for Home, About, Services, FAQ, Case Studies, Contact, Appointment, plus single templates for doctors and services and a `service_category` taxonomy archive
- Plugins:
  - `advanced-custom-fields-pro` — custom fields used throughout the theme's page templates
  - `custom-post-type-ui` — registers the custom post types/taxonomies the theme relies on (e.g. doctors, services)
  - `disable-gutenberg` — keeps the classic editor for content entry

## Local setup (XAMPP)

1. Place this folder in `xampp/htdocs/` (already matches `dentcure`).
2. Create a MySQL database named `dentcure` (via phpMyAdmin or the MySQL CLI).
3. Copy `wp-config-sample.php` to `wp-config.php` and fill in your local DB settings (DB name `dentcure`, your MySQL user/password) and a fresh set of secret keys/salts from the [WordPress secret-key generator](https://api.wordpress.org/secret-key/1.1/salt/).
4. Start Apache + MySQL in XAMPP and visit `http://localhost/dentcure/` to run the WordPress install, or import an existing database export if you have one.
5. Activate the `Dentcure` theme and the plugins listed above under **Plugins** in `wp-admin`.

## Notes

- `wp-config.php` and `wp-content/debug.log` are intentionally excluded from this repo (see `.gitignore`) — they hold environment-specific DB credentials/secrets and local debug output, not source code.
- `advanced-custom-fields-pro` is a licensed/paid plugin bundled here for local development; keep that in mind regarding redistribution if this repository is public.
