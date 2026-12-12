# Code review

The architecture scan traced routes, transactions, and state changes. Local requests and SQLite assertions then checked what the affected code actually did. [Initial scan](evidence/initial/architecture-ready.txt) · [Rerun](evidence/after/architecture.txt)

| ID | Design decision |
| --- | --- |
| F01 | Use the rounded cart lines as the source of the checkout total. Preserve the original item prices on the order. |
| F02 | Keep name, email, and phone search parameter-bound. Give the literal escape character the same meaning as in storefront search. |
| F03 | Load the cart lines once and pass them to the existing total calculation. |
| F04 | Reuse the category's brand counts and keep the selected-brand filter on the product list. |
| F05 | Share product loading and line persistence between create and update. Keep each write transactional and calculate totals from the order lines. |

The changes stay within the controllers and cart service for the affected requests. The source locations and regression checks are in the [fix log](IMPROVEMENTS.md).

## Scope

The review followed the tested request paths. Concurrent updates and controllers outside those paths would need separate coverage.
