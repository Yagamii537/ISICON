<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Campo;
use App\Models\Locacion;
use App\Models\Area;

class Dashboard extends Component
{
    public array $stats = [];
    public $topLocaciones;
    public $recentAreas;

    public function mount(): void
    {
        $this->stats = [
            ['label' => 'Campos',     'value' => Campo::count()],
            ['label' => 'Locaciones', 'value' => Locacion::count()],
            ['label' => 'Áreas',      'value' => Area::count()],
        ];

        $this->topLocaciones = Locacion::with('campo')
            ->withCount('areas')
            ->orderByDesc('areas_count')
            ->take(5)
            ->get();

        $this->recentAreas = Area::with(['locacion.campo'])
            ->latest()->take(6)->get();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
