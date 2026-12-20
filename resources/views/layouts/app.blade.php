
@extends('adminlte::page')

@section('title', trim($__env->yieldContent('title', 'BENGKELKU')))

@section('content_header')
    <h1>BENGKELKU - Bengkel Motor</h1>
@stop

@section('content')
    @yield('isi_halaman')
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
@stop
