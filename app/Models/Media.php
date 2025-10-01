<?php

namespace App\Models;

use Exception;
use Illuminate\Contracts\Filesystem\Cloud;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Media extends Model
{
    use AsSource, Filterable, HasFactory, Sortable;

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'original_name',
        'mime',
        'extension',
        'size',
        'path',
        'user_id',
        'description',
        'alt',
        'order',
        'hash',
        'group',
        'apartment_id',
        'parent_id',
        'field_id'
    ];

    /**
     * @var array
     */
    protected $appends = [
        'url',
        'relativeUrl',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'sort' => 'integer',
    ];

    /**
     * @var array
     */
    protected $allowedFilters = [
        'name'          => Like::class,
        'original_name' => Like::class,
        'mime'          => Like::class,
        'extension'     => Like::class,
        'disk'          => Like::class,
        'group'         => Like::class,
    ];

    /**
     * @var array
     */
    protected $allowedSorts = [
        'name',
        'original_name',
        'mime',
        'extension',
        'disk',
        'group',
    ];

    public function children(): HasMany
    {
        return $this->hasMany(Media::class, 'parent_id');
    }

    /**
     * @throws Exception
     *
     * @return bool|null
     */
    public function delete(): ?bool
    {
        if ($this->children()->exists()) {
            $this->children()->each(function (Media $media) {
                $media->delete();
            });
        }
        if ($this->exists && !$this->parent_id) {
            $path = $this->field_id
                ? "slides/{$this->field_id}"
                : "slides/{$this->appartment_id}";

            Storage::disk('public')->deleteDirectory($path);
        }

        return parent::delete();
    }

    /**
     * Return relevant path by which you can access the file.
     */
    public function physicalPath(string $group): ?string
    {
        if ($this->path === null || $this->name === null) {
            return null;
        }

        $path = $group !== 'original' ? str_replace('original', $group, $this->path) : $this->path;

        return $path.$this->name.'.'.$this->extension;
    }

    /**
     * Return web address by which you can access the file.
     */
    public function url(?string $group = 'original', ?string $default = null): ?string
    {
        /** @var Filesystem|Cloud $disk */
        $disk = Storage::disk('public');
        $path = $this->physicalPath($group);

        return $path !== null && $disk->exists($path)
            ? $disk->url($path)
            : $default;
    }
}
