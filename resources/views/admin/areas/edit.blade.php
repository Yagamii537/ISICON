@extends('layouts.admin')
@section('title','Editar Área · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')

  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white"><strong>Editar Área</strong></div>
      <div class="card-body">
        <form action="{{ route('areas.update',$area) }}" method="POST" class="vstack gap-3">
          @csrf @method('PUT')
          <div>
            <label class="form-label">Locación</label>
            <select name="locacion_id" class="form-select" required>
              <option value="">— seleccionar —</option>
              @foreach($locaciones as $l)
                <option value="{{ $l->id }}" @selected(old('locacion_id',$area->locacion_id)==$l->id)>{{ $l->nombre }} · {{ $l->campo->nombre ?? '—' }}</option>
              @endforeach
            </select>
            @error('locacion_id') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div>
            <label class="form-label">Área</label>
            <input name="nombre" value="{{ old('nombre',$area->nombre) }}" class="form-control" required maxlength="150">
            @error('nombre') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('areas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button class="btn btn-brand">Actualizar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
