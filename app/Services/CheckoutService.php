<?php
namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function createOrderForm(Cart $cart, User $user)
    {
        $cart->load('items.category');

        if($cart->items->isEmpty())
        {
            throw new Exception('سبد حالی است');
        }

        return DB::transaction(function () use ($cart , $user){

            foreach($cart->items as $item)
            {
                if ($item->category->stock < $item->quantity)
                {
                    throw new Exception('موجود نیست');
                }
            }

            $subtotal = $cart->total;

            $tax_percent = (float) Setting::get('tax_precent, 10');
            $tax = (int) ($subtotal * $tax_percent/ 100);

            $shippingCost = (int) Setting::get('shipping_cost', 50000);
            $freeShipping  = (int) Setting::get('free_shipping', 5000000);

            $shipping = $subtotal >= $freeShipping ? 0 : $shippingCost;

            $finalAmount = $subtotal + $tax + $shipping;

            $order = Order::create([
                'user_id'=> $cart->user_id,
                'cart_id'=>$cart->id,
                'status'=> 0,
                'tax_amount'=> $tax,
                'txa_percent'=> $tax_percent,
                'shipping_cost'=> $shipping,
                'subtotal'=> $subtotal,
                'total_price'=>$finalAmount
            ]);

            foreach($cart->items as $item)
            {
                OrderItem::create([
                    'order_id'=> $order->id,
                    'category_id'=> $item->category_id,
                    'quantity'=> $item->quantity,
                    'total_price'=> $item->price
                ]);
                $item->category->decrement('stock',$item->quantity);

                $cart->items()->delete();
                $cart->update(['status'=> 1]);

                return $order;
            }
        });
    }

}