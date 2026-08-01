<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernorateShipping extends Model
{
    protected $table = 'governorate_shippings';

    protected $fillable = [
        'name',
        'hub_id',
        'shipping_cost',
        'is_active',
    ];

    public function hubs()
{
    return $this->hasMany(\App\Models\Backend\Hub::class, 'governorate_shipping_id');
}

    public static function getActiveByCityName($cityName)
    {
        return self::where('name', $cityName)
                   ->where('is_active', true)
                   ->first();
    }
}
