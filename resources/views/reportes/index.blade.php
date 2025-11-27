<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header">
            <div class="header-title">
               <h4 class="card-title">Panel de Reportes</h4>
            </div>
         </div>
         <div class="card-body">
            <p class="mb-4">Seleccione el tipo de reporte que desea generar:</p>

            <div class="row">
               <!-- Occupancy Report -->
               <div class="col-lg-4 col-md-6 mb-4">
                  <div class="card border-0 shadow-sm h-100">
                     <div class="card-body text-center">
                        <div class="mb-3">
                           <i class="fas fa-bed fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">Reporte de Ocupación</h5>
                        <p class="card-text text-muted">
                           Analiza la ocupación de cuartos por alojamiento y periodos de tiempo.
                        </p>
                        <a href="{{ route('reportes.ocupacion') }}" class="btn btn-primary">
                           <i class="fas fa-chart-bar"></i> Ver Reporte
                        </a>
                     </div>
                  </div>
               </div>

               <!-- Revenue Report -->
               <div class="col-lg-4 col-md-6 mb-4">
                  <div class="card border-0 shadow-sm h-100">
                     <div class="card-body text-center">
                        <div class="mb-3">
                           <i class="fas fa-dollar-sign fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">Reporte de Ingresos</h5>
                        <p class="card-text text-muted">
                           Visualiza ingresos totales, pagos realizados y pendientes por periodo.
                        </p>
                        <a href="{{ route('reportes.ingresos') }}" class="btn btn-success">
                           <i class="fas fa-chart-line"></i> Ver Reporte
                        </a>
                     </div>
                  </div>
               </div>

               <!-- Reservations Report -->
               <div class="col-lg-4 col-md-6 mb-4">
                  <div class="card border-0 shadow-sm h-100">
                     <div class="card-body text-center">
                        <div class="mb-3">
                           <i class="fas fa-calendar-check fa-3x text-info"></i>
                        </div>
                        <h5 class="card-title">Reporte de Reservas</h5>
                        <p class="card-text text-muted">
                           Revisa el estado de las reservas, promedios y estadísticas generales.
                        </p>
                        <a href="{{ route('reportes.reservas') }}" class="btn btn-info">
                           <i class="fas fa-list"></i> Ver Reporte
                        </a>
                     </div>
                  </div>
               </div>

               <!-- Clients Report -->
               <div class="col-lg-4 col-md-6 mb-4">
                  <div class="card border-0 shadow-sm h-100">
                     <div class="card-body text-center">
                        <div class="mb-3">
                           <i class="fas fa-users fa-3x text-warning"></i>
                        </div>
                        <h5 class="card-title">Reporte de Clientes</h5>
                        <p class="card-text text-muted">
                           Analiza clientes frecuentes, gastos totales y tendencias de clientes.
                        </p>
                        <a href="{{ route('reportes.clientes') }}" class="btn btn-warning">
                           <i class="fas fa-user-chart"></i> Ver Reporte
                        </a>
                     </div>
                  </div>
               </div>

               <!-- Inventory Report -->
               <div class="col-lg-4 col-md-6 mb-4">
                  <div class="card border-0 shadow-sm h-100">
                     <div class="card-body text-center">
                        <div class="mb-3">
                           <i class="fas fa-boxes fa-3x text-danger"></i>
                        </div>
                        <h5 class="card-title">Reporte de Inventario</h5>
                        <p class="card-text text-muted">
                           Revisa el estado del inventario, productos con bajo stock y más vendidos.
                        </p>
                        <a href="{{ route('reportes.inventario') }}" class="btn btn-danger">
                           <i class="fas fa-box"></i> Ver Reporte
                        </a>
                     </div>
                  </div>
               </div>

               <!-- Summary Dashboard -->
               <div class="col-lg-4 col-md-6 mb-4">
                  <div class="card border-0 shadow-sm h-100">
                     <div class="card-body text-center">
                        <div class="mb-3">
                           <i class="fas fa-tachometer-alt fa-3x text-secondary"></i>
                        </div>
                        <h5 class="card-title">Dashboard General</h5>
                        <p class="card-text text-muted">
                           Vista resumida con métricas principales del sistema.
                        </p>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                           <i class="fas fa-th-large"></i> Ver Dashboard
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</x-app-layout>
