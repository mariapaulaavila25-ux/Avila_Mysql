@extends('layouts.app')
@section('title', 'Editar cliente')
@section('content')
<h2>Editar cliente</h2>
<form action="{{ route('clientes.update', $cliente) }}" method="POST">
    @csrf
    @method('PUT')
    @include('clientes._form', ['cliente' => $cliente])
</form>
@endsection