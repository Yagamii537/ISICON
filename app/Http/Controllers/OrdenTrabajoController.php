<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Activo;
use App\Models\OrdenItem;
use App\Models\Componente;
use Illuminate\Support\Arr;
use App\Models\OrdenTrabajo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class OrdenTrabajoController extends Controller
{
    public function index()
    {
        $ordenes = OrdenTrabajo::with('area.locacion.campo')
            ->latest('id')->paginate(10);

        return view('admin.ordenes.index', compact('ordenes'));
    }
    public function show(OrdenTrabajo $ordene)
    {
        $ot = $ordene->load([
            'area.locacion.campo',
            'items.activo.area',
            'items.componente'
        ]);
        return view('admin.ordenes.show', compact('ot'));
    }


    public function activosPorArea(Area $area): JsonResponse
    {
        $activos = Activo::where('area_id', $area->id)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'tag', 'caf', 'serie']);

        // Devuelve un arreglo "ligero" para poblar el select
        $items = $activos->map(function ($a) {
            $label = $a->nombre;
            if ($a->tag)   $label .= ' · TAG: ' . $a->tag;
            if ($a->caf)   $label .= ' · CAF: ' . $a->caf;
            if ($a->serie) $label .= ' · Serie: ' . $a->serie;
            return ['id' => $a->id, 'text' => $label];
        });

        return response()->json($items);
    }

    public function create(Request $request)
    {
        $areas       = Area::with('locacion.campo')->orderBy('nombre')->get();
        $componentes = Componente::orderBy('nombre')->get();

        return view('admin.ordenes.create', [
            'areas'       => $areas,
            'componentes' => $componentes,
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'prioridad' => strtolower($request->prioridad),
            'estado'    => strtolower(str_replace(' ', '_', $request->estado)),
        ]);
        $data = $request->validate([
            'codigo'          => 'required|string|max:40',
            'area_id'         => 'required|exists:areas,id',
            'prioridad'       => 'required|in:baja,media,alta',
            'titulo'          => 'nullable|string|max:150',
            'solicitante'     => 'nullable|string|max:150',
            'estado'          => 'required|in:pendiente,en_progreso,cerrada,cancelada',
            'fecha_solicitud' => 'nullable|date',
            'fecha_programada' => 'nullable|date',
            'descripcion'     => 'nullable|string',
            'activos'         => 'required|array|min:1',
            'activos.*'       => 'exists:activos,id',
            'componentes'     => 'nullable|array',
            'componentes.*'   => 'exists:componentes,id',
        ]);

        // activo seleccionado (solo 1)
        $activoId = $data['activos'][0];

        DB::transaction(function () use ($data, $activoId) {
            $ot = OrdenTrabajo::create([
                'codigo'          => $data['codigo'],
                'area_id'         => $data['area_id'],
                'titulo'          => $data['titulo'] ?? null,
                'descripcion'     => $data['descripcion'] ?? null,
                'solicitante'     => $data['solicitante'] ?? null,
                'prioridad'       => $data['prioridad'],
                'estado'          => $data['estado'],
                'fecha_solicitud' => $data['fecha_solicitud'] ?? null,
                'fecha_programada' => $data['fecha_programada'] ?? null,
            ]);

            $componentes = $data['componentes'] ?? [];

            if (count($componentes) > 0) {
                // Vincula cada componente al activo elegido (item con ambos IDs)
                foreach ($componentes as $compId) {
                    OrdenItem::create([
                        'orden_id'      => $ot->id,
                        'activo_id'     => $activoId,
                        'componente_id' => $compId,
                        'notas'         => null,
                    ]);
                }
            } else {
                // Si no hay componentes, al menos crea el item con el activo
                OrdenItem::create([
                    'orden_id'      => $ot->id,
                    'activo_id'     => $activoId,
                    'componente_id' => null,
                    'notas'         => null,
                ]);
            }
        });
        return redirect()->route('ordenes.index')->with('ok', 'Orden creada correctamente.');
    }

    public function edit(OrdenTrabajo $ordene)
    {
        $areas       = Area::with('locacion.campo')->orderBy('nombre')->get();
        $componentes = Componente::orderBy('nombre')->get();

        // Activo actualmente vinculado a la OT (usamos el primero)
        $selActivoId = $ordene->items()
            ->whereNotNull('activo_id')
            ->pluck('activo_id')
            ->unique()
            ->first();

        // Componentes actualmente vinculados
        $selComps = $ordene->items()
            ->whereNotNull('componente_id')
            ->pluck('componente_id')
            ->unique()
            ->toArray();

        // Activos para el área actual (render inicial)
        $activos = $ordene->area_id
            ? Activo::where('area_id', $ordene->area_id)->orderBy('nombre')->get()
            : collect();

        return view('admin.ordenes.edit', [
            'orden'       => $ordene,
            'areas'       => $areas,
            'activos'     => $activos,
            'componentes' => $componentes,
            'selActivoId' => $selActivoId,
            'selComps'    => $selComps,
        ]);
    }

    public function update(Request $request, OrdenTrabajo $ordene)
    {
        // Normaliza por si llegan etiquetas con espacios/mayúsculas
        $request->merge([
            'prioridad' => strtolower($request->prioridad),
            'estado'    => strtolower(str_replace(' ', '_', $request->estado)),
        ]);

        $data = $request->validate([
            'codigo'           => 'required|string|max:40|unique:ordenes_trabajo,codigo,' . $ordene->id,
            'area_id'          => 'required|exists:areas,id',
            'prioridad'        => 'required|in:baja,media,alta',
            'titulo'           => 'nullable|string|max:150',
            'solicitante'      => 'nullable|string|max:150',
            'estado'           => 'required|in:pendiente,en_progreso,cerrada,cancelada',
            'fecha_solicitud'  => 'nullable|date',
            'fecha_programada' => 'nullable|date',
            'descripcion'      => 'nullable|string',
            // 1 activo obligatorio (enviamos como array con un solo valor)
            'activos'          => 'required|array|min:1',
            'activos.*'        => 'exists:activos,id',
            // componentes opcionales
            'componentes'      => 'nullable|array',
            'componentes.*'    => 'exists:componentes,id',
        ]);

        $activoId    = $request->input('activos.0');             // uno solo
        $componentes = $request->input('componentes', []);       // 0..N

        DB::transaction(function () use ($ordene, $data, $activoId, $componentes) {
            // Actualiza cabecera
            $ordene->update([
                'codigo'           => $data['codigo'],
                'area_id'          => $data['area_id'],
                'titulo'           => $data['titulo'] ?? null,
                'descripcion'      => $data['descripcion'] ?? null,
                'solicitante'      => $data['solicitante'] ?? null,
                'prioridad'        => $data['prioridad'],
                'estado'           => $data['estado'],
                'fecha_solicitud'  => $data['fecha_solicitud'] ?? null,
                'fecha_programada' => $data['fecha_programada'] ?? null,
            ]);

            // Reinserta items
            $ordene->items()->delete();

            if (count($componentes) > 0) {
                foreach ($componentes as $compId) {
                    OrdenItem::create([
                        'orden_id'      => $ordene->id,
                        'activo_id'     => $activoId,
                        'componente_id' => $compId,
                        'notas'         => null,
                    ]);
                }
            } else {
                // Sin componentes: guarda el activo solo
                OrdenItem::create([
                    'orden_id'      => $ordene->id,
                    'activo_id'     => $activoId,
                    'componente_id' => null,
                    'notas'         => null,
                ]);
            }
        });

        return redirect()->route('ordenes.index')->with('ok', 'Orden actualizada correctamente.');
    }

    public function destroy(OrdenTrabajo $ordene)
    {
        $ordene->delete();
        return redirect()->route('ordenes.index')->with('ok', 'Orden eliminada.');
    }
}
