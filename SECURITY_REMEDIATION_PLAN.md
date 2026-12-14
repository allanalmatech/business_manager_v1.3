# Security remediation plan

## Before releasing

See [the hardened deployment runbook](docs/HARDENED_DEPLOYMENT.md) and the follow-up section of the audit report for current implementation status. The checks below include validation and operational work after the code changes.

1. **Repository and credentials (BM-09):** Restrict access if historical artifacts may be public. Have an authorized operator inspect the dump, archives and config history off the web server. Identify affected accounts, suppliers and customers; coordinate password and key rotation, revoke affected sessions and tokens, and assess notification obligations. Do not alter shared history without a coordinated decision.
2. **Server and database (BM-10/BM-14):** Keep secrets, backups and Git metadata outside the document root. Block private paths and executable uploads in the virtual host. Restrict the installer to a private maintenance network while enabled. Use separate database identities for runtime and migrations; do not allow the web runtime to replace application code. Set `display_errors=Off`, verify production TLS and proxy headers, and review backup encryption, retention and restore drills.
3. **Authentication (BM-01–08):** Configure `public_url` in local `config/app.php` with the canonical HTTPS app URL. Verify the new credential binding covers login, logout, role changes and reset using disposable users on both browser session backends and mobile devices. Align return UI permissions with the API and verify location authorization. Validate offline cache removal and migrate legacy clients before treating permission changes as effective.
4. **Mobile releases and dependencies (BM-11/BM-15):** Provision a protected signing key, verify certificates on current builds, and document an upgrade path before replacing existing APKs. Require pinned build actions and least-privilege publishing. Scan the Flutter lockfile and inventory vendored JS against current advisories; record false positives and update compatibility tests.
5. **Money and egress (BM-12/BM-13):** Lock installment balances and reconcile refunded amounts against return lines; test simultaneous operations on a disposable database. Enforce outbound network policy for remote fetches and size limits across entry points. Keep provider and operator-entered payment events distinguishable.

## Follow-up review

Inventory remaining endpoints against the role, method and data-scope matrix. Review token lifetimes, privileged reauthentication/MFA, per-operation rate and size limits, third-party scripts, CSP in report-only mode, secure cookie configuration, and operational audit logging without sensitive fields. Owner approval and completed staging checks are required before deployment.
