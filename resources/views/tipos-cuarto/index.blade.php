<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Gestión de Tipos de Cuarto</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('tipos-cuarto.create') }}" class="btn btn-primary">
                  <i class="fas fa-plus"></i> Nuevo Tipo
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
                        <th>Nombre</th>
                        <th>Capacidad Mínima</th>
                        <th>Capacidad Máxima</th>
                        <th>Cuartos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($tipos as $tipo)
                     <tr>
                        <td>{{ $tipo->id_tipo }}</td>
                        <td><strong>{{ $tipo->nombre }}</strong></td>
                        <td><span class="badge bg-info">{{ $tipo->capacidad_minima }} persona{{ $tipo->capacidad_minima > 1 ? 's' : '' }}</span></td>
                        <td><span class="badge bg-primary">{{ $tipo->capacidad_maxima }} persona{{ $tipo->capacidad_maxima > 1 ? 's' : '' }}</span></td>
                        <td><span class="badge bg-secondary">{{ $tipo->cuartos_count }} cuartos</span></td>
                        <td>
                           @if($tipo->estado == 'active')
                              <span class="badge bg-success">Activo</span>
                           @else
                              <span class="badge bg-danger">Inactivo</span>
                           @endif
                        </td>
                        <td>
                           <div class="flex align-items-center list-user-action">
                              <a class="btn btn-sm btn-icon btn-info" href="{{ route('tipos-cuarto.show', $tipo->id_tipo) }}">
                                 <i class="fas fa-eye"></i>
                              </a>
                              <a class="btn btn-sm btn-icon btn-warning" href="{{ route('tipos-cuarto.edit', $tipo->id_tipo) }}">
                                 <i class="fas fa-edit"></i>
                              </a>
                              <form action="{{ route('tipos-cuarto.destroy', $tipo->id_tipo) }}" method="POST" style="display: inline;"
                                    onsubmit="return confirm('¿Está seguro de eliminar este tipo de cuarto?');">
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
