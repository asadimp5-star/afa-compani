<div class="space-y-6 max-w-md">

    <div>
        <label> % مالیات</label>
        <input type="number" wire:model="tax_percent" class="border p-2 w-full">
    </div>

    <div>
        <label> هزینه ارسال</label>
        <input type="number" wire:model="shipping_cost" class="border p-2 w-full">
    </div>

    <div>
        <label>از چه مبلغی به بالا رایگان است؟</label>
        <input type="number" wire:model="free_shipping" class="border p-2 w-full">
    </div>

    <button wire:click="save" class="btn btn-info">ذخیره</button>

    @if (session('success'))
        <p class="text-green-500">{{ session('success') }}</p>
    @endif

</div>
