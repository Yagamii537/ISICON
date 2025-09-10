<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Campo;
use App\Models\Locacion;
use App\Models\Area;

class AdminDashboard extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public string $modulo = 'campos';

    // Crear
    public ?string $campo_nombre = null;
    public ?int $locacion_campo_id = null;
    public ?string $locacion_nombre = null;
    public ?int $area_locacion_id = null;
    public ?string $area_nombre = null;

    // Editar
    public string $form_mode = 'create'; // create | edit
    public ?int $edit_id = null;

    public function select(string $m): void
    {
        $this->modulo = $m;
        $this->resetPage();
    }

    /* ---------- Crear ---------- */
    public function newRecord(): void
    {
        $this->form_mode = 'create';
        $this->reset(['campo_nombre', 'locacion_campo_id', 'locacion_nombre', 'area_locacion_id', 'area_nombre', 'edit_id']);
        $this->dispatch('open-form');
    }

    public function storeCampo(): void
    {
        $this->validate(['campo_nombre' => 'required|string|max:100']);
        Campo::create(['nombre' => trim($this->campo_nombre)]);
        $this->campo_nombre = null;
        session()->flash('ok', 'Campo creado.');
        $this->dispatch('close-form');
    }

    public function storeLocacion(): void
    {
        $this->validate([
            'locacion_campo_id' => 'required|exists:campos,id',
            'locacion_nombre'   => 'required|string|max:150',
        ]);
        Locacion::create([
            'campo_id' => $this->locacion_campo_id,
            'nombre'   => trim($this->locacion_nombre),
        ]);
        $this->reset(['locacion_campo_id', 'locacion_nombre']);
        session()->flash('ok', 'Locación creada.');
        $this->dispatch('close-form');
    }

    public function storeArea(): void
    {
        $this->validate([
            'area_locacion_id' => 'required|exists:locaciones,id',
            'area_nombre'      => 'required|string|max:150',
        ]);
        Area::create([
            'locacion_id' => $this->area_locacion_id,
            'nombre'      => trim($this->area_nombre),
        ]);
        $this->reset(['area_locacion_id', 'area_nombre']);
        session()->flash('ok', 'Área creada.');
        $this->dispatch('close-form');
    }

    /* ---------- Editar ---------- */
    public function editRecord(int $id): void
    {
        $this->form_mode = 'edit';
        $this->edit_id = $id;

        if ($this->modulo === 'campos') {
            $r = Campo::findOrFail($id);
            $this->campo_nombre = $r->nombre;
        } elseif ($this->modulo === 'locaciones') {
            $r = Locacion::findOrFail($id);
            $this->locacion_campo_id = $r->campo_id;
            $this->locacion_nombre   = $r->nombre;
        } else {
            $r = Area::findOrFail($id);
            $this->area_locacion_id = $r->locacion_id;
            $this->area_nombre      = $r->nombre;
        }

        $this->dispatch('open-form');
    }

    public function updateRecord(): void
    {
        if (!$this->edit_id) return;

        if ($this->modulo === 'campos') {
            $this->validate(['campo_nombre' => 'required|string|max:100']);
            Campo::where('id', $this->edit_id)->update(['nombre' => trim($this->campo_nombre)]);
            session()->flash('ok', 'Campo actualizado.');
        } elseif ($this->modulo === 'locaciones') {
            $this->validate([
                'locacion_campo_id' => 'required|exists:campos,id',
                'locacion_nombre'   => 'required|string|max:150',
            ]);
            Locacion::where('id', $this->edit_id)->update([
                'campo_id' => $this->locacion_campo_id,
                'nombre'   => trim($this->locacion_nombre),
            ]);
            session()->flash('ok', 'Locación actualizada.');
        } else {
            $this->validate([
                'area_locacion_id' => 'required|exists:locaciones,id',
                'area_nombre'      => 'required|string|max:150',
            ]);
            Area::where('id', $this->edit_id)->update([
                'locacion_id' => $this->area_locacion_id,
                'nombre'      => trim($this->area_nombre),
            ]);
            session()->flash('ok', 'Área actualizada.');
        }

        $this->dispatch('close-form');
        $this->form_mode = 'create';
        $this->edit_id = null;
    }

    /* ---------- Eliminar ---------- */
    public function deleteRecord(int $id): void
    {
        if ($this->modulo === 'campos') {
            Campo::findOrFail($id)->delete();
        } elseif ($this->modulo === 'locaciones') {
            Locacion::findOrFail($id)->delete();
        } else {
            Area::findOrFail($id)->delete();
        }
        session()->flash('ok', 'Registro eliminado.');
        $this->resetPage();
    }

    public function render()
    {
        // Datos para selects
        $campos     = Campo::orderBy('nombre')->get(['id', 'nombre']);
        $locaciones = Locacion::with('campo')->orderBy('nombre')->get(['id', 'campo_id', 'nombre']);

        // Tabla del módulo
        switch ($this->modulo) {
            case 'campos':
                $table = Campo::latest('id')->paginate(10);
                break;
            case 'locaciones':
                $table = Locacion::with('campo')->latest('id')->paginate(10);
                break;
            default:
                $table = Area::with('locacion.campo')->latest('id')->paginate(10);
                break;
        }

        return view('livewire.admin-dashboard', compact('campos', 'locaciones', 'table'));
    }
}
