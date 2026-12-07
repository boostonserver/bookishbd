<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>{{ $title ?? 'Customer Account' }} | {{ config('app.name', 'Laravel') }}</title>
    <meta name="description" content="{{ $description ?? 'Secure customer account portal.' }}">
    @isset($robots)<meta name="robots" content="{{ $robots }}">@endisset

    @vite('Modules/Customer/resources/assets/css/customer-golden.css')
    {{ $head ?? '' }}
</head>
<body class="customer-auth-body">
    {{ $slot }}

    @vite('Modules/Customer/resources/assets/js/customer-golden.js')
    {{ $scripts ?? '' }}
</body>
</html>
