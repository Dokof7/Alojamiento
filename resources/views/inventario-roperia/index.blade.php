<x-app-layout :assets="$assets ?? []">
<div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Inventario de Ropería</h4>
                    </div>
                    <div class="card-action">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createInventarioModal">
                            <i class="fas fa-plus"></i> Nuevo Inventario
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
                                    <th>Artículo</th>
                                    <th>Alojamiento</th>
                                    <th>Total</th>
                                    <th>Disponible</th>
                                    <th>En Uso</th>
                                    <th>Lavandería</th>
                                    <th>Dañada</th>
                                    <th>Última Act.</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($inventarios as $inventario)
                                    <tr>
                                        <td>
                                            <strong>{{ $inventario->articulo->nombre ?? 'N/A' }}</strong>
                                            @if($inventario->articulo)
                                                <br><small class="text-muted">{{ ucfirst($inventario->articulo->tipo) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $inventario->alojamiento->nombre ?? 'N/A' }}</td>
                                        <td><span class="badge bg-primary">{{ $inventario->cantidad_total }}</span></td>
                                        <td>
                                            <span class="badge {{ $inventario->cantidad_disponible > 0 ? 'bg-success' : 'bg-danger' }}">
                                                {{ $inventario->cantidad_disponible }}
                                            </span>
                                        </td>
                                        <td><span class="badge bg-info">{{ $inventario->cantidad_en_uso }}</span></td>
                                        <td><span class="badge bg-warning">{{ $inventario->cantidad_lavanderia }}</span></td>
                                        <td>
                                            <span class="badge {{ $inventario->cantidad_danada > 0 ? 'bg-danger' : 'bg-secondary' }}">
                                                {{ $inventario->cantidad_danada }}
                                            </span>
                                        </td>
                                        <td>
                                            <small>{{ $inventario->fecha_ultima_actualizacion ? $inventario->fecha_ultima_actualizacion->format('d/m/Y') : '-' }}</small>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-warning"
                                                        onclick="editInventario({{ json_encode($inventario) }})"
                                                        data-bs-toggle="modal" data-bs-target="#editInventarioModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('inventario-roperia.destroy', $inventario->id_inventario) }}"
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('¿Está seguro de eliminar este inventario?')">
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
                                        <td colspan="9" class="text-center">No hay inventarios registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $inventarios->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Inventario -->
<div class="modal fade" id="createInventarioModal" tabindex="-1" aria-labelledby="createInventarioModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('inventario-roperia.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createInventarioModalLabel">Nuevo Inventario de Ropería</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_articulo" class="form-label">Artículo <span class="text-danger">*</span></label>
                            <select name="id_articulo" id="id_articulo" class="form-select" required>
                                <option value="">Seleccione un artículo...</option>
                                @foreach($articulos as $articulo)
                                    <option value="{{ $articulo->id_articulo }}">
                                        {{ $articulo->nombre }} - {{ ucfirst($articulo->tipo) }}
                                        @if($articulo->talla_medida)
                                            ({{ $articulo->talla_medida }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="id_alojamiento" class="form-label">Alojamiento <span class="text-danger">*</span></label>
                            <select name="id_alojamiento" id="id_alojamiento" class="form-select" required>
                                <option value="">Seleccione un alojamiento...</option>
                                @foreach($alojamientos as $alojamiento)
                                    <option value="{{ $alojamiento->id_alojamiento }}">{{ $alojamiento->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cantidad_total" class="form-label">Cantidad Total <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_total" id="cantidad_total" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cantidad_disponible" class="form-label">Cantidad Disponible <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_disponible" id="cantidad_disponible" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cantidad_en_uso" class="form-label">Cantidad en Uso <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_en_uso" id="cantidad_en_uso" class="form-control" min="0" value="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cantidad_lavanderia" class="form-label">Cantidad en Lavandería <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_lavanderia" id="cantidad_lavanderia" class="form-control" min="0" value="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cantidad_danada" class="form-label">Cantidad Dañada <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_danada" id="cantidad_danada" class="form-control" min="0" value="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fecha_ultima_actualizacion" class="form-label">Fecha Última Actualización <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_ultima_actualizacion" id="fecha_ultima_actualizacion" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Inventario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Inventario -->
<div class="modal fade" id="editInventarioModal" tabindex="-1" aria-labelledby="editInventarioModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editInventarioForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editInventarioModalLabel">Editar Inventario de Ropería</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_id_articulo" class="form-label">Artículo <span class="text-danger">*</span></label>
                            <select name="id_articulo" id="edit_id_articulo" class="form-select" required>
                                <option value="">Seleccione un artículo...</option>
                                @foreach($articulos as $articulo)
                                    <option value="{{ $articulo->id_articulo }}">
                                        {{ $articulo->nombre }} - {{ ucfirst($articulo->tipo) }}
                                        @if($articulo->talla_medida)
                                            ({{ $articulo->talla_medida }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_id_alojamiento" class="form-label">Alojamiento <span class="text-danger">*</span></label>
                            <select name="id_alojamiento" id="edit_id_alojamiento" class="form-select" required>
                                <option value="">Seleccione un alojamiento...</option>
                                @foreach($alojamientos as $alojamiento)
                                    <option value="{{ $alojamiento->id_alojamiento }}">{{ $alojamiento->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_cantidad_total" class="form-label">Cantidad Total <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_total" id="edit_cantidad_total" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_cantidad_disponible" class="form-label">Cantidad Disponible <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_disponible" id="edit_cantidad_disponible" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_cantidad_en_uso" class="form-label">Cantidad en Uso <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_en_uso" id="edit_cantidad_en_uso" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_cantidad_lavanderia" class="form-label">Cantidad en Lavandería <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_lavanderia" id="edit_cantidad_lavanderia" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_cantidad_danada" class="form-label">Cantidad Dañada <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad_danada" id="edit_cantidad_danada" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_fecha_ultima_actualizacion" class="form-label">Fecha Última Actualización <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_ultima_actualizacion" id="edit_fecha_ultima_actualizacion" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar Inventario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editInventario(inventario) {
    document.getElementById('editInventarioForm').action = `/inventario-roperia/${inventario.id_inventario}`;
    document.getElementById('edit_id_articulo').value = inventario.id_articulo;
    document.getElementById('edit_id_alojamiento').value = inventario.id_alojamiento;
    document.getElementById('edit_cantidad_total').value = inventario.cantidad_total;
    document.getElementById('edit_cantidad_disponible').value = inventario.cantidad_disponible;
    document.getElementById('edit_cantidad_en_uso').value = inventario.cantidad_en_uso;
    document.getElementById('edit_cantidad_lavanderia').value = inventario.cantidad_lavanderia;
    document.getElementById('edit_cantidad_danada').value = inventario.cantidad_danada;
    document.getElementById('edit_fecha_ultima_actualizacion').value = inventario.fecha_ultima_actualizacion;
}
</script>
</x-app-layout>
