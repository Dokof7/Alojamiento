<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-xl-12 col-lg-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Detalle del Alojamiento</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('alojamientos.edit', $alojamiento->id_alojamiento) }}" class="btn btn-warning me-2">
                  <i class="fas fa-edit"></i> Editar
               </a>
               <a href="{{ route('alojamientos.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver
               </a>
            </div>
         </div>
         <div class="card-body">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">ID Alojamiento:</h6>
                  <p class="text-muted">#{{ $alojamiento->id_alojamiento }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Estado:</h6>
                  <p>
                     @if($alojamiento->estado == 'active')
                        <span class="badge bg-success">Activo</span>
                     @else
                        <span class="badge bg-danger">Inactivo</span>
                     @endif
                  </p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Nombre:</h6>
                  <p class="text-muted">{{ $alojamiento->nombre }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Clasificación:</h6>
                  <p>
                     @for($i = 1; $i <= ($alojamiento->numero_estrellas ?? 3); $i++)
                        <i class="fas fa-star text-warning"></i>
                     @endfor
                  </p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Teléfono:</h6>
                  <p class="text-muted">{{ $alojamiento->telefono }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Email:</h6>
                  <p class="text-muted">{{ $alojamiento->email ?? 'N/A' }}</p>
               </div>
               <div class="col-md-12 mb-3">
                  <h6 class="mb-1">Dirección:</h6>
                  <p class="text-muted">{{ $alojamiento->direccion }}</p>
               </div>
               <div class="col-md-12 mb-3">
                  <h6 class="mb-1">Descripción:</h6>
                  <p class="text-muted">{{ $alojamiento->descripcion ?? 'N/A' }}</p>
               </div>
            </div>

            <hr>

            <h5 class="mb-3">Cuartos del Alojamiento</h5>
            @if($alojamiento->cuartos->count() > 0)
               <div class="table-responsive">
                  <table class="table table-bordered">
                     <thead>
                        <tr>
                           <th>Número</th>
                           <th>Tipo</th>
                           <th>Piso</th>
                           <th>Precio Base/Noche</th>
                           <th>Precio Persona Adicional</th>
                           <th>Estado</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($alojamiento->cuartos as $cuarto)
                        <tr>
                           <td><strong>{{ $cuarto->numero_cuarto }}</strong></td>
                           <td>{{ $cuarto->tipoCuarto->nombre ?? 'N/A' }}</td>
                           <td>{{ $cuarto->piso ?? 'N/A' }}</td>
                           <td>S/. {{ number_format($cuarto->precio_base_noche, 2) }}</td>
                           <td>S/. {{ number_format($cuarto->precio_persona_adicional, 2) }}</td>
                           <td>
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
                           </td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            @else
               <div class="alert alert-info">
                  Este alojamiento no tiene cuartos registrados.
               </div>
            @endif
         </div>
      </div>
   </div>
</div>
</x-app-layout>
