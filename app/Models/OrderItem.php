<?php
// app/Models/OrderItem.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'ticket_id', 'ticket_name', 'event_title', 'price', 'quantity', 'subtotal'];
    protected $casts = ['price' => 'float', 'subtotal' => 'float'];

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function ticket(): BelongsTo { return $this->belongsTo(Ticket::class); }
}
