<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\PaymentStatusEnum;

class Payment extends Model
{
    protected $fillable = [
        'customer_id',
        'reference',
        'external_id',
        'amount',
        'currency',
        'payment_method',
        'status',
        'pix_code',
        'gateway_response',
        'integration_error',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'gateway_response' => 'array',
            'status' => PaymentStatusEnum::class,
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}