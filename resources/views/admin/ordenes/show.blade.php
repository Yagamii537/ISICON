@extends('layouts.admin')
@section('title','Orden '.$ot->codigo.' · PetroIR')

@section('content')
<div class="app-shell">
  @include('partials.sidebar')
  <div class="content-wrap">

    @if(session('ok')) <div class="alert alert-success py-2">{{ session('ok') }}</div> @endif

    <div class="row g-3">
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>Orden de Trabajo: {{ $ot->codigo }}</strong>
            <div class="btn-group">
              <a href="{{ route('ordenes.edit',$ot) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil"></i> Editar</a>
              <a href="{{ route('ordenes.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
            </div>
          </div>
          <div class="card-body">
            <dl class="row mb-0">
              <dt class="col-sm-3">Campo</dt>
              <dd class="col-sm-9">{{ $ot->area->locacion->campo->nombre ?? '—' }}</dd>

              <dt class="col-sm-3">Locación</dt>
              <dd class="col-sm-9">{{ $ot->area->locacion->nombre ?? '—' }}</dd>

              <dt class="col-sm-3">Área</dt>
              <dd class="col-sm-9">{{ $ot->area->nombre ?? '—' }}</dd>

              <dt class="col-sm-3">Prioridad / Estado</dt>
              <dd class="col-sm-9">
                <span class="badge text-bg-{{ ['baja'=>'secondary','media'=>'primary','alta'=>'danger'][$ot->prioridad] ?? 'secondary' }}">{{ ucfirst($ot->prioridad) }}</span>
                <span class="badge text-bg-{{ ['pendiente'=>'secondary','en_progreso'=>'warning','cerrada'=>'success','cancelada'=>'dark'][$ot->estado] ?? 'secondary' }}">{{ str_replace('_',' ',ucfirst($ot->estado)) }}</span>
              </dd>

              <dt class="col-sm-3">Fechas</dt>
              <dd class="col-sm-9">
                Solicitud: {{ $ot->fecha_solicitud ?? '—' }} · Programada: {{ $ot->fecha_programada ?? '—' }} · Cierre: {{ $ot->fecha_cierre ?? '—' }}
              </dd>

              <dt class="col-sm-3">Título</dt>
              <dd class="col-sm-9">{{ $ot->titulo ?? '—' }}</dd>

              <dt class="col-sm-3">Solicitante</dt>
              <dd class="col-sm-9">{{ $ot->solicitante ?? '—' }}</dd>

              <dt class="col-sm-3">Descripción</dt>
              <dd class="col-sm-9">{!! nl2br(e($ot->descripcion)) !!}</dd>
            </dl>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white"><strong>Resumen</strong></div>
          <div class="card-body">
            <div># Activos: <strong>{{ $ot->activos_count }}</strong></div>
            <div># Componentes: <strong>{{ $ot->componentes_count }}</strong></div>
          </div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm mt-3">
      <div class="card-header bg-white"><strong>Items de la Orden</strong></div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-sm align-middle table-hover">
            <thead class="table-light">
              <tr>
                <th>Activo</th>
                <th>Componente</th>
                <th>Notas</th>
              </tr>
            </thead>
            <tbody>
              @forelse($ot->items as $it)
                <tr>
                  <td>
                    {{ $it->activo->nombre ?? '—' }}
                    @if($it->activo?->tag) · TAG: {{ $it->activo->tag }} @endif
                  </td>
                  <td>{{ $it->componente->nombre ?? '—' }}</td>
                  <td class="text-truncate" style="max-width: 420px">{{ $it->notas ?? '—' }}</td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-center text-secondary py-4">Sin items</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
