@extends('layouts.admin')
@section('title','Editar OT · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')
  <div class="content-wrap">

    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white">
        <strong>Editar Orden: {{ $orden->codigo }}</strong>
      </div>
      <div class="card-body">
        <form action="{{ route('ordenes.update',$orden) }}" method="POST" class="vstack gap-3">
          @csrf
          @method('PUT')

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Código</label>
              <input type="text" name="codigo" class="form-control"
                     value="{{ old('codigo',$orden->codigo) }}" required maxlength="40">
              @error('codigo') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Área</label>
              <select id="area_id_edit" name="area_id" class="form-select" required>
                <option value="">— seleccionar —</option>
                @foreach($areas as $a)
                  <option value="{{ $a->id }}" @selected(old('area_id',$orden->area_id)==$a->id)>
                    {{ $a->nombre }} · {{ $a->locacion->nombre ?? '' }} · {{ $a->locacion->campo->nombre ?? '' }}
                  </option>
                @endforeach
              </select>
              @error('area_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Prioridad</label>
              <select name="prioridad" class="form-select" required>
                <option value="baja"  @selected(old('prioridad',$orden->prioridad)=='baja')>Baja</option>
                <option value="media" @selected(old('prioridad',$orden->prioridad)=='media')>Media</option>
                <option value="alta"  @selected(old('prioridad',$orden->prioridad)=='alta')>Alta</option>
              </select>
              @error('prioridad') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Título (opcional)</label>
              <input type="text" name="titulo" class="form-control"
                     value="{{ old('titulo',$orden->titulo) }}" maxlength="150">
              @error('titulo') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Solicitante (opcional)</label>
              <input type="text" name="solicitante" class="form-control"
                     value="{{ old('solicitante',$orden->solicitante) }}" maxlength="150">
              @error('solicitante') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Estado</label>
              <select name="estado" class="form-select" required>
                <option value="pendiente"    @selected(old('estado',$orden->estado)=='pendiente')>Pendiente</option>
                <option value="en_progreso"  @selected(old('estado',$orden->estado)=='en_progreso')>En progreso</option>
                <option value="cerrada"      @selected(old('estado',$orden->estado)=='cerrada')>Cerrada</option>
                <option value="cancelada"    @selected(old('estado',$orden->estado)=='cancelada')>Cancelada</option>
              </select>
              @error('estado') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha solicitud</label>
              <input type="date" name="fecha_solicitud" class="form-control"
                     value="{{ old('fecha_solicitud',$orden->fecha_solicitud) }}">
              @error('fecha_solicitud') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha programada</label>
              <input type="date" name="fecha_programada" class="form-control"
                     value="{{ old('fecha_programada',$orden->fecha_programada) }}">
              @error('fecha_programada') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control">{{ old('descripcion',$orden->descripcion) }}</textarea>
            @error('descripcion') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Activo</label>
              {{-- select simple: 1 activo obligatorio --}}
              <select name="activos[]" id="activos_select_edit" class="form-select" required>
                @foreach($activos as $a)
                  <option value="{{ $a->id }}"
                    @selected(old('activos.0', $selActivoId)==$a->id)>
                    {{ $a->nombre }}
                    @if($a->tag)   · TAG: {{ $a->tag }} @endif
                    @if($a->caf)   · CAF: {{ $a->caf }} @endif
                    @if($a->serie) · Serie: {{ $a->serie }} @endif
                  </option>
                @endforeach
              </select>
              @error('activos') <div class="text-danger small">{{ $message }}</div> @enderror
              @error('activos.*') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Componentes (opcional)</label>
              <select name="componentes[]" class="form-select" multiple>
                @foreach($componentes as $c)
                  <option value="{{ $c->id }}"
                    @selected(collect(old('componentes',$selComps))->contains($c->id))>
                    {{ $c->nombre }} @if($c->codigo) ({{ $c->codigo }}) @endif
                  </option>
                @endforeach
              </select>
              @error('componentes') <div class="text-danger small">{{ $message }}</div> @enderror
              @error('componentes.*') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="d-flex gap-2 mt-3">
            <a href="{{ route('ordenes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-brand">Actualizar</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
  const areaSelectEdit   = document.getElementById('area_id_edit');
  const activosSelectEdit = document.getElementById('activos_select_edit');
  const oldActivoEdit     = @json(old('activos.0', $selActivoId));

  async function cargarActivosEdit(areaId) {
    activosSelectEdit.innerHTML = '';
    if (!areaId) return;

    try {
      const resp = await fetch(`/ajax/activos-por-area/${areaId}`);
      const data = await resp.json();

      data.forEach(it => {
        const opt = document.createElement('option');
        opt.value = it.id;
        opt.textContent = it.text;
        if (oldActivoEdit && String(oldActivoEdit) === String(it.id)) {
          opt.selected = true;
        }
        activosSelectEdit.appendChild(opt);
      });
    } catch (err) {
      console.error(err);
    }
  }

  areaSelectEdit.addEventListener('change', e => {
    cargarActivosEdit(e.target.value);
  });

  // Carga inicial si hay área definida
  if (areaSelectEdit.value) {
    cargarActivosEdit(areaSelectEdit.value);
  }
</script>
@endpush
