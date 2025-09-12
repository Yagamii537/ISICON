@extends('layouts.admin')
@section('title','Activos · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')
  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Activos</strong>
        <a href="{{ route('activos.create') }}" class="btn btn-sm btn-brand">Nuevo +</a>
      </div>

      <div class="card-body">
        @if(session('ok')) <div class="alert alert-success py-2">{{ session('ok') }}</div> @endif

        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Área</th>
                <th>Nombre</th>
                <th>TAG</th>
                <th>CAF</th>
                <th>Serie</th>
                <th class="text-end" style="width:130px">Acciones</th>
              </tr>
            </thead>
            <tbody>
              @forelse($activos as $a)
                <tr>
                  <td>{{ $a->id }}</td>
                  <td>{{ $a->area->nombre ?? '—' }}</td>
                  <td>{{ $a->nombre }}</td>
                  <td>{{ $a->tag ?? '—' }}</td>
                  <td>{{ $a->caf ?? '—' }}</td>
                  <td>{{ $a->serie ?? '—' }}</td>
                  <td class="text-end">
                    <div class="btn-group btn-group-sm">
                      <a class="btn btn-outline-secondary" href="{{ route('activos.edit',$a) }}" title="Editar">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="{{ route('activos.destroy',$a) }}" method="POST" onsubmit="return confirm('¿Eliminar activo?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">Sin datos</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{ $activos->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
