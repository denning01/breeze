<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'total'];

    /**
     * Relationship: Order has many items
     * ⚡ This method must exist exactly as "items"
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Convenience method for admin views (alias for items)
     */
    public function orderItems()
    {
        return $this->items()->with('product');
    }

    /**
     * Relationship: Order belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
