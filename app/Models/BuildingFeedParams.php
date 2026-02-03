<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Orchid\Screen\AsSource;

class BuildingFeedParams extends Model
{
    use AsSource;

    protected $table = 'building_feed_params';

    protected $fillable = [
        'building_id',
        'avito_house_type',
        'cian_address',
        'cian_lat_coord',
        'cian_lng_coord',
        'cian_phone_number',
        'cian_phone_country_code',
        'cian_building_id',
        'cian_building_name',
        'yandex_address',
        'yandex_lat_coord',
        'yandex_lng_coord',
        'yandex_house_id',
        'yandex_building_state',
        'yandex_built_year',
        'yandex_ready_quarter'
    ];

    protected $casts = [
        'building_id' => 'string',
    ];

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class, 'building_id', 'id');
    }
}
