@extends('layouts.admin')
@section('title','Nueva OT · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')
  <div class="content-wrap">

    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white">
        <strong>Nueva Orden de Trabajo</strong>
      </div>
      <div class="card-body">
        <form action="{{ route('ordenes.store') }}" method="POST" class="vstack gap-3">
          @csrf

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Código</label>
              <input type="text" name="codigo" class="form-control"
                     value="{{ old('codigo') }}" placeholder="152033-MNT-003-B21-2025" required maxlength="40">
              @error('codigo') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Área</label>
              <select id="area_id" name="area_id" class="form-select" required>
                <option value="">— seleccionar —</option>
                @foreach($areas as $a)
                  <option value="{{ $a->id }}" @selected(old('area_id')==$a->id)>
                    {{ $a->nombre }} · {{ $a->locacion->nombre ?? '' }} · {{ $a->locacion->campo->nombre ?? '' }}
                  </option>
                @endforeach
              </select>
              @error('area_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Prioridad</label>
              <select name="prioridad" class="form-select" required>
                <option value="baja"  @selected(old('prioridad',$orden->prioridad ?? 'media')=='baja')>Baja</option>
                <option value="media" @selected(old('prioridad',$orden->prioridad ?? 'media')=='media')>Media</option>
                <option value="alta"  @selected(old('prioridad',$orden->prioridad ?? 'media')=='alta')>Alta</option>
                </select>
                @error('prioridad') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Título (opcional)</label>
              <input type="text" name="titulo" class="form-control" value="{{ old('titulo') }}" maxlength="150">
              @error('titulo') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Solicitante (opcional)</label>
              <input type="text" name="solicitante" class="form-control"
                     value="{{ old('solicitante', Auth::user()->name ?? '') }}" maxlength="150">
              @error('solicitante') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Estado</label>
              <select name="estado" class="form-select" required>
                <option value="pendiente"    @selected(old('estado',$orden->estado ?? 'pendiente')=='pendiente')>Pendiente</option>
                <option value="en_progreso"  @selected(old('estado',$orden->estado ?? 'pendiente')=='en_progreso')>En progreso</option>
                <option value="cerrada"      @selected(old('estado',$orden->estado ?? 'pendiente')=='cerrada')>Cerrada</option>
                <option value="cancelada"    @selected(old('estado',$orden->estado ?? 'pendiente')=='cancelada')>Cancelada</option>
                </select>
                @error('estado') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha solicitud</label>
              <input type="date" name="fecha_solicitud" class="form-control"
                     value="{{ old('fecha_solicitud', now()->format('Y-m-d')) }}">
              @error('fecha_solicitud') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha programada</label>
              <input type="date" name="fecha_programada" class="form-control"
                     value="{{ old('fecha_programada') }}">
              @error('fecha_programada') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control">{{ old('descripcion') }}</textarea>
            @error('descripcion') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Activo</label>
              {{-- SOLO UN ACTIVO, requerido --}}
              <select name="activos[]" id="activos_select" class="form-select" required></select>
              @error('activos') <div class="text-danger small">{{ $message }}</div> @enderror
              @error('activos.*') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label">Componentes (opcional)</label>
              <select name="componentes[]" class="form-select" multiple>
                @foreach($componentes as $c)
                  <option value="{{ $c->id }}" @selected(collect(old('componentes'))->contains($c->id))>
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
            <button type="submit" class="btn btn-brand">Guardar</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
  const areaSelect = document.getElementById('area_id');
  const activosSelect = document.getElementById('activos_select');
  const oldActivo = @json(old('activos.0')); // para re-seleccionar tras validación fallida

  async function cargarActivos(areaId) {
    activosSelect.innerHTML = '';
    if (!areaId) return;

    try {
      const resp = await fetch(`/ajax/activos-por-area/${areaId}`);
      const data = await resp.json();

      data.forEach(it => {
        const opt = document.createElement('option');
        opt.value = it.id;
        opt.textContent = it.text;
        if (oldActivo && String(oldActivo) === String(it.id)) {
          opt.selected = true; // mantiene selección
        }
        activosSelect.appendChild(opt);
      });
    } catch (err) {
      console.error(err);
    }
  }

  areaSelect.addEventListener('change', e => {
    // al cambiar de área, se vuelven a cargar activos
    cargarActivos(e.target.value);
  });

  // carga inicial si ya había un área seleccionada
  @if(old('area_id'))
    cargarActivos('{{ old('area_id') }}');
  @endif
</script>
@endpush
