<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Screen\AsSource;

class Apartment extends Model
{
    use AsSource, Attachable, Filterable, HasUuids;

    protected $fillable = [
        'area',
        'building_id',
        'commerce_type',
        'deadline',
        'description',
        'discount',
        'entrance',
        'external_id',
        'finishing_type',
        'floor',
        'group_id',
        'is_active',
        'is_promotional',
        'name',
        'number',
        'order',
        'parking_type',
        'plan_type',
        'price',
        'price_per_meter',
        'residential_complex_id',
        'room_count',
        'sector',
        'status',
        'type',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'area' => 'float',
        'deadline' => 'date:Y-m-d',
        'tags' => 'array',
        'labels' => 'array',
        'is_active' => 'boolean',
        'is_promotional' => 'boolean'
    ];

    /**
     * The attributes for which you can use filters in url.
     *
     * @var array
     */
    protected $allowedFilters = [
        'number' => Where::class,
        'name'   => Like::class
    ];

    /**
     * The attributes for which can use sort in url.
     *
     * @var array
     */
    protected $allowedSorts = [
        'area',
        'number',
        'price',
    ];

    /**
     * Format deadline date
     *
     * @return Attribute
     */
    protected function deadline(): Attribute
    {
        return Attribute::make(
            get: fn (string|null $value) => $value ? Carbon::parse($value)->format('Y-m-d') : null,
        );
    }

    /**
     * @return bool|null
     */
    public function delete(): ?bool
    {
        ApartmentLabel::where('apartment_id', $this->id)->delete();
        ApartmentTag::where('apartment_id', $this->id)->delete();
        $this->media()->delete();

        return parent::delete();
    }

    /**
     * Create name from params
     *
     * @return string
     */
    public function getName(): string
    {
        $name = $this->name;
        if (!$name) {
            switch ($this->type) {
                case 'commerce':
                    $type = 'коммерческое помещение';
                    break;
                case 'parking':
                    $type = 'паркинг';
                    break;
                case 'storeroom':
                    $type = 'кладовая';
                    break;

                default:
                    $type = 'квартира';
            }

            $name = Str::ucfirst($type);
            if ($this->number) {
                $name .= ' №' . $this->number;
            }
        }

        return $name;
    }

    /**
     * Create genitive name form
     *
     * @return string
     */
    public function getGenitiveName(): string
    {
        $name = $this->name;
        if (!$name) {
            switch ($this->type) {
                case 'commerce':
                    $type = 'коммерческого помещения';
                    break;
                case 'parking':
                    $type = 'паркинга';
                    break;
                case 'storeroom':
                    $type = 'кладовой';
                    break;

                default:
                    $type = 'квартиры';
            }

            $name = $type;
        }

        return $name;
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function floors(): array
    {
        $floors = Apartment::where('group_id', $this->id)->pluck('floor')->toArray();
        $floors[] = $this->floor;

        sort($floors);

        return $floors;
    }

    public function labels()
    {
        $ids = ApartmentLabel::where('apartment_id', $this->id)->pluck('label_id');

        return Label::where('apartment_type', $this->type)
            ->whereIn('id', $ids)
            ->orderBy('order');
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Apartment::class, 'group_id', 'id');
    }

    public function tags()
    {
        $ids = ApartmentTag::where('apartment_id', $this->id)->pluck('tag_id');

        return Tag::where('apartment_type', $this->type)
            ->whereIn('id', $ids)
            ->orderBy('order');
    }

    /**
     * @param Builder $query
     * @param string $apartment_id
     * @param string $building_id
     * @return Builder
     */
    public function scopeOther(Builder $query, string $apartment_id, string $building_id):Builder
    {
        return $query->where('building_id', $building_id)
            ->where('id', '!=', $apartment_id)
            ->where('group_id', null);
    }

    public function feed(): HasOne
    {
        return $this->hasOne(ApartmentFeedParams::class, 'apartment_id', 'id');
    }
}
