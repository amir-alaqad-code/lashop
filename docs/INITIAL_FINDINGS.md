# Initial findings

The five local audit workflows ran their collectors on the original revision before fixes. The table links selected scan signals to the independent checks that followed. Priority reflects the initial triage. Source lines refer to the original revision.

| ID | Signal and original location | Initial lead | Priority | Verification | Proposed fix or next check |
| --- | --- | --- | --- | --- | --- |
| F01 | A01, `Frontend/Shop/OrderController.php:35` and P02, `CartService.php:67`. [Architecture](evidence/initial/architecture-ready.txt) · [Performance](evidence/initial/performance-ready.txt) | Trace checkout arithmetic and the cart line source | Medium | Partial lead. The test confirmed a rounding mismatch. | Persist the total of the rounded cart lines. |
| F02 | A03, `routes/web.php:78` and P02, `Admin/OrderController.php:31`. [Architecture](evidence/initial/architecture-ready.txt) · [Performance](evidence/initial/performance-ready.txt) | Follow the search into the order list | Medium | Partial lead. The request confirmed a literal matching error. | Declare the `LIKE` escape character and keep the pattern bound. |
| F03 | P02, `app/Services/CartService.php:65–81`. [Performance](evidence/initial/performance-ready.txt) | Count cart product loads | Low | Confirmed duplicate load | Reuse the loaded products when calculating the total. |
| F04 | D02/D03, `Frontend/Shop/CategoryController.php:38–57`. [Database](evidence/initial/database-ready.txt) | Trace brand counts after selecting a filter | Low | Confirmed redundant queries | Reuse the existing brand aggregate and keep the results filter. |
| F05 | A01, `Admin/OrderController.php:67,136`. [Architecture](evidence/initial/architecture-ready.txt) | Trace reads inside order transactions | Low | Partial lead. Counting queries found a load per line. | Batch product reads and require one valid ID per line. |
| S01-FP | S01, `Frontend/SearchController.php:43–44`. [Security](evidence/initial/security-ready.txt) | Raw SQL in storefront search | Medium if input were interpolated | False positive for SQL injection at this site. The pattern is bound. | Keep the binding. |
| S04-FP | S04, `SaveCategoryRequest.php:12–14` and `routes/web.php:67`. [Security](evidence/initial/security-ready.txt) | Form request returns `true` from `authorize()` | High if route were public | False positive for missing authorization. The group has `auth` and `admin`. | Confirm access through the route group. |
| S02-U | S02, Blade raw output expressions. [Security](evidence/initial/security-ready.txt) | Trace HTML output to its source | Unrated | Open across all contexts | Trace each input and output context before changing markup. |
| D03-U | D03, `database/migrations/`. [Database](evidence/initial/database-ready.txt) | Inventory indexes and relationships | Unrated | Index need remains unconfirmed | Check a plan with representative data before proposing an index. |

## Scope

The [raw scan logs](evidence/initial/) contain the full pattern matches. Artisan failed on the first security and testing runs. The `*-ready.txt` logs capture the reruns on the original code after dependencies were available. The separate [external-skill replay](evidence/final/upstream-skills-baseline-replay.txt) also used the original revision.
