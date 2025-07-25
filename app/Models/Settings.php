<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Attachment\Attachable;
use Orchid\Screen\AsSource;

class Settings extends Model
{
    use AsSource, Attachable;

    protected $fillable = [
        'name',
        'text_value',
        'string_value',
        'int_value',
        'bool_value',
        'float_value',
        'settings_id',
    ];

    protected $casts = [
        'int_value' => 'integer',
        'bool_value' => 'boolean',
        'float_value' => 'float',
    ];

    public function children(): HasMany
    {
        return $this->hasMany(Settings::class);
    }

    public function delete(): ?bool
    {
        $this->attachments()->delete();

        return parent::delete();
    }
}
