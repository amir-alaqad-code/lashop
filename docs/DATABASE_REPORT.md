# Database review

Lashop uses SQLite. `Product` belongs to a category and a brand. `Order` has many items. The scan looked at relationship access, repeated loads, and the schema's foreign keys and indexes. [Product model](../app/Models/Shop/Product.php#L44) · [Order model](../app/Models/Shop/Order.php#L37) · [Initial scan](evidence/initial/database-ready.txt) · [Rerun](evidence/after/database.txt)

| ID | Query change |
| --- | --- |
| F03 | Cart item loading already used a batch query. The request used to call it twice, so the total now uses the loaded lines. |
| F04 | Excluding products from the selected brands could not change counts for any other brand. The controller reuses the existing aggregate and applies the filter to the product list. |
| F05 | Product reads move out of the per-line loop for order create and update. The transaction loads products by ID once and still saves every submitted line, including repeated products, with its own title and price snapshot. |

The F05 total includes validation and writes. The product lookup count tracks only the model reads affected by batching. [Query counts](PERFORMANCE_REPORT.md) · [Before](evidence/verify/before-1.txt) · [After](evidence/verify/after-1.txt) · [Regression tests](../tests/Feature/AssignmentAuditTest.php)

## Scope

The checks used in-memory SQLite fixtures. The index inventory is a starting point for review. An index recommendation would need a query plan and representative data. The fixes use the existing schema.
