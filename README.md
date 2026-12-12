# Lashop · Laravel audit and fixes

This case study follows five fixes in Lashop, Igor Veselov’s MIT-licensed Laravel storefront. The catalog, checkout, and admin order screens gave the review real request paths to exercise with local SQLite fixtures. The baseline is upstream `v2.0`, commit `3e0c1ea81fb2b2cd7945dc10bc3f146dca282464` from 13 June 2026. [Upstream source](https://github.com/igoves/lashop/tree/3e0c1ea81fb2b2cd7945dc10bc3f146dca282464) · [MIT license](LICENSE)

![Lashop storefront captured from the local production-mode preview](docs/screenshots/storefront.jpg)

[Catalog filter](docs/screenshots/catalog-filter.jpg) · [Cart and checkout](docs/screenshots/cart.jpg) · [Capture environment](docs/PREVIEW.md)

## What changed

| Finding | Change | Verified behavior |
| --- | --- | --- |
| F01 | Use the same line-level rounding for the cart and persisted order | A cart showing 0.04 now saves 0.04, where it previously saved 0.03 |
| F02 | Bind order-search values and escape literal SQL LIKE characters | Searching for `Alpha_Beta` returns the literal match |
| F03 | Reuse the product collection when calculating the cart total | Product lookups on the test cart went from 2 to 1 |
| F04 | Reuse the existing aggregate when applying a brand filter | Product queries on the filtered category went from 6 to 4 |
| F05 | Batch product reads and require each order line to reference one integer ID | Product lookups per admin order request went from 6 to 1, and malformed lines leave orders unchanged |

[Evidence and scope](docs/IMPROVEMENTS.md) · [Query fixtures and method](docs/PERFORMANCE_REPORT.md) · [Package audits](docs/SECURITY_REPORT.md)

The final test run passed 182 tests with 493 assertions. Filtering a category used 10 queries instead of 12 in the fixed-data test. [Test results](docs/TESTING_REPORT.md) · [Query counts](docs/PERFORMANCE_REPORT.md#query-counts)

## Run locally

Use PHP 8.4.28 or a newer compatible version in the 8.4 series, Composer 2, Node.js 22.12+ or another version supported by the lockfile, and the PHP `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, and `gd` extensions. `composer check-platform-reqs` checks the full extension set. Composer and npm need registry access. The asset build also fetches fonts from Bunny Fonts.

From the project root, initialize the environment and an empty SQLite file.

```powershell
# Windows PowerShell
Copy-Item .env.example .env
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite | Out-Null
}
```

```sh
# Linux or macOS
cp .env.example .env
touch database/database.sqlite
```

Then run these commands on either platform.

```sh
composer install
composer check-platform-reqs
php artisan key:generate
php artisan migrate
php artisan db:seed --class=SettingsSeeder
npm ci --ignore-scripts
npm run build
php artisan test
php artisan serve --host=127.0.0.1 --port=8000
```

Open [the storefront](http://127.0.0.1:8000/). The seeded setup contains store settings. To sign in as an administrator on your own local installation, run `php artisan tinker` and create a local account with a generated password.

```php
$password = Illuminate\Support\Str::password(24);
$user = new App\Models\User([
    'name' => 'Local Admin',
    'email' => 'local-admin@example.test',
    'password' => $password,
]);
$user->is_admin = true;
$user->save();
echo $password.PHP_EOL;
```

Use that account at [the login page](http://127.0.0.1:8000/login), then open [the admin dashboard](http://127.0.0.1:8000/admin). Local email uses the configured log mailer.

## Review and reproduce

```sh
php artisan test tests/Feature/AssignmentAuditTest.php --no-ansi
composer audit --locked
npm audit
php .agents/audit/collect.php security
php .agents/audit/collect.php performance
php .agents/audit/collect.php database
php .agents/audit/collect.php architecture
php .agents/audit/collect.php testing
```

The collector uses ripgrep. The five installed upstream skills, their Git revisions, and the original audit procedure are in the [skill manifest](docs/SKILLS_MANIFEST.md). The [initial findings](docs/INITIAL_FINDINGS.md) keep tool leads and verified results traceable.

| Report | Focus |
| --- | --- |
| [Security](docs/SECURITY_REPORT.md) | Boundaries, false positives, and locked packages |
| [Performance](docs/PERFORMANCE_REPORT.md) | Query counts and what was measured |
| [Database](docs/DATABASE_REPORT.md) | Eloquent access patterns and SQLite |
| [Code review](docs/CODE_REVIEW_REPORT.md) | Causes and boundaries of the changes |
| [Testing](docs/TESTING_REPORT.md) | Original suite, failing reproductions, and final checks |
| [Audit case study](docs/SUBMISSION.md) | Baseline, evidence map, and review notes |

The screenshots show a local preview with production settings and a dedicated SQLite database. [Preview details](docs/PREVIEW.md)
