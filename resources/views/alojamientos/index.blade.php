<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Gestión de Alojamientos</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('alojamientos.create') }}" class="btn btn-primary">
                  <i class="fas fa-plus"></i> Nuevo Alojamiento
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
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Estrellas</th>
                        <th>Cuartos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($alojamientos as $alojamiento)
                     <tr>
                        <td>{{ $alojamiento->id_alojamiento }}</td>
                        <td>{{ $alojamiento->nombre }}</td>
                        <td>{{ Str::limit($alojamiento->direccion, 40) }}</td>
                        <td>{{ $alojamiento->telefono }}</td>
                        <td>{{ $alojamiento->email ?? 'N/A' }}</td>
                        <td>
                           @for($i = 1; $i <= ($alojamiento->numero_estrellas ?? 3); $i++)
                              <i class="fas fa-star text-warning"></i>
                           @endfor
                        </td>
                        <td><span class="badge bg-info">{{ $alojamiento->cuartos_count }} cuartos</span></td>
                        <td>
                           @if($alojamiento->estado == 'active')
                              <span class="badge bg-success">Activo</span>
                           @else
                              <span class="badge bg-danger">Inactivo</span>
                           @endif
                        </td>
                        <td>
                           <div class="flex align-items-center list-user-action">
                              <a class="btn btn-sm btn-icon btn-info" href="{{ route('alojamientos.show', $alojamiento->id_alojamiento) }}">
                                 <i class="fas fa-eye"></i>
                              </a>
                              <a class="btn btn-sm btn-icon btn-warning" href="{{ route('alojamientos.edit', $alojamiento->id_alojamiento) }}">
                                 <i class="fas fa-edit"></i>
                              </a>
                              <form action="{{ route('alojamientos.destroy', $alojamiento->id_alojamiento) }}" method="POST" style="display: inline;"
                                    onsubmit="return confirm('¿Está seguro de eliminar este alojamiento?');">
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
