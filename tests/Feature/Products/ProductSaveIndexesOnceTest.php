<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Event;
use Modules\CMS\Models\Content;
use Modules\Core\Events\ModelRequiresIndexing;
use Modules\Shop\Models\Product;

beforeEach(function (): void {
    setupShopEntities();
});

/**
 * @return int the number of indexing events raised for the given content
 */
function content_indexing_events(Content $content): int
{
    return Event::dispatched(
        ModelRequiresIndexing::class,
        static fn (ModelRequiresIndexing $event): bool => $event->model instanceof Content && $event->model->is($content),
    )->count();
}

it('indexes the content once when a product save changes its content title', function (): void {
    $product = Product::factory()->create();
    $content = Content::withExtended()->findOrFail($product->content_id);

    Event::fake([ModelRequiresIndexing::class]);

    $product->title = 'A brand new title';
    $product->save();

    expect(content_indexing_events($content))->toBe(1);
});

it('indexes the content again on a second save of the same instance', function (): void {
    $product = Product::factory()->create();
    $content = Content::withExtended()->findOrFail($product->content_id);

    Event::fake([ModelRequiresIndexing::class]);

    $product->title = 'First title';
    $product->save();
    $product->title = 'Second title';
    $product->save();

    expect(content_indexing_events($content))->toBe(2);
});
