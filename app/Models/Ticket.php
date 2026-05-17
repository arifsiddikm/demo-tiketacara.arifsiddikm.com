<?php
// app/Models/Ticket.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = [
        'event_id', 'name', 'description', 'price', 'quota', 'sold',
        'sale_start', 'sale_end', 'is_active', 'type', 'max_per_order', 'sort_order',
    ];

    protected $casts = [
        'sale_start' => 'datetime',
        'sale_end'   => 'datetime',
        'is_active'  => 'boolean',
        'price'      => 'float',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function getAvailableAttribute(): int
    {
        return max(0, $this->quota - $this->sold);
    }

    public function isAvailable(): bool
    {
        return $this->is_active
            && $this->available > 0
            && now()->between($this->sale_start, $this->sale_end);
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price == 0) return 'GRATIS';
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'vip'        => 'yellow',
            'vvip'       => 'purple',
            'early_bird' => 'green',
            'free'       => 'blue',
            default      => 'gray',
        };
    }
}
