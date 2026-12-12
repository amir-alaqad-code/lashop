# Fixes and verification

The same local requests and fixtures were run three times before and three times after the changes. Priorities reflect observed impact. F03 landed first because F01 needed the same total calculation. [Before](evidence/verify/before-1.txt) · [After](evidence/verify/after-1.txt) · [Regression tests](../tests/Feature/AssignmentAuditTest.php)

### F01 · Checkout total differs from the cart · Medium

For two items priced at 0.01 with an exchange rate of 1.666, the cart showed 0.04 and the order stored 0.03. The cart rounded each line and checkout rounded the aggregate. Checkout now saves the total of the rounded cart lines, so both show 0.04 and the stored unit prices remain 0.01. The transaction scan led to the request path, and the checkout test confirmed the customer-facing mismatch.

Original lines `app/Services/CartService.php:68–81` and `app/Http/Controllers/Frontend/Shop/OrderController.php:54–57`. Fix `6b2ab9a`.

### F02 · Literal underscore search misses orders · Low

Searching the admin order list for `Alpha_Beta` returned zero results because SQLite treated the backslash as a regular character without an `ESCAPE` clause. Adding that clause to the bound pattern returns the literal order. Searching for `Alpha` still returns both fixture orders. The narrower search is useful when a name or reference includes an underscore.

Original lines `app/Http/Controllers/Admin/OrderController.php:18–24`. Fix `09ee1a0`. [Finding and initial search signal](INITIAL_FINDINGS.md)

### F03 · Cart loads the same products twice · Low

A 12-item cart loaded products once for the lines and again for the total. After reusing the loaded lines, `GET /cart` records one product query instead of two. The same 12 lines and total of 36.00 render. The counted queries confirm the duplicate load flagged by the scan.

Original lines `app/Http/Controllers/Frontend/Shop/CartController.php:15–20` and `app/Services/CartService.php:79–81`. Fix `e88f70b`.

### F04 · Brand filters run two extra queries · Low

The category controller loaded selected product IDs and recalculated counts that the original aggregate already had. With seven test products, including a hidden one and one outside the category, product queries fell from six to four. The selected brand still returns two products, and the brand counts stay at three and two. The fixture confirms the scan lead and guards against dropping results.

Original lines `app/Http/Controllers/Frontend/Shop/CategoryController.php:38–68`. Fix `821e3fc`. [Benchmark](PERFORMANCE_REPORT.md)

### F05 · Admin order writes load one product per line · Low

Create and update called `findOrFail()` inside the loop. Each request loaded products six times for six lines and five distinct products. Batch loading inside the transaction brings that down to one read. The requests still save all six lines, including both for the repeated product, and the totals remain 60.00 and 65.00 for create and update. The transaction scan led to the loop, and query logging confirmed the extra reads.

Original lines `app/Http/Controllers/Admin/OrderController.php:79–94,149–164`. Fix `09ba5c5`.

A follow-up check found that the existence rule could accept an array, and integer conversion could then select the wrong product. Both requests now validate a single integer product ID before checking existence. Tests show that malformed lines return an error and leave existing orders intact. Ordinary numeric strings still pass. Fix `41831a7`. [Before validation fix](evidence/final/f05-before.txt) · [After](evidence/final/f05-after.txt)

## Scope

The query comparison used the original dependency lockfile to isolate the application changes. The HTTP and memory results cover one local filter route. Package updates and broader security scope are documented separately. [Performance](PERFORMANCE_REPORT.md) · [Security](SECURITY_REPORT.md) · [Review notes](SUBMISSION.md#personal-review-notes)
