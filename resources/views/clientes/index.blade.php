<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-sm-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Gestión de Clientes</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('clientes.create') }}" class="btn btn-primary">
                  <i class="fas fa-plus"></i> Nuevo Cliente
               </a>
            </div>
         </div>
         <div class="card-body">
            @if(session('success'))
               <div class="alert alert-success alert-dismissible fade show" role="alert">
                  {{ session('success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
               </div>
            @endif

            @if(session('error'))
               <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  {{ session('error') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
               </div>
            @endif

            <div class="table-responsive">
               <table id="datatable" class="table table-striped" data-toggle="data-table">
                  <thead>
                     <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Documento</th>
                        <th>Tipo Doc</th>
                        <th>Estado</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach($clientes as $cliente)
                     <tr>
                        <td>{{ $cliente->id_cliente }}</td>
                        <td>{{ $cliente->nombre }}</td>
                        <td>{{ $cliente->email }}</td>
                        <td>{{ $cliente->telefono ?? 'N/A' }}</td>
                        <td>{{ $cliente->documento_identidad }}</td>
                        <td>
                           <span class="badge bg-info">{{ strtoupper($cliente->tipo_documento) }}</span>
                        </td>
                        <td>
                           @if($cliente->estado == 'active')
                              <span class="badge bg-success">Activo</span>
                           @else
                              <span class="badge bg-danger">Inactivo</span>
                           @endif
                        </td>
                        <td>{{ $cliente->fecha_registro->format('d/m/Y') }}</td>
                        <td>
                           <div class="flex align-items-center list-user-action">
                              <a class="btn btn-sm btn-icon btn-info" data-bs-toggle="tooltip" data-bs-placement="top"
                                 title="Ver" href="{{ route('clientes.show', $cliente->id_cliente) }}">
                                 <i class="fas fa-eye"></i>
                              </a>
                              <a class="btn btn-sm btn-icon btn-warning" data-bs-toggle="tooltip" data-bs-placement="top"
                                 title="Editar" href="{{ route('clientes.edit', $cliente->id_cliente) }}">
                                 <i class="fas fa-edit"></i>
                              </a>
                              <form action="{{ route('clientes.destroy', $cliente->id_cliente) }}" method="POST"
                                    style="display: inline;" onsubmit="return confirm('¿Está seguro de eliminar este cliente?');">
                                 @csrf
                                 @method('DELETE')
                                 <button type="submit" class="btn btn-sm btn-icon btn-danger" data-bs-toggle="tooltip"
                                         data-bs-placement="top" title="Eliminar">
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
