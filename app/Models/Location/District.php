<?php

namespace App\Models\Location;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class District extends Model
{
    use SoftDeletes;

    protected $fillable =
        [
            'name',
            'city_id',
            'is_active',
        ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Get the state associated with the district through the city.
     */
    public function state(): HasOneThrough
    {
        return $this->hasOneThrough(State::class, City::class);
    }
}
