<x-app-layout :assets="$assets ?? []">
<div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Proveedores</h4>
                    </div>
                    <div class="card-action">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProveedorModal">
                            <i class="fas fa-plus"></i> Nuevo Proveedor
                        </button>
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
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Contacto</th>
                                    <th>Teléfono</th>
                                    <th>Email</th>
                                    <th>RUC/DNI</th>
                                    <th>Productos</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proveedores as $proveedor)
                                    <tr>
                                        <td>{{ $proveedor->id_proveedor }}</td>
                                        <td><strong>{{ $proveedor->nombre }}</strong></td>
                                        <td>{{ $proveedor->contacto ?? '-' }}</td>
                                        <td>{{ $proveedor->telefono ?? '-' }}</td>
                                        <td>{{ $proveedor->email ?? '-' }}</td>
                                        <td>{{ $proveedor->ruc_dni ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $proveedor->productos_count }} producto(s)
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $proveedor->estado == 'activo' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ ucfirst($proveedor->estado) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-warning"
                                                        onclick="editProveedor({{ json_encode($proveedor) }})"
                                                        data-bs-toggle="modal" data-bs-target="#editProveedorModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('proveedores.destroy', $proveedor->id_proveedor) }}"
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('¿Está seguro de eliminar este proveedor?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No hay proveedores registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $proveedores->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Proveedor -->
<div class="modal fade" id="createProveedorModal" tabindex="-1" aria-labelledby="createProveedorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('proveedores.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createProveedorModalLabel">Nuevo Proveedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="contacto" class="form-label">Persona de Contacto</label>
                            <input type="text" name="contacto" id="contacto" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="ruc_dni" class="form-label">RUC/DNI</label>
                            <input type="text" name="ruc_dni" id="ruc_dni" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="telefono" class="form-control">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <textarea name="direccion" id="direccion" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="estado" id="estado" class="form-select" required>
                                <option value="activo" selected>Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Proveedor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Proveedor -->
<div class="modal fade" id="editProveedorModal" tabindex="-1" aria-labelledby="editProveedorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editProveedorForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editProveedorModalLabel">Editar Proveedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_contacto" class="form-label">Persona de Contacto</label>
                            <input type="text" name="contacto" id="edit_contacto" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_ruc_dni" class="form-label">RUC/DNI</label>
                            <input type="text" name="ruc_dni" id="edit_ruc_dni" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_telefono" class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="edit_telefono" class="form-control">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" name="email" id="edit_email" class="form-control">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="edit_direccion" class="form-label">Dirección</label>
                            <textarea name="direccion" id="edit_direccion" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="edit_estado" class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="estado" id="edit_estado" class="form-select" required>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar Proveedor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editProveedor(proveedor) {
    document.getElementById('editProveedorForm').action = `/proveedores/${proveedor.id_proveedor}`;
    document.getElementById('edit_nombre').value = proveedor.nombre;
    document.getElementById('edit_contacto').value = proveedor.contacto || '';
    document.getElementById('edit_ruc_dni').value = proveedor.ruc_dni || '';
    document.getElementById('edit_telefono').value = proveedor.telefono || '';
    document.getElementById('edit_email').value = proveedor.email || '';
    document.getElementById('edit_direccion').value = proveedor.direccion || '';
    document.getElementById('edit_estado').value = proveedor.estado;
}
</script>
</x-app-layout>
