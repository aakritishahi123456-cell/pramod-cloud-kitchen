<?php

namespace App\Traits;

use App\Models\Kitchen;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToKitchen
{
    /**
     * Boot the trait to apply a global scope.
     * Every query on models using this trait will automatically be scoped by kitchen.
     */
    protected static function bootBelongsToKitchen(): void
    {
        static::creating(function ($model) {
            if (!$model->kitchen_id && session()->has('active_kitchen_id')) {
                $model->kitchen_id = session('active_kitchen_id');
            }
        });

        static::addGlobalScope('kitchen_scope', function (Builder $builder) {
            if (session()->has('active_kitchen_id')) {
                $builder->where('kitchen_id', session('active_kitchen_id'));
            }
        });
    }

    public function kitchen(): BelongsTo
    {
        return $this->belongsTo(Kitchen::class);
    }
}
