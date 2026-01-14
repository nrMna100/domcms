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
    ];

    protected $casts = [
        'building_id' => 'string',
    ];

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class, 'building_id', 'id');
    }
}
