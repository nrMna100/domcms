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
    ];

    protected $casts = [
        'apartment_id' => 'string',
    ];

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class, 'apartment_id', 'id');
    }
}
