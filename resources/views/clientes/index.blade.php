@extends('layouts.app')
@section('title', 'Clientes')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Clientes</h2>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary">Nuevo cliente</a>
</div>
<table class="table table-striped align-middle">
    <thead>
        <tr><th>CC</th><th>Nombres</th><th>Correo</th><th>Direccion</th><th>Telefono</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($clientes as $c)
        <tr>
            <td>{{ $c->cc }}</td>
            <td>{{ $c->nombres }}</td>
            <td>{{ $c->correo }}</td>
            <td>{{ $c->direccion }}</td>
            <td>{{ $c->telefono }}</td>
            <td class="text-end">
                <a href="{{ route('clientes.edit', $c) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('clientes.destroy', $c) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Eliminar este cliente y sus pagos?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center">No hay clientes registrados</td></tr>
    @endforelse
    </tbody>
</table>
@endsection