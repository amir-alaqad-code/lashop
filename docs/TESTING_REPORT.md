# Test results

The recorded runs used Pest 4.7.3, PHP 8.4.28, and SQLite 3.54.1 on 12 December 2026. [Initial QA scan](evidence/initial/testing-ready.txt) · [Rerun](evidence/after/testing.txt)

| Run | Passed | Failed | Assertions |
| --- | ---: | ---: | ---: |
| Original upstream suite | 176 | 0 | 452 |
| F01–F05 on the original revision | 0 | 5 | 29 |
| F01–F05 after fixes | 5 | 0 | 29 |
| Suite before the extra F05 validation case | 181 | 0 | 481 |
| Suite with the F05 case on the original lockfile | 182 | 0 | 493 |
| Clean install with the final lockfile | 182 | 0 | 493 |

[Upstream run](evidence/baseline/original-tests.txt) · [Failing cases](evidence/verify/before-1.txt) · [Passing cases](evidence/verify/after-1.txt) · [Final run](evidence/final/qa-final.txt) · [Pint](evidence/final/pint-final.txt)

Run `php artisan test tests/Feature/AssignmentAuditTest.php --no-ansi` for the regression cases. The baseline migrations and seeders ran on a fresh SQLite file. Pest uses a separate in-memory database. [Tests](../tests/Feature/AssignmentAuditTest.php) · [Migrations and seeders](evidence/baseline/migrate-seed.txt)

## Setup notes and scope

The runner reported false negatives for some file readability and writability checks. The comparison used the same temporary Laravel cache paths and PHPUnit bootstrap on both revisions. Some saved logs shorten absolute paths to markers such as `<workspace>`. [First PHPUnit attempt](evidence/baseline/phpunit-sandbox-attempt.txt)

The first HTTP attempt could not reach the local instance. The final local preview was checked with both a browser and an HTTP client. Browser coverage is limited to that preview. Linux, macOS, external SMTP, and line coverage were outside this run. [First HTTP attempt](evidence/baseline/http-client-sandbox-attempt.txt) · [Final HTTP checks](evidence/final/preview-http.txt)
