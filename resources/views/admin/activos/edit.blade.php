@extends('layouts.admin')
@section('title','Editar Activo · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')

  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white"><strong>Editar Activo</strong></div>
      <div class="card-body">
        <form action="{{ route('activos.update',$activo) }}" method="POST" class="vstack gap-3">
          @csrf @method('PUT')
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Área</label>
              <select name="area_id" class="form-select" required>
                @foreach($areas as $area)
                  <option value="{{ $area->id }}" @selected(old('area_id',$activo->area_id)==$area->id)>
                    {{ $area->nombre }} · {{ $area->locacion->nombre ?? '' }} · {{ $area->locacion->campo->nombre ?? '' }}
                  </option>
                @endforeach
              </select>
              @error('area_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label">Nombre</label>
              <input name="nombre" value="{{ old('nombre',$activo->nombre) }}" class="form-control" required maxlength="150">
              @error('nombre') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">TAG</label>
              <input name="tag" value="{{ old('tag',$activo->tag) }}" class="form-control" maxlength="50">
              @error('tag') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">CAF</label>
              <input name="caf" value="{{ old('caf',$activo->caf) }}" class="form-control" maxlength="50">
              @error('caf') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="form-label">Serie</label>
              <input name="serie" value="{{ old('serie',$activo->serie) }}" class="form-control" maxlength="100">
              @error('serie') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="d-flex gap-2">
            <a href="{{ route('activos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button class="btn btn-brand">Actualizar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
