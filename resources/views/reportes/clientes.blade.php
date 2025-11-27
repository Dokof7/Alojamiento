<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Reporte de Clientes</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('reportes.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver a Reportes
               </a>
            </div>
         </div>
         <div class="card-body">
            <!-- Filters -->
            <form method="GET" action="{{ route('reportes.clientes') }}" class="mb-4">
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Tipo de Reporte</label>
                     <select class="form-select" name="tipo_reporte">
                        <option value="mas_reservas" {{ $tipo_reporte == 'mas_reservas' ? 'selected' : '' }}>Clientes con más Reservas</option>
                        <option value="mas_gastos" {{ $tipo_reporte == 'mas_gastos' ? 'selected' : '' }}>Clientes con más Gastos</option>
                        <option value="nuevos" {{ $tipo_reporte == 'nuevos' ? 'selected' : '' }}>Clientes Nuevos</option>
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
                              <p class="mb-0">Total Clientes</p>
                              <h3 class="mb-0">{{ $totalClientes }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-users fa-3x opacity-50"></i>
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
                              <p class="mb-0">Clientes Activos</p>
                              <h3 class="mb-0">{{ $clientesActivos }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-user-check fa-3x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 mb-3">
                  <div class="card bg-secondary text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0">Clientes Inactivos</p>
                              <h3 class="mb-0">{{ $clientesInactivos }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-user-times fa-3x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Top 10 Clients -->
            <div class="card mb-4">
               <div class="card-header">
                  <h5 class="card-title">
                     @switch($tipo_reporte)
                        @case('mas_gastos')
                           Top 10 Clientes por Gastos
                           @break
                        @case('nuevos')
                           Últimos 10 Clientes Registrados
                           @break
                        @default
                           Top 10 Clientes por Reservas
                     @endswitch
                  </h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>Cliente</th>
                              <th>Email</th>
                              <th>Teléfono</th>
                              <th>Total Reservas</th>
                              <th>Total Gastado</th>
                              <th>Última Reserva</th>
                              <th>Estado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse($clientesData->take(10) as $data)
                           <tr>
                              <td><strong>{{ $data['cliente']->nombre }}</strong></td>
                              <td>{{ $data['cliente']->email }}</td>
                              <td>{{ $data['cliente']->telefono ?? 'N/A' }}</td>
                              <td>
                                 <span class="badge bg-info">{{ $data['total_reservas'] }} reservas</span>
                              </td>
                              <td>
                                 <strong class="text-success">S/. {{ number_format($data['total_gastado'], 2) }}</strong>
                              </td>
                              <td>
                                 @if($data['ultima_reserva'])
                                    {{ $data['ultima_reserva']->format('d/m/Y') }}
                                 @else
                                    <span class="text-muted">Sin reservas</span>
                                 @endif
                              </td>
                              <td>
                                 @if($data['estado'] == 'active')
                                    <span class="badge bg-success">Activo</span>
                                 @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                 @endif
                              </td>
                           </tr>
                           @empty
                           <tr>
                              <td colspan="7" class="text-center text-muted">No hay datos disponibles</td>
                           </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>

            <!-- All Clients Detailed List -->
            <div class="card">
               <div class="card-header">
                  <h5 class="card-title">Lista Completa de Clientes</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table id="datatable" class="table table-striped" data-toggle="data-table">
                        <thead>
                           <tr>
                              <th>ID</th>
                              <th>Nombre</th>
                              <th>Email</th>
                              <th>Teléfono</th>
                              <th>Documento</th>
                              <th>Reservas</th>
                              <th>Total Gastado</th>
                              <th>Última Reserva</th>
                              <th>Registro</th>
                              <th>Estado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @foreach($clientesData as $data)
                           <tr>
                              <td>{{ $data['cliente']->id_cliente }}</td>
                              <td><strong>{{ $data['cliente']->nombre }}</strong></td>
                              <td>{{ $data['cliente']->email }}</td>
                              <td>{{ $data['cliente']->telefono ?? 'N/A' }}</td>
                              <td>{{ $data['cliente']->documento_identidad }}</td>
                              <td>
                                 <span class="badge bg-info">{{ $data['total_reservas'] }}</span>
                              </td>
                              <td>
                                 <strong>S/. {{ number_format($data['total_gastado'], 2) }}</strong>
                              </td>
                              <td>
                                 @if($data['ultima_reserva'])
                                    {{ $data['ultima_reserva']->format('d/m/Y') }}
                                 @else
                                    <span class="text-muted">-</span>
                                 @endif
                              </td>
                              <td>{{ $data['cliente']->fecha_registro ? $data['cliente']->fecha_registro->format('d/m/Y') : 'N/A' }}</td>
                              <td>
                                 @if($data['estado'] == 'active')
                                    <span class="badge bg-success">Activo</span>
                                 @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                 @endif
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
