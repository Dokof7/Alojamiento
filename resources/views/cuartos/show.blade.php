<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-xl-12 col-lg-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Detalle del Cuarto</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('cuartos.edit', $cuarto->id_cuarto) }}" class="btn btn-warning me-2">
                  <i class="fas fa-edit"></i> Editar
               </a>
               <a href="{{ route('cuartos.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver
               </a>
            </div>
         </div>
         <div class="card-body">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">ID Cuarto:</h6>
                  <p class="text-muted">#{{ $cuarto->id_cuarto }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Estado:</h6>
                  <p>
                     @switch($cuarto->estado)
                        @case('disponible')
                           <span class="badge bg-success">Disponible</span>
                           @break
                        @case('ocupado')
                           <span class="badge bg-warning">Ocupado</span>
                           @break
                        @case('mantenimiento')
                           <span class="badge bg-danger">Mantenimiento</span>
                           @break
                     @endswitch
                  </p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Alojamiento:</h6>
                  <p class="text-muted">{{ $cuarto->alojamiento->nombre }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Número de Cuarto:</h6>
                  <p class="text-muted"><strong class="fs-5">{{ $cuarto->numero_cuarto }}</strong></p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Tipo de Cuarto:</h6>
                  <p><span class="badge bg-info">{{ $cuarto->tipoCuarto->nombre }}</span></p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Capacidad:</h6>
                  <p class="text-muted">{{ $cuarto->tipoCuarto->capacidad_minima }} - {{ $cuarto->tipoCuarto->capacidad_maxima }} personas</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Precio Base por Noche:</h6>
                  <p class="text-muted"><strong>S/. {{ number_format($cuarto->precio_base_noche, 2) }}</strong></p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Precio Persona Adicional:</h6>
                  <p class="text-muted"><strong>S/. {{ number_format($cuarto->precio_persona_adicional, 2) }}</strong></p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Piso:</h6>
                  <p class="text-muted">{{ $cuarto->piso ?? 'N/A' }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Tiene Vista:</h6>
                  <p>
                     @if($cuarto->tiene_vista)
                        <span class="badge bg-success"><i class="fas fa-check"></i> Sí</span>
                     @else
                        <span class="badge bg-secondary"><i class="fas fa-times"></i> No</span>
                     @endif
                  </p>
               </div>
               <div class="col-md-12 mb-3">
                  <h6 class="mb-1">Notas:</h6>
                  <p class="text-muted">{{ $cuarto->notas ?? 'N/A' }}</p>
               </div>
            </div>

            <hr>

            <h5 class="mb-3">Historial de Reservas</h5>
            @if($cuarto->reservas->count() > 0)
               <div class="table-responsive">
                  <table class="table table-bordered">
                     <thead>
                        <tr>
                           <th>ID Reserva</th>
                           <th>Cliente</th>
                           <th>Check-in</th>
                           <th>Check-out</th>
                           <th>Personas</th>
                           <th>Total</th>
                           <th>Estado</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($cuarto->reservas as $reserva)
                        <tr>
                           <td>#{{ $reserva->id_reserva }}</td>
                           <td>{{ $reserva->cliente->nombre }}</td>
                           <td>{{ $reserva->fecha_checkin->format('d/m/Y') }}</td>
                           <td>{{ $reserva->fecha_checkout->format('d/m/Y') }}</td>
                           <td>{{ $reserva->num_personas }}</td>
                           <td>S/. {{ number_format($reserva->precio_total_final ?? $reserva->precio_total_estimado, 2) }}</td>
                           <td>
                              @switch($reserva->estado)
                                 @case('pendiente')
                                    <span class="badge bg-warning">Pendiente</span>
                                    @break
                                 @case('checkin_realizado')
                                    <span class="badge bg-info">Check-in</span>
                                    @break
                                 @case('checkout_realizado')
                                    <span class="badge bg-success">Finalizada</span>
                                    @break
                                 @case('cancelada')
                                    <span class="badge bg-danger">Cancelada</span>
                                    @break
                              @endswitch
                           </td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            @else
               <div class="alert alert-info">
                  Este cuarto no tiene reservas registradas.
               </div>
            @endif
         </div>
      </div>
   </div>
</div>
</x-app-layout>
