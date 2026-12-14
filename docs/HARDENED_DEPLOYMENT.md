# Hardened Business Manager deployment

## Release gates

1. Identify the deployment checkout, web server, database and rollback owner. Confirm the repository push and the server rollout are separate operations. Use a staging environment with a disposable database and mail sink.
2. Take encrypted backups of the live database and uploaded files. Verify a restore in isolation and record the restore point. Do not import `sql/business_manager_clean.sql`, run `seed_database.php`, use the setup installer, or run database-reset tools against an existing installation.
3. Apply pending migrations to a staging clone first. Migration `008_credential_bindings.php` adds nullable columns to the existing remember-token, reset-token and device tables. It does not drop tables, modify business records or backfill credentials. Expect a one-time sign-in on browsers and devices, and request new reset links. Old credentials remain in storage according to existing retention settings but are no longer accepted. Verify browser and mobile sessions stop working after a password change.
4. Set `public_url` in the untracked `config/app.php` to the canonical HTTPS app URL. Verify reset email delivery, both web session backends, the role and location matrix, and mail/SMS limits. Remote image import now requires PHP cURL, HTTPS and public IPv4; test trusted supplier URLs and enforce an outbound firewall policy as defense in depth.
5. Exercise simultaneous installment payments, edits and deletes on disposable records. Reconcile the ledger to the stored balance, confirm refund caps, and verify exactly one restock on return completion. Do not repair historical ledger discrepancies automatically.
6. Verify virtual-host restrictions for private files and executable uploads. Keep the setup marker absent on live sites, use a separate migration identity, and limit the web user to runtime permissions. Review database access, backups, TLS and error logging with the host administrator.
7. Triage historical Git dumps, logs and archives. Rotate credentials and revoke tokens as warranted; assess customer-data exposure. Scan dependencies against current advisories. Close release blockers or get documented approval for compensating controls before promoting.

## Mobile distribution

The APK workflow is manually triggered and does not replace the public release. Configure a protected `mobile-release` environment with the `BM_ANDROID_KEYSTORE_B64`, `BM_ANDROID_STORE_PASSWORD`, `BM_ANDROID_KEY_PASSWORD` and `BM_ANDROID_KEY_ALIAS` secrets and the lowercase SHA-256 certificate fingerprint in `BM_ANDROID_SIGNER_SHA256`. Check that the signer and version code allow existing phones to upgrade before publishing a verified artifact. On explicit offline-sync permission denial, upgraded devices clear downloaded lookup tables and preserve unsent transactions. Legacy and offline devices still require a managed upgrade or cache-removal procedure.

## Rollout and rollback

Promote the exact tested revision. Make an application-only rollback available and keep the additive database fields in place. If rollback would reopen an access-control issue, take the affected route or application offline instead. On successful rollout, verify the sign-in page, POS, returns, mobile sync, and audit events with authorized test accounts. Record migration status and confirm that existing record counts match the backup baseline, allowing for legitimate new transactions.
