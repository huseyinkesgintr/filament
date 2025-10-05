<?php

namespace App\Models\Location;

use App\Enums\TurkiyeRegionsEnum;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class State extends Model
{
    use SoftDeletes;

    protected $fillable =
        [

            'name',
            'state_code',
            'phone_code',
            'is_big_state',
            'region',
            'is_active',
        ];

    protected function casts(): array
    {
        return [
            'region' => AsEnumCollection::of(TurkiyeRegionsEnum::class),
        ];
    }

    public function cities() :HasMany
    {
        return $this->hasMany(City::class);
    }

    /**
     * Get all of the districts for the state.
     */
    public function districts(): HasManyThrough
    {
        return $this->hasManyThrough(District::class, City::class);
    }
}
