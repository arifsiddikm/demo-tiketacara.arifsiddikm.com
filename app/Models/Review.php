<?php
// app/Models/Review.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'order_id', 'event_id', 'user_id',
        'reviewer_name', 'reviewer_email',
        'rating', 'content', 'status', 'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'rating'      => 'integer',
    ];

    public function order(): BelongsTo  { return $this->belongsTo(Order::class); }
    public function event(): BelongsTo  { return $this->belongsTo(Event::class); }
    public function user(): BelongsTo   { return $this->belongsTo(User::class); }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'approved' => '<span class="badge badge-success">Disetujui</span>',
            'rejected' => '<span class="badge badge-danger">Ditolak</span>',
            default    => '<span class="badge badge-warning">Menunggu</span>',
        };
    }

    public function getStarsAttribute(): string
    {
        return str_repeat('⭐', $this->rating);
    }
}
