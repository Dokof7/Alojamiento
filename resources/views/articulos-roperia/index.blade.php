<x-app-layout :assets="$assets ?? []">
<div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Lista de Artículos de Ropería</h4>
                    </div>
                    <div class="card-action">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createArticuloModal">
                            <i class="fas fa-plus"></i> Nuevo Artículo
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
                                    <th>Nombre</th>
                                    <th>Tipo</th>
                                    <th>Talla/Medida</th>
                                    <th>Costo Unitario</th>
                                    <th>Vida Útil (días)</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($articulos as $articulo)
                                    <tr>
                                        <td>
                                            <strong>{{ $articulo->nombre }}</strong>
                                            @if($articulo->descripcion)
                                                <br><small class="text-muted">{{ Str::limit($articulo->descripcion, 50) }}</small>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-info">{{ ucfirst($articulo->tipo) }}</span></td>
                                        <td>{{ $articulo->talla_medida ?? '-' }}</td>
                                        <td>${{ number_format($articulo->costo_unitario, 2) }}</td>
                                        <td>{{ $articulo->vida_util_dias }} días</td>
                                        <td>
                                            <span class="badge {{ $articulo->estado == 'activo' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ ucfirst($articulo->estado) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-warning"
                                                        onclick="editArticulo({{ json_encode($articulo) }})"
                                                        data-bs-toggle="modal" data-bs-target="#editArticuloModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('articulos-roperia.destroy', $articulo->id_articulo) }}"
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('¿Está seguro de eliminar este artículo?')">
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
                                        <td colspan="7" class="text-center">No hay artículos de ropería registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $articulos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Artículo -->
<div class="modal fade" id="createArticuloModal" tabindex="-1" aria-labelledby="createArticuloModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('articulos-roperia.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createArticuloModalLabel">Nuevo Artículo de Ropería</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                            <select name="tipo" id="tipo" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="ropa_cama">Ropa de Cama</option>
                                <option value="toallas">Toallas</option>
                                <option value="uniformes">Uniformes</option>
                                <option value="manteles">Manteles</option>
                                <option value="cortinas">Cortinas</option>
                                <option value="otros">Otros</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="talla_medida" class="form-label">Talla/Medida</label>
                            <input type="text" name="talla_medida" id="talla_medida" class="form-control" placeholder="Ej: King, Queen, S, M, L">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="costo_unitario" class="form-label">Costo Unitario <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="costo_unitario" id="costo_unitario" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="vida_util_dias" class="form-label">Vida Útil (días) <span class="text-danger">*</span></label>
                            <input type="number" name="vida_util_dias" id="vida_util_dias" class="form-control" min="1" required placeholder="Ej: 365, 730">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="estado" id="estado" class="form-select" required>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control" rows="3" placeholder="Detalles adicionales del artículo..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Artículo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Artículo -->
<div class="modal fade" id="editArticuloModal" tabindex="-1" aria-labelledby="editArticuloModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editArticuloForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editArticuloModalLabel">Editar Artículo de Ropería</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                            <select name="tipo" id="edit_tipo" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="ropa_cama">Ropa de Cama</option>
                                <option value="toallas">Toallas</option>
                                <option value="uniformes">Uniformes</option>
                                <option value="manteles">Manteles</option>
                                <option value="cortinas">Cortinas</option>
                                <option value="otros">Otros</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_talla_medida" class="form-label">Talla/Medida</label>
                            <input type="text" name="talla_medida" id="edit_talla_medida" class="form-control" placeholder="Ej: King, Queen, S, M, L">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_costo_unitario" class="form-label">Costo Unitario <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="costo_unitario" id="edit_costo_unitario" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_vida_util_dias" class="form-label">Vida Útil (días) <span class="text-danger">*</span></label>
                            <input type="number" name="vida_util_dias" id="edit_vida_util_dias" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_estado" class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="estado" id="edit_estado" class="form-select" required>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="edit_descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar Artículo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editArticulo(articulo) {
    document.getElementById('editArticuloForm').action = `/articulos-roperia/${articulo.id_articulo}`;
    document.getElementById('edit_nombre').value = articulo.nombre;
    document.getElementById('edit_tipo').value = articulo.tipo;
    document.getElementById('edit_talla_medida').value = articulo.talla_medida || '';
    document.getElementById('edit_costo_unitario').value = articulo.costo_unitario;
    document.getElementById('edit_vida_util_dias').value = articulo.vida_util_dias;
    document.getElementById('edit_estado').value = articulo.estado;
    document.getElementById('edit_descripcion').value = articulo.descripcion || '';
}
</script>
</x-app-layout>
