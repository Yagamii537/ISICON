@extends('layouts.admin')
@section('title','Editar Componente · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')
  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white"><strong>Editar Componente</strong></div>
      <div class="card-body">
        <form action="{{ route('componentes.update',$componente) }}" method="POST" class="vstack gap-3">
          @csrf @method('PUT')

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre</label>
              <input name="nombre" value="{{ old('nombre',$componente->nombre) }}" class="form-control" required maxlength="150">
              @error('nombre') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
              <label class="form-label">Código (opcional)</label>
              <input name="codigo" value="{{ old('codigo',$componente->codigo) }}" class="form-control" maxlength="50">
              @error('codigo') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Descripción (opcional)</label>
              <textarea name="descripcion" rows="3" class="form-control">{{ old('descripcion',$componente->descripcion) }}</textarea>
              @error('descripcion') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="d-flex gap-2">
            <a href="{{ route('componentes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button class="btn btn-brand">Actualizar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
