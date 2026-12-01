<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'field_id',
        'customer_name',
        'reservation_date',
        'start_time',
        'end_time',
        'total_price',
        'status',
        'payment_method',
        'payment_expires_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'total_price' => 'decimal:2',
            'payment_expires_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }
}
