<?php

declare(strict_types=1);

namespace Laraplate\Shop\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Laraplate\CMS\Models\Content;
use Laraplate\Core\Enums\CoreTables;
use Laraplate\Core\Models\Preset as CorePreset;
use Laraplate\Shop\Casts\EntityType;
use Override;

/**
 * Shop preset model; behaviour lives in Core. A product's body is a CMS `Content`, so the
 * dynamic content a preset describes is the CMS one.
 */
final class Preset extends CorePreset
{
    #[Override]
    protected static function getRelatedModelClass(): string
    {
        return Content::class;
    }

    #[Override]
    protected function newBaseQueryBuilder(): Builder
    {
        return parent::newBaseQueryBuilder()->whereExists(function (Builder $query): void {
            $entities_table = CoreTables::Entities->value;
            $query->select(DB::raw('1'))
                ->from($entities_table)
                ->whereColumn("{$entities_table}.id", CoreTables::Presets->value . '.entity_id')
                ->whereIn("{$entities_table}.type", EntityType::values());
        });
    }
}
