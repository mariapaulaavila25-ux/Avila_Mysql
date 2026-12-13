<div class="mb-3">
    <label class="form-label">Cliente</label>
    <select name="cc" class="form-select" required>
        <option value="">Seleccione...</option>
        @foreach ($clientes as $c)
            <option value="{{ $c->cc }}"
                {{ old('cc', $pago->cc ?? '') == $c->cc ? 'selected' : '' }}>
                {{ $c->cc }} - {{ $c->nombres }}
            </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Pago mensual (cuota)</label>
    <input type="number" step="0.01" min="0" name="pago_mensual" class="form-control" required
           value="{{ old('pago_mensual', $pago->pago_mensual ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Fecha de pago</label>
    <input type="date" name="fecha_pago" class="form-control" required
           value="{{ old('fecha_pago', $pago ? $pago->fecha_pago->format('Y-m-d') : '') }}">
</div>
<button class="btn btn-success">Guardar</button>
<a href="{{ route('pagos.index') }}" class="btn btn-secondary">Cancelar</a>