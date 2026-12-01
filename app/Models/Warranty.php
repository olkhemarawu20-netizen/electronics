<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'warranty_code',
    'product_id',
    'user_id',
    'order_item_id',
    'serial_number',
    'warranty_months',
    'start_date',
    'expiry_date',
    'status',
    'notes',
])]
class Warranty extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'warranty_months' => 'integer',
            'start_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }
}