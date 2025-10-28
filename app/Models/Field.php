<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Field extends Model
{
	use AsSource, Attachable, Sortable;

    protected $fillable = [
        'name',
        'bool_value',
        'float_value',
        'int_value',
        'string_value',
        'text_value',
        'model',
        'field_id',
        'model_id',
        'page',
        'order'
    ];

    protected $casts = [
        'bool_value' => 'boolean',
        'float_value' => 'decimal:6',
        'int_value' => 'integer',
    ];

    public function delete(): ?bool
    {
        $this->fields()->each(function (Field $field) {
            $field->delete();
        });
        $this->attachments()->each(function ($attachment) {
            $attachment->delete();
        });
        $this->media()->each(function (Media $media) {
            $media->delete();
        });

        return parent::delete();
    }

    public function fields(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Field::class);
    }

    public function media(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Media::class);
    }
}
