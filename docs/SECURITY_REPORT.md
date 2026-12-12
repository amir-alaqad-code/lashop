# Security review

The local scan on 12 December 2026 covered route middleware, SQL bindings, Blade output, CSRF, and mass assignment. [Initial scan](evidence/initial/security-ready.txt) · [Rerun](evidence/after/security.txt)

| Area | Evidence and result |
| --- | --- |
| Authorization | The admin group applies `auth` and `admin`. The role middleware rejects non-admin users. Guest and non-admin order tests exercise these checks. The category form's `authorize() = true` was a false positive for missing authorization on those routes. [Routes](../routes/web.php#L67) · [Alias](../bootstrap/app.php#L16) · [Middleware](../app/Http/Middleware/IsAdmin.php#L13) · [Tests](../tests/Feature/Admin/OrdersTest.php#L10) |
| SQL | Storefront search uses a fixed SQL expression and a bound pattern. That scan flag was a false positive for SQL injection at this site. F02 concerned literal matching in admin order search. [Storefront search](../app/Http/Controllers/Frontend/SearchController.php#L43) · [Admin search](../app/Http/Controllers/Admin/OrderController.php#L21) · [Test output](evidence/verify/after-1.txt) |
| CSRF | The expanded route list shows CSRF middleware. The cart form includes `@csrf` and the local browser captured a successful add-to-cart flow. [Route scan](evidence/after/security.txt) · [Blade form](../resources/views/frontend/shop/cart.blade.php#L23) · [Cart screenshot](screenshots/cart.jpg) |
| Mass assignment | The User model allows name, email, and password. The role flag `is_admin` sits outside `$fillable`. [User model](../app/Models/User.php#L15) |
| XSS | The scan listed raw Blade output sites. Product descriptions pass through Markdown with `html_input=strip`, which addresses raw input HTML in that field. Other output contexts remain open. [Product model](../app/Models/Shop/Product.php#L75) |

## Dependencies and runtime files

The original lockfiles yielded 85 Composer advisories across 12 packages and six affected npm packages. After the query comparisons, the locked dependencies were updated. Both registry scans reported zero advisories on the final lockfiles on 12 December 2026. [Composer before](evidence/verify/dependency-audit.txt) · [Composer after](evidence/final/composer-audit-after.json) · [npm before](evidence/final/npm-audit-before.json) · [npm after](evidence/final/npm-audit-after.json)

The upstream revision tracked an `.env` and a SQLite database. The audited tree starts from `.env.example` and a newly migrated database. The upstream commits remain in Git history. [Baseline tracked files](evidence/baseline/source.txt)

## Scope

The dependency results reflect the advisory catalogs on the run date. The checks cover the routes, fields, and local browser actions listed above. Public hosting settings and full XSS coverage would require separate review.
