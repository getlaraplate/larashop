<?php

declare(strict_types=1);

namespace Laraplate\Shop\Listeners;

use Illuminate\Queue\Events\JobProcessing;
use Laraplate\Shop\Filament\Resources\Products\Schemas\ProductForm;

/**
 * Drops the memoized composition item labels before every queued job: a worker keeps one request instance
 * for its whole life, so an item renamed or restored between two jobs would otherwise keep its old label.
 */
final readonly class FlushItemLabelsBeforeJob
{
    public function handle(JobProcessing $event): void
    {
        ProductForm::flushItemLabels();
    }
}
