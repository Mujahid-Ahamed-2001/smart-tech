# Architecture Test Plan

Run `php tests/smoke.php` for local PHP-only checks. Set `RUN_DATABASE_TESTS=1` in the process environment to include PDO checks. The database suite uses `SELECT` statements, empty transactions, and a connection-scoped temporary table; it does not change application tables or schema.

| Area | Verification | Current result |
| --- | --- | --- |
| PHP syntax | `php -l` over PHP files outside `vendor/` and `NE-Admin/` | Passed |
| Composer | `composer validate --no-check-publish` | Passed with optional missing-license warning |
| Production root URL/route table | `APP_ENV=production`, `APP_URL=https://example.com`, then `php tests/bootstrap_production.php` | Passed |
| Autoload/helpers | Load Composer; check helper and core class availability | Passed |
| URL helpers | Base URL for subdirectory deployment | Passed |
| GET routing | Multiple named parameters and percent decoding | Passed |
| POST, PUT, PATCH, DELETE | Route dispatch with CSRF token | Passed |
| HEAD | Explicit HEAD route and GET fallback suppress body | Passed |
| Route matching | Optional trailing slash, group prefix, middleware | Passed |
| Named routes | Dynamic URL and query parameter generation | Passed |
| 404 and 405 | Status and generic error page | Passed |
| 403 response | CSRF middleware and 403 page | Passed |
| 500 exception rendering | Isolated CLI child process writes only to a temporary log | Passed |
| Controller/view | Controller invocation, view/layout output | Passed |
| Output buffering | View exception restores prior buffer depth | Passed |
| Session and CSRF | Session set/get and valid/invalid tokens | Passed |
| Error logging | Writes to a temporary test log outside project data | Passed |
| Upload validation | Rejects absent upload safely | Passed |
| PDO connection | `php test-database.php` | Passed locally |
| PDO prepared query/fetch | Placeholder `SELECT` and `fetchAll` | Passed locally |
| PDO insert/execute/last ID | Insert into temporary table | Passed locally |
| PDO transaction | Commit and rollback | Passed locally |
| JSON response and redirect headers | Local Apache development-only probes | Passed |
| Upload acceptance | Requires a real HTTP multipart upload fixture | Not covered by current smoke runner |
| Apache rewrite/security | Local Apache subdirectory routes, robots/sitemap URLs, storage/vendor/Git denial, direct PHP canonicalization | Passed locally; production host still needs verification |
| Production cookie/HTTPS behavior | Verify with the actual TLS/proxy configuration | Manual deployment check |

The smoke runner never exposes a public test route. Development-only diagnostics are registered only when `APP_ENV=development`.
