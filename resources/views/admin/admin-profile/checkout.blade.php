@extends('admin.layout.master-page')

@section('title','موفقیت ثبت سفارش')

@section('seting','active')

@section('curent-page')
<x-manual.page-curent>
  <x-slot>
    <li class="breadcrumb-item p-1 active" aria-current="page">موفقیت ثبت سفارش</li>
  </x-slot>
</x-manual.page-curent>
@endsection

@section('page-name','موفقیت ثبت سفارش')

@section('content')

<div class="max-w-md mx-auto p-6 bg-white rounded shadow text-center mt-10">
    <h1 class="text-2xl font-bold text-green-600">✅ سفارش شما ثبت شد!</h1>
    <p class="mt-4">شماره سفارش شما:</p>
    <p class="font-bold text-lg">{{ $order_number }}</p>

    <p class="text-sm text-gray-500 mt-4">
        فعلاً پرداخت نداریم. سفارش شما با وضعیت «در انتظار پرداخت» ثبت شد.
        بعداً درگاه رو بهش وصل می‌کنیم.
    </p>

    <a href="/" class="block bg-black text-white py-3 rounded mt-6">بازگشت به فروشگاه</a>
</div>
@endsection