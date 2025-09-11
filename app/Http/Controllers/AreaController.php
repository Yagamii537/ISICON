<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Locacion;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::with('locacion.campo')->latest('id')->paginate(10);
        return view('admin.areas.index', compact('areas'));
    }

    public function create()
    {
        $locaciones = Locacion::with('campo')->orderBy('nombre')->get(['id', 'campo_id', 'nombre']);
        return view('admin.areas.create', compact('locaciones'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'locacion_id' => 'required|exists:locaciones,id',
            'nombre'      => 'required|string|max:150',
        ]);
        Area::create($data);
        return redirect()->route('areas.index')->with('ok', 'Área creada.');
    }

    public function edit(Area $area)
    {
        $locaciones = Locacion::with('campo')->orderBy('nombre')->get(['id', 'campo_id', 'nombre']);
        return view('admin.areas.edit', compact('area', 'locaciones'));
    }

    public function update(Request $request, Area $area)
    {
        $data = $request->validate([
            'locacion_id' => 'required|exists:locaciones,id',
            'nombre'      => 'required|string|max:150',
        ]);
        $area->update($data);
        return redirect()->route('areas.index')->with('ok', 'Área actualizada.');
    }

    public function destroy(Area $area)
    {
        $area->delete();
        return back()->with('ok', 'Área eliminada.');
    }
}
