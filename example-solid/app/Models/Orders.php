<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;  
use Illuminate\Database\Eloquent\SoftDeletes;

class Orders extends Model
{
    use HasFactory, SoftDeletes;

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
        'description',
        'customer_id',
        'cart_id',
    ];

    public const STATUS_INITIATED = 'initiated';
    public const STATUS_SEND = 'sent';
    public const STATUS_DELIVERED = 'delivered';

    public function scopeNotDelivered(Builder $query): Builder
    {
        return $query->where('status', '!=', 'delivered');
    }


    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

}
