<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Reporte de Ingresos</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('reportes.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver a Reportes
               </a>
            </div>
         </div>
         <div class="card-body">
            <!-- Filters -->
            <form method="GET" action="{{ route('reportes.ingresos') }}" class="mb-4">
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
                     <label class="form-label">Tipo de Reporte</label>
                     <select class="form-select" name="tipo_reporte">
                        <option value="diario" {{ $tipo_reporte == 'diario' ? 'selected' : '' }}>Diario</option>
                        <option value="mensual" {{ $tipo_reporte == 'mensual' ? 'selected' : '' }}>Mensual</option>
                        <option value="anual" {{ $tipo_reporte == 'anual' ? 'selected' : '' }}>Anual</option>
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

            <!-- Summary Cards -->
            <div class="row mb-4">
               <div class="col-lg-4 col-md-6 mb-3">
                  <div class="card bg-info text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0">Total Reservas</p>
                              <h3 class="mb-0">S/. {{ number_format($totalReservas, 2) }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-file-invoice-dollar fa-3x opacity-50"></i>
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
                              <p class="mb-0">Total Pagado</p>
                              <h3 class="mb-0">S/. {{ number_format($totalPagado, 2) }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-money-bill-wave fa-3x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 mb-3">
                  <div class="card bg-warning text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0">Total Pendiente</p>
                              <h3 class="mb-0">S/. {{ number_format($totalPendiente, 2) }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-hourglass-half fa-3x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Revenue by Period -->
            <div class="card mb-4">
               <div class="card-header">
                  <h5 class="card-title">Ingresos por Periodo ({{ ucfirst($tipo_reporte) }})</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>Periodo</th>
                              <th>Total Reservas</th>
                              <th>Monto Estimado</th>
                              <th>Monto Pagado</th>
                              <th>Pendiente</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse($ingresosPorPeriodo as $periodo => $datos)
                           <tr>
                              <td><strong>{{ $periodo }}</strong></td>
                              <td>{{ $datos['total_reservas'] }}</td>
                              <td>S/. {{ number_format($datos['total_estimado'], 2) }}</td>
                              <td><span class="text-success fw-bold">S/. {{ number_format($datos['total_pagado'], 2) }}</span></td>
                              <td><span class="text-warning fw-bold">S/. {{ number_format($datos['total_estimado'] - $datos['total_pagado'], 2) }}</span></td>
                           </tr>
                           @empty
                           <tr>
                              <td colspan="5" class="text-center text-muted">No hay datos disponibles</td>
                           </tr>
                           @endforelse
                        </tbody>
                        <tfoot>
                           <tr class="table-primary">
                              <td><strong>TOTAL</strong></td>
                              <td><strong>{{ $ingresosPorPeriodo->sum('total_reservas') }}</strong></td>
                              <td><strong>S/. {{ number_format($ingresosPorPeriodo->sum('total_estimado'), 2) }}</strong></td>
                              <td><strong>S/. {{ number_format($ingresosPorPeriodo->sum('total_pagado'), 2) }}</strong></td>
                              <td><strong>S/. {{ number_format($ingresosPorPeriodo->sum('total_estimado') - $ingresosPorPeriodo->sum('total_pagado'), 2) }}</strong></td>
                           </tr>
                        </tfoot>
                     </table>
                  </div>
               </div>
            </div>

            <!-- Revenue by Accommodation -->
            <div class="card mb-4">
               <div class="card-header">
                  <h5 class="card-title">Ingresos por Alojamiento</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>Alojamiento</th>
                              <th>Total Reservas</th>
                              <th>Monto Estimado</th>
                              <th>Monto Pagado</th>
                              <th>% del Total</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse($ingresosPorAlojamiento as $datos)
                           <tr>
                              <td><strong>{{ $datos['alojamiento'] }}</strong></td>
                              <td>{{ $datos['total_reservas'] }}</td>
                              <td>S/. {{ number_format($datos['total_estimado'], 2) }}</td>
                              <td><span class="text-success fw-bold">S/. {{ number_format($datos['total_pagado'], 2) }}</span></td>
                              <td>
                                 <span class="badge bg-primary">
                                    {{ $totalPagado > 0 ? number_format(($datos['total_pagado'] / $totalPagado) * 100, 1) : 0 }}%
                                 </span>
                              </td>
                           </tr>
                           @empty
                           <tr>
                              <td colspan="5" class="text-center text-muted">No hay datos disponibles</td>
                           </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>

            <!-- Payment Methods Breakdown -->
            <div class="card">
               <div class="card-header">
                  <h5 class="card-title">Ingresos por Método de Pago</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>Método de Pago</th>
                              <th>Total</th>
                              <th>% del Total</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse($ingresosPorMetodo as $metodo)
                           <tr>
                              <td><strong>{{ ucfirst($metodo->metodo_pago) }}</strong></td>
                              <td>S/. {{ number_format($metodo->total, 2) }}</td>
                              <td>
                                 <span class="badge bg-info">
                                    {{ $totalPagado > 0 ? number_format(($metodo->total / $totalPagado) * 100, 1) : 0 }}%
                                 </span>
                              </td>
                           </tr>
                           @empty
                           <tr>
                              <td colspan="3" class="text-center text-muted">No hay datos disponibles</td>
                           </tr>
                           @endforelse
                        </tbody>
                        <tfoot>
                           <tr class="table-primary">
                              <td><strong>TOTAL</strong></td>
                              <td><strong>S/. {{ number_format($ingresosPorMetodo->sum('total'), 2) }}</strong></td>
                              <td><strong>100%</strong></td>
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
