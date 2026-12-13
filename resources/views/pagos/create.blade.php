@extends('layouts.app')
@section('title', 'Nuevo pago')
@section('content')
<h2>Nuevo pago</h2>
<form action="{{ route('pagos.store') }}" method="POST">
    @csrf
    @include('pagos._form', ['pago' => null])
</form>
@endsection