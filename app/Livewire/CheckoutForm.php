<?php

namespace App\Livewire;

use App\Models\Cart;
use App\Services\CheckoutService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CheckoutForm extends Component
{

    public $cart;

    public function mount()
    {
        if(empty(Auth::user()->email))
        {
            session()->flash('error','پروفایل تکمیل گردد');
            return to_route('admin.settings.show');
        }
        $this->cart = Cart::with('items.category')->where('user_id', Auth::id())
                                                  ->where('status', 0)->first();

    }
    public function subnmit(CheckoutService $checkoutService)
    {
        $user = Auth::user();
        $cart = $user->cart;

        if(!$cart || $cart->items->isEmpty())
        {
            session()->flash('error','سبد خالیست');
            return;
        }

        $order = $checkoutService->createOrderForm($cart,$user);
        return to_route('checkout.success',$order->order_number);
    }
    public function render()
    {
        $user = Auth::user();
        $cart = $user->cart;

        return view('livewire.checkout-form',[
            'user'=> $user,
            'cart'=> $cart,
            'subtotal'=> $cart ? $cart->items->sum(fn($items) => $items->price * $items->quantity) : 0 
        ]);
    }
}
