<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-xl-12 col-lg-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Detalle del Cliente</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('clientes.edit', $cliente->id_cliente) }}" class="btn btn-warning me-2">
                  <i class="fas fa-edit"></i> Editar
               </a>
               <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver
               </a>
            </div>
         </div>
         <div class="card-body">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">ID Cliente:</h6>
                  <p class="text-muted">#{{ $cliente->id_cliente }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Estado:</h6>
                  <p>
                     @if($cliente->estado == 'active')
                        <span class="badge bg-success">Activo</span>
                     @else
                        <span class="badge bg-danger">Inactivo</span>
                     @endif
                  </p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Nombre Completo:</h6>
                  <p class="text-muted">{{ $cliente->nombre }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Email:</h6>
                  <p class="text-muted">{{ $cliente->email }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Teléfono:</h6>
                  <p class="text-muted">{{ $cliente->telefono ?? 'N/A' }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Tipo de Documento:</h6>
                  <p class="text-muted"><span class="badge bg-info">{{ strtoupper($cliente->tipo_documento) }}</span></p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Número de Documento:</h6>
                  <p class="text-muted">{{ $cliente->documento_identidad }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Fecha de Registro:</h6>
                  <p class="text-muted">{{ $cliente->fecha_registro->format('d/m/Y') }}</p>
               </div>
               <div class="col-md-12 mb-3">
                  <h6 class="mb-1">Dirección:</h6>
                  <p class="text-muted">{{ $cliente->direccion ?? 'N/A' }}</p>
               </div>
            </div>

            <hr>

            <h5 class="mb-3">Reservas del Cliente</h5>
            @if($cliente->reservas->count() > 0)
               <div class="table-responsive">
                  <table class="table table-bordered">
                     <thead>
                        <tr>
                           <th>ID Reserva</th>
                           <th>Alojamiento</th>
                           <th>Cuarto</th>
                           <th>Check-in</th>
                           <th>Check-out</th>
                           <th>Personas</th>
                           <th>Estado</th>
                           <th>Total</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($cliente->reservas as $reserva)
                        <tr>
                           <td>#{{ $reserva->id_reserva }}</td>
                           <td>{{ $reserva->cuarto->alojamiento->nombre }}</td>
                           <td>{{ $reserva->cuarto->numero_cuarto }}</td>
                           <td>{{ $reserva->fecha_checkin->format('d/m/Y') }}</td>
                           <td>{{ $reserva->fecha_checkout->format('d/m/Y') }}</td>
                           <td>{{ $reserva->num_personas }}</td>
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
                           <td>S/. {{ number_format($reserva->precio_total_final ?? $reserva->precio_total_estimado, 2) }}</td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            @else
               <div class="alert alert-info">
                  Este cliente no tiene reservas registradas.
               </div>
            @endif
         </div>
      </div>
   </div>
</div>
</x-app-layout>
