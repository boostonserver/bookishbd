@extends('adminlte::page')

@section('classes_body', 'hold-transition sidebar-mini layout-fixed green-admin-body')

@section('css')
    @vite('Modules/Admin/resources/assets/css/admin-green.css')
    @stack('admin_css')
@stop

@section('js')
    @vite('Modules/Admin/resources/assets/js/admin-green.js')
    @stack('admin_js')
@stop

@section('content_header')
    @yield('page_header')
@stop

@section('content')
    @yield('page_content')
@stop
