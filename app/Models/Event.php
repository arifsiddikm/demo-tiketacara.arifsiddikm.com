<?php
// app/Models/Event.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'description', 'thumbnail', 'banner',
        'city', 'province', 'address', 'venue_name', 'event_start', 'event_end',
        'is_featured', 'is_active', 'status', 'organizer_name', 'organizer_logo',
        'tags', 'max_attendees',
    ];

    protected $casts = [
        'event_start' => 'datetime',
        'event_end'   => 'datetime',
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class)->orderBy('sort_order');
    }

    public function speakers(): HasMany
    {
        return $this->hasMany(Speaker::class)->orderBy('sort_order');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class)->where('is_active', true);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(Attendee::class);
    }

    public function getMinPriceAttribute(): float
    {
        return $this->tickets()->where('is_active', true)->min('price') ?? 0;
    }

    public function getMaxPriceAttribute(): float
    {
        return $this->tickets()->where('is_active', true)->max('price') ?? 0;
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return asset('storage/' . $this->thumbnail);
        }
        // placeholder gradient based on category
        return 'https://picsum.photos/seed/' . $this->id . '/600/400';
    }

    public function isOnSale(): bool
    {
        return $this->tickets()->where('is_active', true)
            ->where('sale_start', '<=', now())
            ->where('sale_end', '>=', now())
            ->where('quota', '>', 0)
            ->exists();
    }

    public function isSoldOut(): bool
    {
        return !$this->tickets()->where('is_active', true)
            ->whereColumn('sold', '<', 'quota')
            ->exists();
    }
}
