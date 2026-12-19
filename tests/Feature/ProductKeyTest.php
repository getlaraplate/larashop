<?php

declare(strict_types=1);

use Laraplate\Shop\Models\Product;

/*
 * A product's key is the id of its content, assigned rather than generated, so Eloquent does not cast it on its own.
 * A driver that returns every column as a string (pdo_odbc on Db2, oci8) must still give an integer id.
 */

it('reads its id as an integer when the driver returns it as a string', function (): void {
    $product = (new Product)->setRawAttributes(['id' => '41', 'company_id' => '7']);

    expect($product->id)->toBe(41)
        ->and($product->getKey())->toBe(41)
        ->and($product->attributesToArray())->toMatchArray(['id' => 41]);
});
