<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-xl-12 col-lg-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Detalle de Reserva #{{ $reserva->id_reserva }}</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('reservas.edit', $reserva->id_reserva) }}" class="btn btn-warning me-2">
                  <i class="fas fa-edit"></i> Editar
               </a>
               <a href="{{ route('reservas.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver
               </a>
            </div>
         </div>
         <div class="card-body">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">ID Reserva:</h6>
                  <p class="text-muted">#{{ $reserva->id_reserva }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Estado:</h6>
                  <p>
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
                  </p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Cliente:</h6>
                  <p class="text-muted">
                     <strong>{{ $reserva->cliente->nombre }}</strong><br>
                     <i class="fas fa-envelope"></i> {{ $reserva->cliente->email }}<br>
                     @if($reserva->cliente->telefono)
                        <i class="fas fa-phone"></i> {{ $reserva->cliente->telefono }}
                     @endif
                  </p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Alojamiento y Cuarto:</h6>
                  <p class="text-muted">
                     <strong>{{ $reserva->cuarto->alojamiento->nombre }}</strong><br>
                     Cuarto: <strong class="fs-5">{{ $reserva->cuarto->numero_cuarto }}</strong><br>
                     Tipo: <span class="badge bg-info">{{ $reserva->cuarto->tipoCuarto->nombre }}</span>
                  </p>
               </div>
               <div class="col-md-4 mb-3">
                  <h6 class="mb-1">Fecha Check-in:</h6>
                  <p class="text-muted"><strong>{{ $reserva->fecha_checkin->format('d/m/Y') }}</strong></p>
               </div>
               <div class="col-md-4 mb-3">
                  <h6 class="mb-1">Fecha Check-out:</h6>
                  <p class="text-muted"><strong>{{ $reserva->fecha_checkout->format('d/m/Y') }}</strong></p>
               </div>
               <div class="col-md-4 mb-3">
                  <h6 class="mb-1">Número de Noches:</h6>
                  <p class="text-muted"><strong>{{ $reserva->fecha_checkin->diffInDays($reserva->fecha_checkout) }} noches</strong></p>
               </div>
               <div class="col-md-4 mb-3">
                  <h6 class="mb-1">Número de Personas:</h6>
                  <p class="text-muted">{{ $reserva->num_personas }}</p>
               </div>
               <div class="col-md-4 mb-3">
                  <h6 class="mb-1">Precio Total Estimado:</h6>
                  <p class="text-muted"><strong>S/. {{ number_format($reserva->precio_total_estimado, 2) }}</strong></p>
               </div>
               <div class="col-md-4 mb-3">
                  <h6 class="mb-1">Precio Total Final:</h6>
                  <p class="text-muted">
                     @if($reserva->precio_total_final)
                        <strong class="text-success">S/. {{ number_format($reserva->precio_total_final, 2) }}</strong>
                     @else
                        <span class="text-muted">Pendiente</span>
                     @endif
                  </p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Fecha de Creación:</h6>
                  <p class="text-muted">{{ $reserva->fecha_creacion ? $reserva->fecha_creacion->format('d/m/Y H:i') : 'N/A' }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Última Modificación:</h6>
                  <p class="text-muted">{{ $reserva->fecha_modificacion ? $reserva->fecha_modificacion->format('d/m/Y H:i') : 'N/A' }}</p>
               </div>
               @if($reserva->notas)
                  <div class="col-md-12 mb-3">
                     <h6 class="mb-1">Notas:</h6>
                     <p class="text-muted">{{ $reserva->notas }}</p>
                  </div>
               @endif
            </div>

            <hr>

            <h5 class="mb-3">Pagos de la Reserva</h5>
            @if($reserva->pagos->count() > 0)
               <div class="table-responsive mb-4">
                  <table class="table table-bordered">
                     <thead>
                        <tr>
                           <th>ID</th>
                           <th>Fecha de Pago</th>
                           <th>Monto</th>
                           <th>Método</th>
                           <th>Estado</th>
                           <th>Tipo</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($reserva->pagos as $pago)
                        <tr>
                           <td>#{{ $pago->id_pago }}</td>
                           <td>{{ $pago->fecha_pago ? $pago->fecha_pago->format('d/m/Y') : 'Pendiente' }}</td>
                           <td><strong>S/. {{ number_format($pago->monto_pago, 2) }}</strong></td>
                           <td>{{ ucfirst($pago->metodo_pago) }}</td>
                           <td>
                              @if($pago->estado_pago == 'completed')
                                 <span class="badge bg-success">Completado</span>
                              @elseif($pago->estado_pago == 'pending')
                                 <span class="badge bg-warning">Pendiente</span>
                              @else
                                 <span class="badge bg-danger">Cancelado</span>
                              @endif
                           </td>
                           <td>
                              @if($pago->tipo_pago == 'checkin')
                                 <span class="badge bg-info">Check-in (50%)</span>
                              @else
                                 <span class="badge bg-primary">Check-out (50%)</span>
                              @endif
                           </td>
                        </tr>
                        @endforeach
                     </tbody>
                     <tfoot>
                        <tr>
                           <td colspan="2" class="text-end"><strong>Total Pagado:</strong></td>
                           <td colspan="4"><strong>S/. {{ number_format($reserva->pagos->where('estado_pago', 'completed')->sum('monto_pago'), 2) }}</strong></td>
                        </tr>
                     </tfoot>
                  </table>
               </div>
            @else
               <div class="alert alert-info mb-4">
                  No hay pagos registrados para esta reserva.
               </div>
            @endif

            <hr>

            <h5 class="mb-3">Huéspedes Registrados</h5>
            @if($reserva->huespedes->count() > 0)
               <div class="table-responsive mb-4">
                  <table class="table table-bordered">
                     <thead>
                        <tr>
                           <th>Nombre</th>
                           <th>Documento</th>
                           <th>Tipo Documento</th>
                           <th>Teléfono</th>
                           <th>Email</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($reserva->huespedes as $huesped)
                        <tr>
                           <td>{{ $huesped->nombre_huesped }}</td>
                           <td>{{ $huesped->documento_identidad }}</td>
                           <td>{{ strtoupper($huesped->tipo_documento) }}</td>
                           <td>{{ $huesped->telefono ?? 'N/A' }}</td>
                           <td>{{ $huesped->email ?? 'N/A' }}</td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            @else
               <div class="alert alert-info mb-4">
                  No hay huéspedes registrados para esta reserva.
               </div>
            @endif

            <hr>

            <h5 class="mb-3">Pedidos de Productos</h5>
            @if($reserva->pedidosProductos->count() > 0)
               <div class="table-responsive">
                  <table class="table table-bordered">
                     <thead>
                        <tr>
                           <th>ID Pedido</th>
                           <th>Fecha</th>
                           <th>Producto</th>
                           <th>Cantidad</th>
                           <th>Precio Unitario</th>
                           <th>Total</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($reserva->pedidosProductos as $pedido)
                        <tr>
                           <td>#{{ $pedido->id_pedido }}</td>
                           <td>{{ $pedido->fecha_pedido ? $pedido->fecha_pedido->format('d/m/Y H:i') : 'N/A' }}</td>
                           <td>{{ $pedido->producto->nombre ?? 'N/A' }}</td>
                           <td>{{ $pedido->cantidad }}</td>
                           <td>S/. {{ number_format($pedido->precio_unitario, 2) }}</td>
                           <td><strong>S/. {{ number_format($pedido->cantidad * $pedido->precio_unitario, 2) }}</strong></td>
                        </tr>
                        @endforeach
                     </tbody>
                     <tfoot>
                        <tr>
                           <td colspan="5" class="text-end"><strong>Total Pedidos:</strong></td>
                           <td><strong>S/. {{ number_format($reserva->pedidosProductos->sum(function($p) { return $p->cantidad * $p->precio_unitario; }), 2) }}</strong></td>
                        </tr>
                     </tfoot>
                  </table>
               </div>
            @else
               <div class="alert alert-info">
                  No hay pedidos de productos para esta reserva.
               </div>
            @endif
         </div>
      </div>
   </div>
</div>
</x-app-layout>
