# Lashop audit case study

This fork documents a review of a working Laravel store. The scope was checkout totals, order search, database reads, and order validation. The [public audit history](https://github.com/amir-alaqad-code/lashop/commits/audit/) includes the upstream commits, the baseline, and the fixes.

## Evidence at a glance

| Stage | Evidence |
| --- | --- |
| Establish the baseline | [Source and Git history](evidence/baseline/git-history.txt) · [Original test suite](evidence/baseline/original-tests.txt) |
| Review the application | [Five external skills and local workflows](SKILLS_MANIFEST.md) · [Initial findings](INITIAL_FINDINGS.md) · [Read-only baseline replay](evidence/final/upstream-skills-baseline-replay.txt) |
| Verify and fix | [Five findings and their fixes](IMPROVEMENTS.md) · [False positives and security checks](SECURITY_REPORT.md) |
| Check the result | [Query counts and benchmark](PERFORMANCE_REPORT.md) · [Final tests](TESTING_REPORT.md) · [Browser preview](PREVIEW.md) |

## Personal review notes

### 1. What made the query comparison fair?

F04 uses the same seven-product fixture and selected brand on both revisions. Query logging starts after seeding. Both runs return two products and brand counts of three and two. Total queries fall from 12 to 10. [Fixture](../tests/Feature/AssignmentAuditTest.php#L75) · [Before](evidence/verify/before-1.txt) · [After](evidence/verify/after-1.txt)

### 2. Why did the literal underscore search miss an order?

The code added a backslash before the underscore. SQLite needed an explicit `ESCAPE` clause to interpret that backslash. With the clause and the bound pattern, `Alpha_Beta` finds one order and `Alpha` still finds both. [Order search](../app/Http/Controllers/Admin/OrderController.php#L18) · [Regression test](../tests/Feature/AssignmentAuditTest.php#L43)

### 3. What did batching and validation each fix?

Batching reduced product reads from six to one and still saved all six order lines. Validation requires one existing product ID per line. The test checks that an array of IDs is rejected and that the original order survives a rejected update. [Query results](PERFORMANCE_REPORT.md) · [Validation test](../tests/Feature/AssignmentAuditTest.php#L133)

### 4. How was admin access checked?

The admin routes use `auth` and `admin`. The order tests confirm a login redirect for guests and HTTP 403 for signed-in users without the admin role. The result covers the tested routes and roles. [Route group](../routes/web.php#L67) · [Access tests](../tests/Feature/Admin/OrdersTest.php#L10) · [Security scope](SECURITY_REPORT.md)

### 5. What do the screenshots show?

The storefront, filtered catalog, and cart responded on a local Laravel server with production settings and debug mode off. The cart screenshot shows a product added through the browser. A public deployment or load test would require separate measurements. [Preview setup](evidence/final/preview-environment.txt) · [HTTP results](evidence/final/preview-http.txt) · [Cart screenshot](screenshots/cart.jpg)
