<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-xl-12 col-lg-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Detalle del Tipo de Cuarto</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('tipos-cuarto.edit', $tipoCuarto->id_tipo) }}" class="btn btn-warning me-2">
                  <i class="fas fa-edit"></i> Editar
               </a>
               <a href="{{ route('tipos-cuarto.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver
               </a>
            </div>
         </div>
         <div class="card-body">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">ID Tipo:</h6>
                  <p class="text-muted">#{{ $tipoCuarto->id_tipo }}</p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Estado:</h6>
                  <p>
                     @if($tipoCuarto->estado == 'active')
                        <span class="badge bg-success">Activo</span>
                     @else
                        <span class="badge bg-danger">Inactivo</span>
                     @endif
                  </p>
               </div>
               <div class="col-md-12 mb-3">
                  <h6 class="mb-1">Nombre:</h6>
                  <p class="text-muted"><strong>{{ $tipoCuarto->nombre }}</strong></p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Capacidad Mínima:</h6>
                  <p><span class="badge bg-info">{{ $tipoCuarto->capacidad_minima }} persona{{ $tipoCuarto->capacidad_minima > 1 ? 's' : '' }}</span></p>
               </div>
               <div class="col-md-6 mb-3">
                  <h6 class="mb-1">Capacidad Máxima:</h6>
                  <p><span class="badge bg-primary">{{ $tipoCuarto->capacidad_maxima }} persona{{ $tipoCuarto->capacidad_maxima > 1 ? 's' : '' }}</span></p>
               </div>
               <div class="col-md-12 mb-3">
                  <h6 class="mb-1">Descripción:</h6>
                  <p class="text-muted">{{ $tipoCuarto->descripcion ?? 'N/A' }}</p>
               </div>
            </div>

            <hr>

            <h5 class="mb-3">Cuartos de este Tipo</h5>
            @if($tipoCuarto->cuartos->count() > 0)
               <div class="table-responsive">
                  <table class="table table-bordered">
                     <thead>
                        <tr>
                           <th>Alojamiento</th>
                           <th>Número de Cuarto</th>
                           <th>Piso</th>
                           <th>Precio Base/Noche</th>
                           <th>Precio Persona Adicional</th>
                           <th>Estado</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($tipoCuarto->cuartos as $cuarto)
                        <tr>
                           <td>{{ $cuarto->alojamiento->nombre }}</td>
                           <td><strong>{{ $cuarto->numero_cuarto }}</strong></td>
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
                  No hay cuartos registrados de este tipo.
               </div>
            @endif
         </div>
      </div>
   </div>
</div>
</x-app-layout>
