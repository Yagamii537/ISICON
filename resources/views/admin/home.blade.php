@extends('layouts.admin')
@section('title','Dashboard · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')

  <div class="content-wrap">



    {{-- KPIs --}}
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card shadow-sm border-0">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-secondary small">Campos</div>
              <div class="fs-4 fw-semibold">{{ $stats['campos'] }}</div>
            </div>
            <a href="{{ route('campos.index') }}" class="btn btn-sm btn-brand">Ver</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-secondary small">Locaciones</div>
              <div class="fs-4 fw-semibold">{{ $stats['locaciones'] }}</div>
            </div>
            <a href="{{ route('locaciones.index') }}" class="btn btn-sm btn-brand">Ver</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-secondary small">Áreas</div>
              <div class="fs-4 fw-semibold">{{ $stats['areas'] }}</div>
            </div>
            <a href="{{ route('areas.index') }}" class="btn btn-sm btn-brand">Ver</a>
          </div>
        </div>
      </div>
    </div>

    {{-- Últimas áreas creadas --}}
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Últimas áreas</strong>
        <a href="{{ route('areas.create') }}" class="btn btn-sm btn-brand">Nueva área</a>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-sm align-middle table-hover">
            <thead class="table-light">
              <tr>
                <th style="width:80px">ID</th>
                <th>Campo</th>
                <th>Locación</th>
                <th>Área</th>
                <th style="width:180px">Creado</th>
                <th style="width:130px" class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recentAreas as $row)
                <tr>
                  <td>{{ $row->id }}</td>
                  <td>{{ $row->locacion->campo->nombre ?? '—' }}</td>
                  <td>{{ $row->locacion->nombre ?? '—' }}</td>
                  <td>{{ $row->nombre }}</td>
                  <td class="text-nowrap">{{ $row->created_at?->format('Y-m-d H:i') }}</td>
                  <td class="text-end">
                    <div class="btn-group btn-group-sm">
                      <a class="btn btn-outline-secondary" href="{{ route('areas.edit',$row) }}" title="Editar">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="{{ route('areas.destroy',$row) }}" method="POST"
                            onsubmit="return confirm('¿Eliminar área?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Sin datos</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
