<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'full_name',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'postal_code',
        'payment_method',
        'payment_gateway',
        'payment_reference',
        'gateway_transaction_id',
        'payment_status',
        'order_status',
        'items_count',
        'total_amount',
        'cart_payload',
        'gateway_payload',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'cart_payload' => 'array',
        'gateway_payload' => 'array',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\auth\User::class);
    }
}
