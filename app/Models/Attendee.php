<?php
// app/Models/Attendee.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendee extends Model
{
    protected $fillable = [
        'order_id', 'order_item_id', 'ticket_id', 'event_id',
        'name', 'email', 'phone', 'qr_code', 'qr_image',
        'is_attended', 'attended_at',
    ];

    protected $casts = [
        'is_attended'  => 'boolean',
        'attended_at'  => 'datetime',
    ];

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function ticket(): BelongsTo { return $this->belongsTo(Ticket::class); }
    public function event(): BelongsTo { return $this->belongsTo(Event::class); }
    public function orderItem(): BelongsTo { return $this->belongsTo(OrderItem::class); }
}
