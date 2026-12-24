<?php

declare(strict_types=1);

namespace Laraplate\Shop\Database\Factories;

use Laraplate\Core\Overrides\Factory;
use Laraplate\Shop\Models\Product;
use Laraplate\Shop\Models\ProductVariant;
use Override;

final class ProductVariantFactory extends Factory
{
    /**
     * @var class-string<ProductVariant>
     */
    #[Override]
    protected $model = ProductVariant::class;

    /**
     * The variant that is the default of its product.
     */
    public function default(): static
    {
        return $this->state(['is_default' => true]);
    }

    /**
     * A non-default variant of a fresh product. Use {@see self::default()} for the default one, and
     * `->for($product)` to attach the variant to an existing product.
     *
     * @return array<string, mixed>
     */
    #[Override]
    protected function definitionsArray(): array
    {
        return [
            'product_id' => Product::factory(),
            'is_default' => false,
            'attributes' => [
                'size' => fake()->randomElement(['XS', 'S', 'M', 'L', 'XL']),
                'colour' => fake()->safeColorName(),
            ],
        ];
    }
}
