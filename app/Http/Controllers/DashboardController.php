<?php

namespace App\Http\Controllers;

use App\Models\Campo;
use App\Models\Locacion;
use App\Models\Area;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'campos'      => Campo::count(),
            'locaciones'  => Locacion::count(),
            'areas'       => Area::count(),
        ];

        $recentAreas = Area::with('locacion.campo')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('admin.home', compact('stats', 'recentAreas'));
    }
}
