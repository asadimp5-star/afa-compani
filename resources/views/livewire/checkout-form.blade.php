<div class="max-w-4xl mx-auto p-4 grid md:grid-cols-2 gap-6">
    {{-- اطلاعات گیرنده - فقط نمایش، از جدول users --}}
    <div class="bg-white p-6 rounded shadow space-y-3">
        <h2 class="font-bold text-lg">ارسال به:</h2>

        <p><b>نام:</b> {{ $user->First_name }}</p>
        <p><b>نام خانوادگی:</b> {{ $user->Last_name }}</p>
        <p><b>آدرس ایمیل:</b> {{ $user->email }}</p>
    

        <a href="{{ route('admin.settings.show') }}" class=" text-sm btn btn-primary">ویرایش اطلاعات در پروفایل</a>
    </div>

    {{-- خلاصه سبد --}}
    <div class="bg-white p-6 rounded shadow h-fit">
        <h2 class="font-bold text-lg mb-4">خلاصه سفارش</h2>
        @foreach($cart?->items ?? [] as $item)
            <div class="flex justify-between py-2 border-b">
                <span>{{ $item->category->title }} : {{ $item->quantity }} *</span>
                <span>{{ number_format($item->price) }} تومان</span>
            </div>
        @endforeach
        <div class="flex justify-between font-bold mt-4">
            <span>جمع کل:</span>
            <span>{{ number_format($subtotal) }} تومان</span>
        </div>
    </div>
    <div class="bg-white p-6 rounded shadow h-fit">
        <form wire:submit.prevent="submit" class="pt-4">
            <label class="d-block">توضیحات (اختیاری)</label>
            <textarea class="d-block" wire:model="note" class="w-full border rounded p-2" rows="2"></textarea>

            <button class="w-full bg-info text-white py-3 rounded font-bold mt-4">
                تایید و ثبت نهایی سفارش
            </button>
        </form>
    </div>
    <a class="btn btn-warning mt-4" href="{{ route('cart') }}">بازگشت</a>
</div>