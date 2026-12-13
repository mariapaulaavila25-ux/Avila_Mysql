@extends('layouts.app')
@section('title', 'Pagos')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Pagos</h2>
    <a href="{{ route('pagos.create') }}" class="btn btn-primary">Nuevo pago</a>
</div>
<table class="table table-striped align-middle">
    <thead>
        <tr><th>ID</th><th>Cliente (CC)</th><th>Pago mensual</th><th>Fecha de pago</th>
            <th>IP</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($pagos as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->cliente->nombres ?? '' }} ({{ $p->cc }})</td>
            <td>$ {{ number_format($p->pago_mensual, 2) }}</td>
            <td>{{ $p->fecha_pago->format('Y-m-d') }}</td>
            <td>{{ $p->ip_cliente }}</td>
            <td class="text-end">
                <a href="{{ route('pagos.edit', $p) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('pagos.destroy', $p) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Eliminar este pago?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center">No hay pagos registrados</td></tr>
    @endforelse
    </tbody>
</table>
@endsection