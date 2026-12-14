# Security test results

| Check | Result | Scope |
|---|---|---|
| `php tests/security.php` | Passed: six checks | Temporary local fixtures; image resolver handles valid, missing, non-image, external, absolute, and nested paths. No database or HTTP traffic. |
| `php -l` on 179 PHP files | Passed | All tracked PHP files plus the new security test and migration. Syntax only. Local XAMPP PHP CLI. |
| `git diff --check` | Passed | Git reported line-ending conversion notices only. |
| Independent review | Completed | Static review of API, deployment and revised controls; remaining concerns are tracked in the report. |
| Database suite (`tests/run.php`) | 32 passed, 0 failed | New isolated local scratch databases only; existing databases are refused. Verified schema, additive migration idempotency, browser credential invalidation, successful reset and rejection of used or stale links, and stock/tax checks. An earlier run caught a credential-tag collation mismatch; binary comparison fixed it. No database was dropped. |
| Dart static analysis | Completed, informational findings only | `dart analyze` reported four style lints and no warnings or errors in the three changed files. `flutter analyze --no-pub` timed out; an APK was not built. |
| Staging permission matrix and session, email, upload and financial workflows | Not run | Requires a runnable isolated deployment, test roles and sandbox configuration. Test normal permitted workflows as well as 401/403/405 responses. |
| Production configuration, dependency advisories, deployed APK signatures | Not verified | Requires operator access or an advisory and artifact scan. |

Lint and unit checks do not establish deployed security. No active production testing or exploit execution was performed.
