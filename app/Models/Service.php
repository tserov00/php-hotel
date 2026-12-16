<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['code', 'name', 'description', 'price_per_unit'])]
class Service extends Model
{
    use SoftDeletes;

    public const MEAL_PLAN_CODES = ['breakfast', 'breakfast_dinner', 'meals'];

    protected function casts(): array
    {
        return ['price_per_unit' => 'decimal:2'];
    }

    public function bookedServices(): HasMany
    {
        return $this->hasMany(BookedService::class);
    }

    public function isMealPlan(): bool
    {
        return in_array($this->code, self::MEAL_PLAN_CODES, true);
    }
}
