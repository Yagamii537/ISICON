<?php

namespace App\Http\Controllers;

use App\Models\Campo;
use Illuminate\Http\Request;

class CampoController extends Controller
{
    public function index()
    {
        $campos = Campo::latest('id')->paginate(10);
        return view('admin.campos.index', compact('campos'));
    }

    public function create()
    {
        return view('admin.campos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'bl'     => 'nullable|string|max:50', // ← nuevo
        ]);

        Campo::create($data);
        return redirect()->route('campos.index')->with('ok', 'Campo creado.');
    }

    public function edit(Campo $campo)
    {
        return view('admin.campos.edit', compact('campo'));
    }

    public function update(Request $request, Campo $campo)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'bl'     => 'nullable|string|max:50', // ← nuevo
        ]);

        $campo->update($data);
        return redirect()->route('campos.index')->with('ok', 'Campo actualizado.');
    }

    public function destroy(Campo $campo)
    {
        $campo->delete();
        return back()->with('ok', 'Campo eliminado.');
    }
}
