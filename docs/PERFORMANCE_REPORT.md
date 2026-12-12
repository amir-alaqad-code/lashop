# Performance review

The initial scan marked query, cache, and asset paths for follow-up. The strongest comparison came from counting SQL during feature requests with fixed data. [Initial scan](evidence/initial/performance-ready.txt) · [Rerun](evidence/after/performance.txt)

## Query counts

Both versions ran on Windows NT 10.0.26300.0, an Intel x64 host with 16 logical processors, using PHP 8.4.28 and SQLite 3.54.1. The tests use in-memory SQLite and array-backed cache and sessions. Each fixture was built before enabling `DB::enableQueryLog()`. The log was cleared before each request. Counts matched across three runs per version. [Environment](evidence/baseline/source.txt) · [SQLite version](evidence/baseline/sqlite.txt) · [Test setup](../phpunit.xml)

| ID | Request and fixture | Total queries, before → after | Target queries, before → after |
| --- | --- | --- | --- |
| F03 | `GET /cart`, one unit of each of 12 products | 5 → 4 | Product loads 2 → 1 |
| F04 | `GET /audit-catalog`, seven products and one of two brands selected | 12 → 10 | Queries on `shop_products` 6 → 4 |
| F05 | `POST /admin/orders`, six lines and five distinct products | 21 → 16 | Product loads 6 → 1 |
| F05 | `PATCH /admin/orders/{order}`, same order with one quantity changed | 21 → 16 | Product loads 6 → 1 |

F04 still returned two products and brand counts of three and two. F05 still saved six lines, including both lines for the repeated product. [Before](evidence/verify/before-1.txt) · [After](evidence/verify/after-1.txt) · [Regression tests](../tests/Feature/AssignmentAuditTest.php)

## Local HTTP and memory sample

F04 was also measured on `GET /electronics?brand[0]=2`. Both local servers used PHP 8.4.28, Laravel 13.15.0, and copies of the same catalog with 65 products, 20 categories, and eight brands. Only the F04 controller differed. The runs used production settings, array cache and sessions, and disabled CLI OPcache. Each side had five warm-up requests and ten timed requests, with the request order alternated. [Raw runs and method](evidence/final/f04-http-and-memory.txt)

| Median | Before | After |
| --- | ---: | ---: |
| `curl time_total` | 207.47 ms | 197.62 ms |
| `memory_get_peak_usage(false)` | 24,798,872 bytes | 24,793,040 bytes |

## Scope

The response-time ranges overlap. Peak PHP memory includes application startup and differs by less than 6 KB. The reliable change in this sample is the SQL count. Cache hit rate, concurrent load, and other database engines were outside the measurement.
