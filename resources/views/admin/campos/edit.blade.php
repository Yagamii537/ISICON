@extends('layouts.admin')
@section('title','Editar Campo · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')

  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white"><strong>Editar Campo</strong></div>
      <div class="card-body">
        <form action="{{ route('campos.update',$campo) }}" method="POST" class="vstack gap-3">
          @csrf @method('PUT')
          <div>
            <label class="form-label">Nombre</label>
            <input name="nombre" value="{{ old('nombre',$campo->nombre) }}" class="form-control" required maxlength="100">
            @error('nombre') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('campos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button class="btn btn-brand">Actualizar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
