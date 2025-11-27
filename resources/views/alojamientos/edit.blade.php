<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-xl-12 col-lg-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Editar Alojamiento</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('alojamientos.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver
               </a>
            </div>
         </div>
         <div class="card-body">
            <form action="{{ route('alojamientos.update', $alojamiento->id_alojamiento) }}" method="POST">
               @csrf
               @method('PUT')
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Nombre del Alojamiento <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                            name="nombre" value="{{ old('nombre', $alojamiento->nombre) }}" required>
                     @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label">Teléfono <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('telefono') is-invalid @enderror"
                            name="telefono" value="{{ old('telefono', $alojamiento->telefono) }}" required>
                     @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label">Email</label>
                     <input type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email', $alojamiento->email) }}">
                     @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3 mb-3">
                     <label class="form-label">Número de Estrellas</label>
                     <select class="form-select @error('numero_estrellas') is-invalid @enderror" name="numero_estrellas">
                        <option value="">Seleccione...</option>
                        @for($i = 1; $i <= 5; $i++)
                           <option value="{{ $i }}" {{ old('numero_estrellas', $alojamiento->numero_estrellas) == $i ? 'selected' : '' }}>
                              {{ $i }} Estrella{{ $i > 1 ? 's' : '' }}
                           </option>
                        @endfor
                     </select>
                     @error('numero_estrellas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3 mb-3">
                     <label class="form-label">Estado <span class="text-danger">*</span></label>
                     <select class="form-select @error('estado') is-invalid @enderror" name="estado" required>
                        <option value="active" {{ old('estado', $alojamiento->estado) == 'active' ? 'selected' : '' }}>Activo</option>
                        <option value="inactive" {{ old('estado', $alojamiento->estado) == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                     </select>
                     @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-12 mb-3">
                     <label class="form-label">Dirección <span class="text-danger">*</span></label>
                     <textarea class="form-control @error('direccion') is-invalid @enderror"
                               name="direccion" rows="2" required>{{ old('direccion', $alojamiento->direccion) }}</textarea>
                     @error('direccion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-12 mb-3">
                     <label class="form-label">Descripción</label>
                     <textarea class="form-control @error('descripcion') is-invalid @enderror"
                               name="descripcion" rows="3">{{ old('descripcion', $alojamiento->descripcion) }}</textarea>
                     @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
               </div>

               <div class="text-end">
                  <button type="submit" class="btn btn-primary">
                     <i class="fas fa-save"></i> Actualizar Alojamiento
                  </button>
                  <a href="{{ route('alojamientos.index') }}" class="btn btn-secondary">Cancelar</a>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>
</x-app-layout>
