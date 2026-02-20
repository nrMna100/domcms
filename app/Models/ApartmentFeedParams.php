<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Orchid\Screen\AsSource;

class ApartmentFeedParams extends Model
{
    use AsSource;

    protected $table = 'apartment_feed_params';

    protected $fillable = [
        'apartment_id',
        'avito_status',
        'avito_decoration',
        'avito_descr',
        'cian_flat_rooms_count',
        'cian_floor_number',
        'cian_external_id',
        'cian_booking_status',
        'yandex_deal_status',
        'yandex_living_space',
    ];

    protected $casts = [
        'apartment_id' => 'string',
    ];

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class, 'apartment_id', 'id');
    }
}
