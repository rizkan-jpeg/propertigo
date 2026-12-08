<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Listing extends Model
{
    public const PURPOSES = ['sale' => 'Dijual', 'rent' => 'Disewa'];
    public const TYPES = ['rumah' => 'Rumah', 'apartemen' => 'Apartemen', 'ruko' => 'Ruko', 'tanah' => 'Tanah'];
    public const STATUSES = ['available' => 'Tersedia', 'reserved' => 'Dalam negosiasi', 'closed' => 'Terjual / tersewa', 'draft' => 'Draf'];
    public const TONES = ['available' => 'ok', 'reserved' => 'warn', 'closed' => 'neutral', 'draft' => 'neutral'];
    public const CERTIFICATES = ['SHM', 'HGB', 'Strata title'];

    protected $fillable = ['title', 'purpose', 'type', 'city', 'district', 'price', 'land_area', 'building_area', 'bedrooms', 'bathrooms', 'certificate', 'description', 'photos', 'status', 'featured', 'created_at'];

    protected function casts(): array
    {
        return ['photos' => 'array', 'featured' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(function (Listing $l) {
            if (! $l->slug || $l->isDirty('title')) {
                $base = Str::slug($l->title);
                $slug = $base;
                for ($i = 2; static::where('slug', $slug)->where('id', '!=', $l->id ?? 0)->exists(); $i++) {
                    $slug = "$base-$i";
                }
                $l->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function viewings(): HasMany
    {
        return $this->hasMany(Viewing::class);
    }

    public function savedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function scopePublic($q)
    {
        return $q->whereIn('status', ['available', 'reserved']);
    }

    public function photoUrl(int $i = 0, int $w = 900, int $h = 640): string
    {
        $id = $this->photos[$i] ?? $this->photos[0] ?? '1613977257363-707ba9348227';

        return "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&h={$h}&q=75";
    }

    /** "Rp 2,45 M" for sale, "Rp 6,5 jt/bln" for rent. */
    public function priceLabel(): string
    {
        $fmt = fn ($n, $d) => rtrim(rtrim(number_format($n, $d, ',', '.'), '0'), ',');
        $label = $this->price >= 1_000_000_000 ? 'Rp '.$fmt($this->price / 1_000_000_000, 2).' M' : 'Rp '.$fmt($this->price / 1_000_000, 1).' jt';

        return $this->purpose === 'rent' ? $label.'/bln' : $label;
    }

    public function specLine(): string
    {
        return collect([
            $this->bedrooms ? $this->bedrooms.' KT' : null,
            $this->bathrooms ? $this->bathrooms.' KM' : null,
            $this->building_area ? 'LB '.$this->building_area.' m²' : null,
            $this->land_area ? 'LT '.$this->land_area.' m²' : null,
        ])->filter()->join(' · ');
    }
}
