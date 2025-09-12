@extends('layouts.admin')
@section('title','Nuevo Campo · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')

  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white"><strong>Nuevo Campo</strong></div>
      <div class="card-body">
        <form action="{{ route('campos.store') }}" method="POST" class="vstack gap-3">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input name="nombre" value="{{ old('nombre') }}" class="form-control" required maxlength="100">
            @error('nombre') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
            <label class="form-label">BL</label>
            <input name="bl" value="{{ old('bl') }}" class="form-control" maxlength="50" placeholder="Ej.: BL-001">
            @error('bl') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('campos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button class="btn btn-brand">Guardar</button>
        </div>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection
