<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait HasActiveStatus
{
    protected static function bootHasActiveStatus(): void
    {
        static::addGlobalScope('active_status', function (Builder $query): void {
            $query->where(
                $query->getModel()->qualifyColumn('estatus'),
                true
            );
        });
    }
}
