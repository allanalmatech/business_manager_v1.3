# Security release checklist

- [x] Inventory PHP, MySQL/MariaDB, Flutter, web/mobile authentication and deployment assets.
- [x] Independently review key endpoints, release configuration and sampled Git history.
- [x] Apply defensive changes to the identified priority routes and run PHP lint and path resolver tests.
- [ ] Verify browser authorization, CSRF, both session backends and offline sync with staged role fixtures.
- [ ] Verify reset delivery, credential invalidation, password policy and token expiry.
- [ ] Validate concurrency, refund limits, reconciliation, and least-privilege database access.
- [ ] Verify private-path blocks, HTTPS, egress policy, upload execution restrictions, logging and restore procedures.
- [ ] Triage and rotate any credentials exposed in historical artifacts; verify access to archives and backups.
- [ ] Scan dependency advisories and verify production APK signing and provenance.
- [ ] Review remaining API field allowlists, rate limits, ownership and location controls.
- [ ] Obtain deployment approval after resolving high-severity findings or documenting approved compensating controls.
