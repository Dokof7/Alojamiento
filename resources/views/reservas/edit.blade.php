<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-xl-12 col-lg-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Editar Reserva #{{ $reserva->id_reserva }}</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('reservas.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver
               </a>
            </div>
         </div>
         <div class="card-body">
            <form action="{{ route('reservas.update', $reserva->id_reserva) }}" method="POST">
               @csrf
               @method('PUT')
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Cliente <span class="text-danger">*</span></label>
                     <select class="form-select @error('id_cliente') is-invalid @enderror" name="id_cliente" required>
                        <option value="">Seleccione un cliente...</option>
                        @foreach($clientes as $cliente)
                           <option value="{{ $cliente->id_cliente }}"
                                   {{ (old('id_cliente', $reserva->id_cliente) == $cliente->id_cliente) ? 'selected' : '' }}>
                              {{ $cliente->nombre }} - {{ $cliente->email }}
                           </option>
                        @endforeach
                     </select>
                     @error('id_cliente')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label">Cuarto <span class="text-danger">*</span></label>
                     <select class="form-select @error('id_cuarto') is-invalid @enderror" name="id_cuarto" id="id_cuarto" required>
                        <option value="">Seleccione un cuarto...</option>
                        @foreach($cuartos as $cuarto)
                           <option value="{{ $cuarto->id_cuarto }}"
                                   data-precio-base="{{ $cuarto->precio_base_noche }}"
                                   data-precio-extra="{{ $cuarto->precio_persona_adicional }}"
                                   data-cap-min="{{ $cuarto->tipoCuarto->capacidad_minima }}"
                                   data-cap-max="{{ $cuarto->tipoCuarto->capacidad_maxima }}"
                                   {{ (old('id_cuarto', $reserva->id_cuarto) == $cuarto->id_cuarto) ? 'selected' : '' }}>
                              {{ $cuarto->alojamiento->nombre }} - Cuarto {{ $cuarto->numero_cuarto }} ({{ $cuarto->tipoCuarto->nombre }}) - S/. {{ number_format($cuarto->precio_base_noche, 2) }}/noche
                           </option>
                        @endforeach
                     </select>
                     @error('id_cuarto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                     <small class="text-muted" id="capacidad-info"></small>
                  </div>

                  <div class="col-md-3 mb-3">
                     <label class="form-label">Fecha Check-in <span class="text-danger">*</span></label>
                     <input type="date" class="form-control @error('fecha_checkin') is-invalid @enderror"
                            name="fecha_checkin" id="fecha_checkin"
                            value="{{ old('fecha_checkin', $reserva->fecha_checkin->format('Y-m-d')) }}" required>
                     @error('fecha_checkin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3 mb-3">
                     <label class="form-label">Fecha Check-out <span class="text-danger">*</span></label>
                     <input type="date" class="form-control @error('fecha_checkout') is-invalid @enderror"
                            name="fecha_checkout" id="fecha_checkout"
                            value="{{ old('fecha_checkout', $reserva->fecha_checkout->format('Y-m-d')) }}" required>
                     @error('fecha_checkout')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3 mb-3">
                     <label class="form-label">Número de Personas <span class="text-danger">*</span></label>
                     <input type="number" class="form-control @error('num_personas') is-invalid @enderror"
                            name="num_personas" id="num_personas"
                            value="{{ old('num_personas', $reserva->num_personas) }}" min="1" required>
                     @error('num_personas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3 mb-3">
                     <label class="form-label">Estado <span class="text-danger">*</span></label>
                     <select class="form-select @error('estado') is-invalid @enderror" name="estado" required>
                        <option value="pendiente" {{ old('estado', $reserva->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="checkin_realizado" {{ old('estado', $reserva->estado) == 'checkin_realizado' ? 'selected' : '' }}>Check-in Realizado</option>
                        <option value="checkout_realizado" {{ old('estado', $reserva->estado) == 'checkout_realizado' ? 'selected' : '' }}>Finalizada</option>
                        <option value="cancelada" {{ old('estado', $reserva->estado) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                     </select>
                     @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-12 mb-3">
                     <label class="form-label">Notas</label>
                     <textarea class="form-control @error('notas') is-invalid @enderror"
                               name="notas" rows="3">{{ old('notas', $reserva->notas) }}</textarea>
                     @error('notas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-12 mb-3">
                     <div class="alert alert-info" id="precio-estimado" style="display: none;">
                        <h6>Cálculo de Precio Estimado:</h6>
                        <p class="mb-1"><strong>Número de noches:</strong> <span id="num-noches">0</span></p>
                        <p class="mb-1"><strong>Precio base:</strong> S/. <span id="precio-base-calc">0.00</span></p>
                        <p class="mb-1"><strong>Personas extra:</strong> <span id="personas-extra">0</span> × S/. <span id="precio-extra-unit">0.00</span> × <span id="noches-extra">0</span> noches = S/. <span id="precio-extra-calc">0.00</span></p>
                        <hr>
                        <h5 class="mb-0"><strong>Total Estimado:</strong> S/. <span id="precio-total-calc">0.00</span></h5>
                     </div>
                  </div>

                  <div class="col-md-12 mb-3">
                     <div class="alert alert-secondary">
                        <p class="mb-1"><strong>Precio Total Estimado Original:</strong> S/. {{ number_format($reserva->precio_total_estimado, 2) }}</p>
                        @if($reserva->precio_total_final)
                           <p class="mb-0"><strong>Precio Total Final:</strong> S/. {{ number_format($reserva->precio_total_final, 2) }}</p>
                        @endif
                     </div>
                  </div>
               </div>

               <div class="text-end">
                  <button type="submit" class="btn btn-warning">
                     <i class="fas fa-save"></i> Actualizar Reserva
                  </button>
                  <a href="{{ route('reservas.index') }}" class="btn btn-secondary">Cancelar</a>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cuartoSelect = document.getElementById('id_cuarto');
    const checkinInput = document.getElementById('fecha_checkin');
    const checkoutInput = document.getElementById('fecha_checkout');
    const personasInput = document.getElementById('num_personas');
    const capacidadInfo = document.getElementById('capacidad-info');
    const precioEstimado = document.getElementById('precio-estimado');

    // Update capacity info when room changes
    cuartoSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const capMin = selectedOption.dataset.capMin;
            const capMax = selectedOption.dataset.capMax;
            capacidadInfo.textContent = `Capacidad: ${capMin} - ${capMax} personas`;
            personasInput.min = capMin;
            personasInput.max = capMax;
            calculatePrice();
        } else {
            capacidadInfo.textContent = '';
        }
    });

    // Calculate price when dates or persons change
    [checkinInput, checkoutInput, personasInput].forEach(input => {
        input.addEventListener('change', calculatePrice);
    });

    function calculatePrice() {
        const selectedOption = cuartoSelect.options[cuartoSelect.selectedIndex];
        if (!selectedOption.value || !checkinInput.value || !checkoutInput.value || !personasInput.value) {
            precioEstimado.style.display = 'none';
            return;
        }

        const precioBase = parseFloat(selectedOption.dataset.precioBase);
        const precioExtra = parseFloat(selectedOption.dataset.precioExtra);
        const capMin = parseInt(selectedOption.dataset.capMin);
        const numPersonas = parseInt(personasInput.value);

        const checkin = new Date(checkinInput.value);
        const checkout = new Date(checkoutInput.value);
        const dias = Math.ceil((checkout - checkin) / (1000 * 60 * 60 * 24));

        if (dias <= 0) {
            precioEstimado.style.display = 'none';
            return;
        }

        const precioBaseTotal = dias * precioBase;
        const personasExtra = Math.max(0, numPersonas - capMin);
        const precioExtraTotal = personasExtra * precioExtra * dias;
        const total = precioBaseTotal + precioExtraTotal;

        document.getElementById('num-noches').textContent = dias;
        document.getElementById('precio-base-calc').textContent = precioBaseTotal.toFixed(2);
        document.getElementById('personas-extra').textContent = personasExtra;
        document.getElementById('precio-extra-unit').textContent = precioExtra.toFixed(2);
        document.getElementById('noches-extra').textContent = dias;
        document.getElementById('precio-extra-calc').textContent = precioExtraTotal.toFixed(2);
        document.getElementById('precio-total-calc').textContent = total.toFixed(2);

        precioEstimado.style.display = 'block';
    }

    // Trigger initial calculation
    cuartoSelect.dispatchEvent(new Event('change'));
});
</script>
</x-app-layout>
