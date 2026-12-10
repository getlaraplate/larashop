<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Modules\ERP\Models\Company;
use Modules\ERP\Models\Item;
use Modules\Shop\Filament\Resources\Products\Schemas\ProductForm;

it('resolves the labels of several items with one item query', function (): void {
    $company = Company::factory()->create();
    $items = Item::factory()->count(3)->create(['company_id' => $company->id]);

    DB::enableQueryLog();
    DB::flushQueryLog();
    $labels = ProductForm::itemLabels($items->pluck('id')->all());
    $queries = DB::getQueryLog();
    DB::disableQueryLog();

    $item_queries = array_filter($queries, static fn (array $query): bool => str_contains((string) $query['query'], 'erp_items'));

    expect($item_queries)->toHaveCount(1)
        ->and($labels)->toHaveCount(3)
        ->and($labels[$items[0]->id])->toBe("{$items[0]->name} ({$items[0]->sku})");
});

it('memoizes the labels on the request', function (): void {
    $item = Item::factory()->create();

    ProductForm::itemLabels([$item->id]);

    DB::enableQueryLog();
    DB::flushQueryLog();
    $labels = ProductForm::itemLabels([$item->id]);
    $queries = DB::getQueryLog();
    DB::disableQueryLog();

    $item_queries = array_filter($queries, static fn (array $query): bool => str_contains((string) $query['query'], 'erp_items'));

    expect($item_queries)->toBe([])->and($labels)->toHaveKey($item->id);
});

it('labels a discontinued item', function (): void {
    $item = Item::factory()->create();
    $item->delete();

    expect(ProductForm::itemLabels([$item->id])[$item->id])->toContain(__('shop.items.discontinued'));
});
