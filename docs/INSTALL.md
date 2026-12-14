# Installing Business Manager

## Requirements

- PHP 8.0 or newer with `mysqli`, `mbstring`, `fileinfo`, `gd`
- MySQL 5.7+ or MariaDB 10.3+
- Apache with `mod_rewrite` (the `.htaccess` rules protect internal folders)
- Writable folders: `config/`, `uploads/`, `storage/`

## Security prerequisites

Before using `setup.php`, restrict access to the installer at the web-server or VPN layer, then create an empty `config/setup.enabled` file on the server. Remove the marker immediately after maintenance. Verify database and upload backups by restoring them into an isolated environment.

For password-reset email, set `public_url` in the untracked `config/app.php` to the canonical HTTPS URL, including the app subfolder if used.

## Install

1. Put the files on the server. To get one-click updates later, use git:
   `git clone https://github.com/allanalmatech/business_manager_v1.3.git`
2. Create an empty database and a database user in your hosting panel.
3. Open `https://your-site/setup.php` and fill in the form. You choose the admin username and password; no default accounts are created.
4. Sign in.

The installer writes `config/db.local.php` and `config/installed.lock`. Neither is tracked by git.

## Update

For a security-sensitive upgrade, follow the [hardened deployment runbook](HARDENED_DEPLOYMENT.md) before promoting the release.

Administration → Updates → **Check for updates** → **Update now**.
This pulls the latest code from git and applies any database changes. It only works when the site was installed with `git clone` and the host lets PHP run `git`. Otherwise upload the new files and press **Update database** on the same page.

## Uninstall

Browser uninstall is disabled. Decommissioning is a separate operator procedure subject to the site's backup and retention policy.

## Moving an existing install to this version

1. Back up the database.
2. Replace the files (or `git pull`).
3. Create `config/db.local.php` returning your database settings (copy the array shape from `config/db.php`).
4. Sign in as super admin and open Administration → Updates → **Update database**.

## Command line

`php seed_database.php` loads demo data. It resets demo account passwords, so never run it on a live shop.

## Scheduled job (reminders and clean-up)

Add one daily cron entry in your hosting panel:

    0 8 * * * php /home/USER/public_html/cron/run.php

Turn reminders on under Settings → Reminders. The job records every reminder it sends, so running it more than once a day never sends duplicates.

## Email and SMS

Settings → Email and Settings → SMS. Each has a test button. SMS supports Africa's Talking, EgoSMS, or any provider that accepts a send link.

## Tests

    BM_TEST_DB_USER=user BM_TEST_DB_PASS=pass php tests/run.php

Creates a new, uniquely named `bm_selftest_…` scratch database and retains it for inspection. It refuses to import into an existing database.
