@extends('layouts.app')
@section('title', 'Nuevo cliente')
@section('content')
<h2>Nuevo cliente</h2>
<form action="{{ route('clientes.store') }}" method="POST">
    @csrf
    @include('clientes._form', ['cliente' => null])
</form>
@endsection