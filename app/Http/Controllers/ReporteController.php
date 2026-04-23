<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Receta;
use App\Models\Medico;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $medicos = Medico::all();

        $recetas = [];

        if ($request->medico_id) {
            $recetas = Receta::with('medico', 'paciente', 'medico.establecimiento')
                ->where('medico_id', $request->medico_id)
                ->get();
        }

        return view('reportes.recetas', compact('medicos', 'recetas'));
    }
}
