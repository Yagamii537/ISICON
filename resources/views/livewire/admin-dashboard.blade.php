<div class="app-shell">
  {{-- ===== SIDEBAR ===== --}}
  <nav class="sidebar shadow-sm">
    <div class="brand">
      <img src="{{ asset('img/isicon-icon.png') }}" alt="ISICON">
      <span class="text">ISICON</span>
    </div>

    <div class="sb-section">MAIN</div>
    <ul class="sb-list">
      <li class="sb-item">
        <a href="#" class="{{ $modulo==='campos' ? 'active' : '' }}" wire:click.prevent="select('campos')">
          <i class="bi bi-geo"></i><span class="text">Campos</span>
        </a>
      </li>
      <li class="sb-item">
        <a href="#" class="{{ $modulo==='locaciones' ? 'active' : '' }}" wire:click.prevent="select('locaciones')">
          <i class="bi bi-geo-alt"></i><span class="text">Locaciones</span>
        </a>
      </li>
      <li class="sb-item">
        <a href="#" class="{{ $modulo==='areas' ? 'active' : '' }}" wire:click.prevent="select('areas')">
          <i class="bi bi-bounding-box-circles"></i><span class="text">Áreas</span>
        </a>
      </li>
    </ul>

    <div class="sb-section">CUENTA</div>
    <ul class="sb-list">
      <li class="sb-item">
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="bi bi-box-arrow-right"></i><span class="text">Salir</span>
        </a>
        <form id="logout-form" class="d-none" method="POST" action="{{ route('logout') }}">@csrf</form>
      </li>
    </ul>
  </nav>

  {{-- ===== CONTENIDO ===== --}}
  <div class="content-wrap">
    <div class="card border-0 shadow-sm w-100">
      <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <strong>
          @if($modulo==='campos') Campos
          @elseif($modulo==='locaciones') Locaciones
          @else Áreas
          @endif
        </strong>
        <button class="btn btn-sm btn-brand" type="button" wire:click="newRecord">Nuevo +</button>
      </div>

      <div class="card-body">
        @if (session('ok'))
          <div class="alert alert-success py-2">{{ session('ok') }}</div>
        @endif

        {{-- ========= TABLAS ========= --}}
        @if ($modulo === 'campos')
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle w-100">
              <thead class="table-light">
                <tr>
                  <th style="width:80px">ID</th>
                  <th>Nombre</th>
                  <th style="width:180px">Creado</th>
                  <th style="width:130px" class="text-end">Acciones</th>
                </tr>
              </thead>
              <tbody>
              @forelse($table as $row)
                <tr>
                  <td>{{ $row->id }}</td>
                  <td>{{ $row->nombre }}</td>
                  <td class="text-nowrap">{{ $row->created_at?->format('Y-m-d H:i') }}</td>
                  <td class="text-end">
                    <div class="btn-group btn-group-sm">
                      <button class="btn btn-outline-secondary" wire:click="editRecord({{ $row->id }})" title="Editar">
                        <i class="bi bi-pencil"></i>
                      </button>
                      <button class="btn btn-outline-danger"
                              onclick="return confirm('¿Eliminar campo?') || event.stopImmediatePropagation()"
                              wire:click="deleteRecord({{ $row->id }})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">Sin datos</td></tr>
              @endforelse
              </tbody>
            </table>
          </div>
          {{ $table->links() }}

        @elseif ($modulo === 'locaciones')
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle w-100">
              <thead class="table-light">
                <tr>
                  <th style="width:80px">ID</th>
                  <th>Campo</th>
                  <th>Locación</th>
                  <th style="width:180px">Creado</th>
                  <th style="width:130px" class="text-end">Acciones</th>
                </tr>
              </thead>
              <tbody>
              @forelse($table as $row)
                <tr>
                  <td>{{ $row->id }}</td>
                  <td>{{ $row->campo->nombre ?? '—' }}</td>
                  <td>{{ $row->nombre }}</td>
                  <td class="text-nowrap">{{ $row->created_at?->format('Y-m-d H:i') }}</td>
                  <td class="text-end">
                    <div class="btn-group btn-group-sm">
                      <button class="btn btn-outline-secondary" wire:click="editRecord({{ $row->id }})" title="Editar">
                        <i class="bi bi-pencil"></i>
                      </button>
                      <button class="btn btn-outline-danger"
                              onclick="return confirm('¿Eliminar locación?') || event.stopImmediatePropagation()"
                              wire:click="deleteRecord({{ $row->id }})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">Sin datos</td></tr>
              @endforelse
              </tbody>
            </table>
          </div>
          {{ $table->links() }}

        @else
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
              @forelse($table as $row)
                <tr>
                  <td>{{ $row->id }}</td>
                  <td>{{ $row->locacion->campo->nombre ?? '—' }}</td>
                  <td>{{ $row->locacion->nombre ?? '—' }}</td>
                  <td>{{ $row->nombre }}</td>
                  <td class="text-nowrap">{{ $row->created_at?->format('Y-m-d H:i') }}</td>
                  <td class="text-end">
                    <div class="btn-group btn-group-sm">
                      <button class="btn btn-outline-secondary" wire:click="editRecord({{ $row->id }})" title="Editar">
                        <i class="bi bi-pencil"></i>
                      </button>
                      <button class="btn btn-outline-danger"
                              onclick="return confirm('¿Eliminar área?') || event.stopImmediatePropagation()"
                              wire:click="deleteRecord({{ $row->id }})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Sin datos</td></tr>
              @endforelse
              </tbody>
            </table>
          </div>
          {{ $table->links() }}
        @endif
      </div>
    </div>
  </div>

  {{-- ===== OFFCANVAS DERECHO (Crear/Editar) ===== --}}
  <div class="offcanvas offcanvas-end" tabindex="-1" id="formOffcanvas" aria-labelledby="formOffcanvasLabel" style="--bs-offcanvas-width: 420px;">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="formOffcanvasLabel">
        @if($modulo==='campos')
          {{ $form_mode==='create' ? 'Nuevo Campo' : 'Editar Campo' }}
        @elseif($modulo==='locaciones')
          {{ $form_mode==='create' ? 'Nueva Locación' : 'Editar Locación' }}
        @else
          {{ $form_mode==='create' ? 'Nueva Área' : 'Editar Área' }}
        @endif
      </h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body">
      {{-- Campo --}}
      @if ($modulo === 'campos')
        @if($form_mode==='create')
          <form wire:submit.prevent="storeCampo" class="vstack gap-2">
        @else
          <form wire:submit.prevent="updateRecord" class="vstack gap-2">
        @endif
          <div>
            <label class="form-label">Nombre</label>
            <input type="text" class="form-control" wire:model.defer="campo_nombre" placeholder="Ej: LOBO" required>
            @error('campo_nombre') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div class="d-grid"><button class="btn btn-brand">Guardar</button></div>
        </form>

      {{-- Locación --}}
      @elseif ($modulo === 'locaciones')
        @if($form_mode==='create')
          <form wire:submit.prevent="storeLocacion" class="vstack gap-2">
        @else
          <form wire:submit.prevent="updateRecord" class="vstack gap-2">
        @endif
          <div>
            <label class="form-label">Campo</label>
            <select class="form-select" wire:model.defer="locacion_campo_id" required>
              <option value="">— seleccionar —</option>
              @foreach($campos as $c)
                <option value="{{ $c->id }}">{{ $c->nombre }}</option>
              @endforeach
            </select>
            @error('locacion_campo_id') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div>
            <label class="form-label">Locación</label>
            <input type="text" class="form-control" wire:model.defer="locacion_nombre" placeholder="Ej: SWGR" required>
            @error('locacion_nombre') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div class="d-grid"><button class="btn btn-brand">Guardar</button></div>
        </form>

      {{-- Área --}}
      @else
        @if($form_mode==='create')
          <form wire:submit.prevent="storeArea" class="vstack gap-2">
        @else
          <form wire:submit.prevent="updateRecord" class="vstack gap-2">
        @endif
          <div>
            <label class="form-label">Locación</label>
            <select class="form-select" wire:model.defer="area_locacion_id" required>
              <option value="">— seleccionar —</option>
              @foreach($locaciones as $l)
                <option value="{{ $l->id }}">{{ $l->nombre }} · {{ $l->campo->nombre ?? '—' }}</option>
              @endforeach
            </select>
            @error('area_locacion_id') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div>
            <label class="form-label">Área</label>
            <input type="text" class="form-control" wire:model.defer="area_nombre" placeholder="Ej: VARIADOR POZO LOBO 6" required>
            @error('area_nombre') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>
          <div class="d-grid"><button class="btn btn-brand">Guardar</button></div>
        </form>
      @endif
    </div>
  </div>

  {{-- Eventos Livewire <-> Offcanvas --}}
  <script>
    document.addEventListener('livewire:init', () => {
      Livewire.on('open-form', () => {
        const el = document.getElementById('formOffcanvas');
        bootstrap.Offcanvas.getOrCreateInstance(el).show();
      });
      Livewire.on('close-form', () => {
        const el = document.getElementById('formOffcanvas');
        bootstrap.Offcanvas.getOrCreateInstance(el).hide();
      });
    });
  </script>
</div>
