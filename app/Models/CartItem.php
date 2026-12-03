<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id','category_id','price','quantity'
    ];

    protected $casts = ['price' => 'decimal:2'];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getSubTotalAttribute()
    {
        return $this->price * $this->quantity;
    }
}
