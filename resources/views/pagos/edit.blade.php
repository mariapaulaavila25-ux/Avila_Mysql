@extends('layouts.app')
@section('title', 'Editar pago')
@section('content')
<h2>Editar pago</h2>
<form action="{{ route('pagos.update', $pago) }}" method="POST">
    @csrf
    @method('PUT')
    @include('pagos._form', ['pago' => $pago])
</form>
@endsection