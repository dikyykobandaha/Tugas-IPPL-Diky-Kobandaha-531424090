<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    use HasFactory;

    public const AVAILABILITY_AVAILABLE = 'tersedia';
    public const AVAILABILITY_UNAVAILABLE = 'tidak_tersedia';

    /**
     * Available choices for the availability column.
     *
     * @var array<string, string>
     */
    public const AVAILABILITY_OPTIONS = [
        self::AVAILABILITY_AVAILABLE => 'Tersedia',
        self::AVAILABILITY_UNAVAILABLE => 'Tidak tersedia',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'availability',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Each menu belongs to one category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Only menus that are ready to be ordered.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('availability', self::AVAILABILITY_AVAILABLE);
    }

    public function isAvailable(): bool
    {
        return $this->availability === self::AVAILABILITY_AVAILABLE;
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::disk('public')->url($this->image);
        }

        return asset('assets/img/menu-placeholder.jpg');
    }
}
