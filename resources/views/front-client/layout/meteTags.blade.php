<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('front-client.layout.links')

    <title>@yield('title')</title>
    @livewireStyles

</head>

@if (app()->getLocale() == 'en')
    <body class="bg-body-secondary EnBody">
@else
    <body class="bg-body-secondary">
    
@endif

