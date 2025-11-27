<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Gestión de Reservas</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('reservas.create') }}" class="btn btn-primary">
                  <i class="fas fa-plus"></i> Nueva Reserva
               </a>
            </div>
         </div>
         <div class="card-body">
            @if(session('success'))
               <div class="alert alert-success alert-dismissible fade show" role="alert">
                  {{ session('success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
               </div>
            @endif
            @if(session('error'))
               <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  {{ session('error') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
               </div>
            @endif

            <div class="table-responsive">
               <table id="datatable" class="table table-striped" data-toggle="data-table">
                  <thead>
                     <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Alojamiento</th>
                        <th>Cuarto</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Personas</th>
                        <th>Precio Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($reservas as $reserva)
                     <tr>
                        <td>{{ $reserva->id_reserva }}</td>
                        <td>{{ $reserva->cliente->nombre }}</td>
                        <td>{{ $reserva->cuarto->alojamiento->nombre }}</td>
                        <td><strong>{{ $reserva->cuarto->numero_cuarto }}</strong></td>
                        <td>{{ $reserva->fecha_checkin->format('d/m/Y') }}</td>
                        <td>{{ $reserva->fecha_checkout->format('d/m/Y') }}</td>
                        <td>{{ $reserva->num_personas }}</td>
                        <td>
                           <strong>S/. {{ number_format($reserva->precio_total_final ?? $reserva->precio_total_estimado, 2) }}</strong>
                        </td>
                        <td>
                           @switch($reserva->estado)
                              @case('pendiente')
                                 <span class="badge bg-warning">Pendiente</span>
                                 @break
                              @case('checkin_realizado')
                                 <span class="badge bg-info">Check-in Realizado</span>
                                 @break
                              @case('checkout_realizado')
                                 <span class="badge bg-success">Finalizada</span>
                                 @break
                              @case('cancelada')
                                 <span class="badge bg-danger">Cancelada</span>
                                 @break
                           @endswitch
                        </td>
                        <td>
                           <div class="flex align-items-center list-user-action">
                              <a class="btn btn-sm btn-icon btn-info" href="{{ route('reservas.show', $reserva->id_reserva) }}">
                                 <i class="fas fa-eye"></i>
                              </a>
                              <a class="btn btn-sm btn-icon btn-warning" href="{{ route('reservas.edit', $reserva->id_reserva) }}">
                                 <i class="fas fa-edit"></i>
                              </a>
                              <form action="{{ route('reservas.destroy', $reserva->id_reserva) }}" method="POST" style="display: inline;"
                                    onsubmit="return confirm('¿Está seguro de eliminar esta reserva?');">
                                 @csrf
                                 @method('DELETE')
                                 <button type="submit" class="btn btn-sm btn-icon btn-danger">
                                    <i class="fas fa-trash"></i>
                                 </button>
                              </form>
                           </div>
                        </td>
                     </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
</div>
</x-app-layout>
