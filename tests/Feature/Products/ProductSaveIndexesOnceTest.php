<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Event;
use Laraplate\CMS\Models\Content;
use Laraplate\Core\Events\ModelRequiresIndexing;
use Laraplate\Shop\Models\Product;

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

it('indexes the content of a new product after its extension row exists', function (): void {
    config(['scout.after_commit' => false]);
    $documents = [];
    Event::listen(ModelRequiresIndexing::class, static function (ModelRequiresIndexing $event) use (&$documents): void {
        if ($event->model instanceof Content) {
            $documents[] = $event->model->extensionSearchDocument();
        }
    });

    $product = Product::factory()->create();

    $last = end($documents);

    expect($documents)->not->toBeEmpty()
        ->and($last)->toBeArray()
        ->and($last)->toMatchArray(['type' => Product::CONTENT_ALIAS, 'kind' => $product->kind?->value]);
});

it('indexes on a later save when an earlier save aborted after saving the content', function (): void {
    $product = Product::query()->findOrFail(Product::factory()->create()->getKey());
    $content = Content::withExtended()->findOrFail($product->content_id);

    Event::listen('eloquent.saving: ' . Product::class, static function (): never {
        throw new RuntimeException('aborted');
    });

    $product->title = 'Aborted title';

    try {
        $product->save();
    } catch (RuntimeException) {
    }

    Event::forget('eloquent.saving: ' . Product::class);
    Event::fake([ModelRequiresIndexing::class]);

    $product->save();

    expect(content_indexing_events($content))->toBe(1);
});
