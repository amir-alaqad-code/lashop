<?php

use App\Models\Setting;
use App\Models\Shop\Brand;
use App\Models\Shop\Category;
use App\Models\Shop\Order;
use App\Models\Shop\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

function auditProductSelects(): int
{
    return collect(DB::getQueryLog())->filter(
        fn (array $entry) => str_starts_with($entry['query'], 'select * from "shop_products"')
    )->count();
}

function auditEvidence(string $id, array $values): void
{
    if (getenv('LASHOP_AUDIT_METRICS') === '1') {
        fwrite(STDERR, "$id ".json_encode($values, JSON_THROW_ON_ERROR).PHP_EOL);
    }
}

test('F01 checkout stores the sum of the rounded cart lines', function () {
    Setting::factory()->create(['slug' => 'rate', 'value' => '1.666']);
    $products = Product::factory()->count(2)->create(['cost' => '0.01']);
    $cart = $products->mapWithKeys(fn (Product $product) => [$product->id => 1])->all();

    $response = $this->withSession(['cart' => $cart])->get('/cart')->assertOk();
    $shown = $response->viewData('total');
    $this->post('/orders', ['name' => 'Audit Customer', 'phone' => '123456'])
        ->assertRedirect(route('orders.success'));

    $order = Order::sole();
    auditEvidence('F01', ['cart_total' => $shown, 'stored_total' => $order->total]);
    expect($shown)->toBe(0.04)
        ->and($order->items)->toHaveCount(2)
        ->and($order->items->pluck('price')->all())->toBe(['0.01', '0.01'])
        ->and($order->total)->toBe('0.04');
});

test('F02 order search matches a literal underscore and still finds regular text', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $expected = Order::factory()->create(['name' => 'Alpha_Beta', 'email' => null, 'phone' => '1111']);
    Order::factory()->create(['name' => 'AlphaXBeta', 'email' => null, 'phone' => '2222']);
    $this->actingAs($admin);

    $response = $this->get(route('admin.orders.index', ['search' => 'Alpha_Beta']))->assertOk();
    $names = $response->viewData('orders')->pluck('name')->all();
    $regular = $this->get(route('admin.orders.index', ['search' => 'Alpha']))->assertOk();
    auditEvidence('F02', ['literal_matches' => $names, 'ordinary_matches' => $regular->viewData('orders')->count()]);
    expect($regular->viewData('orders')->count())->toBe(2)
        ->and($names)->toBe([$expected->name]);
});

test('F03 cart renders with one product SELECT', function () {
    $products = Product::factory()->count(12)->create(['cost' => '3.00']);
    $cart = $products->mapWithKeys(fn (Product $product) => [$product->id => 1])->all();

    $this->withSession(['cart' => $cart]);
    DB::flushQueryLog();
    DB::enableQueryLog();
    $response = $this->get('/cart')->assertOk();
    $selects = auditProductSelects();
    $queries = count(DB::getQueryLog());
    DB::disableQueryLog();

    auditEvidence('F03', ['products' => 12, 'product_selects' => $selects, 'all_queries' => $queries]);
    expect($response->viewData('items'))->toHaveCount(12)
        ->and($response->viewData('total'))->toBe(36.0)
        ->and($selects)->toBe(1);
});

