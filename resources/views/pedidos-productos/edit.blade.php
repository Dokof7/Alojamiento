<x-app-layout :assets="$assets ?? []">
<div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Editar Pedido #{{ $pedido->id_pedido }}</h4>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('pedidos-productos.update', $pedido->id_pedido) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="id_reserva" class="form-label">Reserva <span class="text-danger">*</span></label>
                                <select name="id_reserva" id="id_reserva" class="form-select @error('id_reserva') is-invalid @enderror" required>
                                    <option value="">Seleccione una reserva</option>
                                    @foreach($reservas as $reserva)
                                        <option value="{{ $reserva->id_reserva }}"
                                            {{ old('id_reserva', $pedido->id_reserva) == $reserva->id_reserva ? 'selected' : '' }}>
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
                                       value="{{ old('fecha_pedido', $pedido->fecha_pedido ? $pedido->fecha_pedido->format('Y-m-d') : '') }}" required>
                                @error('fecha_pedido')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="fecha_entrega" class="form-label">Fecha de Entrega</label>
                                <input type="date" name="fecha_entrega" id="fecha_entrega"
                                       class="form-control @error('fecha_entrega') is-invalid @enderror"
                                       value="{{ old('fecha_entrega', $pedido->fecha_entrega ? $pedido->fecha_entrega->format('Y-m-d') : '') }}">
                                @error('fecha_entrega')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                                <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror" required>
                                    <option value="">Seleccione un estado</option>
                                    <option value="pendiente" {{ old('estado', $pedido->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="procesando" {{ old('estado', $pedido->estado) == 'procesando' ? 'selected' : '' }}>Procesando</option>
                                    <option value="completado" {{ old('estado', $pedido->estado) == 'completado' ? 'selected' : '' }}>Completado</option>
                                    <option value="cancelado" {{ old('estado', $pedido->estado) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                                @error('estado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="entregado" id="entregado"
                                           value="1" {{ old('entregado', $pedido->entregado) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="entregado">
                                        Marcar como entregado
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="subtotal" class="form-label">Subtotal <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="subtotal" id="subtotal"
                                           class="form-control @error('subtotal') is-invalid @enderror"
                                           value="{{ old('subtotal', $pedido->subtotal) }}"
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
                                           value="{{ old('descuento', $pedido->descuento) }}"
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
                                           value="{{ old('total', $pedido->total) }}"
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
                                          rows="3">{{ old('observaciones', $pedido->observaciones) }}</textarea>
                                @error('observaciones')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('pedidos-productos.show', $pedido->id_pedido) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Pedido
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
