<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];

    protected $fillable = [
        'user_id',
        'delivery_address',
        'phone',
        'payment_method',
        'total_amount',
        'status',
    ];

    /**
     * Customer who placed this order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Line items belonging to this order.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Return a Bootstrap badge class for the order status.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'Confirmed' => 'bg-primary',
            'Completed' => 'bg-success',
            'Cancelled' => 'bg-danger',
            default => 'bg-warning text-dark',
        };
    }
}
