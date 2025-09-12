@extends('layouts.admin')
@section('title','Órdenes de Trabajo · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')
  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Órdenes de Trabajo</strong>
        <a href="{{ route('ordenes.create') }}" class="btn btn-sm btn-brand">Nueva OT +</a>
      </div>
      <div class="card-body">
        @if(session('ok')) <div class="alert alert-success py-2">{{ session('ok') }}</div> @endif

        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Código</th>
                <th>Campo</th>
                <th>Locación</th>
                <th>Área</th>
                <th>Prioridad</th>
                <th>Estado</th>
                <th>#Activos</th>
                <th>#Componentes</th>
                <th class="text-end" style="width:160px">Acciones</th>
              </tr>
            </thead>
            <tbody>
              @forelse($ordenes as $ot)
                <tr>
                  <td class="text-nowrap">{{ $ot->codigo }}</td>
                  <td>{{ $ot->area->locacion->campo->nombre ?? '—' }}</td>
                  <td>{{ $ot->area->locacion->nombre ?? '—' }}</td>
                  <td>{{ $ot->area->nombre ?? '—' }}</td>
                  <td><span class="badge text-bg-{{ ['baja'=>'secondary','media'=>'primary','alta'=>'danger'][$ot->prioridad] ?? 'secondary' }}">{{ ucfirst($ot->prioridad) }}</span></td>
                  <td><span class="badge text-bg-{{ ['pendiente'=>'secondary','en_progreso'=>'warning','cerrada'=>'success','cancelada'=>'dark'][$ot->estado] ?? 'secondary' }}">{{ str_replace('_',' ',ucfirst($ot->estado)) }}</span></td>
                  <td>{{ $ot->activos_count }}</td>
                  <td>{{ $ot->componentes_count }}</td>
                  <td class="text-end">
                    <div class="btn-group btn-group-sm">
                      <a class="btn btn-outline-secondary" href="{{ route('ordenes.show',$ot) }}"><i class="bi bi-eye"></i></a>
                      <a class="btn btn-outline-secondary" href="{{ route('ordenes.edit',$ot) }}"><i class="bi bi-pencil"></i></a>
                      <form action="{{ route('ordenes.destroy',$ot) }}" method="POST" onsubmit="return confirm('¿Eliminar OT {{ $ot->codigo }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="9" class="text-center text-secondary py-4">Sin datos</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{ $ordenes->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
