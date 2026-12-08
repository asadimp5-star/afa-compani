@extends('admin.layout.master-page')

@section('title','سبد خرید')

@section('car', 'active')

@section('curent-page')
<x-manual.page-curent>
  <x-slot>
    
  </x-slot>
</x-manual.page-curent>

@endsection

@section('content')

    @section('page-name','سبد خرید')


    <livewire:CheckoutForm/>
    



@endsection