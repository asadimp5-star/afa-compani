<?php

namespace App\Livewire;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;


class AddToCartButton extends Component
{
    public $categoryId;
    public $added= false;

    
    
    public function add()
    {
        if(! Auth::check()){
            return to_route('index.sign-in');
        }
        
        $cart = Cart::firstOrCreate(
            ['user_id' =>Auth::id(), 'status' =>0],['user_id' =>Auth::id(), 'status' =>0]
        );
        $product = Category::findOrFail($this->categoryId);

        $item = $cart->items()->where('category_id', $this->categoryId)->first();

        if($item){
            $item->increment('quantity');
        }else{
            $cart->items()->create([
                'category_id' => $this->categoryId,
                'quantity'=> 1,
                'price'=> $product->price ?? 0 ,
            ]);
        }

        $this->added = true;

    }

    public function render()
    {
        return view('livewire.add-to-cart-button');
    }
}
