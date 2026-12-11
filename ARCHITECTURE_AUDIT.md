# Core PHP MVC Architecture Audit

Date: 2026-12-11
Project: Smart Tech custom PHP MVC

## Scope and compatibility

Reviewed Composer configuration, Apache rules, bootstrap, configuration, database layer, router, base controller, helpers, error handler, error pages, existing controllers/models/views, and the tracked working-tree changes. The existing non-namespaced class names and static `Database::fetch*` API are compatibility constraints. `NE-Admin`, assets, uploads, and the database schema are out of scope.

## Findings

### Critical security and runtime issues

- `index.php` starts a session with default cookie settings and exposes diagnostic/test routes unconditionally, including a route that deliberately throws an exception.
- `test-database.php` is directly addressable as a PHP file and prints the current database name.
- `.htaccess` allows requests for real files and directories to bypass the front controller. It lacks the previously tracked Git/SVN and broad sensitive-file protections and upload PHP execution protection. Its fixed `/smart-tech/` rewrite base is unsuitable for deployment at a domain root.
- Database credentials are hardcoded in `config/database.php`; connection errors are sent to PHP's default error log with their raw driver message.
- Error output is always generic, regardless of `APP_ENV`; the root 500 page is empty. Logging and output-buffer failure handling are incomplete.

### Architecture gaps

- Router lacks HEAD, route names/URL generation, groups, middleware, duplicate-route and method validation. It decodes an entire path before matching, does not support a configurable base path, and has inconsistent 404/405 output.
- Database has lazy shared PDO and native prepared statements, but no explicit parameter binding API, close/reconnect policy, transaction callback, or consistent error handling. Current Product model relies on static fetch helpers.
- Controller rendering can leave output buffers open when a view throws. Error handling methods are inconsistent and refer to missing error views.
- Helpers lack session lifecycle and accessors, request helpers, validation, formatting, slug/SEO utilities, upload validation, and authentication primitives. CSRF verification only checks a POST token and is not integrated with state-changing route middleware.
- Configuration hardcodes a local URL/environment and has no safe environment loading strategy. `.gitignore` is empty and `.env` contains no documented keys.
- Most controllers, models, and layouts are empty placeholders. Product is the only implemented model. These are not website feature work and should remain so.

### Existing changes and verification

- The working tree contains user changes and generated/untracked files. Preserve existing files and avoid unrelated cleanup.
- PHP 8.0.30 and Composer 2.11.3 are installed.
- PHP syntax checks passed for the current PHP files.
- `app.log` shows earlier controller autoload failures and deliberate test-route exceptions, confirming stale/incomplete classmap generation and the risk of public diagnostics.
- No architecture test suite exists. Database and HTTP behavior remain unverified.

## Implementation priorities

1. Keep the existing class names and static Database API; add compatible database methods and environment-backed connection settings.
2. Add secure environment/session bootstrap and move diagnostics behind development-only or CLI checks.
3. Complete Router, Controller, helpers, and ErrorHandler with safe failure paths and compatibility defaults.
4. Restore secure Apache protections while supporting both `/smart-tech/` and domain-root installs; block PHP execution in uploads and direct access to sensitive/test files.
5. Add reusable error pages, README documentation, and CLI smoke tests that do not mutate real application data.
6. Regenerate Composer autoload metadata and run syntax plus smoke tests; report database/service prerequisites separately.
