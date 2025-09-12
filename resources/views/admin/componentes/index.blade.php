@extends('layouts.admin')
@section('title','Componentes · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')
  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Componentes</strong>
        <a href="{{ route('componentes.create') }}" class="btn btn-sm btn-brand">Nuevo +</a>
      </div>

      <div class="card-body">
        @if(session('ok')) <div class="alert alert-success py-2">{{ session('ok') }}</div> @endif

        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th style="width:80px">ID</th>
                <th>Nombre</th>
                <th>Código</th>
                <th>Descripción</th>
                <th class="text-end" style="width:130px">Acciones</th>
              </tr>
            </thead>
            <tbody>
              @forelse($componentes as $c)
                <tr>
                  <td>{{ $c->id }}</td>
                  <td>{{ $c->nombre }}</td>
                  <td>{{ $c->codigo ?? '—' }}</td>
                  <td class="text-truncate" style="max-width:320px">{{ $c->descripcion ?? '—' }}</td>
                  <td class="text-end">
                    <div class="btn-group btn-group-sm">
                      <a class="btn btn-outline-secondary" href="{{ route('componentes.edit',$c) }}" title="Editar">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="{{ route('componentes.destroy',$c) }}" method="POST" onsubmit="return confirm('¿Eliminar componente?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">Sin datos</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{ $componentes->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
