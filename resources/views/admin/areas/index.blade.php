@extends('layouts.admin')
@section('title','Áreas · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')

  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Áreas</strong>
        <a href="{{ route('areas.create') }}" class="btn btn-sm btn-brand">Nuevo +</a>
      </div>

      <div class="card-body">
        @if(session('ok')) <div class="alert alert-success py-2">{{ session('ok') }}</div> @endif

        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle w-100">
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
              @forelse($areas as $row)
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
                      <form action="{{ route('areas.destroy',$row) }}" method="POST" onsubmit="return confirm('¿Eliminar área?')">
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

        {{ $areas->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
