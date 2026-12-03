<?php

namespace App\Livewire;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On;

class CartDrawer extends Component
{
    public $cart;

    public function mount()
    {
        if(! Auth::check()){
            return to_route('index.sign-in');
        }
        $this->loadCart();
    }
    private function loadCart()
    {
        $this->cart = Cart::firstOrCreate(
            ['user_id' =>Auth::id(), 'status' =>0],['user_id' =>Auth::id(), 'status' =>0]
        );
    }

    public function increment($itemId)
    {
        $item = CartItem::where('cart_id',$this->cart->id)->findOrFail($itemId);
        $item->increment('quantity');
    }

    public function decrement($itemId)
    {
        $item = CartItem::where('cart_id',$this->cart->id)->findOrFail($itemId);
        if($item->quantity > 1){
            $item->decrement('quantity');
        }else{
            $this->remove($itemId);
            return;
        }
        $this->loadCart();
    }

    public function remove($itemId)
    {
        CartItem::where('cart_id',$this->cart->id)
                            ->where('id',$itemId)
                            ->delete();
        $this->loadCart();

    }

    public function render()
    {
        if(! $this->cart){
            return view('livewire.cart-drawer',['items'=>collect()]);
        }

        $items = $this->cart->items()->with('category', 'category.translations')->get();
        return view('livewire.cart-drawer',['items'=>$items]);
    }
}
