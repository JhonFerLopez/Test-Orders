<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'quantity',
        'unit_price',
        'base_price',
        'total',
        'base_total',
        'discount_percent',
        'discount_amount',
        'tax_percent',
        'tax_amount',
        'description',
        'product_id',
        'order_id',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Orders::class);
    }
}
