<?php

namespace App\Http\Controllers;

use App\Models\Activo;
use App\Models\Area;
use Illuminate\Http\Request;

class ActivoController extends Controller
{
    public function index()
    {
        $activos = Activo::with('area.locacion.campo')
            ->latest('id')
            ->paginate(10);

        return view('admin.activos.index', compact('activos'));
    }

    public function create()
    {
        $areas = Area::with('locacion.campo')
            ->orderBy('nombre')
            ->get();
        return view('admin.activos.create', compact('areas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'area_id' => 'required|exists:areas,id',
            'nombre'  => 'required|string|max:150',
            'tag'     => 'nullable|string|max:50',
            'caf'     => 'nullable|string|max:50',
            'serie'   => 'nullable|string|max:100',
        ]);

        Activo::create($data);
        return redirect()->route('activos.index')->with('ok', 'Activo creado.');
    }

    public function edit(Activo $activo)
    {
        $areas = Area::with('locacion.campo')
            ->orderBy('nombre')
            ->get();

        return view('admin.activos.edit', compact('activo', 'areas'));
    }

    public function update(Request $request, Activo $activo)
    {
        $data = $request->validate([
            'area_id' => 'required|exists:areas,id',
            'nombre'  => 'required|string|max:150',
            'tag'     => 'nullable|string|max:50',
            'caf'     => 'nullable|string|max:50',
            'serie'   => 'nullable|string|max:100',
        ]);

        $activo->update($data);
        return redirect()->route('activos.index')->with('ok', 'Activo actualizado.');
    }

    public function destroy(Activo $activo)
    {
        $activo->delete();
        return back()->with('ok', 'Activo eliminado.');
    }
}
