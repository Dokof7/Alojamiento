<x-app-layout :assets="$assets ?? []">
<div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Crear Nuevo Pedido de Productos</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('pedidos-productos.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="id_reserva" class="form-label">Reserva <span class="text-danger">*</span></label>
                                <select name="id_reserva" id="id_reserva" class="form-select @error('id_reserva') is-invalid @enderror" required>
                                    <option value="">Seleccione una reserva</option>
                                    @foreach($reservas as $reserva)
                                        <option value="{{ $reserva->id_reserva }}" {{ old('id_reserva') == $reserva->id_reserva ? 'selected' : '' }}>
                                            Reserva #{{ $reserva->id_reserva }} -
                                            {{ $reserva->cliente->nombre ?? '' }} {{ $reserva->cliente->apellido ?? '' }}
                                            ({{ $reserva->fecha_checkin ? $reserva->fecha_checkin->format('d/m/Y') : '' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_reserva')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="fecha_pedido" class="form-label">Fecha de Pedido <span class="text-danger">*</span></label>
                                <input type="date" name="fecha_pedido" id="fecha_pedido"
                                       class="form-control @error('fecha_pedido') is-invalid @enderror"
                                       value="{{ old('fecha_pedido', date('Y-m-d')) }}" required>
                                @error('fecha_pedido')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="fecha_entrega" class="form-label">Fecha de Entrega</label>
                                <input type="date" name="fecha_entrega" id="fecha_entrega"
                                       class="form-control @error('fecha_entrega') is-invalid @enderror"
                                       value="{{ old('fecha_entrega') }}">
                                @error('fecha_entrega')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                                <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror" required>
                                    <option value="">Seleccione un estado</option>
                                    <option value="pendiente" {{ old('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="procesando" {{ old('estado') == 'procesando' ? 'selected' : '' }}>Procesando</option>
                                    <option value="completado" {{ old('estado') == 'completado' ? 'selected' : '' }}>Completado</option>
                                    <option value="cancelado" {{ old('estado') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                                @error('estado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="subtotal" class="form-label">Subtotal <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="subtotal" id="subtotal"
                                           class="form-control @error('subtotal') is-invalid @enderror"
                                           value="{{ old('subtotal', '0.00') }}"
                                           step="0.01" min="0" required>
                                    @error('subtotal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="descuento" class="form-label">Descuento</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="descuento" id="descuento"
                                           class="form-control @error('descuento') is-invalid @enderror"
                                           value="{{ old('descuento', '0.00') }}"
                                           step="0.01" min="0">
                                    @error('descuento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="total" class="form-label">Total <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="total" id="total"
                                           class="form-control @error('total') is-invalid @enderror"
                                           value="{{ old('total', '0.00') }}"
                                           step="0.01" min="0" required>
                                    @error('total')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="observaciones" class="form-label">Observaciones</label>
                                <textarea name="observaciones" id="observaciones"
                                          class="form-control @error('observaciones') is-invalid @enderror"
                                          rows="3">{{ old('observaciones') }}</textarea>
                                @error('observaciones')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('pedidos-productos.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar Pedido
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-calcular total
document.addEventListener('DOMContentLoaded', function() {
    const subtotal = document.getElementById('subtotal');
    const descuento = document.getElementById('descuento');
    const total = document.getElementById('total');

    function calcularTotal() {
        const sub = parseFloat(subtotal.value) || 0;
        const desc = parseFloat(descuento.value) || 0;
        total.value = (sub - desc).toFixed(2);
    }

    subtotal.addEventListener('input', calcularTotal);
    descuento.addEventListener('input', calcularTotal);
});
</script>
</x-app-layout>
