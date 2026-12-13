<div class="mb-3">
    <label class="form-label">CC</label>
    <input type="text" name="cc" class="form-control" required
           value="{{ old('cc', $cliente->cc ?? '') }}" {{ $cliente ? 'readonly' : '' }}>
</div>
<div class="mb-3">
    <label class="form-label">Nombres</label>
    <input type="text" name="nombres" class="form-control" required
           value="{{ old('nombres', $cliente->nombres ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Correo</label>
    <input type="email" name="correo" class="form-control" required
           value="{{ old('correo', $cliente->correo ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Direccion</label>
    <input type="text" name="direccion" class="form-control" required
           value="{{ old('direccion', $cliente->direccion ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Telefono</label>
    <input type="text" name="telefono" class="form-control" required
           value="{{ old('telefono', $cliente->telefono ?? '') }}">
</div>
<button class="btn btn-success">Guardar</button>
<a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>