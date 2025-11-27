<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Reporte de Inventario</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('reportes.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver a Reportes
               </a>
            </div>
         </div>
         <div class="card-body">
            <!-- Filters -->
            <form method="GET" action="{{ route('reportes.inventario') }}" class="mb-4">
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Categoría</label>
                     <select class="form-select" name="categoria">
                        <option value="">Todas las categorías</option>
                        <!-- Categories will be dynamically loaded -->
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
                              <p class="mb-0">Total Productos</p>
                              <h3 class="mb-0">{{ $totalProductos }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-boxes fa-3x opacity-50"></i>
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
                              <p class="mb-0">Productos Activos</p>
                              <h3 class="mb-0">{{ $productosActivos }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-check-circle fa-3x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 mb-3">
                  <div class="card bg-danger text-white">
                     <div class="card-body">
                        <div class="d-flex align-items-center">
                           <div class="flex-grow-1">
                              <p class="mb-0">Stock Bajo</p>
                              <h3 class="mb-0">{{ $productosBajoStock->count() }}</h3>
                           </div>
                           <div>
                              <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Products with Low Stock Alert -->
            @if($productosBajoStock->count() > 0)
            <div class="card mb-4 border-danger">
               <div class="card-header bg-danger text-white">
                  <h5 class="card-title mb-0">
                     <i class="fas fa-exclamation-triangle"></i> Productos con Stock Bajo
                  </h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>Producto</th>
                              <th>Categoría</th>
                              <th>Stock Actual</th>
                              <th>Stock Mínimo</th>
                              <th>Diferencia</th>
                              <th>Proveedor</th>
                              <th>Estado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @foreach($productosBajoStock as $producto)
                           <tr>
                              <td><strong>{{ $producto->nombre }}</strong></td>
                              <td>{{ $producto->categoria->nombre ?? 'N/A' }}</td>
                              <td>
                                 <span class="badge bg-danger">{{ $producto->stock_actual }}</span>
                              </td>
                              <td>{{ $producto->stock_minimo }}</td>
                              <td>
                                 <span class="text-danger fw-bold">
                                    {{ $producto->stock_minimo - $producto->stock_actual }}
                                 </span>
                              </td>
                              <td>{{ $producto->proveedor->nombre ?? 'N/A' }}</td>
                              <td>
                                 @if($producto->estado == 'active')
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
            @endif

            <!-- Most Sold Products -->
            <div class="card mb-4">
               <div class="card-header">
                  <h5 class="card-title">Top 10 Productos Más Vendidos</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th>#</th>
                              <th>Producto</th>
                              <th>Total Vendido</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse($productosMasVendidos as $index => $producto)
                           <tr>
                              <td>
                                 @if($index == 0)
                                    <i class="fas fa-trophy text-warning"></i>
                                 @elseif($index == 1)
                                    <i class="fas fa-medal text-secondary"></i>
                                 @elseif($index == 2)
                                    <i class="fas fa-medal text-danger"></i>
                                 @else
                                    {{ $index + 1 }}
                                 @endif
                              </td>
                              <td><strong>{{ $producto->nombre }}</strong></td>
                              <td>
                                 <span class="badge bg-success">{{ $producto->total_vendido }} unidades</span>
                              </td>
                           </tr>
                           @empty
                           <tr>
                              <td colspan="3" class="text-center text-muted">No hay datos de ventas disponibles</td>
                           </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>

            <!-- Complete Inventory List -->
            <div class="card">
               <div class="card-header">
                  <h5 class="card-title">Inventario Completo</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table id="datatable" class="table table-striped" data-toggle="data-table">
                        <thead>
                           <tr>
                              <th>ID</th>
                              <th>Nombre</th>
                              <th>Categoría</th>
                              <th>Stock Actual</th>
                              <th>Stock Mínimo</th>
                              <th>Stock Máximo</th>
                              <th>Precio Venta</th>
                              <th>Proveedor</th>
                              <th>Estado</th>
                              <th>Alerta</th>
                           </tr>
                        </thead>
                        <tbody>
                           @foreach($productos as $producto)
                           <tr>
                              <td>{{ $producto->id_producto }}</td>
                              <td><strong>{{ $producto->nombre }}</strong></td>
                              <td>{{ $producto->categoria->nombre ?? 'N/A' }}</td>
                              <td>
                                 @if($producto->stock_actual <= $producto->stock_minimo)
                                    <span class="badge bg-danger">{{ $producto->stock_actual }}</span>
                                 @elseif($producto->stock_actual <= ($producto->stock_minimo * 1.2))
                                    <span class="badge bg-warning">{{ $producto->stock_actual }}</span>
                                 @else
                                    <span class="badge bg-success">{{ $producto->stock_actual }}</span>
                                 @endif
                              </td>
                              <td>{{ $producto->stock_minimo }}</td>
                              <td>{{ $producto->stock_maximo }}</td>
                              <td><strong>S/. {{ number_format($producto->precio_venta, 2) }}</strong></td>
                              <td>{{ $producto->proveedor->nombre ?? 'N/A' }}</td>
                              <td>
                                 @if($producto->estado == 'active')
                                    <span class="badge bg-success">Activo</span>
                                 @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                 @endif
                              </td>
                              <td>
                                 @if($producto->stock_actual <= $producto->stock_minimo)
                                    <i class="fas fa-exclamation-circle text-danger" title="Stock crítico"></i>
                                 @elseif($producto->stock_actual <= ($producto->stock_minimo * 1.2))
                                    <i class="fas fa-exclamation-triangle text-warning" title="Stock bajo"></i>
                                 @else
                                    <i class="fas fa-check-circle text-success" title="Stock normal"></i>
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
