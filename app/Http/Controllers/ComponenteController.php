<?php

namespace App\Http\Controllers;

use App\Models\Componente;
use Illuminate\Http\Request;

class ComponenteController extends Controller
{
    public function index()
    {
        $componentes = Componente::latest('id')->paginate(10);
        return view('admin.componentes.index', compact('componentes'));
    }

    public function create()
    {
        return view('admin.componentes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'      => 'required|string|max:150',
            'codigo'      => 'nullable|string|max:50',
            'descripcion' => 'nullable|string',
        ]);

        Componente::create($data);

        return redirect()->route('componentes.index')->with('ok', 'Componente creado.');
    }

    public function edit(Componente $componente)
    {
        return view('admin.componentes.edit', compact('componente'));
    }

    public function update(Request $request, Componente $componente)
    {
        $data = $request->validate([
            'nombre'      => 'required|string|max:150',
            'codigo'      => 'nullable|string|max:50',
            'descripcion' => 'nullable|string',
        ]);

        $componente->update($data);

        return redirect()->route('componentes.index')->with('ok', 'Componente actualizado.');
    }

    public function destroy(Componente $componente)
    {
        $componente->delete();
        return back()->with('ok', 'Componente eliminado.');
    }
}
