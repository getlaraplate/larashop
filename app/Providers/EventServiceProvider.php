<?php

declare(strict_types=1);

namespace Laraplate\Shop\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Queue\Events\JobProcessing;
use Laraplate\Shop\Listeners\FlushItemLabelsBeforeJob;
use Override;

final class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    #[Override]
    protected $listen = [
        JobProcessing::class => [
            FlushItemLabelsBeforeJob::class,
        ],
    ];

    /**
     * Indicates if events should be discovered.
     *
     * @var bool
     */
    #[Override]
    protected static $shouldDiscoverEvents = true;
}