test('F04 brand filter retains facet counts without extra product queries', function () {
    $category = Category::factory()->create(['slug' => 'audit-catalog']);
    $chosen = Brand::factory()->create(['title' => 'Audit Selected']);
    $other = Brand::factory()->create(['title' => 'Audit Other']);
    Product::factory()->count(2)->create(['cat_id' => $category->id, 'brand_id' => $chosen->id]);
    Product::factory()->count(3)->create(['cat_id' => $category->id, 'brand_id' => $other->id]);
    Product::factory()->hidden()->create(['cat_id' => $category->id, 'brand_id' => $chosen->id]);
    Product::factory()->create(['brand_id' => $other->id]);

    DB::flushQueryLog();
    DB::enableQueryLog();
    $response = $this->get(route('categories.show', ['path' => 'audit-catalog', 'brand' => [$chosen->id]]))->assertOk();
    $queries = collect(DB::getQueryLog());
    DB::disableQueryLog();
    $productQueries = $queries->filter(fn (array $query) => str_contains($query['query'], 'from "shop_products"'))->count();
    $facets = $response->viewData('brands')->pluck('products_count', 'title')->all();

    auditEvidence('F04', ['products' => 7, 'product_queries' => $productQueries, 'all_queries' => $queries->count(), 'facets' => $facets]);
    expect($response->viewData('products')->total())->toBe(2)
        ->and($facets)->toBe(['Audit Other' => 3, 'Audit Selected' => 2])
        ->and($productQueries)->toBe(4);
});

test('F05 admin saves six lines with a single product hydration query per request', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $products = Product::factory()->count(5)->create(['cost' => '5.00'])->all();
    $products[] = $products[0];
    $lines = array_map(fn (Product $product) => ['product_id' => (string) $product->id, 'qty' => 2], $products);
    $data = ['name' => 'Audit Admin Order', 'phone' => '0123456', 'lines' => $lines];

    DB::flushQueryLog();
    DB::enableQueryLog();
    $create = $this->post(route('admin.orders.store'), $data);
    $createSelects = auditProductSelects();
    $createQueries = count(DB::getQueryLog());
    DB::disableQueryLog();
    $order = Order::sole();
    $create->assertRedirect(route('admin.orders.show', $order));
    expect($order->items()->count())->toBe(6)->and($order->total)->toBe('60.00');

    $data['lines'][5]['qty'] = 3;
    DB::flushQueryLog();
    DB::enableQueryLog();
    $update = $this->patch(route('admin.orders.update', $order), [...$data, 'status' => 'New']);
    $updateSelects = auditProductSelects();
    $updateQueries = count(DB::getQueryLog());
    DB::disableQueryLog();
    $update->assertRedirect(route('admin.orders.show', $order));

    $order->refresh();
    auditEvidence('F05', ['lines' => 6, 'distinct_products' => 5, 'create_product_selects' => $createSelects,
        'update_product_selects' => $updateSelects, 'create_all_queries' => $createQueries, 'update_all_queries' => $updateQueries]);
    expect($order->items()->count())->toBe(6)
        ->and($order->items()->where('product_id', $products[0]->id)->count())->toBe(2)
        ->and($order->total)->toBe('65.00')
        ->and([$createSelects, $updateSelects])->toBe([1, 1]);
});

test('F05 rejects non-scalar product IDs without changing orders', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $original = Product::factory()->create(['cost' => '5.00']);
    $other = Product::factory()->create(['cost' => '9.00']);
    $order = Order::factory()->create(['name' => 'Original order', 'total' => '5.00', 'status' => 'New']);
    $originalLine = $order->items()->create([
        'product_id' => $original->id,
        'title' => $original->title,
        'price' => $original->cost,
        'qty' => 1,
    ]);

    $data = [
        'name' => 'Changed order',
        'phone' => '0123456',
        'lines' => [['product_id' => [$other->id], 'qty' => 1]],
    ];

    $this->from(route('admin.orders.create'))->post(route('admin.orders.store'), $data)
        ->assertRedirect(route('admin.orders.create'))
        ->assertSessionHasErrors('lines.0.product_id');
    $this->from(route('admin.orders.edit', $order))->patch(route('admin.orders.update', $order), [...$data, 'status' => 'New'])
        ->assertRedirect(route('admin.orders.edit', $order))
        ->assertSessionHasErrors('lines.0.product_id');
    expect(Order::count())->toBe(1)
        ->and($order->fresh()->name)->toBe('Original order')
        ->and($order->fresh()->total)->toBe('5.00')
        ->and($order->items()->sole()->id)->toBe($originalLine->id);
});
