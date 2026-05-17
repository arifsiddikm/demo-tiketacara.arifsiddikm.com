<?php
// app/Models/Testimonial.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $fillable = [
        'event_id', 'order_id', 'user_id',
        'name', 'reviewer_email', 'avatar', 'title',
        'content', 'rating', 'is_active', 'status', 'approved_at',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'rating'      => 'integer',
        'approved_at' => 'datetime',
    ];

    public function event(): BelongsTo  { return $this->belongsTo(Event::class); }
    public function order(): BelongsTo  { return $this->belongsTo(Order::class); }
    public function user(): BelongsTo   { return $this->belongsTo(User::class); }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'approved' => '<span class="badge badge-success">Disetujui</span>',
            'rejected' => '<span class="badge badge-danger">Ditolak</span>',
            default    => '<span class="badge badge-warning">Menunggu</span>',
        };
    }

    // Scope: only show approved on homepage
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
