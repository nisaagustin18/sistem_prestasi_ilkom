@extends('layout')

@section('content')
    <h1 class="h4">Dashboard {{ ucfirst(auth()->user()->role) }}</h1>
    <p>Halo, {{ auth()->user()->name }}!</p>
@endsection