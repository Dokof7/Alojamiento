<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Reporte de Ocupación</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('reportes.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver a Reportes
               </a>
            </div>
         </div>
         <div class="card-body">
            <!-- Filters -->
            <form method="GET" action="{{ route('reportes.ocupacion') }}" class="mb-4">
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
                     <label class="form-label">Alojamiento</label>
                     <select class="form-select" name="id_alojamiento">
                        <option value="">Todos los alojamientos</option>
                        @foreach($alojamientos as $alojamiento)
                           <option value="{{ $alojamiento->id_alojamiento }}" {{ $id_alojamiento == $alojamiento->id_alojamiento ? 'selected' : '' }}>
                              {{ $alojamiento->nombre }}
                           </option>
                        @endforeach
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
               <div class="col-lg-4 col-md-6 mb-3">
                  <div class="card bg-primary text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0">Total Cuartos</p>
                              <h3 class="mb-0">{{ $totalCuartos }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-door-open fa-3x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 mb-3">
                  <div class="card bg-success text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0">Cuartos Ocupados</p>
                              <h3 class="mb-0">{{ $cuartosOcupados }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-bed fa-3x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 mb-3">
                  <div class="card bg-info text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0">Porcentaje de Ocupación</p>
                              <h3 class="mb-0">{{ number_format($porcentajeOcupacion, 1) }}%</h3>
                           </div>
                           <div>
                              <i class="fas fa-percent fa-3x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Occupancy by Accommodation -->
            <div class="card mb-4">
               <div class="card-header">
                  <h5 class="card-title">Ocupación por Alojamiento</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>Alojamiento</th>
                              <th>Total Reservas</th>
                              <th>Check-in Realizado</th>
                              <th>Check-out Realizado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse($ocupacionPorAlojamiento as $ocupacion)
                           <tr>
                              <td><strong>{{ $ocupacion['alojamiento'] }}</strong></td>
                              <td>{{ $ocupacion['total_reservas'] }}</td>
                              <td><span class="badge bg-info">{{ $ocupacion['checkin_realizado'] }}</span></td>
                              <td><span class="badge bg-success">{{ $ocupacion['checkout_realizado'] }}</span></td>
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
                  <h5 class="card-title">Detalle de Reservas en el Periodo</h5>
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
                              <th>Check-in</th>
                              <th>Check-out</th>
                              <th>Noches</th>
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
                              <td>{{ $reserva->fecha_checkin->format('d/m/Y') }}</td>
                              <td>{{ $reserva->fecha_checkout->format('d/m/Y') }}</td>
                              <td>{{ $reserva->fecha_checkin->diffInDays($reserva->fecha_checkout) }}</td>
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
                                 @endswitch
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
   </div>
</div>
</x-app-layout>
