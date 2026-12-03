<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'user_id','cart_id','order_number','status','subtotal','shipping_cost','tax_amount','txa_percent','total_price'
    ];

    protected $casts = ['total_price' => 'decimal:2'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted()
    {
        static::creating(function($order){
            if(empty($order->order_number)){
                do {
                    $number = 'SHU-'. now()->format('Y'). '-' . strtoupper(Str::random(6));
                } while (self::where('order_number',$number)->exists());
                $order->order_number = $number;
            }
        });
    }

    
}
