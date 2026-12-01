<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

/**
 * The suite runs on SQLite, where the migration adds no database guard. This reads the DDL it emits.
 */
it('keeps the product id equal to its content id with a check constraint on postgres and oracle', function (): void {
    $contents = File::get(module_path('Shop', 'database/migrations/2026_10_06_000100_create_shop_products_table.php'));

    expect($contents)->toContain("in_array(\$driver_name, ['pgsql', 'oracle'], true)")
        ->and($contents)->toContain('CHECK (id = content_id)');
});
