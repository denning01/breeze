<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // Match your database columns exactly
    protected $fillable = ['order_id', 'product_id', 'qty', 'unit_price', 'line_total'];

    /**
     * Relationship: OrderItem belongs to an Order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relationship: OrderItem belongs to a Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Optional helper to calculate line total if needed
     */
    public function calculateLineTotal()
    {
        $this->line_total = $this->qty * $this->unit_price;
        return $this->line_total;
    }
}
