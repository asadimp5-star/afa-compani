<div class="max-w-4xl mx-auto p-4 grid md:grid-cols-2 gap-6">
    {{-- اطلاعات گیرنده - فقط نمایش، از جدول users --}}
    <div class="bg-white p-6 rounded shadow space-y-3">
        <h2 class="font-bold text-lg">ارسال به:</h2>

        <p><b>نام:</b> {{ $user->First_name }}</p>
        <p><b>نام خانوادگی:</b> {{ $user->Last_name }}</p>
        <p><b>آدرس ایمیل:</b> {{ $user->email }}</p>
    

        <a href="{{ route('admin.settings.show') }}" class="text-blue-600 text-sm">ویرایش اطلاعات در پروفایل</a>

        <form wire:submit.prevent="submit" class="pt-4">
            <label>توضیحات (اختیاری)</label>
            <textarea wire:model="note" class="w-full border rounded p-2" rows="2"></textarea>

            <button class="w-full bg-black text-white py-3 rounded font-bold mt-4">
                تایید و ثبت نهایی سفارش
            </button>
        </form>
    </div>

    {{-- خلاصه سبد --}}
    <div class="bg-white p-6 rounded shadow h-fit">
        <h2 class="font-bold text-lg mb-4">خلاصه سفارش</h2>
        @foreach($cart?->items ?? [] as $item)
            <div class="flex justify-between py-2 border-b">
                <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                <span>{{ number_format($item->price * $item->quantity) }} تومان</span>
            </div>
        @endforeach
        <div class="flex justify-between font-bold mt-4">
            <span>جمع</span>
            <span>{{ number_format($subtotal) }} تومان</span>
        </div>
    </div>
</div>