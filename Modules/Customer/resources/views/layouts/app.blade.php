@extends('adminlte::page')

@section('classes_body', 'hold-transition sidebar-mini layout-fixed customer-golden-body')

@section('css')
    @vite('Modules/Customer/resources/assets/css/customer-golden.css')
    @stack('customer_css')
@stop

@section('js')
    @vite('Modules/Customer/resources/assets/js/customer-golden.js')
    @stack('customer_js')
@stop

@section('content_header')
    @yield('page_header')
@stop

@section('content')
    @yield('page_content')
@stop
