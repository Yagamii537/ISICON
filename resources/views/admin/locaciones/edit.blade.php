@extends('layouts.admin')
@section('title','Editar Locación · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')

  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white"><strong>Editar Locación</strong></div>
      <div class="card-body">
        <form action="{{ route('locaciones.update',$locacion) }}" method="POST" class="vstack gap-3">
          @csrf @method('PUT')
          <div>
            <label class="form-label">Campo</label>
            <select name="campo_id" class="form-select" required>
              <option value="">— seleccionar —</option>
              @foreach($campos as $c)
                <option value="{{ $c->id }}" @selected(old('campo_id',$locacion->campo_id)==$c->id)>{{ $c->nombre }}</option>
              @endforeach
            </select>
            @error('campo_id') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div>
            <label class="form-label">Locación</label>
            <input name="nombre" value="{{ old('nombre',$locacion->nombre) }}" class="form-control" required maxlength="150">
            @error('nombre') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('locaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button class="btn btn-brand">Actualizar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
