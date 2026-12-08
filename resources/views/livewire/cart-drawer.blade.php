<div class="col-lg-4">
    <h3 class="text-white bg-gray-100 fs-6">سبد خرید {{ $cart->total_quantity }} قلم</h3>

    @forelse($items as $item)
        <div class="d-flex gap-3 border p-3 mb-2" wire:key="cart-item-{{ $item->id }}">

        <div class="d-flex justify-content-start col-lg-3">
            <img src="{{ asset('storage/catImge/'.$item->category->imags) }}" class="w-75 h-75 object-cover rounded">
        </div>
        <div class="justify-content-end col-lg-8">
            <div>
            <h4>{{ $item->category->title }}</h4>
            <p>
                قیمت واحد:{{ number_format($item->category->price) }} تومان
            </p>

            <div class="flex items-center gap-2 mt-2">
                
                <button wire:click="decrement({{ $item->id }})">-</button>
                <span>{{ $item->quantity }}</span>
                <button wire:click="increment({{ $item->id }})">+</button>

                <button wire:click="remove({{ $item->id }})">حذف</button>
            </div>

        </div>

        <div class="fw-bold mt-3">
            {{ number_format($item->price * $item->quantity) }} تومان
        </div>
        </div>

        

        

        </div>
    @empty

        <p>سبد خرید خالیه</p>

    @endforelse

    @if ($items->count() > 0)
        <div class="border-t pt-3 flex justify-between mb-4 fw-bold text-lg">
            <span>جمع کل:</span>
            <span>{{ number_format($cart->total) }} تومان</span>

        </div>
        <a href="{{ route('checkoutform') }}" class="block text-center bg-success text-white p-3 py-3 mt-3 rounded" style="text-decoration: none;">
            ادامه و ثبت سفارش
        </a>  
    @endif

    


</div>