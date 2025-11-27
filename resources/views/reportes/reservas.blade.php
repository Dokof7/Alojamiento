<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Reporte de Reservas</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('reportes.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver a Reportes
               </a>
            </div>
         </div>
         <div class="card-body">
            <!-- Filters -->
            <form method="GET" action="{{ route('reportes.reservas') }}" class="mb-4">
               <div class="row">
                  <div class="col-md-3 mb-3">
                     <label class="form-label">Fecha Inicio</label>
                     <input type="date" class="form-control" name="fecha_inicio" value="{{ $fecha_inicio }}">
                  </div>
                  <div class="col-md-3 mb-3">
                     <label class="form-label">Fecha Fin</label>
                     <input type="date" class="form-control" name="fecha_fin" value="{{ $fecha_fin }}">
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label">Estado</label>
                     <select class="form-select" name="estado">
                        <option value="">Todos los estados</option>
                        <option value="pendiente" {{ $estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="checkin_realizado" {{ $estado == 'checkin_realizado' ? 'selected' : '' }}>Check-in Realizado</option>
                        <option value="checkout_realizado" {{ $estado == 'checkout_realizado' ? 'selected' : '' }}>Finalizada</option>
                        <option value="cancelada" {{ $estado == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                     </select>
                  </div>
                  <div class="col-md-2 mb-3">
                     <label class="form-label">&nbsp;</label>
                     <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filtrar
                     </button>
                  </div>
               </div>
            </form>

            <!-- Statistics Cards -->
            <div class="row mb-4">
               <div class="col-lg-3 col-md-6 mb-3">
                  <div class="card bg-primary text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0 small">Total Reservas</p>
                              <h3 class="mb-0">{{ $totalReservas }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-calendar-alt fa-2x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 mb-3">
                  <div class="card bg-warning text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0 small">Pendientes</p>
                              <h3 class="mb-0">{{ $reservasPendientes }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-clock fa-2x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 mb-3">
                  <div class="card bg-info text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0 small">Check-in</p>
                              <h3 class="mb-0">{{ $reservasCheckin }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-sign-in-alt fa-2x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 mb-3">
                  <div class="card bg-success text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0 small">Finalizadas</p>
                              <h3 class="mb-0">{{ $reservasFinalizadas }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-check-circle fa-2x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Additional Statistics -->
            <div class="row mb-4">
               <div class="col-lg-6 mb-3">
                  <div class="card">
                     <div class="card-body">
                        <h6 class="text-muted mb-1">Promedio de Noches por Reserva</h6>
                        <h3 class="mb-0">{{ number_format($promedioNoches, 1) }} noches</h3>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 mb-3">
                  <div class="card">
                     <div class="card-body">
                        <h6 class="text-muted mb-1">Reservas Canceladas</h6>
                        <h3 class="mb-0 text-danger">{{ $reservasCanceladas }}</h3>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Reservations by Room Type -->
            <div class="card mb-4">
               <div class="card-header">
                  <h5 class="card-title">Reservas por Tipo de Cuarto</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>Tipo de Cuarto</th>
                              <th>Cantidad de Reservas</th>
                              <th>Total Ingresos</th>
                              <th>% del Total</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse($reservasPorTipo as $tipo)
                           <tr>
                              <td><strong>{{ $tipo['tipo'] }}</strong></td>
                              <td>{{ $tipo['cantidad'] }}</td>
                              <td>S/. {{ number_format($tipo['total_ingresos'], 2) }}</td>
                              <td>
                                 <span class="badge bg-primary">
                                    {{ $totalReservas > 0 ? number_format(($tipo['cantidad'] / $totalReservas) * 100, 1) : 0 }}%
                                 </span>
                              </td>
                           </tr>
                           @empty
                           <tr>
                              <td colspan="4" class="text-center text-muted">No hay datos disponibles</td>
                           </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>

            <!-- Detailed Reservations List -->
            <div class="card">
               <div class="card-header">
                  <h5 class="card-title">Detalle de Reservas</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table id="datatable" class="table table-striped" data-toggle="data-table">
                        <thead>
                           <tr>
                              <th>ID</th>
                              <th>Cliente</th>
                              <th>Alojamiento</th>
                              <th>Cuarto</th>
                              <th>Tipo</th>
                              <th>Check-in</th>
                              <th>Check-out</th>
                              <th>Noches</th>
                              <th>Personas</th>
                              <th>Precio</th>
                              <th>Estado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @foreach($reservas as $reserva)
                           <tr>
                              <td>#{{ $reserva->id_reserva }}</td>
                              <td>{{ $reserva->cliente->nombre }}</td>
                              <td>{{ $reserva->cuarto->alojamiento->nombre }}</td>
                              <td><strong>{{ $reserva->cuarto->numero_cuarto }}</strong></td>
                              <td><span class="badge bg-secondary">{{ $reserva->cuarto->tipoCuarto->nombre }}</span></td>
                              <td>{{ $reserva->fecha_checkin->format('d/m/Y') }}</td>
                              <td>{{ $reserva->fecha_checkout->format('d/m/Y') }}</td>
                              <td>{{ $reserva->fecha_checkin->diffInDays($reserva->fecha_checkout) }}</td>
                              <td>{{ $reserva->num_personas }}</td>
                              <td><strong>S/. {{ number_format($reserva->precio_total_final ?? $reserva->precio_total_estimado, 2) }}</strong></td>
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
                        <tfoot>
                           <tr class="table-primary">
                              <td colspan="9" class="text-end"><strong>TOTAL:</strong></td>
                              <td colspan="2"><strong>S/. {{ number_format($reservas->sum(function($r) { return $r->precio_total_final ?? $r->precio_total_estimado; }), 2) }}</strong></td>
                           </tr>
                        </tfoot>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</x-app-layout>
