<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'repair_code',
    'user_id',
    'product_id',
    'warranty_id',
    'device_name',
    'serial_number',
    'issue_description',
    'diagnosis_notes',
    'estimated_cost',
    'final_cost',
    'is_under_warranty',
    'status',
    'received_at',
    'completed_at',
])]
class Repair extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'estimated_cost' => 'decimal:2',
            'final_cost' => 'decimal:2',
            'is_under_warranty' => 'boolean',
            'received_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function warranty(): BelongsTo
    {
        return $this->belongsTo(Warranty::class);
    }
}