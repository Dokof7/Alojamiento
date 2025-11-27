<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-xl-12 col-lg-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Editar Cliente</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver
               </a>
            </div>
         </div>
         <div class="card-body">
            <form action="{{ route('clientes.update', $cliente->id_cliente) }}" method="POST">
               @csrf
               @method('PUT')
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="nombre">Nombre Completo <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                            id="nombre" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" required>
                     @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                     <input type="email" class="form-control @error('email') is-invalid @enderror"
                            id="email" name="email" value="{{ old('email', $cliente->email) }}" required>
                     @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="telefono">Teléfono</label>
                     <input type="text" class="form-control @error('telefono') is-invalid @enderror"
                            id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono) }}">
                     @error('telefono')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="tipo_documento">Tipo de Documento <span class="text-danger">*</span></label>
                     <select class="form-select @error('tipo_documento') is-invalid @enderror"
                             id="tipo_documento" name="tipo_documento" required>
                        <option value="">Seleccione...</option>
                        <option value="dni" {{ old('tipo_documento', $cliente->tipo_documento) == 'dni' ? 'selected' : '' }}>DNI</option>
                        <option value="passport" {{ old('tipo_documento', $cliente->tipo_documento) == 'passport' ? 'selected' : '' }}>Pasaporte</option>
                        <option value="ruc" {{ old('tipo_documento', $cliente->tipo_documento) == 'ruc' ? 'selected' : '' }}>RUC</option>
                        <option value="otro" {{ old('tipo_documento', $cliente->tipo_documento) == 'otro' ? 'selected' : '' }}>Otro</option>
                     </select>
                     @error('tipo_documento')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="documento_identidad">Número de Documento <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('documento_identidad') is-invalid @enderror"
                            id="documento_identidad" name="documento_identidad" value="{{ old('documento_identidad', $cliente->documento_identidad) }}" required>
                     @error('documento_identidad')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="estado">Estado <span class="text-danger">*</span></label>
                     <select class="form-select @error('estado') is-invalid @enderror"
                             id="estado" name="estado" required>
                        <option value="active" {{ old('estado', $cliente->estado) == 'active' ? 'selected' : '' }}>Activo</option>
                        <option value="inactive" {{ old('estado', $cliente->estado) == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                     </select>
                     @error('estado')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-12 mb-3">
                     <label class="form-label" for="direccion">Dirección</label>
                     <textarea class="form-control @error('direccion') is-invalid @enderror"
                               id="direccion" name="direccion" rows="3">{{ old('direccion', $cliente->direccion) }}</textarea>
                     @error('direccion')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>
               </div>

               <div class="text-end">
                  <button type="submit" class="btn btn-primary">
                     <i class="fas fa-save"></i> Actualizar Cliente
                  </button>
                  <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                     Cancelar
                  </a>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>
</x-app-layout>
