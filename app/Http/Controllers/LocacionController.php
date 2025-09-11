<?php

namespace App\Http\Controllers;

use App\Models\Locacion;
use App\Models\Campo;
use Illuminate\Http\Request;

class LocacionController extends Controller
{
    public function index()
    {
        $locaciones = Locacion::with('campo')->latest('id')->paginate(10);
        return view('admin.locaciones.index', compact('locaciones'));
    }

    public function create()
    {
        $campos = Campo::orderBy('nombre')->get(['id', 'nombre']);
        return view('admin.locaciones.create', compact('campos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'campo_id' => 'required|exists:campos,id',
            'nombre'   => 'required|string|max:150',
        ]);
        Locacion::create($data);
        return redirect()->route('locaciones.index')->with('ok', 'Locación creada.');
    }

    public function edit(Locacion $locacion)
    {
        $campos = Campo::orderBy('nombre')->get(['id', 'nombre']);
        return view('admin.locaciones.edit', compact('locacion', 'campos'));
    }

    public function update(Request $request, Locacion $locacion)
    {
        $data = $request->validate([
            'campo_id' => 'required|exists:campos,id',
            'nombre'   => 'required|string|max:150',
        ]);
        $locacion->update($data);
        return redirect()->route('locaciones.index')->with('ok', 'Locación actualizada.');
    }

    public function destroy(Locacion $locacion)
    {
        $locacion->delete();
        return back()->with('ok', 'Locación eliminada.');
    }
}
