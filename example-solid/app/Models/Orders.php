<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orders extends Model
{
    use HasFactory;

    protected $fillable = [
        'increment_id',
        'status',
        'customer_email',
        'customer_first_name',
        'customer_last_name',
        'shipping_method',
        'shipping_title',
        'shipping_amount',
        'discount_amount',
        'tax_amount',
        'grand_total',
        'sub_total',
        'customer_id',
        'cart_id',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_FAILED = 'failed';  

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

}
