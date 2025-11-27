<x-app-layout :assets="$assets ?? []">
<div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Lista de Productos</h4>
                    </div>
                    <div class="card-action">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProductoModal">
                            <i class="fas fa-plus"></i> Nuevo Producto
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

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Nombre</th>
                                    <th>Categoría</th>
                                    <th>Proveedor</th>
                                    <th>Precio Venta</th>
                                    <th>Precio Compra</th>
                                    <th>Stock</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($productos as $producto)
                                    <tr>
                                        <td><strong>{{ $producto->codigo }}</strong></td>
                                        <td>{{ $producto->nombre }}</td>
                                        <td>{{ $producto->categoria->nombre ?? '-' }}</td>
                                        <td>{{ $producto->proveedor->nombre ?? '-' }}</td>
                                        <td>${{ number_format($producto->precio_venta, 2) }}</td>
                                        <td>${{ number_format($producto->precio_compra, 2) }}</td>
                                        <td>
                                            <span class="badge {{ $producto->stock_actual <= $producto->stock_minimo ? 'bg-danger' : 'bg-success' }}">
                                                {{ $producto->stock_actual }} {{ $producto->unidad_medida }}
                                            </span>
                                            @if($producto->stock_actual <= $producto->stock_minimo)
                                                <small class="text-danger">(Mín: {{ $producto->stock_minimo }})</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $producto->estado == 'activo' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ ucfirst($producto->estado) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-warning"
                                                        onclick="editProducto({{ json_encode($producto) }})"
                                                        data-bs-toggle="modal" data-bs-target="#editProductoModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('productos.destroy', $producto->id_producto) }}"
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('¿Está seguro de eliminar este producto?')">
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
                                        <td colspan="9" class="text-center">No hay productos registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $productos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Producto -->
<div class="modal fade" id="createProductoModal" tabindex="-1" aria-labelledby="createProductoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('productos.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createProductoModalLabel">Nuevo Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="codigo" class="form-label">Código <span class="text-danger">*</span></label>
                            <input type="text" name="codigo" id="codigo" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="id_categoria" class="form-label">Categoría <span class="text-danger">*</span></label>
                            <select name="id_categoria" id="id_categoria" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id_categoria }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="id_proveedor" class="form-label">Proveedor <span class="text-danger">*</span></label>
                            <select name="id_proveedor" id="id_proveedor" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach($proveedores as $proveedor)
                                    <option value="{{ $proveedor->id_proveedor }}">{{ $proveedor->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="precio_compra" class="form-label">Precio Compra <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="precio_compra" id="precio_compra" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="precio_venta" class="form-label">Precio Venta <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="precio_venta" id="precio_venta" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="stock_actual" class="form-label">Stock Actual <span class="text-danger">*</span></label>
                            <input type="number" name="stock_actual" id="stock_actual" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="stock_minimo" class="form-label">Stock Mínimo <span class="text-danger">*</span></label>
                            <input type="number" name="stock_minimo" id="stock_minimo" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="unidad_medida" class="form-label">Unidad <span class="text-danger">*</span></label>
                            <select name="unidad_medida" id="unidad_medida" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="unidad">Unidad</option>
                                <option value="kg">Kilogramo</option>
                                <option value="litro">Litro</option>
                                <option value="caja">Caja</option>
                                <option value="paquete">Paquete</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="estado" id="estado" class="form-select" required>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Producto -->
<div class="modal fade" id="editProductoModal" tabindex="-1" aria-labelledby="editProductoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editProductoForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editProductoModalLabel">Editar Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_codigo" class="form-label">Código <span class="text-danger">*</span></label>
                            <input type="text" name="codigo" id="edit_codigo" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_id_categoria" class="form-label">Categoría <span class="text-danger">*</span></label>
                            <select name="id_categoria" id="edit_id_categoria" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id_categoria }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_id_proveedor" class="form-label">Proveedor <span class="text-danger">*</span></label>
                            <select name="id_proveedor" id="edit_id_proveedor" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach($proveedores as $proveedor)
                                    <option value="{{ $proveedor->id_proveedor }}">{{ $proveedor->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_precio_compra" class="form-label">Precio Compra <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="precio_compra" id="edit_precio_compra" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_precio_venta" class="form-label">Precio Venta <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="precio_venta" id="edit_precio_venta" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="edit_stock_actual" class="form-label">Stock Actual <span class="text-danger">*</span></label>
                            <input type="number" name="stock_actual" id="edit_stock_actual" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="edit_stock_minimo" class="form-label">Stock Mínimo <span class="text-danger">*</span></label>
                            <input type="number" name="stock_minimo" id="edit_stock_minimo" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="edit_unidad_medida" class="form-label">Unidad <span class="text-danger">*</span></label>
                            <select name="unidad_medida" id="edit_unidad_medida" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="unidad">Unidad</option>
                                <option value="kg">Kilogramo</option>
                                <option value="litro">Litro</option>
                                <option value="caja">Caja</option>
                                <option value="paquete">Paquete</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="edit_descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="2"></textarea>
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
                    <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editProducto(producto) {
    document.getElementById('editProductoForm').action = `/productos/${producto.id_producto}`;
    document.getElementById('edit_codigo').value = producto.codigo;
    document.getElementById('edit_nombre').value = producto.nombre;
    document.getElementById('edit_id_categoria').value = producto.id_categoria;
    document.getElementById('edit_id_proveedor').value = producto.id_proveedor;
    document.getElementById('edit_precio_compra').value = producto.precio_compra;
    document.getElementById('edit_precio_venta').value = producto.precio_venta;
    document.getElementById('edit_stock_actual').value = producto.stock_actual;
    document.getElementById('edit_stock_minimo').value = producto.stock_minimo;
    document.getElementById('edit_unidad_medida').value = producto.unidad_medida;
    document.getElementById('edit_descripcion').value = producto.descripcion || '';
    document.getElementById('edit_estado').value = producto.estado;
}
</script>
</x-app-layout>
