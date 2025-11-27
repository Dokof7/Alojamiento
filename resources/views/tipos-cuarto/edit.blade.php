<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-xl-12 col-lg-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Editar Tipo de Cuarto</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('tipos-cuarto.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver
               </a>
            </div>
         </div>
         <div class="card-body">
            <form action="{{ route('tipos-cuarto.update', $tipoCuarto->id_tipo) }}" method="POST">
               @csrf
               @method('PUT')
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Nombre del Tipo <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                            name="nombre" value="{{ old('nombre', $tipoCuarto->nombre) }}" required>
                     @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3 mb-3">
                     <label class="form-label">Capacidad Mínima <span class="text-danger">*</span></label>
                     <input type="number" class="form-control @error('capacidad_minima') is-invalid @enderror"
                            name="capacidad_minima" value="{{ old('capacidad_minima', $tipoCuarto->capacidad_minima) }}" min="1" required>
                     @error('capacidad_minima')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3 mb-3">
                     <label class="form-label">Capacidad Máxima <span class="text-danger">*</span></label>
                     <input type="number" class="form-control @error('capacidad_maxima') is-invalid @enderror"
                            name="capacidad_maxima" value="{{ old('capacidad_maxima', $tipoCuarto->capacidad_maxima) }}" min="1" required>
                     @error('capacidad_maxima')<div class="invalid-feedback">{{ $message }}</div>@enderror
                     <small class="text-muted">Debe ser mayor o igual a capacidad mínima</small>
                  </div>

                  <div class="col-md-12 mb-3">
                     <label class="form-label">Descripción</label>
                     <textarea class="form-control @error('descripcion') is-invalid @enderror"
                               name="descripcion" rows="3">{{ old('descripcion', $tipoCuarto->descripcion) }}</textarea>
                     @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label">Estado <span class="text-danger">*</span></label>
                     <select class="form-select @error('estado') is-invalid @enderror" name="estado" required>
                        <option value="active" {{ old('estado', $tipoCuarto->estado) == 'active' ? 'selected' : '' }}>Activo</option>
                        <option value="inactive" {{ old('estado', $tipoCuarto->estado) == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                     </select>
                     @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
               </div>

               <div class="text-end">
                  <button type="submit" class="btn btn-primary">
                     <i class="fas fa-save"></i> Actualizar Tipo de Cuarto
                  </button>
                  <a href="{{ route('tipos-cuarto.index') }}" class="btn btn-secondary">Cancelar</a>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>
</x-app-layout>
