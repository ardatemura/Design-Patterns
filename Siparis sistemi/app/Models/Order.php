<?php
namespace App\Models;

use App\Patterns\State\OrderState;
use App\Patterns\State\OrderStateFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $attributes = ['status' => 'pending'];

    protected $fillable = [
        'user_id',
        'customer_name', 'customer_email', 'address', 'shipping_method', 'shipping_cost',
        'coupon_code', 'discount', 'amount', 'payment_method', 'payment_reference', 'status',
    ];

    /** STATE PATTERN: siparişin mevcut durumuna karşılık gelen durum nesnesi. */
    public function state(): OrderState { return OrderStateFactory::make($this); }

    public function items(): HasMany     { return $this->hasMany(OrderItem::class); }
    public function histories(): HasMany { return $this->hasMany(OrderHistory::class)->orderBy('id'); }
}
