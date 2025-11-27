<x-app-layout :assets="$assets ?? []">
<div class="row">
   <div class="col-xl-12 col-lg-12">
      <div class="card">
         <div class="card-header d-flex justify-content-between">
            <div class="header-title">
               <h4 class="card-title">Crear Nuevo Cuarto</h4>
            </div>
            <div class="card-action">
               <a href="{{ route('cuartos.index') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Volver
               </a>
            </div>
         </div>
         <div class="card-body">
            <form action="{{ route('cuartos.store') }}" method="POST">
               @csrf
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Alojamiento <span class="text-danger">*</span></label>
                     <select class="form-select @error('id_alojamiento') is-invalid @enderror" name="id_alojamiento" required>
                        <option value="">Seleccione un alojamiento...</option>
                        @foreach($alojamientos as $alojamiento)
                           <option value="{{ $alojamiento->id_alojamiento }}" {{ old('id_alojamiento') == $alojamiento->id_alojamiento ? 'selected' : '' }}>
                              {{ $alojamiento->nombre }}
                           </option>
                        @endforeach
                     </select>
                     @error('id_alojamiento')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label">Tipo de Cuarto <span class="text-danger">*</span></label>
                     <select class="form-select @error('id_tipo') is-invalid @enderror" name="id_tipo" required>
                        <option value="">Seleccione un tipo...</option>
                        @foreach($tipos as $tipo)
                           <option value="{{ $tipo->id_tipo }}" {{ old('id_tipo') == $tipo->id_tipo ? 'selected' : '' }}>
                              {{ $tipo->nombre }} ({{ $tipo->capacidad_minima }}-{{ $tipo->capacidad_maxima }} personas)
                           </option>
                        @endforeach
                     </select>
                     @error('id_tipo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4 mb-3">
                     <label class="form-label">Número de Cuarto <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('numero_cuarto') is-invalid @enderror"
                            name="numero_cuarto" value="{{ old('numero_cuarto') }}" placeholder="Ej: 101, A-23" required>
                     @error('numero_cuarto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4 mb-3">
                     <label class="form-label">Precio Base por Noche (S/.) <span class="text-danger">*</span></label>
                     <input type="number" step="0.01" class="form-control @error('precio_base_noche') is-invalid @enderror"
                            name="precio_base_noche" value="{{ old('precio_base_noche') }}" min="0" required>
                     @error('precio_base_noche')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4 mb-3">
                     <label class="form-label">Precio Persona Adicional (S/.) <span class="text-danger">*</span></label>
                     <input type="number" step="0.01" class="form-control @error('precio_persona_adicional') is-invalid @enderror"
                            name="precio_persona_adicional" value="{{ old('precio_persona_adicional', 0) }}" min="0" required>
                     @error('precio_persona_adicional')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4 mb-3">
                     <label class="form-label">Piso</label>
                     <input type="number" class="form-control @error('piso') is-invalid @enderror"
                            name="piso" value="{{ old('piso') }}" min="0">
                     @error('piso')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4 mb-3">
                     <label class="form-label">Estado <span class="text-danger">*</span></label>
                     <select class="form-select @error('estado') is-invalid @enderror" name="estado" required>
                        <option value="disponible" {{ old('estado') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="ocupado" {{ old('estado') == 'ocupado' ? 'selected' : '' }}>Ocupado</option>
                        <option value="mantenimiento" {{ old('estado') == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                     </select>
                     @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-4 mb-3">
                     <label class="form-label d-block">Características</label>
                     <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="tiene_vista" id="tiene_vista"
                               {{ old('tiene_vista') ? 'checked' : '' }}>
                        <label class="form-check-label" for="tiene_vista">
                           <i class="fas fa-mountain"></i> Tiene Vista
                        </label>
                     </div>
                  </div>

                  <div class="col-md-12 mb-3">
                     <label class="form-label">Notas</label>
                     <textarea class="form-control @error('notas') is-invalid @enderror"
                               name="notas" rows="3">{{ old('notas') }}</textarea>
                     @error('notas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
               </div>

               <div class="text-end">
                  <button type="submit" class="btn btn-primary">
                     <i class="fas fa-save"></i> Guardar Cuarto
                  </button>
                  <a href="{{ route('cuartos.index') }}" class="btn btn-secondary">Cancelar</a>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>
</x-app-layout>
