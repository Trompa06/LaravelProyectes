@extends('layouts.app')

@section('titulo', 'index')

@section('content')
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
@endsection