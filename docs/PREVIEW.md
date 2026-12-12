# Browser preview

The screenshots show Lashop running locally at `127.0.0.1:8195` on Laravel 13.46.0. The preview used built assets, cached config and routes, and `APP_ENV=production` with `APP_DEBUG=false`. A dedicated SQLite copy held the original demo catalog, with descriptive names for three sample products. [Runtime settings](evidence/final/preview-environment.txt)

| Screenshot | What it shows |
| --- | --- |
| [Storefront](screenshots/storefront.jpg) | Demo product cards on the home page |
| [Brand filter](screenshots/catalog-filter.jpg) | Electronics filtered to Samsung |
| [Cart](screenshots/cart.jpg) | A product added through the site, the cart total, and the checkout form |

The page captures came from the browser. The product photos came from the upstream project. The HTTP log records the routes checked in this local preview. [HTTP checks](evidence/final/preview-http.txt)
