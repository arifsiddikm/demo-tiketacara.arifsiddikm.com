<?php
// app/Models/Order.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'event_id', 'bank_account_id',
        'buyer_name', 'buyer_email', 'buyer_phone',
        'payment_method', 'subtotal', 'tax', 'total', 'status',
        'snap_token', 'midtrans_order_id', 'payment_type',
        'transfer_proof', 'paid_at', 'completed_at', 'notes',
    ];

    protected $casts = [
        'paid_at'      => 'datetime',
        'completed_at' => 'datetime',
        'subtotal'     => 'float',
        'tax'          => 'float',
        'total'        => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(Attendee::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'completed'      => '<span class="badge-success">Selesai</span>',
            'processing'     => '<span class="badge-warning">Diproses</span>',
            'waiting_payment'=> '<span class="badge-info">Menunggu Bayar</span>',
            'pending'        => '<span class="badge-gray">Pending</span>',
            'cancelled'      => '<span class="badge-danger">Dibatalkan</span>',
            'expired'        => '<span class="badge-danger">Kadaluarsa</span>',
            'failed'         => '<span class="badge-danger">Gagal</span>',
            default          => '<span class="badge-gray">' . $this->status . '</span>',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'completed'      => 'Selesai',
            'processing'     => 'Diproses',
            'waiting_payment'=> 'Menunggu Bayar',
            'pending'        => 'Pending',
            'cancelled'      => 'Dibatalkan',
            'expired'        => 'Kadaluarsa',
            'failed'         => 'Gagal',
            default          => $this->status,
        };
    }
}
