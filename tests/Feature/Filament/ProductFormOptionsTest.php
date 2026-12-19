<?php

declare(strict_types=1);

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Queue\Job;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\DB;
use Laraplate\Core\Tests\Stubs\Filament\SchemaHarnessComponent;
use Laraplate\ERP\Models\Company;
use Laraplate\ERP\Models\Item;
use Laraplate\Shop\Filament\Resources\Products\Schemas\ProductForm;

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

it('sees a renamed item after the flush that runs before each job', function (): void {
    $item = Item::factory()->create(['name' => 'Before']);

    expect(ProductForm::itemLabels([$item->id])[$item->id])->toContain('Before');

    $item->update(['name' => 'After']);
    event(new JobProcessing('database', Mockery::mock(Job::class, ['payload' => []])));

    expect(ProductForm::itemLabels([$item->id])[$item->id])->toContain('After');
});

it('keeps the company select free of static options and resolves a saved value beyond the search page', function (): void {
    foreach (range(1, 60) as $number) {
        Company::factory()->create(['name' => sprintf('Company %02d', $number)]);
    }

    $select = collect(Schema::make(new SchemaHarnessComponent)->components(ProductForm::productComponents())->getComponents(withHidden: true))
        ->first(static fn (Component $component): bool => $component instanceof Select && $component->getName() === 'company_id');
    $last = Company::query()->where('name', 'Company 60')->sole();

    expect($select->isPreloaded())->toBeFalse()
        ->and($select->getOptions())->toBe([])
        ->and($select->getSearchResults('Company'))->toHaveCount(50)
        ->and($select->getSearchResults('Company 6'))->toBe([$last->id => 'Company 60'])
        ->and($select->getOptionLabel(true))->toBeNull();

    $select->state($last->id);

    expect($select->getOptionLabel())->toBe('Company 60');
});

it('treats percent and underscore in a company search as literal characters', function (): void {
    Company::factory()->create(['name' => 'Plain Co']);
    $literal = Company::factory()->create(['name' => '100%_Co']);

    $select = collect(Schema::make(new SchemaHarnessComponent)->components(ProductForm::productComponents())->getComponents(withHidden: true))
        ->first(static fn (Component $component): bool => $component instanceof Select && $component->getName() === 'company_id');

    expect($select->getSearchResults('%'))->toBe([$literal->id => '100%_Co'])
        ->and($select->getSearchResults('_'))->toBe([$literal->id => '100%_Co']);
});
