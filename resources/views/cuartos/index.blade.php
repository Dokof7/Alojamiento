<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Gestión de Cuartos</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('cuartos.create') }}" class="btn btn-primary">
                  <i class="fas fa-plus"></i> Nuevo Cuarto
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
                        <th>Alojamiento</th>
                        <th>Número</th>
                        <th>Tipo</th>
                        <th>Piso</th>
                        <th>Precio Base</th>
                        <th>Precio Persona Extra</th>
                        <th>Vista</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($cuartos as $cuarto)
                     <tr>
                        <td>{{ $cuarto->id_cuarto }}</td>
                        <td>{{ $cuarto->alojamiento->nombre }}</td>
                        <td><strong>{{ $cuarto->numero_cuarto }}</strong></td>
                        <td><span class="badge bg-info">{{ $cuarto->tipoCuarto->nombre }}</span></td>
                        <td>{{ $cuarto->piso ?? 'N/A' }}</td>
                        <td>S/. {{ number_format($cuarto->precio_base_noche, 2) }}</td>
                        <td>S/. {{ number_format($cuarto->precio_persona_adicional, 2) }}</td>
                        <td>
                           @if($cuarto->tiene_vista)
                              <span class="badge bg-success"><i class="fas fa-check"></i> Sí</span>
                           @else
                              <span class="badge bg-secondary"><i class="fas fa-times"></i> No</span>
                           @endif
                        </td>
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
                        <td>
                           <div class="flex align-items-center list-user-action">
                              <a class="btn btn-sm btn-icon btn-info" href="{{ route('cuartos.show', $cuarto->id_cuarto) }}">
                                 <i class="fas fa-eye"></i>
                              </a>
                              <a class="btn btn-sm btn-icon btn-warning" href="{{ route('cuartos.edit', $cuarto->id_cuarto) }}">
                                 <i class="fas fa-edit"></i>
                              </a>
                              <form action="{{ route('cuartos.destroy', $cuarto->id_cuarto) }}" method="POST" style="display: inline;"
                                    onsubmit="return confirm('¿Está seguro de eliminar este cuarto?');">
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
